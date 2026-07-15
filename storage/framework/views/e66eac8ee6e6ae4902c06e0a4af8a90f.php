<?php $__env->startSection('title', 'New Booking'); ?>
<?php $__env->startSection('heading', $customer->name); ?>

<?php $__env->startPush('page-styles'); ?>
<style>
    .tf-blur-modal-backdrop.modal-backdrop.show {
        opacity: 1;
        background: rgba(16, 24, 40, .42);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
    }

    .tf-soft-modal .modal-content {
        border: 1px solid rgba(255, 255, 255, .55);
        box-shadow: 0 24px 70px rgba(15, 23, 42, .26);
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="container-xl">
    <form method="POST" action="<?php echo e(route('customer.shipments.store')); ?>" enctype="multipart/form-data" class="card"><?php echo csrf_field(); ?>
        <div class="card-header"><h3 class="card-title">Request delivery price</h3></div>
        <div class="card-body"><div class="row g-3">
            <div class="col-12">
                <label class="form-label">Saved route</label>
                <select id="saved_route" class="form-select">
                    <option value="">Choose route or type places below</option>
                    <?php $__currentLoopData = ($routeOptions ?? []); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $route): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php ($routeStops = $route['stops'] ?? []); ?>
                        <option value="<?php echo e($loop->index); ?>" data-origin="<?php echo e($route['origin'] ?? ''); ?>" data-destination="<?php echo e($route['destination'] ?? ''); ?>" data-distance="<?php echo e($route['distance_km'] ?? ''); ?>" data-stops="<?php echo e(implode('|', $routeStops)); ?>"><?php echo e($route['name'] ?? (($route['origin'] ?? '').' to '.($route['destination'] ?? ''))); ?> <?php if($routeStops): ?> · via <?php echo e(implode(', ', $routeStops)); ?> <?php endif; ?> <?php if(!empty($route['distance_km'])): ?> · <?php echo e($route['distance_km']); ?> km <?php endif; ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <div id="route_stops_preview" class="form-hint mt-1"></div>
            </div>
            <div class="col-md-6"><label class="form-label required">Pickup place</label><input name="origin_location" id="origin_location" value="<?php echo e(old('origin_location', $customer->profile?->default_origin)); ?>" class="form-control" required></div>
            <div class="col-md-6"><label class="form-label required">Delivery place</label><input name="destination_location" id="destination_location" value="<?php echo e(old('destination_location', $customer->profile?->default_destination)); ?>" class="form-control" required></div>
            <div class="col-md-4"><label class="form-label required">Goods type</label><select name="cargo_type" id="cargo_type" class="form-select" required><?php $__currentLoopData = ['general'=>'General goods','electronics'=>'Electronics','agriculture'=>'Farm goods','construction'=>'Building materials','fuel'=>'Fuel','other'=>'Other']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value=>$label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($value); ?>" <?php if(old('cargo_type', 'general') === $value): echo 'selected'; endif; ?>><?php echo e($label); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
            <div class="col-md-4">
                <label class="form-label">Cargo measure</label>
                <div class="input-group">
                    <input type="number" step="0.01" name="measurement_quantity" value="<?php echo e(old('measurement_quantity', old('weight_kg'))); ?>" class="form-control">
                    <select name="measurement_unit" class="form-select" style="max-width: 120px">
                        <?php $__currentLoopData = ['kg' => 'kg', 'tons' => 'tons', 'liters' => 'liters', 'cbm' => 'CBM', 'pallets' => 'pallets', 'pieces' => 'pieces']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($value); ?>" <?php if(old('measurement_unit', 'kg') === $value): echo 'selected'; endif; ?>><?php echo e($label); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
            </div>
            <div class="col-md-4"><label class="form-label">Weight equivalent (kg)</label><input type="number" step="0.01" name="weight_kg" value="<?php echo e(old('weight_kg')); ?>" class="form-control"></div>
            <div class="col-md-4"><label class="form-label">Volume (CBM)</label><input type="number" step="0.01" name="volume_cbm" value="<?php echo e(old('volume_cbm')); ?>" class="form-control"></div>
            <div class="col-md-4"><label class="form-label">Load type</label><select name="container_type" id="container_type" class="form-select"><option value="" <?php if(old('container_type') === null): echo 'selected'; endif; ?>>Loose or not set</option><option value="loose_cargo" <?php if(old('container_type') === 'loose_cargo'): echo 'selected'; endif; ?>>Loose goods</option><option value="20ft" <?php if(old('container_type') === '20ft'): echo 'selected'; endif; ?>>20ft container</option><option value="40ft" <?php if(old('container_type') === '40ft'): echo 'selected'; endif; ?>>40ft container</option><option value="tanker" <?php if(old('container_type') === 'tanker'): echo 'selected'; endif; ?>>Tanker</option><option value="other" <?php if(old('container_type') === 'other'): echo 'selected'; endif; ?>>Other</option></select></div>
            <div class="col-md-4"><label class="form-label">Pickup date</label><input type="date" name="requested_pickup_date" class="form-control"></div>
            <div class="col-md-4"><label class="form-label required">Delivery speed</label><select name="priority" class="form-select" required><option value="normal" <?php if(old('priority', 'normal') === 'normal'): echo 'selected'; endif; ?>>Normal</option><option value="urgent" <?php if(old('priority') === 'urgent'): echo 'selected'; endif; ?>>Urgent</option><option value="express" <?php if(old('priority') === 'express'): echo 'selected'; endif; ?>>Express</option></select></div>
            <div class="col-12"><label class="form-label">Goods description</label><textarea name="cargo_description" rows="3" class="form-control"><?php echo e(old('cargo_description')); ?></textarea></div>
            <div class="col-12"><label class="form-label">Notes</label><textarea name="notes" rows="3" class="form-control"><?php echo e(old('notes')); ?></textarea></div>
            <?php if($customer->profile?->allow_document_upload): ?><div class="col-12"><label class="form-label">Documents</label><input type="file" name="documents[]" class="form-control" multiple></div><?php endif; ?>
        </div></div>
        <div class="modal modal-blur fade tf-soft-modal" id="customCargoModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header"><h5 class="modal-title">Type of goods</h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
                    <div class="modal-body"><label class="form-label">Goods name</label><input name="custom_cargo_type" id="custom_cargo_type" value="<?php echo e(old('custom_cargo_type')); ?>" class="form-control"></div>
                    <div class="modal-footer"><button type="button" class="btn" id="cancelCustomCargo" data-bs-dismiss="modal">Cancel</button><button type="button" class="btn btn-primary" data-bs-dismiss="modal">Use this</button></div>
                </div>
            </div>
        </div>
        <div class="modal modal-blur fade tf-soft-modal" id="customLoadModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header"><h5 class="modal-title">Load name</h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
                    <div class="modal-body"><label class="form-label">Load name</label><input name="custom_container_type" id="custom_container_type" value="<?php echo e(old('custom_container_type')); ?>" class="form-control"></div>
                    <div class="modal-footer"><button type="button" class="btn" id="cancelCustomLoad" data-bs-dismiss="modal">Cancel</button><button type="button" class="btn btn-primary" data-bs-dismiss="modal">Use this</button></div>
                </div>
            </div>
        </div>
        <div class="card-footer text-end"><button class="btn btn-primary">Submit request</button></div>
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('page-scripts'); ?>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const cargoSelect = document.getElementById('cargo_type');
    const customCargoInput = document.getElementById('custom_cargo_type');
    const customCargoModalElement = document.getElementById('customCargoModal');
    const cancelCustomCargo = document.getElementById('cancelCustomCargo');
    const containerSelect = document.getElementById('container_type');
    const customLoadInput = document.getElementById('custom_container_type');
    const customLoadModalElement = document.getElementById('customLoadModal');
    const cancelCustomLoad = document.getElementById('cancelCustomLoad');
    const routeSelect = document.getElementById('saved_route');
    const pickupInput = document.getElementById('origin_location');
    const deliveryInput = document.getElementById('destination_location');
    const stopsPreview = document.getElementById('route_stops_preview');
    const customCargoModal = customCargoModalElement ? new bootstrap.Modal(customCargoModalElement) : null;
    const customLoadModal = customLoadModalElement ? new bootstrap.Modal(customLoadModalElement) : null;

    const blurBackdrop = () => {
        document.querySelector('.modal-backdrop')?.classList.add('tf-blur-modal-backdrop');
    };

    cargoSelect.addEventListener('change', () => {
        if (cargoSelect.value === 'other') {
            customCargoModal?.show();
        }
    });

    containerSelect.addEventListener('change', () => {
        if (containerSelect.value === 'other') {
            customLoadModal?.show();
        }
    });

    customCargoModalElement?.addEventListener('shown.bs.modal', () => {
        customCargoInput?.focus();
        blurBackdrop();
    });

    customLoadModalElement?.addEventListener('shown.bs.modal', () => {
        customLoadInput?.focus();
        blurBackdrop();
    });

    cancelCustomCargo?.addEventListener('click', () => {
        if (!customCargoInput?.value.trim()) {
            cargoSelect.value = 'general';
        }
    });

    cancelCustomLoad?.addEventListener('click', () => {
        if (!customLoadInput?.value.trim()) {
            containerSelect.value = '';
        }
    });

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

    if (cargoSelect.value === 'other' && <?php echo json_encode($errors->any(), 15, 512) ?>) {
        customCargoModal?.show();
    }

    if (containerSelect.value === 'other' && <?php echo json_encode($errors->any(), 15, 512) ?>) {
        customLoadModal?.show();
    }
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('company.customer.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\busflow\resources\views\company\customer\shipments\create.blade.php ENDPATH**/ ?>