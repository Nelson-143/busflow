@extends('layouts.tabler')

@section('title', 'Edit Debt')

@section('content')

{{-- ═══ Page Header ═══ --}}
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">Customer Debts</div>
                <h2 class="page-title">Edit Debt Record</h2>
                <p class="text-muted mt-1 mb-0">Update the details for this customer debt.</p>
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
        <div class="row justify-content-center">
            <div class="col-lg-7 col-md-10">

                <form action="{{ route('debts.update', $debt->uuid) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Debt Details</h3>
                        </div>
                        <div class="card-body">

                            @if($errors->any())
                            <div class="alert alert-danger alert-dismissible mb-4">
                                <div class="d-flex">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/><circle cx="12" cy="12" r="9"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
                                    </svg>
                                    <div><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
                                </div>
                                <a class="btn-close" data-bs-dismiss="alert" aria-label="close"></a>
                            </div>
                            @endif

                            <div class="row g-3">
                                <div class="col-12">
                                    <label class="form-label">Customer</label>
                                    <select name="customer_id" class="form-select">
                                        <option value="">— Personal / Walk-in Debt —</option>
                                        @foreach($customers as $customer)
                                            <option value="{{ $customer->id }}"
                                                {{ old('customer_id', $debt->customer_id) == $customer->id ? 'selected' : '' }}>
                                                {{ $customer->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-12">
                                    <label class="form-label required">Reference / Set</label>
                                    <input type="text" name="customer_set"
                                        class="form-control @error('customer_set') is-invalid @enderror"
                                        value="{{ old('customer_set', $debt->customer_set) }}"
                                        placeholder="e.g., Invoice #123, Shop goods"
                                        required>
                                    @error('customer_set')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label required">Amount</label>
                                    <div class="input-group">
                                        <span class="input-group-text">{{ auth()->user()->account->currency }}</span>
                                        <input type="number" name="amount" step="0.01" min="0.01"
                                            class="form-control @error('amount') is-invalid @enderror"
                                            value="{{ old('amount', $debt->amount) }}"
                                            required>
                                        @error('amount')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label required">Due Date</label>
                                    <input type="date" name="due_date"
                                        class="form-control @error('due_date') is-invalid @enderror"
                                        value="{{ old('due_date', \Carbon\Carbon::parse($debt->due_date)->format('Y-m-d')) }}"
                                        required>
                                    @error('due_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>

                        </div>
                        <div class="card-footer d-flex align-items-center">
                            <a href="{{ route('debts.index') }}" class="btn btn-link link-secondary me-auto">Cancel</a>
                            <button type="submit" class="btn btn-primary">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M6 4h10l4 4v10a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-12a2 2 0 0 1 2 -2"/><circle cx="12" cy="14" r="2"/><polyline points="14 4 14 8 8 8 8 4"/>
                                </svg>
                                Update Debt
                            </button>
                        </div>
                    </div>

                </form>

            </div>
        </div>
    </div>{{-- /container-xl --}}
</div>{{-- /page-body --}}

@endsection
