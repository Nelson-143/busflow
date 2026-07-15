@extends('layouts.tabler')

@section('title', 'Driver Advances')

@section('content')
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">Finance</div>
                <h2 class="page-title">Driver Advance Reconciliation</h2>
                <div class="text-secondary">Match issued cash against approved receipt-backed expenses and returned balance.</div>
            </div>
        </div>
    </div>
</div>
<div class="page-body">
    <div class="container-xl">
        @include('company.finance.partials.flash')
        <div class="card">
            <div class="table-responsive">
                <table class="table table-vcenter card-table">
                    <thead>
                        <tr>
                            <th>Driver</th>
                            <th>Trip</th>
                            <th>Advance</th>
                            <th>Receipt-backed spend</th>
                            <th>Status</th>
                            <th>Reconcile</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($advances as $advance)
                            @php
                                $suggestedUsed = $advance->approved_expense_total;
                                $suggestedReturned = max(0, (float) $advance->amount - $suggestedUsed);
                                $variance = (float) $advance->amount - $suggestedUsed - (float) $advance->balance_returned;
                            @endphp
                            <tr>
                                <td>
                                    <div class="fw-semibold">{{ $advance->driver?->name }}</div>
                                    <div class="text-secondary">{{ ucfirst(str_replace('_', ' ', $advance->purpose)) }}</div>
                                </td>
                                <td>
                                    <div class="fw-semibold">{{ $advance->trip?->trip_number }}</div>
                                    <div class="text-secondary">{{ $advance->trip?->vehicle?->registration_number }}</div>
                                </td>
                                <td>
                                    <div class="fw-semibold">{{ $advance->currency }} {{ number_format((float)$advance->amount) }}</div>
                                    <div class="text-secondary">{{ $advance->issued_at->format('M d, Y') }}</div>
                                </td>
                                <td>
                                    <div class="fw-semibold">{{ $advance->currency }} {{ number_format($advance->approved_expense_total) }}</div>
                                    <div class="text-secondary">With receipts: {{ number_format($advance->receipt_backed_expense_total) }}</div>
                                    @if($suggestedUsed > (float) $advance->amount)
                                        <span class="badge bg-danger-lt mt-1">Overused {{ number_format($suggestedUsed - (float) $advance->amount) }}</span>
                                    @else
                                        <span class="badge bg-success-lt mt-1">Expected return {{ number_format($suggestedReturned) }}</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-{{ $advance->status_badge }}-lt">{{ str_replace('_',' ',$advance->status) }}</span>
                                    @if($advance->reconciled_at)
                                        <div class="text-secondary small">{{ $advance->reconciled_at->format('M d, H:i') }}</div>
                                    @endif
                                    @if(abs($variance) > 0 && $advance->reconciled_at)
                                        <div class="text-warning small">Variance: {{ number_format($variance) }}</div>
                                    @endif
                                </td>
                                <td style="min-width:340px">
                                    <form method="POST" action="{{ route('finance.advances.reconcile',$advance) }}" class="row g-2 align-items-end">
                                        @csrf
                                        <div class="col">
                                            <label class="form-label">Used</label>
                                            <input type="number" step="0.01" name="reconciled_amount" value="{{ old('reconciled_amount', $advance->reconciled_amount ?: $suggestedUsed) }}" class="form-control">
                                        </div>
                                        <div class="col">
                                            <label class="form-label">Returned</label>
                                            <input type="number" step="0.01" name="balance_returned" value="{{ old('balance_returned', $advance->balance_returned ?: $suggestedReturned) }}" class="form-control">
                                        </div>
                                        <div class="col-12"><input name="adjustment_reason" class="form-control" value="{{ old('adjustment_reason', $advance->adjustment_reason) }}" placeholder="Cash returned, overuse, or adjustment notes"></div>
                                        <div class="col-12"><button class="btn btn-sm btn-primary">Save reconciliation</button></div>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center text-secondary py-4">No driver advances found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="card-footer">{{ $advances->links() }}</div>
        </div>
    </div>
</div>
@endsection
