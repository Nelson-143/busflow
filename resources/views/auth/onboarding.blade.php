@extends('layouts.auth')

@section('content')
<form class="card card-md" action="{{ route('onboarding.complete') }}" method="POST" autocomplete="off" style="
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(16px);
    -webkit-backdrop-filter: blur(16px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
">
    @csrf

    <div class="card-body">
        <h2 class="card-title text-center mb-2">Set Up Your First Truck</h2>
        <p class="text-secondary text-center mb-4">
            Add one vehicle now so your {{ config('brand.name') }} workspace opens with a real fleet record.
        </p>

        <div class="mb-3">
            <label for="registration_number" class="form-label">Registration Number</label>
            <input type="text" name="registration_number" id="registration_number"
                   class="form-control @error('registration_number') is-invalid @enderror"
                   value="{{ old('registration_number') }}"
                   placeholder="TZ-1234AB"
                   required>

            @error('registration_number')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="make" class="form-label">Make</label>
            <input type="text" name="make" id="make"
                   class="form-control @error('make') is-invalid @enderror"
                   value="{{ old('make') }}"
                   placeholder="Scania"
                   required>

            @error('make')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="model" class="form-label">Model</label>
            <input type="text" name="model" id="model"
                   class="form-control @error('model') is-invalid @enderror"
                   value="{{ old('model') }}"
                   placeholder="R500"
                   required>

            @error('model')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-footer">
            <button type="submit" class="btn btn-primary w-100">
                Complete Setup
            </button>
        </div>
    </div>
</form>
@endsection
