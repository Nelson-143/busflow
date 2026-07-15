<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <meta name="theme-color" content="#ffffff">
    <link rel="manifest" href="<?php echo e(asset('manifest.json')); ?>">
    <link rel="icon" href="<?php echo e(asset('frontend/assets/img/favicon.png')); ?>">
    <link href="<?php echo e(asset('dist/css/tabler.min.css')); ?>" rel="stylesheet">
    <title><?php echo $__env->yieldContent('title', 'Driver App'); ?></title>
    <style>
        body { background: #f4f7fb; }
        .driver-shell { max-width: 720px; margin: 0 auto; min-height: 100vh; padding-bottom: 84px; }
        .driver-top { position: sticky; top: 0; z-index: 20; background: rgba(255,255,255,.96); border-bottom: 1px solid rgba(4,32,69,.08); backdrop-filter: blur(12px); }
        .driver-nav { position: fixed; left: 50%; bottom: 0; transform: translateX(-50%); z-index: 30; width: min(720px, 100%); background: rgba(255,255,255,.98); border-top: 1px solid rgba(4,32,69,.08); box-shadow: 0 -8px 30px rgba(15,23,42,.08); }
        .driver-nav a { flex: 1; display: flex; flex-direction: column; align-items: center; gap: 3px; padding: 9px 4px 8px; text-align: center; color: #667085; text-decoration: none; font-size: 11px; line-height: 1.1; }
        .driver-nav a svg { width: 20px; height: 20px; stroke-width: 1.8; }
        .driver-nav a.active { color: var(--tblr-primary); font-weight: 700; }
        .driver-main { padding: 1rem; }
        .driver-page-title { font-size: 1.05rem; font-weight: 700; line-height: 1.2; }
        .driver-hero { background: linear-gradient(135deg, #ffffff 0%, #eef6ff 58%, #eefbf2 100%); border: 1px solid rgba(15,23,42,.08); box-shadow: 0 16px 42px rgba(15,23,42,.08); }
        .driver-pill { display: inline-flex; align-items: center; gap: .35rem; padding: .35rem .6rem; border-radius: 999px; background: rgba(255,255,255,.76); border: 1px solid rgba(15,23,42,.08); font-size: .78rem; color: #475467; }
        .driver-stat { min-height: 104px; border: 0; box-shadow: 0 10px 28px rgba(15,23,42,.06); }
        .driver-trip-card { border: 0; box-shadow: 0 14px 34px rgba(15,23,42,.08); overflow: hidden; }
        .driver-route-dot { width: 10px; height: 10px; border-radius: 999px; background: var(--tblr-primary); box-shadow: 0 0 0 4px rgba(var(--tblr-primary-rgb), .14); }
        .driver-route-line { width: 2px; min-height: 28px; margin-left: 4px; background: #d9e2ef; }
        .trip-progress { height: 8px; border-radius: 999px; overflow: hidden; background: #e9edf3; }
        .trip-progress span { display: block; height: 100%; background: var(--tblr-primary); }
        .driver-check-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: .6rem; }
        .driver-check { position: relative; display: flex; align-items: center; gap: .6rem; min-height: 52px; padding: .75rem; border: 1px solid var(--tblr-border-color); border-radius: 8px; background: #fff; }
        .driver-check .form-check-input { margin: 0; width: 1.15rem; height: 1.15rem; }
        .driver-check:has(.form-check-input:checked) { border-color: rgba(var(--tblr-primary-rgb), .45); background: rgba(var(--tblr-primary-rgb), .06); }
        .driver-compact-actions .btn { min-height: 44px; }
        details.card > summary.card-header { list-style: none; cursor: pointer; }
        details.card > summary.card-header::-webkit-details-marker { display: none; }
        details.card > summary.card-header:after { content: "Open"; margin-left: auto; color: var(--tblr-primary); font-weight: 700; font-size: .8rem; }
        details.card[open] > summary.card-header:after { content: "Close"; }
        @media (min-width: 768px) {
            .driver-main { padding: 1.25rem; }
            .driver-check-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); }
        }
        @media (max-width: 360px) {
            .driver-check-grid { grid-template-columns: 1fr; }
        }
        .signature-pad { min-height: 110px; border: 1px dashed #98a2b3; border-radius: 6px; background: #fff; }
    </style>
    <?php echo $__env->yieldPushContent('page-styles'); ?>
</head>
<body>
    <?php
        $driverTenant = auth()->user()?->tenant;
        $driverCompanyName = $driverTenant?->name ?? 'Transport Company';
    ?>
    <div class="driver-shell">
        <div class="driver-top">
            <div class="d-flex align-items-center justify-content-between px-3 py-3">
                <div>
                    <div class="text-secondary small">Driver portal</div>
                    <div class="fw-bold"><?php echo e($driverCompanyName); ?></div>
                    <div class="driver-page-title"><?php echo $__env->yieldContent('heading', auth()->user()->name); ?></div>
                </div>
                <div class="text-secondary small d-none d-sm-block me-2">TruckFlow</div>
                <form method="POST" action="<?php echo e(route('logout')); ?>">
                    <?php echo csrf_field(); ?>
                    <button class="btn btn-sm">Logout</button>
                </form>
            </div>
        </div>

        <main class="driver-main">
            <?php if(session('success')): ?><div class="alert alert-success"><?php echo e(session('success')); ?></div><?php endif; ?>
            <?php if(isset($errors) && $errors->any()): ?><div class="alert alert-danger"><ul class="mb-0"><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($error); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul></div><?php endif; ?>
            <?php echo $__env->yieldContent('content'); ?>
        </main>
    </div>

    <nav class="driver-nav d-flex">
        <a class="<?php echo e(request()->routeIs('driver.dashboard') ? 'active' : ''); ?>" href="<?php echo e(route('driver.dashboard')); ?>">
            <svg xmlns="http://www.w3.org/2000/svg" class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M5 12l-2 0l9 -9l9 9l-2 0"/><path d="M5 12v7a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-7"/><path d="M9 21v-6a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v6"/></svg>
            <span>Home</span>
        </a>
        <a class="<?php echo e(request()->routeIs('driver.trips.*') ? 'active' : ''); ?>" href="<?php echo e(route('driver.trips.index')); ?>">
            <svg xmlns="http://www.w3.org/2000/svg" class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M7 17m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0"/><path d="M17 17m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0"/><path d="M5 17h-2v-6l2 -5h9l4 5h3v6h-2"/><path d="M9 17h6"/><path d="M6 11h11"/></svg>
            <span>Trips</span>
        </a>
        <a class="<?php echo e(request()->routeIs('driver.expenses.*') ? 'active' : ''); ?>" href="<?php echo e(route('driver.expenses.create')); ?>">
            <svg xmlns="http://www.w3.org/2000/svg" class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M17 8v-3a1 1 0 0 0 -1 -1h-10a2 2 0 0 0 0 4h12a1 1 0 0 1 1 1v3"/><path d="M19 12v7a1 1 0 0 1 -1 1h-12a2 2 0 0 1 -2 -2v-12"/><path d="M16 16h.01"/></svg>
            <span>Expenses</span>
        </a>
        <a class="<?php echo e(request()->routeIs('driver.profile') ? 'active' : ''); ?>" href="<?php echo e(route('driver.profile')); ?>">
            <svg xmlns="http://www.w3.org/2000/svg" class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0"/><path d="M6 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2"/></svg>
            <span>Profile</span>
        </a>
    </nav>

    <script src="<?php echo e(asset('dist/js/tabler.min.js')); ?>"></script>
    <script>
        if ('serviceWorker' in navigator) {
            navigator.serviceWorker.register('<?php echo e(asset('service-worker.js')); ?>').catch(function () {});
        }
    </script>
    <?php echo $__env->yieldPushContent('page-scripts'); ?>
</body>
</html>
<?php /**PATH C:\rstoresV1R\busflow\resources\views\company\driver\layout.blade.php ENDPATH**/ ?>