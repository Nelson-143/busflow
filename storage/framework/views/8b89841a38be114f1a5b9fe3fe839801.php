<?php $__env->startSection('title', 'Verification Required'); ?>

<?php $__env->startSection('content'); ?>
<div class="card card-md">
    <div class="card-body">
        <h2 class="card-title text-center mb-2">Verify Your Email</h2>
        <p class="text-secondary text-center mb-4">
            We sent a verification link to <?php echo e(auth()->user()->email); ?>. Confirm your email to continue into your <?php echo e(config('brand.name')); ?> workspace.
        </p>

        <?php if($errors->any()): ?>
            <div class="alert alert-danger" role="alert">
                <?php echo e($errors->first()); ?>

            </div>
        <?php endif; ?>

        <form action="<?php echo e(route('verification.send')); ?>" method="POST" autocomplete="off">
            <?php echo csrf_field(); ?>
            <button type="submit" class="btn btn-primary w-100">
                Resend Verification Email
            </button>
        </form>

        <form action="<?php echo e(route('logout')); ?>" method="POST" autocomplete="off" class="mt-3">
            <?php echo csrf_field(); ?>
            <button type="submit" class="btn btn-outline-secondary w-100">
                Log Out
            </button>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.auth', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\busflow\resources\views\auth\verification-required.blade.php ENDPATH**/ ?>