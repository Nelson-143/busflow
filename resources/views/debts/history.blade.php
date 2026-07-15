@extends('layouts.tabler')

@section('title', 'Payment History')

@section('content')

@php
    $currency    = auth()->user()->account->currency;
    $totalPaid   = $payments->sum('amount_paid');
    $balance     = $debt->amount - $debt->amount_paid;
    $paidPercent = $debt->amount > 0 ? min(($debt->amount_paid / $debt->amount) * 100, 100) : 0;
    $isPaid      = $balance <= 0;
    $txnCount    = $payments->count();
    $isOverdue   = !$isPaid && \Carbon\Carbon::parse($debt->due_date)->isPast();
@endphp

{{-- ═══ Page Header ═══ --}}
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">Customer Debts</div>
                <h2 class="page-title">{{ $customerName }}</h2>
                @if($debt->customer_set)
                <p class="text-muted mt-1 mb-0">{{ $debt->customer_set }}</p>
                @endif
            </div>
            <div class="col-auto ms-auto">
                <a href="{{ route('debts.index') }}" class="btn btn-outline-secondary">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/><line x1="5" y1="12" x2="19" y2="12"/><line x1="5" y1="12" x2="11" y2="18"/><line x1="5" y1="12" x2="11" y2="6"/>
                    </svg>
                    Back to Debts
                </a>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">

        {{-- ═══ Overview Cards ═══ --}}
        <div class="row row-deck row-cards mb-4">
            <div class="col-sm-4">
                <div class="card">
                    <div class="card-body">
                        <div class="subheader mb-2">Original Debt</div>
                        <div class="h2 mb-0">{{ $currency }} {{ number_format($debt->amount, 2) }}</div>
                        <div class="text-muted small mt-1">Full debt amount</div>
                    </div>
                </div>
            </div>
            <div class="col-sm-4">
                <div class="card">
                    <div class="card-body">
                        <div class="subheader mb-2">Total Collected</div>
                        <div class="h2 mb-0 text-success">{{ $currency }} {{ number_format($debt->amount_paid, 2) }}</div>
                        <div class="text-muted small mt-1">Across {{ $txnCount }} payment{{ $txnCount !== 1 ? 's' : '' }}</div>
                    </div>
                </div>
            </div>
            <div class="col-sm-4">
                <div class="card">
                    <div class="card-body">
                        <div class="subheader mb-2">Remaining Balance</div>
                        <div class="h2 mb-0 {{ $isPaid ? 'text-success' : 'text-danger' }}">
                            {{ $currency }} {{ number_format($balance, 2) }}
                        </div>
                        <div class="text-muted small mt-1">
                            @if($isPaid)
                                🎉 Fully Paid!
                            @else
                                Due {{ \Carbon\Carbon::parse($debt->due_date)->format('M d, Y') }}
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ═══ Progress Card ═══ --}}
        <div class="card mb-4">
            <div class="card-header">
                <h3 class="card-title">Collection Progress</h3>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted small fw-medium">{{ number_format($paidPercent, 1) }}% collected</span>
                        <span class="text-muted small">{{ $currency }}{{ number_format($balance, 2) }} remaining</span>
                    </div>
                    <div class="progress" style="height: 10px;">
                        <div class="progress-bar bg-success" style="width: {{ $paidPercent }}%"
                            role="progressbar" aria-valuenow="{{ $paidPercent }}" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                    <div class="d-flex justify-content-between mt-1">
                        <span class="text-muted small">{{ $currency }}{{ number_format($debt->amount_paid, 2) }} collected</span>
                        <span class="text-muted small">of {{ $currency }}{{ number_format($debt->amount, 2) }}</span>
                    </div>
                </div>

                @if($isPaid)
                <div class="alert alert-success mb-0">
                    <div class="d-flex align-items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/><circle cx="12" cy="12" r="9"/><path d="M9 12l2 2l4 -4"/>
                        </svg>
                        <div>
                            🎉 <strong>This debt has been fully paid off!</strong>
                            @if($debt->paid_at)
                                Cleared on {{ \Carbon\Carbon::parse($debt->paid_at)->format('M d, Y') }}.
                            @endif
                        </div>
                    </div>
                </div>
                @elseif($isOverdue)
                <div class="alert alert-danger mb-0">
                    <div class="d-flex align-items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/><circle cx="12" cy="12" r="9"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
                        </svg>
                        <div>
                            ⚠ <strong>This debt is overdue</strong> since
                            {{ \Carbon\Carbon::parse($debt->due_date)->format('M d, Y') }}
                            ({{ \Carbon\Carbon::parse($debt->due_date)->diffForHumans() }}).
                            Please follow up with the customer.
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>

        {{-- ═══ Payment History ═══ --}}
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Payment History</h3>
                @if($txnCount > 0)
                <div class="card-options">
                    <span class="badge bg-success-lt text-success">{{ $txnCount }} transaction{{ $txnCount !== 1 ? 's' : '' }}</span>
                </div>
                @endif
            </div>

            @if($payments->isEmpty())
            <div class="card-body">
                <div class="empty">
                    <div class="empty-img">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-lg text-muted" width="64" height="64" viewBox="0 0 24 24" stroke-width="1" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/><rect x="5" y="3" width="14" height="18" rx="2"/><line x1="9" y1="7" x2="15" y2="7"/><line x1="9" y1="11" x2="15" y2="11"/><line x1="9" y1="15" x2="13" y2="15"/>
                        </svg>
                    </div>
                    <p class="empty-title">No payments recorded yet</p>
                    <p class="empty-subtitle text-muted">
                        Go back to the debts list and use the <strong>Pay</strong> button to record the first payment.
                    </p>
                    <div class="empty-action">
                        <a href="{{ route('debts.index') }}" class="btn btn-primary">Go to Debts</a>
                    </div>
                </div>
            </div>
            @else
            <div class="table-responsive">
                <table class="table table-vcenter card-table">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Amount Paid</th>
                            <th>Recorded By</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($payments as $payment)
                        <tr>
                            <td>
                                <div>{{ \Carbon\Carbon::parse($payment->paid_at)->format('d M Y') }}</div>
                                <div class="text-muted small">{{ \Carbon\Carbon::parse($payment->paid_at)->diffForHumans() }}</div>
                            </td>
                            <td>
                                <span class="fw-bold text-success">
                                    {{ $currency }}{{ number_format($payment->amount_paid, 2) }}
                                </span>
                            </td>
                            <td class="text-muted">
                                {{ $payment->account->customer->name ?? 'System' }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="card-footer d-flex align-items-center">
                <div class="me-auto">
                    <span class="text-muted small">
                        Total collected: <strong class="text-success">{{ $currency }}{{ number_format($totalPaid, 2) }}</strong>
                        across <strong>{{ $txnCount }}</strong> transaction{{ $txnCount !== 1 ? 's' : '' }}
                    </span>
                </div>
                @if($isPaid)
                <span class="badge bg-success fs-6">🎉 Fully Cleared!</span>
                @else
                <a href="{{ route('debts.index') }}" class="btn btn-sm btn-primary">Record Another Payment</a>
                @endif
            </div>
            @endif
        </div>

    </div>{{-- /container-xl --}}
</div>{{-- /page-body --}}

@endsection
