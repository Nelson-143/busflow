@extends('layouts.tabler')

@section('title', $invoice->invoice_number)

@section('content')
@php
    $isOverdue = $invoice->balance_due > 0 && $invoice->due_date->isPast() && !in_array($invoice->status, ['paid','cancelled','written_off'], true);
    $paidAmount = max(0, (float) $invoice->total_amount - (float) $invoice->balance_due);
    $paidPercent = (float) $invoice->total_amount > 0 ? min(100, round(($paidAmount / (float) $invoice->total_amount) * 100, 1)) : 0;
@endphp
<style>
    .amount-tile{padding:6px 18px;border-left:1px solid var(--tblr-border-color,#e6e7e9);}
    .amount-tile:first-child{border-left:0;padding-left:0;}
    @media (max-width:767px){
        .amount-tile{border-left:0;border-top:1px solid var(--tblr-border-color,#e6e7e9);padding:12px 0 0;}
        .amount-tile:first-child{border-top:0;}
    }
</style>

<div class="page-header d-print-none"><div class="container-xl"><div class="row g-2 align-items-center"><div class="col"><div class="page-pretitle">Invoice</div><div class="d-flex align-items-center gap-2"><h2 class="page-title mb-0">{{ $invoice->invoice_number }}</h2><span class="badge bg-{{ $isOverdue ? 'danger' : $invoice->status_badge }}-lt">{{ $isOverdue ? 'Overdue' : ucwords(str_replace('_',' ', $invoice->status)) }}</span></div><div class="text-secondary">{{ $invoice->customer?->name }} &middot; {{ $invoice->shipmentOrder?->order_number }}</div></div><div class="col-auto"><div class="btn-list"><a class="btn" target="_blank" href="{{ route('finance.invoices.print', [$invoice, 'full']) }}">PDF preview</a><a class="btn" target="_blank" href="{{ route('finance.invoices.print', [$invoice, 'thermal']) }}">Thermal</a>@if(!in_array($invoice->status,['paid','cancelled','written_off'],true))<form method="POST" action="{{ route('finance.invoices.send',$invoice) }}">@csrf<button class="btn btn-primary">Mark sent</button></form>@endif</div></div></div></div></div>

<div class="page-body"><div class="container-xl">
    @include('company.finance.partials.flash')

    <div class="row row-cards">
        <div class="col-lg-8">
            <div class="card mb-3">
                <div class="card-header"><h3 class="card-title">Invoice details</h3></div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-6 col-md-3 amount-tile">
                            <div class="subheader">Subtotal</div>
                            <div class="h3 mb-0">{{ number_format((float)$invoice->subtotal) }}</div>
                        </div>
                        <div class="col-6 col-md-3 amount-tile">
                            <div class="subheader">Tax</div>
                            <div class="h3 mb-0">{{ number_format((float)$invoice->tax_amount) }}</div>
                        </div>
                        <div class="col-6 col-md-3 amount-tile">
                            <div class="subheader">Total</div>
                            <div class="h3 mb-0">{{ $invoice->currency }} {{ number_format((float)$invoice->total_amount) }}</div>
                        </div>
                        <div class="col-6 col-md-3 amount-tile">
                            <div class="subheader">Balance due</div>
                            <div class="h3 mb-0 {{ $invoice->balance_due > 0 ? ($isOverdue ? 'text-danger' : 'text-warning') : 'text-success' }}">{{ $invoice->currency }} {{ number_format((float)$invoice->balance_due) }}</div>
                        </div>
                    </div>

                    <div class="mt-4">
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-secondary small">Paid to date</span>
                            <strong class="small">{{ $paidPercent }}%</strong>
                        </div>
                        <div class="progress progress-sm">
                            <div class="progress-bar bg-{{ $invoice->balance_due > 0 ? ($isOverdue ? 'danger' : 'warning') : 'success' }}" style="width: {{ $paidPercent }}%"></div>
                        </div>
                    </div>

                    <div class="row g-3 mt-4">
                        <div class="col-md-6">
                            <div class="subheader">Issue date</div>
                            <div class="fw-semibold">{{ $invoice->issue_date->format('M d, Y') }}</div>
                        </div>
                        <div class="col-md-6">
                            <div class="subheader">Due date</div>
                            <div class="fw-semibold {{ $isOverdue ? 'text-danger' : '' }}">
                                {{ $invoice->due_date->format('M d, Y') }}
                                @if($isOverdue)
                                    <span class="text-danger small">&middot; {{ $invoice->due_date->diffForHumans() }}</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Payments</h3>
                    <div class="card-actions"><span class="badge bg-secondary-lt">{{ $invoice->payments->count() }}</span></div>
                </div>
                <div class="list-group list-group-flush">
                    @forelse($invoice->payments as $payment)
                        <div class="list-group-item">
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="fw-semibold">{{ $payment->currency }} {{ number_format((float)$payment->amount) }}</div>
                                <span class="badge bg-success-lt">Paid</span>
                            </div>
                            <div class="text-secondary small">{{ ucwords(str_replace('_',' ',$payment->method)) }} &middot; {{ $payment->paid_at->format('M d, Y') }}</div>
                        </div>
                    @empty
                        <div class="list-group-item text-secondary">No payments recorded.</div>
                    @endforelse
                </div>
                <div class="card-footer"><a href="{{ route('finance.payments.index') }}" class="btn btn-primary w-100">Record payment</a></div>
            </div>
        </div>
    </div>
</div></div>
@endsection
