@extends('layouts.app')
@section('title', $club->name)

@section('hero')
<section class="hero-bg text-white">
    <div class="max-w-6xl mx-auto px-4 py-10">
        <a href="{{ route('clubs.index') }}" class="text-sm text-slate-300 underline hover:text-white">Back to all clubs</a>
        <div class="mt-6 flex flex-wrap items-center gap-6">
            @if($club->logo_path)
                <img src="{{ $club->logoUrl() }}" alt="Logo for {{ $club->name }}" class="shrink-0 w-24 h-24 rounded-2xl bg-white object-contain p-2 shadow-xl">
            @else
                <div class="shrink-0 w-24 h-24 rounded-2xl bg-white text-navy flex items-center justify-center px-1 text-center font-extrabold text-sm shadow-xl">{{ $club->acronym }}</div>
            @endif
            <div class="flex-1 min-w-[16rem]">
                <h1 class="font-extrabold text-4xl sm:text-5xl leading-tight">{{ $club->name }}</h1>
                <p class="mt-2 text-slate-200">{{ $club->members_count }} members</p>
            </div>
            <div>
                @guest
                    <a href="{{ route('login') }}" class="inline-block rounded-xl bg-gold-500 text-navy font-semibold px-5 py-2.5 hover:bg-gold-400">Log in to join</a>
                @else
                    @if($isMember)
                        <form method="POST" action="{{ route('clubs.leave', $club) }}">
                            @csrf @method('DELETE')
                            <button class="rounded-xl border border-white text-white font-medium px-5 py-2.5 hover:bg-white hover:text-navy">Leave club</button>
                        </form>
                    @else
                        <form method="POST" action="{{ route('clubs.join', $club) }}">
                            @csrf
                            <button class="rounded-xl bg-gold-500 text-navy font-semibold px-5 py-2.5 hover:bg-gold-400">Join club</button>
                        </form>
                    @endif
                @endguest
            </div>
        </div>
    </div>
</section>
@endsection

@section('content')
<div class="max-w-prose">
    <h2 class="font-extrabold text-2xl text-navy">About the club</h2>
    <p class="mt-4 text-lg leading-relaxed">{{ $club->description }}</p>
    @if($club->email)
        <p class="mt-4 text-slate-600">Contact: <a href="mailto:{{ $club->email }}" class="text-navy underline">{{ $club->email }}</a></p>
    @endif
</div>

<h2 class="font-extrabold text-2xl text-navy mt-12 mb-5">Upcoming events</h2>
@if($events->isEmpty())
    <p class="text-slate-600">This club has no upcoming events yet.</p>
@else
    <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
        @foreach($events as $event)
            @include('partials.event-row', ['event' => $event])
        @endforeach
    </div>
@endif
@endsection
