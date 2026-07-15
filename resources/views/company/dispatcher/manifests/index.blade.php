@extends('layouts.tabler')

@section('title', 'Dispatch Manifests')

@section('content')
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">LTL dispatch</div>
                <h2 class="page-title">Closed Vehicle Loads</h2>
                <div class="text-secondary">Send closed individual parcel loads, or add enterprise shipments when you intentionally want a mixed LTL trip.</div>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        @include('company.dispatcher.partials.flash')
        <div class="card">
            <div class="table-responsive">
                <table class="table table-vcenter card-table">
                    <thead>
                        <tr>
                            <th>Manifest</th>
                            <th>Route</th>
                            <th>Consignments</th>
                            <th>Status</th>
                            <th style="min-width:520px">Dispatch</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse($manifests as $manifest)
                        <tr>
                            <td>
                                <div class="fw-semibold">{{ $manifest->manifest_number }}</div>
                                <div class="text-secondary">{{ $manifest->created_at?->format('M d, H:i') }}</div>
                            </td>
                            <td>{{ $manifest->origin_location }}<br><span class="text-secondary">to {{ $manifest->destination_location }}</span></td>
                            <td>
                                <div>{{ $manifest->waybills_count }} individual</div>
                                <div class="text-secondary">{{ $manifest->shipment_orders_count }} enterprise</div>
                                @if($manifest->vehicle || $manifest->driver)
                                    <div class="small text-secondary mt-1">
                                        {{ $manifest->vehicle?->registration_number ?? 'No truck' }} · {{ $manifest->driver?->name ?? 'No driver' }}
                                    </div>
                                @endif
                            </td>
                            <td><span class="badge bg-{{ $manifest->status_badge }}-lt">{{ $manifest->status }}</span></td>
                            <td>
                                @if(!in_array($manifest->status, ['dispatched', 'cancelled'], true))
                                    <form method="POST" action="{{ route('dispatcher.manifests.shipments.store', $manifest) }}" class="row g-2 mb-2">
                                        @csrf
                                        <div class="col-md-9">
                                            <select name="shipment_order_id" class="form-select form-select-sm">
                                                <option value="">Add enterprise shipment to this load</option>
                                                @foreach($pendingEnterpriseShipments as $shipment)
                                                    <option value="{{ $shipment->id }}">{{ $shipment->order_number }} · {{ $shipment->customer?->name }} · {{ $shipment->destination_location }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-3"><button class="btn btn-sm w-100">Add</button></div>
                                    </form>
                                @endif
                                @if($manifest->shipmentOrders->isNotEmpty())
                                    <div class="mb-2">
                                        @foreach($manifest->shipmentOrders as $shipment)
                                            <div class="small text-secondary">{{ $shipment->order_number }} · {{ $shipment->customer?->name }} · {{ number_format((float)$shipment->weight_kg, 2) }} kg</div>
                                        @endforeach
                                    </div>
                                @endif
                                @if($manifest->can_dispatch)
                                    <form method="POST" action="{{ route('dispatcher.manifests.dispatch', $manifest) }}" class="row g-2">
                                        @csrf
                                        <div class="col-12"><div class="small text-secondary">Use the assigned truck and driver, or choose a different pair before sending.</div></div>
                                        <div class="col-md-6"><select name="vehicle_id" class="form-select form-select-sm" required><option value="">Vehicle</option>@foreach($vehicles as $vehicle)<option value="{{ $vehicle->id }}" @selected($manifest->vehicle_id === $vehicle->id)>{{ $vehicle->registration_number }}</option>@endforeach</select></div>
                                        <div class="col-md-6"><select name="driver_id" class="form-select form-select-sm" required><option value="">Driver</option>@foreach($drivers as $driver)<option value="{{ $driver->id }}" @selected($manifest->driver_id === $driver->id)>{{ $driver->name }}</option>@endforeach</select></div>
                                        <div class="col-md-5"><input type="datetime-local" name="planned_departure" class="form-control form-control-sm" required></div>
                                        <div class="col-md-5"><input type="datetime-local" name="planned_arrival" class="form-control form-control-sm"></div>
                                        <div class="col-md-2"><button class="btn btn-sm btn-primary w-100">Send</button></div>
                                    </form>
                                @elseif($manifest->trip)
                                    <a href="{{ route('dispatcher.trips.show', $manifest->trip) }}" class="btn btn-sm">Open {{ $manifest->trip->trip_number }}</a>
                                @else
                                    <span class="text-secondary">Close the vehicle load before dispatch.</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-secondary py-5">No manifests found.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
            <div class="card-footer">{{ $manifests->links() }}</div>
        </div>
    </div>
</div>
@endsection
