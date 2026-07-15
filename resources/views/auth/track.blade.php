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
            <div class="text-secondary text-uppercase fw-semibold small mb-1">Public tracking</div>
            <h2 class="h2 mb-2">{{ $tenant?->name ?? 'Track Your Shipment' }}</h2>
            <p class="text-secondary mb-0">Enter the tracking number and the phone number attached to that shipment to get a verification code.</p>
        </div>

        @if (session('message'))
            <div class="alert alert-info">{{ session('message') }}</div>
        @endif

        <form method="POST" action="{{ route('tracking.otp.request') }}" autocomplete="off">
            @csrf
            <div class="mb-3">
                <label for="identifier" class="form-label">
                    Tracking number
                </label>
                <input type="text"
                       name="identifier"
                       id="identifier"
                       class="form-control @error('identifier') is-invalid @enderror"
                       placeholder="DAR-ARU-2606050001"
                       autocomplete="off"
                       autofocus
                       value="{{ old('identifier', $identifier ?? '') }}"
                >

                @error('identifier')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="mb-2">
                <label for="phone" class="form-label">
                    Phone number
                </label>

                <div class="input-group input-group-flat">
                    <input type="text"
                           name="phone"
                           id="phone"
                           class="form-control @error('phone') is-invalid @enderror"
                           placeholder="0755 123 456"
                           autocomplete="off"
                           value="{{ old('phone') }}"
                    >

                    @error('phone')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>
            </div>

            <div class="form-footer">
                <button type="submit" class="btn btn-primary w-100">
                    Send verification code
                </button>
            </div>
        </form>
    </div>
</div>
<!-- <div class="text-center text-secondary mt-3">
    Work at {{ $tenant?->name ?? 'this company' }}? <a href="{{ route('login') }}" tabindex="-1">
        Sign in instead
    </a>
</div> -->
@endsection
