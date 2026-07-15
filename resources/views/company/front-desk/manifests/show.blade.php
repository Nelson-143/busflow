@extends('layouts.tabler')

@section('title', $manifest->manifest_number)

@section('content')
@php
    $isEditable = ! in_array($manifest->status, ['closed', 'dispatched', 'cancelled'], true);
@endphp

<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">Vehicle load</div>
                <h2 class="page-title">{{ $manifest->manifest_number }}</h2>
                <div class="text-secondary">{{ $manifest->origin_location }} to {{ $manifest->destination_location }}</div>
            </div>
            <div class="col-auto">
                <div class="btn-list">
                    <a href="{{ route('front-desk.manifests.index') }}" class="btn">All loads</a>
                    @if($manifest->status === 'closed')
                        <a href="{{ route('dispatcher.manifests.index') }}" class="btn btn-primary">Dispatch this load</a>
                    @endif
                    @if($isEditable)
                        <form method="POST" action="{{ route('front-desk.manifests.close', $manifest) }}">
                            @csrf
                            <button class="btn btn-primary">Close load</button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        @include('company.front-desk.partials.flash')

        <div class="row row-cards">
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Load state</h3>
                        <span class="badge bg-{{ $manifest->status_badge }}-lt ms-auto">{{ ucwords(str_replace('_', ' ', $manifest->status)) }}</span>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-6">
                                <div class="subheader">Truck</div>
                                <div class="fw-semibold">{{ $manifest->vehicle?->registration_number ?? 'Not assigned' }}</div>
                            </div>
                            <div class="col-6">
                                <div class="subheader">Driver</div>
                                <div class="fw-semibold">{{ $manifest->driver?->name ?? 'Not assigned' }}</div>
                            </div>
                            <div class="col-6">
                                <div class="subheader">Target</div>
                                <div>{{ $manifest->expected_packages ?: 'No fixed quantity' }}</div>
                            </div>
                            <div class="col-6">
                                <div class="subheader">Closed</div>
                                <div>{{ optional($manifest->closed_at)->format('M d, H:i') ?? 'Not closed' }}</div>
                            </div>
                        </div>

                        @if($manifest->status === 'closed')
                            <div class="alert alert-success mt-3 mb-0">
                                <div class="fw-semibold">This vehicle load is closed.</div>
                                <div class="text-secondary">Only scanned parcels are part of this load. Waiting parcels stay available for the next truck.</div>
                            </div>
                        @elseif($manifest->status === 'dispatched')
                            <div class="alert alert-primary mt-3 mb-0">
                                <div class="fw-semibold">This load has been dispatched.</div>
                                <div class="text-secondary">Open the trip to track movement, stops and delivery proof.</div>
                            </div>
                        @else
                            <div class="alert alert-info mt-3 mb-0">
                                <div class="fw-semibold">Scan what enters the truck.</div>
                                <div class="text-secondary">When the truck is full or ready, close the load. Unscanned waybills are not lost; they remain waiting.</div>
                            </div>
                        @endif
                    </div>
                </div>

                @if($isEditable)
                    <form method="POST" action="{{ route('front-desk.manifests.assignment', $manifest) }}" class="card mt-3">
                        @csrf
                        <div class="card-header"><h3 class="card-title">Change truck or driver</h3></div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-12">
                                    <label class="form-label required">Truck</label>
                                    <select name="vehicle_id" class="form-select" required>
                                        <option value="">Select truck</option>
                                        @foreach($vehicles as $vehicle)
                                            <option value="{{ $vehicle->id }}" @selected($manifest->vehicle_id === $vehicle->id)>
                                                {{ $vehicle->registration_number }}
                                                @if($vehicle->capacity_kg) · {{ number_format((float) $vehicle->capacity_kg) }} kg @endif
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label class="form-label required">Driver</label>
                                    <select name="driver_id" class="form-select" required>
                                        <option value="">Select driver</option>
                                        @foreach($drivers as $driver)
                                            <option value="{{ $driver->id }}" @selected($manifest->driver_id === $driver->id)>{{ $driver->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer text-end"><button class="btn">Update assignment</button></div>
                    </form>
                @endif
            </div>
            <div class="col-lg-8">
                @livewire('manifest-scanner', ['manifest' => $manifest], key('manifest-scanner-'.$manifest->id))
            </div>
        </div>
    </div>
</div>
@endsection
