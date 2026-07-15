<?php $__env->startSection('title', 'Maintenance Work Order'); ?>

<?php $__env->startSection('content'); ?>
<?php
    $statusTone = match($maintenance->status) {
        'completed' => 'success',
        'in_progress' => 'warning',
        'cancelled' => 'secondary',
        default => 'blue',
    };

    $totalWorkshopCost = $relatedTotals['workshop_cost'] ?? 0;
    $totalPartCost = $relatedTotals['parts_cost'] ?? 0;
    $totalExpenseCost = $relatedTotals['expenses'] ?? 0;
    $totalLabourCost = $relatedTotals['labour'] ?? 0;
    $isClosed = in_array($maintenance->status, ['completed', 'cancelled'], true);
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

<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">
                    <a href="<?php echo e(route('owner.maintenance.index')); ?>">Maintenance</a>
                    <span class="mx-1">/</span>
                    <?php echo e($maintenance->vehicle?->registration_number ?? 'Vehicle removed'); ?>

                </div>
                <h2 class="page-title"><?php echo e($maintenance->job_card_number ?? 'Job card pending'); ?></h2>
                <div class="text-secondary">Work order, workshop activity, parts, expenses and completion in one place.</div>
            </div>
            <div class="col-auto ms-auto">
                <div class="btn-list">
                    <a href="<?php echo e(route('owner.maintenance.index')); ?>" class="btn">Back</a>
                    <a href="<?php echo e(route('owner.maintenance.print', ['maintenance' => $maintenance, 'mode' => 'blank'])); ?>" target="_blank" class="btn">
                        <i class="ti ti-printer me-1"></i> Blank checklist
                    </a>
                    <a href="<?php echo e(route('owner.maintenance.print', ['maintenance' => $maintenance, 'mode' => 'completed'])); ?>" target="_blank" class="btn">
                        <i class="ti ti-file-check me-1"></i> Completed job card
                    </a>
                    <?php if (! ($isClosed)): ?>
                        <button class="btn btn-primary" type="button" data-bs-toggle="offcanvas" data-bs-target="#jobCardActions">
                            <i class="ti ti-plus me-1"></i> Job card action
                        </button>
                    <?php endif; ?>

                    <?php if($maintenance->status === 'scheduled'): ?>
                        <form method="POST" action="<?php echo e(route('owner.maintenance.start', $maintenance)); ?>">
                            <?php echo csrf_field(); ?>
                            <button class="btn btn-warning">Move to maintenance</button>
                        </form>
                    <?php endif; ?>

                    <?php if($maintenance->canBeDeleted()): ?>
                        <form method="POST" action="<?php echo e(route('owner.maintenance.destroy', $maintenance)); ?>" onsubmit="return confirm('Delete this scheduled maintenance work order?')">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button class="btn btn-outline-danger">Delete</button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        <?php if(session('success')): ?>
            <div class="alert alert-success"><?php echo e(session('success')); ?></div>
        <?php endif; ?>

        <?php if($errors->any()): ?>
            <div class="alert alert-danger"><?php echo e($errors->first()); ?></div>
        <?php endif; ?>

        <?php if (! ($isClosed)): ?>
            <div class="card mb-3 d-print-none">
                <div class="card-body">
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <div class="me-auto">
                            <div class="subheader">Quick actions</div>
                            <div class="text-secondary">Keep the job card as the main workspace. Vehicle stays operational until work is started or a critical lockout applies.</div>
                        </div>
                        <?php $__currentLoopData = [
                            'defect' => ['Add defect', 'ti ti-alert-triangle'],
                            'request-part' => ['Request part', 'ti ti-package-import'],
                            'use-part' => ['Use stock part', 'ti ti-tool'],
                            'labour' => ['Add labour', 'ti ti-clock-hour-4'],
                            'expense' => ['Add expense', 'ti ti-receipt'],
                        ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $target => [$label, $icon]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <button class="btn" type="button" data-bs-toggle="offcanvas" data-bs-target="#jobCardActions" data-job-card-tab="<?php echo e($target); ?>">
                                <i class="<?php echo e($icon); ?> me-1"></i> <?php echo e($label); ?>

                            </button>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <div class="row row-cards">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Work order details</h3>
                        <span class="badge bg-<?php echo e($statusTone); ?>-lt ms-auto"><?php echo e(ucwords(str_replace('_', ' ', $maintenance->status))); ?></span>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-3">
                                <div class="subheader">Vehicle</div>
                                <a href="<?php echo e(route('owner.vehicles.show', $maintenance->vehicle)); ?>" class="fw-semibold"><?php echo e($maintenance->vehicle?->registration_number ?? 'Vehicle removed'); ?></a>
                            </div>
                            <div class="col-md-3">
                                <div class="subheader">Service type</div>
                                <?php echo e(ucwords(str_replace('_', ' ', $maintenance->service_type))); ?>

                            </div>
                            <div class="col-md-3">
                                <div class="subheader">Job card</div>
                                <?php echo e($maintenance->job_card_number ?? 'Not generated'); ?>

                            </div>
                            <div class="col-md-3">
                                <div class="subheader">Priority</div>
                                <?php echo e(ucfirst($maintenance->priority)); ?>

                            </div>
                            <?php if($workshopUsesOperationLocation): ?>
                                <div class="col-md-3">
                                    <div class="subheader">Operation location</div>
                                    <?php echo e($maintenance->operation_location ?: 'Not set'); ?>

                                </div>
                            <?php endif; ?>
                            <div class="col-md-3">
                                <div class="subheader">Scheduled</div>
                                <?php echo e($maintenance->scheduled_at?->format('d M Y H:i') ?? 'Not set'); ?>

                            </div>
                            <div class="col-md-3">
                                <div class="subheader">Expected finish</div>
                                <?php echo e($maintenance->expected_finish_at?->format('d M Y H:i') ?? 'Not set'); ?>

                            </div>
                            <div class="col-md-3">
                                <div class="subheader">Mechanic</div>
                                <?php echo e($maintenance->mechanic?->name ?? 'Unassigned'); ?>

                            </div>
                            <div class="col-md-3">
                                <div class="subheader">Estimated cost</div>
                                <?php echo e(number_format((float) $maintenance->estimated_cost, 2)); ?>

                            </div>
                            <div class="col-md-3">
                                <div class="subheader">Workshop cost</div>
                                <?php echo e(number_format((float) $totalWorkshopCost, 2)); ?>

                            </div>
                            <div class="col-md-3">
                                <div class="subheader">Labour cost</div>
                                <?php echo e(number_format((float) ($maintenance->labor_cost ?: $totalLabourCost), 2)); ?>

                            </div>
                            <div class="col-md-3">
                                <div class="subheader">Parts cost</div>
                                <?php echo e(number_format((float) ($maintenance->parts_cost ?: $totalPartCost), 2)); ?>

                            </div>
                            <div class="col-md-3">
                                <div class="subheader">Expenses</div>
                                <?php echo e(number_format((float) $totalExpenseCost, 2)); ?>

                            </div>
                        </div>

                        <hr>

                        <div class="subheader mb-1">Work requested</div>
                        <div class="text-secondary"><?php echo e($maintenance->work_requested ?: 'No work request details entered.'); ?></div>

                        <?php if($maintenance->work_performed): ?>
                            <hr>
                            <div class="subheader mb-1">Work performed</div>
                            <div class="text-secondary"><?php echo e($maintenance->work_performed); ?></div>
                        <?php endif; ?>

                        <?php if($maintenance->notes): ?>
                            <hr>
                            <div class="subheader mb-1">Notes</div>
                            <div class="text-secondary" style="white-space: pre-line"><?php echo e($maintenance->notes); ?></div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="card mt-3">
                    <div class="card-header">
                        <h3 class="card-title">Service & maintenance inspection</h3>
                        <?php if($maintenance->latestInspection): ?>
                            <span class="badge bg-success-lt ms-auto">Last checked <?php echo e($maintenance->latestInspection->submitted_at?->format('d M H:i')); ?></span>
                        <?php else: ?>
                            <span class="badge bg-warning-lt ms-auto">Not inspected</span>
                        <?php endif; ?>
                    </div>
                    <form method="POST" action="<?php echo e(route('owner.maintenance.inspection.store', $maintenance)); ?>">
                        <?php echo csrf_field(); ?>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label">Current odometer</label>
                                    <input type="number" step="0.01" min="0" name="odometer_km" class="form-control" value="<?php echo e(old('odometer_km', $maintenance->latestInspection?->odometer_km)); ?>" <?php if($isClosed): echo 'disabled'; endif; ?>>
                                </div>
                                <div class="col-md-8">
                                    <label class="form-label">Remarks</label>
                                    <input name="remarks" class="form-control" value="<?php echo e(old('remarks', $maintenance->latestInspection?->remarks)); ?>" placeholder="General inspection remarks" <?php if($isClosed): echo 'disabled'; endif; ?>>
                                </div>

                                <?php $__currentLoopData = $inspectionItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php $value = old('checklist.'.$key, data_get($maintenance->latestInspection?->checklist, $key, 'ok')); ?>
                                    <div class="col-md-6 col-xl-4">
                                        <div class="border rounded p-2 h-100">
                                            <div class="fw-semibold mb-2"><?php echo e($label); ?></div>
                                            <div class="btn-group w-100" role="group">
                                                <?php $__currentLoopData = ['ok' => 'OK', 'repair' => 'Repair', 'critical' => 'Critical', 'na' => 'N/A']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status => $statusLabel): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <input type="radio" class="btn-check" name="checklist[<?php echo e($key); ?>]" id="check-<?php echo e($key); ?>-<?php echo e($status); ?>" value="<?php echo e($status); ?>" <?php if($value === $status): echo 'checked'; endif; ?> <?php if($isClosed): echo 'disabled'; endif; ?>>
                                                    <label class="btn btn-sm" for="check-<?php echo e($key); ?>-<?php echo e($status); ?>"><?php echo e($statusLabel); ?></label>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        </div>
                        <?php if (! ($isClosed)): ?>
                            <div class="card-footer">
                                <button class="btn btn-primary">Save inspection</button>
                            </div>
                        <?php endif; ?>
                    </form>
                </div>

                <div class="card mt-3">
                    <div class="card-header">
                        <h3 class="card-title">Defects found</h3>
                        <span class="badge bg-red-lt ms-auto"><?php echo e($maintenance->defects_count); ?> total</span>
                    </div>
                    <div class="table-responsive">
                        <table class="table card-table table-vcenter">
                            <thead><tr><th>Defect</th><th>Severity</th><th>Action</th><th>Status</th><th class="w-1"></th></tr></thead>
                            <tbody>
                                <?php $__empty_1 = true; $__currentLoopData = $defects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $defect): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <tr>
                                        <td>
                                            <div class="fw-semibold"><?php echo e($defect->component); ?></div>
                                            <div class="text-secondary"><?php echo e($defect->category); ?> · <?php echo e(\Illuminate\Support\Str::limit($defect->problem, 90)); ?></div>
                                            <?php if($defect->photo_path): ?>
                                                <a href="<?php echo e(asset('storage/'.$defect->photo_path)); ?>" target="_blank" class="small">View photo</a>
                                            <?php endif; ?>
                                        </td>
                                        <td><span class="badge bg-<?php echo e($defect->severity === 'critical' ? 'danger' : ($defect->severity === 'high' ? 'orange' : 'warning')); ?>-lt"><?php echo e(ucfirst($defect->severity)); ?></span></td>
                                        <td><?php echo e(ucfirst($defect->action_required)); ?></td>
                                        <td><span class="badge bg-<?php echo e($defect->status === 'resolved' ? 'success' : 'warning'); ?>-lt"><?php echo e(ucfirst($defect->status)); ?></span></td>
                                        <td>
                                            <?php if($defect->status === 'open' && ! $isClosed): ?>
                                                <form method="POST" action="<?php echo e(route('owner.maintenance.defects.resolve', [$maintenance, $defect])); ?>">
                                                    <?php echo csrf_field(); ?>
                                                    <button class="btn btn-sm">Resolve</button>
                                                </form>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <tr><td colspan="5" class="text-center text-secondary py-4">No defects recorded yet.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="card mt-3">
                    <div class="card-header">
                        <h3 class="card-title">Labour</h3>
                        <span class="badge bg-purple-lt ms-auto"><?php echo e($maintenance->labour_logs_count); ?> entries</span>
                    </div>
                    <div class="table-responsive">
                        <table class="table card-table table-vcenter">
                            <thead><tr><th>Mechanic</th><th>Time</th><th>Hours</th><th>Cost</th></tr></thead>
                            <tbody>
                                <?php $__empty_1 = true; $__currentLoopData = $labourLogs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $labour): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <tr>
                                        <td><?php echo e($labour->mechanic?->name ?? 'Unassigned'); ?><div class="text-secondary"><?php echo e($labour->notes); ?></div></td>
                                        <td><?php echo e($labour->started_at?->format('d M H:i')); ?> <?php if($labour->ended_at): ?> - <?php echo e($labour->ended_at->format('H:i')); ?> <?php endif; ?></td>
                                        <td><?php echo e(number_format((float) $labour->hours, 2)); ?></td>
                                        <td><?php echo e(number_format((float) $labour->total_cost, 2)); ?></td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <tr><td colspan="4" class="text-center text-secondary py-4">No labour has been recorded yet.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="card mt-3">
                    <div class="card-header">
                        <h3 class="card-title">Related workshop work</h3>
                        <span class="badge bg-blue-lt ms-auto"><?php echo e($maintenance->workshop_requests_count); ?> total</span>
                    </div>
                    <div class="table-responsive">
                        <table class="table card-table table-vcenter">
                            <thead>
                                <tr>
                                    <th>Request</th>
                                    <th>Urgency</th>
                                    <th>Status</th>
                                    <th>Parts</th>
                                    <th>Cost</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__empty_1 = true; $__currentLoopData = $relatedWorkshopRequests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $request): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <tr>
                                        <td>
                                            <div class="fw-semibold"><?php echo e($request->request_number); ?></div>
                                            <div class="text-secondary"><?php echo e(\Illuminate\Support\Str::limit($request->description, 80)); ?></div>
                                        </td>
                                        <td><?php echo e(ucfirst($request->urgency)); ?></td>
                                        <td><span class="badge bg-blue-lt"><?php echo e(ucwords(str_replace('_', ' ', $request->status))); ?></span></td>
                                        <td><?php echo e($request->items->count()); ?></td>
                                        <td><?php echo e(number_format((float) $request->total_cost, 2)); ?></td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <tr><td colspan="5" class="text-center text-secondary py-4">No workshop request has been linked yet.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="card-footer">
                        <div class="d-flex align-items-center justify-content-between gap-2">
                            <div class="text-secondary">Showing latest <?php echo e($relatedWorkshopRequests->count()); ?> records.</div>
                            <a href="<?php echo e(route('owner.workshop.index')); ?>" class="btn">Open workshop and parts</a>
                        </div>
                    </div>
                </div>

                <div class="card mt-3">
                    <div class="card-header">
                        <h3 class="card-title">Parts and asset activity</h3>
                        <span class="badge bg-indigo-lt ms-auto"><?php echo e($maintenance->part_movements_count); ?> total</span>
                    </div>
                    <div class="table-responsive">
                        <table class="table card-table table-vcenter">
                            <thead>
                                <tr>
                                    <th>Item</th>
                                    <th>Activity</th>
                                    <th>Qty</th>
                                    <th>Cost</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__empty_1 = true; $__currentLoopData = $relatedPartMovements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $movement): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <tr>
                                        <td><?php echo e($movement->part?->name ?? 'Part removed'); ?></td>
                                        <td><?php echo e(ucwords(str_replace('_', ' ', $movement->movement_type))); ?></td>
                                        <td><?php echo e(number_format((float) $movement->quantity)); ?></td>
                                        <td><?php echo e(number_format((float) $movement->total_cost, 2)); ?></td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <tr><td colspan="4" class="text-center text-secondary py-4">No spare parts linked yet.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="card-footer text-secondary">
                        Showing latest <?php echo e($relatedPartMovements->count()); ?> movements. Use Workshop for full stock and movement history.
                    </div>
                </div>

                <div class="card mt-3">
                    <div class="card-header">
                        <h3 class="card-title">Maintenance expenses</h3>
                        <span class="badge bg-green-lt ms-auto"><?php echo e($maintenance->expenses_count); ?> total</span>
                    </div>
                    <div class="table-responsive">
                        <table class="table card-table table-vcenter">
                            <thead>
                                <tr>
                                    <th>Expense</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                    <th class="text-end">Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__empty_1 = true; $__currentLoopData = $relatedExpenses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $expense): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <tr>
                                        <td>
                                            <a href="<?php echo e(route('owner.expenses.show', $expense)); ?>" class="fw-semibold"><?php echo e(ucwords(str_replace('_', ' ', $expense->category))); ?></a>
                                            <div class="text-secondary"><?php echo e(\Illuminate\Support\Str::limit($expense->description, 80)); ?></div>
                                        </td>
                                        <td><span class="badge bg-<?php echo e($expense->status === 'approved' ? 'success' : 'warning'); ?>-lt"><?php echo e(ucwords(str_replace('_', ' ', $expense->status))); ?></span></td>
                                        <td><?php echo e($expense->expense_date?->format('d M Y') ?? $expense->created_at?->format('d M Y')); ?></td>
                                        <td class="text-end"><?php echo e($expense->currency); ?> <?php echo e(number_format((float) $expense->amount, 2)); ?></td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <tr><td colspan="4" class="text-center text-secondary py-4">No expense has been posted for this work order yet.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="card-footer">
                        <div class="d-flex align-items-center justify-content-between gap-2">
                            <div class="text-secondary">Showing latest <?php echo e($relatedExpenses->count()); ?> expenses.</div>
                            <a href="<?php echo e(route('owner.expenses.index', ['maintenance_log_id' => $maintenance->id])); ?>" class="btn">Open expenses</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card mb-3">
                    <div class="card-header">
                        <h3 class="card-title">Job card names</h3>
                    </div>
                    <form method="POST" action="<?php echo e(route('owner.maintenance.job-card-names.update', $maintenance)); ?>">
                        <?php echo csrf_field(); ?>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label">Driver</label>
                                <input name="driver_name" class="form-control" value="<?php echo e(old('driver_name', $maintenance->driver_name ?: $maintenance->vehicle?->currentDriver?->driver?->name)); ?>" placeholder="Driver name">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Mechanic</label>
                                <input name="mechanic_name" class="form-control" value="<?php echo e(old('mechanic_name', $maintenance->mechanic_name ?: $maintenance->mechanic?->name)); ?>" placeholder="Mechanic name">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Foreman</label>
                                <input name="foreman_name" class="form-control" value="<?php echo e(old('foreman_name', $maintenance->foreman_name)); ?>" placeholder="Foreman name">
                            </div>
                            <div>
                                <label class="form-label">Workshop manager</label>
                                <input name="manager_name" class="form-control" value="<?php echo e(old('manager_name', $maintenance->manager_name)); ?>" placeholder="Manager name">
                            </div>
                        </div>
                        <div class="card-footer">
                            <button class="btn w-100">Save names</button>
                        </div>
                    </form>
                </div>

                <div class="card mb-3">
                    <div class="card-header">
                        <h3 class="card-title">Approvals</h3>
                    </div>
                    <div class="list-group list-group-flush">
                        <?php $__currentLoopData = ['driver' => 'Driver', 'mechanic' => 'Mechanic', 'foreman' => 'Foreman', 'manager' => 'Workshop manager']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stage => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php $approval = data_get($maintenance->approvals, $stage); ?>
                            <div class="list-group-item">
                                <div class="d-flex align-items-center justify-content-between gap-2">
                                    <div>
                                        <div class="fw-semibold"><?php echo e($label); ?></div>
                                        <div class="text-secondary small">
                                            <?php if($approval): ?>
                                                <?php echo e($approval['name'] ?? 'Approved'); ?> · <?php echo e(\Carbon\Carbon::parse($approval['approved_at'])->format('d M Y H:i')); ?>

                                            <?php else: ?>
                                                Waiting for sign-off
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <?php if(! $approval && ! $isClosed): ?>
                                        <form method="POST" action="<?php echo e(route('owner.maintenance.approve', $maintenance)); ?>">
                                            <?php echo csrf_field(); ?>
                                            <input type="hidden" name="stage" value="<?php echo e($stage); ?>">
                                            <button class="btn btn-sm">Sign</button>
                                        </form>
                                    <?php else: ?>
                                        <span class="badge bg-<?php echo e($approval ? 'success' : 'secondary'); ?>-lt"><?php echo e($approval ? 'Signed' : 'Pending'); ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>

                <?php if($maintenance->canBeCancelled()): ?>
                    <div class="card mb-3">
                        <div class="card-header">
                            <h3 class="card-title">Cancel work order</h3>
                        </div>
                        <form method="POST" action="<?php echo e(route('owner.maintenance.cancel', $maintenance)); ?>">
                            <?php echo csrf_field(); ?>
                            <div class="card-body">
                                <label class="form-label">Reason</label>
                                <textarea name="reason" rows="3" class="form-control" placeholder="Optional cancellation note"></textarea>
                                <div class="form-hint">Use cancel when the work order already has related history or should remain in records.</div>
                            </div>
                            <div class="card-footer">
                                <button class="btn btn-outline-danger w-100">Cancel work order</button>
                            </div>
                        </form>
                    </div>
                <?php endif; ?>

                <?php if(! in_array($maintenance->status, ['completed', 'cancelled'], true)): ?>
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Complete maintenance</h3>
                        </div>
                        <form method="POST" action="<?php echo e(route('owner.maintenance.complete', $maintenance)); ?>">
                            <?php echo csrf_field(); ?>
                            <div class="card-body">
                                <label class="form-label required">Service odometer</label>
                                <input type="number" step=".01" min="0" name="odometer_at_service" value="<?php echo e(old('odometer_at_service', $maintenance->vehicle?->current_odometer_km)); ?>" class="form-control mb-3" required>

                                <label class="form-label required">Labor cost</label>
                                <input type="number" step=".01" min="0" name="labor_cost" value="<?php echo e(old('labor_cost', $totalLabourCost)); ?>" class="form-control mb-3" required>

                                <label class="form-label required">Parts cost</label>
                                <input type="number" step=".01" min="0" name="parts_cost" value="<?php echo e(old('parts_cost', $totalPartCost)); ?>" class="form-control mb-3" required>

                                <label class="form-label">Parts replaced</label>
                                <input name="parts_replaced" value="<?php echo e(old('parts_replaced')); ?>" class="form-control mb-3" placeholder="Oil filter, brake pads">

                                <label class="form-label required">Work performed</label>
                                <textarea name="work_performed" class="form-control mb-3" rows="4" required><?php echo e(old('work_performed')); ?></textarea>

                                <label class="form-label">Final notes</label>
                                <textarea name="notes" class="form-control" rows="3"><?php echo e(old('notes')); ?></textarea>
                            </div>
                            <div class="card-footer">
                                <button class="btn btn-success w-100">Complete and unlock vehicle</button>
                            </div>
                        </form>
                    </div>
                <?php else: ?>
                    <div class="card">
                        <div class="card-body">
                            <div class="subheader">Final status</div>
                            <div class="h3 mb-1"><?php echo e(ucwords(str_replace('_', ' ', $maintenance->status))); ?></div>
                            <div class="text-secondary">This work order is no longer editable as an active maintenance job.</div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php if (! ($isClosed)): ?>
    <div class="offcanvas offcanvas-end" tabindex="-1" id="jobCardActions" style="width:min(560px, 100vw);">
        <div class="offcanvas-header border-bottom">
            <div>
                <div class="subheader">Job card workspace</div>
                <h2 class="offcanvas-title"><?php echo e($maintenance->job_card_number); ?></h2>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body p-0">
            <ul class="nav nav-tabs px-3 pt-3" role="tablist">
                <li class="nav-item"><a href="#job-tab-defect" class="nav-link active" data-bs-toggle="tab" data-job-tab-link="defect">Defect</a></li>
                <li class="nav-item"><a href="#job-tab-request-part" class="nav-link" data-bs-toggle="tab" data-job-tab-link="request-part">Request part</a></li>
                <li class="nav-item"><a href="#job-tab-use-part" class="nav-link" data-bs-toggle="tab" data-job-tab-link="use-part">Use part</a></li>
                <li class="nav-item"><a href="#job-tab-labour" class="nav-link" data-bs-toggle="tab" data-job-tab-link="labour">Labour</a></li>
                <li class="nav-item"><a href="#job-tab-expense" class="nav-link" data-bs-toggle="tab" data-job-tab-link="expense">Expense</a></li>
            </ul>

            <div class="tab-content">
                <div class="tab-pane active show" id="job-tab-defect">
                    <form method="POST" action="<?php echo e(route('owner.maintenance.defects.store', $maintenance)); ?>" enctype="multipart/form-data">
                        <?php echo csrf_field(); ?>
                        <div class="p-3">
                            <div class="mb-3">
                                <label class="form-label required">Category</label>
                                <input name="category" class="form-control" placeholder="Lighting, brakes, body, engine" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label required">Component</label>
                                <input name="component" class="form-control" placeholder="RHS tail lamp" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label required">Problem</label>
                                <textarea name="problem" rows="3" class="form-control" placeholder="Describe what was found" required></textarea>
                            </div>
                            <div class="row g-2">
                                <div class="col-6">
                                    <label class="form-label">Severity</label>
                                    <select name="severity" class="form-select">
                                        <option value="medium">Medium</option>
                                        <option value="low">Low</option>
                                        <option value="high">High</option>
                                        <option value="critical">Critical</option>
                                    </select>
                                </div>
                                <div class="col-6">
                                    <label class="form-label">Action</label>
                                    <select name="action_required" class="form-select">
                                        <option value="repair">Repair</option>
                                        <option value="replace">Replace</option>
                                        <option value="monitor">Monitor</option>
                                    </select>
                                </div>
                            </div>
                            <div class="mt-3">
                                <label class="form-label">Photo</label>
                                <input type="file" name="photo" class="form-control" accept="image/*">
                            </div>
                        </div>
                        <div class="p-3 border-top text-end"><button class="btn btn-primary">Add defect</button></div>
                    </form>
                </div>

                <div class="tab-pane" id="job-tab-request-part">
                    <form method="POST" action="<?php echo e(route('owner.workshop.requests.store')); ?>">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="vehicle_id" value="<?php echo e($maintenance->vehicle_id); ?>">
                        <input type="hidden" name="maintenance_log_id" value="<?php echo e($maintenance->id); ?>">
                        <?php if($workshopUsesOperationLocation): ?>
                            <input type="hidden" name="operation_location" value="<?php echo e($maintenance->operation_location); ?>">
                        <?php endif; ?>
                        <div class="p-3">
                            <div class="alert alert-info">This creates a workshop part request linked to this job card.</div>
                            <div class="mb-3">
                                <label class="form-label required">Part</label>
                                <select name="spare_part_id" class="form-select" required>
                                    <option value="">Select part</option>
                                    <?php $__currentLoopData = $allParts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $part): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($part->id); ?>"><?php echo e($part->part_number); ?> · <?php echo e($part->name); ?> · available <?php echo e($part->available_stock); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                                <div class="form-hint">Showing first <?php echo e($allParts->count()); ?> active parts alphabetically. Use Workshop for advanced catalog filtering.</div>
                            </div>
                            <div class="row g-2">
                                <div class="col-6">
                                    <label class="form-label required">Qty</label>
                                    <input type="number" min="1" name="quantity_requested" value="1" class="form-control" required>
                                </div>
                                <div class="col-6">
                                    <label class="form-label">Urgency</label>
                                    <select name="urgency" class="form-select">
                                        <option value="low">Low</option>
                                        <option value="medium" selected>Medium</option>
                                        <option value="high">High</option>
                                        <option value="critical">Critical</option>
                                    </select>
                                </div>
                            </div>
                            <div class="mt-3">
                                <label class="form-label">Description</label>
                                <textarea name="description" rows="3" class="form-control" placeholder="Why this part is needed"></textarea>
                            </div>
                        </div>
                        <div class="p-3 border-top text-end"><button class="btn btn-primary">Send request</button></div>
                    </form>
                </div>

                <div class="tab-pane" id="job-tab-use-part">
                    <form method="POST" action="<?php echo e(route('owner.workshop.install')); ?>">
                        <?php echo csrf_field(); ?>
                        <?php if($workshopUsesOperationLocation): ?>
                            <input type="hidden" name="operation_location" value="<?php echo e($maintenance->operation_location); ?>">
                        <?php endif; ?>
                        <div class="p-3">
                            <div class="alert alert-info">Install only after the part request is approved or received. This keeps the job card, request, inventory and vehicle history linked.</div>
                            <div class="mb-3">
                                <label class="form-label required">Approved or received request item</label>
                                <select name="workshop_request_item_id" class="form-select" required>
                                    <option value="">Select request item</option>
                                    <?php $__currentLoopData = $openWorkshopRequests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $request): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <?php $__currentLoopData = $request->items->whereIn('status', ['approved', 'purchased']); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <?php ($installable = max(0, (int)($item->quantity_purchased ?: $item->quantity_approved) - (int)$item->quantity_installed)); ?>
                                            <?php if($installable > 0): ?>
                                                <option value="<?php echo e($item->id); ?>"><?php echo e($request->request_number); ?> · <?php echo e($item->part?->name); ?> · ready <?php echo e($installable); ?></option>
                                            <?php endif; ?>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                                <div class="form-hint">Pending, purchase-required and already installed items are hidden.</div>
                            </div>
                            <div class="row g-2">
                                <div class="col-6">
                                    <label class="form-label required">Quantity</label>
                                    <input type="number" min="1" name="quantity" value="1" class="form-control" required>
                                </div>
                                <div class="col-6">
                                    <label class="form-label">Odometer</label>
                                    <input type="number" step="0.01" min="0" name="installation_odometer" value="<?php echo e($maintenance->vehicle?->current_odometer_km); ?>" class="form-control">
                                </div>
                            </div>
                            <div class="mt-3">
                                <label class="form-label">Installed by</label>
                                <select name="installed_by" class="form-select">
                                    <option value="">Current user</option>
                                    <?php $__currentLoopData = $mechanics; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mechanic): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($mechanic->id); ?>"><?php echo e($mechanic->name); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>
                            <div class="mt-3">
                                <label class="form-label">Notes</label>
                                <textarea name="notes" rows="3" class="form-control"></textarea>
                            </div>
                        </div>
                        <div class="p-3 border-top text-end"><button class="btn btn-success">Install and deduct stock</button></div>
                    </form>
                </div>

                <div class="tab-pane" id="job-tab-labour">
                    <form method="POST" action="<?php echo e(route('owner.maintenance.labour.store', $maintenance)); ?>">
                        <?php echo csrf_field(); ?>
                        <div class="p-3">
                            <div class="mb-3">
                                <label class="form-label">Mechanic</label>
                                <select name="mechanic_id" class="form-select">
                                    <option value="">Use assigned mechanic/current user</option>
                                    <?php $__currentLoopData = $mechanics; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mechanic): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($mechanic->id); ?>"><?php echo e($mechanic->name); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>
                            <div class="row g-2">
                                <div class="col-6">
                                    <label class="form-label required">Start</label>
                                    <input type="datetime-local" name="started_at" class="form-control" required>
                                </div>
                                <div class="col-6">
                                    <label class="form-label">Finish</label>
                                    <input type="datetime-local" name="ended_at" class="form-control">
                                </div>
                                <div class="col-6">
                                    <label class="form-label">Hours</label>
                                    <input type="number" step="0.01" min="0" name="hours" class="form-control" placeholder="Auto if finish is set">
                                </div>
                                <div class="col-6">
                                    <label class="form-label">Labour rate</label>
                                    <input type="number" step="0.01" min="0" name="labour_rate" class="form-control">
                                </div>
                            </div>
                            <div class="mt-3">
                                <label class="form-label">Notes</label>
                                <textarea name="notes" rows="3" class="form-control"></textarea>
                            </div>
                        </div>
                        <div class="p-3 border-top text-end"><button class="btn btn-primary">Add labour</button></div>
                    </form>
                </div>

                <div class="tab-pane" id="job-tab-expense">
                    <form method="POST" action="<?php echo e(route('owner.expenses.store')); ?>" enctype="multipart/form-data">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="vehicle_id" value="<?php echo e($maintenance->vehicle_id); ?>">
                        <input type="hidden" name="maintenance_log_id" value="<?php echo e($maintenance->id); ?>">
                        <div class="p-3">
                            <div class="mb-3">
                                <label class="form-label required">Expense type</label>
                                <select name="category" class="form-select" required>
                                    <?php $__currentLoopData = $expensePolicy; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category => $policy): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($category); ?>"><?php echo e($policy['label']); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>
                            <div class="row g-2">
                                <div class="col-6">
                                    <label class="form-label required">Amount</label>
                                    <input type="number" step="0.01" min="0" name="amount" class="form-control" required>
                                </div>
                                <div class="col-6">
                                    <label class="form-label">Date</label>
                                    <input type="date" name="expense_date" value="<?php echo e(now()->toDateString()); ?>" class="form-control">
                                </div>
                            </div>
                            <div class="mt-3">
                                <label class="form-label">Supplier</label>
                                <input name="supplier_name" class="form-control" placeholder="Supplier or station">
                            </div>
                            <div class="mt-3">
                                <label class="form-label">Receipt number</label>
                                <input name="receipt_number" class="form-control">
                            </div>
                            <div class="mt-3">
                                <label class="form-label">Receipt photo</label>
                                <input type="file" name="receipt_photo_url" class="form-control" accept="image/*">
                            </div>
                            <div class="mt-3">
                                <label class="form-label">Notes</label>
                                <textarea name="description" rows="3" class="form-control" placeholder="Short reason or invoice details"></textarea>
                            </div>
                        </div>
                        <div class="p-3 border-top text-end"><button class="btn btn-primary">Save expense</button></div>
                    </form>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

<?php $__env->startPush('page-scripts'); ?>
<script>
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-job-card-tab]').forEach((button) => {
        button.addEventListener('click', () => {
            const target = button.dataset.jobCardTab;
            const link = document.querySelector(`[data-job-tab-link="${target}"]`);
            if (link && window.bootstrap) {
                window.setTimeout(() => bootstrap.Tab.getOrCreateInstance(link).show(), 80);
            }
        });
    });
});
</script>
<?php $__env->stopPush(); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.tabler', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\busflow\resources\views\company\owner\maintenance\show.blade.php ENDPATH**/ ?>