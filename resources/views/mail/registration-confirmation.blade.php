<x-mail::message>
# You're registered, {{ $user->name }}!

You are registered for **{{ $event->title }}**. Here are the details:

- **When:** {{ $event->start_date->format('l, j F Y \a\t H:i') }}
- **Where:** {{ $event->location }}
- **Organised by:** {{ $event->organizerName() }}

<x-mail::button :url="$ticketUrl">
View your ticket
</x-mail::button>

Bring your ticket QR code to check in at the entrance.

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
