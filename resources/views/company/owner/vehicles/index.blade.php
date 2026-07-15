@extends('layouts.tabler')
@section('title', 'Vehicles')

@section('content')
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">Fleet</div>
                <h2 class="page-title">Vehicles</h2>
            </div>
            <div class="col-auto ms-auto">
                <a href="{{ route('owner.vehicles.create', ['type' => 'trailer']) }}" class="btn">
                    Add trailer
                </a>
                <a href="{{ route('owner.vehicles.create') }}" class="btn btn-primary">
                    <img src="{{ asset('assets/svg/plus.svg') }}" alt="" width="18" height="18">
                    Add vehicle
                </a>
            </div>
        </div>
    </div>
</div>
<div class="page-body">
    <div class="container-xl">
        @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
        <form class="row g-2 mb-3">
            <div class="col-md"><input class="form-control" name="search" value="{{ request('search') }}" placeholder="Search registration, make or model"></div>
            <div class="col-md-2"><select class="form-select" name="type"><option value="">All types</option>@foreach(['truck','trailer','van','motorcycle','tanker'] as $type)<option value="{{ $type }}" @selected(request('type')===$type)>{{ ucfirst($type) }}</option>@endforeach</select></div>
            <div class="col-md-2"><select class="form-select" name="status"><option value="">All statuses</option>@foreach(['available','in_use','maintenance','retired'] as $status)<option value="{{ $status }}" @selected(request('status')===$status)>{{ ucwords(str_replace('_',' ',$status)) }}</option>@endforeach</select></div>
            <div class="col-auto"><button class="btn btn-outline-secondary">Filter</button></div>
        </form>
        <div class="card">
            <div class="table-responsive">
                <table class="table table-vcenter card-table">
                    <thead><tr><th>Vehicle</th><th>Configuration</th><th>Location</th><th>Status</th><th>Compliance</th><th></th></tr></thead>
                    <tbody>
                    @forelse($vehicles as $vehicle)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <span class="avatar avatar-md bg-green-lt" style="background-image:url('{{ $vehicle->image_url ? asset('storage/'.$vehicle->image_url) : asset('assets/svg/'.($vehicle->type === 'motorcycle' ? 'motorbike' : ($vehicle->type === 'van' ? 'car-suv' : 'truck')).'.svg') }}')"></span>
                                    <div><a class="fw-semibold text-reset" href="{{ route('owner.vehicles.show',$vehicle) }}">{{ $vehicle->registration_number }}</a><div class="text-muted">{{ trim($vehicle->make.' '.$vehicle->model) ?: ucfirst($vehicle->type) }}</div></div>
                                </div>
                            </td>
                            <td>
                                <div>{{ ucfirst($vehicle->type) }} &middot; {{ $vehicle->tire_capacity }} tires</div>
                                <div class="text-muted">{{ number_format($vehicle->capacity_kg ?? 0) }} kg &middot; {{ $vehicle->assets_count }} assets</div>
                                @if($vehicle->type === 'trailer')
                                    <div class="small text-primary">
                                        Attached to:
                                        @forelse($vehicle->towingVehicles as $towVehicle)
                                            <a href="{{ route('owner.vehicles.show', $towVehicle) }}">{{ $towVehicle->registration_number }}</a>{{ ! $loop->last ? ', ' : '' }}
                                        @empty
                                            Not attached
                                        @endforelse
                                    </div>
                                @elseif($vehicle->trailer)
                                    <div class="small text-primary">Trailer: <a href="{{ route('owner.vehicles.show', $vehicle->trailer) }}">{{ $vehicle->trailer->registration_number }}</a></div>
                                @else
                                    <div class="small text-muted">No trailer attached</div>
                                @endif
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $vehicle->current_location ?: 'Not set' }}</div>
                                <div class="text-muted small">Available {{ $vehicle->available_from?->format('d M, H:i') ?? 'now' }}</div>
                            </td>
                            <td><span class="badge bg-{{ $vehicle->status_badge }}-lt">{{ ucwords(str_replace('_',' ',$vehicle->status)) }}</span></td>
                            <td><div class="small">Insurance: {{ $vehicle->insurance_expiry?->format('d M Y') ?? 'Not set' }}</div><div class="small text-muted">Registration: {{ $vehicle->registration_expiry?->format('d M Y') ?? 'Not set' }}</div></td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('owner.vehicles.show', $vehicle) }}" class="btn btn-icon btn-ghost-primary" title="View vehicle details" aria-label="View vehicle details">
                                        <img src="{{ asset('assets/svg/eye.svg') }}" alt="" width="18" height="18">
                                    </a>
                                    <a href="{{ route('owner.vehicles.edit', $vehicle) }}" class="btn btn-icon btn-ghost-secondary" title="Edit vehicle" aria-label="Edit vehicle">
                                        <img src="{{ asset('assets/svg/edit.svg') }}" alt="" width="18" height="18">
                                    </a>
                                    <form method="POST" action="{{ route('owner.vehicles.destroy', $vehicle) }}" onsubmit="return confirm('Delete this vehicle from the tenant account?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-icon btn-ghost-danger" title="Delete vehicle" aria-label="Delete vehicle">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-5">No vehicles match this view. Add the first vehicle to begin fleet setup.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
            @if($vehicles->hasPages())<div class="card-footer">{{ $vehicles->links() }}</div>@endif
        </div>
    </div>
</div>
@endsection
