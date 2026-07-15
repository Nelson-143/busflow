<?php $__env->startSection('title', 'Edit Waybill'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-print-none"><div class="container-xl"><div class="row g-2 align-items-center"><div class="col"><div class="page-pretitle">Front desk</div><h2 class="page-title">Edit <?php echo e($waybill->tracking_number); ?></h2><div class="text-secondary">Edits are allowed only before dispatch.</div></div></div></div></div>
<div class="page-body"><div class="container-xl"><?php echo $__env->make('company.front-desk.partials.flash', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><form method="POST" action="<?php echo e(route('front-desk.waybills.update', $waybill)); ?>" class="card"><?php echo $__env->make('company.front-desk.waybills._form', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?></form></div></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.tabler', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\busflow\resources\views\company\front-desk\waybills\edit.blade.php ENDPATH**/ ?>