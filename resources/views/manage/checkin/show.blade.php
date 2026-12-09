@extends('layouts.app')
@section('title', 'Ticket check')

@section('content')
<div class="max-w-md mx-auto">
    <a href="{{ route('manage.checkin.index') }}" class="text-sm text-indigo-600 hover:underline">&larr; Scan another ticket</a>

    <div class="card mt-4 p-6">
        @if($registration->checked_in_at)
            <p class="rounded-xl bg-amber-50 px-4 py-3 font-semibold text-amber-800">
                Already used on {{ $registration->checked_in_at->format('j M Y, H:i') }}
            </p>
        @else
            <p class="rounded-xl bg-emerald-50 px-4 py-3 font-semibold text-emerald-700">Valid ticket</p>
        @endif

        <dl class="mt-6 space-y-4 text-sm">
            <div>
                <dt class="text-slate-500">Student</dt>
                <dd class="text-lg font-bold text-navy">{{ $registration->user->name }}</dd>
                <dd class="text-slate-500">{{ $registration->user->email }}</dd>
            </div>
            <div>
                <dt class="text-slate-500">Event</dt>
                <dd class="font-semibold">{{ $registration->event->title }}</dd>
                <dd class="text-slate-500">{{ $registration->event->start_date->format('D j M Y, H:i') }} &middot; {{ $registration->event->location }}</dd>
            </div>
        </dl>

        @if($registration->event->isPast())
            <p class="mt-4 text-sm text-slate-500">Note: this event has already ended.</p>
        @endif

        @unless($registration->checked_in_at)
            <form method="POST" action="{{ route('manage.checkin.store', $registration->ticket_code) }}" class="mt-6">
                @csrf
                <button class="w-full rounded-xl bg-navy px-4 py-3 font-semibold text-white transition hover:bg-indigo-500">Confirm check-in</button>
            </form>
        @endunless

        <a href="{{ route('manage.checkin.index') }}" class="mt-3 block rounded-xl border border-slate-300 px-4 py-3 text-center font-semibold hover:bg-slate-50">Scan next ticket</a>
    </div>
</div>
@endsection
