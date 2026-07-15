@extends('layouts.auth')

@section('content')
<form class="card card-md" action="{{ route('invitation.accept') }}" method="POST" autocomplete="off">
    @csrf
    <input type="hidden" name="token" value="{{ $token }}">

    <div class="card-body">
        <h2 class="card-title text-center mb-2">Create your password</h2>
        <p class="text-secondary text-center mb-4">{{ $email }}</p>

        @if($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
        @endif

        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required autofocus>
        </div>

        <div class="mb-3">
            <label class="form-label">Confirm password</label>
            <input type="password" name="password_confirmation" class="form-control" required>
        </div>

        <button class="btn btn-primary w-100" type="submit">Verify email & continue</button>
    </div>
</form>
@endsection
