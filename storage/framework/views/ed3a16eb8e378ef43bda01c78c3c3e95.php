<?php echo csrf_field(); ?>
<?php if(isset($waybill)): ?>
    <?php echo method_field('PUT'); ?>
<?php endif; ?>
<div class="card-body">
    <div class="row g-3">
        <div class="col-md-6"><label class="form-label">Linked customer</label><select name="customer_id" class="form-select"><option value="">Walk-in B2C shipment only</option><?php $__currentLoopData = $customers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $customer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($customer->id); ?>" <?php if(old('customer_id', $waybill->customer_id ?? '') === $customer->id): echo 'selected'; endif; ?>><?php echo e($customer->name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select><div class="form-hint">Leave this empty for normal walk-in senders and receivers. They receive tracking by phone without creating accounts.</div></div>
        <div class="col-md-3"><label class="form-label">Service</label><select name="service_type" class="form-select"><option value="regular" <?php if(old('service_type', $waybill->service_type ?? '') === 'regular'): echo 'selected'; endif; ?>>Regular</option><option value="express" <?php if(old('service_type', $waybill->service_type ?? '') === 'express'): echo 'selected'; endif; ?>>Express</option><option value="same_day" <?php if(old('service_type', $waybill->service_type ?? '') === 'same_day'): echo 'selected'; endif; ?>>Same day</option></select></div>
        <div class="col-md-3"><label class="form-label">Payment</label><select name="payment_method" class="form-select"><option value="cash" <?php if(old('payment_method', $waybill->payment_method ?? '') === 'cash'): echo 'selected'; endif; ?>>Cash</option><option value="mobile_money" <?php if(old('payment_method', $waybill->payment_method ?? '') === 'mobile_money'): echo 'selected'; endif; ?>>M-Pesa / mobile money</option><option value="card" <?php if(old('payment_method', $waybill->payment_method ?? '') === 'card'): echo 'selected'; endif; ?>>Card</option><option value="credit_account" <?php if(old('payment_method', $waybill->payment_method ?? '') === 'credit_account'): echo 'selected'; endif; ?>>Credit account</option></select></div>
        <div class="col-md-6"><label class="form-label required">Sender name</label><input name="shipper_name" class="form-control" value="<?php echo e(old('shipper_name', $waybill->shipper_name ?? '')); ?>" required></div>
        <div class="col-md-3"><label class="form-label required">Sender phone</label><input name="shipper_phone" class="form-control" value="<?php echo e(old('shipper_phone', $waybill->shipper_phone ?? '')); ?>" required></div>
        <div class="col-md-6"><label class="form-label required">Receiver name</label><input name="consignee_name" class="form-control" value="<?php echo e(old('consignee_name', $waybill->consignee_name ?? '')); ?>" required></div>
        <div class="col-md-3"><label class="form-label required">Receiver phone</label><input name="consignee_phone" class="form-control" value="<?php echo e(old('consignee_phone', $waybill->consignee_phone ?? '')); ?>" required></div>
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
        <div class="col-md-4 d-none" id="route_delivery_stop_box">
            <label class="form-label">Delivery stop</label>
            <select id="route_delivery_stop" class="form-select"></select>
            <div class="form-hint">Choose the exact stop for this package if it is not going to the final town.</div>
        </div>
        <div class="col-md-6"><label class="form-label required">Pickup place</label><input name="origin_location" id="origin_location" class="form-control" value="<?php echo e(old('origin_location', $waybill->origin_location ?? '')); ?>" required></div>
        <div class="col-md-6"><label class="form-label required">Delivery place</label><input name="destination_location" id="destination_location" class="form-control" value="<?php echo e(old('destination_location', $waybill->destination_location ?? '')); ?>" required></div>
        <div class="col-md-4"><label class="form-label required">Package name</label><input name="package_name" class="form-control" value="<?php echo e(old('package_name', $waybill->package_name ?? '')); ?>" required></div>
        <div class="col-md-3"><label class="form-label required">Weight kg</label><input type="number" step="0.01" name="weight_kg" class="form-control" value="<?php echo e(old('weight_kg', $waybill->weight_kg ?? '')); ?>" required></div>
        <div class="col-md-3"><label class="form-label required">Pieces</label><input type="number" name="pieces" class="form-control" value="<?php echo e(old('pieces', $waybill->pieces ?? 1)); ?>" required></div>
        <div class="col-md-3"><label class="form-label">Package value</label><input type="number" step="0.01" name="declared_value" class="form-control" value="<?php echo e(old('declared_value', $waybill->declared_value ?? 0)); ?>"></div>
        <div class="col-md-3"><label class="form-label required">Transport fee</label><input type="number" step="0.01" name="amount" class="form-control" value="<?php echo e(old('amount', $waybill->amount ?? '')); ?>" required></div>
        <div class="col-md-3 d-flex align-items-end"><label class="form-check mb-2"><input class="form-check-input" type="checkbox" name="is_fragile" value="1" <?php if(old('is_fragile', $waybill->is_fragile ?? false)): echo 'checked'; endif; ?>><span class="form-check-label">Fragile package</span></label></div>
        <div class="col-12">
            <button class="btn btn-outline-secondary w-100" type="button" data-bs-toggle="collapse" data-bs-target="#optionalWaybillDetails" aria-expanded="false">More details</button>
            <div class="collapse mt-3" id="optionalWaybillDetails">
                <div class="border rounded p-3">
                    <div class="row g-3">
                        <div class="col-md-6"><label class="form-label">Sender email</label><input type="email" name="shipper_email" class="form-control" value="<?php echo e(old('shipper_email', $waybill->shipper_email ?? '')); ?>"></div>
                        <div class="col-md-6"><label class="form-label">Payment note / code</label><input name="payment_reference" class="form-control" value="<?php echo e(old('payment_reference', $waybill->payment_reference ?? '')); ?>"></div>
                        <div class="col-md-4"><label class="form-label">Length cm</label><input type="number" step="0.01" name="length_cm" class="form-control" value="<?php echo e(old('length_cm', $waybill->length_cm ?? '')); ?>"></div>
                        <div class="col-md-4"><label class="form-label">Width cm</label><input type="number" step="0.01" name="width_cm" class="form-control" value="<?php echo e(old('width_cm', $waybill->width_cm ?? '')); ?>"></div>
                        <div class="col-md-4"><label class="form-label">Height cm</label><input type="number" step="0.01" name="height_cm" class="form-control" value="<?php echo e(old('height_cm', $waybill->height_cm ?? '')); ?>"></div>
                        <div class="col-md-6"><label class="form-label">Package details</label><textarea name="package_description" class="form-control" rows="2"><?php echo e(old('package_description', $waybill->package_description ?? '')); ?></textarea></div>
                        <div class="col-md-6"><label class="form-label">Notes</label><textarea name="notes" class="form-control" rows="2"><?php echo e(old('notes', $waybill->notes ?? '')); ?></textarea></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="card-footer d-flex justify-content-end gap-2"><a href="<?php echo e(route('front-desk.waybills.index')); ?>" class="btn">Back</a><button class="btn btn-primary">Save waybill</button></div>

