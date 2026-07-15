<?php $__env->startSection('content'); ?>
<form class="card card-md" action="<?php echo e(route('invitation.accept')); ?>" method="POST" autocomplete="off">
    <?php echo csrf_field(); ?>
    <input type="hidden" name="token" value="<?php echo e($token); ?>">

    <div class="card-body">
        <h2 class="card-title text-center mb-2">Create your password</h2>
        <p class="text-secondary text-center mb-4"><?php echo e($email); ?></p>

        <?php if($errors->any()): ?>
            <div class="alert alert-danger"><?php echo e($errors->first()); ?></div>
        <?php endif; ?>

        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required autofocus>
        </div>

        <div class="mb-3">
            <label class="form-label">Confirm password</label>
            <input type="password" name="password_confirmation" class="form-control" required>
        </div>

        <button class="btn btn-primary w-100" type="submit">Verify email & continue</button>
    </div>
</form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.auth', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\busflow\resources\views\auth\invitation-password.blade.php ENDPATH**/ ?>