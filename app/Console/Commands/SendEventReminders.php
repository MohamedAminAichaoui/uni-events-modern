<?php

namespace App\Console\Commands;

use App\Mail\EventReminder;
use App\Models\Registration;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class SendEventReminders extends Command
{
    protected $signature = 'events:send-reminders {--dry-run : List who would be emailed without sending}';

    protected $description = 'Email a reminder to every student registered for an event that starts tomorrow';

    public function handle(): int
    {
        $tomorrow = now()->addDay();

        $registrations = Registration::with(['user', 'event.club'])
            ->whereNull('reminder_sent_at')
            ->whereHas('event', fn ($q) => $q->whereBetween('start_date', [
                $tomorrow->copy()->startOfDay(),
                $tomorrow->copy()->endOfDay(),
            ]))
            ->get();

        $sent = 0;

        foreach ($registrations as $registration) {
            if ($this->option('dry-run')) {
                $this->line("Would remind {$registration->user->email} about \"{$registration->event->title}\"");

                continue;
            }

            try {
                Mail::to($registration->user)->send(new EventReminder($registration));
                $registration->forceFill(['reminder_sent_at' => now()])->save();
                $sent++;
            } catch (\Throwable $e) {
                // Left unmarked so the next run retries it.
                report($e);
                $this->error("Failed for {$registration->user->email}: {$e->getMessage()}");
            }
        }

        $this->info($this->option('dry-run')
            ? "{$registrations->count()} reminder(s) would be sent."
            : "{$sent} reminder(s) sent.");

        return self::SUCCESS;
    }
}
