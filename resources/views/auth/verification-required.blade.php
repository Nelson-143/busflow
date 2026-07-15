@extends('layouts.auth')

@section('title', 'Verification Required')

@section('content')
<div class="card card-md">
    <div class="card-body">
        <h2 class="card-title text-center mb-2">Verify Your Email</h2>
        <p class="text-secondary text-center mb-4">
            We sent a verification link to {{ auth()->user()->email }}. Confirm your email to continue into your {{ config('brand.name') }} workspace.
        </p>

        @if ($errors->any())
            <div class="alert alert-danger" role="alert">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('verification.send') }}" method="POST" autocomplete="off">
            @csrf
            <button type="submit" class="btn btn-primary w-100">
                Resend Verification Email
            </button>
        </form>

        <form action="{{ route('logout') }}" method="POST" autocomplete="off" class="mt-3">
            @csrf
            <button type="submit" class="btn btn-outline-secondary w-100">
                Log Out
            </button>
        </form>
    </div>
</div>
@endsection
