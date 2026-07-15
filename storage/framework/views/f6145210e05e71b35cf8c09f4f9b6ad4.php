<?php $__env->startSection('title', $trip->trip_number); ?>
<?php $__env->startSection('heading', $trip->trip_number); ?>

<?php $__env->startSection('content'); ?>
<?php
    $currency = auth()->user()->tenant?->settings['currency'] ?? 'TZS';
    $expenseMethods = [
        'cash' => 'Cash',
        'advance' => 'Driver advance',
        'partner_station' => 'Partner station',
        'fuel_card' => 'Fuel card',
        'company_account' => 'Company account',
        'purchase_order' => 'Purchase order',
        'workshop' => 'Workshop',
    ];
?>
<style>
    .driver-icon{width:20px;height:20px;flex:none;}
    .driver-section-title{display:flex;align-items:center;gap:8px;}
</style>


<div class="card">
    <div class="card-body">
        <div class="d-flex justify-content-between gap-3">
            <div>
                <div class="subheader">Your route</div>
                <h2 class="mb-1"><?php echo e($trip->origin_location); ?></h2>
                <div class="text-secondary"><?php echo e($trip->route_stops_label); ?></div>
            </div>
            <span class="badge bg-<?php echo e($trip->status_badge); ?>-lt fs-5 px-3 py-2 align-self-start"><?php echo e($trip->status_label); ?></span>
        </div>
        <div class="row g-2 mt-3">
            <div class="col-6"><div class="subheader">Truck</div><?php echo e($trip->vehicle?->registration_number ?? 'Not assigned'); ?></div>
            <div class="col-6"><div class="subheader">Arrive by</div><?php echo e($trip->planned_arrival?->format('M d, H:i') ?? 'Not set'); ?></div>
            <div class="col-6"><div class="subheader">Load</div><?php echo e($trip->load_type_label); ?> &middot; <?php echo e($trip->consignments->count()); ?> packages</div>
            <div class="col-6"><div class="subheader">Distance</div><?php echo e(number_format((float)$trip->route_distance_km, 1)); ?> km</div>
        </div>
    </div>
</div>


<?php if($trip->status === 'in_transit'): ?>
    <form method="POST" action="<?php echo e(route('driver.trips.arrived', $trip)); ?>" class="js-phone-location-form mt-3">
        <?php echo csrf_field(); ?>
        <input type="hidden" name="lat" data-phone-lat>
        <input type="hidden" name="lng" data-phone-lng>
        <input type="hidden" name="accuracy_meters" data-phone-accuracy>
        <button class="btn btn-success btn-lg w-100">
            <svg xmlns="http://www.w3.org/2000/svg" class="driver-icon me-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 11l3 3l8 -8"/><path d="M20 12v6a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-12a2 2 0 0 1 2 -2h9"/></svg>
            I have arrived
        </button>
        <div class="form-hint text-center mt-1 js-location-status">We'll record your location when you tap this.</div>
    </form>
<?php endif; ?>


<?php if(!in_array($trip->status, ['delivered','completed','cancelled'], true)): ?>
    <div class="row g-2 mt-3">
        <div class="col-6">
            <a href="<?php echo e(route('driver.expenses.create', ['trip' => $trip->id])); ?>" class="btn btn-lg w-100 d-flex align-items-center justify-content-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="driver-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 3v4a1 1 0 0 0 1 1h4"/><path d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z"/><path d="M9 9l1 0"/><path d="M9 13l6 0"/><path d="M9 17l6 0"/></svg>
                Log expense
            </a>
        </div>
        <div class="col-6">
            <a href="#driverSosBox" class="btn btn-lg btn-outline-danger w-100 d-flex align-items-center justify-content-center gap-2" data-open-details="driverSosBox">
                <svg xmlns="http://www.w3.org/2000/svg" class="driver-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 9v4"/><path d="M10.363 3.591l-8.106 13.534a1.914 1.914 0 0 0 1.636 2.871h16.214a1.914 1.914 0 0 0 1.636 -2.871l-8.106 -13.534a1.914 1.914 0 0 0 -3.274 0z"/><path d="M12 16h.01"/></svg>
                SOS
            </a>
        </div>
    </div>
<?php endif; ?>


