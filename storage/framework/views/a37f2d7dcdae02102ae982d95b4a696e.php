<?php $__env->startSection('title', $event->title); ?>

<?php $__env->startSection('hero'); ?>
<section class="hero-bg text-white">
    <div class="max-w-6xl mx-auto px-4 py-10">
        <a href="<?php echo e(route('home')); ?>" class="text-sm text-slate-300 underline hover:text-white">Back to all events</a>
        <p class="mt-6">
            <span class="inline-block rounded-full border border-gold-400 text-gold-400 text-sm px-3 py-1"><?php echo e($event->category->name); ?></span>
        </p>
        <h1 class="font-extrabold text-4xl sm:text-5xl leading-tight mt-3 max-w-3xl"><?php echo e($event->title); ?></h1>
        <p class="mt-3 text-slate-200">
            Organised by
            <?php if($event->club): ?>
                <a href="<?php echo e(route('clubs.show', $event->club)); ?>" class="underline hover:text-white"><?php echo e($event->club->name); ?></a>
            <?php else: ?>
                the university administration
            <?php endif; ?>
        </p>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<?php ($taken = min(100, (int) round($event->registrations_count / max(1, $event->capacity) * 100))); ?>
<div class="grid gap-12 lg:grid-cols-3">
    <div class="lg:col-span-2">
        <?php if($event->poster_path): ?>
            <div class="relative mb-8 overflow-hidden rounded-3xl bg-navy shadow-xl">
                <img src="<?php echo e($event->posterUrl()); ?>" alt="" aria-hidden="true" class="absolute inset-0 h-full w-full scale-110 object-cover opacity-50 blur-2xl">
                <img src="<?php echo e($event->posterUrl()); ?>" alt="Poster for <?php echo e($event->title); ?>" class="relative mx-auto max-h-[30rem] w-full object-contain">
            </div>
        <?php endif; ?>
        <h2 class="font-extrabold text-2xl text-navy">About this event</h2>
        <p class="mt-4 text-lg leading-relaxed whitespace-pre-line max-w-prose"><?php echo e($event->description); ?></p>
    </div>

    <aside class="card bg-white p-6 shadow-sm self-start lg:sticky lg:top-24">
        <dl class="space-y-4">
            <div>
                <dt class="text-sm text-slate-500">Starts</dt>
                <dd class="font-medium"><?php echo e($event->start_date->format('l j F Y, H:i')); ?></dd>
            </div>
            <div>
                <dt class="text-sm text-slate-500">Ends</dt>
                <dd class="font-medium"><?php echo e($event->end_date->format('l j F Y, H:i')); ?></dd>
            </div>
            <div>
                <dt class="text-sm text-slate-500">Location</dt>
                <dd class="font-medium"><?php echo e($event->location); ?></dd>
            </div>
            <div>
                <dt class="text-sm text-slate-500">Places</dt>
                <dd class="font-medium"><?php echo e($event->registrations_count); ?> of <?php echo e($event->capacity); ?> taken</dd>
                <div class="h-2 rounded-full overflow-hidden bg-slate-200 mt-2" role="presentation"><div class="h-2 rounded-full bg-gradient-to-r from-navy to-gold-500" style="width: <?php echo e($taken); ?>%"></div></div>
            </div>
        </dl>

        <div class="mt-6 space-y-3">
            <?php if(auth()->guard()->guest()): ?>
                <a href="<?php echo e(route('login')); ?>" class="block text-center rounded-xl bg-navy text-white font-semibold px-4 py-3 hover:bg-indigo-500 transition">Log in to register</a>
            <?php else: ?>
                <?php if($event->isPast()): ?>
                    <p class="text-slate-600">This event has ended.</p>
                <?php elseif($isRegistered): ?>
                    <p class="font-medium text-emerald-700">You are registered for this event.</p>
                    <a href="<?php echo e(route('registrations.ticket', $event)); ?>" class="block text-center rounded-xl bg-gold-500 text-navy font-bold px-4 py-3 hover:bg-gold-400 transition">View my ticket (QR)</a>
                    <form method="POST" action="<?php echo e(route('registrations.destroy', $event)); ?>">
                        <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                        <button class="w-full rounded-xl border border-red-700 text-red-700 font-semibold px-4 py-3 hover:bg-red-50 transition">Cancel my registration</button>
                    </form>
                <?php elseif($event->isFull()): ?>
                    <p class="font-medium text-red-700">This event is full.</p>
                <?php else: ?>
                    <form method="POST" action="<?php echo e(route('registrations.store', $event)); ?>">
                        <?php echo csrf_field(); ?>
                        <button class="w-full rounded-xl bg-navy text-white font-semibold px-4 py-3 hover:bg-indigo-500 transition">Register</button>
                    </form>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </aside>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\uni-events-final\resources\views/events/show.blade.php ENDPATH**/ ?>