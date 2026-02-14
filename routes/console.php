<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('booking:check-no-shows')->everyFiveMinutes();
Schedule::command('booking:flag-reminders')->everyFifteenMinutes();
Schedule::command('loyalty:expire-points')->monthly();
Schedule::command('sessions:flag-stale')->everyThirtyMinutes();
Schedule::command('backup:database')->dailyAt('03:00');
