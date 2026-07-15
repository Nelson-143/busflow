@extends(backpack_view('blank'))

@section('header')
    <div class="container-fluid">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h2 class="mb-1">{{ $title }}</h2>
                <div class="text-muted">Tenant accounts, plans, subscription state, and pending payment proofs.</div>
            </div>
            <a href="{{ backpack_url('tenant/create') }}" class="btn btn-primary">Add tenant</a>
        </div>
    </div>
@endsection

@section('content')
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white">
            <form method="GET" action="{{ backpack_url('tenants') }}" class="row g-2 align-items-center">
                <div class="col-md-8">
                    <h3 class="card-title mb-0">All Tenants</h3>
                </div>
                <div class="col-md-4">
                    <input type="search" name="search" value="{{ $search }}" class="form-control" placeholder="Search company, plan, status">
                </div>
            </form>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Company</th>
                        <th>Plan</th>
                        <th>Subscription</th>
                        <th>Users</th>
                        <th>Vehicles</th>
                        <th>Pending Proofs</th>
                        <th>Latest Payment</th>
                        <th>Paid Until</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tenants as $tenant)
                        @php
                            $latestPayment = $tenant->subscriptionPayments->first();
                            $planName = $tenant->custom_plan_name ?: ($planOptions[$tenant->subscription_plan] ?? \Illuminate\Support\Str::headline($tenant->subscription_plan ?: 'Flow Start'));
                            $statusClass = match ($tenant->subscription_status) {
                                'active', 'trialing' => 'success',
                                'grace_period', 'past_due' => 'warning',
                                'suspended', 'cancelled' => 'danger',
                                default => 'secondary',
                            };
                            $pendingCount = (int) ($tenant->pending_subscription_payments_count ?? 0);
                            $proof = $latestPayment ? data_get($latestPayment->provider_payload, 'proof_path') : null;
                        @endphp
                        <tr>
                            <td>
                                <div class="fw-semibold">{{ $tenant->name }}</div>
                                <div class="text-muted small">{{ $tenant->email ?: $tenant->phone ?: $tenant->slug }}</div>
                            </td>
                            <td>
                                <div>{{ $planName }}</div>
                                @if($tenant->subscription_plan === 'flow_custom')
                                    <div class="text-muted small">
                                        Monthly {{ number_format((float) $tenant->custom_monthly_price, 2) }} /
                                        Annual {{ number_format((float) $tenant->custom_annual_price, 2) }}
                                    </div>
                                @endif
                            </td>
                            <td><span class="badge badge-{{ $statusClass }}">{{ $tenant->subscription_status_label }}</span></td>
                            <td>{{ number_format((int) $tenant->users_count) }}</td>
                            <td>{{ number_format((int) $tenant->vehicles_count) }}</td>
                            <td>
                                <span class="badge badge-{{ $pendingCount > 0 ? 'warning' : 'secondary' }}">{{ $pendingCount }}</span>
                            </td>
                            <td>
                                @if($latestPayment)
                                    <div>{{ $latestPayment->subscriptionPlan?->name ?? $planName }}</div>
                                    <div class="text-muted small">
                                        {{ $latestPayment->currency }} {{ number_format((float) $latestPayment->amount, 2) }}
                                        · {{ \Illuminate\Support\Str::headline($latestPayment->status) }}
                                    </div>
                                    @if($proof)
                                        <a href="{{ route('admin.subscription-payment.proof', $latestPayment) }}" target="_blank" class="small">Open proof</a>
                                    @endif
                                @else
                                    <span class="text-muted">No payments</span>
                                @endif
                            </td>
                            <td>{{ $tenant->subscription_expires_at?->format('Y-m-d') ?? 'Trial / unpaid' }}</td>
                            <td class="text-right">
                                <a href="{{ backpack_url('tenant/'.$tenant->id.'/show') }}" class="btn btn-sm btn-link">View</a>
                                <a href="{{ backpack_url('tenant/'.$tenant->id.'/edit') }}" class="btn btn-sm btn-link">Edit</a>
                                @if($latestPayment)
                                    <a href="{{ backpack_url('subscription-payments/'.$latestPayment->id.'/review') }}" class="btn btn-sm btn-link">Payment</a>
                                    @if($latestPayment->status === 'pending')
                                        <form method="POST" action="{{ backpack_url('subscription-payment/'.$latestPayment->id.'/approve') }}" class="d-inline" onsubmit="return confirm('Approve this subscription payment and activate the tenant?')">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-success">Approve</button>
                                        </form>
                                    @endif
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted py-4">No tenants found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($tenants->hasPages())
            <div class="card-footer bg-white">
                {{ $tenants->links() }}
            </div>
        @endif
    </div>
@endsection
