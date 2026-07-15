@extends('layouts.email')

@section('content')
<div class="email-container">
    <div class="email-header">
        <div class="logo-container">
            <p style="font-size:24px;margin:0;font-weight:700;color:#1f2937;">{{ config('brand.name') }}</p>
            <p style="font-size:14px;margin:6px 0 0;color:#6b7280;">Passenger and parcel operations by RomanSofts</p>
        </div>
    </div>
    <div class="email-body">
        <h1>You are invited to {{ config('brand.name') }}</h1>
        <p>Hello {{ $user->name }},</p>
        <p>An administrator created a {{ config('brand.name') }} account for you. Use the button below to verify your email and create your password.</p>

        <a href="{{ $invitationUrl }}" class="btn" style="background-color:#1a3c6e;color:#fff;padding:12px 24px;border-radius:6px;text-decoration:none;">
            Accept Invitation
        </a>

        <p style="font-size:14px;color:#64748b;">This invitation expires in 48 hours.</p>
        <p>If the button does not work, copy and paste this link into your browser:</p>
        <p style="font-size:13px;word-break:break-all;color:#206bc4;">{{ $invitationUrl }}</p>
    </div>
    <div class="email-footer">
        <p>If you did not expect this invite, you can ignore this email.</p>
        <div class="separator"></div>
        <p>&copy; {{ date('Y') }} {{ config('brand.name') }} by RomanSofts. All rights reserved.</p>
    </div>
</div>
@endsection
