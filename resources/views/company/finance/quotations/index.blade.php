@extends('layouts.tabler')

@section('title', 'Quotations')

@section('content')
@php
    $statusTone = fn (?string $status) => match($status) {
        'accepted' => 'success',
        'rejected' => 'danger',
        'quoted', 'pending' => 'warning',
        default => 'secondary',
    };
@endphp

<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">Finance</div>
                <div class="d-flex align-items-center gap-2">
                    <h2 class="page-title mb-0">Quotations</h2>
                    <span class="badge bg-secondary-lt">{{ $quotations->total() }}</span>
                </div>
                <div class="text-secondary">Quotes and proforma invoices prepared from enterprise bookings.</div>
            </div>
            <div class="col-auto">
                <a href="{{ route('dispatcher.shipments.create') }}" class="btn btn-primary">Add quote</a>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        @include('company.finance.partials.flash')

        <div class="row row-cards mb-3">
            <div class="col-sm-6 col-lg-3"><div class="card card-sm"><div class="card-body"><div class="subheader">Quoted</div><div class="h2 mb-0">{{ number_format($stats['total']) }}</div></div></div></div>
            <div class="col-sm-6 col-lg-3"><div class="card card-sm"><div class="card-body"><div class="subheader">Pending acceptance</div><div class="h2 mb-0 text-warning">{{ number_format($stats['pending']) }}</div></div></div></div>
            <div class="col-sm-6 col-lg-3"><div class="card card-sm"><div class="card-body"><div class="subheader">Accepted</div><div class="h2 mb-0 text-success">{{ number_format($stats['accepted']) }}</div></div></div></div>
            <div class="col-sm-6 col-lg-3"><div class="card card-sm"><div class="card-body"><div class="subheader">Converted to invoice</div><div class="h2 mb-0 text-primary">{{ number_format($stats['converted']) }}</div></div></div></div>
        </div>

        <form method="GET" class="card mb-3">
            <div class="card-body row g-2 align-items-end">
                <div class="col-md-5">
                    <label class="form-label">Search</label>
                    <input name="search" value="{{ request('search') }}" class="form-control" placeholder="Order number or customer">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="">All statuses</option>
                        @foreach(['pending', 'quoted', 'accepted', 'rejected'] as $status)
                            <option value="{{ $status }}" @selected(request('status') === $status)>{{ ucfirst($status) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-auto"><button class="btn">Filter</button></div>
            </div>
        </form>

        <div class="card">
            <div class="table-responsive">
                <table class="table table-vcenter card-table">
                    <thead>
                        <tr>
                            <th>Quotation</th>
                            <th>Customer</th>
                            <th>Route</th>
                            <th class="text-end">Amount</th>
                            <th>Status</th>
                            <th>Invoice</th>
                            <th class="w-1">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($quotations as $quote)
                            @php($invoice = $quote->invoices->sortByDesc('created_at')->first())
                            <tr>
                                <td>
                                    <div class="fw-semibold">{{ $quote->order_number }}</div>
                                    <div class="text-secondary small">Sent {{ $quote->quote_sent_at?->format('d M Y') ?? 'Not sent' }}</div>
                                    @if($quote->quote_expires_at)
                                        <div class="text-secondary small">Expires {{ $quote->quote_expires_at->format('d M Y') }}</div>
                                    @endif
                                </td>
                                <td>
                                    <div class="fw-semibold">{{ $quote->customer?->name ?? 'Customer removed' }}</div>
                                    <div class="text-secondary small">{{ $quote->customer?->phone ?: $quote->customer?->email }}</div>
                                </td>
                                <td>
                                    <div>{{ $quote->origin_location }}</div>
                                    <div class="text-secondary">to {{ $quote->destination_location }}</div>
                                </td>
                                <td class="text-end">
                                    <div class="fw-semibold">{{ $quote->currency }} {{ number_format((float) ($quote->quoted_amount ?? $quote->final_amount), 2) }}</div>
                                    @if($quote->quote_breakdown)
                                        <div class="text-secondary small">Tax {{ number_format((float) ($quote->quote_breakdown['tax_amount'] ?? 0), 2) }}</div>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-{{ $statusTone($quote->quote_status) }}-lt">{{ ucwords(str_replace('_', ' ', $quote->quote_status ?? 'draft')) }}</span>
                                    @if($quote->quote_accepted_at)
                                        <div class="text-secondary small">{{ $quote->quote_accepted_at->format('d M Y H:i') }}</div>
                                    @endif
                                </td>
                                <td>
                                    @if($invoice)
                                        <a href="{{ route('finance.invoices.show', $invoice) }}" class="fw-semibold">{{ $invoice->invoice_number }}</a>
                                        <div><span class="badge bg-{{ $invoice->status_badge }}-lt">{{ ucwords(str_replace('_', ' ', $invoice->status)) }}</span></div>
                                    @elseif($quote->quote_status === 'accepted')
                                        <span class="badge bg-orange-lt">Ready to invoice</span>
                                    @else
                                        <span class="text-secondary">Not converted</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-list flex-nowrap">
                                        <a class="btn btn-sm" href="{{ route('dispatcher.shipments.show', $quote) }}">Booking</a>
                                        <a class="btn btn-sm" target="_blank" href="{{ route('finance.quotations.print', [$quote, 'quotation']) }}">Quote</a>
                                        <a class="btn btn-sm" target="_blank" href="{{ route('finance.quotations.print', [$quote, 'proforma']) }}">Proforma</a>
                                        @if(!$invoice && $quote->quote_status === 'accepted')
                                            <a class="btn btn-sm btn-primary" href="{{ route('finance.invoices.create', ['shipment_order_id' => $quote->id]) }}">Invoice</a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-secondary py-5">
                                    No quotations yet. Start from a B2B booking and add pricing there.
                                    <div class="mt-3"><a href="{{ route('dispatcher.shipments.create') }}" class="btn btn-primary btn-sm">Create booking / quote</a></div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="card-footer">{{ $quotations->links() }}</div>
        </div>
    </div>
</div>
@endsection
