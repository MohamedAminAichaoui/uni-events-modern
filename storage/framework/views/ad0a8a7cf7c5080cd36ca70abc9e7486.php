<?php ($muted = $muted ?? false); ?>
<a href="<?php echo e(route('events.show', $event)); ?>" data-event data-title="<?php echo e(strtolower($event->title.' '.$event->organizerName().' '.$event->location)); ?>" data-cat="<?php echo e($event->category->id); ?>"
   class="card reveal group flex flex-col p-5 <?php echo e($muted ? 'opacity-60' : ''); ?>">
    <div class="relative mb-4 h-44 w-full overflow-hidden rounded-xl bg-gradient-to-br from-navy to-indigo-500">
        <?php if($event->poster_path): ?>
            <img src="<?php echo e($event->posterUrl()); ?>" alt="" aria-hidden="true" class="absolute inset-0 h-full w-full scale-110 object-cover opacity-60 blur-xl">
            <img src="<?php echo e($event->posterUrl()); ?>" alt="Poster for <?php echo e($event->title); ?>" loading="lazy" class="relative h-full w-full object-contain transition duration-300 group-hover:scale-105">
        <?php else: ?>
            <div class="flex h-full w-full items-center justify-center text-5xl font-extrabold text-gold-400/70"><?php echo e(strtoupper(substr($event->category->name, 0, 1))); ?></div>
        <?php endif; ?>
    </div>
    <div class="flex items-start gap-4">
        <div class="shrink-0 w-16 h-[72px] rounded-2xl bg-gradient-to-br from-navy to-indigo-500 text-center flex flex-col justify-center shadow-lg shadow-navy/20 group-hover:scale-105 transition">
            <span class="text-xs font-bold uppercase tracking-wider text-gold-400"><?php echo e($event->start_date->format('M')); ?></span>
            <span class="text-3xl font-extrabold text-white leading-none mt-0.5"><?php echo e($event->start_date->format('j')); ?></span>
        </div>
        <div class="min-w-0 flex-1">
            <span class="inline-block text-xs font-semibold bg-gold-400/20 text-navy rounded-full px-2.5 py-1"><?php echo e($event->category->name); ?></span>
            <h3 class="mt-2 text-lg font-bold text-navy leading-snug group-hover:text-indigo-500 transition"><?php echo e($event->title); ?></h3>
        </div>
    </div>
    <p class="mt-4 text-sm text-slate-600"><?php echo e($event->organizerName()); ?></p>
    <p class="text-sm text-slate-500 mt-1"><?php echo e($event->start_date->format('l, H:i')); ?> · <?php echo e($event->location); ?></p>
    <div class="mt-auto pt-4 flex items-center justify-between">
        <?php if (! ($muted)): ?>
            <span class="text-xs font-bold rounded-full px-3 py-1 <?php echo e($event->isFull() ? 'bg-red-50 text-red-700' : 'bg-emerald-50 text-emerald-700'); ?>">
                <?php echo e($event->isFull() ? 'Full' : $event->seatsLeft().' places left'); ?>

            </span>
        <?php else: ?> <span></span> <?php endif; ?>
        <span class="text-navy text-sm font-semibold group-hover:translate-x-1 transition">View &rarr;</span>
    </div>
</a>
<?php /**PATH C:\laragon\www\uni-events-final\resources\views/partials/event-row.blade.php ENDPATH**/ ?>