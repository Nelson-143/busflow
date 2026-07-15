@extends('layouts.tabler')

@section('title', 'Expense Reconciliation')

@section('content')
@php($expenseRoutePrefix = request()->routeIs('owner.*') ? 'owner' : (request()->routeIs('dispatcher.*') ? 'dispatcher' : 'finance'))
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">Finance</div>
                <h2 class="page-title">Expense Approval and Reimbursement</h2>
                <div class="text-secondary">Compare uploaded receipts with driver-entered expenses before approval.</div>
            </div>
            <div class="col-auto">
                <a href="{{ $createRoute }}" class="btn btn-primary">New expense</a>
            </div>
        </div>
    </div>
</div>
<div class="page-body">
    <div class="container-xl">
        @include('company.finance.partials.flash')

        <form class="card mb-3">
            <div class="card-body row g-2">
                <div class="col-md-4">
                    <select name="status" class="form-select">
                        <option value="">All statuses</option>
                        @foreach(['pending','approved','rejected','reimbursed'] as $status)
                            <option value="{{ $status }}" @selected(request('status')===$status)>{{ ucfirst($status) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-auto"><button class="btn">Filter</button></div>
            </div>
        </form>

        <div class="card">
            <div class="table-responsive">
                <table class="table table-vcenter card-table">
                    <thead>
                        <tr>
                            <th>Expense</th>
                            <th>Trip</th>
                            <th>Receipt reconciliation</th>
                            <th class="text-end">Amount</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($expenses as $expense)
                            <tr>
                                <td>
                                    <a class="fw-semibold text-reset" href="{{ route($expenseRoutePrefix.'.expenses.show', $expense) }}">{{ $expense->category_label }}</a>
                                    <div class="text-secondary">{{ $expense->driver?->name ?: ($expense->createdBy?->name ?: 'Company expense') }}</div>
                                    <div class="d-flex gap-1 flex-wrap my-1">
                                        <span class="badge bg-blue-lt">{{ $expense->expense_method_label }}</span>
                                        <span class="badge bg-secondary-lt">{{ $expense->approval_workflow_label }} approval</span>
                                        @if($expense->status === 'pending')
                                            <span class="badge bg-orange-lt">Waiting for {{ $expense->current_approval_step_label }}</span>
                                        @endif
                                        <span class="badge bg-green-lt">{{ ucwords(str_replace('_', ' ', $expense->source_role ?? 'staff')) }}</span>
                                    </div>
                                    @if($expense->supplier_name)<div class="text-secondary small">Supplier: {{ $expense->supplier_name }}</div>@endif
                                    <div class="text-secondary small">{{ $expense->description ?: 'No description' }}</div>
                                    @if($expense->fraud_flag)
                                        <div class="text-danger small">{{ $expense->fraud_reason }}</div>
                                    @endif
                                </td>
                                <td>
                                    <div class="fw-semibold">{{ $expense->trip?->trip_number ?: 'No trip' }}</div>
                                    <div class="text-secondary">{{ $expense->vehicle?->registration_number ?: $expense->trip?->vehicle?->registration_number }}</div>
                                    @if($expense->maintenanceLog)
                                        <div class="text-secondary small">{{ ucwords(str_replace('_', ' ', $expense->maintenanceLog->service_type)) }}</div>
                                    @endif
                                    <div class="text-secondary small">{{ $expense->expense_date?->format('M d, Y') }}</div>
                                </td>
                                <td style="min-width: 300px;">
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
                                            @if($expense->trip_advance)
                                                <div class="text-secondary small mt-1">Advance: {{ $expense->trip_advance->currency }} {{ number_format((float) $expense->trip_advance->amount) }}</div>
                                                <div class="text-secondary small">Approved used: {{ number_format((float) $expense->trip_approved_expense_total) }}</div>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="text-end">
                                    <div class="fw-semibold">{{ $expense->currency }} {{ number_format((float)$expense->amount) }}</div>
                                </td>
                                <td>
                                    <span class="badge bg-{{ $expense->status_badge }}-lt">{{ $expense->status }}</span>
                                </td>
                                <td style="min-width:300px">
                                    <div class="d-flex gap-2 flex-wrap mb-2">
                                        <a class="btn btn-sm" href="{{ route($expenseRoutePrefix.'.expenses.show', $expense) }}">Details</a>
                                        <a class="btn btn-sm" href="{{ route($expenseRoutePrefix.'.expenses.edit', $expense) }}">Edit</a>
                                        <a class="btn btn-sm" target="_blank" href="{{ route('finance.expenses.print', [$expense, 'thermal']) }}">Thermal</a>
                                        <a class="btn btn-sm" target="_blank" href="{{ route('finance.expenses.print', [$expense, 'full']) }}">PDF</a>
                                        @if($expense->status !== 'reimbursed')
                                            <form method="POST" action="{{ route($expenseRoutePrefix.'.expenses.destroy', $expense) }}" onsubmit="return confirm('Delete this expense record?')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-sm btn-outline-danger">Delete</button>
                                            </form>
                                        @endif
                                    </div>
                                    @if($expense->status === 'pending')
                                        <div class="d-flex gap-2 flex-wrap">
                                            <form method="POST" action="{{ route('finance.expenses.approve',$expense) }}">
                                                @csrf
                                                <button class="btn btn-sm btn-primary" @disabled((float)$expense->amount > $approvalLimit || in_array($expense->receipt_reconciliation_status, ['missing', 'review'], true))>Approve</button>
                                            </form>
                                            <button class="btn btn-sm" data-bs-toggle="collapse" data-bs-target="#reject-{{ $expense->id }}">Reject</button>
                                            <button class="btn btn-sm btn-outline-danger" data-bs-toggle="collapse" data-bs-target="#escalate-{{ $expense->id }}">Escalate</button>
                                        </div>
                                        <div class="collapse mt-2" id="reject-{{ $expense->id }}">
                                            <form method="POST" action="{{ route('finance.expenses.reject',$expense) }}">
                                                @csrf
                                                <textarea name="reason" class="form-control mb-2" rows="2" required placeholder="Rejection reason"></textarea>
                                                <button class="btn btn-sm btn-danger">Confirm reject</button>
                                            </form>
                                        </div>
                                        <div class="collapse mt-2" id="escalate-{{ $expense->id }}">
                                            <form method="POST" action="{{ route('finance.expenses.escalate',$expense) }}">
                                                @csrf
                                                <textarea name="recommendation" class="form-control mb-2" rows="2" required placeholder="Recommendation for owner"></textarea>
                                                <button class="btn btn-sm btn-outline-danger">Send to owner</button>
                                            </form>
                                        </div>
                                    @elseif($expense->status === 'approved')
                                        <form method="POST" action="{{ route('finance.expenses.reimburse',$expense) }}">
                                            @csrf
                                            <button class="btn btn-sm">Mark reimbursed</button>
                                        </form>
                                    @else
                                        <span class="text-secondary">Closed</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center text-secondary py-4">No expenses found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="card-footer">{{ $expenses->links() }}</div>
        </div>
    </div>
</div>
@endsection
