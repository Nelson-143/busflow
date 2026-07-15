<?php $__env->startSection('title', 'Create Reposition Trip'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">Dispatcher</div>
                <h2 class="page-title">Move Empty Truck</h2>
            </div>
            <div class="col-auto ms-auto">
                <a href="<?php echo e(route('dispatcher.trips.index')); ?>" class="btn">Back to trips</a>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        <?php echo $__env->make('company.dispatcher.partials.flash', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

        <div class="row g-3">
            <div class="col-lg-8">
                <form method="POST" action="<?php echo e(route('dispatcher.trips.reposition.store')); ?>" class="card">
                    <?php echo csrf_field(); ?>
                    <div class="card-header">
                        <h3 class="card-title">Reposition details</h3>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label required">Truck</label>
                                <select name="vehicle_id" class="form-select js-reposition-vehicle" required>
                                    <option value="">Select available truck</option>
                                    <?php $__currentLoopData = $vehicles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $vehicle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($vehicle->id); ?>" data-location="<?php echo e($vehicle->current_location); ?>" <?php if(old('vehicle_id') === $vehicle->id): echo 'selected'; endif; ?>>
                                            <?php echo e($vehicle->registration_number); ?> · <?php echo e($vehicle->current_location ?: 'set start location below'); ?> · <?php echo e(number_format((float) $vehicle->current_odometer_km)); ?> km
                                        </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                                <div class="form-hint">Only available trucks are shown. The start point comes from the truck location.</div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label required">Driver</label>
                                <select name="driver_id" class="form-select" required>
                                    <option value="">Select available driver</option>
                                    <?php $__currentLoopData = $drivers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $driver): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($driver->id); ?>" <?php if(old('driver_id') === $driver->id): echo 'selected'; endif; ?>><?php echo e($driver->name); ?> · <?php echo e($driver->phone); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Start location</label>
                                <input name="origin_location" list="reposition-location-options" class="form-control js-origin-location" value="<?php echo e(old('origin_location')); ?>" placeholder="Auto-filled from truck location">
                                <div class="form-hint">Uses the truck current location. You can type it only when the truck location is not set.</div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label required">Move truck to</label>
                                <input name="destination_location" list="reposition-location-options" class="form-control" value="<?php echo e(old('destination_location')); ?>" placeholder="Select saved location or type a new one" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label required">Departure</label>
                                <input type="datetime-local" name="planned_departure" class="form-control" value="<?php echo e(old('planned_departure')); ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Expected arrival</label>
                                <input type="datetime-local" name="planned_arrival" class="form-control" value="<?php echo e(old('planned_arrival')); ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Route distance</label>
                                <div class="input-group">
                                    <input type="number" step="0.01" min="0" name="route_distance_km" class="form-control" value="<?php echo e(old('route_distance_km')); ?>" placeholder="0.00">
                                    <span class="input-group-text">km</span>
                                </div>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Dispatch notes</label>
                                <textarea name="notes" class="form-control" rows="3" placeholder="Why this truck is being moved, expected expenses, or branch instruction"><?php echo e(old('notes')); ?></textarea>
                            </div>
                        </div>
                        <datalist id="reposition-location-options">
                            <?php $__currentLoopData = $locationOptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $location): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($location); ?>"></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </datalist>
                    </div>
                    <div class="card-footer d-flex justify-content-end gap-2">
                        <a href="<?php echo e(route('dispatcher.trips.index')); ?>" class="btn">Cancel</a>
                        <button class="btn btn-primary">Create reposition trip</button>
                    </div>
                </form>
            </div>

            <div class="col-lg-4">
                <div class="card">
                    <div class="card-body">
                        <div class="subheader">How this works</div>
                        <h3 class="mb-2">Empty move, real cost</h3>
                        <p class="text-secondary mb-3">Use this when a truck must move from its current branch or stop to another origin before loading cargo.</p>
                        <div class="list-group list-group-flush">
                            <div class="list-group-item px-0">
                                <div class="fw-semibold">No cargo revenue</div>
                                <div class="text-secondary">The trip has no shipment order attached.</div>
                            </div>
                            <div class="list-group-item px-0">
                                <div class="fw-semibold">Expenses still count</div>
                                <div class="text-secondary">Fuel, tolls, and driver costs can be logged against the trip.</div>
                            </div>
                            <div class="list-group-item px-0">
                                <div class="fw-semibold">Vehicle location updates</div>
                                <div class="text-secondary">When completed, the truck becomes available at the destination.</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('page-scripts'); ?>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const vehicleSelect = document.querySelector('.js-reposition-vehicle');
    const originInput = document.querySelector('.js-origin-location');

    function syncOrigin() {
        const selected = vehicleSelect?.selectedOptions?.[0];
        const location = selected?.dataset?.location || '';

        if (originInput && location) {
            originInput.value = location;
            originInput.readOnly = true;
        } else if (originInput) {
            originInput.readOnly = false;
        }
    }

    vehicleSelect?.addEventListener('change', syncOrigin);
    syncOrigin();
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.tabler', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\busflow\resources\views\company\dispatcher\trips\reposition-create.blade.php ENDPATH**/ ?>