<?php $__env->startSection('title', 'Maintenance'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">Fleet lifecycle</div>
                <h2 class="page-title">Maintenance</h2>
                <div class="text-secondary">Scheduled work, workshop follow-up, parts usage and vehicle readiness.</div>
            </div>
            <div class="col-auto ms-auto">
                <a href="<?php echo e(route('owner.maintenance.create')); ?>" class="btn btn-primary">
                    <i class="ti ti-plus me-1"></i> Schedule maintenance
                </a>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        <?php if(session('success')): ?>
            <div class="alert alert-success"><?php echo e(session('success')); ?></div>
        <?php endif; ?>

        <div class="row row-cards mb-3">
            <div class="col-md-6">
                <div class="card card-sm">
                    <div class="card-body">
                        <div class="subheader">Overdue vehicles</div>
                        <div class="h1 text-danger mb-1"><?php echo e($dueVehicles->count()); ?></div>
                        <div class="text-secondary">Require service before normal assignment.</div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card card-sm">
                    <div class="card-body">
                        <div class="subheader">Due within 500 km</div>
                        <div class="h1 text-warning mb-1"><?php echo e($dueSoon->count()); ?></div>
                        <div class="text-secondary">Plan service before the next long trip.</div>
                    </div>
                </div>
            </div>
        </div>

        <?php if($dueVehicles->isNotEmpty() || $dueSoon->isNotEmpty()): ?>
            <div class="card mb-3">
                <div class="card-header">
                    <h3 class="card-title">Service alerts</h3>
                </div>
                <div class="table-responsive">
                    <table class="table card-table table-vcenter">
                        <thead>
                            <tr>
                                <th>Vehicle</th>
                                <th>Current</th>
                                <th>Service due</th>
                                <th>Remaining</th>
                                <th class="w-1"></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $dueVehicles->concat($dueSoon); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $vehicle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td><a href="<?php echo e(route('owner.vehicles.show', $vehicle)); ?>" class="fw-semibold"><?php echo e($vehicle->registration_number); ?></a></td>
                                    <td><?php echo e(number_format($vehicle->current_odometer_km)); ?> km</td>
                                    <td><?php echo e(number_format($vehicle->next_service_odometer)); ?> km</td>
                                    <td class="<?php echo e($vehicle->service_remaining_km <= 0 ? 'text-danger' : 'text-warning'); ?>">
                                        <?php echo e($vehicle->service_remaining_km <= 0 ? number_format(abs($vehicle->service_remaining_km)).' km overdue' : number_format($vehicle->service_remaining_km).' km'); ?>

                                    </td>
                                    <td><a href="<?php echo e(route('owner.maintenance.create', ['vehicle' => $vehicle->id])); ?>" class="btn btn-sm">Schedule</a></td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>

        <div class="card mb-3">
            <div class="card-body">
                <form class="row g-2 align-items-end">
                    <div class="col-md-4">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="">All work orders</option>
                            <?php $__currentLoopData = ['scheduled', 'in_progress', 'completed', 'cancelled']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($status); ?>" <?php if(request('status') === $status): echo 'selected'; endif; ?>><?php echo e(ucwords(str_replace('_', ' ', $status))); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="col-auto">
                        <button class="btn">Filter</button>
                    </div>
                    <?php if(request()->filled('status')): ?>
                        <div class="col-auto">
                            <a href="<?php echo e(route('owner.maintenance.index')); ?>" class="btn btn-ghost-secondary">Clear</a>
                        </div>
                    <?php endif; ?>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Work orders</h3>
            </div>
            <div class="table-responsive">
                <table class="table table-vcenter card-table">
                    <thead>
                        <tr>
                            <th>Work order</th>
                            <th>Vehicle</th>
                            <th>Schedule</th>
                            <th>Mechanic</th>
                            <th>Status</th>
                            <th>Cost</th>
                            <th class="w-1">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $logs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <?php
                                $statusTone = match($log->status) {
                                    'completed' => 'success',
                                    'in_progress' => 'warning',
                                    'cancelled' => 'secondary',
                                    default => 'blue',
                                };
                            ?>
                            <tr>
                                <td>
                                    <a class="fw-semibold" href="<?php echo e(route('owner.maintenance.show', $log)); ?>"><?php echo e(ucwords(str_replace('_', ' ', $log->service_type))); ?></a>
                                    <div class="text-secondary"><?php echo e(ucfirst($log->priority)); ?> priority</div>
                                </td>
                                <td><?php echo e($log->vehicle?->registration_number ?? 'Vehicle removed'); ?></td>
                                <td><?php echo e($log->scheduled_at?->format('d M Y H:i') ?? 'Not set'); ?></td>
                                <td><?php echo e($log->mechanic?->name ?? 'Unassigned'); ?></td>
                                <td><span class="badge bg-<?php echo e($statusTone); ?>-lt"><?php echo e(ucwords(str_replace('_', ' ', $log->status))); ?></span></td>
                                <td><?php echo e(number_format((float) ($log->status === 'completed' ? $log->total_cost : $log->estimated_cost), 2)); ?></td>
                                <td>
                                    <div class="btn-list flex-nowrap">
                                        <a href="<?php echo e(route('owner.maintenance.show', $log)); ?>" class="btn btn-sm">Open</a>
                                        <?php if($log->canBeDeleted()): ?>
                                            <form method="POST" action="<?php echo e(route('owner.maintenance.destroy', $log)); ?>" onsubmit="return confirm('Delete this scheduled maintenance work order?')">
                                                <?php echo csrf_field(); ?>
                                                <?php echo method_field('DELETE'); ?>
                                                <button class="btn btn-sm btn-outline-danger">Delete</button>
                                            </form>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="7" class="text-center text-secondary py-5">No maintenance work orders yet.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <?php if($logs->hasPages()): ?>
                <div class="card-footer"><?php echo e($logs->links()); ?></div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.tabler', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\busflow\resources\views\company\owner\maintenance\index.blade.php ENDPATH**/ ?>