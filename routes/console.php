<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Daily: close yesterday's open visits and expire cards older than 15 days
\Illuminate\Support\Facades\Schedule::command('patients:expire-cards')->dailyAt('00:05');
