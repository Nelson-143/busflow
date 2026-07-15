@extends('layouts.tabler')
@section('title', $customer->name)
@section('content')
@php($profile = $customer->profile)

<div class="page-header d-print-none">
  <div class="container-xl">
    <div class="row align-items-center">
      <div class="col">
        <div class="page-pretitle">{{ $customer->type==='company' ? 'B2B corporate account' : 'B2C walk-in customer' }}</div>
        <h2 class="page-title">{{ $customer->name }}</h2>
      </div>
      <div class="col-auto">
        <div class="btn-list">
          <a href="{{ route('owner.customers.index') }}" class="btn">Back</a>
          <a href="{{ route('owner.customers.edit',$customer) }}" class="btn btn-primary">Edit customer</a>
          <form method="POST" action="{{ route('owner.customers.destroy',$customer) }}"
                onsubmit="return confirm('Archive this customer account? Existing records stay linked, but the customer will leave the active list.')">
            @csrf @method('DELETE')
            <button class="btn btn-outline-danger">Archive</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="page-body">
  <div class="container-xl">

    @if(session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($customer->is_credit_on_hold)
      <div class="alert alert-danger">
        <strong>Account on hold.</strong> New B2B bookings should be blocked until {{ $customer->credit_hold_until->format('d M Y') }}.
        {{ $profile?->credit_hold_notes }}
      </div>
    @endif

    {{-- Row 1: profile + stats/details --}}
    <div class="row row-cards align-items-start mb-3">
      <div class="col-lg-4">
        <div class="card">
          <div class="card-body">
            <span class="badge bg-{{ $customer->type==='company' ? 'blue' : 'green' }}-lt mb-3">
              {{ $customer->type==='company' ? 'B2B Corporate' : 'B2C Individual' }}
            </span>
            <h3>{{ $customer->name }}</h3>
            <div class="text-muted mb-3">{{ $customer->address ?: ($profile?->city ?: 'No address set') }}</div>
            <div class="row g-3">
              <div class="col-6">
                <div class="text-muted small">Portal</div>
                <div class="fw-medium">{{ $customer->portal_access ? 'Enabled' : 'Disabled' }}</div>
              </div>
              <div class="col-6">
                <div class="text-muted small">Credit rating</div>
                <div class="fw-medium">{{ $customer->credit_rating }}</div>
              </div>
              <div class="col-6">
                <div class="text-muted small">Shipments</div>
                <div class="fw-medium">{{ $customer->shipment_orders_count }}</div>
              </div>
              <div class="col-6">
                <div class="text-muted small">Account manager</div>
                <div class="fw-medium">{{ $profile?->accountManager?->name ?: 'Not assigned' }}</div>
              </div>
            </div>
          </div>
        </div>

        @if($customer->type==='company')
          <div class="card mt-3">
            <div class="card-header">
              <h3 class="card-title">{{ $customer->is_credit_on_hold ? 'Release hold' : 'Place on hold' }}</h3>
            </div>
            <div class="card-body">
              @if($customer->is_credit_on_hold)
                <form method="POST" action="{{ route('owner.customers.release-hold',$customer) }}">
                  @csrf
                  <button class="btn btn-success w-100">Release credit hold</button>
                </form>
              @else
                <form method="POST" action="{{ route('owner.customers.hold',$customer) }}">
                  @csrf
                  <label class="form-label required">Hold until</label>
                  <input type="date" name="credit_hold_until" class="form-control mb-3" required>
                  <label class="form-label">Customer note</label>
                  <textarea name="notes" class="form-control mb-3" rows="3" placeholder="Reason shared with finance or customer service"></textarea>
                  <button class="btn btn-outline-danger w-100">Place account on hold</button>
                </form>
              @endif
            </div>
          </div>
        @endif
      </div>

      <div class="col-lg-8">
        <div class="row row-cards mb-3">
          @foreach([
            ['Outstanding', number_format($customer->outstanding_balance,2), 'red'],
            ['Credit available', number_format($customer->credit_available,2), 'green'],
            ['Credit limit', number_format($customer->credit_limit,2), 'blue'],
            ['Payment terms', $profile?->payment_terms_type ? ucwords(str_replace('_',' ',$profile->payment_terms_type)) : $customer->payment_terms_days.' days', 'cyan'],
          ] as [$label, $value, $color])
            <div class="col-md-3">
              <div class="card">
                <div class="card-body">
                  <div class="subheader">{{ $label }}</div>
                  <div class="h2 text-{{ $color }} mb-0">{{ $value }}</div>
                </div>
              </div>
            </div>
          @endforeach
        </div>

        <div class="card">
          <div class="card-header"><h3 class="card-title">Account details</h3></div>
          <div class="card-body">
            <div class="row g-4">
              @foreach([
                'Contact person' => $profile?->contact_person,
                'Title' => $profile?->contact_title,
                'Phone' => $customer->phone,
                'Alternative phone' => $profile?->alternative_phone,
                'Email' => $customer->email,
                'Registration number' => $profile?->registration_number,
                'Tax ID' => $customer->tax_id,
                'Industry' => $profile?->industry,
                'Website' => $profile?->website,
                'Default origin' => $profile?->default_origin,
                'Default destination' => $profile?->default_destination,
                'Special instructions' => $profile?->special_instructions,
              ] as $label => $value)
                <div class="col-md-4">
                  <div class="text-muted small">{{ $label }}</div>
                  <div class="fw-medium">{{ $value ?: 'Not set' }}</div>
                </div>
              @endforeach
            </div>
          </div>
        </div>
      </div>
    </div>

    {{-- Row 2: rate cards (B2B only) --}}
    @if($customer->type==='company')
      <div class="row row-cards align-items-start mb-3">
        <div class="col-lg-8">
          <div class="card">
            <div class="card-header">
              <div>
                <h3 class="card-title">Customer rate cards</h3>
                <div class="card-subtitle">Negotiated B2B rates used when quoting shipments.</div>
              </div>
            </div>
            <div class="table-responsive">
              <table class="table card-table">
                <thead>
                  <tr><th>Route</th><th>Cargo</th><th>Rates</th><th>Effective</th></tr>
                </thead>
                <tbody>
                  @forelse($customer->rateCards as $rate)
                    <tr>
                      <td>{{ $rate->origin_region ?: 'Any origin' }} to {{ $rate->destination_region ?: 'Any destination' }}</td>
                      <td>{{ ucfirst($rate->cargo_type) }}</td>
                      <td>
                        {{ $rate->rate_per_km ? number_format($rate->rate_per_km,2).' / km' : '-' }}
                        <div class="text-muted">
                          {{ $rate->rate_per_kg ? number_format($rate->rate_per_kg,2).' / kg' : '' }}
                          {{ $rate->fuel_surcharge_percent ? 'Fuel '.$rate->fuel_surcharge_percent.'%' : '' }}
                        </div>
                      </td>
                      <td>{{ $rate->effective_from->format('d M Y') }} to {{ $rate->effective_to?->format('d M Y') ?? 'Open' }}</td>
                    </tr>
                  @empty
                    <tr><td colspan="4" class="text-center text-muted py-3">No customer-specific rate cards yet.</td></tr>
                  @endforelse
                </tbody>
              </table>
            </div>
          </div>
        </div>

        <div class="col-lg-4">
          <div class="card">
            <div class="card-header"><h3 class="card-title">Add rate card</h3></div>
            <div class="card-body">
              <form method="POST" action="{{ route('owner.customers.rate-cards.store',$customer) }}">
                @csrf
                <label class="form-label">Pickup region</label>
                <input name="origin_region" class="form-control mb-2" placeholder="Dar es Salaam">
                <label class="form-label">Delivery region</label>
                <input name="destination_region" class="form-control mb-2" placeholder="Kigali">
                <label class="form-label required">Goods type</label>
                <select name="cargo_type" class="form-select mb-2">
                  @foreach(['electronics','agriculture','construction','fuel','general'] as $cargo)
                    <option value="{{ $cargo }}">{{ ucfirst($cargo) }}</option>
                  @endforeach
                </select>
                <div class="row g-2">
                  <div class="col-6"><label class="form-label">Per km</label><input type="number" step=".01" name="rate_per_km" class="form-control"></div>
                  <div class="col-6"><label class="form-label">Per kg</label><input type="number" step=".01" name="rate_per_kg" class="form-control"></div>
                  <div class="col-6"><label class="form-label">Fuel %</label><input type="number" step=".01" name="fuel_surcharge_percent" value="0" class="form-control"></div>
                  <div class="col-6"><label class="form-label">Min charge</label><input type="number" step=".01" name="min_charge" class="form-control"></div>
                  <div class="col-6"><label class="form-label required">From</label><input type="date" name="effective_from" value="{{ now()->toDateString() }}" class="form-control" required></div>
                  <div class="col-6"><label class="form-label">To</label><input type="date" name="effective_to" class="form-control"></div>
                </div>
                <button class="btn btn-outline-primary w-100 mt-3">Save rate</button>
              </form>
            </div>
          </div>
        </div>
      </div>
    @endif

    {{-- Row 3: invoices + lifecycle --}}
    <div class="row row-cards align-items-start">
      <div class="col-lg-8">
        <div class="card">
          <div class="card-header"><h3 class="card-title">Recent invoices</h3></div>
          <div class="table-responsive">
            <table class="table card-table">
              <thead><tr><th>Invoice</th><th>Due</th><th>Status</th><th>Amount</th></tr></thead>
              <tbody>
                @forelse($customer->invoices as $invoice)
                  <tr>
                    <td>{{ $invoice->invoice_number }}</td>
                    <td>{{ $invoice->due_date->format('d M Y') }}</td>
                    <td><span class="badge bg-{{ $invoice->status_badge }}-lt">{{ ucwords(str_replace('_',' ',$invoice->status)) }}</span></td>
                    <td>{{ number_format($invoice->total_amount,2) }} {{ $invoice->currency }}</td>
                  </tr>
                @empty
                  <tr><td colspan="4" class="text-center text-muted py-3">No invoices for this customer yet.</td></tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <div class="col-lg-4">
        <div class="card">
          <div class="card-header"><h3 class="card-title">Lifecycle history</h3></div>
          <div class="card-body">
            @forelse($customer->events as $event)
              <div class="border-bottom pb-2 mb-2">
                <div class="fw-medium">{{ ucwords(str_replace('_',' ',$event->event_type)) }}</div>
                <div class="text-muted small">{{ $event->created_at->format('d M Y H:i') }}</div>
                <div class="small">{{ $event->notes }}</div>
              </div>
            @empty
              <div class="text-muted">No account events recorded.</div>
            @endforelse
          </div>
        </div>
      </div>
    </div>

  </div>
</div>
@endsection
