<?php $__env->startSection('title', $title); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">Company Owner</div>
                <h2 class="page-title"><?php echo e($title); ?></h2>
                <div class="text-secondary mt-1"><?php echo e(auth()->user()->tenant->name ?? 'TruckFlow'); ?></div>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        <div class="card">
            <div class="card-body">
                <h3 class="card-title mb-2"><?php echo e($title); ?> Module</h3>
                <p class="text-secondary mb-0">
                    This owner-side module is now reserved in the TruckFlow navigation. The next step is to connect it to the existing models, forms, and tables for this workflow.
                </p>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.tabler', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\busflow\resources\views\company\owner\module.blade.php ENDPATH**/ ?>