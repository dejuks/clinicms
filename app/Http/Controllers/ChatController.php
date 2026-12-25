<?php

namespace App\Http\Controllers;

use App\Models\ChatAttachment;
use App\Models\ChatConversation;
use App\Models\ChatMessage;
use App\Models\Diagnosis;
use App\Models\LabRequest;
use App\Models\Notification;
use App\Models\Patient;
use App\Models\PatientRecord;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * Doctor / Nurse / Laboratory chat.
 *  - one-to-one (direct) or group conversations
 *  - each conversation can be linked to one or more patients (live status panel)
 *  - text messages + file sharing (stored privately, only members can open files)
 */
class ChatController extends Controller
{
    private const FILE_RULE = 'file|max:10240|mimes:jpg,jpeg,png,gif,webp,pdf,doc,docx,xls,xlsx,csv,txt';

    private function ensureChatRole(): void
    {
        abort_unless(in_array(getRoleName(), ChatConversation::ROLES, true), 403, 'Chat is available for doctors, nurses, laboratory and cashier staff.');
    }

    private function ensureMember(ChatConversation $conversation): void
    {
        $this->ensureChatRole();
        abort_unless($conversation->hasParticipant(auth()->id()), 403);
    }

    /** users that can be added to a chat (doctor, nurse, laboratory, cashier), grouped by role */
    private function chatUsers()
    {
        return User::with('role')
            ->whereHas('role', fn ($q) => $q->whereIn('name', ChatConversation::ROLES))
            ->where('id', '!=', auth()->id())
            ->where('status', 1)
            ->orderBy('first_name')
            ->get()
            ->groupBy(fn ($u) => $u->role?->name ?? 'other');
    }

