<?php
    $editing = isset($vehicle) && $vehicle;
    $selectedType = old('type', $vehicle->type ?? request('type', 'truck'));
    $assets = old('assets', []);
    $attachedTrailer = $vehicle?->trailer;
    $typeIcons = ['truck'=>'truck','trailer'=>'truck-loading','van'=>'car-suv','motorcycle'=>'motorbike','tanker'=>'truck-delivery'];
?>
<?php $__env->startPush('page-styles'); ?>
<style>
.vehicle-type-grid{display:grid;grid-template-columns:repeat(5,minmax(100px,1fr));gap:10px}.vehicle-type{position:relative}.vehicle-type input{position:absolute;opacity:0}.vehicle-type label{display:flex;min-height:110px;align-items:center;justify-content:center;flex-direction:column;gap:8px;border:1px solid var(--tblr-border-color);cursor:pointer;padding:12px;background:var(--tblr-bg-surface)}.vehicle-type img{width:50px;height:50px}.vehicle-type input:checked+label{border:2px solid #69c148;background:rgba(126,217,87,.08)}.vehicle-preview{height:210px;object-fit:contain;background:#f7fbf5}.tf-inline-panel{border:1px solid var(--tblr-border-color);border-radius:8px;background:var(--tblr-bg-surface);padding:16px}@media(max-width:768px){.vehicle-type-grid{grid-template-columns:repeat(2,1fr)}}
</style>
<?php $__env->stopPush(); ?>
<div class="page-header d-print-none"><div class="container-xl"><div class="row align-items-center"><div class="col"><div class="page-pretitle">Fleet setup</div><h2 class="page-title"><?php echo e($editing ? 'Edit '.$vehicle->registration_number : 'Add vehicle'); ?></h2></div><div class="col-auto"><a href="<?php echo e(route('owner.vehicles.index')); ?>" class="btn btn-ghost-secondary">Cancel</a></div></div></div></div>
<div class="page-body"><div class="container-xl">
<form method="POST" action="<?php echo e($editing ? route('owner.vehicles.update',$vehicle) : route('owner.vehicles.store')); ?>" enctype="multipart/form-data">
<?php echo csrf_field(); ?> <?php if($editing): ?> <?php echo method_field('PUT'); ?> <?php endif; ?>
<?php if(isset($errors) && $errors->any()): ?><div class="alert alert-danger">Please review the highlighted vehicle details.</div><?php endif; ?>
<div class="row row-cards">
    <div class="col-lg-4">
        <div class="card"><div class="card-body">
            <h3 class="card-title">Vehicle visual</h3>
            <img id="vehicle-preview" class="vehicle-preview w-100 rounded mb-3" src="<?php echo e($editing && $vehicle->image_url ? asset('storage/'.$vehicle->image_url) : asset('assets/svg/'.($typeIcons[$selectedType] ?? 'truck').'.svg')); ?>" alt="Vehicle preview">
            <input class="form-control <?php $__errorArgs = ['image'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" type="file" name="image" id="vehicle-image" accept="image/*">
            <div class="form-hint">Optional fleet photo, up to 3 MB.</div>
        </div></div>
        <div class="card mt-3"><div class="card-body">
            <h3 class="card-title">Operational state</h3>
            <label class="form-label required">Status</label><select name="status" class="form-select mb-3"><?php $__currentLoopData = ['available','in_use','maintenance','retired']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($status); ?>" <?php if(old('status',$vehicle->status ?? 'available')===$status): echo 'selected'; endif; ?>><?php echo e(ucwords(str_replace('_',' ',$status))); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select>
            <label class="form-label">Current location</label><input name="current_location" value="<?php echo e(old('current_location',$vehicle->current_location ?? '')); ?>" class="form-control mb-3" placeholder="Dar, Mbeya, Arusha">
            <label class="form-label">Available from</label><input type="datetime-local" name="available_from" value="<?php echo e(old('available_from',$vehicle?->available_from?->format('Y-m-d\TH:i'))); ?>" class="form-control mb-3">
            <label class="form-label">Home base</label><input name="home_base" value="<?php echo e(old('home_base',$vehicle->home_base ?? '')); ?>" class="form-control mb-3" placeholder="Default branch or yard">
            <label class="form-label required">Ownership</label><select name="ownership_type" class="form-select"><?php $__currentLoopData = ['owned','leased','contracted']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ownership): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($ownership); ?>" <?php if(old('ownership_type',$vehicle->ownership_type ?? 'owned')===$ownership): echo 'selected'; endif; ?>><?php echo e(ucfirst($ownership)); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select>
        </div></div>
    </div>
    <div class="col-lg-8">
        <div class="card"><div class="card-header"><h3 class="card-title">Vehicle type</h3></div><div class="card-body">
            <div class="vehicle-type-grid"><?php $__currentLoopData = $typeIcons; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type=>$icon): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><div class="vehicle-type"><input type="radio" name="type" id="type-<?php echo e($type); ?>" value="<?php echo e($type); ?>" data-icon="<?php echo e(asset('assets/svg/'.$icon.'.svg')); ?>" <?php if($selectedType===$type): echo 'checked'; endif; ?>><label for="type-<?php echo e($type); ?>"><img src="<?php echo e(asset('assets/svg/'.$icon.'.svg')); ?>" alt=""><span class="fw-medium"><?php echo e(ucfirst($type)); ?></span></label></div><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div>
        </div></div>
        <div class="card mt-3"><div class="card-header"><h3 class="card-title">Identity and capacity</h3></div><div class="card-body"><div class="row g-3">
            <div class="col-md-6"><label class="form-label required">Registration number</label><input name="registration_number" value="<?php echo e(old('registration_number',$vehicle->registration_number ?? '')); ?>" class="form-control <?php $__errorArgs = ['registration_number'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required><?php $__errorArgs = ['registration_number'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div>
            <div class="col-md-6"><label class="form-label">Chassis / VIN</label><input name="chassis_number" value="<?php echo e(old('chassis_number',$vehicle->chassis_number ?? '')); ?>" class="form-control <?php $__errorArgs = ['chassis_number'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"><?php $__errorArgs = ['chassis_number'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div>
            <div class="col-md-4"><label class="form-label">Make</label><input name="make" value="<?php echo e(old('make',$vehicle->make ?? '')); ?>" class="form-control"></div>
            <div class="col-md-4"><label class="form-label">Model</label><input name="model" value="<?php echo e(old('model',$vehicle->model ?? '')); ?>" class="form-control"></div>
            <div class="col-md-2"><label class="form-label">Year</label><input type="number" name="year" value="<?php echo e(old('year',$vehicle->year ?? '')); ?>" class="form-control"></div>
            <div class="col-md-2"><label class="form-label">Color</label><input name="color" value="<?php echo e(old('color',$vehicle->color ?? '')); ?>" class="form-control"></div>
            <div class="col-md-4"><label class="form-label">Payload capacity (kg)</label><input type="number" step="0.01" name="capacity_kg" value="<?php echo e(old('capacity_kg',$vehicle->capacity_kg ?? '')); ?>" class="form-control"></div>
            <div class="col-md-4"><label class="form-label required">Tire capacity</label><input type="number" min="2" max="40" name="tire_capacity" value="<?php echo e(old('tire_capacity',$vehicle->tire_capacity ?? 6)); ?>" class="form-control" required></div>
            <div class="col-md-4"><label class="form-label required">Odometer (km)</label><input type="number" step="0.01" name="current_odometer_km" value="<?php echo e(old('current_odometer_km',$vehicle->current_odometer_km ?? 0)); ?>" class="form-control" required></div>
            <div class="col-md-4"><label class="form-label required">Fuel type</label><select name="fuel_type" class="form-select"><?php $__currentLoopData = ['diesel','petrol','electric']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $fuel): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($fuel); ?>" <?php if(old('fuel_type',$vehicle->fuel_type ?? 'diesel')===$fuel): echo 'selected'; endif; ?>><?php echo e(ucfirst($fuel)); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
            <div class="col-md-4"><label class="form-label">Fuel capacity (litres)</label><input type="number" step="0.01" name="fuel_capacity_liters" value="<?php echo e(old('fuel_capacity_liters',$vehicle->fuel_capacity_liters ?? '')); ?>" class="form-control"></div>
            <div class="col-md-4"><label class="form-label">GPS device ID</label><input name="gps_device_id" value="<?php echo e(old('gps_device_id',$vehicle->gps_device_id ?? '')); ?>" class="form-control"></div>
            <div class="col-md-4"><label class="form-label">Purchase price</label><input type="number" step="0.01" min="0" name="purchase_price" value="<?php echo e(old('purchase_price',$vehicle->purchase_price ?? '')); ?>" class="form-control"></div>
            <div class="col-md-4"><label class="form-label">Acquired date</label><input type="date" name="acquired_at" value="<?php echo e(old('acquired_at',$vehicle?->acquired_at?->format('Y-m-d'))); ?>" class="form-control"></div>
        </div></div></div>
        <div class="card mt-3" id="trailer-panel"><div class="card-header"><div><h3 class="card-title">Attached trailer</h3><div class="card-subtitle">Fill this only when this vehicle works with a trailer. TruckFlow creates the trailer record and links it to this vehicle.</div></div></div><div class="card-body">
            <?php if($attachedTrailer): ?>
                <div class="alert alert-info">Currently attached to <?php echo e($attachedTrailer->registration_number); ?>. Editing these fields updates that trailer record.</div>
            <?php endif; ?>
            <div class="tf-inline-panel">
                <div class="row g-3">
                    <div class="col-md-4"><label class="form-label">Trailer registration</label><input name="trailer[registration_number]" value="<?php echo e(old('trailer.registration_number',$attachedTrailer?->registration_number)); ?>" class="form-control" placeholder="T 123 ABC"></div>
                    <div class="col-md-4"><label class="form-label">Trailer VIN / chassis</label><input name="trailer[chassis_number]" value="<?php echo e(old('trailer.chassis_number',$attachedTrailer?->chassis_number)); ?>" class="form-control"></div>
                    <div class="col-md-2"><label class="form-label">Make</label><input name="trailer[make]" value="<?php echo e(old('trailer.make',$attachedTrailer?->make)); ?>" class="form-control"></div>
                    <div class="col-md-2"><label class="form-label">Model</label><input name="trailer[model]" value="<?php echo e(old('trailer.model',$attachedTrailer?->model)); ?>" class="form-control"></div>
                    <div class="col-md-2"><label class="form-label">Year</label><input type="number" name="trailer[year]" value="<?php echo e(old('trailer.year',$attachedTrailer?->year)); ?>" class="form-control"></div>
                    <div class="col-md-2"><label class="form-label">Color</label><input name="trailer[color]" value="<?php echo e(old('trailer.color',$attachedTrailer?->color)); ?>" class="form-control"></div>
                    <div class="col-md-3"><label class="form-label">Capacity (kg)</label><input type="number" step="0.01" min="0" name="trailer[capacity_kg]" value="<?php echo e(old('trailer.capacity_kg',$attachedTrailer?->capacity_kg)); ?>" class="form-control"></div>
                    <div class="col-md-2"><label class="form-label">Tires</label><input type="number" min="2" max="40" name="trailer[tire_capacity]" value="<?php echo e(old('trailer.tire_capacity',$attachedTrailer?->tire_capacity ?? 8)); ?>" class="form-control"></div>
                    <div class="col-md-3"><label class="form-label">Registration expiry</label><input type="date" name="trailer[registration_expiry]" value="<?php echo e(old('trailer.registration_expiry',$attachedTrailer?->registration_expiry?->format('Y-m-d'))); ?>" class="form-control"></div>
                    <div class="col-md-3"><label class="form-label">Next maintenance</label><input type="datetime-local" name="trailer[next_maintenance_at]" value="<?php echo e(old('trailer.next_maintenance_at',$attachedTrailer?->next_maintenance_at?->format('Y-m-d\TH:i'))); ?>" class="form-control"></div>
                    <?php if($attachedTrailer): ?>
                        <div class="col-12"><label class="form-check"><input class="form-check-input" type="checkbox" name="detach_trailer" value="1"><span class="form-check-label">Detach trailer from this vehicle</span></label></div>
                    <?php endif; ?>
                </div>
            </div>
        </div></div>
        <div class="card mt-3"><div class="card-header"><h3 class="card-title">Compliance and maintenance</h3></div><div class="card-body"><div class="row g-3">
            <div class="col-md-4"><label class="form-label">Insurance expiry</label><input type="date" name="insurance_expiry" value="<?php echo e(old('insurance_expiry',$vehicle?->insurance_expiry?->format('Y-m-d'))); ?>" class="form-control"></div>
            <div class="col-md-4"><label class="form-label">Registration expiry</label><input type="date" name="registration_expiry" value="<?php echo e(old('registration_expiry',$vehicle?->registration_expiry?->format('Y-m-d'))); ?>" class="form-control"></div>
            <div class="col-md-4"><label class="form-label">Next maintenance</label><input type="datetime-local" name="next_maintenance_at" value="<?php echo e(old('next_maintenance_at',$vehicle?->next_maintenance_at?->format('Y-m-d\TH:i'))); ?>" class="form-control"></div>
            <div class="col-md-4"><label class="form-label required">Service interval (km)</label><input type="number" min="500" name="service_interval_km" value="<?php echo e(old('service_interval_km',$vehicle->service_interval_km ?? 10000)); ?>" class="form-control" required></div>
            <div class="col-md-4"><label class="form-label">Last service odometer</label><input type="number" step=".01" min="0" name="last_service_odometer" value="<?php echo e(old('last_service_odometer',$vehicle->last_service_odometer ?? '')); ?>" class="form-control"></div>
            <div class="col-md-4"><label class="form-label">Next service odometer</label><input type="number" step=".01" min="0" name="next_service_odometer" value="<?php echo e(old('next_service_odometer',$vehicle->next_service_odometer ?? '')); ?>" class="form-control"><div class="form-hint">Calculated automatically when left blank.</div></div>
        </div>
        <hr>
        <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
            <div><h4 class="mb-1">Custom documents</h4><div class="text-secondary">Add permits, inspections, insurance copies, trailer documents or any expiring file.</div></div>
            <button type="button" class="btn btn-outline-primary" id="add-document">Add document</button>
        </div>
        <div class="table-responsive"><table class="table table-vcenter card-table"><thead><tr><th>Type</th><th>Name</th><th>Expiry / reminder</th><th>File</th><th></th></tr></thead><tbody id="document-rows"></tbody></table></div>
        <div class="form-hint">Existing documents stay in the vehicle details Documents tab. Add only new files here.</div>
        </div></div>
    </div>
    <div class="col-12"><div class="card"><div class="card-header"><div><h3 class="card-title"><?php echo e($editing ? 'Install new assets' : 'Initial installed assets'); ?></h3><div class="card-subtitle"><?php echo e($editing ? 'Existing components keep their lifecycle history. Add only newly installed components here.' : 'Record tires and other components currently installed on this vehicle.'); ?></div></div><div class="card-actions"><button type="button" class="btn btn-outline-primary" id="add-asset">Add asset</button></div></div>
        <div class="table-responsive"><table class="table table-vcenter card-table"><thead><tr><th>Category</th><th>Asset name</th><th>Serial / position</th><th>Install km</th><th>Life km</th><th></th></tr></thead><tbody id="asset-rows"></tbody></table></div>
    </div></div>
    <div class="col-12 text-end"><button class="btn btn-primary"><?php echo e($editing ? 'Save changes' : 'Add vehicle'); ?></button></div>
