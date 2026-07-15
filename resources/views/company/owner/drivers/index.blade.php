@extends('layouts.tabler')

@section('title', 'Drivers')

@section('content')
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row align-items-center">
            <div class="col">
                <div class="page-pretitle">Fleet</div>
                <h2 class="page-title">Drivers</h2>
            </div>
            <div class="col-auto">
                <a href="{{ route('owner.drivers.create') }}" class="btn btn-primary">Add driver</a>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <form class="row g-2 mb-3">
            <div class="col-md">
                <input class="form-control" name="search" value="{{ request('search') }}" placeholder="Search name, employee number or phone">
            </div>
            <div class="col-md-3">
                <select class="form-select" name="status">
                    <option value="">All statuses</option>
                    @foreach(['active','suspended','on_leave','terminated'] as $status)
                        <option value="{{ $status }}" @selected(request('status') === $status)>{{ ucwords(str_replace('_', ' ', $status)) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-auto">
                <button class="btn btn-outline-secondary">Filter</button>
            </div>
        </form>

        <div class="card">
            <div class="table-responsive">
                <table class="table table-vcenter card-table">
                    <thead>
                        <tr>
                            <th>Driver</th>
                            <th>Readiness</th>
                            <th>License</th>
                            <th>Assigned vehicle</th>
                            <th>App access</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($drivers as $driver)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <span class="avatar" style="{{ $driver->passport_photo_url ? "background-image:url('".asset('storage/'.$driver->passport_photo_url)."')" : '' }}">
                                            {{ !$driver->passport_photo_url ? strtoupper(substr($driver->name, 0, 2)) : '' }}
                                        </span>
                                        <div>
                                            <a class="fw-semibold text-reset" href="{{ route('owner.drivers.show', $driver) }}">{{ $driver->name }}</a>
                                            <div class="text-muted">{{ $driver->employee_number }} &middot; {{ $driver->phone }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-{{ $driver->is_ready_for_assignment ? 'success' : 'warning' }}-lt">
                                        {{ $driver->is_ready_for_assignment ? 'Ready' : ucwords(str_replace('_', ' ', $driver->status)) }}
                                    </span>
                                    <div class="text-muted">{{ ucwords(str_replace('_', ' ', $driver->availability_status)) }}</div>
                                </td>
                                <td>
                                    <div>{{ $driver->license_number }}</div>
                                    <div class="{{ $driver->license_expiry->isPast() ? 'text-danger' : 'text-muted' }}">
                                        Expires {{ $driver->license_expiry->format('d M Y') }}
                                    </div>
                                </td>
                                <td>{{ $driver->currentVehicle?->vehicle?->registration_number ?? 'Not assigned' }}</td>
                                <td>{{ ucwords(str_replace('_', ' ', $driver->pwa_status)) }}</td>
                                <td class="text-end">
                                    <div class="btn-list justify-content-end flex-nowrap">
                                        <a href="{{ route('owner.drivers.show', $driver) }}" class="btn btn-sm">View</a>
                                        <a href="{{ route('owner.drivers.edit', $driver) }}" class="btn btn-sm">Edit</a>
                                        <form method="POST" action="{{ route('owner.drivers.destroy', $driver) }}" onsubmit="return confirm('Archive this driver? Existing trips and expenses stay linked, but the driver leaves the active roster.')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger">Archive</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-5">No drivers match this view.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($drivers->hasPages())
                <div class="card-footer">{{ $drivers->links() }}</div>
            @endif
        </div>
    </div>
</div>
@endsection
