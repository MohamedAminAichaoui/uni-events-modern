@extends('layouts.app')
@section('title', 'My registrations')

@section('hero')
<section class="hero-bg text-white">
    <div class="max-w-6xl mx-auto px-4 py-10">
<<<<<<< HEAD
        <h1 class="font-extrabold text-4xl">My registrations</h1>
=======
        <h1 class="font-extrabold text-4xl font-semibold">My registrations</h1>
>>>>>>> cd7b006f4296d15abf02673323cd3111028d8ab2
        <p class="mt-3 text-slate-200">The events you signed up for, soonest first.</p>
    </div>
</section>
@endsection

@section('content')
@if($events->isEmpty())
    <p class="text-slate-600">You have not registered for any event yet. <a href="{{ route('home') }}" class="text-navy font-medium underline">Browse upcoming events</a></p>
@else
    @foreach($events as $event)
        <div class="flex flex-wrap items-center gap-4">
            <div class="flex-1 min-w-[18rem]">
                @include('partials.event-row', ['event' => $event, 'muted' => $event->isPast()])
            </div>
            @if($event->isPast())
                <span class="text-sm text-slate-500">Finished</span>
            @else
<<<<<<< HEAD
                <div class="flex flex-wrap items-center gap-3">
                    <a href="{{ route('registrations.ticket', $event) }}" class="rounded-xl bg-gold-500 px-4 py-2 text-sm font-bold text-navy transition hover:bg-gold-400">View ticket</a>
                    <form method="POST" action="{{ route('registrations.destroy', $event) }}">
                        @csrf @method('DELETE')
                        <button class="rounded-xl border border-red-700 px-4 py-2 text-sm font-medium text-red-700 hover:bg-red-50">Cancel registration</button>
                    </form>
                </div>
=======
                <form method="POST" action="{{ route('registrations.destroy', $event) }}">
                    @csrf @method('DELETE')
                    <button class="text-sm border border-red-700 text-red-700 font-medium px-3 py-2 hover:bg-red-50">Cancel registration</button>
                </form>
>>>>>>> cd7b006f4296d15abf02673323cd3111028d8ab2
            @endif
        </div>
    @endforeach
@endif
@endsection
