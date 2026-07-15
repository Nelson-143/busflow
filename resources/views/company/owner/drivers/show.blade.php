@extends('layouts.tabler')
@section('title', $driver->name)
@section('content')

<div class="page-header d-print-none">
  <div class="container-xl">
    <div class="row align-items-center">
      <div class="col">
        <div class="page-pretitle">Driver lifecycle</div>
        <h2 class="page-title">{{ $driver->name }}</h2>
      </div>
      <div class="col-auto">
        <div class="btn-list">
          <a href="{{ route('owner.drivers.index') }}" class="btn">Back</a>
          <a href="{{ route('owner.drivers.edit',$driver) }}" class="btn btn-primary">Edit driver</a>
          <form method="POST" action="{{ route('owner.drivers.destroy',$driver) }}"
                onsubmit="return confirm('Archive this driver? Existing trips and expenses stay linked, but the driver leaves the active roster.')">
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

    @if(!$driver->is_ready_for_assignment)
      <div class="alert alert-warning"><strong>Not ready for assignment.</strong> {{ $driver->readiness_reason }}</div>
    @endif

    {{-- Row 1: profile/vehicle/app access + stats/employment/documents --}}
    <div class="row row-cards align-items-start mb-3">
      <div class="col-lg-4">
        <div class="card">
          <div class="card-body text-center">
            <span class="avatar avatar-xl mb-3"
                  style="{{ $driver->passport_photo_url ? "background-image:url('".asset('storage/'.$driver->passport_photo_url)."')" : '' }}">
              {{ !$driver->passport_photo_url ? strtoupper(substr($driver->name,0,2)) : '' }}
            </span>
            <h3>{{ $driver->name }}</h3>
            <div class="text-muted">{{ $driver->employee_number }}</div>
            <div class="mt-3">
              <span class="badge bg-{{ $driver->status_badge }}-lt">{{ ucwords(str_replace('_',' ',$driver->status)) }}</span>
              <span class="badge bg-blue-lt">{{ ucwords(str_replace('_',' ',$driver->availability_status)) }}</span>
            </div>
          </div>
        </div>

        <div class="card mt-3">
          <div class="card-header"><h3 class="card-title">Vehicle assignment</h3></div>
          <div class="card-body">
            @if($driver->currentVehicle?->vehicle)
              <div class="mb-3">
                <div class="text-muted small">Current vehicle</div>
                <a class="h3 text-reset" href="{{ route('owner.vehicles.show',$driver->currentVehicle->vehicle) }}">
                  {{ $driver->currentVehicle->vehicle->registration_number }}
                </a>
              </div>
              <form method="POST" action="{{ route('owner.drivers.unassign-vehicle',$driver) }}">
                @csrf
                <input name="reason" class="form-control mb-2" placeholder="Reason for unassignment">
                <button class="btn btn-outline-danger w-100">Unassign vehicle</button>
              </form>
            @else
              <form method="POST" action="{{ route('owner.drivers.assign-vehicle',$driver) }}">
                @csrf
                <label class="form-label">Available vehicle</label>
                <select name="vehicle_id" class="form-select mb-3" required>
                  <option value="">Select vehicle</option>
                  @foreach($vehicles as $vehicle)
                    <option value="{{ $vehicle->id }}">{{ $vehicle->registration_number }} - {{ ucfirst($vehicle->type) }}</option>
                  @endforeach
                </select>
                <button class="btn btn-primary w-100" @disabled(!$driver->is_ready_for_assignment)>Assign vehicle</button>
              </form>
            @endif
          </div>
        </div>

        <div class="card mt-3">
          <div class="card-header"><h3 class="card-title">Driver app access</h3></div>
          <div class="card-body">
            <div class="mb-2 text-muted">{{ $driver->user?->hasVerifiedEmail() ? 'Email verified' : 'Invite pending' }}</div>
            @if($driver->email)
              <form method="POST" action="{{ route('owner.drivers.resend-invitation',$driver) }}" class="mb-2">
                @csrf
                <button class="btn btn-primary w-100">Resend invitation email</button>
              </form>
            @endif
            <form method="POST" action="{{ route('owner.drivers.pwa',$driver) }}">
              @csrf
              <select name="pwa_status" class="form-select mb-3">
                @foreach(['not_invited','invited','active','disabled'] as $state)
                  <option value="{{ $state }}" @selected($driver->pwa_status===$state)>{{ ucwords(str_replace('_',' ',$state)) }}</option>
                @endforeach
              </select>
              <button class="btn btn-outline-primary w-100">Update app state</button>
            </form>
          </div>
        </div>
      </div>

      <div class="col-lg-8">
        <div class="row row-cards mb-3">
          @foreach([
            ['Completed trips', $performance['completed_trips'], 'blue'],
            ['On-time rate', $performance['on_time_rate'].'%', 'green'],
            ['Fuel efficiency', $performance['fuel_efficiency'].' km/L', 'cyan'],
            ['Fraud flags', $performance['fraud_flags'], 'red'],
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
          <div class="card-header"><h3 class="card-title">Profile and employment</h3></div>
          <div class="card-body">
            <div class="row g-4">
              @foreach([
                'Phone' => $driver->phone,
                'Email' => $driver->email,
                'National ID' => $driver->national_id,
                'Home address' => $driver->home_address,
                'License' => $driver->license_number.' / '.($driver->license_class ?: 'No class'),
                'License expiry' => $driver->license_expiry->format('d M Y'),
                'Employment' => ucwords(str_replace('_',' ',$driver->employment_type)),
                'Hire date' => $driver->hire_date?->format('d M Y'),
                'Daily rate' => number_format($driver->daily_rate,2),
                'Monthly salary' => number_format($driver->monthly_salary,2),
                'Payment method' => ucwords(str_replace('_',' ',$driver->payment_method)),
                'Emergency contact' => $driver->emergency_contact_name ? $driver->emergency_contact_name.' / '.$driver->emergency_contact_phone : null,
              ] as $label => $value)
                <div class="col-md-4">
                  <div class="text-muted small">{{ $label }}</div>
                  <div class="fw-medium">{{ $value ?: 'Not set' }}</div>
                </div>
              @endforeach
            </div>
          </div>
        </div>

        <div class="card mt-3">
          <div class="card-header">
            <div>
              <h3 class="card-title">Optional documents</h3>
              <div class="card-subtitle">Documents support compliance review but are not required to create the driver.</div>
            </div>
          </div>
          <div class="table-responsive">
            <table class="table card-table">
              <thead><tr><th>Document</th><th>Expiry</th><th>Status</th></tr></thead>
              <tbody>
                @forelse($driver->documents as $document)
                  <tr>
                    <td><a href="{{ asset('storage/'.$document->file_url) }}" target="_blank">{{ ucwords(str_replace('_',' ',$document->type)) }}</a></td>
                    <td>{{ $document->expiry_date?->format('d M Y') ?? 'No expiry' }}</td>
                    <td>{{ $document->is_verified ? 'Verified' : 'Uploaded' }}</td>
                  </tr>
                @empty
                  <tr><td colspan="3" class="text-center text-muted py-3">No documents uploaded. This does not block the driver profile.</td></tr>
                @endforelse
              </tbody>
            </table>
          </div>
          <div class="card-body border-top">
            <form method="POST" enctype="multipart/form-data" action="{{ route('owner.drivers.documents.store',$driver) }}">
              @csrf
              <div class="row g-2">
                <div class="col-md-3">
                  <select name="type" class="form-select">
                    @foreach(['license','medical_cert','training_cert','police_clearance'] as $type)
                      <option value="{{ $type }}">{{ ucwords(str_replace('_',' ',$type)) }}</option>
                    @endforeach
                  </select>
                </div>
                <div class="col-md-4"><input type="file" name="document" class="form-control" accept=".pdf,image/*" required></div>
                <div class="col-md-3"><input type="date" name="expiry_date" class="form-control"></div>
                <div class="col-md-2"><button class="btn btn-outline-primary w-100">Upload</button></div>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>

    {{-- Row 2: assignment history + roster status --}}
    <div class="row row-cards align-items-start mb-3">
      <div class="col-lg-8">
        <div class="card">
          <div class="card-header"><h3 class="card-title">Assignment history</h3></div>
          <div class="table-responsive">
            <table class="table card-table">
              <thead><tr><th>Vehicle</th><th>Assigned</th><th>Unassigned</th><th>Reason</th></tr></thead>
              <tbody>
                @forelse($driver->vehicleAssignments as $assignment)
                  <tr>
                    <td>{{ $assignment->vehicle->registration_number }}</td>
                    <td>{{ $assignment->assigned_at->format('d M Y H:i') }}</td>
                    <td>{{ $assignment->unassigned_at?->format('d M Y H:i') ?? 'Current' }}</td>
                    <td>{{ $assignment->unassigned_reason ?: 'Not set' }}</td>
                  </tr>
                @empty
                  <tr><td colspan="4" class="text-center text-muted py-3">No assignment history.</td></tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <div class="col-lg-4">
        <div class="card">
          <div class="card-header"><h3 class="card-title">Change roster status</h3></div>
          <div class="card-body">
            <form method="POST" action="{{ route('owner.drivers.status',$driver) }}">
              @csrf
              <label class="form-label">Status</label>
              <select name="status" class="form-select mb-3">
                @foreach(['active','suspended','on_leave','terminated'] as $status)
                  <option value="{{ $status }}" @selected($driver->status===$status)>{{ ucwords(str_replace('_',' ',$status)) }}</option>
                @endforeach
              </select>
              <label class="form-label">Effective until</label>
              <input type="datetime-local" name="suspended_until" class="form-control mb-3">
              <label class="form-label">Reason</label>
              <textarea name="reason" class="form-control mb-3" rows="3"></textarea>
              <label class="form-check mb-3">
                <input type="checkbox" name="disable_pwa" value="1" class="form-check-input">
                <span class="form-check-label">Disable driver app access</span>
              </label>
              <button class="btn btn-outline-danger w-100">Update status</button>
            </form>
          </div>
        </div>
      </div>
    </div>

    {{-- Row 3: status history (full width) --}}
    <div class="row row-cards">
      <div class="col-12">
        <div class="card">
          <div class="card-header"><h3 class="card-title">Status history</h3></div>
          <div class="table-responsive">
            <table class="table card-table">
              <thead><tr><th>Date</th><th>Change</th><th>Effective until</th><th>Reason</th></tr></thead>
              <tbody>
                @forelse($driver->statusEvents as $event)
                  <tr>
                    <td>{{ $event->created_at->format('d M Y H:i') }}</td>
                    <td>{{ ucwords(str_replace('_',' ',$event->from_status ?? 'new')) }} to {{ ucwords(str_replace('_',' ',$event->to_status)) }}</td>
                    <td>{{ $event->effective_until?->format('d M Y H:i') ?? 'Not set' }}</td>
                    <td>{{ $event->reason ?: 'Not set' }}</td>
                  </tr>
                @empty
                  <tr><td colspan="4" class="text-center text-muted py-3">No status changes recorded.</td></tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

  </div>
</div>
@endsection