<div class="mt-4 mb-2">
    <div class="text-secondary text-uppercase small fw-semibold">Trip details</div>
</div>

<details class="card mb-2">
    <summary class="card-header cursor-pointer driver-section-title">
        <svg xmlns="http://www.w3.org/2000/svg" class="driver-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 11a3 3 0 1 0 6 0a3 3 0 1 0 -6 0"/><path d="M17.657 16.657l-4.243 4.243a2 2 0 0 1 -2.827 0l-4.244 -4.243a8 8 0 1 1 11.314 0z"/></svg>
        <h3 class="card-title mb-0">Stops on this trip</h3>
    </summary>
    <div class="list-group list-group-flush">
        <?php $__empty_1 = true; $__currentLoopData = $trip->stops; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stop): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="list-group-item">
                <div class="d-flex justify-content-between gap-2">
                    <div>
                        <div class="fw-semibold">Stop <?php echo e($stop->stop_order); ?> &middot; <?php echo e($stop->location); ?></div>
                        <div class="text-secondary"><?php echo e($stop->type_label); ?> &middot; <?php echo e($stop->planned_arrival_at?->format('M d, H:i') ?? 'Time not set'); ?></div>
                    </div>
                    <span class="badge bg-<?php echo e($stop->status_badge); ?>-lt align-self-start"><?php echo e(ucwords($stop->status)); ?></span>
                </div>
                <?php if($stop->dropoffConsignments->isNotEmpty()): ?>
                    <div class="mt-2">
                        <?php $__currentLoopData = $stop->dropoffConsignments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $consignment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="d-flex justify-content-between border rounded p-2 mb-1">
                                <span><?php echo e($consignment->consignment_number); ?></span>
                                <span class="text-secondary"><?php echo e($consignment->consignee_name ?: $stop->location); ?></span>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                <?php endif; ?>
                <?php if(!in_array($trip->status, ['delivered','completed','cancelled'], true) && !in_array($stop->status, ['completed','skipped'], true)): ?>
                    <div class="row g-2 mt-2">
                        <?php if($stop->status === 'pending'): ?>
                            <div class="col-4">
                                <form method="POST" action="<?php echo e(route('driver.trips.stops.status', [$trip, $stop])); ?>" class="js-phone-location-form">
                                    <?php echo csrf_field(); ?>
                                    <input type="hidden" name="status" value="arrived">
                                    <input type="hidden" name="lat" data-phone-lat>
                                    <input type="hidden" name="lng" data-phone-lng>
                                    <input type="hidden" name="accuracy_meters" data-phone-accuracy>
                                    <button class="btn btn-success w-100">Reached</button>
                                </form>
                            </div>
                        <?php endif; ?>
                        <div class="col-4">
                            <form method="POST" action="<?php echo e(route('driver.trips.stops.status', [$trip, $stop])); ?>" class="js-phone-location-form">
                                <?php echo csrf_field(); ?>
                                <input type="hidden" name="status" value="completed">
                                <input type="hidden" name="lat" data-phone-lat>
                                <input type="hidden" name="lng" data-phone-lng>
                                <input type="hidden" name="accuracy_meters" data-phone-accuracy>
                                <button class="btn btn-primary w-100">Complete</button>
                            </form>
                        </div>
                        <div class="col-4">
                            <form method="POST" action="<?php echo e(route('driver.trips.stops.status', [$trip, $stop])); ?>" onsubmit="return confirm('Bypass this stop and continue the route?')">
                                <?php echo csrf_field(); ?>
                                <input type="hidden" name="status" value="skipped">
                                <input type="hidden" name="notes" value="Stop bypassed by driver.">
                                <button class="btn w-100">Bypass</button>
                            </form>
                        </div>
                        <div class="col-12"><div class="form-hint js-location-status">Reached and Complete save your phone location.</div></div>
                    </div>
                <?php endif; ?>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="list-group-item text-secondary">No route stops defined yet.</div>
        <?php endif; ?>
    </div>
</details>

