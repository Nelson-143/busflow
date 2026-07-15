<?php $__env->startSection('title', 'Drivers'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row align-items-center">
            <div class="col">
                <div class="page-pretitle">Fleet</div>
                <h2 class="page-title">Drivers</h2>
            </div>
            <div class="col-auto">
                <a href="<?php echo e(route('owner.drivers.create')); ?>" class="btn btn-primary">Add driver</a>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        <?php if(session('success')): ?>
            <div class="alert alert-success"><?php echo e(session('success')); ?></div>
        <?php endif; ?>

        <form class="row g-2 mb-3">
            <div class="col-md">
                <input class="form-control" name="search" value="<?php echo e(request('search')); ?>" placeholder="Search name, employee number or phone">
            </div>
            <div class="col-md-3">
                <select class="form-select" name="status">
                    <option value="">All statuses</option>
                    <?php $__currentLoopData = ['active','suspended','on_leave','terminated']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($status); ?>" <?php if(request('status') === $status): echo 'selected'; endif; ?>><?php echo e(ucwords(str_replace('_', ' ', $status))); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="col-auto">
                <button class="btn btn-outline-secondary">Filter</button>
            </div>
        </form>

        <div class="card">
            <div class="table-responsive">
                <table class="table table-vcenter card-table">
                    <thead>
                        <tr>
                            <th>Driver</th>
                            <th>Readiness</th>
                            <th>License</th>
                            <th>Assigned vehicle</th>
                            <th>App access</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $drivers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $driver): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <span class="avatar" style="<?php echo e($driver->passport_photo_url ? "background-image:url('".asset('storage/'.$driver->passport_photo_url)."')" : ''); ?>">
                                            <?php echo e(!$driver->passport_photo_url ? strtoupper(substr($driver->name, 0, 2)) : ''); ?>

                                        </span>
                                        <div>
                                            <a class="fw-semibold text-reset" href="<?php echo e(route('owner.drivers.show', $driver)); ?>"><?php echo e($driver->name); ?></a>
                                            <div class="text-muted"><?php echo e($driver->employee_number); ?> &middot; <?php echo e($driver->phone); ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-<?php echo e($driver->is_ready_for_assignment ? 'success' : 'warning'); ?>-lt">
                                        <?php echo e($driver->is_ready_for_assignment ? 'Ready' : ucwords(str_replace('_', ' ', $driver->status))); ?>

                                    </span>
                                    <div class="text-muted"><?php echo e(ucwords(str_replace('_', ' ', $driver->availability_status))); ?></div>
                                </td>
                                <td>
                                    <div><?php echo e($driver->license_number); ?></div>
                                    <div class="<?php echo e($driver->license_expiry->isPast() ? 'text-danger' : 'text-muted'); ?>">
                                        Expires <?php echo e($driver->license_expiry->format('d M Y')); ?>

                                    </div>
                                </td>
                                <td><?php echo e($driver->currentVehicle?->vehicle?->registration_number ?? 'Not assigned'); ?></td>
                                <td><?php echo e(ucwords(str_replace('_', ' ', $driver->pwa_status))); ?></td>
                                <td class="text-end">
                                    <div class="btn-list justify-content-end flex-nowrap">
                                        <a href="<?php echo e(route('owner.drivers.show', $driver)); ?>" class="btn btn-sm">View</a>
                                        <a href="<?php echo e(route('owner.drivers.edit', $driver)); ?>" class="btn btn-sm">Edit</a>
                                        <form method="POST" action="<?php echo e(route('owner.drivers.destroy', $driver)); ?>" onsubmit="return confirm('Archive this driver? Existing trips and expenses stay linked, but the driver leaves the active roster.')">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <button class="btn btn-sm btn-outline-danger">Archive</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="6" class="text-center text-muted py-5">No drivers match this view.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <?php if($drivers->hasPages()): ?>
                <div class="card-footer"><?php echo e($drivers->links()); ?></div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.tabler', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\busflow\resources\views\company\owner\drivers\index.blade.php ENDPATH**/ ?>