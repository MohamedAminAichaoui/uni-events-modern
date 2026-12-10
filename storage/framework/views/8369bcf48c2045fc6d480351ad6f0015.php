<?php $__env->startSection('title', 'Two-factor authentication'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-md mx-auto card p-8">
    <h1 class="text-3xl font-extrabold text-navy">Two-factor check</h1>
    <p class="mt-1 text-sm text-slate-500">Enter the 6-digit code from your authenticator app.</p>

    <form method="POST" action="<?php echo e(route('two-factor.login')); ?>" class="mt-6 space-y-4">
        <?php echo csrf_field(); ?>
        <div>
            <label class="block text-sm font-medium mb-1" for="code">Authentication code</label>
            <input id="code" type="text" name="code" inputmode="numeric" autocomplete="one-time-code" autofocus class="w-full px-4 py-3 tracking-widest">
        </div>
        <button class="w-full rounded-xl bg-navy text-white font-semibold px-4 py-3 hover:bg-indigo-500 transition">Continue</button>
    </form>

    <details class="mt-6 text-sm">
        <summary class="cursor-pointer text-navy font-semibold">Lost your phone? Use a recovery code</summary>
        <form method="POST" action="<?php echo e(route('two-factor.login')); ?>" class="mt-4 space-y-4">
            <?php echo csrf_field(); ?>
            <div>
                <label class="block text-sm font-medium mb-1" for="recovery_code">Recovery code</label>
                <input id="recovery_code" type="text" name="recovery_code" autocomplete="off" class="w-full px-4 py-3 font-mono">
            </div>
            <button class="w-full rounded-xl border border-navy text-navy font-semibold px-4 py-3 hover:bg-slate-50 transition">Use recovery code</button>
        </form>
    </details>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\uni-events-final\resources\views/auth/two-factor-challenge.blade.php ENDPATH**/ ?>