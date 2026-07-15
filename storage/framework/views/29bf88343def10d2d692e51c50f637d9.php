<?php
    $editing = isset($expense) && $expense;
    $formExpense = $editing ? $expense : null;
    $selectedCategory = old('category', $formExpense?->custom_category ? 'other' : ($formExpense?->category ?? ''));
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

<form method="POST" action="<?php echo e($storeRoute); ?>" enctype="multipart/form-data" class="card mb-3">
    <?php echo csrf_field(); ?>
    <?php if($editing): ?>
        <?php echo method_field('PUT'); ?>
    <?php endif; ?>
    <div class="card-header">
        <div>
            <h3 class="card-title"><?php echo e($editing ? 'Edit company expense' : 'Record company expense'); ?></h3>
            <div class="card-subtitle"><?php echo e($editing ? 'Update the expense record, links, receipt details, and notes.' : 'Use this for owner purchases, dispatcher emergency costs, partner station invoices, permits, insurance, and maintenance-linked costs.'); ?></div>
        </div>
    </div>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-lg-3 col-md-6">
                <label class="form-label">Expense type</label>
                <div class="input-group">
                    <select name="category" class="form-select js-manual-expense-category" required>
                        <?php $__currentLoopData = $expensePolicy; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category => $policy): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($category); ?>"
                                data-method="<?php echo e($policy['method']); ?>"
                                data-method-label="<?php echo e($expenseMethods[$policy['method']] ?? ucwords(str_replace('_', ' ', $policy['method']))); ?>"
                                data-approval="<?php echo e(ucfirst($policy['approval'])); ?>"
                                data-receipt-required="<?php echo e((int) $policy['receipt_required']); ?>"
                                <?php if($selectedCategory === $category): echo 'selected'; endif; ?>>
                                <?php echo e($policy['label']); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <option value="__new" data-method="cash" data-method-label="New type" data-approval="Dispatcher" data-receipt-required="0" <?php if($selectedCategory === '__new'): echo 'selected'; endif; ?>>Add new type</option>
                    </select>
                    <button type="button" class="btn btn-icon js-new-expense-type-button" title="Add expense type">+</button>
                </div>
            </div>
            <div class="col-12 d-none js-new-expense-type-panel">
                <div class="border rounded p-3">
                    <div class="row g-2 align-items-end">
                        <div class="col-lg-4 col-md-6">
                            <label class="form-label">New expense type</label>
                            <input name="new_category_label" class="form-control" placeholder="e.g. Crane hire">
                        </div>
                        <div class="col-lg-3 col-md-6">
                            <label class="form-label">Method</label>
                            <select name="new_category_method" class="form-select">
                                <?php $__currentLoopData = $expenseMethods; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($value); ?>"><?php echo e($label); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                        <div class="col-lg-3 col-md-6">
                            <label class="form-label">Approval</label>
                            <select name="new_category_approval" class="form-select">
                                <option value="dispatcher">Dispatcher</option>
                                <option value="owner">Owner</option>
                                <option value="accountant">Accountant</option>
                            </select>
                        </div>
                        <div class="col-lg-2 col-md-6">
                            <input type="hidden" name="new_category_receipt_required" value="0">
                            <label class="form-check form-switch mb-2">
                                <input class="form-check-input" type="checkbox" name="new_category_receipt_required" value="1">
                                <span class="form-check-label">Receipt</span>
                            </label>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <label class="form-label">Amount</label>
                <input type="number" step="0.01" min="0" name="amount" class="form-control" value="<?php echo e(old('amount', $formExpense?->amount)); ?>" required>
            </div>
            <div class="col-lg-3 col-md-6">
                <label class="form-label">Vehicle</label>
                <select name="vehicle_id" class="form-select js-expense-vehicle">
                    <option value="">No vehicle</option>
                    <?php $__currentLoopData = $vehicles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $vehicle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($vehicle->id); ?>" <?php if(old('vehicle_id', $formExpense?->vehicle_id) === $vehicle->id): echo 'selected'; endif; ?>><?php echo e($vehicle->registration_number); ?> · <?php echo e($vehicle->type); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="col-lg-3 col-md-6">
                <label class="form-label">Trip, optional</label>
                <select name="trip_id" class="form-select js-expense-trip">
                    <option value="" data-vehicle-id="">Not trip-specific</option>
                    <?php $__currentLoopData = $trips; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $trip): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($trip->id); ?>"
                            data-vehicle-id="<?php echo e($trip->vehicle_id); ?>"
                            data-vehicle-label="<?php echo e($trip->vehicle?->registration_number); ?>"
                            <?php if(old('trip_id', $formExpense?->trip_id) === $trip->id): echo 'selected'; endif; ?>>
                            <?php echo e($trip->trip_number); ?> · <?php echo e($trip->vehicle?->registration_number ?: 'No vehicle'); ?> · <?php echo e(ucwords(str_replace('_', ' ', $trip->status))); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <div class="form-hint js-expense-trip-hint">Select a vehicle to show active trips only. Closed trips stay in history and cannot receive new expenses.</div>
            </div>
            <div class="col-lg-3 col-md-6">
                <label class="form-label">Maintenance job</label>
                <select name="maintenance_log_id" class="form-select">
                    <option value="">Not maintenance-linked</option>
                    <?php $__currentLoopData = $maintenanceLogs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($log->id); ?>" <?php if(old('maintenance_log_id', $formExpense?->maintenance_log_id) === $log->id): echo 'selected'; endif; ?>><?php echo e($log->vehicle?->registration_number); ?> · <?php echo e(ucwords(str_replace('_', ' ', $log->service_type))); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="col-lg-3 col-md-6">
                <label class="form-label">Workshop request</label>
                <select name="workshop_request_id" class="form-select">
                    <option value="">No request</option>
                    <?php $__currentLoopData = $workshopRequests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $request): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($request->id); ?>" <?php if(old('workshop_request_id', $formExpense?->workshop_request_id) === $request->id): echo 'selected'; endif; ?>><?php echo e($request->request_number); ?> · <?php echo e($request->vehicle?->registration_number); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="col-lg-3 col-md-6">
                <label class="form-label">Supplier / station</label>
                <input name="supplier_name" class="form-control" value="<?php echo e(old('supplier_name', $formExpense?->supplier_name)); ?>" placeholder="ABC Tyres, Total Morogoro">
            </div>
            <div class="col-lg-3 col-md-6">
                <label class="form-label">Receipt number</label>
                <input name="receipt_number" class="form-control" value="<?php echo e(old('receipt_number', $formExpense?->receipt_number)); ?>">
            </div>
            <div class="col-lg-3 col-md-6">
                <label class="form-label">Expense date</label>
                <input type="date" name="expense_date" class="form-control" value="<?php echo e(old('expense_date', $formExpense?->expense_date?->toDateString() ?? now()->toDateString())); ?>">
            </div>
            <div class="col-lg-3 col-md-6">
                <label class="form-label js-manual-receipt-label">Receipt photo</label>
                <input type="file" name="receipt_photo_url" class="form-control" accept="image/*">
                <?php if($formExpense?->receipt_photo_url): ?>
                    <div class="form-hint">Current receipt is kept unless you upload a replacement.</div>
                <?php endif; ?>
            </div>
            <div class="col-lg-6">
                <label class="form-label">Notes</label>
                <textarea name="description" rows="2" class="form-control" placeholder="Short business reason or invoice period"><?php echo e(old('description', $formExpense?->description)); ?></textarea>
            </div>
            <div class="col-12">
                <div class="alert alert-info mb-0 js-manual-expense-summary">TruckFlow will apply the company policy for this expense.</div>
            </div>
        </div>
    </div>
    <div class="card-footer text-end">
        <button class="btn btn-primary"><?php echo e($editing ? 'Update expense' : 'Save expense'); ?></button>
    </div>
