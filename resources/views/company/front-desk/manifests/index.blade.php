@extends('layouts.tabler')

@section('title', 'Vehicle Loading')

@section('content')
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">Individual parcels</div>
                <h2 class="page-title">Vehicle Loading</h2>
                <div class="text-secondary">Plan a vehicle load, scan only the parcels that physically enter the truck, then dispatch the closed load.</div>
            </div>
            <div class="col-auto">
                <div class="btn-list">
                    <a href="{{ route('front-desk.waybills.create') }}" class="btn">Receive waybill</a>
                    <a href="{{ route('front-desk.manifests.create') }}" class="btn btn-primary">Plan vehicle load</a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        @include('company.front-desk.partials.flash')

        <div class="row row-cards mb-3">
            <div class="col-md-3">
                <a href="{{ route('front-desk.waybills.create') }}" class="card card-sm card-link">
                    <div class="card-body">
                        <div class="subheader">Start</div>
                        <div class="fw-semibold">Receive waybill</div>
                    </div>
                </a>
            </div>
            <div class="col-md-3">
                <a href="{{ route('front-desk.manifests.create') }}" class="card card-sm card-link">
                    <div class="card-body">
                        <div class="subheader">Prepare</div>
                        <div class="fw-semibold">Assign truck and driver</div>
                    </div>
                </a>
            </div>
            <div class="col-md-3">
                <div class="card card-sm">
                    <div class="card-body">
                        <div class="subheader">Load</div>
                        <div class="fw-semibold">Scan parcels into truck</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <a href="{{ route('dispatcher.manifests.index') }}" class="card card-sm card-link">
                    <div class="card-body">
                        <div class="subheader">Send</div>
                        <div class="fw-semibold">Dispatch closed load</div>
                    </div>
                </a>
            </div>
        </div>

        <div class="card">
            <div class="table-responsive">
                <table class="table table-vcenter card-table">
                    <thead>
                        <tr>
                            <th>Load</th>
                            <th>Route</th>
                            <th>Truck and driver</th>
                            <th>Parcels</th>
                            <th>Status</th>
                            <th class="w-1"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($manifests as $manifest)
                            <tr>
                                <td>
                                    <div class="fw-semibold">{{ $manifest->manifest_number }}</div>
                                    <div class="text-secondary">{{ optional($manifest->created_at)->format('M d, H:i') }}</div>
                                </td>
                                <td>
                                    {{ $manifest->origin_location }}
                                    <br>
                                    <span class="text-secondary">to {{ $manifest->destination_location }}</span>
                                </td>
                                <td>
                                    {{ $manifest->vehicle?->registration_number ?? 'No truck' }}
                                    <br>
                                    <span class="text-secondary">{{ $manifest->driver?->name ?? 'No driver' }}</span>
                                </td>
                                <td>
                                    {{ $manifest->waybills_count }} loaded
                                    <br>
                                    <span class="text-secondary">Target: {{ $manifest->expected_packages ?: 'no fixed quantity' }}</span>
                                </td>
                                <td><span class="badge bg-{{ $manifest->status_badge }}-lt">{{ ucwords(str_replace('_', ' ', $manifest->status)) }}</span></td>
                                <td><a href="{{ route('front-desk.manifests.show', $manifest) }}" class="btn btn-sm">Open</a></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-secondary py-4">No vehicle loads have been planned yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="card-footer">{{ $manifests->links() }}</div>
        </div>
    </div>
</div>
@endsection
