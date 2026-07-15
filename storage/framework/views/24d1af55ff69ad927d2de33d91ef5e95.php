<?php $__env->startSection('title', 'Workshop & Spare Parts'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">Fleet lifecycle</div>
                <h2 class="page-title">Workshop & Spare Parts</h2>
                <div class="text-secondary">Parts, purchases, workshop requests, installs, and duplicate purchase control.</div>
            </div>
            <div class="col-auto">
                <button class="btn btn-primary d-none d-sm-inline-block" type="button" data-bs-toggle="offcanvas" data-bs-target="#actionPanel">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon me-1" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 5l0 14M5 12l14 0"/></svg>
                    New action
                </button>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">

        <?php if(session('success')): ?>
            <div class="alert alert-success alert-dismissible" role="alert">
                <?php echo e(session('success')); ?>

                <a class="btn-close" data-bs-dismiss="alert"></a>
            </div>
        <?php endif; ?>

        <?php if(session('duplicate_warning')): ?>
            <div class="alert alert-warning alert-dismissible" role="alert">
                <div class="d-flex">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 9v4M12 17h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/></svg>
                    <div>
                        <h4 class="alert-title">Duplicate purchase warning</h4>
                        <div class="text-secondary"><?php echo e(session('duplicate_warning')['message']); ?></div>
                        <div class="text-secondary">Part: <?php echo e(session('duplicate_warning')['part']); ?> · Recent records: <?php echo e(session('duplicate_warning')['count']); ?></div>
                    </div>
                </div>
                <a class="btn-close" data-bs-dismiss="alert"></a>
            </div>
        <?php endif; ?>

        <?php if($errors->any()): ?>
            <div class="alert alert-danger" role="alert">
                <h4 class="alert-title">Please review the workshop form details</h4>
                <ul class="mb-0 text-secondary">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>

        
        <div class="row row-cards mb-3">
            <div class="col-sm-6 col-lg-3">
                <a href="<?php echo e(route('owner.workshop.index')); ?>#workbench-stock" class="card card-sm card-link" data-workshop-tab="#workbench-stock">
                    <div class="card-body">
                        <div class="subheader">Parts in catalog</div>
                        <div class="h1 mb-0 mt-1"><?php echo e(number_format($parts->total())); ?></div>
                        <div class="text-secondary">Master records</div>
                    </div>
                </a>
            </div>
            <div class="col-sm-6 col-lg-3">
                <a href="<?php echo e(route('owner.workshop.index', ['low_stock' => 1])); ?>#workbench-stock" class="card card-sm card-link <?php echo e(request('low_stock') ? 'border-warning' : ''); ?>">
                    <div class="card-body">
                        <div class="subheader text-warning">Low stock</div>
                        <div class="h1 mb-0 mt-1 text-warning"><?php echo e($lowStock->count()); ?></div>
                        <div class="text-secondary">At or below reorder level</div>
                    </div>
                </a>
            </div>
            <div class="col-sm-6 col-lg-3">
                <a href="#workbench-requests" class="card card-sm card-link" data-workshop-tab="#workbench-requests">
                    <div class="card-body">
                        <div class="subheader">Open requests</div>
                        <div class="h1 mb-0 mt-1"><?php echo e($requests->whereIn('status', ['pending','approved','purchasing','purchased'])->count()); ?></div>
                        <div class="text-secondary">Need approval or install</div>
                    </div>
                </a>
            </div>
            <div class="col-sm-6 col-lg-3">
                <a href="#workbench-movements" class="card card-sm card-link" data-workshop-tab="#workbench-movements">
                    <div class="card-body">
                        <div class="subheader">Recent movements</div>
                        <div class="h1 mb-0 mt-1"><?php echo e($movements->count()); ?></div>
                        <div class="text-secondary">Purchases and installs</div>
                    </div>
                </a>
            </div>
        </div>

        <div class="row row-cards">
            
            <div class="col-lg-8">

                <?php $pendingRequests = $requests->where('status', 'pending'); ?>

                <div class="card mb-3">
                    <div class="card-header">
                        <ul class="nav nav-tabs card-header-tabs" data-bs-toggle="tabs">
                            <li class="nav-item">
                                <a href="#workbench-overview" class="nav-link active" data-bs-toggle="tab">Workbench</a>
                            </li>
                            <li class="nav-item">
                                <a href="#workbench-stock" class="nav-link" data-bs-toggle="tab">Stock</a>
                            </li>
                            <li class="nav-item">
                                <a href="#workbench-requests" class="nav-link" data-bs-toggle="tab">Requests</a>
                            </li>
                            <li class="nav-item">
                                <a href="#workbench-po" class="nav-link" data-bs-toggle="tab">Purchase orders</a>
                            </li>
                            <li class="nav-item">
                                <a href="#workbench-movements" class="nav-link" data-bs-toggle="tab">Movements</a>
                            </li>
                        </ul>
                    </div>
                    <div class="card-body py-2">
                        <div class="text-secondary small">Use the workbench for urgent work. Open a tab only when you need the full list, search, or history.</div>
                    </div>
                </div>

                <div class="tab-content">
                    <div class="tab-pane active show" id="workbench-overview">

                
                <div class="card mb-3" id="requests-needing-approval">
                    <div class="card-header">
                        <h3 class="card-title">Needs your approval</h3>
                        <div class="card-actions">
                            <span class="badge bg-warning-lt"><?php echo e($pendingRequests->count()); ?> pending</span>
                        </div>
                    </div>
                    <div class="list-group list-group-flush">
                        <?php $__empty_1 = true; $__currentLoopData = $pendingRequests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $request): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <?php $firstItem = $request->items->first(); ?>
                            <?php $requestSummary = $request->items->isNotEmpty() ? $request->items->map(fn($item) => ($item->part?->name ?? 'Part').' x '.$item->quantity_requested)->join(', ') : ($request->description ?: 'Vehicle repair request'); ?>
                            <div class="list-group-item border-start border-3 border-<?php echo e($request->urgency === 'critical' ? 'danger' : ($request->urgency === 'high' ? 'orange' : ($request->urgency === 'medium' ? 'warning' : 'success'))); ?>">
                                <div class="row align-items-center g-2">
                                    <div class="col-auto">
                                        <span class="badge bg-<?php echo e($request->urgency === 'critical' ? 'danger' : ($request->urgency === 'high' ? 'orange' : ($request->urgency === 'medium' ? 'warning' : 'success'))); ?>-lt"><?php echo e(ucfirst($request->urgency)); ?></span>
                                    </div>
                                    <div class="col">
                                        <div class="fw-semibold"><?php echo e($request->request_number); ?> — <?php echo e($request->vehicle?->registration_number); ?></div>
                                        <div class="text-secondary">
                                            <?php echo e($requestSummary); ?> ·
                                            <?php echo e($request->maintenanceLog?->service_type ? ucwords(str_replace('_',' ',$request->maintenanceLog->service_type)) : 'No work order linked'); ?>

                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <div class="btn-list flex-nowrap">
                                            <form method="POST" action="<?php echo e(route('owner.workshop.requests.approve', $request)); ?>" class="d-flex gap-1">
                                                <?php echo csrf_field(); ?>
                                                <input type="number" min="1" name="quantity_approved" value="<?php echo e($firstItem?->quantity_requested ?? 1); ?>" class="form-control form-control-sm" style="width:70px">
                                                <button class="btn btn-sm btn-success">Approve</button>
                                            </form>
                                            <button class="btn btn-sm btn-outline-danger" type="button" data-bs-toggle="collapse" data-bs-target="#reject-<?php echo e($request->id); ?>">Reject</button>
                                        </div>
                                    </div>
                                </div>
                                <div class="collapse mt-2" id="reject-<?php echo e($request->id); ?>">
                                    <form method="POST" action="<?php echo e(route('owner.workshop.requests.reject', $request)); ?>" class="d-flex gap-2">
                                        <?php echo csrf_field(); ?>
                                        <input name="approval_notes" class="form-control form-control-sm" placeholder="Reason for rejection" required>
                                        <button class="btn btn-sm btn-danger">Confirm reject</button>
                                    </form>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <div class="list-group-item text-center text-secondary py-4">No requests waiting on approval.</div>
                        <?php endif; ?>
                    </div>
                    <?php if($requests->whereIn('status', ['pending','approved','purchasing','purchased'])->count() > $pendingRequests->count()): ?>
                        <div class="card-footer text-center">
                            <a href="#workbench-requests" class="text-secondary" data-workshop-tab="#workbench-requests">View all open requests (<?php echo e($requests->whereIn('status', ['pending','approved','purchasing','purchased'])->count()); ?>) →</a>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="row row-cards mb-3">
                    <div class="col-md-6">
                        <div class="card h-100">
                            <div class="card-body">
                                <div class="subheader">Stock watch</div>
                                <div class="h2 mb-2"><?php echo e($lowStock->count()); ?> low stock items</div>
                                <div class="text-secondary mb-3">Only the top low-stock parts are shown here. Use Stock for the full searchable catalog.</div>
                                <div class="list-group list-group-flush">
                                    <?php $__empty_1 = true; $__currentLoopData = $lowStock->take(4); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $part): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                        <div class="list-group-item px-0">
                                            <div class="d-flex justify-content-between gap-2">
                                                <div>
                                                    <div class="fw-semibold"><?php echo e($part->name); ?></div>
                                                    <div class="text-secondary"><?php echo e($part->part_number); ?></div>
                                                </div>
                                                <span class="badge bg-warning-lt align-self-start"><?php echo e($part->current_stock); ?> left</span>
                                            </div>
                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                        <div class="text-secondary">No low stock items right now.</div>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="card-footer">
                                <a href="#workbench-stock" data-workshop-tab="#workbench-stock">Open stock catalog</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card h-100">
                            <div class="card-body">
                                <div class="subheader">Procurement</div>
                                <div class="h2 mb-2"><?php echo e($purchaseOrders->whereIn('status', ['requested','approved','sent','partially_received'])->count()); ?> open POs</div>
                                <div class="text-secondary mb-3">Purchase order history stays separate from the daily approval queue.</div>
                                <div class="list-group list-group-flush">
                                    <?php $__empty_1 = true; $__currentLoopData = $purchaseOrders->take(4); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                        <div class="list-group-item px-0">
                                            <div class="d-flex justify-content-between gap-2">
                                                <div>
                                                    <div class="fw-semibold"><?php echo e($order->po_number ?: 'Pending approval'); ?></div>
                                                    <div class="text-secondary"><?php echo e($order->supplier_name); ?></div>
                                                </div>
                                                <span class="badge bg-<?php echo e($order->status_badge); ?>-lt align-self-start"><?php echo e(ucwords(str_replace('_', ' ', $order->status))); ?></span>
                                            </div>
                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                        <div class="text-secondary">No purchase orders yet.</div>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="card-footer">
                                <a href="#workbench-po" data-workshop-tab="#workbench-po">Open purchase orders</a>
                            </div>
                        </div>
                    </div>
                </div>

                    </div>
                    <div class="tab-pane" id="workbench-po">

                <div class="card mb-3" id="purchase-orders">
                    <div class="card-header">
                        <h3 class="card-title">Purchase orders</h3>
                        <div class="card-actions">
                            <span class="badge bg-<?php echo e(($procurement['po_approval_required'] ?? false) ? 'orange' : 'green'); ?>-lt">
                                <?php echo e(($procurement['po_approval_required'] ?? false) ? 'Approval required' : 'Auto-approved by default'); ?>

                            </span>
                            <span class="badge bg-blue-lt"><?php echo e($purchaseOrders->whereIn('status', ['requested','approved','sent','partially_received'])->count()); ?> open</span>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table card-table table-vcenter">
                            <thead><tr><th>PO</th><th>Supplier</th><th>Items</th><th>Status</th><th class="text-end">Total</th><th class="w-1">Action</th></tr></thead>
                            <tbody>
                                <?php $__empty_1 = true; $__currentLoopData = $purchaseOrders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <tr>
                                        <td>
                                            <div class="fw-semibold"><?php echo e($order->po_number ?: 'Pending approval'); ?></div>
                                            <div class="text-secondary"><?php echo e($order->created_at->format('M d, Y')); ?> <?php if($order->workshopRequest): ?> · <?php echo e($order->workshopRequest->request_number); ?> <?php endif; ?></div>
                                            <?php if($workshopUsesOperationLocation): ?>
                                                <div class="text-secondary small"><?php echo e($order->operation_location ?: 'No operation location'); ?></div>
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo e($order->supplier_name); ?><div class="text-secondary"><?php echo e($order->supplier_contact); ?></div></td>
                                        <td>
                                            <?php echo e($order->items->take(2)->map(fn ($item) => $item->item_name.' x '.$item->quantity_ordered)->join(', ')); ?>

                                            <?php if($order->items->count() > 2): ?><div class="text-secondary">+<?php echo e($order->items->count() - 2); ?> more</div><?php endif; ?>
                                        </td>
                                        <td>
                                            <span class="badge bg-<?php echo e($order->status_badge); ?>-lt"><?php echo e(ucwords(str_replace('_', ' ', $order->status))); ?></span>
                                            <?php if($order->status === 'requested'): ?>
                                                <div class="small text-secondary mt-1">Waiting for <?php echo e($order->current_approval_step_label); ?></div>
                                                <div class="small text-secondary"><?php echo e($order->approval_flow_label); ?></div>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-end"><?php echo e(number_format((float) $order->total_amount, 2)); ?></td>
                                        <td>
                                            <div class="btn-list flex-nowrap">
                                                <?php if(!$order->items->contains(fn ($item) => $item->quantity_received > 0) && in_array($order->status, ['requested','approved'], true)): ?>
                                                    <button class="btn btn-sm" type="button" data-bs-toggle="collapse" data-bs-target="#edit-po-<?php echo e($order->id); ?>">Edit</button>
                                                <?php endif; ?>
                                                <?php if($order->status === 'requested'): ?>
                                                    <form method="POST" action="<?php echo e(route('owner.workshop.purchase-orders.approve', $order)); ?>">
                                                        <?php echo csrf_field(); ?>
                                                        <button class="btn btn-sm btn-success">Approve</button>
                                                    </form>
                                                <?php endif; ?>
                                                <?php if(in_array($order->status, ['approved','sent','partially_received'], true)): ?>
                                                    <a href="<?php echo e(route('owner.workshop.purchase-orders.print', $order)); ?>" target="_blank" class="btn btn-sm">Print</a>
                                                    <button class="btn btn-sm btn-outline-primary" type="button" data-bs-toggle="collapse" data-bs-target="#receive-po-<?php echo e($order->id); ?>">Receive</button>
                                                <?php endif; ?>
                                                <?php if(!$order->items->contains(fn ($item) => $item->quantity_received > 0) && in_array($order->status, ['requested','approved'], true)): ?>
                                                    <form method="POST" action="<?php echo e(route('owner.workshop.purchase-orders.cancel', $order)); ?>" onsubmit="return confirm('Cancel this purchase order?')">
                                                        <?php echo csrf_field(); ?>
                                                        <button class="btn btn-sm btn-outline-warning">Cancel</button>
                                                    </form>
                                                    <form method="POST" action="<?php echo e(route('owner.workshop.purchase-orders.destroy', $order)); ?>" onsubmit="return confirm('Delete this purchase order permanently?')">
                                                        <?php echo csrf_field(); ?>
                                                        <?php echo method_field('DELETE'); ?>
                                                        <button class="btn btn-sm btn-outline-danger">Delete</button>
                                                    </form>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php if(!$order->items->contains(fn ($item) => $item->quantity_received > 0) && in_array($order->status, ['requested','approved'], true)): ?>
                                        <tr class="collapse" id="edit-po-<?php echo e($order->id); ?>">
                                            <td colspan="6" class="bg-muted-lt">
                                                <form method="POST" action="<?php echo e(route('owner.workshop.purchase-orders.update', $order)); ?>" class="row g-2 align-items-end">
                                                    <?php echo csrf_field(); ?>
                                                    <?php echo method_field('PUT'); ?>
                                                    <div class="col-md-3">
                                                        <label class="form-label">Supplier</label>
                                                        <input name="supplier_name" value="<?php echo e($order->supplier_name); ?>" class="form-control" required>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <label class="form-label">Contact</label>
                                                        <input name="supplier_contact" value="<?php echo e($order->supplier_contact); ?>" class="form-control">
                                                    </div>
                                                    <div class="col-md-3">
                                                        <label class="form-label">Address</label>
                                                        <input name="supplier_address" value="<?php echo e($order->supplier_address); ?>" class="form-control">
                                                    </div>
                                                    <div class="col-md-2">
                                                        <label class="form-label">Tax rate %</label>
                                                        <input type="number" step="0.01" min="0" max="100" name="tax_rate" value="<?php echo e($order->tax_rate); ?>" class="form-control">
                                                    </div>
                                                    <div class="col-md-1">
                                                        <label class="form-label">Delivery</label>
                                                        <input type="date" name="expected_delivery_date" value="<?php echo e($order->expected_delivery_date?->format('Y-m-d')); ?>" class="form-control">
                                                    </div>
                                                    <?php if($workshopUsesOperationLocation): ?>
                                                        <div class="col-md-3">
                                                            <label class="form-label">Operation location</label>
                                                            <select name="operation_location" class="form-select">
                                                                <?php $__currentLoopData = $operationLocations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $location): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                    <option value="<?php echo e($location); ?>" <?php if(($order->operation_location ?: $defaultOperationLocation) === $location): echo 'selected'; endif; ?>><?php echo e($location); ?></option>
                                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                            </select>
                                                        </div>
                                                    <?php endif; ?>
                                                    <div class="col-12">
                                                        <div class="table-responsive">
                                                            <table class="table table-sm">
                                                                <thead><tr><th>Catalog part</th><th>Custom name</th><th>Part no.</th><th>Category</th><th>Qty</th><th>Unit</th><th>Notes</th></tr></thead>
                                                                <tbody>
                                                                    <?php $__currentLoopData = $order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lineIndex => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                        <tr>
                                                                            <td>
                                                                                <select name="items[<?php echo e($lineIndex); ?>][spare_part_id]" class="form-select">
                                                                                    <option value="">Custom</option>
                                                                                    <?php $__currentLoopData = $allParts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $part): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                                        <option value="<?php echo e($part->id); ?>" <?php if($item->spare_part_id === $part->id): echo 'selected'; endif; ?>><?php echo e($part->part_number); ?> · <?php echo e($part->name); ?></option>
                                                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                                                </select>
                                                                            </td>
                                                                            <td><input name="items[<?php echo e($lineIndex); ?>][item_name]" value="<?php echo e($item->item_name); ?>" class="form-control"></td>
                                                                            <td><input name="items[<?php echo e($lineIndex); ?>][part_number]" value="<?php echo e($item->part_number); ?>" class="form-control"></td>
                                                                            <td>
                                                                                <select name="items[<?php echo e($lineIndex); ?>][category]" class="form-select">
                                                                                    <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                                        <option value="<?php echo e($category); ?>" <?php if($category === 'other'): echo 'selected'; endif; ?>><?php echo e(ucwords(str_replace('_',' ',$category))); ?></option>
                                                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                                                </select>
                                                                            </td>
                                                                            <td><input type="number" min="1" name="items[<?php echo e($lineIndex); ?>][quantity_ordered]" value="<?php echo e($item->quantity_ordered); ?>" class="form-control"></td>
                                                                            <td><input type="number" step="0.01" min="0" name="items[<?php echo e($lineIndex); ?>][unit_cost]" value="<?php echo e($item->unit_cost); ?>" class="form-control"></td>
                                                                            <td><input name="items[<?php echo e($lineIndex); ?>][notes]" value="<?php echo e($item->notes); ?>" class="form-control"></td>
                                                                        </tr>
                                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6"><label class="form-label">Terms</label><input name="terms" value="<?php echo e($order->terms); ?>" class="form-control"></div>
                                                    <div class="col-md-4"><label class="form-label">Notes</label><input name="notes" value="<?php echo e($order->notes); ?>" class="form-control"></div>
                                                    <div class="col-md-2"><button class="btn btn-primary w-100">Save PO</button></div>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                    <?php if(in_array($order->status, ['approved','sent','partially_received'], true)): ?>
                                        <tr class="collapse" id="receive-po-<?php echo e($order->id); ?>">
                                            <td colspan="6" class="bg-muted-lt">
                                                <form method="POST" action="<?php echo e(route('owner.workshop.purchase-orders.receive', $order)); ?>" class="row g-2 align-items-end">
                                                    <?php echo csrf_field(); ?>
                                                    <?php $__currentLoopData = $order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                        <div class="col-md-3">
                                                            <label class="form-label"><?php echo e($item->item_name); ?></label>
                                                            <input type="number" min="0" max="<?php echo e($item->pending_quantity); ?>" name="received[<?php echo e($item->id); ?>]" value="<?php echo e($item->pending_quantity); ?>" class="form-control">
                                                            <div class="form-hint">Pending <?php echo e($item->pending_quantity); ?></div>
                                                        </div>
                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                    <div class="col-md-3"><label class="form-label">GRN / supplier ref</label><input name="reference_number" class="form-control"></div>
                                                    <div class="col-md-4"><label class="form-label">Notes</label><input name="notes" class="form-control"></div>
                                                    <div class="col-md-2"><button class="btn btn-primary w-100">Receive goods</button></div>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <tr><td colspan="6" class="text-center text-secondary py-4">No purchase orders yet. Create one from the action panel.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                    </div>
                    <div class="tab-pane" id="workbench-stock">

                
                <div class="card mb-3">
                    <div class="card-header">
                        <h3 class="card-title">Spare Parts Stock</h3>
                    </div>
                    <div class="card-body border-bottom">
                        <form class="row g-2">
                            <div class="col-md">
                                <input name="search" value="<?php echo e(request('search')); ?>" class="form-control" placeholder="Part number, name, brand">
                            </div>
                            <div class="col-md-3">
                                <select name="category" class="form-select">
                                    <option value="">All categories</option>
                                    <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($category); ?>" <?php if(request('category')===$category): echo 'selected'; endif; ?>><?php echo e(ucwords(str_replace('_',' ',$category))); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>
                            <?php if(request('low_stock')): ?>
                                <input type="hidden" name="low_stock" value="1">
                            <?php endif; ?>
                            <div class="col-auto">
                                <button class="btn">Filter</button>
                            </div>
                        </form>
                        <?php if(request('low_stock')): ?>
                            <div class="mt-2">
                                <a href="<?php echo e(route('owner.workshop.index', request()->except('low_stock'))); ?>" class="badge bg-warning-lt text-decoration-none">
                                    Filter: Low stock ✕
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-vcenter card-table">
                            <thead><tr><th>Part</th><th>Category</th><th>Stock</th><th>Unit cost</th><th>Supplier</th><th></th></tr></thead>
                            <tbody>
                                <?php $__empty_1 = true; $__currentLoopData = $parts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $part): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <tr>
                                        <td>
                                            <div class="fw-semibold"><?php echo e($part->name); ?></div>
                                            <div class="text-secondary"><?php echo e($part->part_number); ?> <?php if($part->brand): ?>· <?php echo e($part->brand); ?><?php endif; ?></div>
                                        </td>
                                        <td><?php echo e(ucwords(str_replace('_',' ',$part->category))); ?></td>
                                        <td>
                                            <span class="badge bg-<?php echo e($part->is_low_stock ? 'warning' : 'success'); ?>-lt"><?php echo e($part->current_stock); ?></span>
                                            <div class="text-secondary">Reorder <?php echo e($part->reorder_level); ?></div>
                                        </td>
                                        <td><?php echo e(number_format((float)$part->unit_cost, 2)); ?></td>
                                        <td>
                                            <?php echo e($part->supplier_name ?: 'Not set'); ?>

                                            <div class="text-secondary"><?php echo e($part->supplier_contact); ?></div>
                                        </td>
                                        <td>
                                            <?php if($part->is_low_stock): ?>
                                                <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="offcanvas" data-bs-target="#actionPanel" data-prefill-part="<?php echo e($part->id); ?>">Order</button>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <tr><td colspan="6" class="text-center text-secondary py-4">No spare parts yet.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php if($parts->hasPages()): ?>
                        <div class="card-footer"><?php echo e($parts->links()); ?></div>
                    <?php endif; ?>
                </div>

                    </div>
                    <div class="tab-pane" id="workbench-requests">

                
                <div class="card mb-3" id="all-requests">
                    <div class="card-header"><h3 class="card-title">All Workshop Requests</h3></div>
                    <div class="table-responsive">
                        <table class="table card-table">
                            <thead><tr><th>Request</th><th>Vehicle</th><th>Status</th><th>Notes</th></tr></thead>
                            <tbody>
                                <?php $__empty_1 = true; $__currentLoopData = $requests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $request): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <?php $requestSummary = $request->items->isNotEmpty() ? $request->items->map(fn($item) => ($item->part?->name ?? 'Part').' x '.$item->quantity_requested)->join(', ') : ($request->description ?: 'Vehicle repair request'); ?>
                                    <tr>
                                        <td>
                                            <div class="fw-semibold"><?php echo e($request->request_number); ?></div>
                                            <div class="text-secondary"><?php echo e($requestSummary); ?> · <?php echo e(ucfirst($request->urgency)); ?></div>
                                            <?php if($workshopUsesOperationLocation): ?>
                                                <div class="text-secondary small"><?php echo e($request->operation_location ?: 'No operation location'); ?></div>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php echo e($request->vehicle?->registration_number); ?>

                                            <div class="text-secondary"><?php echo e($request->maintenanceLog?->service_type ? ucwords(str_replace('_',' ',$request->maintenanceLog->service_type)) : 'No work order linked'); ?></div>
                                        </td>
                                        <td>
                                            <span class="badge bg-<?php echo e($request->status === 'installed' ? 'success' : ($request->status === 'rejected' ? 'danger' : ($request->status === 'purchasing' ? 'warning' : 'blue'))); ?>-lt">
                                                <?php echo e(ucwords(str_replace('_',' ',$request->status))); ?>

                                            </span>
                                        </td>
                                        <td class="text-secondary"><?php echo e($request->approval_notes ?: '—'); ?></td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <tr><td colspan="4" class="text-center text-secondary py-4">No workshop requests yet.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                    </div>
                    <div class="tab-pane" id="workbench-movements">

                
                <div class="card" id="recent-movements">
                    <div class="card-header"><h3 class="card-title">Recent Stock Movements</h3></div>
                    <div class="table-responsive">
                        <table class="table card-table table-vcenter">
                            <thead><tr><th>Movement</th><th>Vehicle</th><th>Qty</th><th>Cost</th><th>Date</th></tr></thead>
                            <tbody>
                                <?php $__empty_1 = true; $__currentLoopData = $movements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $movement): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <tr>
                                        <td>
                                            <span class="badge bg-<?php echo e($movement->movement_type === 'purchase' ? 'blue' : 'green'); ?>-lt me-2"><?php echo e(ucwords($movement->movement_type)); ?></span>
                                            <span class="fw-semibold"><?php echo e($movement->part?->name); ?></span>
                                            <div class="text-secondary"><?php echo e($movement->reference_number ?: $movement->notes); ?></div>
                                            <?php if($workshopUsesOperationLocation): ?>
                                                <div class="text-secondary small"><?php echo e($movement->operation_location ?: 'No operation location'); ?></div>
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo e($movement->vehicle?->registration_number ?: 'Stock only'); ?></td>
                                        <td><?php echo e($movement->quantity); ?></td>
                                        <td><?php echo e(number_format((float)$movement->total_cost, 2)); ?></td>
                                        <td><?php echo e($movement->created_at->format('M d, H:i')); ?></td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <tr><td colspan="5" class="text-center text-secondary py-4">No stock movement yet.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                    </div>
                </div>

            </div>

            
            <div class="col-lg-4">
                <div class="card sticky-top" style="top:1rem">
                    <div class="card-header"><h3 class="card-title">Take an action</h3></div>
                    <ul class="nav nav-tabs px-2 pt-2" data-bs-toggle="tabs">
                        <li class="nav-item"><a href="#tab-request" class="nav-link active" data-bs-toggle="tab">Request</a></li>
                        <li class="nav-item"><a href="#tab-po" class="nav-link" data-bs-toggle="tab">PO</a></li>
                        <li class="nav-item"><a href="#tab-install" class="nav-link" data-bs-toggle="tab">Install</a></li>
                        <li class="nav-item"><a href="#tab-newpart" class="nav-link" data-bs-toggle="tab">New part</a></li>
                    </ul>
                    <div class="tab-content">

                        
                        <div class="tab-pane" id="tab-install">
                            <form method="POST" action="<?php echo e(route('owner.workshop.install')); ?>">
                                <?php echo csrf_field(); ?>
                                <div class="card-body">
                                    <div class="mb-2 text-secondary small">Install only after a request is approved or goods are received. This keeps request, stock, vehicle and work order linked.</div>

                                    <label class="form-label required">Approved or received request item</label>
                                    <select name="workshop_request_item_id" class="form-select mb-2" required>
                                        <option value="">Select request item</option>
                                        <?php $__currentLoopData = $requests->whereIn('status',['approved','purchased']); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $request): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <?php $__currentLoopData = $request->items->whereIn('status', ['approved','purchased']); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <?php ($installable = max(0, (int)($item->quantity_purchased ?: $item->quantity_approved) - (int)$item->quantity_installed)); ?>
                                                <?php if($installable > 0): ?>
                                                    <option value="<?php echo e($item->id); ?>"><?php echo e($request->request_number); ?> · <?php echo e($request->vehicle?->registration_number); ?> · <?php echo e($item->part?->name); ?> · ready <?php echo e($installable); ?></option>
                                                <?php endif; ?>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                    <div class="form-hint mb-2">Pending requests and purchase-required items will not appear here.</div>

                                    <div class="row g-2">
                                        <div class="col-6">
                                            <label class="form-label required">Quantity</label>
                                            <input type="number" min="1" name="quantity" value="1" class="form-control" required>
                                        </div>
                                        <div class="col-6">
                                            <label class="form-label">Odometer</label>
                                            <input type="number" step="0.01" min="0" name="installation_odometer" class="form-control">
                                        </div>
                                    </div>

                                    <label class="form-label mt-2">Installed by</label>
                                    <select name="installed_by" class="form-select mb-2">
                                        <option value="">Current user</option>
                                        <?php $__currentLoopData = $mechanics; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mechanic): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($mechanic->id); ?>"><?php echo e($mechanic->name); ?></option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>

                                    <label class="form-label">Notes</label>
                                    <textarea name="notes" rows="2" class="form-control"></textarea>
                                </div>
                                <div class="card-footer text-end">
                                    <button class="btn btn-success">Install &amp; deduct stock</button>
                                </div>
                            </form>
                        </div>

                        
                        <div class="tab-pane active show" id="tab-request">
                            <form method="POST" action="<?php echo e(route('owner.workshop.requests.store')); ?>">
                                <?php echo csrf_field(); ?>
                                <div class="card-body">
                                    <div class="mb-2 text-secondary small">Sends a part request for owner approval.</div>

                                    <label class="form-label required">Vehicle</label>
                                    <select name="vehicle_id" class="form-select mb-2" required>
                                        <option value="">Select vehicle</option>
                                        <?php $__currentLoopData = $vehicles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $vehicle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($vehicle->id); ?>"><?php echo e($vehicle->registration_number); ?></option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>

                                    <?php if($workshopUsesOperationLocation): ?>
                                        <label class="form-label">Operation location</label>
                                        <select name="operation_location" class="form-select mb-2">
                                            <?php $__currentLoopData = $operationLocations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $location): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <option value="<?php echo e($location); ?>" <?php if($defaultOperationLocation === $location): echo 'selected'; endif; ?>><?php echo e($location); ?></option>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </select>
                                    <?php endif; ?>

                                    <label class="form-label">Work order</label>
                                    <select name="maintenance_log_id" class="form-select mb-2">
                                        <option value="">No work order</option>
                                        <?php $__currentLoopData = $maintenanceLogs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($log->id); ?>"><?php echo e($log->vehicle?->registration_number); ?> · <?php echo e(ucwords(str_replace('_',' ',$log->service_type))); ?></option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>

                                    <label class="form-label required">Part</label>
                                    <select name="spare_part_id" class="form-select mb-2" required>
                                        <option value="">Select part</option>
                                        <?php $__currentLoopData = $allParts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $part): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($part->id); ?>"><?php echo e($part->name); ?> · stock <?php echo e($part->current_stock); ?></option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>

                                    <div class="row g-2">
                                        <div class="col-6">
                                            <label class="form-label required">Qty</label>
                                            <input type="number" min="1" name="quantity_requested" value="1" class="form-control" required>
                                        </div>
                                        <div class="col-6">
                                            <label class="form-label required">Urgency</label>
                                            <select name="urgency" class="form-select">
                                                <option value="low">Low</option>
                                                <option value="medium" selected>Medium</option>
                                                <option value="high">High</option>
                                                <option value="critical">Critical</option>
                                            </select>
                                        </div>
                                    </div>

                                    <label class="form-label mt-2">Description</label>
                                    <textarea name="description" rows="3" class="form-control"></textarea>
                                </div>
                                <div class="card-footer text-end">
                                    <button class="btn btn-primary">Send request</button>
                                </div>
                            </form>
                        </div>

                        
                        <div class="tab-pane" id="tab-po">
                            <form method="POST" action="<?php echo e(route('owner.workshop.purchase-orders.store')); ?>">
                                <?php echo csrf_field(); ?>
                                <div class="card-body">
                                    <div class="mb-2 text-secondary small">
                                        Creates the supplier purchase order. <?php echo e(($procurement['po_approval_required'] ?? false) ? 'It will wait for approval before use.' : 'It is approved automatically unless you enable PO approval in settings.'); ?>

                                    </div>

                                    <label class="form-label">Workshop request</label>
                                    <select name="workshop_request_id" class="form-select mb-2">
                                        <option value="">No request link</option>
                                        <?php $__currentLoopData = $requests->whereIn('status', ['approved','purchasing']); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $request): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($request->id); ?>"><?php echo e($request->request_number); ?> · <?php echo e($request->vehicle?->registration_number); ?></option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>

                                    <label class="form-label">Saved supplier</label>
                                    <select name="workshop_supplier_id" class="form-select mb-2" data-supplier-select>
                                        <option value="">New supplier</option>
                                        <?php $__currentLoopData = $suppliers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $supplier): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($supplier->id); ?>"
                                                data-name="<?php echo e($supplier->name); ?>"
                                                data-contact="<?php echo e($supplier->contact ?: $supplier->phone); ?>"
                                                data-address="<?php echo e($supplier->address); ?>">
                                                <?php echo e($supplier->name); ?> <?php if($supplier->contact): ?> · <?php echo e($supplier->contact); ?> <?php endif; ?>
                                            </option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>

                                    <label class="form-label required">Supplier</label>
                                    <input name="supplier_name" class="form-control mb-2" placeholder="Supplier name" required data-supplier-name>

                                    <label class="form-label">Supplier contact</label>
                                    <input name="supplier_contact" class="form-control mb-2" placeholder="Phone or email" data-supplier-contact>

                                    <label class="form-label">Supplier address</label>
                                    <input name="supplier_address" class="form-control mb-2" data-supplier-address>

                                    <label class="form-label">Expected delivery</label>
                                    <input type="date" name="expected_delivery_date" class="form-control mb-2">

                                    <?php if($workshopUsesOperationLocation): ?>
                                        <label class="form-label">Operation location</label>
                                        <select name="operation_location" class="form-select mb-2">
                                            <?php $__currentLoopData = $operationLocations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $location): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <option value="<?php echo e($location); ?>" <?php if($defaultOperationLocation === $location): echo 'selected'; endif; ?>><?php echo e($location); ?></option>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </select>
                                    <?php endif; ?>

                                    <div data-po-lines>
                                        <div class="border rounded p-2 mb-2" data-po-line>
                                            <div class="d-flex align-items-center justify-content-between gap-2">
                                                <div class="subheader mb-2">Line item</div>
                                                <button type="button" class="btn btn-sm btn-ghost-danger d-none" data-remove-po-line>Remove</button>
                                            </div>
                                            <label class="form-label">Part from catalog</label>
                                            <select name="items[0][spare_part_id]" class="form-select mb-2" data-po-field="spare_part_id">
                                                <option value="">Custom item</option>
                                                <?php $__currentLoopData = $allParts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $part): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <option value="<?php echo e($part->id); ?>"><?php echo e($part->part_number); ?> · <?php echo e($part->name); ?></option>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </select>

                                            <label class="form-label">Custom item name</label>
                                            <input name="items[0][item_name]" class="form-control mb-2" placeholder="Use if item is not in catalog" data-po-field="item_name">

                                            <div class="row g-2 mb-2">
                                                <div class="col-6">
                                                    <label class="form-label">Custom part no.</label>
                                                    <input name="items[0][part_number]" class="form-control" placeholder="Auto if blank" data-po-field="part_number">
                                                </div>
                                                <div class="col-6">
                                                    <label class="form-label">Category</label>
                                                    <select name="items[0][category]" class="form-select" data-po-field="category">
                                                        <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                            <option value="<?php echo e($category); ?>" <?php if($category === 'other'): echo 'selected'; endif; ?>><?php echo e(ucwords(str_replace('_',' ',$category))); ?></option>
                                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="row g-2">
                                                <div class="col-6">
                                                    <label class="form-label required">Qty</label>
                                                    <input type="number" min="1" name="items[0][quantity_ordered]" value="1" class="form-control" required data-po-field="quantity_ordered">
                                                </div>
                                                <div class="col-6">
                                                    <label class="form-label required">Unit price</label>
                                                    <input type="number" step="0.01" min="0" name="items[0][unit_cost]" value="0" class="form-control" required data-po-field="unit_cost">
                                                </div>
                                            </div>

                                            <label class="form-label mt-2">Line notes</label>
                                            <input name="items[0][notes]" class="form-control" data-po-field="notes">
                                        </div>
                                    </div>
                                    <button type="button" class="btn btn-outline-primary w-100 mb-2" data-add-po-line>Add another item</button>

                                    <label class="form-label">Tax / VAT rate (%)</label>
                                    <input type="number" step="0.01" min="0" max="100" name="tax_rate" value="<?php echo e(auth()->user()->tenant?->settings['finance']['tax_rate'] ?? 0); ?>" class="form-control mb-2">
                                    <div class="form-hint mb-2">Example: subtotal 5,000 with 18% tax becomes 5,900 total.</div>

                                    <label class="form-label">Terms</label>
                                    <textarea name="terms" rows="2" class="form-control mb-2" placeholder="Payment terms, delivery instruction"></textarea>

                                    <label class="form-label">Internal notes</label>
                                    <textarea name="notes" rows="2" class="form-control"></textarea>
                                </div>
                                <div class="card-footer text-end">
                                    <button class="btn btn-primary">Create PO request</button>
                                </div>
                            </form>
                        </div>

                        
                        <div class="tab-pane" id="tab-newpart">
                            <form method="POST" action="<?php echo e(route('owner.workshop.parts.store')); ?>">
                                <?php echo csrf_field(); ?>
                                <div class="card-body">
                                    <div class="mb-2 text-secondary small">Creates a new catalog entry. Use Purchase to add stock afterward.</div>

                                    <label class="form-label required">Part number</label>
                                    <input name="part_number" class="form-control mb-2" value="<?php echo e(old('part_number')); ?>" required>

                                    <label class="form-label required">Name</label>
                                    <input name="name" class="form-control mb-2" value="<?php echo e(old('name')); ?>" required>

                                    <div class="row g-2">
                                        <div class="col-6">
                                            <label class="form-label required">Category</label>
                                            <select name="category" class="form-select">
                                                <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <option value="<?php echo e($category); ?>" <?php if(old('category')===$category): echo 'selected'; endif; ?>><?php echo e(ucwords(str_replace('_',' ',$category))); ?></option>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </select>
                                        </div>
                                        <div class="col-6">
                                            <label class="form-label">Brand</label>
                                            <input name="brand" class="form-control" value="<?php echo e(old('brand')); ?>">
                                        </div>
                                    </div>

                                    <label class="form-label mt-2">Compatible vehicles</label>
                                    <input name="compatible_vehicles" class="form-control mb-2" placeholder="Scania R500, Actros" value="<?php echo e(old('compatible_vehicles')); ?>">

                                    <div class="row g-2">
                                        <div class="col-6">
                                            <label class="form-label required">Opening stock</label>
                                            <input type="number" min="0" name="current_stock" class="form-control" value="<?php echo e(old('current_stock', 0)); ?>" required>
                                        </div>
                                        <div class="col-6">
                                            <label class="form-label required">Reorder level</label>
                                            <input type="number" min="0" name="reorder_level" class="form-control" value="<?php echo e(old('reorder_level', 5)); ?>" required>
                                        </div>
                                    </div>

                                    <label class="form-label mt-2">Unit cost</label>
                                    <input type="number" step="0.01" min="0" name="unit_cost" class="form-control mb-2" value="<?php echo e(old('unit_cost', 0)); ?>">

                                    <label class="form-label">Supplier</label>
                                    <input name="supplier_name" class="form-control mb-2" value="<?php echo e(old('supplier_name')); ?>">

                                    <label class="form-label">Supplier contact</label>
                                    <input name="supplier_contact" class="form-control" value="<?php echo e(old('supplier_contact')); ?>">
                                </div>
                                <div class="card-footer text-end">
                                    <button class="btn btn-primary">Save part</button>
                                </div>
                            </form>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>



