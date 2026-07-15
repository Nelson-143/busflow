<?php $__env->startSection('title', 'Owner Trips'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">Owner oversight</div>
                <h2 class="page-title">Trips</h2>
                <div class="text-secondary">Every trip is one truck, one driver, one route, with one or many consignments.</div>
            </div>
            <div class="col-auto ms-auto">
                <a href="<?php echo e(route('dispatcher.trips.reposition.create')); ?>" class="btn btn-primary">Move empty truck</a>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        <form method="GET" class="card mb-3">
            <div class="card-body row g-2">
                <div class="col-md-3">
                    <input name="search" class="form-control" value="<?php echo e(request('search')); ?>" placeholder="Trip, route, truck, driver">
                </div>
                <div class="col-md-4">
                    <select name="status" class="form-select">
                        <option value="">All statuses</option>
                        <?php $__currentLoopData = $statusOptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($status); ?>" <?php if(request('status') === $status): echo 'selected'; endif; ?>><?php echo e(ucwords(str_replace('_', ' ', $status))); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <select name="cargo_type" class="form-select">
                        <option value="">All cargo flows</option>
                        <option value="individual" <?php if(request('cargo_type') === 'individual'): echo 'selected'; endif; ?>>Individual only</option>
                        <option value="enterprise" <?php if(request('cargo_type') === 'enterprise'): echo 'selected'; endif; ?>>Enterprise only</option>
                        <option value="mixed" <?php if(request('cargo_type') === 'mixed'): echo 'selected'; endif; ?>>Mixed individual + enterprise</option>
                        <option value="reposition" <?php if(request('cargo_type') === 'reposition'): echo 'selected'; endif; ?>>Reposition trips</option>
                    </select>
                </div>
                <div class="col-auto"><button class="btn">Filter</button></div>
                <?php if(request()->hasAny(['search', 'status', 'cargo_type'])): ?>
                    <div class="col-auto"><a href="<?php echo e(route('owner.trips.index')); ?>" class="btn btn-ghost-secondary">Clear</a></div>
                <?php endif; ?>
            </div>
        </form>

        <div class="card">
            <div class="table-responsive">
                <table class="table table-vcenter card-table">
                    <thead><tr><th>Trip</th><th>Load</th><th>Route</th><th>Crew</th><th>Consignments</th><th>Status</th><th></th></tr></thead>
                    <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $trips; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $trip): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><div class="fw-semibold"><?php echo e($trip->trip_number); ?></div><div class="text-secondary"><?php echo e(optional($trip->planned_departure)->format('M d, H:i') ?? 'Departure open'); ?></div></td>
                            <td><span class="badge bg-<?php echo e($trip->trip_type === 'reposition' ? 'orange' : 'primary'); ?>-lt"><?php echo e($trip->trip_type === 'reposition' ? 'Empty move' : $trip->load_type_label); ?></span><div class="text-secondary mt-1"><?php echo e($trip->trip_type === 'reposition' ? 'Reposition trip' : ($trip->manifests->isNotEmpty() ? 'Manifest load' : 'Direct trip')); ?></div></td>
                            <td><?php echo e($trip->origin_location); ?><br><span class="text-secondary"><?php echo e($trip->destination_location); ?></span></td>
                            <td><?php echo e($trip->vehicle?->registration_number ?? 'No truck'); ?><br><span class="text-secondary"><?php echo e($trip->driver?->name ?? 'No driver'); ?></span></td>
                            <td>
                                <div><?php echo e($trip->consignments_count); ?> total</div>
                                <div class="text-secondary"><?php echo e($trip->enterprise_consignments_count); ?> enterprise · <?php echo e($trip->individual_consignments_count); ?> individual</div>
                            </td>
                            <td><span class="badge bg-<?php echo e($trip->status_badge); ?>-lt"><?php echo e(str_replace('_', ' ', $trip->status)); ?></span></td>
                            <td class="text-end"><a href="<?php echo e(route('dispatcher.trips.show', $trip)); ?>" class="btn btn-sm btn-primary">Open details</a></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="7" class="text-center text-secondary py-5">No trips found.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <div class="card-footer"><?php echo e($trips->links()); ?></div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.tabler', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\busflow\resources\views\company\owner\operations\trips.blade.php ENDPATH**/ ?>