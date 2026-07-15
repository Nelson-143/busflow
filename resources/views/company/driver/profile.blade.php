@extends('company.driver.layout')

@section('title', 'My Profile')
@section('heading', 'My Profile')

@section('content')
<div class="card driver-hero">
    <div class="card-body">
        <div class="d-flex align-items-center gap-3">
            <span class="avatar avatar-xl rounded" style="background: rgba(var(--tblr-primary-rgb), .16); color: var(--tblr-primary);">
                {{ strtoupper(substr($driver->name, 0, 1)) }}
            </span>
            <div>
                <div class="driver-pill mb-2">{{ $driver->tenant?->name ?? 'Transport Company' }}</div>
                <h1 class="h2 mb-1">{{ $driver->name }}</h1>
                <div class="text-secondary">{{ $driver->employee_number ?? 'Driver profile' }} · {{ str_replace('_', ' ', $driver->availability_status ?? 'available') }}</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mt-1">
    <div class="col-6"><div class="card driver-stat"><div class="card-body"><div class="subheader">Trips</div><div class="h1 mb-0">{{ $stats['trips'] }}</div></div></div></div>
    <div class="col-6"><div class="card driver-stat"><div class="card-body"><div class="subheader">Completed</div><div class="h1 mb-0">{{ $stats['completed'] }}</div></div></div></div>
    <div class="col-6"><div class="card driver-stat"><div class="card-body"><div class="subheader">Expenses</div><div class="h1 mb-0">{{ $stats['pending_expenses'] }}</div><div class="text-secondary small">pending</div></div></div></div>
    <div class="col-6"><div class="card driver-stat"><div class="card-body"><div class="subheader">Documents</div><div class="h1 mb-0">{{ $stats['documents'] }}</div></div></div></div>
</div>

<div class="card mt-3">
    <div class="card-header"><h3 class="card-title">Readiness</h3></div>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-sm-6">
                <div class="subheader">License</div>
                <div class="fw-semibold">{{ $driver->license_number ?? 'Not recorded' }}</div>
                <div class="text-secondary">{{ $driver->license_class ?? 'Class not set' }} · expires {{ $driver->license_expiry?->format('M d, Y') ?? 'not set' }}</div>
            </div>
            <div class="col-sm-6">
                <div class="subheader">Assigned vehicle</div>
                <div class="fw-semibold">{{ $driver->currentVehicle?->vehicle?->registration_number ?? 'Not assigned' }}</div>
                <div class="text-secondary">{{ $driver->currentVehicle?->vehicle?->type ? Str::headline($driver->currentVehicle->vehicle->type) : 'Vehicle will appear after assignment' }}</div>
            </div>
            <div class="col-sm-6">
                <div class="subheader">Phone</div>
                <div class="fw-semibold">{{ $driver->phone ?? 'Not recorded' }}</div>
                <div class="text-secondary">{{ $driver->email ?? 'No email' }}</div>
            </div>
            <div class="col-sm-6">
                <div class="subheader">Emergency contact</div>
                <div class="fw-semibold">{{ $driver->emergency_contact_name ?? 'Not recorded' }}</div>
                <div class="text-secondary">{{ $driver->emergency_contact_phone ?? 'No phone' }}</div>
            </div>
        </div>
    </div>
</div>

<div class="card mt-3">
    <div class="card-header"><h3 class="card-title">Documents</h3></div>
    <div class="list-group list-group-flush">
        @forelse($driver->documents as $document)
            <div class="list-group-item d-flex justify-content-between gap-3">
                <div>
                    <div class="fw-semibold">{{ Str::headline($document->type) }}</div>
                    <div class="text-secondary">Expires {{ $document->expiry_date?->format('M d, Y') ?? 'not set' }}</div>
                </div>
                <span class="badge bg-{{ $document->is_verified ? 'success' : 'warning' }}-lt align-self-start">{{ $document->is_verified ? 'Verified' : 'Pending' }}</span>
            </div>
        @empty
            <div class="list-group-item text-secondary">No documents are attached to your driver profile yet.</div>
        @endforelse
    </div>
</div>
@endsection
