@extends('layouts.app')
@section('title', 'Attendees')

@section('content')
<<<<<<< HEAD
@php($checkedIn = $event->attendees->filter(fn ($attendee) => $attendee->pivot->checked_in_at)->count())
<a href="{{ route('manage.events.index') }}" class="text-sm text-indigo-600 hover:underline">&larr; Manage events</a>

<div class="mt-3 flex flex-wrap items-start justify-between gap-4">
    <div>
        <h1 class="text-3xl font-bold">{{ $event->title }}</h1>
        <p class="text-slate-500">
            {{ $event->organizerName() }} &middot; {{ $event->start_date->format('D, M j Y · H:i') }} &middot; {{ $event->location }}
            &middot; {{ $event->registrations_count }} / {{ $event->capacity }} registered
            &middot; {{ $checkedIn }} checked in
        </p>
    </div>
    <a href="{{ route('manage.checkin.index') }}" class="rounded-xl bg-navy px-5 py-2.5 font-semibold text-white transition hover:bg-indigo-500">Scan tickets</a>
</div>

<div class="mt-6 bg-white rounded-lg shadow-sm overflow-x-auto">
=======
<a href="{{ route('manage.events.index') }}" class="text-sm text-indigo-600 hover:underline">&larr; Manage events</a>

<h1 class="text-3xl font-bold mt-3">{{ $event->title }}</h1>
<p class="text-slate-500 mb-6">
    {{ $event->organizerName() }} &middot; {{ $event->start_date->format('D, M j Y · H:i') }} &middot; {{ $event->location }}
    &middot; {{ $event->registrations_count }} / {{ $event->capacity }} registered
</p>

<div class="bg-white rounded-lg shadow-sm overflow-x-auto">
>>>>>>> cd7b006f4296d15abf02673323cd3111028d8ab2
    <table class="w-full text-sm text-left">
        <thead class="bg-slate-100 text-slate-600">
            <tr>
                <th class="px-4 py-3">Name</th>
                <th class="px-4 py-3">Email</th>
                <th class="px-4 py-3">Registered on</th>
<<<<<<< HEAD
                <th class="px-4 py-3">Check-in</th>
=======
>>>>>>> cd7b006f4296d15abf02673323cd3111028d8ab2
            </tr>
        </thead>
        <tbody class="divide-y">
            @forelse($event->attendees as $attendee)
                <tr>
                    <td class="px-4 py-3 font-medium">{{ $attendee->name }}</td>
                    <td class="px-4 py-3">{{ $attendee->email }}</td>
                    <td class="px-4 py-3">{{ $attendee->pivot->created_at->format('M j Y · H:i') }}</td>
<<<<<<< HEAD
                    <td class="px-4 py-3">
                        @if($attendee->pivot->checked_in_at)
                            <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-bold text-emerald-700">Checked in</span>
                        @else
                            <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-bold text-slate-500">Not yet</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="px-4 py-6 text-center text-slate-500">Nobody has registered yet.</td></tr>
=======
                </tr>
            @empty
                <tr><td colspan="3" class="px-4 py-6 text-center text-slate-500">Nobody has registered yet.</td></tr>
>>>>>>> cd7b006f4296d15abf02673323cd3111028d8ab2
            @endforelse
        </tbody>
    </table>
</div>
@endsection