</form>

<?php if (! $__env->hasRenderedOnce('b97d6a0c-0c52-4ff6-90b2-34b8a710e0bd')): $__env->markAsRenderedOnce('b97d6a0c-0c52-4ff6-90b2-34b8a710e0bd'); ?>
    <?php $__env->startPush('page-scripts'); ?>
        <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.js-manual-expense-category').forEach((select) => {
                const form = select.closest('form');
                const summary = form?.querySelector('.js-manual-expense-summary');
                const receiptLabel = form?.querySelector('.js-manual-receipt-label');
                const newTypePanel = form?.querySelector('.js-new-expense-type-panel');
                const addButton = form?.querySelector('.js-new-expense-type-button');

                function refresh() {
                    const option = select.selectedOptions[0];
                    if (!option || !summary) {
                        return;
                    }

                    const receiptRequired = option.dataset.receiptRequired === '1';
                    newTypePanel?.classList.toggle('d-none', select.value !== '__new');
                    summary.textContent = `${option.dataset.methodLabel}. Approval: ${option.dataset.approval}. Receipt: ${receiptRequired ? 'required' : 'optional'}.`;
                    if (receiptLabel) {
                        receiptLabel.textContent = receiptRequired ? 'Receipt photo, required if no number' : 'Receipt photo';
                    }
                }

                addButton?.addEventListener('click', function () {
                    select.value = '__new';
                    refresh();
                    newTypePanel?.querySelector('input[name="new_category_label"]')?.focus();
                });

                select.addEventListener('change', refresh);
                refresh();
            });

            document.querySelectorAll('form').forEach((form) => {
                const vehicleSelect = form.querySelector('.js-expense-vehicle');
                const tripSelect = form.querySelector('.js-expense-trip');
                const tripHint = form.querySelector('.js-expense-trip-hint');

                if (!vehicleSelect || !tripSelect) {
                    return;
                }

                const tripOptions = Array.from(tripSelect.options);

                function refreshTripOptions() {
                    const vehicleId = vehicleSelect.value;
                    let visibleTrips = 0;

                    tripOptions.forEach((option) => {
                        if (!option.value) {
                            option.hidden = false;
                            return;
                        }

                        const matchesVehicle = vehicleId && option.dataset.vehicleId === vehicleId;
                        option.hidden = !matchesVehicle;
                        option.disabled = !matchesVehicle;

                        if (matchesVehicle) {
                            visibleTrips += 1;
                        }
                    });

                    const selected = tripSelect.selectedOptions[0];
                    if (selected && selected.value && selected.hidden) {
                        tripSelect.value = '';
                    }

                    if (!tripHint) {
                        return;
                    }

                    if (!vehicleId) {
                        tripHint.textContent = 'Select a vehicle to show active trips only. Closed trips stay in history and cannot receive new expenses.';
                    } else if (visibleTrips === 0) {
                        tripHint.textContent = 'This vehicle has no active trips. The expense will be linked to the vehicle only.';
                    } else {
                        tripHint.textContent = `${visibleTrips} active trip${visibleTrips === 1 ? '' : 's'} available for this vehicle. Leave empty if the expense is not trip-specific.`;
                    }
                }

                vehicleSelect.addEventListener('change', refreshTripOptions);
                refreshTripOptions();
            });
        });
        </script>
    <?php $__env->stopPush(); ?>
<?php endif; ?>
<?php /**PATH C:\rstoresV1R\busflow\resources\views\company\finance\expenses\_manual_form.blade.php ENDPATH**/ ?>