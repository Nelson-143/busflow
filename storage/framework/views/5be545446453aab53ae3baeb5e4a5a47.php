<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <link rel="icon" href="<?php echo e(asset('frontend/assets/img/favicon.png')); ?>">
    <link href="<?php echo e(asset('dist/css/tabler.min.css')); ?>" rel="stylesheet">
    <title><?php echo $__env->yieldContent('title', 'Customer Portal'); ?></title>
    <style>
        :root{--tblr-primary:#7ed957;--tblr-primary-rgb:126,217,87}
        body{background:#f6f8f7}.portal-shell{min-height:100vh}.portal-nav{background:#fff;border-bottom:1px solid rgba(0,0,0,.08)}
        .portal-stat{min-height:118px}.step-dot{width:10px;height:10px;border-radius:999px;background:#7ed957;display:inline-block}
    </style>
    <?php echo $__env->yieldPushContent('page-styles'); ?>
</head>
<body>
<?php
    $customerTenant = auth()->user()?->tenant;
    $customerCompanyName = $customerTenant?->name ?? 'Transport Company';
?>
<div class="portal-shell">
    <header class="portal-nav">
        <div class="container-xl py-3 d-flex align-items-center justify-content-between">
            <div>
                <div class="text-secondary small">Client portal</div>
                <div class="fw-bold"><?php echo e($customerCompanyName); ?></div>
                <div class="text-secondary"><?php echo $__env->yieldContent('heading', auth()->user()->name); ?> - TruckFlow</div>
            </div>
            <div class="btn-list">
                <a href="<?php echo e(route('customer.portal')); ?>" class="btn btn-sm <?php echo e(request()->routeIs('customer.portal') ? 'btn-primary' : ''); ?>">Dashboard</a>
                <a href="<?php echo e(route('customer.shipments.index')); ?>" class="btn btn-sm <?php echo e(request()->routeIs('customer.shipments.*') ? 'btn-primary' : ''); ?>">Shipments</a>
                <form method="POST" action="<?php echo e(route('logout')); ?>"><?php echo csrf_field(); ?><button class="btn btn-sm">Logout</button></form>
            </div>
        </div>
    </header>
    <main class="py-4">
        <div class="container-xl">
            <?php if(session('success')): ?><div class="alert alert-success"><?php echo e(session('success')); ?></div><?php endif; ?>
            <?php if(isset($errors) && $errors->any()): ?><div class="alert alert-danger"><ul class="mb-0"><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($error); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul></div><?php endif; ?>
        </div>
        <?php echo $__env->yieldContent('content'); ?>
    </main>
</div>
<script src="<?php echo e(asset('dist/js/tabler.min.js')); ?>"></script>
<?php echo $__env->yieldPushContent('page-scripts'); ?>
</body>
</html>
<?php /**PATH C:\rstoresV1R\busflow\resources\views\company\customer\layout.blade.php ENDPATH**/ ?>