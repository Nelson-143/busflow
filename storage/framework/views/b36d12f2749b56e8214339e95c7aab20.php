<?php $__env->startSection('title', 'Edit Vehicle'); ?>
<?php $__env->startSection('content'); ?>
    <?php echo $__env->make('company.owner.vehicles._form', ['vehicle' => $vehicle], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.tabler', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\busflow\resources\views\company\owner\vehicles\edit.blade.php ENDPATH**/ ?>