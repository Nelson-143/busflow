<?php $__env->startSection('title', $manifest->manifest_number); ?>

<?php $__env->startSection('content'); ?>
<?php
    $isEditable = ! in_array($manifest->status, ['closed', 'dispatched', 'cancelled'], true);
?>

<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">Vehicle load</div>
                <h2 class="page-title"><?php echo e($manifest->manifest_number); ?></h2>
                <div class="text-secondary"><?php echo e($manifest->origin_location); ?> to <?php echo e($manifest->destination_location); ?></div>
            </div>
            <div class="col-auto">
                <div class="btn-list">
                    <a href="<?php echo e(route('front-desk.manifests.index')); ?>" class="btn">All loads</a>
                    <?php if($manifest->status === 'closed'): ?>
                        <a href="<?php echo e(route('dispatcher.manifests.index')); ?>" class="btn btn-primary">Dispatch this load</a>
                    <?php endif; ?>
                    <?php if($isEditable): ?>
                        <form method="POST" action="<?php echo e(route('front-desk.manifests.close', $manifest)); ?>">
                            <?php echo csrf_field(); ?>
                            <button class="btn btn-primary">Close load</button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        <?php echo $__env->make('company.front-desk.partials.flash', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

        <div class="row row-cards">
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Load state</h3>
                        <span class="badge bg-<?php echo e($manifest->status_badge); ?>-lt ms-auto"><?php echo e(ucwords(str_replace('_', ' ', $manifest->status))); ?></span>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-6">
                                <div class="subheader">Truck</div>
                                <div class="fw-semibold"><?php echo e($manifest->vehicle?->registration_number ?? 'Not assigned'); ?></div>
                            </div>
                            <div class="col-6">
                                <div class="subheader">Driver</div>
                                <div class="fw-semibold"><?php echo e($manifest->driver?->name ?? 'Not assigned'); ?></div>
                            </div>
                            <div class="col-6">
                                <div class="subheader">Target</div>
                                <div><?php echo e($manifest->expected_packages ?: 'No fixed quantity'); ?></div>
                            </div>
                            <div class="col-6">
                                <div class="subheader">Closed</div>
                                <div><?php echo e(optional($manifest->closed_at)->format('M d, H:i') ?? 'Not closed'); ?></div>
                            </div>
                        </div>

                        <?php if($manifest->status === 'closed'): ?>
                            <div class="alert alert-success mt-3 mb-0">
                                <div class="fw-semibold">This vehicle load is closed.</div>
                                <div class="text-secondary">Only scanned parcels are part of this load. Waiting parcels stay available for the next truck.</div>
                            </div>
                        <?php elseif($manifest->status === 'dispatched'): ?>
                            <div class="alert alert-primary mt-3 mb-0">
                                <div class="fw-semibold">This load has been dispatched.</div>
                                <div class="text-secondary">Open the trip to track movement, stops and delivery proof.</div>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-info mt-3 mb-0">
                                <div class="fw-semibold">Scan what enters the truck.</div>
                                <div class="text-secondary">When the truck is full or ready, close the load. Unscanned waybills are not lost; they remain waiting.</div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <?php if($isEditable): ?>
                    <form method="POST" action="<?php echo e(route('front-desk.manifests.assignment', $manifest)); ?>" class="card mt-3">
                        <?php echo csrf_field(); ?>
                        <div class="card-header"><h3 class="card-title">Change truck or driver</h3></div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-12">
                                    <label class="form-label required">Truck</label>
                                    <select name="vehicle_id" class="form-select" required>
                                        <option value="">Select truck</option>
                                        <?php $__currentLoopData = $vehicles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $vehicle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($vehicle->id); ?>" <?php if($manifest->vehicle_id === $vehicle->id): echo 'selected'; endif; ?>>
                                                <?php echo e($vehicle->registration_number); ?>

                                                <?php if($vehicle->capacity_kg): ?> · <?php echo e(number_format((float) $vehicle->capacity_kg)); ?> kg <?php endif; ?>
                                            </option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label class="form-label required">Driver</label>
                                    <select name="driver_id" class="form-select" required>
                                        <option value="">Select driver</option>
                                        <?php $__currentLoopData = $drivers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $driver): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($driver->id); ?>" <?php if($manifest->driver_id === $driver->id): echo 'selected'; endif; ?>><?php echo e($driver->name); ?></option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer text-end"><button class="btn">Update assignment</button></div>
                    </form>
                <?php endif; ?>
            </div>
            <div class="col-lg-8">
                <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('manifest-scanner', ['manifest' => $manifest]);

$__html = app('livewire')->mount($__name, $__params, 'manifest-scanner-'.$manifest->id, $__slots ?? [], get_defined_vars());

echo $__html;

unset($__html);
unset($__name);
unset($__params);
unset($__split);
if (isset($__slots)) unset($__slots);
?>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.tabler', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\busflow\resources\views\company\front-desk\manifests\show.blade.php ENDPATH**/ ?>