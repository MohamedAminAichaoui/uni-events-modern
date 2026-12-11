<?php $__env->startSection('title', 'My registrations'); ?>

<?php $__env->startSection('hero'); ?>
<section class="hero-bg text-white">
    <div class="max-w-6xl mx-auto px-4 py-10">
        <h1 class="font-extrabold text-4xl">My registrations</h1>
        <p class="mt-3 text-slate-200">The events you signed up for, soonest first.</p>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<?php if($events->isEmpty()): ?>
    <p class="text-slate-600">You have not registered for any event yet. <a href="<?php echo e(route('home')); ?>" class="text-navy font-medium underline">Browse upcoming events</a></p>
<?php else: ?>
    <?php $__currentLoopData = $events; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $event): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="flex flex-wrap items-center gap-4">
            <div class="flex-1 min-w-[18rem]">
                <?php echo $__env->make('partials.event-row', ['event' => $event, 'muted' => $event->isPast()], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            </div>
            <?php if($event->isPast()): ?>
                <span class="text-sm text-slate-500">Finished</span>
            <?php else: ?>
                <div class="flex flex-wrap items-center gap-3">
                    <a href="<?php echo e(route('registrations.ticket', $event)); ?>" class="rounded-xl bg-gold-500 px-4 py-2 text-sm font-bold text-navy transition hover:bg-gold-400">View ticket</a>
                    <form method="POST" action="<?php echo e(route('registrations.destroy', $event)); ?>">
                        <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                        <button class="rounded-xl border border-red-700 px-4 py-2 text-sm font-medium text-red-700 hover:bg-red-50">Cancel registration</button>
                    </form>
                </div>
            <?php endif; ?>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\uni-events-final\resources\views/registrations/index.blade.php ENDPATH**/ ?>