<?php $__env->startPush('page-scripts'); ?>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const routeSelect = document.getElementById('saved_route');
    const pickupInput = document.getElementById('origin_location');
    const deliveryInput = document.getElementById('destination_location');
    const stopsPreview = document.getElementById('route_stops_preview');
    const deliveryStopBox = document.getElementById('route_delivery_stop_box');
    const deliveryStopSelect = document.getElementById('route_delivery_stop');

    routeSelect?.addEventListener('change', () => {
        const option = routeSelect.selectedOptions[0];

        if (!option?.dataset.origin) {
            if (stopsPreview) {
                stopsPreview.textContent = '';
            }
            deliveryStopBox?.classList.add('d-none');
            return;
        }

        pickupInput.value = option.dataset.origin || '';
        deliveryInput.value = option.dataset.destination || '';

        const stops = (option.dataset.stops || '').split('|').filter(Boolean);
        const deliveryStops = [...stops, option.dataset.destination || ''].filter(Boolean);

        if (deliveryStopSelect) {
            deliveryStopSelect.innerHTML = '';
            deliveryStops.forEach((stop) => {
                const stopOption = document.createElement('option');
                stopOption.value = stop;
                stopOption.textContent = stop;
                stopOption.selected = stop === option.dataset.destination;
                deliveryStopSelect.appendChild(stopOption);
            });
        }

        deliveryStopBox?.classList.toggle('d-none', deliveryStops.length <= 1);
        if (stopsPreview) {
            stopsPreview.textContent = stops.length ? `Route stops: ${stops.join(' -> ')}` : 'Direct route with no saved intermediate stops.';
        }
    });

    deliveryStopSelect?.addEventListener('change', () => {
        deliveryInput.value = deliveryStopSelect.value || '';
    });
});
</script>
<?php $__env->stopPush(); ?>
<?php /**PATH C:\rstoresV1R\busflow\resources\views\company\front-desk\waybills\_form.blade.php ENDPATH**/ ?>