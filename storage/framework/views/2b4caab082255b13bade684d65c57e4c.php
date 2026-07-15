<div class="card">
    <div class="card-header">
        <div>
            <h3 class="card-title">Counter Cargo Lookup</h3>
            <div class="text-secondary">Search tracking ID, barcode, OTP, customer name, or phone.</div>
        </div>
    </div>
    <div class="card-body">
        <div class="input-icon">
            <span class="input-icon-addon">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="22" height="22" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M10 10m-7 0a7 7 0 1 0 14 0a7 7 0 1 0 -14 0"/>
                    <path d="M21 21l-6 -6"/>
                </svg>
            </span>
            <input
                type="search"
                class="form-control form-control-lg"
                placeholder="Type or scan tracking ID..."
                wire:model.live.debounce.300ms="query"
                autocomplete="off"
                autofocus>
        </div>

        <div class="d-flex justify-content-between align-items-center mt-2">
            <div class="text-secondary small">Minimum 2 characters. Results update while typing.</div>
            <?php if($query !== ''): ?>
                <button type="button" class="btn btn-sm" wire:click="clear">Clear</button>
            <?php endif; ?>
        </div>
    </div>

    <?php if($hasSearched): ?>
        <div class="list-group list-group-flush">
            <?php $__empty_1 = true; $__currentLoopData = $waybills; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $waybill): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php
                    $manifest = $waybill->manifests->sortByDesc('created_at')->first();
                    $trip = $waybill->trip ?: $manifest?->trip;
                    $latestStatus = $waybill->statusHistory->first();
                ?>
                <div class="list-group-item">
                    <div class="row g-3 align-items-center">
                        <div class="col-lg">
                            <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                <span class="badge bg-green-lt">Individual</span>
                                <span class="fw-semibold"><?php echo e($waybill->tracking_number); ?></span>
                                <span class="badge bg-<?php echo e($waybill->status_badge); ?>-lt"><?php echo e(str_replace('_', ' ', $waybill->status)); ?></span>
                            </div>
                            <div class="text-secondary"><?php echo e($waybill->origin_location); ?> to <?php echo e($waybill->destination_location); ?></div>
                            <div class="mt-2">
                                <span class="fw-semibold"><?php echo e($waybill->package_name ?: 'Package'); ?></span>
                                <span class="text-secondary">for <?php echo e($waybill->consignee_name); ?> · <?php echo e($waybill->consignee_phone); ?></span>
                            </div>
                            <div class="row g-2 mt-2">
                                <div class="col-sm-4"><div class="subheader">Manifest</div><?php echo e($manifest?->manifest_number ?? 'Not loaded yet'); ?></div>
                                <div class="col-sm-4"><div class="subheader">Truck</div><?php echo e($trip?->vehicle?->registration_number ?? $manifest?->vehicle?->registration_number ?? 'Not assigned'); ?></div>
                                <div class="col-sm-4"><div class="subheader">Driver</div><?php echo e($trip?->driver?->name ?? $manifest?->driver?->name ?? 'Not assigned'); ?></div>
                            </div>
                            <div class="text-secondary mt-2">Latest update: <?php echo e($latestStatus?->notes ?? ucfirst(str_replace('_', ' ', $waybill->status))); ?><?php echo e($latestStatus ? ' · '.$latestStatus->created_at?->diffForHumans() : ''); ?></div>
                        </div>
                        <div class="col-lg-auto">
                            <div class="btn-list justify-content-lg-end">
                                <a href="<?php echo e(route('front-desk.waybills.show', $waybill)); ?>" class="btn btn-primary">Open waybill</a>
                                <?php if($manifest): ?>
                                    <a href="<?php echo e(route('front-desk.manifests.show', $manifest)); ?>" class="btn">Manifest</a>
                                <?php endif; ?>
                                <?php if($trip): ?>
                                    <a href="<?php echo e(route('dispatcher.trips.show', $trip)); ?>" class="btn">Trip</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <?php if($consignments->isEmpty()): ?>
                    <div class="list-group-item text-center text-secondary py-4">No cargo found for "<?php echo e($query); ?>".</div>
                <?php endif; ?>
            <?php endif; ?>

            <?php $__currentLoopData = $consignments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $consignment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="list-group-item">
                    <div class="row g-3 align-items-center">
                        <div class="col-lg">
                            <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                <span class="badge bg-azure-lt"><?php echo e($consignment->owner_type_label); ?></span>
                                <span class="fw-semibold"><?php echo e($consignment->tracking_number ?: $consignment->consignment_number); ?></span>
                                <span class="badge bg-secondary-lt"><?php echo e(str_replace('_', ' ', $consignment->status)); ?></span>
                            </div>
                            <div class="text-secondary"><?php echo e($consignment->trip?->origin_location ?? $consignment->shipmentOrder?->origin_location ?? 'Origin pending'); ?> to <?php echo e($consignment->trip?->destination_location ?? $consignment->shipmentOrder?->destination_location ?? 'Destination pending'); ?></div>
                            <div class="mt-2">
                                <span class="fw-semibold"><?php echo e($consignment->owner_name); ?></span>
                                <span class="text-secondary">to <?php echo e($consignment->consignee_name ?: 'receiver pending'); ?></span>
                            </div>
                            <div class="row g-2 mt-2">
                                <div class="col-sm-4"><div class="subheader">Order</div><?php echo e($consignment->shipmentOrder?->order_number ?? 'Not linked'); ?></div>
                                <div class="col-sm-4"><div class="subheader">Truck</div><?php echo e($consignment->trip?->vehicle?->registration_number ?? 'Not assigned'); ?></div>
                                <div class="col-sm-4"><div class="subheader">Driver</div><?php echo e($consignment->trip?->driver?->name ?? 'Not assigned'); ?></div>
                            </div>
                        </div>
                        <div class="col-lg-auto">
                            <div class="btn-list justify-content-lg-end">
                                <?php if($consignment->trip): ?>
                                    <a href="<?php echo e(route('dispatcher.trips.show', $consignment->trip)); ?>" class="btn btn-primary">Open trip</a>
                                <?php endif; ?>
                                <?php if($consignment->shipmentOrder): ?>
                                    <a href="<?php echo e(route('dispatcher.shipments.show', $consignment->shipmentOrder)); ?>" class="btn">Shipment</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    <?php endif; ?>
</div><?php /**PATH C:\rstoresV1R\busflow\resources\views\livewire\counter-cargo-search.blade.php ENDPATH**/ ?>