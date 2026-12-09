<?php

namespace Tests\Feature;

use App\Mail\EventReminder;
use App\Mail\RegistrationConfirmation;
use App\Models\Category;
use App\Models\Event;
use App\Models\Registration;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class EmailNotificationsTest extends TestCase
{
    use RefreshDatabase;

    private function makeEvent($start, int $capacity = 30): Event
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        return Event::create([
            'title' => 'Robot showcase',
            'description' => 'Student projects.',
            'start_date' => $start,
            'end_date' => $start->copy()->addHours(2),
            'location' => 'Main hall',
            'capacity' => $capacity,
            'category_id' => Category::firstOrCreate(['name' => 'Technology'])->id,
            'created_by' => $admin->id,
        ]);
    }

    public function test_confirmation_is_sent_when_a_student_registers(): void
    {
        Mail::fake();
        $student = User::factory()->create();
        $event = $this->makeEvent(now()->addDays(5));

        $this->actingAs($student)->post(route('registrations.store', $event))->assertSessionHas('success');

        Mail::assertSent(RegistrationConfirmation::class, fn ($m) => $m->hasTo($student->email)
            && $m->registration->event_id === $event->id);
        Mail::assertSentCount(1);
    }

    public function test_confirmation_renders_event_details(): void
    {
        $student = User::factory()->create();
        $event = $this->makeEvent(now()->addDays(5));
        $registration = Registration::create(['user_id' => $student->id, 'event_id' => $event->id]);

        (new RegistrationConfirmation($registration))
            ->assertSeeInHtml('Robot showcase')
            ->assertSeeInHtml('Main hall')
            ->assertSeeInHtml(route('registrations.ticket', $event));
    }

    public function test_no_confirmation_when_registration_is_refused(): void
    {
        Mail::fake();
        $student = User::factory()->create();
        $other = User::factory()->create();
        $event = $this->makeEvent(now()->addDays(5), capacity: 1);
        Registration::create(['user_id' => $other->id, 'event_id' => $event->id]);

        $this->actingAs($student)->post(route('registrations.store', $event))->assertSessionHas('error');

        Mail::assertNothingSent();
    }

    public function test_registration_still_succeeds_if_the_mail_fails(): void
    {
        Mail::shouldReceive('to')->andThrow(new \RuntimeException('SMTP down'));
        $student = User::factory()->create();
        $event = $this->makeEvent(now()->addDays(5));

        $this->actingAs($student)->post(route('registrations.store', $event))->assertSessionHas('success');

        $this->assertDatabaseHas('registrations', ['user_id' => $student->id, 'event_id' => $event->id]);
    }

    public function test_reminders_go_only_to_registrations_for_events_starting_tomorrow(): void
    {
        Mail::fake();
        $student = User::factory()->create();
        $tomorrow = $this->makeEvent(now()->addDay()->setTime(18, 0));
        $later = $this->makeEvent(now()->addDays(3));
        $today = $this->makeEvent(now()->setTime(23, 0));
        foreach ([$tomorrow, $later, $today] as $e) {
            Registration::create(['user_id' => $student->id, 'event_id' => $e->id]);
        }

        $this->artisan('events:send-reminders')->assertSuccessful();

        Mail::assertSent(EventReminder::class, 1);
        Mail::assertSent(EventReminder::class, fn ($m) => $m->registration->event_id === $tomorrow->id);
    }

    public function test_reminder_is_sent_only_once(): void
    {
        Mail::fake();
        $student = User::factory()->create();
        $event = $this->makeEvent(now()->addDay()->setTime(18, 0));
        $registration = Registration::create(['user_id' => $student->id, 'event_id' => $event->id]);

        $this->artisan('events:send-reminders')->assertSuccessful();
        $this->artisan('events:send-reminders')->assertSuccessful();

        Mail::assertSent(EventReminder::class, 1);
        $this->assertNotNull($registration->fresh()->reminder_sent_at);
    }

    public function test_dry_run_sends_nothing_and_marks_nothing(): void
    {
        Mail::fake();
        $student = User::factory()->create();
        $event = $this->makeEvent(now()->addDay()->setTime(18, 0));
        $registration = Registration::create(['user_id' => $student->id, 'event_id' => $event->id]);

        $this->artisan('events:send-reminders --dry-run')->expectsOutputToContain($student->email)->assertSuccessful();

        Mail::assertNothingSent();
        $this->assertNull($registration->fresh()->reminder_sent_at);
    }

    public function test_cancelled_registration_gets_no_reminder(): void
    {
        Mail::fake();
        $student = User::factory()->create();
        $event = $this->makeEvent(now()->addDay()->setTime(18, 0));
        Registration::create(['user_id' => $student->id, 'event_id' => $event->id]);

        $this->actingAs($student)->delete(route('registrations.destroy', $event));
        $this->artisan('events:send-reminders')->assertSuccessful();

        Mail::assertNothingSent();
    }
}
