<?php $__env->startSection('title', 'Edit Team Member'); ?>
<?php $__env->startSection('content'); ?> <?php echo $__env->make('company.owner.team._form', ['member'=>$member], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?> <?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.tabler', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\busflow\resources\views\company\owner\team\edit.blade.php ENDPATH**/ ?>