<?php $__env->startSection('title', 'Forgot password'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-md mx-auto card p-8">
    <h1 class="text-3xl font-extrabold text-navy">Forgot your password?</h1>
    <p class="mt-1 text-sm text-slate-500">Enter your email and we will send you a link to choose a new one.</p>

    <?php if(session('status')): ?>
        <p class="mt-6 rounded-xl bg-emerald-50 px-4 py-3 font-semibold text-emerald-700"><?php echo e(session('status')); ?></p>
    <?php endif; ?>

    <form method="POST" action="<?php echo e(route('password.email')); ?>" class="mt-6 space-y-4">
        <?php echo csrf_field(); ?>
        <div>
            <label class="block text-sm font-medium mb-1" for="email">Email</label>
            <input id="email" type="email" name="email" value="<?php echo e(old('email')); ?>" required autofocus autocomplete="username" class="w-full px-4 py-3">
        </div>
        <button class="w-full rounded-xl bg-navy text-white font-semibold px-4 py-3 hover:bg-indigo-500 transition">Send reset link</button>
    </form>
    <p class="mt-6 text-sm text-slate-600"><a href="<?php echo e(route('login')); ?>" class="text-navy font-semibold underline">Back to log in</a></p>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\uni-events-final\resources\views/auth/forgot-password.blade.php ENDPATH**/ ?>