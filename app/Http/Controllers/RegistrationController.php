<?php

namespace App\Http\Controllers;

<<<<<<< HEAD
use App\Mail\RegistrationConfirmation;
use App\Models\Event;
use App\Models\Registration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
=======
use App\Models\Event;
use Illuminate\Support\Facades\DB;
>>>>>>> cd7b006f4296d15abf02673323cd3111028d8ab2

class RegistrationController extends Controller
{
    public function index()
    {
        $events = auth()->user()
            ->registeredEvents()
            ->with(['category', 'club'])
            ->orderBy('start_date')
            ->get();

        return view('registrations.index', compact('events'));
    }

<<<<<<< HEAD
    /** The student's ticket with its QR code. */
    public function ticket(Event $event)
    {
        $registration = Registration::where('user_id', auth()->id())
            ->where('event_id', $event->id)
            ->first();

        if (! $registration) {
            return redirect()->route('events.show', $event)->with('error', 'Register for this event to get a ticket.');
        }

        $registration->ensureTicketCode();
        $event->load(['category', 'club']);

        return view('registrations.ticket', compact('event', 'registration'));
    }

=======
>>>>>>> cd7b006f4296d15abf02673323cd3111028d8ab2
    public function store(Event $event)
    {
        $user = auth()->user();

        // Lock the event row so two simultaneous requests cannot take the last seat.
        $error = DB::transaction(function () use ($event, $user) {
            $locked = Event::whereKey($event->id)->lockForUpdate()->first();

            if ($locked->isPast()) {
                return 'This event has already ended.';
            }
            if ($locked->attendees()->whereKey($user->id)->exists()) {
                return 'You are already registered for this event.';
            }
            if ($locked->isFull()) {
                return 'This event is full.';
            }

            $locked->attendees()->attach($user->id);

            return null;
        });

<<<<<<< HEAD
        if (! $error) {
            $this->sendConfirmation($event, $user);
        }

=======
>>>>>>> cd7b006f4296d15abf02673323cd3111028d8ab2
        return back()->with($error ? 'error' : 'success', $error ?? 'You are registered. See you there!');
    }

    public function destroy(Event $event)
    {
        $event->attendees()->detach(auth()->id());

        return back()->with('success', 'Your registration was cancelled.');
    }
<<<<<<< HEAD

    /** A mail failure must never undo or block a successful registration. */
    private function sendConfirmation(Event $event, $user): void
    {
        try {
            $registration = Registration::with(['user', 'event.club'])
                ->where('user_id', $user->id)
                ->where('event_id', $event->id)
                ->firstOrFail();

            Mail::to($user)->send(new RegistrationConfirmation($registration));
        } catch (\Throwable $e) {
            report($e);
        }
    }
=======
>>>>>>> cd7b006f4296d15abf02673323cd3111028d8ab2
}
