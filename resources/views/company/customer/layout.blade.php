<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" href="{{ asset('frontend/assets/img/favicon.png') }}">
    <link href="{{ asset('dist/css/tabler.min.css') }}" rel="stylesheet">
    <title>@yield('title', 'Customer Portal')</title>
    <style>
        :root{--tblr-primary:#7ed957;--tblr-primary-rgb:126,217,87}
        body{background:#f6f8f7}.portal-shell{min-height:100vh}.portal-nav{background:#fff;border-bottom:1px solid rgba(0,0,0,.08)}
        .portal-stat{min-height:118px}.step-dot{width:10px;height:10px;border-radius:999px;background:#7ed957;display:inline-block}
    </style>
    @stack('page-styles')
</head>
<body>
@php
    $customerTenant = auth()->user()?->tenant;
    $customerCompanyName = $customerTenant?->name ?? 'Transport Company';
@endphp
<div class="portal-shell">
    <header class="portal-nav">
        <div class="container-xl py-3 d-flex align-items-center justify-content-between">
            <div>
                <div class="text-secondary small">Client portal</div>
                <div class="fw-bold">{{ $customerCompanyName }}</div>
                <div class="text-secondary">@yield('heading', auth()->user()->name) - TruckFlow</div>
            </div>
            <div class="btn-list">
                <a href="{{ route('customer.portal') }}" class="btn btn-sm {{ request()->routeIs('customer.portal') ? 'btn-primary' : '' }}">Dashboard</a>
                <a href="{{ route('customer.shipments.index') }}" class="btn btn-sm {{ request()->routeIs('customer.shipments.*') ? 'btn-primary' : '' }}">Shipments</a>
                <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn btn-sm">Logout</button></form>
            </div>
        </div>
    </header>
    <main class="py-4">
        <div class="container-xl">
            @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
            @if(isset($errors) && $errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
        </div>
        @yield('content')
    </main>
</div>
<script src="{{ asset('dist/js/tabler.min.js') }}"></script>
@stack('page-scripts')
</body>
</html>