<div class="offcanvas offcanvas-end d-lg-none" tabindex="-1" id="actionPanel">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title">Take an action</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body p-0">
        
        <div class="p-3 text-secondary">Use the Request / PO / Install / New part tabs below the requests list.</div>
    </div>
</div>

<?php $__env->startPush('page-scripts'); ?>
<script>
    function openWorkshopTab(target) {
        if (!target) return;
        var tabLink = document.querySelector('a[data-bs-toggle="tab"][href="' + target + '"]');
        if (!tabLink || typeof bootstrap === 'undefined') return;

        bootstrap.Tab.getOrCreateInstance(tabLink).show();
    }

    if (window.location.hash && window.location.hash.indexOf('#workbench-') === 0) {
        openWorkshopTab(window.location.hash);
    }

    document.querySelectorAll('[data-workshop-tab]').forEach(function (link) {
        link.addEventListener('click', function () {
            var target = link.getAttribute('data-workshop-tab');
            openWorkshopTab(target);
            if (target) {
                history.replaceState(null, '', target);
            }
        });
    });

    // Pre-fill the PO tab's part dropdown when "Order" is clicked on a low-stock row.
    document.querySelectorAll('[data-prefill-part]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var partId = btn.getAttribute('data-prefill-part');
            openWorkshopTab('#workbench-po');
            var purchaseTabLink = document.querySelector('a[href="#tab-po"]');
            if (purchaseTabLink) bootstrap.Tab.getOrCreateInstance(purchaseTabLink).show();
            var select = document.querySelector('#tab-po select[data-po-field="spare_part_id"]');
            if (select) select.value = partId;
        });
    });

    var poLines = document.querySelector('[data-po-lines]');
    var addPoLine = document.querySelector('[data-add-po-line]');
    var supplierSelect = document.querySelector('[data-supplier-select]');

    if (supplierSelect) {
        supplierSelect.addEventListener('change', function () {
            var selected = supplierSelect.selectedOptions[0];
            document.querySelector('[data-supplier-name]').value = selected?.dataset.name || '';
            document.querySelector('[data-supplier-contact]').value = selected?.dataset.contact || '';
            document.querySelector('[data-supplier-address]').value = selected?.dataset.address || '';
        });
    }

    function refreshPoLineNames() {
        if (!poLines) return;
        poLines.querySelectorAll('[data-po-line]').forEach(function (line, index) {
            line.querySelectorAll('[data-po-field]').forEach(function (field) {
                field.name = 'items[' + index + '][' + field.getAttribute('data-po-field') + ']';
            });
            var removeButton = line.querySelector('[data-remove-po-line]');
            if (removeButton) removeButton.classList.toggle('d-none', index === 0);
        });
    }

    if (poLines && addPoLine) {
        addPoLine.addEventListener('click', function () {
            var firstLine = poLines.querySelector('[data-po-line]');
            var clone = firstLine.cloneNode(true);
            clone.querySelectorAll('input').forEach(function (input) {
                input.value = input.type === 'number' ? (input.getAttribute('data-po-field') === 'quantity_ordered' ? '1' : '0') : '';
            });
            clone.querySelectorAll('select').forEach(function (select) {
                select.selectedIndex = 0;
                if (select.getAttribute('data-po-field') === 'category') {
                    select.value = 'other';
                }
            });
            clone.querySelector('[data-remove-po-line]')?.addEventListener('click', function () {
                clone.remove();
                refreshPoLineNames();
            });
            poLines.appendChild(clone);
            refreshPoLineNames();
        });

        poLines.querySelectorAll('[data-remove-po-line]').forEach(function (button) {
            button.addEventListener('click', function () {
                button.closest('[data-po-line]')?.remove();
                refreshPoLineNames();
            });
        });

        refreshPoLineNames();
    }
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.tabler', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\busflow\resources\views\company\owner\workshop\index.blade.php ENDPATH**/ ?>