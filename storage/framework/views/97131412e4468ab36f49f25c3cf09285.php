<?php $__env->startSection('title', 'Plan Vehicle Load'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">Individual parcels</div>
                <h2 class="page-title">Plan Vehicle Load</h2>
                <div class="text-secondary">Select the route, truck and driver before loading. Parcels are added by scan after the load is created.</div>
            </div>
            <div class="col-auto">
                <a href="<?php echo e(route('front-desk.manifests.index')); ?>" class="btn">Back to loading</a>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        <?php echo $__env->make('company.front-desk.partials.flash', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

        <form method="POST" action="<?php echo e(route('front-desk.manifests.store')); ?>" class="card">
            <?php echo csrf_field(); ?>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label">Saved route</label>
                        <select id="saved_route" class="form-select">
                            <option value="">Choose route or type places below</option>
                            <?php $__currentLoopData = ($routeOptions ?? []); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $route): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php ($routeStops = $route['stops'] ?? []); ?>
                                <option value="<?php echo e($loop->index); ?>" data-origin="<?php echo e($route['origin'] ?? ''); ?>" data-destination="<?php echo e($route['destination'] ?? ''); ?>" data-stops="<?php echo e(implode('|', $routeStops)); ?>">
                                    <?php echo e($route['name'] ?? (($route['origin'] ?? '').' to '.($route['destination'] ?? ''))); ?>

                                    <?php if($routeStops): ?> · via <?php echo e(implode(', ', $routeStops)); ?> <?php endif; ?>
                                    <?php if(!empty($route['distance_km'])): ?> · <?php echo e($route['distance_km']); ?> km <?php endif; ?>
                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                        <div id="route_stops_preview" class="form-hint mt-1"></div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label required">Loading branch</label>
                        <input name="origin_location" id="origin_location" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label required">Destination branch</label>
                        <input name="destination_location" id="destination_location" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label required">Truck</label>
                        <select name="vehicle_id" class="form-select" required>
                            <option value="">Select loading truck</option>
                            <?php $__currentLoopData = $vehicles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $vehicle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($vehicle->id); ?>" <?php if(old('vehicle_id') === $vehicle->id): echo 'selected'; endif; ?>>
                                    <?php echo e($vehicle->registration_number); ?> · <?php echo e(Str::headline($vehicle->type ?? 'vehicle')); ?> · <?php echo e($vehicle->current_location ?: 'location not set'); ?>

                                    <?php if($vehicle->capacity_kg): ?> · <?php echo e(number_format((float) $vehicle->capacity_kg)); ?> kg <?php endif; ?>
                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                        <div class="form-hint">Only trucks ready for loading are shown. The truck must be at the loading branch.</div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label required">Driver</label>
                        <select name="driver_id" class="form-select" required>
                            <option value="">Select driver</option>
                            <?php $__currentLoopData = $drivers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $driver): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($driver->id); ?>" <?php if(old('driver_id') === $driver->id): echo 'selected'; endif; ?>><?php echo e($driver->name); ?> · <?php echo e($driver->phone); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                        <div class="form-hint">Only available drivers with valid licenses are shown.</div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Loading target</label>
                        <input type="number" name="expected_packages" class="form-control" value="<?php echo e(old('expected_packages', 0)); ?>">
                        <div class="form-hint">Optional guide only. Close the load when the truck is physically full or ready.</div>
                    </div>
                    <div class="col-md-8">
                        <label class="form-label">Notes</label>
                        <input name="notes" class="form-control" value="<?php echo e(old('notes')); ?>" placeholder="Optional loading instruction">
                    </div>
                </div>
            </div>
            <div class="card-footer text-end">
                <button class="btn btn-primary">Create and start loading</button>
            </div>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('page-scripts'); ?>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const routeSelect = document.getElementById('saved_route');
    const pickupInput = document.getElementById('origin_location');
    const deliveryInput = document.getElementById('destination_location');
    const stopsPreview = document.getElementById('route_stops_preview');

    routeSelect?.addEventListener('change', () => {
        const option = routeSelect.selectedOptions[0];

        if (!option?.dataset.origin) {
            if (stopsPreview) {
                stopsPreview.textContent = '';
            }
            return;
        }

        pickupInput.value = option.dataset.origin || '';
        deliveryInput.value = option.dataset.destination || '';

        const stops = (option.dataset.stops || '').split('|').filter(Boolean);
        if (stopsPreview) {
            stopsPreview.textContent = stops.length ? `Route stops: ${stops.join(' -> ')}` : 'Direct route with no saved intermediate stops.';
        }
    });
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.tabler', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\busflow\resources\views\company\front-desk\manifests\create.blade.php ENDPATH**/ ?>