<details class="card mb-2">
    <summary class="card-header cursor-pointer driver-section-title">
        <svg xmlns="http://www.w3.org/2000/svg" class="driver-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l4 -4h10l4 4"/><path d="M3 9h18v10a1 1 0 0 1 -1 1h-16a1 1 0 0 1 -1 -1z"/><path d="M9 14a3 3 0 0 0 6 0"/></svg>
        <h3 class="card-title mb-0">What you're carrying</h3>
    </summary>
    <div class="list-group list-group-flush">
        <?php $__empty_1 = true; $__currentLoopData = $trip->consignments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $consignment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="list-group-item">
                <div class="d-flex justify-content-between gap-2">
                    <div>
                        <div class="fw-semibold"><?php echo e($consignment->consignment_number); ?></div>
                        <div class="text-secondary"><?php echo e($consignment->owner_name); ?> to <?php echo e($consignment->consignee_name ?: $trip->destination_location); ?></div>
                    </div>
                    <span class="badge bg-<?php echo e($consignment->cargo_owner_type === 'enterprise' ? 'azure' : 'green'); ?>-lt align-self-start"><?php echo e($consignment->owner_type_label); ?></span>
                </div>
                <div class="row g-2 mt-2">
                    <div class="col-6"><div class="subheader">Weight</div><?php echo e(number_format((float)$consignment->weight_kg, 2)); ?> kg</div>
                    <div class="col-6"><div class="subheader">Status</div><?php echo e(ucwords(str_replace('_', ' ', $consignment->status))); ?></div>
                    <div class="col-12"><div class="subheader">Cargo</div><?php echo e($consignment->description ?: 'No description'); ?></div>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="list-group-item text-secondary">No consignments linked to this trip.</div>
        <?php endif; ?>
    </div>
</details>

