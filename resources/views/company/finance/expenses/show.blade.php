@extends('layouts.tabler')

@section('title', 'Expense Details')

@section('content')
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">Expense details</div>
                <h2 class="page-title">{{ $expense->category_label }}</h2>
                <div class="text-secondary">{{ $expense->currency }} {{ number_format((float) $expense->amount, 2) }} · {{ $expense->expense_date?->format('M d, Y') }}</div>
            </div>
            <div class="col-auto">
                <div class="btn-list">
                    <a href="{{ $backRoute }}" class="btn">Back</a>
                    <a href="{{ $editRoute }}" class="btn">Edit</a>
                    @if($expense->status !== 'reimbursed')
                        <form method="POST" action="{{ $deleteRoute }}" onsubmit="return confirm('Delete this expense record?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-outline-danger">Delete</button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        <div class="row row-cards">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header"><h3 class="card-title">Expense record</h3></div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-4"><div class="subheader">Status</div><span class="badge bg-{{ $expense->status_badge }}-lt">{{ ucfirst($expense->status) }}</span></div>
                            <div class="col-md-4"><div class="subheader">Method</div>{{ $expense->expense_method_label }}</div>
                            <div class="col-md-4">
                                <div class="subheader">Approval</div>
                                {{ $expense->approval_workflow_label }}
                                @if($expense->status === 'pending')
                                    <div class="text-secondary">Waiting for {{ $expense->current_approval_step_label }}</div>
                                @endif
                            </div>
                            <div class="col-md-4"><div class="subheader">Created by</div>{{ $expense->createdBy?->name ?: 'System' }}<div class="text-secondary">{{ ucwords(str_replace('_', ' ', $expense->source_role ?? 'staff')) }}</div></div>
                            <div class="col-md-4"><div class="subheader">Approved by</div>{{ $expense->approvedBy?->name ?: 'Not approved' }}<div class="text-secondary">{{ $expense->approved_at?->format('M d, Y H:i') }}</div></div>
                            <div class="col-md-4"><div class="subheader">Supplier / station</div>{{ $expense->supplier_name ?: 'Not recorded' }}</div>
                            <div class="col-12"><div class="subheader">Notes</div><div class="text-secondary" style="white-space: pre-line;">{{ $expense->description ?: 'No notes recorded.' }}</div></div>
                            @if($expense->fraud_flag || $expense->fraud_reason)
                                <div class="col-12"><div class="alert alert-warning mb-0">{{ $expense->fraud_reason ?: 'This expense needs review.' }}</div></div>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="card mt-3">
                    <div class="card-header"><h3 class="card-title">Linked operations</h3></div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="subheader">Vehicle</div>
                                <div class="fw-semibold">{{ $expense->vehicle?->registration_number ?: $expense->trip?->vehicle?->registration_number ?: 'No vehicle linked' }}</div>
                                <div class="text-secondary">{{ $expense->vehicle?->type ?: $expense->trip?->vehicle?->type }}</div>
                            </div>
                            <div class="col-md-6">
                                <div class="subheader">Trip</div>
                                <div class="fw-semibold">{{ $expense->trip?->trip_number ?: 'Not trip-specific' }}</div>
                                <div class="text-secondary">{{ $expense->trip?->origin_location }}{{ $expense->trip ? ' to '.$expense->trip?->destination_location : '' }}</div>
                            </div>
                            <div class="col-md-6">
                                <div class="subheader">Driver</div>
                                <div class="fw-semibold">{{ $expense->driver?->name ?: $expense->trip?->driver?->name ?: 'No driver linked' }}</div>
                            </div>
                            <div class="col-md-6">
                                <div class="subheader">Maintenance</div>
                                <div class="fw-semibold">{{ $expense->maintenanceLog ? ucwords(str_replace('_', ' ', $expense->maintenanceLog->service_type)) : 'No maintenance job linked' }}</div>
                                <div class="text-secondary">{{ $expense->maintenanceLog?->status }}</div>
                            </div>
                            <div class="col-md-6">
                                <div class="subheader">Workshop request</div>
                                <div class="fw-semibold">{{ $expense->workshopRequest?->request_number ?: 'No workshop request linked' }}</div>
                                <div class="text-secondary">{{ $expense->workshopRequest?->status }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header"><h3 class="card-title">Receipt check</h3></div>
                    <div class="card-body">
                        <span class="badge bg-{{ $expense->receipt_reconciliation_badge }}-lt mb-2">{{ str_replace('_', ' ', $expense->receipt_reconciliation_status) }}</span>
                        <div class="text-secondary mb-3">Receipt number: {{ $expense->receipt_number ?: 'not entered' }}</div>
                        @foreach($expense->receipt_reconciliation_notes as $note)
                            <div class="text-danger small">{{ $note }}</div>
                        @endforeach
                        @if($expense->receipt_photo_url)
                            <a href="{{ asset($expense->receipt_photo_url) }}" target="_blank">
                                <img src="{{ asset($expense->receipt_photo_url) }}" alt="Receipt" class="img-fluid rounded border mt-3">
                            </a>
                        @else
                            <div class="empty mt-3"><div class="empty-title">No receipt photo</div></div>
                        @endif
                    </div>
                </div>

                @if($expense->trip_advance)
                    <div class="card mt-3">
                        <div class="card-header"><h3 class="card-title">Advance position</h3></div>
                        <div class="card-body">
                            <div class="subheader">Advance</div>
                            <div class="h3">{{ $expense->trip_advance->currency }} {{ number_format((float) $expense->trip_advance->amount) }}</div>
                            <div class="text-secondary">Approved used: {{ number_format((float) $expense->trip_approved_expense_total) }}</div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
