<?php $__env->startSection('title', 'My Trips'); ?>
<?php $__env->startSection('heading', 'My Trips'); ?>

<?php $__env->startSection('content'); ?>
<div class="card driver-hero mb-3">
    <div class="card-body">
        <div class="driver-pill mb-3"><?php echo e($driver->tenant?->name ?? auth()->user()->tenant?->name ?? 'Transport Company'); ?></div>
        <h1 class="h2 mb-1">Your assigned trips</h1>
        <div class="text-secondary">Open a trip to start inspection, send location, log expenses, or complete delivery.</div>
    </div>
</div>

<div class="row g-3">
    <?php $__empty_1 = true; $__currentLoopData = $trips; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $trip): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="col-12">
            <a href="<?php echo e(route('driver.trips.show', $trip)); ?>" class="card driver-trip-card text-reset text-decoration-none">
                <div class="card-body">
                    <div class="d-flex justify-content-between gap-3 align-items-start">
                        <div>
                            <div class="subheader"><?php echo e($trip->trip_number); ?></div>
                            <h2 class="h3 mb-1"><?php echo e($trip->origin_location); ?> to <?php echo e($trip->destination_location); ?></h2>
                            <div class="text-secondary"><?php echo e($trip->vehicle?->registration_number ?? 'No vehicle'); ?> · <?php echo e($trip->load_type_label); ?> · <?php echo e($trip->consignments_count); ?> consignments</div>
                        </div>
                        <span class="badge bg-<?php echo e($trip->status_badge); ?>-lt"><?php echo e($trip->status_label); ?></span>
                    </div>
                    <div class="row g-2 mt-3">
                        <div class="col-6"><div class="border rounded p-2"><div class="text-secondary small">Departure</div><div class="fw-semibold"><?php echo e($trip->planned_departure?->format('M d, H:i') ?? 'Not set'); ?></div></div></div>
                        <div class="col-6"><div class="border rounded p-2"><div class="text-secondary small">Arrival</div><div class="fw-semibold"><?php echo e($trip->planned_arrival?->format('M d, H:i') ?? 'Not set'); ?></div></div></div>
                    </div>
                </div>
            </a>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="col-12">
            <div class="card">
                <div class="card-body text-center text-secondary py-5">No trips assigned yet.</div>
            </div>
        </div>
    <?php endif; ?>
</div>

<div class="mt-3"><?php echo e($trips->links()); ?></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('company.driver.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\busflow\resources\views\company\driver\trips\index.blade.php ENDPATH**/ ?>