@extends('layouts.tabler')

@section('title', 'Maintenance')

@section('content')
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">Fleet lifecycle</div>
                <h2 class="page-title">Maintenance</h2>
                <div class="text-secondary">Scheduled work, workshop follow-up, parts usage and vehicle readiness.</div>
            </div>
            <div class="col-auto ms-auto">
                <a href="{{ route('owner.maintenance.create') }}" class="btn btn-primary">
                    <i class="ti ti-plus me-1"></i> Schedule maintenance
                </a>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="row row-cards mb-3">
            <div class="col-md-6">
                <div class="card card-sm">
                    <div class="card-body">
                        <div class="subheader">Overdue vehicles</div>
                        <div class="h1 text-danger mb-1">{{ $dueVehicles->count() }}</div>
                        <div class="text-secondary">Require service before normal assignment.</div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card card-sm">
                    <div class="card-body">
                        <div class="subheader">Due within 500 km</div>
                        <div class="h1 text-warning mb-1">{{ $dueSoon->count() }}</div>
                        <div class="text-secondary">Plan service before the next long trip.</div>
                    </div>
                </div>
            </div>
        </div>

        @if($dueVehicles->isNotEmpty() || $dueSoon->isNotEmpty())
            <div class="card mb-3">
                <div class="card-header">
                    <h3 class="card-title">Service alerts</h3>
                </div>
                <div class="table-responsive">
                    <table class="table card-table table-vcenter">
                        <thead>
                            <tr>
                                <th>Vehicle</th>
                                <th>Current</th>
                                <th>Service due</th>
                                <th>Remaining</th>
                                <th class="w-1"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($dueVehicles->concat($dueSoon) as $vehicle)
                                <tr>
                                    <td><a href="{{ route('owner.vehicles.show', $vehicle) }}" class="fw-semibold">{{ $vehicle->registration_number }}</a></td>
                                    <td>{{ number_format($vehicle->current_odometer_km) }} km</td>
                                    <td>{{ number_format($vehicle->next_service_odometer) }} km</td>
                                    <td class="{{ $vehicle->service_remaining_km <= 0 ? 'text-danger' : 'text-warning' }}">
                                        {{ $vehicle->service_remaining_km <= 0 ? number_format(abs($vehicle->service_remaining_km)).' km overdue' : number_format($vehicle->service_remaining_km).' km' }}
                                    </td>
                                    <td><a href="{{ route('owner.maintenance.create', ['vehicle' => $vehicle->id]) }}" class="btn btn-sm">Schedule</a></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        <div class="card mb-3">
            <div class="card-body">
                <form class="row g-2 align-items-end">
                    <div class="col-md-4">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="">All work orders</option>
                            @foreach(['scheduled', 'in_progress', 'completed', 'cancelled'] as $status)
                                <option value="{{ $status }}" @selected(request('status') === $status)>{{ ucwords(str_replace('_', ' ', $status)) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-auto">
                        <button class="btn">Filter</button>
                    </div>
                    @if(request()->filled('status'))
                        <div class="col-auto">
                            <a href="{{ route('owner.maintenance.index') }}" class="btn btn-ghost-secondary">Clear</a>
                        </div>
                    @endif
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Work orders</h3>
            </div>
            <div class="table-responsive">
                <table class="table table-vcenter card-table">
                    <thead>
                        <tr>
                            <th>Work order</th>
                            <th>Vehicle</th>
                            <th>Schedule</th>
                            <th>Mechanic</th>
                            <th>Status</th>
                            <th>Cost</th>
                            <th class="w-1">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($logs as $log)
                            @php
                                $statusTone = match($log->status) {
                                    'completed' => 'success',
                                    'in_progress' => 'warning',
                                    'cancelled' => 'secondary',
                                    default => 'blue',
                                };
                            @endphp
                            <tr>
                                <td>
                                    <a class="fw-semibold" href="{{ route('owner.maintenance.show', $log) }}">{{ ucwords(str_replace('_', ' ', $log->service_type)) }}</a>
                                    <div class="text-secondary">{{ ucfirst($log->priority) }} priority</div>
                                </td>
                                <td>{{ $log->vehicle?->registration_number ?? 'Vehicle removed' }}</td>
                                <td>{{ $log->scheduled_at?->format('d M Y H:i') ?? 'Not set' }}</td>
                                <td>{{ $log->mechanic?->name ?? 'Unassigned' }}</td>
                                <td><span class="badge bg-{{ $statusTone }}-lt">{{ ucwords(str_replace('_', ' ', $log->status)) }}</span></td>
                                <td>{{ number_format((float) ($log->status === 'completed' ? $log->total_cost : $log->estimated_cost), 2) }}</td>
                                <td>
                                    <div class="btn-list flex-nowrap">
                                        <a href="{{ route('owner.maintenance.show', $log) }}" class="btn btn-sm">Open</a>
                                        @if($log->canBeDeleted())
                                            <form method="POST" action="{{ route('owner.maintenance.destroy', $log) }}" onsubmit="return confirm('Delete this scheduled maintenance work order?')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-sm btn-outline-danger">Delete</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-secondary py-5">No maintenance work orders yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($logs->hasPages())
                <div class="card-footer">{{ $logs->links() }}</div>
            @endif
        </div>
    </div>
</div>
@endsection
