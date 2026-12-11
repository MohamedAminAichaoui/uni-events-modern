<?php $__env->startSection('title', 'Clubs'); ?>

<?php $__env->startSection('hero'); ?>
<section class="hero-bg text-white">
    <div class="max-w-6xl mx-auto px-4 py-16">
        <h1 class="text-4xl sm:text-5xl font-extrabold leading-tight">Clubs and <span class="text-gold-400">societies</span></h1>
        <p class="mt-4 text-lg text-slate-300 max-w-xl">Join a club to follow what it organises, from technical workshops to community projects.</p>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="grid gap-5 md:grid-cols-2">
    <?php $__currentLoopData = $clubs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $club): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <a href="<?php echo e(route('clubs.show', $club)); ?>" class="card reveal group flex gap-5 p-6">
            <?php if($club->logo_path): ?>
                <img src="<?php echo e($club->logoUrl()); ?>" alt="Logo for <?php echo e($club->name); ?>" class="shrink-0 w-20 h-20 rounded-2xl object-contain bg-white p-2 border border-slate-200 shadow-lg group-hover:scale-105 transition">
            <?php else: ?>
                <div class="shrink-0 w-20 h-20 rounded-2xl bg-gradient-to-br from-navy to-indigo-500 flex items-center justify-center px-1 text-center text-sm font-extrabold text-gold-400 shadow-lg shadow-navy/20 group-hover:rotate-3 group-hover:scale-105 transition"><?php echo e($club->acronym); ?></div>
            <?php endif; ?>
            <div class="min-w-0 flex-1">
                <h2 class="text-xl font-bold text-navy group-hover:text-indigo-500 transition"><?php echo e($club->name); ?></h2>
                <p class="mt-1 text-slate-600 text-sm"><?php echo e(\Illuminate\Support\Str::limit($club->description, 110)); ?></p>
                <p class="mt-3 text-xs font-semibold"><span class="bg-slate-100 rounded-full px-3 py-1"><?php echo e($club->members_count); ?> members</span> <span class="bg-gold-400/20 rounded-full px-3 py-1"><?php echo e($club->events_count); ?> events</span></p>
            </div>
        </a>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\uni-events-final\resources\views/clubs/index.blade.php ENDPATH**/ ?>