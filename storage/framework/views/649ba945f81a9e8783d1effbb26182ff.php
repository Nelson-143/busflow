<?php $__env->startSection('title', 'Warehouse'); ?>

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
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">Warehouse operations</div>
                <h2 class="page-title"><?php echo e($warehouse?->name ?? 'Warehouse Setup'); ?></h2>
                <div class="text-secondary mt-1"><?php echo e($warehouse?->location ?? 'Create a warehouse, zones, and storage locations to begin physical inventory tracking.'); ?></div>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        <?php if(session('success')): ?><div class="alert alert-success"><?php echo e(session('success')); ?></div><?php endif; ?>
        <?php if(isset($errors) && $errors->any()): ?><div class="alert alert-danger"><ul class="mb-0"><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($error); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul></div><?php endif; ?>

        <div class="row row-cards mb-3">
            <div class="col-sm-6 col-lg-3"><div class="card card-sm"><div class="card-body"><div class="subheader">Warehouses</div><div class="h1 mb-1"><?php echo e($stats['warehouses']); ?></div><div class="text-secondary">Configured sites</div></div></div></div>
            <div class="col-sm-6 col-lg-3"><div class="card card-sm"><div class="card-body"><div class="subheader">Zones</div><div class="h1 mb-1"><?php echo e($stats['zones']); ?></div><div class="text-secondary">Storage areas</div></div></div></div>
            <div class="col-sm-6 col-lg-3"><div class="card card-sm"><div class="card-body"><div class="subheader">Occupancy</div><div class="h1 mb-1"><?php echo e($stats['occupied']); ?>/<?php echo e($stats['locations']); ?></div><div class="text-secondary">Locations used</div></div></div></div>
            <div class="col-sm-6 col-lg-3"><div class="card card-sm"><div class="card-body"><div class="subheader">Stock removal approvals</div><div class="h1 mb-1"><?php echo e($stats['pending_write_offs']); ?></div><div class="text-secondary">Pending owner review</div></div></div></div>
        </div>

        <div class="row row-cards">
            <div class="col-lg-4">
                <form method="POST" action="<?php echo e(route('warehouse.warehouses.store')); ?>" class="card mb-3">
                    <?php echo csrf_field(); ?>
                    <div class="card-header"><h3 class="card-title">Create warehouse</h3></div>
                    <div class="card-body">
                        <div class="mb-2"><label class="form-label required">Name</label><input name="name" class="form-control" required></div>
                        <div class="mb-2"><label class="form-label">Location</label><input name="location" class="form-control"></div>
                        <div class="mb-2"><label class="form-label">Manager</label><select name="manager_id" class="form-select"><option value="">Not assigned</option><?php $__currentLoopData = $managers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $manager): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($manager->id); ?>"><?php echo e($manager->name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
                        <div class="row g-2">
                            <div class="col-6"><label class="form-label">Pallet capacity</label><input type="number" min="0" name="capacity_pallets" class="form-control" value="0"></div>
                            <div class="col-6"><label class="form-label">Parcel capacity</label><input type="number" min="0" name="capacity_parcels" class="form-control" value="0"></div>
                        </div>
                    </div>
                    <div class="card-footer text-end"><button class="btn btn-primary">Save warehouse</button></div>
                </form>

                <div class="card">
                    <div class="card-header"><h3 class="card-title">Warehouses</h3></div>
                    <div class="list-group list-group-flush">
                        <?php $__empty_1 = true; $__currentLoopData = $warehouses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $site): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <a href="<?php echo e(request()->fullUrlWithQuery(['warehouse_id' => $site->id])); ?>" class="list-group-item list-group-item-action <?php echo e($warehouse?->id === $site->id ? 'active' : ''); ?>">
                                <div class="fw-semibold"><?php echo e($site->name); ?></div>
                                <div class="text-secondary"><?php echo e($site->zones_count); ?> zones · <?php echo e($site->inventory_items_count); ?> items</div>
                            </a>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <div class="list-group-item text-secondary">No warehouses yet.</div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                <?php if($warehouse): ?>
                    <div class="card mb-3">
                        <div class="card-header"><h3 class="card-title">Storage zones</h3></div>
                        <div class="table-responsive">
                            <table class="table table-vcenter card-table">
                                <thead><tr><th>Zone</th><th>Type</th><th>Locations</th><th>Space used</th><th>Temperature range</th></tr></thead>
                                <tbody>
                                <?php $__empty_1 = true; $__currentLoopData = $zones; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $zone): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <tr>
                                        <td class="fw-semibold"><?php echo e($zone->name); ?></td>
                                        <td><?php echo e($zone->type_label); ?></td>
                                        <td><?php echo e($zone->locations_count); ?></td>
                                        <td style="min-width:180px"><div class="progress progress-sm"><div class="progress-bar" style="width: <?php echo e($zone->utilization_percent); ?>%"></div></div><div class="text-secondary mt-1"><?php echo e($zone->current_occupancy); ?>/<?php echo e($zone->capacity); ?></div></td>
                                        <td><?php echo e(in_array($zone->type, ['cold_storage','freezer']) ? ($zone->temperature_min.' to '.$zone->temperature_max.' C') : 'Not monitored'); ?></td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <tr><td colspan="5" class="text-center text-secondary py-4">No zones configured.</td></tr>
                                <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="row row-cards mb-3">
                        <div class="col-md-6">
                            <form method="POST" action="<?php echo e(route('warehouse.zones.store', $warehouse)); ?>" class="card h-100">
                                <?php echo csrf_field(); ?>
                                <div class="card-header"><h3 class="card-title">Add zone</h3></div>
                                <div class="card-body">
                                    <div class="mb-2"><label class="form-label required">Name</label><input name="name" class="form-control" placeholder="Zone A" required></div>
                                    <div class="mb-2"><label class="form-label required">Type</label><select name="type" class="form-select"><?php $__currentLoopData = ['parcel_shelf','pallet_rack','cold_storage','freezer','hazardous','high_value','yard']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($type); ?>"><?php echo e(ucwords(str_replace('_',' ',$type))); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
                                    <div class="mb-2"><label class="form-label required">Capacity</label><input type="number" min="0" name="capacity" class="form-control" value="0" required></div>
                                    <div class="row g-2">
                                        <div class="col-6"><label class="form-label">Min C</label><input type="number" step="0.01" name="temperature_min" class="form-control"></div>
                                        <div class="col-6"><label class="form-label">Max C</label><input type="number" step="0.01" name="temperature_max" class="form-control"></div>
                                    </div>
                                </div>
                                <div class="card-footer text-end"><button class="btn btn-primary">Save zone</button></div>
                            </form>
                        </div>
                        <div class="col-md-6">
                            <form method="POST" action="<?php echo e(route('warehouse.locations.store', $warehouse)); ?>" class="card h-100">
                                <?php echo csrf_field(); ?>
                                <div class="card-header"><h3 class="card-title">Add location</h3></div>
                                <div class="card-body">
                                    <div class="mb-2"><label class="form-label required">Zone</label><select name="storage_zone_id" class="form-select"><?php $__currentLoopData = $zones; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $zone): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($zone->id); ?>"><?php echo e($zone->name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
                                    <div class="mb-2"><label class="form-label required">Location code</label><input name="location_code" class="form-control" placeholder="A1-03-42" required></div>
                                    <div class="mb-2"><label class="form-label required">Type</label><select name="type" class="form-select"><?php $__currentLoopData = ['shelf','rack','pallet_position','container_pad','bin']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($type); ?>"><?php echo e(ucwords(str_replace('_',' ',$type))); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
                                </div>
                                <div class="card-footer text-end"><button class="btn btn-primary">Save location</button></div>
                            </form>
                        </div>
                    </div>

                    <div class="card mb-3">
                        <div class="card-header"><h3 class="card-title">Receive inventory</h3></div>
                        <form method="POST" action="<?php echo e(route('warehouse.inventory.store', $warehouse)); ?>">
                            <?php echo csrf_field(); ?>
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-md-3"><label class="form-label required">Zone</label><select name="storage_zone_id" class="form-select"><?php $__currentLoopData = $zones; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $zone): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($zone->id); ?>"><?php echo e($zone->name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
                                    <div class="col-md-3"><label class="form-label required">Empty location</label><select name="storage_location_id" class="form-select"><?php $__currentLoopData = $locations->where('is_occupied', false); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $location): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($location->id); ?>"><?php echo e($location->location_code); ?> · <?php echo e($location->zone?->name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
                                    <div class="col-md-3"><label class="form-label required">Stock source</label><select name="entity_type" class="form-select"><option value="waybill">Parcel waybill</option><option value="shipment_order">Customer booking</option><option value="container">Container</option><option value="manual">Manual stock</option></select></div>
                                    <div class="col-md-3"><label class="form-label">Reference number</label><input name="entity_id" class="form-control" placeholder="Tracking, order, or container"></div>
                                    <div class="col-md-3"><label class="form-label">SKU</label><input name="sku" class="form-control"></div>
                                    <div class="col-md-5"><label class="form-label required">Item name</label><input name="name" class="form-control" required></div>
                                    <div class="col-md-2"><label class="form-label required">Quantity</label><input type="number" step="0.01" min="0.01" name="quantity_on_hand" class="form-control" required></div>
                                    <div class="col-md-2"><label class="form-label required">Unit</label><select name="unit" id="unit" class="form-select"><?php $__currentLoopData = ['pcs'=>'Pieces','kg'=>'Kg','liters'=>'Liters','boxes'=>'Boxes','unit'=>'Unit','pallet'=>'Pallet','container'=>'Container','other'=>'Other']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $unit=>$label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($unit); ?>" <?php if(old('unit', 'pcs') === $unit): echo 'selected'; endif; ?>><?php echo e($label); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
                                    <div class="col-md-3"><label class="form-label">Batch</label><input name="batch_number" class="form-control"></div>
                                    <div class="col-md-3"><label class="form-label">Expiry</label><input type="date" name="expiry_date" class="form-control"></div>
                                    <div class="col-md-3"><label class="form-label">Value</label><input type="number" step="0.01" min="0" name="declared_value" class="form-control" value="0"></div>
                                    <div class="col-md-3"><label class="form-label">Manufactured</label><input type="date" name="manufacture_date" class="form-control"></div>
                                    <div class="col-12"><label class="form-label">Description</label><textarea name="description" rows="2" class="form-control"></textarea></div>
                                </div>
                            </div>
                            <div class="card-footer text-end"><button class="btn btn-primary">Receive into storage</button></div>
                            <div class="modal modal-blur fade tf-soft-modal" id="customUnitModal" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">
                                        <div class="modal-header"><h5 class="modal-title">Unit name</h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
                                        <div class="modal-body"><label class="form-label">Unit name</label><input name="custom_unit" id="custom_unit" value="<?php echo e(old('custom_unit')); ?>" class="form-control"></div>
                                        <div class="modal-footer"><button type="button" class="btn" id="cancelCustomUnit" data-bs-dismiss="modal">Cancel</button><button type="button" class="btn btn-primary" data-bs-dismiss="modal">Use this</button></div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>

                    <div class="card mb-3">
                        <div class="card-header"><h3 class="card-title">Inventory in storage</h3></div>
                        <div class="table-responsive">
                            <table class="table table-vcenter card-table">
                                <thead><tr><th>Item</th><th>Location</th><th>Quantity</th><th>Status</th><th>Expiry</th><th>Move / Load / Remove</th></tr></thead>
                                <tbody>
                                <?php $__empty_1 = true; $__currentLoopData = $inventory; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <tr>
                                        <td><div class="fw-semibold"><?php echo e($item->name); ?></div><div class="text-secondary"><?php echo e($item->sku); ?> · <?php echo e(str_replace('_',' ', $item->entity_type)); ?></div></td>
                                        <td><?php echo e($item->location?->location_code ?? $item->location_in_warehouse); ?><div class="text-secondary"><?php echo e($item->zone?->name); ?></div></td>
                                        <td><?php echo e(number_format((float)$item->quantity_on_hand, 2)); ?> <?php echo e($item->unit); ?></td>
                                        <td><span class="badge bg-<?php echo e($item->status === 'damaged' ? 'danger' : ($item->status === 'loaded' ? 'success' : 'primary')); ?>-lt"><?php echo e(str_replace('_',' ', $item->status)); ?></span></td>
                                        <td><?php echo e($item->expiry_date?->format('M d, Y') ?? 'No expiry'); ?></td>
                                        <td style="min-width:360px">
                                            <?php if($item->status !== 'loaded'): ?>
                                                <form method="POST" action="<?php echo e(route('warehouse.inventory.transfer', $item)); ?>" class="d-flex gap-2 mb-2">
                                                    <?php echo csrf_field(); ?>
                                                    <select name="to_location_id" class="form-select form-select-sm"><?php $__currentLoopData = $locations->where('is_occupied', false); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $location): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($location->id); ?>"><?php echo e($location->location_code); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select>
                                                    <button class="btn btn-sm">Move</button>
                                                </form>
                                                <div class="d-flex gap-2 mb-2">
                                                    <form method="POST" action="<?php echo e(route('warehouse.inventory.loaded', $item)); ?>"><?php echo csrf_field(); ?><button class="btn btn-sm btn-outline-success">Mark loaded</button></form>
                                                    <button class="btn btn-sm btn-outline-danger" type="button" data-bs-toggle="collapse" data-bs-target="#writeOff<?php echo e($item->id); ?>">Remove stock</button>
                                                </div>
                                                <div class="collapse" id="writeOff<?php echo e($item->id); ?>">
                                                    <form method="POST" action="<?php echo e(route('warehouse.write-offs.request', $item)); ?>" class="border rounded p-2 bg-light">
                                                        <?php echo csrf_field(); ?>
                                                        <div class="row g-2">
                                                            <div class="col-4"><input type="number" step="0.01" min="0.01" max="<?php echo e($item->quantity_on_hand); ?>" name="quantity" class="form-control form-control-sm" value="<?php echo e($item->quantity_on_hand); ?>" required></div>
                                                            <div class="col-4"><input type="number" step="0.01" min="0" name="amount" class="form-control form-control-sm" placeholder="Value" required></div>
                                                            <div class="col-4"><button class="btn btn-sm btn-danger w-100">Request</button></div>
                                                            <div class="col-12"><input name="reason" class="form-control form-control-sm" placeholder="Reason for removing stock" required></div>
                                                        </div>
                                                        <div class="text-secondary small mt-1">Owner approval is required above <?php echo e(number_format($writeOffThreshold, 2)); ?>.</div>
                                                    </form>
                                                </div>
                                            <?php else: ?>
                                                <span class="text-secondary">Loaded</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <tr><td colspan="6" class="text-center text-secondary py-4">No inventory in this warehouse yet.</td></tr>
                                <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                        <?php if(method_exists($inventory, 'links')): ?><div class="card-footer"><?php echo e($inventory->links()); ?></div><?php endif; ?>
                    </div>

                    <div class="row row-cards mb-3">
                        <div class="col-lg-6">
                            <div class="card h-100">
                                <div class="card-header"><h3 class="card-title">Stock checks</h3></div>
                                <div class="card-body">
                                    <form method="POST" action="<?php echo e(route('warehouse.cycle-counts.store', $warehouse)); ?>" class="row g-2">
                                        <?php echo csrf_field(); ?>
                                        <div class="col-md-5">
                                            <label class="form-label">Zone</label>
                                            <select name="storage_zone_id" class="form-select">
                                                <option value="">Whole warehouse</option>
                                                <?php $__currentLoopData = $zones; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $zone): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($zone->id); ?>"><?php echo e($zone->name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </select>
                                        </div>
                                        <div class="col-md-4"><label class="form-label">Check date</label><input type="date" name="scheduled_date" class="form-control" value="<?php echo e(now()->toDateString()); ?>"></div>
                                        <div class="col-md-3 d-flex align-items-end"><button class="btn btn-primary w-100">Open count</button></div>
                                        <div class="col-12"><textarea name="notes" rows="2" class="form-control" placeholder="Notes for the counter"></textarea></div>
                                    </form>
                                </div>
                                <div class="list-group list-group-flush">
                                    <?php $__empty_1 = true; $__currentLoopData = $cycleCounts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $count): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                        <div class="list-group-item">
                                            <div class="d-flex justify-content-between gap-3">
                                                <div>
                                                    <div class="fw-semibold"><?php echo e($count->count_number); ?> · <?php echo e($count->zone?->name ?? 'Whole warehouse'); ?></div>
                                                    <div class="text-secondary"><?php echo e(ucfirst(str_replace('_',' ', $count->status))); ?> · <?php echo e($count->items->count()); ?> items · <?php echo e($count->discrepancies_count); ?> discrepancies</div>
                                                </div>
                                                <?php if($count->status === 'scheduled'): ?>
                                                    <form method="POST" action="<?php echo e(route('warehouse.cycle-counts.start', $count)); ?>"><?php echo csrf_field(); ?><button class="btn btn-sm">Start</button></form>
                                                <?php endif; ?>
                                            </div>
                                            <?php if(in_array($count->status, ['scheduled','in_progress'], true)): ?>
                                                <form method="POST" action="<?php echo e(route('warehouse.cycle-counts.record', $count)); ?>" class="mt-3">
                                                    <?php echo csrf_field(); ?>
                                                    <div class="table-responsive">
                                                        <table class="table table-sm">
                                                            <thead><tr><th>Item</th><th>Expected</th><th>Counted</th><th>Reason</th></tr></thead>
                                                            <tbody>
                                                            <?php $__currentLoopData = $count->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $countItem): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                <tr>
                                                                    <td><?php echo e($countItem->inventoryItem?->name); ?><div class="text-secondary"><?php echo e($countItem->inventoryItem?->location?->location_code); ?></div></td>
                                                                    <td><?php echo e(number_format((float)$countItem->expected_quantity, 2)); ?></td>
                                                                    <td><input type="number" step="0.01" min="0" name="counts[<?php echo e($countItem->id); ?>][counted_quantity]" class="form-control form-control-sm" value="<?php echo e($countItem->counted_quantity ?? $countItem->expected_quantity); ?>" required></td>
                                                                    <td><input name="counts[<?php echo e($countItem->id); ?>][reason]" class="form-control form-control-sm" value="<?php echo e($countItem->reason); ?>"></td>
                                                                </tr>
                                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                    <div class="text-end"><button class="btn btn-sm btn-primary">Complete count</button></div>
                                                </form>
                                            <?php endif; ?>
                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                        <div class="list-group-item text-secondary">No stock checks yet.</div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="card h-100">
                                <div class="card-header"><h3 class="card-title">Stock removal approvals</h3></div>
                                <div class="card-body text-secondary">
                                    Requests above <?php echo e(number_format($writeOffThreshold, 2)); ?> wait for owner approval. Approved requests still need processing so stock only changes after a deliberate final step.
                                </div>
                                <div class="table-responsive">
                                    <table class="table table-vcenter card-table">
                                        <thead><tr><th>Item</th><th>Quantity / Value</th><th>Status</th><th>Action</th></tr></thead>
                                        <tbody>
                                        <?php $__empty_1 = true; $__currentLoopData = $writeOffRequests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $request): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                            <tr>
                                                <td><div class="fw-semibold"><?php echo e($request->inventoryItem?->name); ?></div><div class="text-secondary"><?php echo e($request->reason); ?></div></td>
                                                <td><?php echo e(number_format((float)$request->quantity, 2)); ?> · <?php echo e(number_format((float)$request->amount, 2)); ?></td>
                                                <td><span class="badge bg-<?php echo e($request->status === 'rejected' ? 'danger' : ($request->status === 'processed' ? 'success' : 'warning')); ?>-lt"><?php echo e(ucfirst($request->status)); ?></span></td>
                                                <td style="min-width:190px">
                                                    <?php if($request->status === 'pending'): ?>
                                                        <form method="POST" action="<?php echo e(route('warehouse.write-offs.approve', $request)); ?>" class="d-inline"><?php echo csrf_field(); ?><button class="btn btn-sm btn-primary">Approve</button></form>
                                                        <form method="POST" action="<?php echo e(route('warehouse.write-offs.reject', $request)); ?>" class="d-inline"><?php echo csrf_field(); ?><button class="btn btn-sm btn-outline-danger">Reject</button></form>
                                                    <?php elseif($request->status === 'approved'): ?>
                                                        <form method="POST" action="<?php echo e(route('warehouse.write-offs.process', $request)); ?>"><?php echo csrf_field(); ?><button class="btn btn-sm btn-success">Process</button></form>
                                                    <?php else: ?>
                                                        <span class="text-secondary"><?php echo e($request->processed_at?->format('M d, H:i') ?? $request->approved_at?->format('M d, H:i')); ?></span>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                            <tr><td colspan="4" class="text-center text-secondary py-4">No stock removal requests yet.</td></tr>
                                        <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row row-cards">
                        <div class="col-lg-6">
                            <div class="card">
                                <div class="card-header"><h3 class="card-title">Recent movements</h3></div>
                                <div class="list-group list-group-flush">
                                    <?php $__empty_1 = true; $__currentLoopData = $recentMovements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $movement): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                        <div class="list-group-item">
                                            <div class="fw-semibold"><?php echo e(ucwords(str_replace('_',' ', $movement->movement_type))); ?> · <?php echo e($movement->inventoryItem?->name); ?></div>
                                            <div class="text-secondary"><?php echo e($movement->fromLocation?->location_code ?? 'Receiving'); ?> to <?php echo e($movement->toLocation?->location_code ?? 'Outbound'); ?> · <?php echo e($movement->created_at->format('M d, H:i')); ?></div>
                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                        <div class="list-group-item text-secondary">No movements yet.</div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="card">
                                <div class="card-header"><h3 class="card-title">Cold storage readings</h3></div>
                                <div class="card-body">
                                    <form method="POST" action="<?php echo e($coldZones->first() ? route('warehouse.cold-log.store', $coldZones->first()) : '#'); ?>" class="row g-2">
                                        <?php echo csrf_field(); ?>
                                        <div class="col-12"><select class="form-select" onchange="this.form.action=this.value"><?php $__currentLoopData = $coldZones; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $zone): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e(route('warehouse.cold-log.store', $zone)); ?>"><?php echo e($zone->name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
                                        <div class="col-5"><input type="number" step="0.01" name="temperature" class="form-control" placeholder="Temperature C" required></div>
                                        <div class="col-5"><input type="number" step="0.01" name="humidity" class="form-control" placeholder="Humidity"></div>
                                        <div class="col-2"><button class="btn btn-primary w-100" <?php if($coldZones->isEmpty()): echo 'disabled'; endif; ?>>Save</button></div>
                                    </form>
                                </div>
                                <div class="list-group list-group-flush">
                                    <?php $__empty_1 = true; $__currentLoopData = $coldLogs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                        <div class="list-group-item d-flex justify-content-between"><span><?php echo e($log->zone?->name); ?></span><strong><?php echo e($log->temperature); ?> C</strong></div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                        <div class="list-group-item text-secondary">No cold readings yet.</div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="card"><div class="card-body text-secondary">Create the first warehouse to unlock zones, storage locations, and inventory receiving.</div></div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('page-scripts'); ?>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const unitSelect = document.getElementById('unit');
    const customUnitInput = document.getElementById('custom_unit');
    const customUnitModalElement = document.getElementById('customUnitModal');
    const cancelCustomUnit = document.getElementById('cancelCustomUnit');

    if (!unitSelect || !customUnitModalElement) {
        return;
    }

    const customUnitModal = new bootstrap.Modal(customUnitModalElement);

    unitSelect.addEventListener('change', () => {
        if (unitSelect.value === 'other') {
            customUnitModal.show();
        }
    });

    customUnitModalElement.addEventListener('shown.bs.modal', () => {
        customUnitInput?.focus();
        document.querySelector('.modal-backdrop')?.classList.add('tf-blur-modal-backdrop');
    });

    cancelCustomUnit?.addEventListener('click', () => {
        if (!customUnitInput?.value.trim()) {
            unitSelect.value = 'pcs';
        }
    });

    if (unitSelect.value === 'other' && <?php echo json_encode($errors->any(), 15, 512) ?>) {
        customUnitModal.show();
    }
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.tabler', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\busflow\resources\views\company\warehouse\dashboard.blade.php ENDPATH**/ ?>