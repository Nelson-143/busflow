@extends('layouts.tabler')

@section('title', 'Customers')

@section('content')
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row align-items-center">
            <div class="col">
                <div class="page-pretitle">Commercial</div>
                <h2 class="page-title">Customers</h2>
            </div>
            <div class="col-auto">
                <a href="{{ route('owner.customers.create') }}" class="btn btn-primary">Add customer</a>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <form class="row g-2 mb-3">
            <div class="col-md">
                <input class="form-control" name="search" value="{{ request('search') }}" placeholder="Search customer, email or phone">
            </div>
            <div class="col-md-3">
                <select class="form-select" name="type">
                    <option value="">All customer types</option>
                    <option value="company" @selected(request('type') === 'company')>B2B corporate</option>
                    <option value="individual" @selected(request('type') === 'individual')>B2C individual</option>
                </select>
            </div>
            <div class="col-auto">
                <button class="btn btn-outline-secondary">Filter</button>
            </div>
        </form>

        <div class="card">
            <div class="table-responsive">
                <table class="table table-vcenter card-table">
                    <thead>
                        <tr>
                            <th>Customer</th>
                            <th>Segment</th>
                            <th>Shipments</th>
                            <th>Credit position</th>
                            <th>Portal</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($customers as $customer)
                            <tr>
                                <td>
                                    <a class="fw-semibold text-reset" href="{{ route('owner.customers.show', $customer) }}">{{ $customer->name }}</a>
                                    <div class="text-muted">{{ $customer->phone ?: $customer->email ?: 'No contact set' }}</div>
                                </td>
                                <td>
                                    <span class="badge bg-{{ $customer->type === 'company' ? 'blue' : 'green' }}-lt">
                                        {{ $customer->type === 'company' ? 'B2B Corporate' : 'B2C Individual' }}
                                    </span>
                                </td>
                                <td>{{ $customer->shipment_orders_count }}</td>
                                <td>
                                    <div>{{ number_format($customer->outstanding_balance, 2) }} outstanding</div>
                                    <div class="text-muted">{{ number_format($customer->credit_available, 2) }} available</div>
                                </td>
                                <td>{{ $customer->portal_access ? 'Enabled' : 'Not enabled' }}</td>
                                <td class="text-end">
                                    <div class="btn-list justify-content-end flex-nowrap">
                                        <a href="{{ route('owner.customers.show', $customer) }}" class="btn btn-sm">View</a>
                                        <a href="{{ route('owner.customers.edit', $customer) }}" class="btn btn-sm">Edit</a>
                                        <form method="POST" action="{{ route('owner.customers.destroy', $customer) }}" onsubmit="return confirm('Archive this customer account? Existing records stay linked, but the customer will leave the active list.')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger">Archive</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-5">No customers match this view.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($customers->hasPages())
                <div class="card-footer">{{ $customers->links() }}</div>
            @endif
        </div>
    </div>
</div>
@endsection
