@extends('layouts.tabler')

@section('title', 'Dispatcher Maintenance')

@section('content')
<div class="page-header d-print-none"><div class="container-xl"><div class="row g-2 align-items-center"><div class="col"><div class="page-pretitle">Dispatcher</div><h2 class="page-title">Maintenance Alerts</h2></div></div></div></div>
<div class="page-body"><div class="container-xl">
    @include('company.dispatcher.partials.flash')
    <div class="row row-cards">
        <div class="col-lg-5">
            <form method="POST" action="{{ route('dispatcher.maintenance.store') }}" class="card">
                @csrf
                <div class="card-header"><h3 class="card-title">Plan service work</h3></div>
                <div class="card-body">
                    <div class="mb-3"><label class="form-label">Vehicle</label><select name="vehicle_id" class="form-select" required><option value="">Select vehicle</option>@foreach($vehicles as $vehicle)<option value="{{ $vehicle->id }}">{{ $vehicle->registration_number }} · {{ $vehicle->status }}</option>@endforeach</select></div>
                    <div class="mb-3"><label class="form-label">Mechanic</label><select name="mechanic_id" class="form-select"><option value="">Assign later</option>@foreach($mechanics as $mechanic)<option value="{{ $mechanic->id }}">{{ $mechanic->name }}</option>@endforeach</select></div>
                    <div class="row g-2">
                        <div class="col-md-6"><label class="form-label">Work type</label><select name="service_type" class="form-select"><option value="inspection">Check vehicle</option><option value="service_a">Basic service</option><option value="service_b">Full service</option><option value="tire_rotation">Tyre rotation</option><option value="brake_inspection">Brake check</option><option value="repair">Repair</option><option value="emergency_repair">Emergency repair</option></select></div>
                        <div class="col-md-6"><label class="form-label">Urgency</label><select name="priority" class="form-select"><option value="medium">Normal</option><option value="low">Low</option><option value="high">High</option><option value="critical">Very urgent</option></select></div>
                    </div>
                    <div class="mt-3"><label class="form-label">Planned time</label><input type="datetime-local" name="scheduled_at" class="form-control" required></div>
                    <div class="mt-3"><label class="form-label">What needs to be done</label><textarea name="work_requested" class="form-control" rows="3" required></textarea></div>
                    <div class="mt-3"><label class="form-label">Notes for mechanic</label><textarea name="notes" class="form-control" rows="2"></textarea></div>
                </div>
                <div class="card-footer text-end"><button class="btn btn-primary">Schedule</button></div>
            </form>
        </div>
        <div class="col-lg-7">
            <div class="card mb-3">
                <div class="card-header"><h3 class="card-title">Active service alerts</h3></div>
                <div class="list-group list-group-flush">
                    @forelse($alerts as $vehicle)
                        <div class="list-group-item"><div class="fw-semibold">{{ $vehicle->registration_number }} · {{ $vehicle->status }}</div><div class="text-secondary">{{ $vehicle->maintenance_lockout_reason ?: 'Service threshold reached or maintenance status active.' }}</div></div>
                    @empty
                        <div class="list-group-item text-secondary">No maintenance alerts.</div>
                    @endforelse
                </div>
            </div>
            <div class="card"><div class="card-header"><h3 class="card-title">Planned work</h3></div><div class="table-responsive"><table class="table card-table">
                <thead><tr><th>Vehicle</th><th>Work type</th><th>Urgency</th><th>Planned time</th><th>Status</th></tr></thead>
                <tbody>@forelse($logs as $log)<tr><td>{{ $log->vehicle?->registration_number }}</td><td>{{ str_replace('_', ' ', $log->service_type) }}</td><td>{{ ucfirst($log->priority) }}</td><td>{{ optional($log->scheduled_at)->format('M d, H:i') }}</td><td><span class="badge bg-secondary-lt">{{ $log->status }}</span></td></tr>@empty<tr><td colspan="5" class="text-secondary text-center py-4">No scheduled maintenance.</td></tr>@endforelse</tbody>
            </table></div><div class="card-footer">{{ $logs->links() }}</div></div>
        </div>
    </div>
</div></div>
@endsection
