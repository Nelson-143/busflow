@extends('company.driver.layout')

@section('title', 'Log Expense')
@section('heading', 'Log expense')

@section('content')
@php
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

<div class="card driver-hero">
    <div class="card-body">
        <div class="d-flex justify-content-between gap-3 align-items-start">
            <div>
                <div class="driver-pill mb-3">{{ $driver->tenant?->name ?? 'Transport Company' }}</div>
                <h1 class="h2 mb-1">Add a trip expense</h1>
                <div class="text-secondary">Fuel, food, tolls, repairs, and other allowed trip costs.</div>
            </div>
            <a href="{{ route('driver.dashboard') }}" class="btn btn-sm">Home</a>
        </div>
    </div>
</div>

@if($activeTrips->isEmpty())
    <div class="card mt-3">
        <div class="card-body text-center py-5">
            <div class="avatar avatar-lg rounded mx-auto mb-3" style="background: rgba(var(--tblr-primary-rgb), .12); color: var(--tblr-primary);">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-lg" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M17 8v-3a1 1 0 0 0 -1 -1h-10a2 2 0 0 0 0 4h12a1 1 0 0 1 1 1v3"/><path d="M19 12v7a1 1 0 0 1 -1 1h-12a2 2 0 0 1 -2 -2v-12"/><path d="M16 16h.01"/></svg>
            </div>
            <div class="h2">No active trip</div>
            <div class="text-secondary">Expenses are attached to an assigned trip, so dispatch must assign a trip first.</div>
        </div>
    </div>
@else
    <form method="POST" action="{{ route('driver.expenses.store') }}" class="card mt-3 js-phone-location-form" enctype="multipart/form-data">
        @csrf
        <div class="card-header">
            <h3 class="card-title">Expense details</h3>
        </div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-12">
                    <label class="form-label">Trip</label>
                    <select name="trip_id" class="form-select" required>
                        @foreach($activeTrips as $trip)
                            <option value="{{ $trip->id }}" @selected(old('trip_id', $selectedTrip?->id) === $trip->id)>
                                {{ $trip->trip_number }} · {{ $trip->origin_location }} to {{ $trip->destination_location }}
                            </option>
                        @endforeach
                    </select>
                    <div class="form-hint">Choose the trip this expense belongs to.</div>
                </div>

                <div class="col-12">
                    <label class="form-label">Expense type</label>
                    <select name="category" class="form-select js-expense-category" required>
                        @foreach($expensePolicy as $category => $policy)
                            <option value="{{ $category }}"
                                @selected(old('category') === $category)
                                data-method="{{ $policy['method'] }}"
                                data-method-label="{{ $expenseMethods[$policy['method']] ?? ucwords(str_replace('_', ' ', $policy['method'])) }}"
                                data-approval="{{ ucfirst($policy['approval']) }}"
                                data-receipt-required="{{ (int) $policy['receipt_required'] }}"
                                data-stations="{{ base64_encode(json_encode($policy['partner_stations'] ?? [])) }}">
                                {{ $policy['label'] }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12">
                    <div class="alert alert-info mb-0 js-expense-policy-summary">TruckFlow will apply the company policy for this expense.</div>
                </div>

                <div class="col-12 js-partner-station-box d-none">
                    <label class="form-label">Partner station</label>
                    <select name="partner_station" class="form-select js-partner-station-select">
                        <option value="">Select station</option>
                    </select>
                </div>

                <div class="col-6 js-fuel-extra-box d-none">
                    <label class="form-label">Liters</label>
                    <input type="number" step="0.01" min="0" name="fuel_liters" class="form-control" value="{{ old('fuel_liters') }}">
                </div>
                <div class="col-6 js-fuel-extra-box d-none">
                    <label class="form-label">Odometer</label>
                    <input type="number" step="0.01" min="0" name="odometer_km" class="form-control" value="{{ old('odometer_km') }}">
                </div>

                <div class="col-12">
                    <label class="form-label">Amount</label>
                    <input type="number" step="0.01" min="0" name="amount" class="form-control js-expense-amount" value="{{ old('amount') }}" placeholder="Amount spent">
                </div>

                <div class="col-12">
                    <label class="form-label">Receipt number</label>
                    <input name="receipt_number" class="form-control" value="{{ old('receipt_number') }}" placeholder="Receipt or station slip number">
                </div>

                <div class="col-12">
                    <label class="form-label js-receipt-label">Receipt photo</label>
                    <input type="file" name="receipt_photo_url" class="form-control" accept="image/*" capture="environment">
                </div>

                <div class="col-12">
                    <label class="form-label">Note</label>
                    <textarea name="description" rows="2" class="form-control" placeholder="Short note if needed">{{ old('description') }}</textarea>
                </div>

                <input type="hidden" name="location_lat" data-phone-lat>
                <input type="hidden" name="location_lng" data-phone-lng>
                <div class="col-12">
                    <div class="alert alert-info mb-0 js-location-status">Your phone location will be attached when available.</div>
                </div>
            </div>
        </div>
        <div class="card-footer">
            <button class="btn btn-primary btn-lg w-100">Submit expense</button>
        </div>
    </form>
@endif
@endsection

@push('page-scripts')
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
                setStatus(form, `Trip location added within about ${Math.round(position.coords.accuracy || 0)} meters.`, 'success');
            } catch (error) {
                setStatus(form, error.message || 'Could not add current trip location. You can still submit the expense.', 'warning');
            }

            form.dataset.locationCaptured = '1';
            form.requestSubmit();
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
@endpush
