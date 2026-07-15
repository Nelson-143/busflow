@php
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
@endphp

<form method="POST" action="{{ $storeRoute }}" enctype="multipart/form-data" class="card mb-3">
    @csrf
    @if($editing)
        @method('PUT')
    @endif
    <div class="card-header">
        <div>
            <h3 class="card-title">{{ $editing ? 'Edit company expense' : 'Record company expense' }}</h3>
            <div class="card-subtitle">{{ $editing ? 'Update the expense record, links, receipt details, and notes.' : 'Use this for owner purchases, dispatcher emergency costs, partner station invoices, permits, insurance, and maintenance-linked costs.' }}</div>
        </div>
    </div>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-lg-3 col-md-6">
                <label class="form-label">Expense type</label>
                <div class="input-group">
                    <select name="category" class="form-select js-manual-expense-category" required>
                        @foreach($expensePolicy as $category => $policy)
                            <option value="{{ $category }}"
                                data-method="{{ $policy['method'] }}"
                                data-method-label="{{ $expenseMethods[$policy['method']] ?? ucwords(str_replace('_', ' ', $policy['method'])) }}"
                                data-approval="{{ ucfirst($policy['approval']) }}"
                                data-receipt-required="{{ (int) $policy['receipt_required'] }}"
                                @selected($selectedCategory === $category)>
                                {{ $policy['label'] }}
                            </option>
                        @endforeach
                        <option value="__new" data-method="cash" data-method-label="New type" data-approval="Dispatcher" data-receipt-required="0" @selected($selectedCategory === '__new')>Add new type</option>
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
                                @foreach($expenseMethods as $value => $label)
                                    <option value="{{ $value }}">{{ $label }}</option>
                                @endforeach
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
                <input type="number" step="0.01" min="0" name="amount" class="form-control" value="{{ old('amount', $formExpense?->amount) }}" required>
            </div>
            <div class="col-lg-3 col-md-6">
                <label class="form-label">Vehicle</label>
                <select name="vehicle_id" class="form-select js-expense-vehicle">
                    <option value="">No vehicle</option>
                    @foreach($vehicles as $vehicle)
                        <option value="{{ $vehicle->id }}" @selected(old('vehicle_id', $formExpense?->vehicle_id) === $vehicle->id)>{{ $vehicle->registration_number }} · {{ $vehicle->type }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-lg-3 col-md-6">
                <label class="form-label">Trip, optional</label>
                <select name="trip_id" class="form-select js-expense-trip">
                    <option value="" data-vehicle-id="">Not trip-specific</option>
                    @foreach($trips as $trip)
                        <option value="{{ $trip->id }}"
                            data-vehicle-id="{{ $trip->vehicle_id }}"
                            data-vehicle-label="{{ $trip->vehicle?->registration_number }}"
                            @selected(old('trip_id', $formExpense?->trip_id) === $trip->id)>
                            {{ $trip->trip_number }} · {{ $trip->vehicle?->registration_number ?: 'No vehicle' }} · {{ ucwords(str_replace('_', ' ', $trip->status)) }}
                        </option>
                    @endforeach
                </select>
                <div class="form-hint js-expense-trip-hint">Select a vehicle to show active trips only. Closed trips stay in history and cannot receive new expenses.</div>
            </div>
            <div class="col-lg-3 col-md-6">
                <label class="form-label">Maintenance job</label>
                <select name="maintenance_log_id" class="form-select">
                    <option value="">Not maintenance-linked</option>
                    @foreach($maintenanceLogs as $log)
                        <option value="{{ $log->id }}" @selected(old('maintenance_log_id', $formExpense?->maintenance_log_id) === $log->id)>{{ $log->vehicle?->registration_number }} · {{ ucwords(str_replace('_', ' ', $log->service_type)) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-lg-3 col-md-6">
                <label class="form-label">Workshop request</label>
                <select name="workshop_request_id" class="form-select">
                    <option value="">No request</option>
                    @foreach($workshopRequests as $request)
                        <option value="{{ $request->id }}" @selected(old('workshop_request_id', $formExpense?->workshop_request_id) === $request->id)>{{ $request->request_number }} · {{ $request->vehicle?->registration_number }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-lg-3 col-md-6">
                <label class="form-label">Supplier / station</label>
                <input name="supplier_name" class="form-control" value="{{ old('supplier_name', $formExpense?->supplier_name) }}" placeholder="ABC Tyres, Total Morogoro">
            </div>
            <div class="col-lg-3 col-md-6">
                <label class="form-label">Receipt number</label>
                <input name="receipt_number" class="form-control" value="{{ old('receipt_number', $formExpense?->receipt_number) }}">
            </div>
            <div class="col-lg-3 col-md-6">
                <label class="form-label">Expense date</label>
                <input type="date" name="expense_date" class="form-control" value="{{ old('expense_date', $formExpense?->expense_date?->toDateString() ?? now()->toDateString()) }}">
            </div>
            <div class="col-lg-3 col-md-6">
                <label class="form-label js-manual-receipt-label">Receipt photo</label>
                <input type="file" name="receipt_photo_url" class="form-control" accept="image/*">
                @if($formExpense?->receipt_photo_url)
                    <div class="form-hint">Current receipt is kept unless you upload a replacement.</div>
                @endif
            </div>
            <div class="col-lg-6">
                <label class="form-label">Notes</label>
                <textarea name="description" rows="2" class="form-control" placeholder="Short business reason or invoice period">{{ old('description', $formExpense?->description) }}</textarea>
            </div>
            <div class="col-12">
                <div class="alert alert-info mb-0 js-manual-expense-summary">TruckFlow will apply the company policy for this expense.</div>
            </div>
        </div>
    </div>
    <div class="card-footer text-end">
        <button class="btn btn-primary">{{ $editing ? 'Update expense' : 'Save expense' }}</button>
    </div>
</form>

@once
    @push('page-scripts')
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
    @endpush
@endonce
