<?php

namespace App\Mail;

use App\Models\Registration;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/** Sent the day before an event to every registered student. */
class EventReminder extends Mailable
{
    public function __construct(public Registration $registration)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Reminder: '.$this->registration->event->title.' is tomorrow');
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'mail.event-reminder',
            with: [
                'user' => $this->registration->user,
                'event' => $this->registration->event,
                'ticketUrl' => route('registrations.ticket', $this->registration->event),
            ],
        );
    }
}
