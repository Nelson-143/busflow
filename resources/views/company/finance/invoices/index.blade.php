@extends('layouts.tabler')

@section('title', 'Invoices')

@section('content')
@php
    $statusOptions = ['draft','sent','viewed','paid','overdue','cancelled','written_off'];
@endphp
<style>
    .status-pills .btn{border-radius:30px;}
</style>

<div class="page-header d-print-none"><div class="container-xl"><div class="row g-2 align-items-center"><div class="col"><div class="page-pretitle">Finance</div><div class="d-flex align-items-center gap-2"><h2 class="page-title mb-0">Invoices Management</h2><span class="badge bg-secondary-lt">{{ $invoices->total() }}</span></div></div><div class="col-auto"><a href="{{ route('finance.invoices.create') }}" class="btn btn-primary">Create invoice</a></div></div></div></div>

<div class="page-body"><div class="container-xl">
    @include('company.finance.partials.flash')

    <div class="card mb-3">
        <div class="card-body">
            <form method="GET" class="row g-2 align-items-center mb-3">
                <div class="col-md"><input name="search" value="{{ request('search') }}" class="form-control" placeholder="Search invoice or customer"></div>
                @if(request('status'))
                    <input type="hidden" name="status" value="{{ request('status') }}">
                @endif
                <div class="col-auto"><button class="btn">Search</button></div>
            </form>
            <div class="btn-group status-pills flex-wrap" role="group">
                <a href="{{ request()->fullUrlWithoutQuery('status') }}" class="btn btn-sm {{ request('status') ? '' : 'btn-primary' }}">All</a>
                @foreach($statusOptions as $status)
                    <a href="{{ request()->fullUrlWithQuery(['status' => $status]) }}" class="btn btn-sm {{ request('status') === $status ? 'btn-primary' : '' }}">{{ ucfirst(str_replace('_',' ',$status)) }}</a>
                @endforeach
            </div>
        </div>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-vcenter card-table table-hover">
                <thead>
                    <tr>
                        <th>Invoice</th>
                        <th>Customer</th>
                        <th>Due</th>
                        <th>Status</th>
                        <th class="text-end">Total</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($invoices as $invoice)
                        @php
                            $isOverdue = (float) $invoice->balance_due > 0 && $invoice->due_date->isPast() && !in_array($invoice->status, ['paid','cancelled','written_off'], true);
                        @endphp
                        <tr>
                            <td>
                                <div class="fw-semibold">{{ $invoice->invoice_number }}</div>
                                <div class="text-secondary">{{ $invoice->shipmentOrder?->order_number }}</div>
                            </td>
                            <td>{{ $invoice->customer?->name }}</td>
                            <td>
                                <div>{{ $invoice->due_date->format('M d, Y') }}</div>
                                <div class="small {{ $isOverdue ? 'text-danger' : 'text-secondary' }}">
                                    {{ $isOverdue ? $invoice->due_date->diffForHumans() : $invoice->due_date->diffForHumans(null, true).' left' }}
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-{{ $isOverdue ? 'danger' : $invoice->status_badge }}-lt">{{ $isOverdue ? 'Overdue' : str_replace('_',' ',$invoice->status) }}</span>
                            </td>
                            <td class="text-end">
                                <div class="fw-semibold">{{ $invoice->currency }} {{ number_format((float)$invoice->total_amount) }}</div>
                                @if((float) $invoice->balance_due > 0 && (float) $invoice->balance_due < (float) $invoice->total_amount)
                                    <div class="text-secondary small">{{ number_format((float)$invoice->balance_due) }} due</div>
                                @endif
                            </td>
                            <td>
                                <div class="btn-list flex-nowrap">
                                    <a class="btn btn-sm" href="{{ route('finance.invoices.show',$invoice) }}">Open</a>
                                    <a class="btn btn-sm" target="_blank" href="{{ route('finance.invoices.print', [$invoice, 'thermal']) }}">Print</a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-secondary py-5">
                                <div class="mb-2">No invoices found.</div>
                                <a href="{{ route('finance.invoices.create') }}" class="btn btn-primary btn-sm">Create your first invoice</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer">{{ $invoices->links() }}</div>
    </div>
</div></div>
@endsection
