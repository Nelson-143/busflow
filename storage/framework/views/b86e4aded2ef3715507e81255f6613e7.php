<?php $__env->startSection('title', 'Live Tracking'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-print-none"><div class="container-xl"><div class="row g-2 align-items-center"><div class="col"><div class="page-pretitle">Dispatcher</div><h2 class="page-title">Live Tracking Board</h2></div></div></div></div>
<div class="page-body"><div class="container-xl">
    <div class="row row-cards">
        <div class="col-lg-8"><div class="card"><div class="card-header"><h3 class="card-title">Fleet Positions</h3></div><div class="card-body">
            <div class="border rounded p-4 bg-muted-lt" style="min-height: 360px;">
                <?php $__empty_1 = true; $__currentLoopData = $trips; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $trip): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="mb-3 p-3 bg-white rounded border">
                        <div class="d-flex justify-content-between"><div><div class="fw-semibold"><?php echo e($trip->vehicle?->registration_number); ?> · <?php echo e($trip->trip_number); ?></div><div class="text-secondary"><?php echo e($trip->origin_location); ?> to <?php echo e($trip->destination_location); ?></div></div><span class="badge bg-<?php echo e($trip->status_badge); ?>-lt"><?php echo e(str_replace('_', ' ', $trip->status)); ?></span></div>
                        <div class="progress mt-2"><div class="progress-bar" style="width: <?php echo e($trip->progress_percent); ?>%"></div></div>
                        <div class="text-secondary mt-2">Driver: <?php echo e($trip->driver?->name); ?> · Last update: <?php echo e(optional($trip->last_gps_update_at)->diffForHumans() ?? 'No GPS update yet'); ?></div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="text-center text-secondary py-5">No active vehicles to track.</div>
                <?php endif; ?>
            </div>
        </div></div></div>
        <div class="col-lg-4"><div class="card"><div class="card-header"><h3 class="card-title">Exceptions</h3></div><div class="list-group list-group-flush"><?php $__empty_1 = true; $__currentLoopData = $delayed; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $trip): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><a href="<?php echo e(route('dispatcher.trips.show', $trip)); ?>" class="list-group-item list-group-item-action"><div class="fw-semibold"><?php echo e($trip->trip_number); ?> is delayed</div><div class="text-secondary"><?php echo e($trip->vehicle?->registration_number); ?> · <?php echo e($trip->driver?->name); ?></div></a><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><div class="list-group-item text-secondary">No delayed trips.</div><?php endif; ?></div></div></div>
    </div>
</div></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.tabler', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\busflow\resources\views\company\dispatcher\tracking.blade.php ENDPATH**/ ?>