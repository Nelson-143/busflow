<?php
  $error_number = 503;
  $shouldEscape = ! in_array('developer-error-exception', $exception->getHeaders());
?>

<?php $__env->startSection('title'); ?>
  <?php echo e(trans('backpack::base.error_page.503')); ?>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('description'); ?>
  <?php echo $exception?->getMessage() && config('app.debug') ? ($shouldEscape ? e($exception->getMessage()) : $exception->getMessage()) : trans('backpack::base.error_page.message_503'); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make(backpack_view('errors.layout'), \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\busflow\vendor\backpack\crud\src\resources\views\ui\errors\503.blade.php ENDPATH**/ ?>