<?php if($trip->status === 'planned'): ?>
    
    <div class="card mt-3">
        <div class="card-header">
            <h3 class="card-title">Before you go</h3>
            <?php if($trip->preTripInspection): ?><span class="badge bg-success-lt ms-auto">Truck checked</span><?php else: ?><span class="badge bg-warning-lt ms-auto">Check truck first</span><?php endif; ?>
        </div>
        <div class="card-body">
            <div class="fw-semibold mb-2">Step 1 &middot; Check the truck</div>
            <form method="POST" action="<?php echo e(route('driver.trips.pre-trip-inspection', $trip)); ?>" class="js-phone-location-form" enctype="multipart/form-data">
                <?php echo csrf_field(); ?>
                <div class="row g-2">
                    <div class="col-12">
                        <div class="alert alert-info mb-2">Tick the items that are working. Only add photos or tire readings if something needs attention.</div>
                    </div>

                    <div class="col-12"><div class="subheader">Safety items</div></div>
                    <div class="col-12">
                        <div class="driver-check-grid">
                            <?php $__currentLoopData = [
                                'fire_extinguisher' => 'Fire extinguisher',
                                'warning_triangle' => 'Warning triangle',
                                'first_aid_kit' => 'First aid kit',
                                'spare_tire' => 'Spare tire',
                                'tool_kit' => 'Tool kit',
                            ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $check => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <label class="driver-check">
                                    <input type="hidden" name="safety_checks[<?php echo e($check); ?>]" value="0">
                                    <input class="form-check-input" type="checkbox" name="safety_checks[<?php echo e($check); ?>]" value="1" checked>
                                    <span class="fw-semibold"><?php echo e($label); ?></span>
                                </label>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>

                    <div class="col-12 mt-2"><div class="subheader">Truck systems</div></div>
                    <div class="col-12">
                        <div class="driver-check-grid">
                            <?php $__currentLoopData = [
                                'oil_level' => 'Oil level',
                                'coolant_level' => 'Coolant',
                                'brake_fluid' => 'Brake fluid',
                                'headlights' => 'Headlights',
                                'turn_signals' => 'Turn signals',
                                'brake_lights' => 'Brake lights',
                            ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $check => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <label class="driver-check">
                                    <input type="hidden" name="fluid_light_checks[<?php echo e($check); ?>]" value="0">
                                    <input class="form-check-input" type="checkbox" name="fluid_light_checks[<?php echo e($check); ?>]" value="1" checked>
                                    <span class="fw-semibold"><?php echo e($label); ?></span>
                                </label>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>

                    <div class="col-6 mt-2"><label class="form-label">Starting odometer</label><input type="number" step="0.01" min="0" name="starting_odometer" class="form-control" value="<?php echo e(old('starting_odometer', $trip->starting_odometer)); ?>" required></div>
                    <div class="col-6 mt-2"><label class="form-label">Fuel level</label><input type="number" min="0" max="100" name="fuel_level_percent" class="form-control" placeholder="%" required></div>

                    <div class="col-12">
                        <details class="mt-2">
                            <summary class="btn w-100">Something needs attention? Add photos or tire readings</summary>
                            <div class="border rounded p-3 mt-2">
                                <div class="subheader mb-2">Photos, optional</div>
                                <div class="row g-2">
                                    <div class="col-6"><label class="form-label">Front</label><input type="file" name="walkaround_photos[front]" class="form-control" accept="image/*" capture="environment"></div>
                                    <div class="col-6"><label class="form-label">Left side</label><input type="file" name="walkaround_photos[left]" class="form-control" accept="image/*" capture="environment"></div>
                                    <div class="col-6"><label class="form-label">Right side</label><input type="file" name="walkaround_photos[right]" class="form-control" accept="image/*" capture="environment"></div>
                                    <div class="col-6"><label class="form-label">Rear</label><input type="file" name="walkaround_photos[rear]" class="form-control" accept="image/*" capture="environment"></div>
                                    <div class="col-12"><label class="form-label">Under carriage</label><input type="file" name="walkaround_photos[under_carriage]" class="form-control" accept="image/*" capture="environment"></div>
                                </div>

                                <div class="subheader mt-3 mb-2">Tire pressures, optional</div>
                                <div class="row g-2">
                                    <?php $__currentLoopData = ['front_left','front_right','rear_left_outer','rear_left_inner','rear_right_outer','rear_right_inner']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tire): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div class="col-6"><input type="number" step="0.1" min="0" name="tire_pressures[<?php echo e($tire); ?>]" class="form-control" placeholder="<?php echo e(ucwords(str_replace('_',' ', $tire))); ?> PSI"></div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                            </div>
                        </details>
                    </div>

                    <div class="col-12"><textarea name="notes" rows="2" class="form-control" placeholder="Notes, only if something needs attention"></textarea></div>
                    <input type="hidden" name="gps_lat" data-phone-lat>
                    <input type="hidden" name="gps_lng" data-phone-lng>
                    <div class="col-12 driver-compact-actions"><button class="btn btn-primary w-100">Submit checklist</button></div>
                </div>
            </form>

            <hr class="my-3">

            <div class="fw-semibold mb-2">Step 2 &middot; Start the trip</div>
            <form method="POST" action="<?php echo e(route('driver.trips.start', $trip)); ?>" class="js-phone-location-form">
                <?php echo csrf_field(); ?>
                <?php if (! ($trip->preTripInspection)): ?>
                    <div class="alert alert-warning">Finish Step 1 above before you can start the trip.</div>
                <?php endif; ?>
                <input type="hidden" name="current_location_lat" data-phone-lat>
                <input type="hidden" name="current_location_lng" data-phone-lng>
                <div class="alert alert-info mb-2 js-location-status">We'll add your current location when you start.</div>
                <textarea name="notes" rows="2" class="form-control mb-2" placeholder="Anything to note before you go"></textarea>
                <button class="btn btn-primary btn-lg w-100" <?php if(!$trip->preTripInspection): echo 'disabled'; endif; ?>>Start trip</button>
            </form>
        </div>
    </div>
<?php endif; ?>

<?php if(!in_array($trip->status, ['delivered','completed','cancelled'], true)): ?>
    <details class="card mt-3 border-danger" id="driverSosBox">
        <summary class="card-header cursor-pointer">
            <h3 class="card-title text-danger mb-0">Emergency / SOS</h3>
        </summary>
    <form method="POST" action="<?php echo e(route('driver.trips.sos', $trip)); ?>" class="js-phone-location-form" enctype="multipart/form-data">
        <?php echo csrf_field(); ?>
        <div class="card-body">
            <div class="alert alert-danger">Use this only for real emergencies. Your dispatcher will get this alert right away with your trip and truck details.</div>
            <label class="form-label">What happened</label>
            <select name="incident_type" class="form-select mb-2" required>
                <option value="accident">Accident</option>
                <option value="breakdown" selected>Breakdown</option>
                <option value="theft">Theft</option>
                <option value="fire">Fire</option>
                <option value="other">Other</option>
            </select>
            <label class="form-label">Tell us more</label>
            <textarea name="message" rows="3" class="form-control mb-2" placeholder="Describe what happened" required></textarea>
            <label class="form-label">Photos</label>
            <input type="file" name="photos[]" class="form-control mb-2" accept="image/*" capture="environment" multiple>
            <input type="hidden" name="location_lat" data-phone-lat>
            <input type="hidden" name="location_lng" data-phone-lng>
            <div class="alert alert-info mb-0 js-location-status">Your current location will be sent with this alert.</div>
        </div>
        <div class="card-footer"><button class="btn btn-danger btn-lg w-100">Send SOS now</button></div>
    </form>
    </details>

    <details class="card mt-3" id="driverLocationBox">
        <summary class="card-header cursor-pointer driver-section-title">
            <svg xmlns="http://www.w3.org/2000/svg" class="driver-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 11a3 3 0 1 0 6 0a3 3 0 1 0 -6 0"/><path d="M17.657 16.657l-4.243 4.243a2 2 0 0 1 -2.827 0l-4.244 -4.243a8 8 0 1 1 11.314 0z"/></svg>
            <h3 class="card-title mb-0">Sharing your location</h3>
        </summary>
        <form method="POST" action="<?php echo e(route('driver.trips.location', $trip)); ?>" class="js-phone-location-form js-auto-location-form" data-auto-location-url="<?php echo e(route('driver.trips.location', $trip)); ?>">
            <?php echo csrf_field(); ?>
            <div class="card-body">
                <input type="hidden" name="lat" data-phone-lat required>
                <input type="hidden" name="lng" data-phone-lng required>
                <input type="hidden" name="speed_kmh">
                <input type="hidden" name="accuracy_meters" data-phone-accuracy>
                <div class="alert alert-info mb-0 js-location-status">While this is open, we'll quietly share your location every 30 minutes so dispatch knows where you are.</div>
            </div>
            <div class="card-footer"><button class="btn w-100">Send my location now</button></div>
        </form>
    </details>
<?php endif; ?>

<?php if($trip->status === 'arrived' && in_array($trip->trip_type, ['reposition', 'return_empty'], true)): ?>
    <form method="POST" action="<?php echo e(route('driver.trips.end', $trip)); ?>" class="card mt-3">
        <?php echo csrf_field(); ?>
        <div class="card-header"><h3 class="card-title">Finish empty move</h3></div>
        <div class="card-body">
            <div class="alert alert-info">Confirm the final odometer so this truck becomes available at <?php echo e($trip->destination_location); ?>.</div>
            <div class="row g-2">
                <div class="col-6"><label class="form-label">Ending odometer</label><input type="number" step="0.01" min="0" name="ending_odometer" class="form-control" placeholder="km" value="<?php echo e(old('ending_odometer', $trip->ending_odometer)); ?>" required></div>
                <div class="col-6"><label class="form-label">Fuel used</label><input type="number" step="0.01" min="0" name="fuel_consumed_liters" class="form-control" placeholder="liters"></div>
                <div class="col-12"><textarea name="notes" rows="2" class="form-control" placeholder="Anything to mention about this move"></textarea></div>
            </div>
        </div>
        <div class="card-footer"><button class="btn btn-success btn-lg w-100">Complete empty move</button></div>
    </form>
<?php endif; ?>

<?php if($trip->status === 'arrived' && ! in_array($trip->trip_type, ['reposition', 'return_empty'], true)): ?>
    <div class="mt-4 mb-2">
        <div class="text-secondary text-uppercase small fw-semibold">Confirm delivery &mdash; choose what matches your situation</div>
    </div>

    <details class="card mb-2" open>
        <summary class="card-header cursor-pointer">
            <h3 class="card-title mb-0">The customer is here with me</h3>
        </summary>
        <form method="POST" action="<?php echo e(route('driver.trips.b2b-delivery', $trip)); ?>" class="js-phone-location-form" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>
            <div class="card-body">
                <div class="alert alert-info">Use this when the person receiving the cargo is present and can sign right now. If you're dropping off at a company branch instead, use the other option below.</div>
                <div class="row g-2">
                    <div class="col-12"><input name="signed_by_name" class="form-control" placeholder="Their name" required></div>
                    <div class="col-6"><input name="signed_by_phone" class="form-control" placeholder="Their phone"></div>
                    <div class="col-6"><select name="signed_by_id_type" class="form-select"><option value="">ID type</option><option value="national_id">National ID</option><option value="passport">Passport</option><option value="drivers_license">Driver license</option><option value="employee_id">Employee ID</option></select></div>
                    <div class="col-12"><input name="signed_by_id_number" class="form-control" placeholder="ID number"></div>
                    <div class="col-12"><label class="form-label">Their signature</label><textarea name="signature_svg" rows="3" class="form-control signature-pad" placeholder="Signature data or typed confirmation"></textarea></div>
                    <div class="col-6"><label class="form-label">Delivery photo</label><input type="file" name="delivery_photo_url" class="form-control" accept="image/*" capture="environment"></div>
                    <div class="col-6"><label class="form-label">Seal photo</label><input type="file" name="seal_photo_url" class="form-control" accept="image/*" capture="environment"></div>
                    <div class="col-6"><label class="form-label">Cargo photo</label><input type="file" name="cargo_photo_url" class="form-control" accept="image/*" capture="environment"></div>
                    <div class="col-6"><label class="form-label">Photo of them</label><input type="file" name="signer_photo_url" class="form-control" accept="image/*" capture="user"></div>
                    <div class="col-6"><label class="form-label">Cargo condition</label><select name="cargo_condition" class="form-select" required><option value="excellent">Excellent</option><option value="good">Good</option><option value="damaged">Damaged</option><option value="missing_items">Missing items</option></select></div>
                    <div class="col-6"><input name="delivery_location_name" class="form-control" placeholder="Place name"></div>
                    <div class="col-12"><textarea name="damage_description" rows="2" class="form-control" placeholder="Any damage or issues to note"></textarea></div>
                    <div class="col-6"><input type="number" step="0.01" name="ending_odometer" class="form-control" placeholder="Ending odometer"></div>
                    <div class="col-6"><input type="number" step="0.01" name="fuel_consumed_liters" class="form-control" placeholder="Fuel used"></div>
                    <input type="hidden" name="gps_lat" data-phone-lat>
                    <input type="hidden" name="gps_lng" data-phone-lng>
                    <input type="hidden" name="gps_accuracy" data-phone-accuracy>
                    <div class="col-12"><div class="alert alert-info mb-0 js-location-status">Your location will be saved with this delivery.</div></div>
                </div>
            </div>
            <div class="card-footer"><button class="btn btn-primary btn-lg w-100">Confirm delivery</button></div>
        </form>
    </details>

    <details class="card mb-2">
        <summary class="card-header cursor-pointer">
            <h3 class="card-title mb-0">Dropping off at a company branch</h3>
        </summary>
        <form method="POST" action="<?php echo e(route('driver.trips.branch-drop-off', $trip)); ?>" class="js-phone-location-form" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>
            <div class="card-body">
                <div class="alert alert-info">Use this when you're leaving the cargo at a branch and the final receiver will sign for it later with the front desk clerk.</div>
                <div class="row g-2">
                    <div class="col-12"><input name="signed_by_name" class="form-control" placeholder="Clerk's name" required></div>
                    <div class="col-12"><input name="signed_by_phone" class="form-control" placeholder="Clerk's phone"></div>
                    <div class="col-12"><label class="form-label">Clerk's signature</label><textarea name="signature_svg" rows="3" class="form-control signature-pad" placeholder="Branch clerk signature data or typed confirmation"></textarea></div>
                    <div class="col-6"><label class="form-label">Branch receipt photo</label><input type="file" name="delivery_photo_url" class="form-control" accept="image/*" capture="environment"></div>
                    <div class="col-6"><label class="form-label">Cargo photo</label><input type="file" name="cargo_photo_url" class="form-control" accept="image/*" capture="environment"></div>
                    <div class="col-6"><label class="form-label">Cargo condition</label><select name="cargo_condition" class="form-select" required><option value="excellent">Excellent</option><option value="good">Good</option><option value="damaged">Damaged</option><option value="missing_items">Missing items</option></select></div>
                    <div class="col-6"><input name="delivery_location_name" class="form-control" placeholder="Branch name"></div>
                    <div class="col-12"><textarea name="damage_description" rows="2" class="form-control" placeholder="Any shortage or damage to note"></textarea></div>
                    <input type="hidden" name="gps_lat" data-phone-lat>
                    <input type="hidden" name="gps_lng" data-phone-lng>
                    <div class="col-12"><div class="alert alert-info mb-0 js-location-status">Your location will be saved with this drop-off.</div></div>
                </div>
            </div>
            <div class="card-footer"><button class="btn btn-primary btn-lg w-100">Confirm branch drop-off</button></div>
        </form>
    </details>
<?php endif; ?>

<?php if($trip->status === 'delivered'): ?>
    <form method="POST" action="<?php echo e(route('driver.trips.end', $trip)); ?>" class="card mt-3">
        <?php echo csrf_field(); ?>
        <div class="card-header"><h3 class="card-title">Finish this trip</h3></div>
        <div class="card-body">
            <div class="row g-2">
                <div class="col-6"><label class="form-label">Ending odometer</label><input type="number" step="0.01" min="0" name="ending_odometer" class="form-control" placeholder="km" value="<?php echo e(old('ending_odometer', $trip->ending_odometer)); ?>" required></div>
                <div class="col-6"><label class="form-label">Fuel used</label><input type="number" step="0.01" min="0" name="fuel_consumed_liters" class="form-control" placeholder="liters"></div>
                <div class="col-12"><textarea name="notes" rows="2" class="form-control" placeholder="Anything to mention about this trip"></textarea></div>
            </div>
        </div>
        <div class="card-footer"><button class="btn btn-success btn-lg w-100">Complete trip</button></div>
    </form>
<?php endif; ?>

<?php if($trip->status === 'completed'): ?>
    <div class="card mt-3">
        <div class="card-header"><h3 class="card-title">Trip summary</h3></div>
        <div class="card-body">
            <div class="row g-2">
                <div class="col-6"><div class="subheader">Distance driven</div><?php echo e(number_format((float)$trip->actual_distance_km, 2)); ?> km</div>
                <div class="col-6"><div class="subheader">Fuel used</div><?php echo e(number_format((float)$trip->fuel_consumed_liters, 2)); ?> L</div>
                <div class="col-6"><div class="subheader">Expenses</div><?php echo e($currency); ?> <?php echo e(number_format((float)$trip->expenses->sum('amount'))); ?></div>
                <div class="col-6"><div class="subheader">Delivery proof</div><?php echo e($trip->proofOfDelivery ? 'Saved' : 'Not saved'); ?></div>
            </div>
        </div>
    </div>
<?php endif; ?>

<?php if($trip->proofOfDelivery): ?>
    <div class="card mt-3">
        <div class="card-header"><h3 class="card-title">Delivery confirmed</h3></div>
        <div class="card-body">
            <div class="fw-semibold"><?php echo e($trip->proofOfDelivery->signed_by_name); ?></div>
            <div class="text-secondary"><?php echo e($trip->proofOfDelivery->delivered_at?->format('M d, Y H:i')); ?> &middot; <?php echo e(str_replace('_', ' ', $trip->proofOfDelivery->delivery_type)); ?></div>
        </div>
    </div>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('page-scripts'); ?>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const forms = document.querySelectorAll('.js-phone-location-form');

    function setStatus(form, message, type = 'info') {
        form.querySelectorAll('.js-location-status').forEach((element) => {
            element.className = `alert alert-${type} mb-0 js-location-status`;
            element.textContent = message;
        });
    }

    async function getPosition() {
        if (!navigator.geolocation) {
            throw new Error('Trip location is not available on this browser.');
        }

        return new Promise((resolve, reject) => {
            navigator.geolocation.getCurrentPosition(resolve, reject, {
                enableHighAccuracy: true,
                timeout: 12000,
                maximumAge: 15000,
            });
        });
    }

    forms.forEach((form) => {
        form.addEventListener('submit', async (event) => {
            if (form.dataset.locationCaptured === '1') {
                return;
            }

            const latInputs = form.querySelectorAll('[data-phone-lat]');
            const lngInputs = form.querySelectorAll('[data-phone-lng]');

            if (!latInputs.length || !lngInputs.length) {
                return;
            }

            event.preventDefault();
            setStatus(form, 'Adding current trip location...', 'info');

            try {
                const position = await getPosition();
                latInputs.forEach((input) => input.value = position.coords.latitude);
                lngInputs.forEach((input) => input.value = position.coords.longitude);
                form.querySelectorAll('[data-phone-accuracy]').forEach((input) => input.value = position.coords.accuracy || '');
                setStatus(form, `Trip location added within about ${Math.round(position.coords.accuracy || 0)} meters.`, 'success');
            } catch (error) {
                setStatus(form, error.message || 'Could not add current trip location. This action may need location access before it can be saved.', 'warning');
            }

            form.dataset.locationCaptured = '1';
            form.requestSubmit();
        });
    });

    async function sendAutoLocation(form) {
        const token = document.querySelector('meta[name="csrf-token"]')?.content;
        const url = form.dataset.autoLocationUrl;

        if (!token || !url) {
            return;
        }

        try {
            const position = await getPosition();
            const body = new FormData();
            body.append('lat', position.coords.latitude);
            body.append('lng', position.coords.longitude);
            body.append('accuracy_meters', position.coords.accuracy || '');

            await fetch(url, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': token,
                    'Accept': 'application/json',
                },
                body,
            });

            setStatus(form, `Location shared at ${new Date().toLocaleTimeString([], {hour: '2-digit', minute: '2-digit'})}.`, 'success');
        } catch (error) {
            setStatus(form, error.message || 'Location sharing is waiting for phone permission.', 'warning');
        }
    }

    document.querySelectorAll('.js-auto-location-form').forEach((form) => {
        sendAutoLocation(form);
        window.setInterval(() => sendAutoLocation(form), 30 * 60 * 1000);
    });

    document.querySelectorAll('[data-open-details]').forEach((trigger) => {
        trigger.addEventListener('click', () => {
            const details = document.getElementById(trigger.dataset.openDetails);
            if (details) {
                details.open = true;
            }
        });
    });

    const expenseCategory = document.querySelector('.js-expense-category');
    const policySummary = document.querySelector('.js-expense-policy-summary');
    const stationBox = document.querySelector('.js-partner-station-box');
    const stationSelect = document.querySelector('.js-partner-station-select');
    const fuelExtraBoxes = document.querySelectorAll('.js-fuel-extra-box');
    const amountInput = document.querySelector('.js-expense-amount');
    const receiptLabel = document.querySelector('.js-receipt-label');

    function refreshExpensePolicy() {
        const selected = expenseCategory?.selectedOptions?.[0];

        if (!selected || !policySummary) {
            return;
        }

        const method = selected.dataset.method || 'cash';
        const receiptRequired = selected.dataset.receiptRequired === '1';
        const approval = selected.dataset.approval || 'Dispatcher';
        const methodLabel = selected.dataset.methodLabel || method.replace('_', ' ');
        let stations = [];

        try {
            stations = JSON.parse(atob(selected.dataset.stations || 'W10='));
        } catch (error) {
            stations = [];
        }

        policySummary.textContent = `${methodLabel}. Approval: ${approval}. Receipt: ${receiptRequired ? 'required' : 'optional'}.`;
        receiptLabel.textContent = receiptRequired ? 'Receipt photo, required if no number' : 'Receipt photo, optional';

        stationBox?.classList.toggle('d-none', method !== 'partner_station');
        fuelExtraBoxes.forEach((box) => box.classList.toggle('d-none', selected.value !== 'fuel' && method !== 'partner_station'));

        if (stationSelect) {
            stationSelect.innerHTML = '<option value="">Select station</option>';
            stations.forEach((station) => {
                const option = document.createElement('option');
                option.value = station;
                option.textContent = station;
                stationSelect.appendChild(option);
            });
        }

        if (amountInput) {
            const cashlessMethod = ['partner_station', 'fuel_card', 'company_account'].includes(method);
            amountInput.placeholder = cashlessMethod ? 'Amount or estimate, if known' : 'Amount spent';
            amountInput.min = cashlessMethod ? '0' : '0.01';
            amountInput.required = !cashlessMethod;
        }
    }

    expenseCategory?.addEventListener('change', refreshExpensePolicy);
    refreshExpensePolicy();
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('company.driver.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\busflow\resources\views\company\driver\trips\show.blade.php ENDPATH**/ ?>