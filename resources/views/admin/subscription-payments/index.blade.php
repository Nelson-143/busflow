@extends(backpack_view('blank'))

@section('header')
    <div class="container-fluid">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h2 class="mb-1">{{ $title }}</h2>
                <div class="text-muted">Review tenant subscription receipts and activate accounts.</div>
            </div>
            <a href="{{ backpack_url('subscription-payment/create') }}" class="btn btn-primary">Add manual payment</a>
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
            <form method="GET" action="{{ backpack_url('subscription-payments') }}" class="row g-2 align-items-center">
                <div class="col-md-8">
                    <h3 class="card-title mb-0">Submitted Payments</h3>
                </div>
                <div class="col-md-4">
                    <input type="search" name="search" value="{{ $search }}" class="form-control" placeholder="Search tenant, plan, phone, status">
                </div>
            </form>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Submitted</th>
                        <th>Tenant</th>
                        <th>Plan</th>
                        <th>Cycle</th>
                        <th>Amount</th>
                        <th>Phone / Ref</th>
                        <th>Status</th>
                        <th>Proof</th>
                        <th>Paid Until</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($payments as $payment)
                        @php
                            $proof = data_get($payment->provider_payload, 'proof_path');
                            $message = data_get($payment->provider_payload, 'payment_message');
                            $statusClass = match ($payment->status) {
                                'completed' => 'success',
                                'failed', 'refunded' => 'danger',
                                default => 'warning',
                            };
                        @endphp
                        <tr>
                            <td>{{ $payment->created_at?->format('Y-m-d H:i') ?? 'Not set' }}</td>
                            <td>
                                <div class="fw-semibold">{{ $payment->tenant?->name ?? 'Missing tenant' }}</div>
                                <div class="text-muted small">{{ $payment->tenant?->email ?? $payment->tenant?->phone }}</div>
                            </td>
                            <td>{{ $payment->subscriptionPlan?->name ?? 'Missing plan' }}</td>
                            <td>{{ \Illuminate\Support\Str::headline($payment->billing_cycle ?: 'monthly') }}</td>
                            <td>{{ $payment->currency }} {{ number_format((float) $payment->amount, 2) }}</td>
                            <td>{{ $payment->transaction_reference ?: 'Not provided' }}</td>
                            <td><span class="badge badge-{{ $statusClass }}">{{ \Illuminate\Support\Str::headline($payment->status) }}</span></td>
                            <td>
                                @if($proof)
                                    <a href="{{ route('admin.subscription-payment.proof', $payment) }}" target="_blank">Open proof</a>
                                @else
                                    <span class="text-muted">No file</span>
                                @endif
                                @if($message)
                                    <div class="text-muted small">{{ \Illuminate\Support\Str::limit($message, 44) }}</div>
                                @endif
                            </td>
                            <td>{{ $payment->period_ends_at?->format('Y-m-d') ?? 'After approval' }}</td>
                            <td class="text-right">
                                <a href="{{ backpack_url('subscription-payments/'.$payment->id.'/review') }}" class="btn btn-sm btn-link">Review</a>
                                <a href="{{ backpack_url('subscription-payment/'.$payment->id.'/edit') }}" class="btn btn-sm btn-link">Edit</a>
                                @if($payment->status === 'pending')
                                    <form method="POST" action="{{ backpack_url('subscription-payment/'.$payment->id.'/approve') }}" class="d-inline" onsubmit="return confirm('Approve this subscription payment and activate the tenant?')">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-success">Approve</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="text-center text-muted py-4">No subscription payments found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($payments->hasPages())
            <div class="card-footer bg-white">
                {{ $payments->links() }}
            </div>
        @endif
    </div>
@endsection
