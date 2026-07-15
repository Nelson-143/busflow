@extends('layouts.tabler')

@section('title', 'Dispatcher Expenses')

@section('content')
@php($currency = auth()->user()->tenant?->settings['currency'] ?? 'TZS')
<div class="page-header d-print-none"><div class="container-xl"><div class="row g-2 align-items-center"><div class="col"><div class="page-pretitle">Dispatcher</div><h2 class="page-title">Expense Approval</h2><div class="text-secondary">Approval limit: {{ $currency }} {{ number_format($approvalLimit) }} per expense</div></div><div class="col-auto"><a href="{{ $createRoute }}" class="btn btn-primary">New expense</a></div></div></div></div>
<div class="page-body"><div class="container-xl">
    @include('company.dispatcher.partials.flash')
    <div class="card"><div class="table-responsive"><table class="table table-vcenter card-table">
        <thead><tr><th>Expense</th><th>Trip</th><th>Driver</th><th>Receipt check</th><th>Amount</th><th>Status</th><th>Action</th></tr></thead>
        <tbody>
            @forelse($expenses as $expense)
                <tr>
                    <td>
                        <a class="fw-semibold text-reset" href="{{ route('dispatcher.expenses.show', $expense) }}">{{ $expense->category_label }}</a>
                        <div class="d-flex gap-1 flex-wrap my-1">
                            <span class="badge bg-blue-lt">{{ $expense->expense_method_label }}</span>
                            <span class="badge bg-secondary-lt">{{ $expense->approval_workflow_label }} approval</span>
                            @if($expense->status === 'pending')
                                <span class="badge bg-orange-lt">Waiting for {{ $expense->current_approval_step_label }}</span>
                            @endif
                            <span class="badge bg-green-lt">{{ ucwords(str_replace('_', ' ', $expense->source_role ?? 'staff')) }}</span>
                        </div>
                        @if($expense->supplier_name)<div class="text-secondary small">Supplier: {{ $expense->supplier_name }}</div>@endif
                        <div class="text-secondary">{{ $expense->description ?: 'No description' }}</div>
                    </td>
                    <td>{{ $expense->trip?->trip_number ?: 'No trip' }}<br><span class="text-secondary">{{ $expense->vehicle?->registration_number ?: $expense->trip?->vehicle?->registration_number }}</span>@if($expense->maintenanceLog)<div class="text-secondary small">{{ ucwords(str_replace('_', ' ', $expense->maintenanceLog->service_type)) }}</div>@endif</td>
                    <td>{{ $expense->driver?->name }}</td>
                    <td style="min-width: 260px;">
                        <div class="d-flex gap-2 align-items-start">
                            @if($expense->receipt_photo_url)
                                <a href="{{ asset($expense->receipt_photo_url) }}" target="_blank" class="avatar rounded" style="background-image:url('{{ asset($expense->receipt_photo_url) }}')" aria-label="Open receipt"></a>
                            @else
                                <span class="avatar rounded bg-secondary-lt">NO</span>
                            @endif
                            <div>
                                <span class="badge bg-{{ $expense->receipt_reconciliation_badge }}-lt">{{ str_replace('_', ' ', $expense->receipt_reconciliation_status) }}</span>
                                <div class="text-secondary small">Receipt: {{ $expense->receipt_number ?: 'not entered' }}</div>
                                @foreach($expense->receipt_reconciliation_notes as $note)
                                    <div class="text-danger small">{{ $note }}</div>
                                @endforeach
                            </div>
                        </div>
                    </td>
                    <td>
                        {{ $expense->currency }} {{ number_format((float) $expense->amount, 2) }}
                        @if($expense->trip_advance)
                            <div class="text-secondary small">Advance: {{ $expense->trip_advance->currency }} {{ number_format((float) $expense->trip_advance->amount) }}</div>
                            <div class="text-secondary small">Approved used: {{ number_format((float) $expense->trip_approved_expense_total) }}</div>
                        @endif
                    </td>
                    <td><span class="badge bg-{{ $expense->status_badge }}-lt">{{ $expense->status }}</span>@if($expense->fraud_flag)<span class="badge bg-danger-lt ms-1">flagged</span>@endif</td>
                    <td style="min-width: 260px;">
                        @if($expense->status === 'pending')
                            <div class="d-flex gap-2 flex-wrap">
                                <a class="btn btn-sm" href="{{ route('dispatcher.expenses.show', $expense) }}">Details</a>
                                <form method="POST" action="{{ route('dispatcher.expenses.approve', $expense) }}">@csrf<button class="btn btn-sm btn-primary" @disabled((float) $expense->amount > $approvalLimit || in_array($expense->receipt_reconciliation_status, ['missing', 'review'], true))>Approve</button></form>
                                <button class="btn btn-sm" data-bs-toggle="collapse" data-bs-target="#reject-{{ $expense->id }}">Reject</button>
                                <button class="btn btn-sm btn-outline-danger" data-bs-toggle="collapse" data-bs-target="#flag-{{ $expense->id }}">Flag</button>
                            </div>
                            <div class="collapse mt-2" id="reject-{{ $expense->id }}"><form method="POST" action="{{ route('dispatcher.expenses.reject', $expense) }}">@csrf<textarea name="fraud_reason" class="form-control mb-2" rows="2" placeholder="Reason for rejection" required></textarea><button class="btn btn-sm btn-danger">Confirm reject</button></form></div>
                            <div class="collapse mt-2" id="flag-{{ $expense->id }}"><form method="POST" action="{{ route('dispatcher.expenses.flag', $expense) }}">@csrf<textarea name="fraud_reason" class="form-control mb-2" rows="2" placeholder="Why this needs review" required></textarea><button class="btn btn-sm btn-outline-danger">Escalate</button></form></div>
                        @else
                            <span class="text-secondary">Closed</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-secondary py-4">No expenses submitted.</td></tr>
            @endforelse
        </tbody>
    </table></div><div class="card-footer">{{ $expenses->links() }}</div></div>
</div></div>
@endsection
