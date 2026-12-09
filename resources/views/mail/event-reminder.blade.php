<x-mail::message>
# See you tomorrow, {{ $user->name }}!

This is a reminder that **{{ $event->title }}** takes place tomorrow. Here are the details:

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
