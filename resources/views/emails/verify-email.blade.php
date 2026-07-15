@extends('layouts.email')

@section('content')
<div class="email-container">
    <div class="email-header">
        <div class="logo-container">
            <p style="font-size: 24px; margin: 0; font-weight: 700; color: #1f2937;">{{ config('brand.name') }}</p>
            <p style="font-size: 14px; margin: 6px 0 0; color: #6b7280;">Passenger and parcel operations by RomanSofts</p>
        </div>
    </div>
    <div class="email-body">
        <h1>Verify your email address</h1>
        <p>Your {{ config('brand.name') }} workspace is ready. Please confirm this email address so your company account can securely access its operations.</p>

        <a href="{{ $verificationUrl }}" class="btn" style="background-color:#1a3c6e; color:#fff; padding:12px 24px; border-radius:6px; text-decoration:none;">
            Verify Email Address
        </a>

        <p style="font-size: 14px; color: #64748b;">Please verify your email within 24 hours to complete your registration.</p>

        <p>If the button does not work, copy and paste this link into your browser:</p>
        <p style="font-size: 13px; word-break: break-all; color: #206bc4;">{{ $verificationUrl }}</p>
    </div>
    <div class="email-footer">
        <p>If you did not request this account, please disregard this email.</p>
        <div class="separator"></div>

        <p>&copy; {{ date('Y') }} {{ config('brand.name') }} by RomanSofts. All rights reserved.</p>
        <div class="contact-info">
            <p>
                {{ config('brand.name') }} | Tanzania, Dar es Salaam
                @if (config('brand.support_email'))
                    | <a href="mailto:{{ config('brand.support_email') }}" style="color: #1a3c6e; text-decoration: none;">{{ config('brand.support_email') }}</a>
                @endif
            </p>
            <p><a href="https://romansofts.co.tz" style="color: #206bc4; text-decoration: none;">RomanSofts</a></p>
        </div>
    </div>
</div>
@endsection
