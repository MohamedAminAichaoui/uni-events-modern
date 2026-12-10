<?php $__env->startSection('title', 'Account security'); ?>

<?php $__env->startSection('content'); ?>
<?php ($status = session('status')); ?>
<div class="max-w-2xl mx-auto">
    <p class="text-sm font-semibold uppercase tracking-wider text-indigo-600">Your account</p>
    <h1 class="mt-1 text-3xl font-extrabold text-navy">Security</h1>
    <p class="mt-2 text-slate-500">Two-factor authentication asks for a code from your phone each time you log in, so a stolen password is not enough.</p>

    <?php if($status === 'two-factor-authentication-confirmed'): ?>
        <p class="mt-6 rounded-xl bg-emerald-50 px-4 py-3 font-semibold text-emerald-700">Two-factor authentication is now on.</p>
    <?php elseif($status === 'two-factor-authentication-disabled'): ?>
        <p class="mt-6 rounded-xl bg-amber-50 px-4 py-3 font-semibold text-amber-800">Two-factor authentication is off.</p>
    <?php elseif($status === 'recovery-codes-generated'): ?>
        <p class="mt-6 rounded-xl bg-emerald-50 px-4 py-3 font-semibold text-emerald-700">New recovery codes were generated. The old ones no longer work.</p>
    <?php endif; ?>

    <div class="card mt-6 p-6">
        <?php if(! $user->two_factor_secret): ?>
            
            <h2 class="text-xl font-bold text-navy">Two-factor authentication is off</h2>
            <p class="mt-2 text-sm text-slate-600">You need an authenticator app such as Google Authenticator, Microsoft Authenticator or Authy.</p>
            <form method="POST" action="<?php echo e(route('two-factor.enable')); ?>" class="mt-5">
                <?php echo csrf_field(); ?>
                <button class="rounded-xl bg-navy px-5 py-3 font-semibold text-white transition hover:bg-indigo-500">Enable two-factor authentication</button>
            </form>

        <?php elseif(! $user->two_factor_confirmed_at): ?>
            
            <h2 class="text-xl font-bold text-navy">Finish the setup</h2>
            <ol class="mt-3 list-decimal list-inside space-y-1 text-sm text-slate-600">
                <li>Open your authenticator app and scan this QR code.</li>
                <li>Type the 6-digit code the app shows, then press Confirm.</li>
            </ol>

            <div class="mt-5 inline-block rounded-2xl border border-slate-200 bg-white p-3"><?php echo $user->twoFactorQrCodeSvg(); ?></div>
            <p class="mt-3 text-xs text-slate-500">Cannot scan? Type this key in the app: <span class="font-mono font-bold"><?php echo e(decrypt($user->two_factor_secret)); ?></span></p>

            <form method="POST" action="<?php echo e(route('two-factor.confirm')); ?>" class="mt-5 flex flex-wrap gap-3">
                <?php echo csrf_field(); ?>
                <input type="text" name="code" inputmode="numeric" autocomplete="one-time-code" placeholder="123456" required class="px-4 py-3 tracking-widest">
                <button class="rounded-xl bg-gold-500 px-5 py-3 font-bold text-navy hover:bg-gold-400">Confirm</button>
            </form>
            <?php if($errors->confirmTwoFactorAuthentication->has('code')): ?>
                <p class="mt-2 text-sm text-red-700"><?php echo e($errors->confirmTwoFactorAuthentication->first('code')); ?></p>
            <?php endif; ?>

            <form method="POST" action="<?php echo e(route('two-factor.disable')); ?>" class="mt-4">
                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                <button class="text-sm text-slate-500 underline">Cancel</button>
            </form>

        <?php else: ?>
            
            <div class="flex flex-wrap items-center justify-between gap-3">
                <h2 class="text-xl font-bold text-navy">Two-factor authentication is on</h2>
                <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-bold text-emerald-700">Protected</span>
            </div>

            <h3 class="mt-6 font-semibold">Recovery codes</h3>
            <p class="mt-1 text-sm text-slate-600">Keep these somewhere safe. Each code works once if you lose your phone.</p>
            <div class="mt-3 grid grid-cols-2 gap-2 rounded-2xl bg-slate-100 p-4 font-mono text-sm">
                <?php $__currentLoopData = json_decode(decrypt($user->two_factor_recovery_codes), true); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $code): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <span><?php echo e($code); ?></span>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>

            <div class="mt-5 flex flex-wrap gap-3">
                <form method="POST" action="<?php echo e(route('two-factor.regenerate-recovery-codes')); ?>">
                    <?php echo csrf_field(); ?>
                    <button class="rounded-xl border border-navy px-4 py-2.5 text-sm font-semibold text-navy hover:bg-slate-50">Generate new codes</button>
                </form>
                <form method="POST" action="<?php echo e(route('two-factor.disable')); ?>">
                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                    <button class="rounded-xl border border-red-700 px-4 py-2.5 text-sm font-semibold text-red-700 hover:bg-red-50">Disable</button>
                </form>
            </div>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\uni-events-final\resources\views/account/security.blade.php ENDPATH**/ ?>