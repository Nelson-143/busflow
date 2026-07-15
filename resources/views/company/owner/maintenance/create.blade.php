@extends('layouts.tabler')

@section('title', 'Schedule Maintenance')

@section('content')
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row align-items-center">
            <div class="col">
                <div class="page-pretitle">Maintenance work order</div>
                <h2 class="page-title">Schedule maintenance</h2>
            </div>
            <div class="col-auto">
                <a href="{{ route('owner.maintenance.index') }}" class="btn btn-ghost-secondary">Cancel</a>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        @if(isset($errors) && $errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('owner.maintenance.store') }}">
            @csrf
            <div class="row row-cards">
                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Work required</h3>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label required">Vehicle</label>
                                    <select name="vehicle_id" class="form-select" required>
                                        <option value="">Select vehicle</option>
                                        @foreach($vehicles as $vehicle)
                                            <option value="{{ $vehicle->id }}" @selected(old('vehicle_id', $selectedVehicle) === $vehicle->id)>
                                                {{ $vehicle->registration_number }} - {{ number_format($vehicle->current_odometer_km) }} km
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Mechanic</label>
                                    <select name="mechanic_id" class="form-select">
                                        <option value="">Assign later</option>
                                        @foreach($mechanics as $mechanic)
                                            <option value="{{ $mechanic->id }}" @selected(old('mechanic_id') === $mechanic->id)>{{ $mechanic->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                @if($workshopUsesOperationLocation)
                                    <div class="col-md-6">
                                        <label class="form-label required">Operation location</label>
                                        <select name="operation_location" class="form-select" required>
                                            @foreach($operationLocations as $location)
                                                <option value="{{ $location }}" @selected(old('operation_location', $defaultOperationLocation) === $location)>{{ $location }}</option>
                                            @endforeach
                                        </select>
                                        <div class="form-hint">This station will print on the job card and follow linked workshop activity.</div>
                                    </div>
                                @endif

                                <div class="col-md-6">
                                    <label class="form-label required">Service type</label>
                                    <div class="input-group">
                                        <select name="service_type" class="form-select js-service-type" required>
                                            @foreach($serviceTypes as $key => $label)
                                                <option value="{{ $key }}" @selected(old('service_type', 'inspection') === $key)>{{ $label }}</option>
                                            @endforeach
                                            <option value="__new" @selected(old('service_type') === '__new')>Add new service type</option>
                                        </select>
                                        <button type="button" class="btn btn-icon js-add-service-type" title="Add service type">+</button>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Checklist template</label>
                                    <select name="checklist_template_key" class="form-select">
                                        @foreach($checklistTemplates as $template)
                                            <option value="{{ $template['key'] }}" @selected(old('checklist_template_key') === $template['key'])>
                                                {{ $template['name'] }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <div class="form-hint">Configured in Company Settings > Workshop checklists.</div>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label required">Priority</label>
                                    <select name="priority" class="form-select">
                                        @foreach(['low','medium','high','critical'] as $priority)
                                            <option value="{{ $priority }}" @selected(old('priority', 'medium') === $priority)>{{ ucfirst($priority) }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-12 d-none js-new-service-type-panel">
                                    <div class="border rounded p-3">
                                        <label class="form-label required">New service type</label>
                                        <input name="new_service_type" value="{{ old('new_service_type') }}" class="form-control" placeholder="e.g. Gearbox calibration">
                                        <div class="form-hint">This service type will be saved for this company and reused in future work orders.</div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label required">Scheduled date and time</label>
                                    <input type="datetime-local" name="scheduled_at" value="{{ old('scheduled_at') }}" class="form-control" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Expected finish</label>
                                    <input type="datetime-local" name="expected_finish_at" value="{{ old('expected_finish_at') }}" class="form-control">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Estimated cost</label>
                                    <input type="number" step=".01" min="0" name="estimated_cost" value="{{ old('estimated_cost', 0) }}" class="form-control">
                                </div>

                                <div class="col-12">
                                    <label class="form-label required">Work requested</label>
                                    <textarea name="work_requested" class="form-control" rows="4" required>{{ old('work_requested') }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card">
                        <div class="card-body">
                            <h3 class="card-title">Work-order behavior</h3>
                            <p class="text-muted">Critical work orders and services more than 500 km overdue lock the vehicle from normal operation until the service is completed.</p>
                            <button class="btn btn-primary w-100">Create work order</button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('page-scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const serviceType = document.querySelector('.js-service-type');
    const panel = document.querySelector('.js-new-service-type-panel');
    const addButton = document.querySelector('.js-add-service-type');

    function refreshServiceTypePanel() {
        panel?.classList.toggle('d-none', serviceType?.value !== '__new');
    }

    addButton?.addEventListener('click', () => {
        serviceType.value = '__new';
        refreshServiceTypePanel();
        panel?.querySelector('input')?.focus();
    });

    serviceType?.addEventListener('change', refreshServiceTypePanel);
    refreshServiceTypePanel();
});
</script>
@endpush
