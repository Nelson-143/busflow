@extends('layouts.tabler')

@section('title', 'Subscription Payment')

@section('content')
@php
    $lipa = config('subscriptions.lipa', [
        'provider' => 'Mobile money',
        'number' => 'Not configured',
        'beneficiary' => 'TruckFlow',
    ]);
@endphp

<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">Billing</div>
                <h2 class="page-title">Submit payment proof</h2>
                <div class="text-secondary">Your subscription will activate after admin approval.</div>
            </div>
            <div class="col-auto">
                <a href="{{ route('subscriptions.index') }}" class="btn">Back to plans</a>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        <div class="row row-cards justify-content-center">
            <div class="col-lg-5">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="subheader">Selected plan</div>
                        <h2 class="mb-1">{{ $displayName ?? $subscription->name }}</h2>
                        <div class="text-secondary mb-3">{{ $subscription->description }}</div>

                        <div class="display-6 mb-1">TZS {{ number_format((float) $amount) }}</div>
                        <div class="text-secondary">{{ ucfirst($cycle) }} billing · amount to pay today</div>

                        <div class="mt-3 border rounded p-3 bg-light">
                            <div class="d-flex justify-content-between">
                                <span class="text-secondary">Plan price</span>
                                <strong>TZS {{ number_format((float) $quote['base_amount']) }}</strong>
                            </div>
                            @if((float) $quote['credit_amount'] > 0)
                                <div class="d-flex justify-content-between mt-2 text-success">
                                    <span>Unused time credit</span>
                                    <strong>- TZS {{ number_format((float) $quote['credit_amount']) }}</strong>
                                </div>
                            @endif
                            <div class="d-flex justify-content-between mt-2 pt-2 border-top">
                                <span class="fw-semibold">Payable now</span>
                                <strong>TZS {{ number_format((float) $quote['payable_amount']) }}</strong>
                            </div>
                            @if($quote['credit_note'])
                                <div class="form-hint mt-2">{{ $quote['credit_note'] }}</div>
                            @endif
                        </div>

                        <div class="hr-text">Plan limits</div>
                        <div class="row g-3">
                            <div class="col-6">
                                <div class="subheader">Users</div>
                                <div class="h3">{{ $subscription->user_limit ?: 'Unlimited' }}</div>
                            </div>
                            <div class="col-6">
                                <div class="subheader">Vehicles</div>
                                <div class="h3">{{ $subscription->vehicle_limit ?: 'Unlimited' }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <form method="POST" action="{{ route('subscriptions.process-payment', $subscription->id) }}" enctype="multipart/form-data" class="card">
                    @csrf
                    <input type="hidden" name="billing_cycle" value="{{ $cycle }}">

                    <div class="card-header">
                        <h3 class="card-title">Payment details</h3>
                    </div>
                    <div class="card-body">
                        @if($errors->any())
                            <div class="alert alert-danger">
                                Please review the highlighted fields and try again.
                            </div>
                        @endif

                        <div class="row g-3">
                            <div class="col-md-4">
                                <div class="subheader">Provider</div>
                                <div class="fw-semibold">{{ $lipa['provider'] }}</div>
                            </div>
                            <div class="col-md-4">
                                <div class="subheader">Pay number</div>
                                <div class="fw-semibold">{{ $lipa['number'] }}</div>
                            </div>
                            <div class="col-md-4">
                                <div class="subheader">Beneficiary</div>
                                <div class="fw-semibold">{{ $lipa['beneficiary'] }}</div>
                            </div>

                            <div class="col-12">
                                <label class="form-label">Confirmation message</label>
                                <textarea name="payment_message" rows="4" class="form-control @error('payment_message') is-invalid @enderror" required maxlength="500" placeholder="Paste the mobile money or bank confirmation message">{{ old('payment_message') }}</textarea>
                                @error('payment_message')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Phone used to pay</label>
                                <input name="payer_phone" value="{{ old('payer_phone') }}" class="form-control @error('payer_phone') is-invalid @enderror" required placeholder="2557XXXXXXXX">
                                @error('payer_phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Proof screenshot or PDF</label>
                                <input type="file" name="payment_screenshot" class="form-control @error('payment_screenshot') is-invalid @enderror" accept="image/*,.pdf">
                                @error('payment_screenshot')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                <div class="form-hint">PNG, JPG, or PDF. Maximum 10 MB.</div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer d-flex justify-content-end gap-2">
                        <a href="{{ route('subscriptions.index') }}" class="btn">Cancel</a>
                        <button class="btn btn-primary">Submit for approval</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