</div></form></div></div>
<?php $__env->startPush('page-scripts'); ?>
<script>
document.addEventListener('DOMContentLoaded',function(){
 const preview=document.getElementById('vehicle-preview'), file=document.getElementById('vehicle-image'), rows=document.getElementById('asset-rows'), documentRows=document.getElementById('document-rows');
 const trailerPanel=document.getElementById('trailer-panel');
 function syncTrailerPanel(){const type=document.querySelector('input[name="type"]:checked')?.value; if(trailerPanel)trailerPanel.classList.toggle('d-none',type==='trailer')}
 document.querySelectorAll('input[name="type"]').forEach(i=>i.addEventListener('change',()=>{if(!file.files.length)preview.src=i.dataset.icon; syncTrailerPanel()}));
 syncTrailerPanel();
 file.addEventListener('change',()=>{if(file.files[0])preview.src=URL.createObjectURL(file.files[0])});
 const saved=<?php echo json_encode($assets, 15, 512) ?>, esc=v=>String(v||'').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'}[c]));
 function add(a={}){const i=rows.children.length; rows.insertAdjacentHTML('beforeend',`<tr><td><select name="assets[${i}][category]" class="form-select"><option value="tire">Tire</option><option value="battery">Battery</option><option value="safety_equipment">Safety equipment</option><option value="accessory">Accessory</option><option value="spare_part">Spare part</option></select></td><td><input name="assets[${i}][name]" class="form-control" value="${esc(a.name)}" placeholder="e.g. Front tire"></td><td><input name="assets[${i}][serial_number]" class="form-control mb-1" value="${esc(a.serial_number)}" placeholder="Serial number"><input name="assets[${i}][position]" class="form-control" value="${esc(a.position)}" placeholder="Position"></td><td><input type="number" step=".01" min="0" name="assets[${i}][installed_odometer_km]" class="form-control" value="${esc(a.installed_odometer_km)}"></td><td><input type="number" step=".01" min="0" name="assets[${i}][expected_lifespan_km]" class="form-control" value="${esc(a.expected_lifespan_km)}"></td><td><input type="hidden" name="assets[${i}][condition]" value="${esc(a.condition||'good')}"><button type="button" class="btn btn-icon btn-ghost-danger remove-asset" title="Remove"><span aria-hidden="true">&times;</span></button></td></tr>`); const r=rows.lastElementChild;r.querySelector('[name$="[category]"]').value=a.category||'tire'}
 saved.forEach(add); document.getElementById('add-asset').addEventListener('click',()=>add()); rows.addEventListener('click',e=>{if(e.target.closest('.remove-asset'))e.target.closest('tr').remove()});
 function addDocument(){const i=documentRows.children.length; documentRows.insertAdjacentHTML('beforeend',`<tr><td><input name="documents[${i}][type]" class="form-control" placeholder="Permit"></td><td><input name="documents[${i}][document_name]" class="form-control mb-1" placeholder="Document name"><input type="date" name="documents[${i}][issue_date]" class="form-control" title="Issue date"></td><td><input type="date" name="documents[${i}][expiry_date]" class="form-control mb-1"><input type="number" min="1" max="365" name="documents[${i}][reminder_days_before_expiry]" value="30" class="form-control" placeholder="Reminder days"></td><td><input type="file" name="documents[${i}][file]" class="form-control" accept=".pdf,image/*"></td><td><button type="button" class="btn btn-icon btn-ghost-danger remove-document" title="Remove"><span aria-hidden="true">&times;</span></button></td></tr>`)}
 document.getElementById('add-document')?.addEventListener('click',()=>addDocument()); documentRows?.addEventListener('click',e=>{if(e.target.closest('.remove-document'))e.target.closest('tr').remove()});
});
</script>
<?php $__env->stopPush(); ?>
<?php /**PATH C:\rstoresV1R\busflow\resources\views\company\owner\vehicles\_form.blade.php ENDPATH**/ ?>