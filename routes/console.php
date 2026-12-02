<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Housekeeping (needs the standard `* * * * * php artisan schedule:run` cron).
Schedule::command('payments:expire-pending')->dailyAt('03:00');
Schedule::command('backup:run --keep=14')->weeklyOn(0, '02:00');
