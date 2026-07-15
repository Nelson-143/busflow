<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <meta name="description" content="<?php echo e(config('brand.description')); ?> Powered by RomanSofts." />
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>" />
    <meta name="theme-color" content="#7ed957" />

    <!-- Open Graph / Twitter -->
    <meta name="twitter:card" content="summary" />
    <meta name="twitter:title" content="<?php echo e(config('brand.name')); ?> | Passenger and Parcel Operations" />
    <meta name="twitter:description" content="<?php echo e(config('brand.description')); ?>" />
    <meta name="twitter:image:src" content="<?php echo e(asset('logo.png')); ?>" />
    <meta property="og:description" content="<?php echo e(config('brand.description')); ?> Powered by RomanSofts." />

    <link rel="manifest" href="<?php echo e(asset('manifest.json')); ?>" />
    <link rel="icon" href="<?php echo e(asset('frontend/assets/img/favicon.png')); ?>" />

    <title><?php echo $__env->yieldContent('title', config('brand.name')); ?></title>

    <!-- Tabler CSS -->
    <link href="<?php echo e(asset('dist/css/tabler.min.css')); ?>" rel="stylesheet" />
    <link href="<?php echo e(asset('dist/css/tabler-vendors.min.css')); ?>" rel="stylesheet" />
    <link href="<?php echo e(asset('dist/css/demo.min.css')); ?>" rel="stylesheet" />

    <!-- Lord Icons -->
    <script src="https://cdn.lordicon.com/lordicon.js"></script>

    <style>
        @import url('https://rsms.me/inter/inter.css');

        /* ── Brand Variables ── */
        :root {
            --tblr-font-sans-serif: 'Inter Var', -apple-system, BlinkMacSystemFont, Segoe UI, Helvetica Neue, sans-serif;
            --tblr-primary: #7ed957;
            --tblr-primary-rgb: 126, 217, 87;
            --tblr-link-color: #2f7d16;
            --tblr-body-bg: #f7fbf5;
            --tblr-body-color: #111111;
        }

        body {
            font-feature-settings: "cv03", "cv04", "cv11";
        }

        .btn-primary,
        .btn-outline-primary {
            --tblr-btn-bg: #7ed957;
            --tblr-btn-border-color: #7ed957;
            --tblr-btn-hover-bg: #69c148;
            --tblr-btn-hover-border-color: #69c148;
            --tblr-btn-color: #000;
            --tblr-btn-active-bg: #69c148;
            --tblr-btn-active-border-color: #69c148;
        }

        .form-control:focus { box-shadow: none; }

        /* ── Blur Page Loader ── */
        #page-loader {
            position: fixed;
            inset: 0;
            z-index: 9999;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            gap: 14px;
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            background: rgba(247, 251, 245, 0.55);
            transition: opacity 0.4s ease, visibility 0.4s ease;
        }

        #page-loader.fade-out {
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
        }

        .loader-logo {
            width: 56px;
            height: 56px;
            object-fit: contain;
            animation: loader-pulse 1.2s ease-in-out infinite;
        }

        @keyframes loader-pulse {
            0%, 100% { transform: scale(1);   opacity: 1; }
            50%       { transform: scale(1.1); opacity: 0.7; }
        }

        .loader-bar {
            width: 160px;
            height: 3px;
            background: rgba(126, 217, 87, 0.2);
            border-radius: 99px;
            overflow: hidden;
        }

        .loader-bar-fill {
            height: 100%;
            width: 40%;
            background: #7ed957;
            border-radius: 99px;
            animation: loader-slide 1s ease-in-out infinite;
        }

        @keyframes loader-slide {
            0%   { transform: translateX(-100%); }
            100% { transform: translateX(400%); }
        }

        .loader-text {
            font-size: 12px;
            color: #555;
            letter-spacing: 0.04em;
        }

        /* ── Lord icon alignment ── */
        lord-icon {
            vertical-align: middle;
            margin-right: 6px;
        }

        .tf-hero-card,
        .tf-action-card,
        .tf-stat-card {
            border: 1px solid rgba(17, 17, 17, 0.08);
            border-radius: 8px;
            box-shadow: 0 10px 24px rgba(17, 24, 39, 0.06);
        }

        .tf-hero-card {
            background: linear-gradient(135deg, #ffffff 0%, #eef8ea 100%);
        }

        .tf-action-card {
            display: block;
            min-height: 132px;
            color: inherit;
            text-decoration: none;
            transition: transform .16s ease, box-shadow .16s ease, border-color .16s ease;
        }

        .tf-action-card:hover {
            transform: translateY(-2px);
            border-color: rgba(126, 217, 87, 0.65);
            box-shadow: 0 14px 32px rgba(17, 24, 39, 0.10);
            color: inherit;
            text-decoration: none;
        }

        .tf-icon-box {
            width: 42px;
            height: 42px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            background: rgba(126, 217, 87, 0.18);
            color: #2f7d16;
            flex: 0 0 42px;
        }

        .tf-icon-box svg {
            margin: 0;
        }

        .tf-stat-card .h1,
        .tf-stat-card .h2 {
            letter-spacing: 0;
        }

        .tf-muted-panel {
            border: 1px solid rgba(17, 17, 17, 0.08);
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.72);
        }

        .navbar .dropdown-menu {
            border: 1px solid rgba(255, 255, 255, 0.68);
            border-radius: 8px;
            background:
                linear-gradient(145deg, rgba(255, 255, 255, 0.92), rgba(247, 251, 245, 0.76)),
                rgba(255, 255, 255, 0.86);
            box-shadow:
                0 22px 58px rgba(15, 23, 42, 0.18),
                inset 0 1px 0 rgba(255, 255, 255, 0.86);
            padding: 8px;
            overflow: hidden;
        }

        @supports ((backdrop-filter: blur(20px)) or (-webkit-backdrop-filter: blur(20px))) {
            .navbar .dropdown-menu {
                -webkit-backdrop-filter: blur(20px) saturate(165%);
                backdrop-filter: blur(20px) saturate(165%);
            }
        }

        [data-bs-theme="dark"] .navbar .dropdown-menu,
        body[data-bs-theme="dark"] .navbar .dropdown-menu {
            border-color: rgba(255, 255, 255, 0.14);
            background:
                linear-gradient(145deg, rgba(30, 41, 59, 0.94), rgba(15, 23, 42, 0.86)),
                rgba(15, 23, 42, 0.9);
            box-shadow:
                0 22px 58px rgba(0, 0, 0, 0.36),
                inset 0 1px 0 rgba(255, 255, 255, 0.08);
        }

        .navbar .dropdown-header {
            color: #344054;
            font-size: 11px;
            letter-spacing: 0;
            padding: 8px 10px 6px;
        }

        [data-bs-theme="dark"] .navbar .dropdown-header,
        body[data-bs-theme="dark"] .navbar .dropdown-header {
            color: #cbd5e1;
        }

        .navbar .dropdown-divider {
            border-color: rgba(15, 23, 42, 0.08);
            margin: 6px 0;
        }

        .navbar .dropdown-item {
            border-radius: 7px;
            margin: 1px 0;
            color: #111827;
            font-weight: 500;
            transition: background-color .14s ease, color .14s ease, transform .14s ease;
        }

        [data-bs-theme="dark"] .navbar .dropdown-item,
        body[data-bs-theme="dark"] .navbar .dropdown-item {
            color: #f8fafc;
        }

        .navbar .dropdown-item:hover,
        .navbar .dropdown-item:focus {
            background: rgba(126, 217, 87, 0.20);
            color: #174a0d;
            transform: translateX(2px);
        }

        [data-bs-theme="dark"] .navbar .dropdown-item:hover,
        [data-bs-theme="dark"] .navbar .dropdown-item:focus,
        body[data-bs-theme="dark"] .navbar .dropdown-item:hover,
        body[data-bs-theme="dark"] .navbar .dropdown-item:focus {
            background: rgba(126, 217, 87, 0.22);
            color: #ffffff;
        }

        .navbar .dropdown-menu .btn-group {
            padding: 3px;
            border-radius: 8px;
            background: rgba(15, 23, 42, 0.07);
            border: 1px solid rgba(255, 255, 255, 0.58);
        }

        [data-bs-theme="dark"] .navbar .dropdown-menu .btn-group,
        body[data-bs-theme="dark"] .navbar .dropdown-menu .btn-group {
            background: rgba(255, 255, 255, 0.08);
            border-color: rgba(255, 255, 255, 0.12);
        }

        .navbar .dropdown-menu .btn-group .btn {
            border: 0;
            border-radius: 7px;
            box-shadow: none;
        }

        .navbar .dropdown-menu .btn-group .btn:not(.btn-primary) {
            background: transparent;
            color: #475467;
        }

        [data-bs-theme="dark"] .navbar .dropdown-menu .btn-group .btn:not(.btn-primary),
        body[data-bs-theme="dark"] .navbar .dropdown-menu .btn-group .btn:not(.btn-primary) {
            color: #e2e8f0;
        }
    </style>

    <?php echo $__env->yieldPushContent('page-styles'); ?>
    <?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::styles(); ?>

