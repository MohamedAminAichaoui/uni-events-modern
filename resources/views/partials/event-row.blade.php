@php($muted = $muted ?? false)
<a href="{{ route('events.show', $event) }}" data-event data-title="{{ strtolower($event->title.' '.$event->organizerName().' '.$event->location) }}" data-cat="{{ $event->category->id }}"
   class="card reveal group flex flex-col p-5 {{ $muted ? 'opacity-60' : '' }}">
<<<<<<< HEAD
    <div class="relative mb-4 h-44 w-full overflow-hidden rounded-xl bg-gradient-to-br from-navy to-indigo-500">
        @if($event->poster_path)
            <img src="{{ $event->posterUrl() }}" alt="" aria-hidden="true" class="absolute inset-0 h-full w-full scale-110 object-cover opacity-60 blur-xl">
            <img src="{{ $event->posterUrl() }}" alt="Poster for {{ $event->title }}" loading="lazy" class="relative h-full w-full object-contain transition duration-300 group-hover:scale-105">
        @else
            <div class="flex h-full w-full items-center justify-center text-5xl font-extrabold text-gold-400/70">{{ strtoupper(substr($event->category->name, 0, 1)) }}</div>
        @endif
    </div>
=======
>>>>>>> cd7b006f4296d15abf02673323cd3111028d8ab2
    <div class="flex items-start gap-4">
        <div class="shrink-0 w-16 h-[72px] rounded-2xl bg-gradient-to-br from-navy to-indigo-500 text-center flex flex-col justify-center shadow-lg shadow-navy/20 group-hover:scale-105 transition">
            <span class="text-xs font-bold uppercase tracking-wider text-gold-400">{{ $event->start_date->format('M') }}</span>
            <span class="text-3xl font-extrabold text-white leading-none mt-0.5">{{ $event->start_date->format('j') }}</span>
        </div>
        <div class="min-w-0 flex-1">
            <span class="inline-block text-xs font-semibold bg-gold-400/20 text-navy rounded-full px-2.5 py-1">{{ $event->category->name }}</span>
            <h3 class="mt-2 text-lg font-bold text-navy leading-snug group-hover:text-indigo-500 transition">{{ $event->title }}</h3>
        </div>
    </div>
    <p class="mt-4 text-sm text-slate-600">{{ $event->organizerName() }}</p>
    <p class="text-sm text-slate-500 mt-1">{{ $event->start_date->format('l, H:i') }} · {{ $event->location }}</p>
    <div class="mt-auto pt-4 flex items-center justify-between">
        @unless($muted)
            <span class="text-xs font-bold rounded-full px-3 py-1 {{ $event->isFull() ? 'bg-red-50 text-red-700' : 'bg-emerald-50 text-emerald-700' }}">
                {{ $event->isFull() ? 'Full' : $event->seatsLeft().' places left' }}
            </span>
        @else <span></span> @endunless
        <span class="text-navy text-sm font-semibold group-hover:translate-x-1 transition">View &rarr;</span>
    </div>
</a>
