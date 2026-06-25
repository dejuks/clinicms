<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('app:expire-patient-cards')]
#[Description('Command description')]
class ExpirePatientCards extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        //
    }
}
