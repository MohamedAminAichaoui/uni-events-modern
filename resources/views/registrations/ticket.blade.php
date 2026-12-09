@extends('layouts.app')
@section('title', 'My ticket')

@section('content')
@php($checkInUrl = route('manage.checkin.show', $registration->ticket_code))
<div class="max-w-md mx-auto">
    <a href="{{ route('registrations.index') }}" class="text-sm text-indigo-600 hover:underline">&larr; My registrations</a>

    <div class="mt-4 overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-2xl">
        <div class="hero-bg p-6 text-white">
            <p class="text-xs font-bold uppercase tracking-widest text-gold-400">Event ticket</p>
            <h1 class="mt-2 text-2xl font-extrabold leading-snug">{{ $event->title }}</h1>
            <p class="mt-1 text-sm text-slate-300">{{ $event->organizerName() }}</p>
        </div>

        <div class="space-y-3 p-6 text-sm">
            <div class="flex justify-between gap-4"><span class="text-slate-500">Name</span><span class="font-semibold text-right">{{ auth()->user()->name }}</span></div>
            <div class="flex justify-between gap-4"><span class="text-slate-500">Date</span><span class="font-semibold text-right">{{ $event->start_date->format('D j M Y, H:i') }}</span></div>
            <div class="flex justify-between gap-4"><span class="text-slate-500">Location</span><span class="font-semibold text-right">{{ $event->location }}</span></div>
        </div>

        <div class="border-t-2 border-dashed border-slate-200 p-6 text-center">
            @if($registration->checked_in_at)
                <p class="mb-4 rounded-xl bg-emerald-50 px-4 py-3 font-semibold text-emerald-700">
                    Checked in on {{ $registration->checked_in_at->format('j M Y, H:i') }}
                </p>
            @else
                <p class="mb-4 text-sm text-slate-500">Show this QR code at the entrance.</p>
            @endif

            <div id="qr" class="mx-auto flex h-[236px] w-[236px] items-center justify-center rounded-2xl border border-slate-200 bg-white p-2"></div>

            <p class="mt-4 text-xs uppercase tracking-widest text-slate-400">Ticket code</p>
            <p class="font-mono text-lg font-bold tracking-widest text-navy">{{ $registration->ticket_code }}</p>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
    new QRCode(document.getElementById('qr'), {
        text: @json($checkInUrl),
        width: 220,
        height: 220,
        colorDark: '#1b2a4a',
        colorLight: '#ffffff',
        correctLevel: QRCode.CorrectLevel.M
    });
</script>
@endpush
