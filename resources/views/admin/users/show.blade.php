@extends(backpack_view('blank'))

@section('header')
    <div class="container-fluid">
        <h2>User Details <small>{{ $user->name }}</small></h2>
    </div>
@endsection

@section('content')
@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="row">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white">
                <h3 class="card-title mb-0">User Information</h3>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <div class="text-muted small">Name</div>
                        <div class="font-weight-bold">{{ $user->name }}</div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="text-muted small">Email</div>
                        <div class="font-weight-bold">{{ $user->email }}</div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="text-muted small">Phone</div>
                        <div class="font-weight-bold">{{ $user->phone ?? 'Not set' }}</div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="text-muted small">Role</div>
                        <span class="badge badge-info">{{ \Illuminate\Support\Str::headline($user->role) }}</span>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="text-muted small">Company</div>
                        <div class="font-weight-bold">{{ $user->tenant->name ?? 'Platform' }}</div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="text-muted small">Status</div>
                        <span class="badge badge-{{ $user->is_active ? 'success' : 'danger' }}">
                            {{ $user->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="text-muted small">Email Verified</div>
                        <div class="font-weight-bold">{{ $user->email_verified_at?->format('Y-m-d H:i') ?? 'Not verified' }}</div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="text-muted small">Last Login</div>
                        <div class="font-weight-bold">{{ $user->last_login_at?->format('Y-m-d H:i') ?? 'Never' }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-header bg-white">
                <h3 class="card-title mb-0">Account Access</h3>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.custom-users.toggle-access', $user->id) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn {{ $user->is_active ? 'btn-danger' : 'btn-success' }} btn-block">
                        {{ $user->is_active ? 'Disable User' : 'Enable User' }}
                    </button>
                </form>
                <form action="{{ route('admin.custom-users.resend-invitation', $user->id) }}" method="POST" class="mt-2">
                    @csrf
                    <button type="submit" class="btn btn-outline-primary btn-block">
                        Resend Invitation
                    </button>
                </form>
            </div>
        </div>

        @if($user->tenant)
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white">
                    <h3 class="card-title mb-0">Tenant Subscription</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.custom-users.subscription', $user->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="form-group">
                            <label>Plan</label>
                            <select name="subscription_plan" class="form-control">
                                @foreach(['flow_start' => 'Flow Start', 'flow_scale' => 'Flow Scale', 'flow_core' => 'Flow Core', 'flow_custom' => 'Flow Custom'] as $plan => $label)
                                    <option value="{{ $plan }}" @selected($user->tenant->subscription_plan === $plan)>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Status</label>
                            <select name="subscription_status" class="form-control">
                                @foreach(['trialing' => 'Trialing', 'active' => 'Active', 'past_due' => 'Past due', 'grace_period' => 'Grace period', 'suspended' => 'Suspended', 'cancelled' => 'Cancelled'] as $status => $label)
                                    <option value="{{ $status }}" @selected($user->tenant->subscription_status === $status)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Custom plan name</label>
                            <input name="custom_plan_name" class="form-control" value="{{ $user->tenant->custom_plan_name }}">
                        </div>
                        <div class="form-group">
                            <label>Custom monthly price</label>
                            <input type="number" step="0.01" min="0" name="custom_monthly_price" class="form-control" value="{{ $user->tenant->custom_monthly_price }}">
                        </div>
                        <div class="form-group">
                            <label>Custom annual price</label>
                            <input type="number" step="0.01" min="0" name="custom_annual_price" class="form-control" value="{{ $user->tenant->custom_annual_price }}">
                        </div>
                        <div class="form-group">
                            <label>Subscription Expiry</label>
                            <input type="datetime-local" name="subscription_expires_at" class="form-control"
                                value="{{ $user->tenant->subscription_expires_at?->format('Y-m-d\TH:i') }}">
                        </div>
                        <div class="mb-3">
                            <div class="text-muted small">Pending subscription proofs</div>
                            <div class="font-weight-bold">{{ $user->tenant->subscriptionPayments->where('status', 'pending')->count() }}</div>
                        </div>
                        <button class="btn btn-primary btn-block" type="submit">Save Subscription</button>
                    </form>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
