<?php $__env->startSection('header'); ?>
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center">
            <h2><?php echo e($title); ?></h2>
            <a href="<?php echo e(backpack_url('website-leads')); ?>" class="btn btn-secondary">Back to leads</a>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <?php if($errors->any()): ?><div class="alert alert-danger">Please review the highlighted fields.</div><?php endif; ?>

    <form method="POST" action="<?php echo e(backpack_url('website-leads')); ?>" class="card border-0 shadow-sm">
        <?php echo csrf_field(); ?>
        <?php echo $__env->make('admin.website-leads.partials.form', ['lead' => null], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <div class="card-footer text-right">
            <button class="btn btn-primary">Save lead</button>
        </div>
    </form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make(backpack_view('blank'), \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\busflow\resources\views\admin\website-leads\create.blade.php ENDPATH**/ ?>