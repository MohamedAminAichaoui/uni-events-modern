<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Day-before event reminders. Requires the Laravel scheduler to be running
// (`php artisan schedule:work` locally, or a cron entry calling `schedule:run` every minute).
Schedule::command('events:send-reminders')->dailyAt('09:00');
