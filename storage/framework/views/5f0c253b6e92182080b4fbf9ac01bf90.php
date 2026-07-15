<?php $__env->startSection('title', 'Driver Home'); ?>
<?php $__env->startSection('heading', $driver->name); ?>

<?php $__env->startSection('content'); ?>
<div class="card driver-hero">
    <div class="card-body">
        <div class="d-flex justify-content-between gap-3 align-items-start">
            <div>
                <div class="driver-pill mb-3"><?php echo e($driver->tenant?->name ?? 'Transport Company'); ?></div>
                <h1 class="h2 mb-1">Ready for the road, <?php echo e(Str::before($driver->name, ' ')); ?>.</h1>
                <div class="text-secondary"><?php echo e(now()->format('D, M d')); ?> · <?php echo e($driver->currentVehicle?->vehicle?->registration_number ?? 'No truck assigned'); ?></div>
            </div>
            <span class="badge bg-<?php echo e($driver->status_badge); ?>-lt"><?php echo e(str_replace('_', ' ', $driver->status)); ?></span>
        </div>
        <?php if($currentTrip): ?>
            <div class="row g-2 mt-3">
                <div class="col-7">
                    <a href="<?php echo e(route('driver.trips.show', $currentTrip)); ?>" class="btn btn-primary w-100">Continue trip</a>
                </div>
                <div class="col-5">
                    <a href="<?php echo e(route('driver.expenses.create', ['trip' => $currentTrip->id])); ?>" class="btn w-100">Log expense</a>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<div class="row g-3 mt-1">
    <div class="col-6">
        <div class="card driver-stat">
            <div class="card-body">
                <div class="subheader">Active trips</div>
                <div class="h1 mb-0"><?php echo e($stats['active']); ?></div>
                <div class="text-secondary small">assigned now</div>
            </div>
        </div>
    </div>
    <div class="col-6">
        <div class="card driver-stat">
            <div class="card-body">
                <div class="subheader">Expenses</div>
                <div class="h1 mb-0"><?php echo e($stats['pending_expenses']); ?></div>
                <div class="text-secondary small">pending review</div>
            </div>
        </div>
    </div>
</div>

<?php if($currentTrip): ?>
    <div class="card driver-trip-card mt-3">
        <div class="card-body">
            <div class="d-flex justify-content-between gap-3 align-items-start mb-3">
                <div>
                    <div class="subheader">Current trip</div>
                    <h2 class="mb-1"><?php echo e($currentTrip->trip_number); ?></h2>
                    <div class="text-secondary"><?php echo e($currentTrip->load_type_label); ?> · <?php echo e($currentTrip->consignments_count); ?> consignments</div>
                </div>
                <span class="badge bg-<?php echo e($currentTrip->status_badge); ?>-lt"><?php echo e($currentTrip->status_label); ?></span>
            </div>

            <div class="d-flex gap-3">
                <div class="pt-1">
                    <div class="driver-route-dot"></div>
                    <div class="driver-route-line"></div>
                    <div class="driver-route-dot"></div>
                </div>
                <div class="flex-fill">
                    <div class="fw-semibold"><?php echo e($currentTrip->origin_location); ?></div>
                    <div class="text-secondary mb-3"><?php echo e($currentTrip->actual_departure?->format('M d, H:i') ?? $currentTrip->planned_departure?->format('M d, H:i') ?? 'Departure not set'); ?></div>
                    <div class="fw-semibold"><?php echo e($currentTrip->destination_location); ?></div>
                    <div class="text-secondary"><?php echo e($currentTrip->planned_arrival?->format('M d, H:i') ?? 'Arrival not set'); ?></div>
                </div>
            </div>

            <div class="trip-progress my-3"><span style="width: <?php echo e($currentTrip->progress_percent); ?>%"></span></div>

            <div class="row g-2 mb-3">
                <div class="col-6"><div class="border rounded p-2"><div class="text-secondary small">Vehicle</div><div class="fw-semibold"><?php echo e($currentTrip->vehicle?->registration_number ?? 'Not assigned'); ?></div></div></div>
                <div class="col-6"><div class="border rounded p-2"><div class="text-secondary small">Planned route</div><div class="fw-semibold"><?php echo e(number_format((float) $currentTrip->route_distance_km, 1)); ?> km</div></div></div>
            </div>

            <div class="row g-2">
                <div class="col-7">
                    <a href="<?php echo e(route('driver.trips.show', $currentTrip)); ?>" class="btn btn-primary w-100">Trip actions</a>
                </div>
                <div class="col-5">
                    <a href="<?php echo e(route('driver.expenses.create', ['trip' => $currentTrip->id])); ?>" class="btn w-100">Expense</a>
                </div>
            </div>
        </div>
    </div>
<?php else: ?>
    <div class="card mt-3">
        <div class="card-body text-center py-5">
            <div class="avatar avatar-lg rounded mx-auto mb-3" style="background: rgba(var(--tblr-primary-rgb), .14); color: var(--tblr-primary);">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-lg" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M7 17m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0"/><path d="M17 17m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0"/><path d="M5 17h-2v-6l2 -5h9l4 5h3v6h-2"/><path d="M9 17h6"/></svg>
            </div>
            <div class="h2">No active trip</div>
            <div class="text-secondary">Assigned trips will appear here when dispatch schedules you.</div>
        </div>
    </div>
<?php endif; ?>

<div class="card mt-3">
    <div class="card-header">
        <h3 class="card-title">Upcoming trips</h3>
        <div class="card-actions"><a href="<?php echo e(route('driver.trips.index')); ?>">View all</a></div>
    </div>
    <div class="list-group list-group-flush">
        <?php $__empty_1 = true; $__currentLoopData = $upcomingTrips; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $trip): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <a class="list-group-item list-group-item-action" href="<?php echo e(route('driver.trips.show', $trip)); ?>">
                <div class="d-flex justify-content-between gap-3">
                    <div>
                        <div class="fw-semibold"><?php echo e($trip->origin_location); ?> to <?php echo e($trip->destination_location); ?></div>
                        <div class="text-secondary"><?php echo e($trip->planned_departure?->format('M d, H:i') ?? 'Time not set'); ?> · <?php echo e($trip->vehicle?->registration_number ?? 'Truck pending'); ?></div>
                    </div>
                    <span class="badge bg-<?php echo e($trip->status_badge); ?>-lt align-self-start"><?php echo e($trip->status_label); ?></span>
                </div>
            </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="list-group-item text-secondary">No upcoming trips.</div>
        <?php endif; ?>
    </div>
</div>

<div class="card mt-3" id="expenses">
    <div class="card-header">
        <h3 class="card-title">Recent expenses</h3>
        <div class="card-actions"><a href="<?php echo e(route('driver.expenses.create')); ?>">New</a></div>
    </div>
    <div class="list-group list-group-flush">
        <?php $__empty_1 = true; $__currentLoopData = $expenses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $expense): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="list-group-item d-flex justify-content-between">
                <div><div class="fw-semibold"><?php echo e($expense->category_label); ?></div><div class="text-secondary"><?php echo e($expense->expense_date?->format('M d, Y')); ?></div></div>
                <div class="text-end"><div><?php echo e(number_format((float)$expense->amount)); ?></div><span class="badge bg-<?php echo e($expense->status_badge); ?>-lt"><?php echo e($expense->status); ?></span></div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="list-group-item text-secondary">No expenses submitted yet.</div>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('company.driver.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\busflow\resources\views\company\driver\dashboard.blade.php ENDPATH**/ ?>