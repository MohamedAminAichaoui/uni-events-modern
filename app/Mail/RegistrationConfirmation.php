<?php

namespace App\Mail;

use App\Models\Registration;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/** Sent right after a student registers for an event. */
class RegistrationConfirmation extends Mailable
{
    public function __construct(public Registration $registration)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'You are registered: '.$this->registration->event->title);
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'mail.registration-confirmation',
            with: [
                'user' => $this->registration->user,
                'event' => $this->registration->event,
                'ticketUrl' => route('registrations.ticket', $this->registration->event),
            ],
        );
    }
}
