<?php $__env->startSection('title', 'Dispatcher Bookings'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">Dispatcher</div>
                <h2 class="page-title">Bookings Queue</h2>
            </div>
            <div class="col-auto"><a href="<?php echo e(route('dispatcher.shipments.create')); ?>" class="btn btn-primary">New booking</a></div>
        </div>
    </div>
</div>
<div class="page-body">
    <div class="container-xl">
        <?php echo $__env->make('company.dispatcher.partials.flash', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <form class="card mb-3">
            <div class="card-body row g-2">
                <div class="col-md"><input class="form-control" name="search" value="<?php echo e(request('search')); ?>" placeholder="Search order, customer, route"></div>
                <div class="col-md-3">
                    <select class="form-select" name="status">
                        <option value="">All statuses</option>
                        <option value="pending" <?php if(request('status') === 'pending'): echo 'selected'; endif; ?>>Awaiting assignment</option>
                        <option value="assigned" <?php if(request('status') === 'assigned'): echo 'selected'; endif; ?>>Assigned</option>
                    </select>
                </div>
                <div class="col-auto"><button class="btn">Filter</button></div>
            </div>
        </form>
        <div class="card">
            <div class="table-responsive">
                <table class="table table-vcenter card-table">
                    <thead><tr><th>Booking</th><th>Customer</th><th>Route</th><th>Cargo</th><th>Status</th><th class="w-1"></th></tr></thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $shipments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $shipment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td><div class="fw-semibold"><?php echo e($shipment->order_number); ?></div><div class="text-secondary"><?php echo e(ucfirst($shipment->priority)); ?></div></td>
                                <td><?php echo e($shipment->customer?->name); ?></td>
                                <td><?php echo e($shipment->origin_location); ?><br><span class="text-secondary"><?php echo e($shipment->destination_location); ?></span></td>
                                <td><?php echo e(str_replace('_', ' ', $shipment->cargo_type)); ?><br><span class="text-secondary"><?php echo e($shipment->measurement_label); ?></span></td>
                                <td><span class="badge bg-<?php echo e($shipment->trips->isEmpty() ? 'warning' : 'success'); ?>-lt"><?php echo e($shipment->trips->isEmpty() ? 'Awaiting assignment' : $shipment->derived_status); ?></span></td>
                                <td><a class="btn btn-sm" href="<?php echo e(route('dispatcher.shipments.show', $shipment)); ?>"><?php echo e($shipment->trips->isEmpty() ? 'Assign' : 'Open'); ?></a></td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr><td colspan="6" class="text-center text-secondary py-4">No bookings found.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <div class="card-footer"><?php echo e($shipments->links()); ?></div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.tabler', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\busflow\resources\views\company\dispatcher\shipments\index.blade.php ENDPATH**/ ?>