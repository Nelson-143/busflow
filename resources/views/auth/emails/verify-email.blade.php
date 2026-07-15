@extends('layouts.auth')

@section('content')
<div style="
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(16px);
    -webkit-backdrop-filter: blur(16px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
    border-radius: 8px;
    padding: 2rem;
">
    <div class="text-center">
        <div class="my-5">
            <p class="fs-h3 text-secondary">
                {{ __('Welcome to :product. Before you continue, please verify your email address using the link we just sent you. If it did not arrive, we can send another one.', ['product' => config('brand.name')]) }}
            </p>
        </div>
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="alert alert-success" role="alert">
            {{ __('A new verification link has been sent to your email address.') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('verification.send') }}" method="POST" autocomplete="off">
        @csrf
        <button type="submit" class="btn btn-primary w-100">
            {{ __('Resend verification email') }}
        </button>
    </form>

    <form action="{{ route('logout') }}" method="POST" autocomplete="off" class="mt-4">
        @csrf
        <button type="submit" class="btn btn-secondary w-100">
            {{ __('Log out') }}
        </button>
    </form>
</div>
@endsection
