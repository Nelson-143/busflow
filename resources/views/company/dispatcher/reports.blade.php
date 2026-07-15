@extends('layouts.tabler')

@section('title', 'Dispatcher Reports')

@section('content')
<div class="page-header d-print-none"><div class="container-xl"><div class="row g-2 align-items-center"><div class="col"><div class="page-pretitle">Dispatcher</div><h2 class="page-title">Operational Reports</h2></div></div></div></div>
<div class="page-body"><div class="container-xl">
    <div class="row row-cards">
        <div class="col-sm-6 col-lg-3"><div class="card card-sm"><div class="card-body"><div class="subheader">Scheduled today</div><div class="h1">{{ $scheduledToday }}</div></div></div></div>
        <div class="col-sm-6 col-lg-3"><div class="card card-sm"><div class="card-body"><div class="subheader">Completed today</div><div class="h1">{{ $completedToday }}</div></div></div></div>
        <div class="col-sm-6 col-lg-3"><div class="card card-sm"><div class="card-body"><div class="subheader">Pending expenses</div><div class="h1">{{ $pendingExpenses }}</div></div></div></div>
        <div class="col-sm-6 col-lg-3"><div class="card card-sm"><div class="card-body"><div class="subheader">Open statuses</div><div class="h1">{{ $statusCounts->sum() }}</div></div></div></div>
        <div class="col-lg-6"><div class="card"><div class="card-header"><h3 class="card-title">Trip Status Breakdown</h3></div><div class="card-body">@forelse($statusCounts as $status => $total)<div class="mb-3"><div class="d-flex justify-content-between"><span>{{ str_replace('_', ' ', ucfirst($status)) }}</span><span>{{ $total }}</span></div><div class="progress"><div class="progress-bar" style="width: {{ max(5, ($total / max(1, $statusCounts->sum())) * 100) }}%"></div></div></div>@empty<div class="text-secondary">No trips recorded.</div>@endforelse</div></div></div>
        <div class="col-lg-6"><div class="card"><div class="card-header"><h3 class="card-title">Fuel Efficiency Watch</h3></div><div class="table-responsive"><table class="table card-table"><thead><tr><th>Truck</th><th>Trip</th><th>Km/L</th></tr></thead><tbody>@forelse($fuelTrips as $trip)<tr><td>{{ $trip->vehicle?->registration_number }}</td><td>{{ $trip->trip_number }}</td><td>{{ $trip->actual_distance_km && $trip->fuel_consumed_liters ? number_format((float) $trip->actual_distance_km / max(1, (float) $trip->fuel_consumed_liters), 2) : 'Pending' }}</td></tr>@empty<tr><td colspan="3" class="text-secondary text-center py-4">No fuel data yet.</td></tr>@endforelse</tbody></table></div></div></div>
    </div>
</div></div>
@endsection