</head>

<body>

    <script src="<?php echo e(asset('dist/js/demo-theme.min.js')); ?>"></script>


    <div id="page-loader">
        <img src="<?php echo e(asset('frontend/assets/img/favicon.png')); ?>" alt="<?php echo e(config('brand.name')); ?>" class="loader-logo" />
        <div class="loader-bar"><div class="loader-bar-fill"></div></div>
        <span class="loader-text">Loading <?php echo e(config('brand.name')); ?>...</span>
    </div>

    <script>
        window.addEventListener('load', function () {
            const loader = document.getElementById('page-loader');
            if (loader) {
                loader.classList.add('fade-out');
                setTimeout(() => loader.remove(), 450);
            }
        });
    </script>


    <?php if(auth()->check() && !auth()->user()->hasVerifiedEmail()): ?>
        <div class="alert alert-warning mb-0 rounded-0 text-center">
            Please verify your email address sent to <strong><?php echo e(auth()->user()->email); ?></strong>.
            <form action="<?php echo e(route('verification.resend')); ?>" method="POST" class="d-inline ms-1">
                <?php echo csrf_field(); ?>
                <button type="submit" class="btn btn-link alert-link p-0 align-baseline">Resend link</button>
            </form>
        </div>
    <?php endif; ?>


    <div class="page">


        <header class="navbar navbar-expand-md d-print-none">
            <div class="container-xl">

                <!-- Mobile toggler -->
                <button class="navbar-toggler" type="button"
                    data-bs-toggle="collapse" data-bs-target="#navbar-menu"
                    aria-controls="navbar-menu" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <!-- Logo -->
                <h1 class="navbar-brand navbar-brand-autodark d-none-navbar-horizontal pe-0 pe-md-3">
                    <a href="<?php echo e(url('/')); ?>" class="d-flex align-items-center text-decoration-none">
                        <img src="<?php echo e(asset('frontend/assets/img/favicon.png')); ?>" alt="<?php echo e(config('brand.name')); ?>"
                             style="width:44px; height:44px; object-fit:contain;" />
                        <?php if(auth()->guard()->check()): ?>
                            <span class="ms-2 d-none d-sm-block">
                                <span class="d-block fw-bold text-reset lh-1"><?php echo e(Auth::user()->tenant?->name ?? config('brand.name')); ?></span>
                                <span class="d-block text-secondary small lh-1 mt-1" style="font-size:0.8rem;"><?php echo e(config('brand.name')); ?></span>
                            </span>
                        <?php endif; ?>
                    </a>
                </h1>

                <!-- Right side: theme toggle, notifications, user menu -->
                <div class="navbar-nav flex-row order-md-last">

                    <!-- Dark / Light toggle -->
                    <div class="d-none d-md-flex align-items-center me-1">
                        <a href="?theme=dark" class="nav-link px-0 hide-theme-dark"
                           title="Enable dark mode" data-bs-toggle="tooltip" data-bs-placement="bottom">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                                 viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                 stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M12 3c.132 0 .263 0 .393 0a7.5 7.5 0 0 0 7.92 12.446a9 9 0 1 1 -8.313 -12.454z"/>
                            </svg>
                        </a>
                        <a href="?theme=light" class="nav-link px-0 hide-theme-light"
                           title="Enable light mode" data-bs-toggle="tooltip" data-bs-placement="bottom">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                                 viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                 stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M12 12m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0"/>
                                <path d="M3 12h1m8 -9v1m8 8h1m-9 8v1m-6.4 -15.4l.7 .7m12.1 -.7l-.7 .7m0 11.4l.7 .7m-12.1 -.7l-.7 .7"/>
                            </svg>
                        </a>
                    </div>

                    <!-- Notifications -->


                    <!-- User dropdown -->
                    <?php
                        $currentTenant = Auth::user()?->tenant;
                        $currentPlanName = $currentTenant?->custom_plan_name ?: \Illuminate\Support\Str::headline($currentTenant?->subscription_plan ?: 'No plan');
                        $currentPlanStatus = $currentTenant?->subscription_status_label ?: 'No active plan';
                        $currentPlanDeadline = match ($currentTenant?->subscription_status) {
                            'trialing' => $currentTenant?->trial_ends_at,
                            'active' => $currentTenant?->subscription_expires_at,
                            'grace_period', 'past_due' => $currentTenant?->grace_ends_at,
                            default => null,
                        };
                    ?>
                    <div class="nav-item dropdown ms-2">
                        <a href="#" class="nav-link d-flex lh-1 text-reset p-0"
                           data-bs-toggle="dropdown" aria-label="Open user menu">
                            <span class="avatar avatar-rounded"
                                  style="background-color:#7ed957; color:#000; width:36px; height:36px; line-height:36px; text-align:center; font-size:13px; font-weight:600;">
                                <?php echo e(substr(Auth::user()->name, 0, 1)); ?><?php echo e(substr(Auth::user()->name, strpos(Auth::user()->name, ' ') + 1, 1)); ?>

                            </span>
                            <div class="d-none d-xl-block ps-2">
                                <div><?php echo e(Auth::user()->name); ?></div>
                                <div class="mt-1 small text-muted"><?php echo e(method_exists(Auth::user(), 'getRoleNames') ? Auth::user()->getRoleNames()->first() : (Auth::user()->role ?? 'User')); ?></div>
                                <div class="mt-1 small text-muted">
                                    Plan: <?php echo e($currentPlanName); ?>

                                </div>
                            </div>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end">
                            <div class="dropdown-header">
                                <div class="fw-bold">Subscription</div>
                                <div><?php echo e($currentPlanName); ?> · <?php echo e($currentPlanStatus); ?></div>
                                <?php if($currentPlanDeadline): ?>
                                    <div class="small text-muted">Ends <?php echo e($currentPlanDeadline->format('M d, Y')); ?></div>
                                <?php endif; ?>
                            </div>
                            <div class="dropdown-divider"></div>
                            <a href="<?php echo e(route('profile.edit')); ?>" class="dropdown-item">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon dropdown-item-icon" width="24" height="24"
                                     viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                     stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                    <path d="M10.325 4.317c.426 -1.756 2.924 -1.756 3.35 0a1.724 1.724 0 0 0 2.573 1.066c1.543 -.94 3.31 .826 2.37 2.37a1.724 1.724 0 0 0 1.065 2.572c1.756 .426 1.756 2.924 0 3.35a1.724 1.724 0 0 0 -1.066 2.573c.94 1.543 -.826 3.31 -2.37 2.37a1.724 1.724 0 0 0 -2.572 1.065c-.426 1.756 -2.924 1.756 -3.35 0a1.724 1.724 0 0 0 -2.573 -1.066c-1.543 .94 -3.31 -.826 -2.37 -2.37a1.724 1.724 0 0 0 -1.065 -2.572c-1.756 -.426 -1.756 -2.924 0 -3.35a1.724 1.724 0 0 0 1.066 -2.573c-.94 -1.543 .826 -3.31 2.37 -2.37c1 .608 2.296 .07 2.572 -1.065z"/>
                                    <path d="M12 12m-3 0a3 3 0 1 0 6 0a3 3 0 1 0 -6 0"/>
                                </svg>
                                <?php echo e(__('Account')); ?>

                            </a>


                            <a href="<?php echo e(route('subscriptions.index')); ?>" class="dropdown-item">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon dropdown-item-icon" width="24" height="24"
                                     viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                     stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                    <path d="M4 19a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"/>
                                    <path d="M12.5 17h-6.5v-14h-2"/>
                                    <path d="M6 5l14 1l-.854 5.977m-2.646 1.023h-10.5"/>
                                    <path d="M19 22v-6"/><path d="M22 19l-3 -3l-3 3"/>
                                </svg>
                                <?php echo e(__('Subscriptions')); ?>

                            </a>


                            <div class="dropdown-divider"></div>
                            <form action="<?php echo e(route('logout')); ?>" method="post">
                                <?php echo csrf_field(); ?>
                                <button type="submit" class="dropdown-item text-danger">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon dropdown-item-icon" width="24" height="24"
                                         viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                         stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M14 8v-2a2 2 0 0 0 -2 -2h-7a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h7a2 2 0 0 0 2 -2v-2"/>
                                        <path d="M9 12h12l-3 -3"/><path d="M18 15l3 -3"/>
                                    </svg>
                                    <?php echo e(__('Logout')); ?>

                                </button>
                            </form>
                        </div>
                    </div>

                </div>
            </div>
        </header>


        <header class="navbar-expand-md">
            <div class="collapse navbar-collapse" id="navbar-menu">
                <div class="navbar">
                    <div class="container-xl">
                        <ul class="navbar-nav">
                            <?php
                                $tfNavUser = Auth::user();
                                $tfNavUser?->loadMissing('teamProfile', 'roles');
                                $tfNavHasTeamProfile = $tfNavUser ? (bool) $tfNavUser->teamProfile : false;
                                $tfCanOwnerWorkspace = $tfNavUser && (($tfNavUser->role === 'company_admin') || $tfNavUser->hasPermission('access_owner_workspace'));
                                $tfCanDispatchWorkspace = $tfNavUser && (($tfNavUser->role === 'dispatcher' && ! $tfNavHasTeamProfile) || $tfNavUser->hasAnyPermission(['access_dispatch_workspace', 'view_trips', 'assign_trips']));
                                $tfCanFrontDeskWorkspace = $tfNavUser && (($tfNavUser->role === 'front_desk_clerk' && ! $tfNavHasTeamProfile) || $tfNavUser->hasAnyPermission(['access_front_desk_workspace', 'create_waybills', 'scan_barcodes']));
                                $tfCanFinanceWorkspace = $tfNavUser && (($tfNavUser->role === 'accountant' && ! $tfNavHasTeamProfile) || $tfNavUser->hasAnyPermission(['access_finance_workspace', 'view_financial_reports', 'generate_invoices', 'record_payments']));
                            ?>
                            <?php if(! $tfCanOwnerWorkspace && $tfCanDispatchWorkspace): ?>
                            <li class="nav-item <?php echo e(request()->is('dispatch') ? 'active' : ''); ?>">
                                <a class="nav-link" href="<?php echo e(route('dispatcher.dashboard')); ?>">
                                    <span class="nav-link-icon d-md-none d-lg-inline-block">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M4 19v-9.5l8 -5.5l8 5.5v9.5a1 1 0 0 1 -1 1h-14a1 1 0 0 1 -1 -1z"/><path d="M9 20v-6h6v6"/></svg>
                                    </span>
                                    <span class="nav-link-title"><?php echo e(__('Dispatch')); ?></span>
                                </a>
                            </li>
                            <li class="nav-item dropdown <?php echo e(request()->is('dispatch/shipments*','dispatch/trips*','dispatch/tracking*','dispatch/manifests*') ? 'active' : ''); ?>">
                                <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside" role="button" aria-expanded="false">
                                    <span class="nav-link-icon d-md-none d-lg-inline-block">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M9 5h-2a2 2 0 0 0 -2 2v12"/><path d="M15 5h2a2 2 0 0 1 2 2v12"/><path d="M9 3h6v4h-6z"/><path d="M9 14h6"/><path d="M9 18h6"/><path d="M5 19h14"/></svg>
                                    </span>
                                    <span class="nav-link-title"><?php echo e(__('Operations')); ?></span>
                                </a>
                                <div class="dropdown-menu">
                                    <a class="dropdown-item" href="<?php echo e(route('dispatcher.shipments.index')); ?>"><?php echo e(__('Bookings')); ?></a>
                                    <a class="dropdown-item" href="<?php echo e(route('dispatcher.trips.index')); ?>"><?php echo e(__('Trips')); ?></a>
                                    <a class="dropdown-item" href="<?php echo e(route('dispatcher.manifests.index')); ?>"><?php echo e(__('Manifests')); ?></a>
                                    <a class="dropdown-item" href="<?php echo e(route('dispatcher.tracking.index')); ?>"><?php echo e(__('Live Tracking')); ?></a>
                                </div>
                            </li>
                            <li class="nav-item <?php echo e(request()->is('dispatch/expenses*') ? 'active' : ''); ?>">
                                <a class="nav-link" href="<?php echo e(route('dispatcher.expenses.index')); ?>">
                                    <span class="nav-link-icon d-md-none d-lg-inline-block">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M17 8v-3a1 1 0 0 0 -1 -1h-10a2 2 0 0 0 0 4h12a1 1 0 0 1 1 1v3"/><path d="M19 12v5a1 1 0 0 1 -1 1h-12a2 2 0 0 1 -2 -2v-10"/><path d="M16 14h.01"/></svg>
                                    </span>
                                    <span class="nav-link-title"><?php echo e(__('Expenses')); ?></span>
                                </a>
                            </li>
                            <li class="nav-item <?php echo e(request()->is('dispatch/maintenance*') ? 'active' : ''); ?>">
                                <a class="nav-link" href="<?php echo e(route('dispatcher.maintenance.index')); ?>">
                                    <span class="nav-link-icon d-md-none d-lg-inline-block">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M7 10h3v-3l-1.5 -1.5a3.5 3.5 0 0 1 4.95 4.95l5.05 5.05a2 2 0 0 1 -2.83 2.83l-5.05 -5.05a3.5 3.5 0 0 1 -4.95 -4.95z"/></svg>
                                    </span>
                                    <span class="nav-link-title"><?php echo e(__('Maintenance')); ?></span>
                                </a>
                            </li>
                            <li class="nav-item <?php echo e(request()->is('dispatch/reports*') ? 'active' : ''); ?>">
                                <a class="nav-link" href="<?php echo e(route('dispatcher.reports.index')); ?>">
                                    <span class="nav-link-icon d-md-none d-lg-inline-block">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M4 19h16"/><path d="M7 16v-8"/><path d="M12 16v-12"/><path d="M17 16v-5"/></svg>
                                    </span>
                                    <span class="nav-link-title"><?php echo e(__('Reports')); ?></span>
                                </a>
                            </li>
                            <?php elseif(! $tfCanOwnerWorkspace && $tfCanFrontDeskWorkspace): ?>
                            <li class="nav-item <?php echo e(request()->is('front-desk') ? 'active' : ''); ?>">
                                <a class="nav-link" href="<?php echo e(route('front-desk.dashboard')); ?>">
                                    <span class="nav-link-icon d-md-none d-lg-inline-block">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M4 19v-9.5l8 -5.5l8 5.5v9.5a1 1 0 0 1 -1 1h-14a1 1 0 0 1 -1 -1z"/><path d="M9 20v-6h6v6"/></svg>
                                    </span>
                                    <span class="nav-link-title"><?php echo e(__('Front Desk')); ?></span>
                                </a>
                            </li>
                            <li class="nav-item <?php echo e(request()->is('front-desk/waybills*') ? 'active' : ''); ?>">
                                <a class="nav-link" href="<?php echo e(route('front-desk.waybills.index')); ?>">
                                    <span class="nav-link-icon d-md-none d-lg-inline-block">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M9 5h-2a2 2 0 0 0 -2 2v12"/><path d="M15 5h2a2 2 0 0 1 2 2v12"/><path d="M9 3h6v4h-6z"/><path d="M9 14h6"/><path d="M9 18h6"/><path d="M5 19h14"/></svg>
                                    </span>
                                    <span class="nav-link-title"><?php echo e(__('Waybills')); ?></span>
                                </a>
                            </li>
                            <li class="nav-item <?php echo e(request()->is('front-desk/manifests*') ? 'active' : ''); ?>">
                                <a class="nav-link" href="<?php echo e(route('front-desk.manifests.index')); ?>">
                                    <span class="nav-link-icon d-md-none d-lg-inline-block">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M3 7h18"/><path d="M5 7l1 12h12l1 -12"/><path d="M9 11h6"/></svg>
                                    </span>
                                    <span class="nav-link-title"><?php echo e(__('Manifest')); ?></span>
                                </a>
                            </li>
                            <li class="nav-item <?php echo e(request()->is('front-desk/pickups*') ? 'active' : ''); ?>">
                                <a class="nav-link" href="<?php echo e(route('front-desk.pickups.index')); ?>">
                                    <span class="nav-link-icon d-md-none d-lg-inline-block">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M9 11l3 3l8 -8"/><path d="M20 12v6a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-12a2 2 0 0 1 2 -2h9"/></svg>
                                    </span>
                                    <span class="nav-link-title"><?php echo e(__('Pickups')); ?></span>
                                </a>
                            </li>
                            <li class="nav-item <?php echo e(request()->is('front-desk/search*') ? 'active' : ''); ?>">
                                <a class="nav-link" href="<?php echo e(route('front-desk.search')); ?>">
                                    <span class="nav-link-icon d-md-none d-lg-inline-block">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M10 10m-7 0a7 7 0 1 0 14 0a7 7 0 1 0 -14 0"/><path d="M21 21l-6 -6"/></svg>
                                    </span>
                                    <span class="nav-link-title"><?php echo e(__('Search')); ?></span>
                                </a>
                            </li>
                            <?php elseif(Auth::user()->role === 'warehouse_manager'): ?>
                            <li class="nav-item <?php echo e(request()->is('warehouse') ? 'active' : ''); ?>">
                                <a class="nav-link" href="<?php echo e(route('warehouse.dashboard')); ?>">
                                    <span class="nav-link-icon d-md-none d-lg-inline-block">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M3 21h18"/><path d="M5 21v-13l8 -4v17"/><path d="M19 21v-10l-6 -3"/></svg>
                                    </span>
                                    <span class="nav-link-title"><?php echo e(__('Warehouse')); ?></span>
                                </a>
                            </li>
                            <li class="nav-item <?php echo e(request()->is('warehouse*') ? 'active' : ''); ?>">
                                <a class="nav-link" href="<?php echo e(route('warehouse.dashboard')); ?>">
                                    <span class="nav-link-icon d-md-none d-lg-inline-block">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M9 5h-2a2 2 0 0 0 -2 2v12"/><path d="M15 5h2a2 2 0 0 1 2 2v12"/><path d="M9 14h6"/><path d="M9 18h6"/></svg>
                                    </span>
                                    <span class="nav-link-title"><?php echo e(__('Inventory')); ?></span>
                                </a>
                            </li>
                            <li class="nav-item <?php echo e(request()->is('front-desk/unclaimed*') ? 'active' : ''); ?>">
                                <a class="nav-link" href="<?php echo e(route('front-desk.unclaimed.index')); ?>">
                                    <span class="nav-link-icon d-md-none d-lg-inline-block">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 8v4l3 3"/><path d="M5.64 5.64a9 9 0 1 0 12.72 0"/><path d="M12 2v3"/></svg>
                                    </span>
                                    <span class="nav-link-title"><?php echo e(__('Unclaimed')); ?></span>
                                </a>
                            </li>
                            <li class="nav-item <?php echo e(request()->is('profile*') ? 'active' : ''); ?>">
                                <a class="nav-link" href="<?php echo e(route('profile.edit')); ?>">
                                    <span class="nav-link-icon d-md-none d-lg-inline-block">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0"/><path d="M6 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2"/></svg>
                                    </span>
                                    <span class="nav-link-title"><?php echo e(__('Profile')); ?></span>
                                </a>
                            </li>
                            <?php elseif(! $tfCanOwnerWorkspace && $tfCanFinanceWorkspace): ?>
                            <li class="nav-item dropdown <?php echo e(request()->is('finance*') ? 'active' : ''); ?>">
                                <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside" role="button" aria-expanded="false">
                                    <span class="nav-link-icon d-md-none d-lg-inline-block">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M4 19h16"/><path d="M7 16v-8"/><path d="M12 16v-12"/><path d="M17 16v-5"/></svg>
                                    </span>
                                    <span class="nav-link-title"><?php echo e(__('Finance')); ?></span>
                                </a>
                                <div class="dropdown-menu">
                                    <a class="dropdown-item" href="<?php echo e(route('accountant.dashboard')); ?>"><?php echo e(__('Dashboard')); ?></a>
                                    <a class="dropdown-item" href="<?php echo e(route('finance.quotations.index')); ?>"><?php echo e(__('Quotations')); ?></a>
                                    <a class="dropdown-item" href="<?php echo e(route('finance.invoices.index')); ?>"><?php echo e(__('Invoices')); ?></a>
                                    <a class="dropdown-item" href="<?php echo e(route('finance.payments.index')); ?>"><?php echo e(__('Payments')); ?></a>
                                    <a class="dropdown-item" href="<?php echo e(route('finance.expenses.index')); ?>"><?php echo e(__('Expenses')); ?></a>
                                    <a class="dropdown-item" href="<?php echo e(route('finance.advances.index')); ?>"><?php echo e(__('Driver Advances')); ?></a>
                                    <a class="dropdown-item" href="<?php echo e(route('finance.reports.index')); ?>"><?php echo e(__('Reports')); ?></a>
                                </div>
                            </li>
                            <li class="nav-item <?php echo e(request()->is('notifications*') ? 'active' : ''); ?>">
                                <a class="nav-link" href="<?php echo e(route('notifications.index')); ?>">
                                    <span class="nav-link-icon d-md-none d-lg-inline-block">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M10 5a2 2 0 1 1 4 0a7 7 0 0 1 4 6v3l2 3h-16l2 -3v-3a7 7 0 0 1 4 -6"/><path d="M9 17v1a3 3 0 0 0 6 0v-1"/></svg>
                                    </span>
                                    <span class="nav-link-title"><?php echo e(__('Alerts')); ?></span>
                                </a>
                            </li>
                            <li class="nav-item <?php echo e(request()->is('profile*') ? 'active' : ''); ?>">
                                <a class="nav-link" href="<?php echo e(route('profile.edit')); ?>">
                                    <span class="nav-link-icon d-md-none d-lg-inline-block">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0"/><path d="M6 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2"/></svg>
                                    </span>
                                    <span class="nav-link-title"><?php echo e(__('Profile')); ?></span>
                                </a>
                            </li>
                            <?php else: ?>

                            <li class="nav-item <?php echo e(request()->is('dashboard*','owner/dashboard*') ? 'active' : ''); ?>">
                                <a class="nav-link" href="<?php echo e(route('company.dashboard')); ?>">
                                    <span class="nav-link-icon d-md-none d-lg-inline-block">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M4 19v-9.5l8 -5.5l8 5.5v9.5a1 1 0 0 1 -1 1h-14a1 1 0 0 1 -1 -1z"/><path d="M9 20v-6h6v6"/></svg>
                                    </span>
                                    <span class="nav-link-title"><?php echo e(__('Dashboard')); ?></span>
                                </a>
                            </li>

                            <li class="nav-item <?php echo e(request()->is('owner/booking*') ? 'active' : ''); ?>">
                                <a class="nav-link" href="<?php echo e(route('owner.booking.index')); ?>">
                                    <span class="nav-link-icon d-md-none d-lg-inline-block">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M15 5l0 2"/><path d="M15 11l0 2"/><path d="M15 17l0 2"/><path d="M5 5h14a2 2 0 0 1 2 2v3a2 2 0 0 0 0 4v3a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2v-3a2 2 0 0 0 0 -4v-3a2 2 0 0 1 2 -2"/></svg>
                                    </span>
                                    <span class="nav-link-title"><?php echo e(__('Booking')); ?></span>
                                </a>
                            </li>

                            <li class="nav-item dropdown <?php echo e(request()->is('owner/vehicles*','owner/drivers*','owner/maintenance*','owner/workshop*') ? 'active' : ''); ?>">
                                <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside" role="button" aria-expanded="false">
                                    <span class="nav-link-icon d-md-none d-lg-inline-block">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-truck"><path stroke="none" d="M0 0h24v24H0z" fill="none" /><path d="M5 17a2 2 0 1 0 4 0a2 2 0 1 0 -4 0" /><path d="M15 17a2 2 0 1 0 4 0a2 2 0 1 0 -4 0" /><path d="M5 17h-2v-11a1 1 0 0 1 1 -1h9v12m-4 0h6m4 0h2v-6h-8m0 -5h5l3 5" /></svg>
                                    </span>
                                    <span class="nav-link-title"><?php echo e(__('Fleet')); ?></span>
                                </a>
                                <div class="dropdown-menu">
                                    <a class="dropdown-item" href="<?php echo e(route('owner.vehicles.index')); ?>"><?php echo e(__('Vehicles')); ?></a>
                                    <a class="dropdown-item" href="<?php echo e(route('owner.drivers.index')); ?>"><?php echo e(__('Drivers')); ?></a>
                                    <a class="dropdown-item" href="<?php echo e(route('owner.maintenance.index')); ?>"><?php echo e(__('Maintenance')); ?></a>
                                    <a class="dropdown-item" href="<?php echo e(route('owner.workshop.index')); ?>"><?php echo e(__('Workshop & Parts')); ?></a>
                                </div>
                            </li>

                            <?php
                                $operationIndividualOpen = request()->is('front-desk*', 'dispatch/manifests*');
                                $operationEnterpriseOpen = request()->is('dispatch', 'dispatch/shipments*', 'dispatch/trips*');
                                if (! $operationIndividualOpen && ! $operationEnterpriseOpen) {
                                    $operationIndividualOpen = true;
                                }
                            ?>
                            <li class="nav-item dropdown <?php echo e(request()->is('owner/shipments*','owner/trips*','owner/tracking*','dispatch*','front-desk*') ? 'active' : ''); ?>">
                                <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside" role="button" aria-expanded="false">
                                    <span class="nav-link-icon d-md-none d-lg-inline-block">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M9 5h-2a2 2 0 0 0 -2 2v12"/><path d="M15 5h2a2 2 0 0 1 2 2v12"/><path d="M9 3h6v4h-6z"/><path d="M9 14h6"/><path d="M9 18h6"/><path d="M5 19h14"/></svg>
                                    </span>
                                    <span class="nav-link-title"><?php echo e(__('Operations')); ?></span>
                                </a>
                                <div class="dropdown-menu" id="operation-flow-menu" style="min-width: 320px;">
                                    <h6 class="dropdown-header"><?php echo e(__('Owner Board')); ?></h6>
                                    <a class="dropdown-item" href="<?php echo e(route('owner.shipments.index')); ?>"><?php echo e(__('All Shipments')); ?></a>
                                    <a class="dropdown-item" href="<?php echo e(route('owner.trips.index')); ?>"><?php echo e(__('All Trips')); ?></a>
                                    <a class="dropdown-item" href="<?php echo e(route('dispatcher.trips.reposition.create')); ?>"><?php echo e(__('Truck Reposition')); ?></a>
                                    <a class="dropdown-item" href="<?php echo e(route('owner.tracking.index')); ?>"><?php echo e(__('Tracking Board')); ?></a>
                                    <div class="dropdown-divider"></div>
                                    <div class="px-3 pb-2">
                                        <div class="btn-group w-100" role="group" aria-label="Operation flow selector">
                                            <button id="operation-individual-button" class="btn btn-sm <?php echo e($operationIndividualOpen ? 'btn-primary' : ''); ?>" type="button" data-bs-toggle="collapse" data-bs-target="#operation-individual-flow" aria-expanded="<?php echo e($operationIndividualOpen ? 'true' : 'false'); ?>">
                                                <?php echo e(__('Individual')); ?>

                                            </button>
                                            <button id="operation-enterprise-button" class="btn btn-sm <?php echo e($operationEnterpriseOpen ? 'btn-primary' : ''); ?>" type="button" data-bs-toggle="collapse" data-bs-target="#operation-enterprise-flow" aria-expanded="<?php echo e($operationEnterpriseOpen ? 'true' : 'false'); ?>">
                                                <?php echo e(__('Enterprise')); ?>

                                            </button>
                                        </div>
                                    </div>

                                    <div id="operation-individual-flow" class="collapse <?php echo e($operationIndividualOpen ? 'show' : ''); ?>" data-bs-parent="#operation-flow-menu">
                                        <h6 class="dropdown-header"><?php echo e(__('Individual Parcels')); ?></h6>
                                        <a class="dropdown-item" href="<?php echo e(route('front-desk.dashboard')); ?>"><?php echo e(__('Parcel Desk')); ?></a>
                                        <a class="dropdown-item" href="<?php echo e(route('front-desk.waybills.create')); ?>"><?php echo e(__('Receive Waybill')); ?></a>
                                        <a class="dropdown-item" href="<?php echo e(route('front-desk.manifests.create')); ?>"><?php echo e(__('Plan Vehicle Load')); ?></a>
                                        <a class="dropdown-item" href="<?php echo e(route('front-desk.manifests.index')); ?>"><?php echo e(__('Scan / Close Load')); ?></a>
                                        <a class="dropdown-item" href="<?php echo e(route('dispatcher.manifests.index')); ?>"><?php echo e(__('Dispatch Closed Load')); ?></a>
                                        <a class="dropdown-item" href="<?php echo e(route('front-desk.pickups.index')); ?>"><?php echo e(__('Pickup Release / ePOD')); ?></a>
                                    </div>

                                    <div id="operation-enterprise-flow" class="collapse <?php echo e($operationEnterpriseOpen ? 'show' : ''); ?>" data-bs-parent="#operation-flow-menu">
                                        <h6 class="dropdown-header"><?php echo e(__('Enterprise Shipments')); ?></h6>
                                        <a class="dropdown-item" href="<?php echo e(route('dispatcher.dashboard')); ?>"><?php echo e(__('Enterprise Dispatch Board')); ?></a>
                                        <a class="dropdown-item" href="<?php echo e(route('dispatcher.shipments.create')); ?>"><?php echo e(__('Create B2B / FTL Booking')); ?></a>
                                        <a class="dropdown-item" href="<?php echo e(route('dispatcher.shipments.index')); ?>"><?php echo e(__('Quote & Assign Shipments')); ?></a>
                                        <a class="dropdown-item" href="<?php echo e(route('dispatcher.trips.index')); ?>"><?php echo e(__('Enterprise Trips')); ?></a>
                                    </div>
                                </div>
                            </li>

                            <li class="nav-item <?php echo e(request()->is('owner/customers*') ? 'active' : ''); ?>">
                                <a class="nav-link" href="<?php echo e(route('owner.customers.index')); ?>">
                                    <span class="nav-link-icon d-md-none d-lg-inline-block">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-users"><path stroke="none" d="M0 0h24v24H0z" fill="none" /><path d="M5 7a4 4 0 1 0 8 0a4 4 0 1 0 -8 0" /><path d="M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" /><path d="M16 3.13a4 4 0 0 1 0 7.75" /><path d="M21 21v-2a4 4 0 0 0 -3 -3.85" /></svg>
                                    </span>
                                    <span class="nav-link-title"><?php echo e(__('Customers')); ?></span>
                                </a>
                            </li>

                            <li class="nav-item dropdown <?php echo e(request()->is('owner/finance*','finance*') ? 'active' : ''); ?>">
                                <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside" role="button" aria-expanded="false">
                                    <span class="nav-link-icon d-md-none d-lg-inline-block">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-moneybag"><path stroke="none" d="M0 0h24v24H0z" fill="none" /><path d="M9.5 3h5a1.5 1.5 0 0 1 1.5 1.5a3.5 3.5 0 0 1 -3.5 3.5h-1a3.5 3.5 0 0 1 -3.5 -3.5a1.5 1.5 0 0 1 1.5 -1.5" /><path d="M4 17v-1a8 8 0 1 1 16 0v1a4 4 0 0 1 -4 4h-8a4 4 0 0 1 -4 -4" /></svg>
                                    </span>
                                    <span class="nav-link-title"><?php echo e(__('Finance')); ?></span>
                                </a>
                                <div class="dropdown-menu">

                                    <a class="dropdown-item" href="<?php echo e(route('finance.quotations.index')); ?>"><?php echo e(__('Quotations')); ?></a>
                                    <a class="dropdown-item" href="<?php echo e(route('finance.invoices.index')); ?>"><?php echo e(__('Invoices')); ?></a>
                                    <a class="dropdown-item" href="<?php echo e(route('finance.expenses.index')); ?>"><?php echo e(__('Expenses')); ?></a>
                                    <a class="dropdown-item" href="<?php echo e(route('finance.reports.index')); ?>"><?php echo e(__('Summary')); ?></a>
                                </div>
                            </li>

                            <?php
                                $tfUser = $tfNavUser;
                                $tfHasTeamProfile = $tfNavHasTeamProfile;
                                $tfCanViewReports = $tfUser && (($tfUser->role === 'company_admin')
                                    || $tfUser->hasAnyPermission(['access_reports', 'view_operational_reports', 'view_financial_reports', 'view_tco_reports']));
                            ?>
                            <?php if($tfCanViewReports): ?>
                            <li class="nav-item <?php echo e(request()->is('reports*') ? 'active' : ''); ?>">
                                <a class="nav-link" href="<?php echo e(route('reports.index')); ?>">
                                    <span class="nav-link-icon d-md-none d-lg-inline-block">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-chart-pie"><path stroke="none" d="M0 0h24v24H0z" fill="none" /><path d="M10 3.2a9 9 0 1 0 10.8 10.8a1 1 0 0 0 -1 -1h-6.8a2 2 0 0 1 -2 -2v-7a.9 .9 0 0 0 -1 -.8" /><path d="M15 3.5a9 9 0 0 1 5.5 5.5h-4.5a1 1 0 0 1 -1 -1v-4.5" /></svg>
                                    </span>
                                    <span class="nav-link-title"><?php echo e(__('Reports')); ?></span>
                                </a>
                            </li>
                            <?php endif; ?>

                            <?php
                                $tfTenant = $tfUser?->tenant;
                                $tfBooksOwnerRole = in_array($tfUser?->role, ['company_admin', 'owner', 'company_owner', 'admin'], true);
                                $tfZohoBooks = $tfTenant?->settings['zoho_books'] ?? [];
                                $tfZohoOrganizationId = $tfZohoBooks['organization_id'] ?? null;
                                $tfZohoUrl = filled($tfZohoOrganizationId)
                                    ? rtrim((string) config('services.zoho.books_url', 'https://books.zoho.com'), '/').'/app/organizations/'.$tfZohoOrganizationId
                                    : (string) config('services.zoho.books_url', 'https://books.zoho.com');
                                $tfCanViewBooks = $tfUser && $tfTenant
                                    && ($tfBooksOwnerRole
                                        || $tfUser->hasPermission('access_owner_workspace')
                                        || $tfUser->hasAnyPermission(['view_books_module', 'manage_zoho_books', 'sync_records_to_zoho']));
                            ?>
                            <?php if($tfCanViewBooks): ?>
                            <li class="nav-item dropdown <?php echo e(request()->is('books*') ? 'active' : ''); ?>">
                                <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside" role="button" aria-expanded="false">
                                    <span class="nav-link-icon d-md-none d-lg-inline-block">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-books" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M5 4h4a3 3 0 0 1 3 3v12a3 3 0 0 0 -3 -3h-4z"/><path d="M19 4h-4a3 3 0 0 0 -3 3v12a3 3 0 0 1 3 -3h4z"/></svg>
                                    </span>
                                    <span class="nav-link-title"><?php echo e(__('Books')); ?></span>
                                </a>
                                <div class="dropdown-menu">
                                    <a class="dropdown-item" href="<?php echo e($tfZohoUrl); ?>" target="_blank" rel="noopener"><?php echo e(__('Books')); ?></a>
                                    <a class="dropdown-item <?php echo e(request()->routeIs('books.sync.index') ? 'active' : ''); ?>" href="<?php echo e(route('books.sync.index')); ?>"><?php echo e(__('Books Sync')); ?></a>
                                </div>
                            </li>
                            <?php endif; ?>

                            <li class="nav-item dropdown <?php echo e(request()->is('owner/team*','owner/settings*','owner/busflow-setup*','profile*') ? 'active' : ''); ?>">
                                <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside" role="button" aria-expanded="false">
                                    <span class="nav-link-icon d-md-none d-lg-inline-block">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M10.325 4.317c.426 -1.756 2.924 -1.756 3.35 0a1.724 1.724 0 0 0 2.573 1.066c1.543 -.94 3.31 .826 2.37 2.37a1.724 1.724 0 0 0 1.065 2.572c1.756 .426 1.756 2.924 0 3.35a1.724 1.724 0 0 0 -1.066 2.573c.94 1.543 -.826 3.31 -2.37 2.37a1.724 1.724 0 0 0 -2.572 1.065c-.426 1.756 -2.924 1.756 -3.35 0a1.724 1.724 0 0 0 -2.573 -1.066c-1.543 .94 -3.31 -.826 -2.37 -2.37a1.724 1.724 0 0 0 -1.065 -2.572c-1.756 -.426 -1.756 -2.924 0 -3.35a1.724 1.724 0 0 0 1.066 -2.573c-.94 -1.543 .826 -3.31 2.37 -2.37c1 .608 2.296 .07 2.572 -1.065z"/><path d="M9 12a3 3 0 1 0 6 0a3 3 0 0 0 -6 0"/></svg>
                                    </span>
                                    <span class="nav-link-title"><?php echo e(__('Setup')); ?></span>
                                </a>
                                <div class="dropdown-menu">
                                    <a class="dropdown-item" href="<?php echo e(route('owner.team.index')); ?>"><?php echo e(__('Team')); ?></a>
                                    <a class="dropdown-item" href="<?php echo e(route('owner.settings.index')); ?>"><?php echo e(__('Company Settings')); ?></a>
                                </div>
                            </li>

                            <?php endif; ?>

                            
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown"
                                   data-bs-auto-close="outside" role="button" aria-expanded="false">
                                    <span class="nav-link-icon d-md-none d-lg-inline-block">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                            <path d="M4 5h7"/><path d="M7 4c0 4.846 0 7 .5 8"/>
                                            <path d="M10 8.5c0 2.286 -2 4.5 -3.5 4.5s-2.5 -1.135 -2.5 -2c0 -2 1 -3 3 -3s5 .57 5 2.857c0 1.524 -.667 2.571 -2 3.143"/>
                                            <path d="M12 20l4 -9l4 9"/><path d="M19.1 18h-6.2"/>
                                        </svg>
                                    </span>
                                    <span class="nav-link-title"><?php echo e(__('Language')); ?></span>
                                </a>
                                <div class="dropdown-menu">
                                    <div class="dropdown-menu-columns">
                                        <div class="dropdown-menu-column">
                                           <a class="dropdown-item" href="<?php echo e(route('change-locale', 'en')); ?>">
                                                                <?php echo e(__('English')); ?>

                                                            </a>
                                                            <a class="dropdown-item" href="<?php echo e(route('change-locale', 'sw')); ?>">
                                                                <?php echo e(__('Swahili')); ?>

                                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </li>

                        </ul>
                    </div>
                </div>
            </div>
        </header>


        <div class="page-wrapper">
            <div>
                <?php if(auth()->guard()->check()): ?>
                    <?php
                        $subscriptionBannerTenant = Auth::user()?->tenant;
                        $subscriptionBannerStatus = $subscriptionBannerTenant?->subscription_status;
                        $subscriptionBannerDeadline = in_array($subscriptionBannerStatus, ['grace_period', 'past_due'], true)
                            ? $subscriptionBannerTenant?->grace_ends_at
                            : null;
                        $subscriptionBannerDays = $subscriptionBannerDeadline
                            ? max(0, now()->startOfDay()->diffInDays($subscriptionBannerDeadline->copy()->startOfDay(), false))
                            : null;
                        $showSubscriptionBanner = in_array($subscriptionBannerStatus, ['grace_period', 'past_due', 'suspended'], true)
                            && !request()->routeIs('subscriptions.*');
                    ?>

                    <?php if($showSubscriptionBanner): ?>
                        <div class="container-xl pt-3 d-print-none">
                            <div class="alert <?php echo e($subscriptionBannerStatus === 'suspended' ? 'alert-danger' : 'alert-warning'); ?> mb-0 shadow-sm border-0">
                                <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                                    <div>
                                        <h4 class="alert-title mb-1">
                                            <?php if($subscriptionBannerStatus === 'suspended'): ?>
                                                Read-only mode is active
                                            <?php else: ?>
                                                Grace period active
                                            <?php endif; ?>
                                        </h4>
                                        <div class="text-secondary">
                                            <?php if($subscriptionBannerStatus === 'suspended'): ?>
                                                Renew to resume creating, editing, uploads, and messages.
                                            <?php else: ?>
                                                <?php if($subscriptionBannerDeadline): ?>
                                                    <?php echo e($subscriptionBannerDays); ?> <?php echo e(\Illuminate\Support\Str::plural('day', $subscriptionBannerDays)); ?> left. Grace ends <?php echo e($subscriptionBannerDeadline->format('M d, Y')); ?>.
                                                <?php else: ?>
                                                    Renew soon to avoid read-only mode.
                                                <?php endif; ?>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <a href="<?php echo e(route('subscriptions.index')); ?>" class="btn <?php echo e($subscriptionBannerStatus === 'suspended' ? 'btn-danger' : 'btn-warning'); ?> flex-shrink-0">
                                        Renew now
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>

                <?php echo $__env->yieldContent('content'); ?>
                <?php echo $__env->yieldContent('finassist'); ?>
                <?php echo $__env->yieldContent('Debts'); ?>
                <?php echo $__env->yieldContent('rsmplay'); ?>
                <?php echo $__env->yieldContent('stocktrans'); ?>
                <?php echo $__env->yieldContent('Damage'); ?>
                <?php echo $__env->yieldContent('matumizi'); ?>
                <?php echo $__env->yieldContent('budget'); ?>
                <?php echo $__env->yieldContent('report'); ?>
            </div>


            <footer class="footer footer-transparent d-print-none">
                <div class="container-xl">
                    <div class="row text-center align-items-center flex-row-reverse">
                        <div class="col-12 col-lg-auto mt-3 mt-lg-0">
                            <ul class="list-inline list-inline-dots mb-0">
                                <li class="list-inline-item">
                                    Copyright &copy; <?php echo e(now()->year); ?>

                                    <a href="." class="link-secondary"><?php echo e(config('brand.name')); ?></a>. Powered by RomanSofts.
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </footer>
        </div>

    </div>
    



    <?php echo $__env->yieldPushContent('page-libraries'); ?>
    <script src="<?php echo e(asset('dist/js/tabler.min.js')); ?>" defer></script>
    <script src="<?php echo e(asset('dist/js/demo.min.js')); ?>" defer></script>
    <?php echo $__env->yieldPushContent('page-scripts'); ?>
    <?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::scripts(); ?>



    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const individualFlow = document.getElementById('operation-individual-flow');
            const enterpriseFlow = document.getElementById('operation-enterprise-flow');
            const individualButton = document.getElementById('operation-individual-button');
            const enterpriseButton = document.getElementById('operation-enterprise-button');

            function setOperationFlow(active) {
                individualButton?.classList.toggle('btn-primary', active === 'individual');
                enterpriseButton?.classList.toggle('btn-primary', active === 'enterprise');
                individualButton?.setAttribute('aria-expanded', active === 'individual' ? 'true' : 'false');
                enterpriseButton?.setAttribute('aria-expanded', active === 'enterprise' ? 'true' : 'false');
            }

            individualFlow?.addEventListener('shown.bs.collapse', function () {
                setOperationFlow('individual');
            });

            enterpriseFlow?.addEventListener('shown.bs.collapse', function () {
                setOperationFlow('enterprise');
            });
        });

        function markAllAsRead() {
            fetch('/notifications/mark-all-read', {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>', 'Content-Type': 'application/json' }
            }).then(r => r.json()).then(d => { if (d.message) location.reload(); });
        }

        function markNotificationAsRead(id) {
            fetch(`/notifications/${id}/mark-as-read`, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>', 'Content-Type': 'application/json' }
            }).then(r => r.json()).then(d => { if (d.message) location.reload(); });
        }
    </script>


    <script>
        if ('serviceWorker' in navigator) {
            navigator.serviceWorker.register('<?php echo e(asset('service-worker.js')); ?>')
                .then(reg => console.log('SW registered:', reg.scope))
                .catch(err => console.error('SW failed:', err));
        }
    </script>

</body>
</html>
<?php /**PATH C:\rstoresV1R\busflow\resources\views/layouts/tabler.blade.php ENDPATH**/ ?>