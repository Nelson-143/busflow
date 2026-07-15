<?php $__env->startSection('title', 'Vehicles'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">Fleet</div>
                <h2 class="page-title">Vehicles</h2>
            </div>
            <div class="col-auto ms-auto">
                <a href="<?php echo e(route('owner.vehicles.create', ['type' => 'trailer'])); ?>" class="btn">
                    Add trailer
                </a>
                <a href="<?php echo e(route('owner.vehicles.create')); ?>" class="btn btn-primary">
                    <img src="<?php echo e(asset('assets/svg/plus.svg')); ?>" alt="" width="18" height="18">
                    Add vehicle
                </a>
            </div>
        </div>
    </div>
</div>
<div class="page-body">
    <div class="container-xl">
        <?php if(session('success')): ?><div class="alert alert-success"><?php echo e(session('success')); ?></div><?php endif; ?>
        <form class="row g-2 mb-3">
            <div class="col-md"><input class="form-control" name="search" value="<?php echo e(request('search')); ?>" placeholder="Search registration, make or model"></div>
            <div class="col-md-2"><select class="form-select" name="type"><option value="">All types</option><?php $__currentLoopData = ['truck','trailer','van','motorcycle','tanker']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($type); ?>" <?php if(request('type')===$type): echo 'selected'; endif; ?>><?php echo e(ucfirst($type)); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
            <div class="col-md-2"><select class="form-select" name="status"><option value="">All statuses</option><?php $__currentLoopData = ['available','in_use','maintenance','retired']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($status); ?>" <?php if(request('status')===$status): echo 'selected'; endif; ?>><?php echo e(ucwords(str_replace('_',' ',$status))); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
            <div class="col-auto"><button class="btn btn-outline-secondary">Filter</button></div>
        </form>
        <div class="card">
            <div class="table-responsive">
                <table class="table table-vcenter card-table">
                    <thead><tr><th>Vehicle</th><th>Configuration</th><th>Location</th><th>Status</th><th>Compliance</th><th></th></tr></thead>
                    <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $vehicles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $vehicle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <span class="avatar avatar-md bg-green-lt" style="background-image:url('<?php echo e($vehicle->image_url ? asset('storage/'.$vehicle->image_url) : asset('assets/svg/'.($vehicle->type === 'motorcycle' ? 'motorbike' : ($vehicle->type === 'van' ? 'car-suv' : 'truck')).'.svg')); ?>')"></span>
                                    <div><a class="fw-semibold text-reset" href="<?php echo e(route('owner.vehicles.show',$vehicle)); ?>"><?php echo e($vehicle->registration_number); ?></a><div class="text-muted"><?php echo e(trim($vehicle->make.' '.$vehicle->model) ?: ucfirst($vehicle->type)); ?></div></div>
                                </div>
                            </td>
                            <td>
                                <div><?php echo e(ucfirst($vehicle->type)); ?> &middot; <?php echo e($vehicle->tire_capacity); ?> tires</div>
                                <div class="text-muted"><?php echo e(number_format($vehicle->capacity_kg ?? 0)); ?> kg &middot; <?php echo e($vehicle->assets_count); ?> assets</div>
                                <?php if($vehicle->type === 'trailer'): ?>
                                    <div class="small text-primary">
                                        Attached to:
                                        <?php $__empty_2 = true; $__currentLoopData = $vehicle->towingVehicles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $towVehicle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_2 = false; ?>
                                            <a href="<?php echo e(route('owner.vehicles.show', $towVehicle)); ?>"><?php echo e($towVehicle->registration_number); ?></a><?php echo e(! $loop->last ? ', ' : ''); ?>

                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_2): ?>
                                            Not attached
                                        <?php endif; ?>
                                    </div>
                                <?php elseif($vehicle->trailer): ?>
                                    <div class="small text-primary">Trailer: <a href="<?php echo e(route('owner.vehicles.show', $vehicle->trailer)); ?>"><?php echo e($vehicle->trailer->registration_number); ?></a></div>
                                <?php else: ?>
                                    <div class="small text-muted">No trailer attached</div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="fw-semibold"><?php echo e($vehicle->current_location ?: 'Not set'); ?></div>
                                <div class="text-muted small">Available <?php echo e($vehicle->available_from?->format('d M, H:i') ?? 'now'); ?></div>
                            </td>
                            <td><span class="badge bg-<?php echo e($vehicle->status_badge); ?>-lt"><?php echo e(ucwords(str_replace('_',' ',$vehicle->status))); ?></span></td>
                            <td><div class="small">Insurance: <?php echo e($vehicle->insurance_expiry?->format('d M Y') ?? 'Not set'); ?></div><div class="small text-muted">Registration: <?php echo e($vehicle->registration_expiry?->format('d M Y') ?? 'Not set'); ?></div></td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <a href="<?php echo e(route('owner.vehicles.show', $vehicle)); ?>" class="btn btn-icon btn-ghost-primary" title="View vehicle details" aria-label="View vehicle details">
                                        <img src="<?php echo e(asset('assets/svg/eye.svg')); ?>" alt="" width="18" height="18">
                                    </a>
                                    <a href="<?php echo e(route('owner.vehicles.edit', $vehicle)); ?>" class="btn btn-icon btn-ghost-secondary" title="Edit vehicle" aria-label="Edit vehicle">
                                        <img src="<?php echo e(asset('assets/svg/edit.svg')); ?>" alt="" width="18" height="18">
                                    </a>
                                    <form method="POST" action="<?php echo e(route('owner.vehicles.destroy', $vehicle)); ?>" onsubmit="return confirm('Delete this vehicle from the tenant account?')">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button class="btn btn-icon btn-ghost-danger" title="Delete vehicle" aria-label="Delete vehicle">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="6" class="text-center text-muted py-5">No vehicles match this view. Add the first vehicle to begin fleet setup.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <?php if($vehicles->hasPages()): ?><div class="card-footer"><?php echo e($vehicles->links()); ?></div><?php endif; ?>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.tabler', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\busflow\resources\views\company\owner\vehicles\index.blade.php ENDPATH**/ ?>