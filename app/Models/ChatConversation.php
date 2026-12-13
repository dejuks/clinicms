<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class ChatConversation extends Model
{
    /** roles that may use the chat */
    public const ROLES = ['doctor', 'nurse', 'laboratory', 'cashier'];

    protected $fillable = ['type', 'title', 'created_by', 'last_message_at'];

    protected $casts = ['last_message_at' => 'datetime'];

    public function participants()
    {
        return $this->belongsToMany(User::class, 'chat_participants', 'conversation_id', 'user_id')
            ->withPivot('last_read_at')
            ->withTimestamps();
    }

    public function patients()
    {
        return $this->belongsToMany(Patient::class, 'chat_conversation_patient', 'conversation_id', 'patient_id')
            ->withTimestamps();
    }

    public function messages()
    {
        return $this->hasMany(ChatMessage::class, 'conversation_id');
    }

    public function latestMessage()
    {
        return $this->hasOne(ChatMessage::class, 'conversation_id')->latestOfMany();
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function scopeForUser($query, int $userId)
    {
        return $query->whereHas('participants', fn ($q) => $q->where('users.id', $userId));
    }

    public function hasParticipant(int $userId): bool
    {
        return $this->participants()->where('users.id', $userId)->exists();
    }

    /** name shown in the inbox for this user */
    public function displayTitle(int $forUserId): string
    {
        if ($this->title) {
            return $this->title;
        }

        $others = $this->participants->where('id', '!=', $forUserId);

        return $others->map(fn ($u) => trim($u->first_name . ' ' . $u->last_name))->implode(', ') ?: 'Conversation';
    }

    /** number of messages from other people this user has not read yet */
    public function unreadFor(int $userId): int
    {
        $p = $this->participants->firstWhere('id', $userId);
        $since = $p?->pivot?->last_read_at;

        return $this->messages()
            ->where(fn ($q) => $q->whereNull('user_id')->orWhere('user_id', '!=', $userId))
            ->when($since, fn ($q) => $q->where('created_at', '>', $since))
            ->count();
    }

    public function markReadBy(int $userId): void
    {
        DB::table('chat_participants')
            ->where('conversation_id', $this->id)
            ->where('user_id', $userId)
            ->update(['last_read_at' => now(), 'updated_at' => now()]);
    }

    /** total unread messages for the header badge (one query) */
    public static function unreadCountFor(int $userId): int
    {
        return (int) DB::table('chat_messages as m')
            ->join('chat_participants as p', function ($j) use ($userId) {
                $j->on('p.conversation_id', '=', 'm.conversation_id')->where('p.user_id', $userId);
            })
            ->where(fn ($q) => $q->whereNull('m.user_id')->orWhere('m.user_id', '!=', $userId))
            ->where(fn ($q) => $q->whereNull('p.last_read_at')->orWhereColumn('m.created_at', '>', 'p.last_read_at'))
            ->count();
    }
}