    /*
    |--------------------------------------------------------------------------
    | INBOX + NEW CHAT FORM
    |--------------------------------------------------------------------------
    */
    public function index(Request $request)
    {
        $this->ensureChatRole();
        $me = auth()->id();

        $conversations = ChatConversation::forUser($me)
            ->with(['participants.role', 'patients', 'latestMessage.user'])
            ->when(trim((string) $request->q) !== '', function ($q) use ($request) {
                $term = '%' . trim($request->q) . '%';
                $q->where(function ($w) use ($term) {
                    $w->where('title', 'like', $term)
                        ->orWhereHas('patients', fn ($p) => $p->where('first_name', 'like', $term)
                            ->orWhere('last_name', 'like', $term)->orWhere('patient_code', 'like', $term))
                        ->orWhereHas('participants', fn ($u) => $u->where('first_name', 'like', $term)
                            ->orWhere('last_name', 'like', $term));
                });
            })
            ->orderByDesc(DB::raw('COALESCE(last_message_at, chat_conversations.created_at)'))
            ->paginate(30)
            ->withQueryString();

        // prefill for "Discuss" buttons: ?new=1&users[]=..&patients[]=..&lab_request=..
        $prefillUsers = collect((array) $request->input('users', []))->map(fn ($v) => (int) $v)->filter()->all();
        $prefillPatients = Patient::whereIn('id', (array) $request->input('patients', []))->get();
        $prefillLab = $request->lab_request ? LabRequest::with('items.labTest')->find($request->lab_request) : null;

        return view('chat.index', [
            'conversations' => $conversations,
            'users' => $this->chatUsers(),
            'openNew' => $request->boolean('new'),
            'prefillUsers' => $prefillUsers,
            'prefillPatients' => $prefillPatients,
            'prefillLab' => $prefillLab,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | START A CONVERSATION
    |--------------------------------------------------------------------------
    */
    public function store(Request $request)
    {
        $this->ensureChatRole();
        $me = auth()->id();

        $data = $request->validate([
            'users' => 'required|array|min:1',
            'users.*' => 'integer|exists:users,id',
            'patients' => 'nullable|array',
            'patients.*' => 'integer|exists:patients,id',
            'title' => 'nullable|string|max:150',
            'body' => 'nullable|string|max:5000',
            'lab_request_id' => 'nullable|integer|exists:lab_requests,id',
            'files' => 'nullable|array|max:5',
            'files.*' => self::FILE_RULE,
        ]);

        // only doctor / nurse / laboratory accounts can be added
        $userIds = User::whereIn('id', $data['users'])
            ->whereHas('role', fn ($q) => $q->whereIn('name', ChatConversation::ROLES))
            ->where('id', '!=', $me)
            ->pluck('id')->all();

        if (! $userIds) {
            return back()->withInput()->with('error', 'Please choose at least one doctor, nurse or lab member.');
        }

        $patientIds = $data['patients'] ?? [];
        $isDirect = count($userIds) === 1 && blank($data['title'] ?? null);

        $conversation = DB::transaction(function () use ($isDirect, $userIds, $me, $data, $patientIds) {

            $conversation = null;

            // one-to-one: reuse the existing chat between the same two people
            if ($isDirect) {
                $conversation = ChatConversation::where('type', 'direct')
                    ->whereHas('participants', fn ($q) => $q->where('users.id', $me))
                    ->whereHas('participants', fn ($q) => $q->where('users.id', $userIds[0]))
                    ->withCount('participants')
                    ->get()
                    ->firstWhere('participants_count', 2);
            }

            if (! $conversation) {
                $conversation = ChatConversation::create([
                    'type' => $isDirect ? 'direct' : 'group',
                    'title' => $data['title'] ?? null,
                    'created_by' => $me,
                    'last_message_at' => now(),
                ]);

                $conversation->participants()->attach(array_merge([$me], $userIds));
                $conversation->markReadBy($me);

                $this->notify($userIds, 'New chat', auth()->user()->first_name . ' started a conversation', $conversation);
            }

            if ($patientIds) {
                $conversation->patients()->syncWithoutDetaching($patientIds);
            }

            return $conversation;
        });

        if (filled($data['body'] ?? null) || $request->hasFile('files') || ! empty($data['lab_request_id'])) {
            $this->createMessage($conversation, $request, $data['lab_request_id'] ?? null, $patientIds[0] ?? null);
        }

        return redirect()->route('chat.show', $conversation);
    }

    /*
    |--------------------------------------------------------------------------
    | CONVERSATION
    |--------------------------------------------------------------------------
    */
    public function show(ChatConversation $conversation)
    {
        $this->ensureMember($conversation);
        $me = auth()->id();

        $conversation->load(['participants.role', 'patients']);

        $messages = $conversation->messages()
            ->with(['user.role', 'attachments', 'patient', 'labRequest.items.labTest', 'labRequest.items.laboratoryResult'])
            ->latest('id')->take(150)->get()->reverse()->values();

        $conversation->markReadBy($me);

        $patientStatus = $conversation->patients->map(fn ($p) => $this->patientStatus($p));

        $memberIds = $conversation->participants->pluck('id');
        $addableUsers = $this->chatUsers()->map(fn ($g) => $g->whereNotIn('id', $memberIds))->filter->isNotEmpty();

        return view('chat.show', compact('conversation', 'messages', 'patientStatus', 'addableUsers'));
    }

    /** new messages since ?after=<id> (auto refresh every few seconds) */
    public function poll(Request $request, ChatConversation $conversation)
    {
        $this->ensureMember($conversation);

        $messages = $conversation->messages()
            ->with(['user.role', 'attachments', 'patient', 'labRequest.items.labTest', 'labRequest.items.laboratoryResult'])
            ->where('id', '>', (int) $request->after)
            ->orderBy('id')->take(100)->get();

        if ($messages->isNotEmpty()) {
            $conversation->markReadBy(auth()->id());
        }

        return response()->json([
            'html' => $messages->map(fn ($m) => view('chat.partials.message', ['m' => $m])->render())->implode(''),
            'last_id' => $messages->max('id') ?? (int) $request->after,
            'unread_total' => ChatConversation::unreadCountFor(auth()->id()),
        ]);
    }

    public function send(Request $request, ChatConversation $conversation)
    {
        $this->ensureMember($conversation);

        $request->validate([
            'body' => 'nullable|string|max:5000',
            'patient_id' => 'nullable|integer|exists:patients,id',
            'lab_request_id' => 'nullable|integer|exists:lab_requests,id',
            'files' => 'nullable|array|max:5',
            'files.*' => self::FILE_RULE,
        ]);

        if (blank($request->body) && ! $request->hasFile('files') && ! $request->lab_request_id) {
            return $request->expectsJson()
                ? response()->json(['error' => 'Write a message or attach a file.'], 422)
                : back()->with('error', 'Write a message or attach a file.');
        }

        $message = $this->createMessage($conversation, $request, $request->lab_request_id, $request->patient_id);

        if ($request->expectsJson()) {
            $message->load(['user.role', 'attachments', 'patient', 'labRequest.items.labTest', 'labRequest.items.laboratoryResult']);

            return response()->json([
                'id' => $message->id,
                'html' => view('chat.partials.message', ['m' => $message])->render(),
            ]);
        }

        return redirect()->route('chat.show', $conversation);
    }

    public function addParticipants(Request $request, ChatConversation $conversation)
    {
        $this->ensureMember($conversation);

        $request->validate(['users' => 'required|array|min:1', 'users.*' => 'integer|exists:users,id']);

        $ids = User::whereIn('id', $request->users)
            ->whereHas('role', fn ($q) => $q->whereIn('name', ChatConversation::ROLES))
            ->pluck('id')->all();

        $conversation->participants()->syncWithoutDetaching($ids);

        if ($conversation->type === 'direct' && $conversation->participants()->count() > 2) {
            $conversation->update(['type' => 'group']);
        }

        $names = User::whereIn('id', $ids)->get()->map(fn ($u) => $u->first_name . ' ' . $u->last_name)->implode(', ');
        $this->systemMessage($conversation, auth()->user()->first_name . ' added ' . $names);
        $this->notify($ids, 'New chat', auth()->user()->first_name . ' added you to a conversation', $conversation);

        return back()->with('success', 'Members added.');
    }

    public function addPatients(Request $request, ChatConversation $conversation)
    {
        $this->ensureMember($conversation);

        $request->validate(['patients' => 'required|array|min:1', 'patients.*' => 'integer|exists:patients,id']);

        $conversation->patients()->syncWithoutDetaching($request->patients);

        $names = Patient::whereIn('id', $request->patients)->get()
            ->map(fn ($p) => $p->first_name . ' ' . $p->last_name . ' (' . $p->patient_code . ')')->implode(', ');
        $this->systemMessage($conversation, auth()->user()->first_name . ' linked patient(s): ' . $names);

        return back()->with('success', 'Patient(s) linked to this conversation.');
    }

    public function rename(Request $request, ChatConversation $conversation)
    {
        $this->ensureMember($conversation);
        $request->validate(['title' => 'nullable|string|max:150']);
        $conversation->update(['title' => $request->title ?: null]);

        return back();
    }

    public function leave(ChatConversation $conversation)
    {
        $this->ensureMember($conversation);
        $conversation->participants()->detach(auth()->id());
        $this->systemMessage($conversation, auth()->user()->first_name . ' left the conversation');

        return redirect()->route('chat.index')->with('success', 'You left the conversation.');
    }

    /*
    |--------------------------------------------------------------------------
    | FILES (private: only members of the conversation can open them)
    |--------------------------------------------------------------------------
    */
    public function attachment(Request $request, ChatAttachment $attachment)
    {
        $this->ensureMember($attachment->message->conversation);

        abort_unless(Storage::disk('local')->exists($attachment->path), 404);

        $inline = $request->boolean('inline') && ($attachment->isImage() || $attachment->mime_type === 'application/pdf');

        return $inline
            ? response()->file(Storage::disk('local')->path($attachment->path), [
                'Content-Type' => $attachment->mime_type,
                'Content-Disposition' => 'inline; filename="' . addslashes($attachment->original_name) . '"',
            ])
            : Storage::disk('local')->download($attachment->path, $attachment->original_name);
    }

    /*
    |--------------------------------------------------------------------------
    | SMALL JSON HELPERS
    |--------------------------------------------------------------------------
    */
    public function searchPatients(Request $request)
    {
        $this->ensureChatRole();
        $words = preg_split('/\s+/', trim((string) $request->q), -1, PREG_SPLIT_NO_EMPTY);

        if (! $words) {
            return response()->json([]);
        }

        $q = Patient::query();
        foreach ($words as $w) {
            $q->where(fn ($x) => $x->where('first_name', 'like', "%$w%")->orWhere('middle_name', 'like', "%$w%")
                ->orWhere('last_name', 'like', "%$w%")->orWhere('patient_code', 'like', "%$w%")->orWhere('phone', 'like', "%$w%"));
        }

        return response()->json(
            $q->orderByDesc('created_at')->take(20)->get()->map(fn ($p) => [
                'id' => $p->id,
                'label' => trim("$p->first_name $p->middle_name $p->last_name") . " - $p->patient_code" . ($p->age ? " ($p->age yrs)" : ''),
            ])
        );
    }

    public function unreadCount()
    {
        return response()->json(['count' => auth()->check() ? ChatConversation::unreadCountFor(auth()->id()) : 0]);
    }

    /*
    |--------------------------------------------------------------------------
    | INTERNALS
    |--------------------------------------------------------------------------
    */
    private function createMessage(ChatConversation $conversation, Request $request, $labRequestId = null, $patientId = null): ChatMessage
    {
        $me = auth()->id();

        if ($labRequestId && ! $patientId) {
            $patientId = LabRequest::whereKey($labRequestId)->value('patient_id');
        }

        // who had nothing unread before this message -> gets one bell notification
        $quietUsers = $conversation->participants()->where('users.id', '!=', $me)->get()
            ->filter(fn ($u) => $conversation->unreadFor($u->id) === 0)->pluck('id')->all();

        $message = DB::transaction(function () use ($conversation, $request, $me, $labRequestId, $patientId) {

            $message = $conversation->messages()->create([
                'user_id' => $me,
                'body' => $request->body,
                'patient_id' => $patientId,
                'lab_request_id' => $labRequestId,
            ]);

            foreach ((array) $request->file('files', []) as $file) {
                $path = $file->store('chat/' . $conversation->id, 'local');

                $message->attachments()->create([
                    'original_name' => $file->getClientOriginalName(),
                    'path' => $path,
                    'mime_type' => $file->getMimeType(),
                    'size' => $file->getSize(),
                ]);
            }

            if ($patientId) {
                $conversation->patients()->syncWithoutDetaching([$patientId]);
            }

            $conversation->update(['last_message_at' => now()]);

            return $message;
        });

        $conversation->markReadBy($me);

        $this->notify($quietUsers, 'New message', auth()->user()->first_name . ': ' . \Illuminate\Support\Str::limit($request->body ?: 'sent a file', 60), $conversation);

        return $message;
    }

    private function systemMessage(ChatConversation $conversation, string $text): void
    {
        $conversation->messages()->create(['user_id' => null, 'body' => $text]);
        $conversation->update(['last_message_at' => now()]);
        $conversation->markReadBy(auth()->id());
    }

    private function notify(array $userIds, string $title, string $text, ChatConversation $conversation): void
    {
        foreach (array_unique($userIds) as $uid) {
            Notification::create([
                'user_id' => $uid,
                'title' => $title,
                'message' => $text,
                'url' => route('chat.show', $conversation),
                'is_read' => 0,
            ]);
        }
    }

    /** live status of one patient for the side panel */
    private function patientStatus(Patient $patient): array
    {
        $visit = $patient->currentActivation()->first();

        $record = PatientRecord::where('patient_id', $patient->id)->latest()->first();

        $diagnosis = Diagnosis::whereHas('encounter', fn ($q) => $q->where('patient_id', $patient->id))
            ->latest()->first();

        $labs = LabRequest::with(['items.labTest', 'items.laboratoryResult'])
            ->where('patient_id', $patient->id)
            ->latest()->take(3)->get();

        $visitText = null;
        if ($visit) {
            $visitText = [
                'waiting' => 'Waiting for nurse',
                'nurse_done' => 'Waiting for doctor',
                'doctor_done' => 'Seen by doctor',
                'completed' => 'Completed',
            ][$visit->status] ?? ucfirst((string) $visit->status);
        }

        return compact('patient', 'visit', 'visitText', 'record', 'diagnosis', 'labs');
    }
}
