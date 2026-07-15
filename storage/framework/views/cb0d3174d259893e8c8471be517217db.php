<?php $__env->startSection('content'); ?>
<div style="
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(16px);
    -webkit-backdrop-filter: blur(16px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
    border-radius: 8px;
    padding: 2rem;
">
    <div class="text-center">
        <div class="my-5">
            <p class="fs-h3 text-secondary">
                <?php echo e(__('Welcome to :product. Before you continue, please verify your email address using the link we just sent you. If it did not arrive, we can send another one.', ['product' => config('brand.name')])); ?>

            </p>
        </div>
    </div>

    <?php if(session('status') == 'verification-link-sent'): ?>
        <div class="alert alert-success" role="alert">
            <?php echo e(__('A new verification link has been sent to your email address.')); ?>

        </div>
    <?php endif; ?>

    <?php if($errors->any()): ?>
        <div class="alert alert-danger" role="alert">
            <?php echo e($errors->first()); ?>

        </div>
    <?php endif; ?>

    <form action="<?php echo e(route('verification.send')); ?>" method="POST" autocomplete="off">
        <?php echo csrf_field(); ?>
        <button type="submit" class="btn btn-primary w-100">
            <?php echo e(__('Resend verification email')); ?>

        </button>
    </form>

    <form action="<?php echo e(route('logout')); ?>" method="POST" autocomplete="off" class="mt-4">
        <?php echo csrf_field(); ?>
        <button type="submit" class="btn btn-secondary w-100">
            <?php echo e(__('Log out')); ?>

        </button>
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.auth', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\busflow\resources\views\auth\emails\verify-email.blade.php ENDPATH**/ ?>