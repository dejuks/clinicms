<?php

namespace App\Console\Commands;

use App\Models\Patient;
use App\Models\PatientActivation;
use Illuminate\Console\Command;

class ExpirePatientCards extends Command
{
    protected $signature = 'patients:expire-cards';

    protected $description = 'Close visits from earlier days and mark cards expired after 15 days';

    public function handle(): int
    {
        $closed = PatientActivation::closeStale();

        $expired = Patient::where('card_status', 'active')
            ->whereNotNull('last_activation_date')
            ->whereDate('last_activation_date', '<', today()->subDays(15))
            ->update(['card_status' => 'expired']);

        $this->info("Closed {$closed} old visit(s), expired {$expired} card(s).");

        return self::SUCCESS;
    }
}
