<?php $__env->startSection('title'); ?>
SetRStores|Branch
<?php $__env->stopSection(); ?>

<?php $__env->startSection('me'); ?>
    <?php echo \Illuminate\View\Factory::parentPlaceholder('me'); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('finassist'); ?>
<div class="container">
    <h2>Edit Branch</h2>
    <form action="<?php echo e(route('branches.update', $branch->id)); ?>" method="POST">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>
        <div class="mb-3">
            <label for="name" class="form-label">Branch Name</label>
            <input type="text" class="form-control" id="name" name="name" value="<?php echo e($branch->name); ?>" required>
        </div>
        <button type="submit" class="btn btn-primary">Update Branch</button>
    </form>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.tabler', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\busflow\resources\views\branches\edit.blade.php ENDPATH**/ ?>