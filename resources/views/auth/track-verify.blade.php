@extends('layouts.auth')

@section('content')
<div class="card card-md" style="
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(16px);
    -webkit-backdrop-filter: blur(16px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
">
    <div class="card-body">
        <div class="text-center mb-4">
            <div class="text-secondary text-uppercase fw-semibold small mb-1">Verification</div>
            <h2 class="h2 mb-2">Enter your code</h2>
            <p class="text-secondary mb-0">We sent a 6 digit code to the phone number attached to this shipment.</p>
        </div>

        @if (session('message'))
            <div class="alert alert-success">{{ session('message') }}</div>
        @endif

        <form method="POST" action="{{ route('tracking.otp.verify') }}" autocomplete="off">
            @csrf
            <div class="mb-3">
                <label for="otp" class="form-label">
                    Verification code
                </label>
                <input type="text"
                       name="otp"
                       id="otp"
                       class="form-control text-center @error('otp') is-invalid @enderror"
                       inputmode="numeric"
                       maxlength="6"
                       placeholder="000000"
                       autocomplete="off"
                       autofocus
                       required
                >

                @error('otp')
                    <div class="invalid-feedback text-center">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="form-footer">
                <button type="submit" class="btn btn-primary w-100">
                    Verify and track
                </button>
            </div>
        </form>
    </div>
</div>
<div class="text-center text-secondary mt-3">
    Wrong tracking number? <a href="{{ route('tracking.form') }}" tabindex="-1">
        Use another tracking number
    </a>
</div>
@endsection
