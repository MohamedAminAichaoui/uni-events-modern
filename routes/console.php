<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
<<<<<<< HEAD
use Illuminate\Support\Facades\Schedule;
=======
>>>>>>> cd7b006f4296d15abf02673323cd3111028d8ab2

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');
<<<<<<< HEAD

// Day-before event reminders. Requires the Laravel scheduler to be running
// (`php artisan schedule:work` locally, or a cron entry calling `schedule:run` every minute).
Schedule::command('events:send-reminders')->dailyAt('09:00');
=======
>>>>>>> cd7b006f4296d15abf02673323cd3111028d8ab2
