<?php

namespace App\Support;

use App\Models\LabRequest;
use App\Models\MedicationRequest;
use App\Models\Notification;
use App\Models\Patient;
use Illuminate\Support\Carbon;

/**
 * Where should a click on a notification go?
 *
 * New notifications already store the detail link. Older ones only point to a
 * list page (and many have no record number), so this works out the record:
 *  - from "#1234" in the message, or
 *  - from the patient name in the message, or
 *  - from the record created / paid at the same moment as the notification.
 */
class NotificationLink
{
    /** list pages that should be turned into a detail page */
    private const LIST_PATHS = [
        '/doctor/lab/results', '/nurse/patients', '/cashier/lab-orders',
        '/laboratorist/lab', '/cashier/medication', '/pharmacy/medication',
    ];

    public static function resolve(Notification $n): ?string
    {
        $stored = self::localPath($n->url);

        // stored link is already a detail page (or a chat): use it
        if ($stored && ! self::isListPage($stored)) {
            return $stored;
        }

        $detail = self::detailFor($n);

        return $detail ?? $stored;
    }

    private static function detailFor(Notification $n): ?string
    {
        $role = getRoleName();
        $title = strtolower(trim((string) $n->title));
        $msg = (string) $n->message;
        $at = Carbon::parse($n->created_at);
        $id = preg_match('/#\s*(\d+)/', $msg, $m) ? (int) $m[1] : null;

        switch ($title) {

            case 'lab results':
                $lab = $id ? LabRequest::find($id) : null;
                if (! $lab) {
                    return null;
                }
                if ($role === 'laboratory') {
                    return route('laboratorist.lab.show', $lab->id, false);
                }
                // result page is only open to the doctor who requested the test
                return $lab->doctor_id === auth()->id()
                    ? route('doctor.lab.result.show', $lab->id, false)
                    : route('doctor.lab.results', ['search' => $lab->id], false);

            case 'new patient':
            case 'patient activated':
            case 'patient reactivated':
                $patient = self::patientFromMessage($msg, $at, $title !== 'new patient');
                if (! $patient) {
                    return null;
                }
                return $role === 'nurse'
                    ? route('nurse.assessment.create', $patient->id, false)
                    : route('patients.show', $patient->id, false);

            case 'new lab request':
                $lab = $id ? LabRequest::find($id) : self::closest(LabRequest::query(), 'created_at', $at);
                return $lab
                    ? route('cashier.lab.index', ['search' => optional($lab->patient)->patient_code], false)
                    : null;

            case 'payment request received':
                $lab = $id ? LabRequest::find($id) : self::closest(LabRequest::query(), 'paid_at', $at);
                return $lab ? route('laboratorist.lab.show', $lab->id, false) : null;

            case 'new medication request':
                $med = $id ? MedicationRequest::find($id) : self::closest(MedicationRequest::query(), 'created_at', $at);
                return $med
                    ? route('cashier.medication.index', ['search' => optional($med->patient)->patient_code], false)
                    : null;

            case 'payment received':
                $med = $id ? MedicationRequest::find($id) : self::closest(MedicationRequest::query(), 'paid_at', $at);
                return $med ? route('pharmacy.medication.show', $med->id, false) : null;
        }

        return null;
    }

    /** "New Patient Iman Muhammed" / "Returning patient Iman Muhammed" -> patient */
    private static function patientFromMessage(string $msg, Carbon $at, bool $returning): ?Patient
    {
        $name = trim(preg_replace('/^(new patient|returning patient)\s*/i', '', $msg));
        $parts = preg_split('/\s+/', $name, 2);

        if (count($parts) < 2) {
            return null;
        }

        [$first, $last] = $parts;

        $query = Patient::where('first_name', $first)->where('last_name', $last);

        if ($returning) {
            // the patient whose visit was opened at that moment
            $hit = (clone $query)->whereHas('activations', fn ($q) => $q->whereBetween('created_at', [
                $at->copy()->subMinutes(10), $at->copy()->addMinutes(10),
            ]))->first();

            if ($hit) {
                return $hit;
            }
        }

        // the one registered closest to the notification time
        return $query->orderByRaw('ABS(TIMESTAMPDIFF(SECOND, created_at, ?))', [$at])->first();
    }

    /** record whose timestamp is closest to the notification (within 15 minutes) */
    private static function closest($query, string $column, Carbon $at)
    {
        return $query->whereNotNull($column)
            ->whereBetween($column, [$at->copy()->subMinutes(15), $at->copy()->addMinutes(2)])
            ->orderByRaw("ABS(TIMESTAMPDIFF(SECOND, $column, ?))", [$at])
            ->first();
    }

    /** keep only links to this application, as a relative path */
    private static function localPath(?string $url): ?string
    {
        $url = (string) $url;
        if ($url === '') {
            return null;
        }

        $host = parse_url($url, PHP_URL_HOST);
        if ($host !== null && $host !== request()->getHost()) {
            return null;
        }

        $path = parse_url($url, PHP_URL_PATH) ?: '/';
        $query = parse_url($url, PHP_URL_QUERY);

        return $path . ($query ? '?' . $query : '');
    }

    private static function isListPage(string $path): bool
    {
        $plain = rtrim(strtok($path, '?'), '/');

        return in_array($plain, self::LIST_PATHS, true) && ! str_contains($path, '?');
    }
}
