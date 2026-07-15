<?php $__env->startSection('title', 'Dispatcher Trips'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-print-none"><div class="container-xl"><div class="row g-2 align-items-center"><div class="col"><div class="page-pretitle">Dispatcher</div><h2 class="page-title">Trip Management</h2></div><div class="col-auto ms-auto"><a href="<?php echo e(route('dispatcher.trips.reposition.create')); ?>" class="btn btn-primary">Move empty truck</a></div></div></div></div>
<div class="page-body"><div class="container-xl">
    <?php echo $__env->make('company.dispatcher.partials.flash', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <form class="card mb-3"><div class="card-body row g-2"><div class="col-md-4"><select name="status" class="form-select"><option value="">All trip statuses</option><?php $__currentLoopData = ['planned','in_transit','arrived','delivered','completed','incident','cancelled']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($status); ?>" <?php if(request('status') === $status): echo 'selected'; endif; ?>><?php echo e(ucwords(str_replace('_', ' ', $status))); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div><div class="col-auto"><button class="btn">Filter</button></div></div></form>
    <div class="card"><div class="table-responsive"><table class="table table-vcenter card-table">
        <thead><tr><th>Trip</th><th>Load</th><th>Route</th><th>Truck</th><th>Driver</th><th>Schedule</th><th>Status</th><th></th></tr></thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $trips; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $trip): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><div class="fw-semibold"><?php echo e($trip->trip_number); ?></div><div class="text-secondary"><?php echo e($trip->trip_type === 'reposition' ? 'Reposition trip' : ($trip->shipmentOrder?->order_number ?: 'Shared load')); ?></div></td>
                    <td><span class="badge bg-<?php echo e($trip->trip_type === 'reposition' ? 'orange' : 'primary'); ?>-lt"><?php echo e($trip->trip_type === 'reposition' ? 'Empty move' : $trip->load_type_label); ?></span><div class="text-secondary mt-1"><?php echo e($trip->consignments_count); ?> consignments</div></td>
                    <td><?php echo e($trip->origin_location); ?><br><span class="text-secondary"><?php echo e($trip->destination_location); ?></span></td>
                    <td><?php echo e($trip->vehicle?->registration_number); ?><br><span class="text-secondary"><?php echo e($trip->vehicle?->current_location ?: 'Location not set'); ?></span></td>
                    <td><?php echo e($trip->driver?->name); ?></td>
                    <td><?php echo e(optional($trip->planned_departure)->format('M d, H:i') ?? 'Not set'); ?><br><span class="text-secondary"><?php echo e(optional($trip->planned_arrival)->format('M d, H:i') ?? 'Arrival open'); ?></span></td>
                    <td><span class="badge bg-<?php echo e($trip->status_badge); ?>-lt"><?php echo e($trip->status_label); ?></span></td>
                    <td><a class="btn btn-sm" href="<?php echo e(route('dispatcher.trips.show', $trip)); ?>">Control</a></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="8" class="text-center text-secondary py-4">No trips found.</td></tr>
            <?php endif; ?>
        </tbody>
    </table></div><div class="card-footer"><?php echo e($trips->links()); ?></div></div>
</div></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.tabler', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\busflow\resources\views\company\dispatcher\trips\index.blade.php ENDPATH**/ ?>