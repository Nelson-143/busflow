@extends('layouts.tabler')

@section('title', 'Subscriptions')

@section('content')
@php
    $status = $tenant->subscription_status ?: 'trialing';
    $statusBadge = match ($status) {
        'active' => 'success',
        'trialing' => 'blue',
        'grace_period' => 'orange',
        'past_due', 'suspended', 'cancelled' => 'danger',
        default => 'secondary',
    };
    $deadline = match ($status) {
        'trialing' => $tenant->trial_ends_at,
        'active' => $tenant->subscription_expires_at,
        'grace_period', 'past_due' => $tenant->grace_ends_at,
        default => null,
    };
    $deadlineAlert = match ($status) {
        'active' => 'success',
        'trialing' => 'info',
        'grace_period' => 'warning',
        'past_due', 'suspended', 'cancelled' => 'danger',
        default => 'info',
    };
    $planColumn = $plans->count() >= 4 ? 'col-xl-3' : 'col-xl-4';
@endphp

<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">Billing</div>
                <h2 class="page-title">Subscription</h2>
                <div class="text-secondary">Choose a plan, submit payment proof, and keep operations active.</div>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
        @if(session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif

        <div class="row row-cards mb-3">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between gap-3 align-items-start">
                            <div>
                                <div class="subheader">Current plan</div>
                                <h2 class="mb-1">{{ $tenant->custom_plan_name ?: \Illuminate\Support\Str::headline($tenant->subscription_plan) }}</h2>
                                <div class="text-secondary">{{ $tenant->billing_cycle === 'annual' ? 'Annual billing' : 'Monthly billing' }}</div>
                            </div>
                            <span class="badge bg-{{ $statusBadge }}-lt">{{ $tenant->subscription_status_label }}</span>
                        </div>
                        <div class="row g-3 mt-2">
                            @if($status === 'trialing')
                                <div class="col-md-6"><div class="subheader">Trial ends</div>{{ $tenant->trial_ends_at?->format('M d, Y') ?? 'Not set' }}</div>
                                <div class="col-md-6"><div class="subheader">After trial</div>{{ $tenant->grace_days ?: 5 }} day grace period</div>
                            @elseif($status === 'active')
                                <div class="col-md-6"><div class="subheader">Paid until</div>{{ $tenant->subscription_expires_at?->format('M d, Y') ?? 'Not active yet' }}</div>
                                <div class="col-md-6"><div class="subheader">Next action</div>Renew before expiry to keep service smooth</div>
                            @elseif(in_array($status, ['grace_period', 'past_due'], true))
                                <div class="col-md-6"><div class="subheader">Grace ends</div>{{ $tenant->grace_ends_at?->format('M d, Y') ?? 'Not set' }}</div>
                                <div class="col-md-6"><div class="subheader">Access</div>Full access until grace ends</div>
                            @else
                                <div class="col-md-6"><div class="subheader">Status</div>{{ $tenant->subscription_status_label }}</div>
                                <div class="col-md-6"><div class="subheader">Access</div>Read-only until renewal</div>
                            @endif
                        </div>
                        @if($deadline)
                            <div class="alert alert-{{ $deadlineAlert }} mt-3 mb-0">
                                {{ $tenant->subscription_status_label }} period ends {{ $deadline->diffForHumans() }}.
                            </div>
                        @endif
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="subheader">Operational access</div>
                        @if($tenant->subscription_blocks_operations)
                            <div class="h3 text-warning">Operations paused</div>
                            <div class="text-secondary">You can view records and renew billing. Creating or updating operational records is blocked until renewal.</div>
                        @else
                            <div class="h3 text-success">Operations active</div>
                            <div class="text-secondary">Your team can continue normal dispatch, waybill, manifest, finance, and driver workflows.</div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="row row-cards">
            @foreach($plans as $plan)
                @php
                    $usesCustomPrice = $tenant->subscription_plan === $plan->key && ($tenant->custom_monthly_price !== null || $tenant->custom_annual_price !== null);
                    $monthlyPrice = $usesCustomPrice && $tenant->custom_monthly_price !== null ? $tenant->custom_monthly_price : $plan->monthly_price;
                    $planName = $tenant->subscription_plan === $plan->key && $tenant->custom_plan_name ? $tenant->custom_plan_name : $plan->name;
                    $isCurrentPlan = $tenant->subscription_plan === $plan->key;
                    $monthlyAction = $isCurrentPlan ? 'Renew monthly' : 'Upgrade monthly';
                    $annualAction = $isCurrentPlan ? 'Renew annual' : 'Upgrade annual';
                @endphp
                <div class="col-md-6 {{ $planColumn }}">
                    <div class="card h-100">
                        <div class="card-body d-flex flex-column">
                            <div class="subheader">{{ $plan->key }}</div>
                            <h3 class="card-title">{{ $planName }}</h3>
                            <div class="text-secondary mb-3">{{ $plan->description }}</div>
                            <div class="h1 mb-1">TZS {{ number_format((float) $monthlyPrice) }}</div>
                            <div class="text-secondary mb-3">per month</div>
                            <div class="mb-3">
                                <div>Users: {{ $plan->user_limit ?: 'Unlimited' }}</div>
                                <div>Vehicles: {{ $plan->vehicle_limit ?: 'Unlimited' }}</div>
                            </div>
                            <div class="mt-auto btn-list">
                                <a href="{{ route('subscriptions.pay', ['subscriptionId' => $plan->id, 'cycle' => 'monthly']) }}" class="btn btn-primary w-100">{{ $monthlyAction }}</a>
                                <a href="{{ route('subscriptions.pay', ['subscriptionId' => $plan->id, 'cycle' => 'annual']) }}" class="btn w-100">{{ $annualAction }}</a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="card mt-3">
            <div class="card-header"><h3 class="card-title">Billing history</h3></div>
            <div class="table-responsive">
                <table class="table table-vcenter card-table">
                    <thead><tr><th>Date</th><th>Plan</th><th>Cycle</th><th>Status</th><th class="text-end">Amount</th><th class="text-end">Document</th></tr></thead>
                    <tbody>
                    @forelse($payments as $payment)
                        <tr>
                            <td>{{ $payment->created_at->format('M d, Y') }}</td>
                            <td>{{ $payment->subscriptionPlan?->name ?? \Illuminate\Support\Str::headline($tenant->subscription_plan) }}</td>
                            <td>{{ ucfirst($payment->billing_cycle ?: 'monthly') }}</td>
                            <td><span class="badge bg-{{ $payment->status === 'completed' ? 'success' : ($payment->status === 'failed' ? 'danger' : 'warning') }}-lt">{{ ucfirst($payment->status) }}</span></td>
                            <td class="text-end">{{ $payment->currency }} {{ number_format((float) $payment->amount) }}</td>
                            <td class="text-end">
                                @if($payment->status === 'completed')
                                    <a href="{{ route('subscriptions.payments.invoice', $payment) }}" target="_blank" class="btn btn-sm">Download invoice</a>
                                @else
                                    <span class="text-secondary">Waiting approval</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-secondary py-4">No subscription payments yet.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
