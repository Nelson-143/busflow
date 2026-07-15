<!doctype html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
    <head>
        <link rel="manifest" href="/manifest.json">
        <meta name="theme-color" content="#7ed957">
        <meta charset="utf-8"/>
        <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover"/>
        <meta http-equiv="X-UA-Compatible" content="ie=edge"/>
        <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
        <title><?php echo e(config('brand.name')); ?></title>
        
        <meta name="msapplication-TileColor" content="#7ed957"/>
        <meta name="theme-color" content="#7ed957"/>
        <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent"/>
        <meta name="apple-mobile-web-app-capable" content="yes"/>
        <meta name="mobile-web-app-capable" content="yes"/>
        <meta name="HandheldFriendly" content="True"/>
        <meta name="MobileOptimized" content="320"/>
        <link rel="icon" href="<?php echo e(asset('frontend/assets/img/favicon.png')); ?>" type="image/x-icon"/>
<meta name="description" content="<?php echo e(config('brand.description')); ?> Powered by RomanSofts.">
<meta name="canonical" content="<?php echo e(config('app.url')); ?>">
<meta name="twitter:image:src" content="<?php echo e(asset('frontend/assets/img/logo.png')); ?>">
<meta name="twitter:card" content="summary">
<meta name="twitter:title" content="<?php echo e(config('brand.name')); ?> | Passenger and Parcel Operations">
<meta name="twitter:description" content="<?php echo e(config('brand.description')); ?> Powered by RomanSofts.">
<meta property="og:description" content="<?php echo e(config('brand.description')); ?> Powered by RomanSofts.">

        <!-- CSS files -->
        <link href="<?php echo e(asset('dist/css/tabler.min.css')); ?>" rel="stylesheet"/>
        <link href="<?php echo e(asset('dist/css/tabler-flags.min.css')); ?>" rel="stylesheet"/>
        <link href="<?php echo e(asset('dist/css/tabler-payments.min.css')); ?>" rel="stylesheet"/>
        <link href="<?php echo e(asset('dist/css/tabler-vendors.min.css')); ?>" rel="stylesheet"/>
        <link href="<?php echo e(asset('dist/css/demo.min.css')); ?>" rel="stylesheet"/>
        <style>
            @import url('https://rsms.me/inter/inter.css');
            :root {
                --tblr-font-sans-serif: 'Inter Var', -apple-system, BlinkMacSystemFont, San Francisco, Segoe UI, Roboto, Helvetica Neue, sans-serif;
                --tblr-primary: #7ed957;
                --tblr-primary-rgb: 126, 217, 87;
                --tblr-link-color: #2f7d16;
                --tblr-body-bg: #f7fbf5;
                --tblr-body-color: #111111;
            }
            body {
                font-feature-settings: "cv03", "cv04", "cv11";
                background: url('<?php echo e(asset("assets/bgg.jpg")); ?>') center center / cover no-repeat fixed;
            }
            .btn-primary {
                --tblr-btn-bg: #7ed957;
                --tblr-btn-border-color: #7ed957;
                --tblr-btn-hover-bg: #69c148;
                --tblr-btn-hover-border-color: #69c148;
                --tblr-btn-color: #000000;
                --tblr-btn-active-bg: #69c148;
                --tblr-btn-active-border-color: #69c148;
            }
            .card,
            .form-control,
            .input-group-text {
                border-color: rgba(0, 0, 0, 0.12);
            }
            .navbar-brand-autodark {
                background: url('<?php echo e(asset("frontend/assets/img/logo.png")); ?>') center center no-repeat;
                background-size: contain;
                width: 200px;
                height: 200px;
                display: inline-block;
                margin-left: 0.5rem;
            }
        </style>
        <?php echo $__env->yieldPushContent('page-styles'); ?>
    </head>
    <body class="d-flex flex-column">
        <script src="<?php echo e(asset('dist/js/demo-theme.min.js')); ?>"></script>

        <div class="page page-center">
            <div class="container container-tight py-4">
              <div class="text-center mb-4">
    <a href="<?php echo e(url('/')); ?>" class="navbar-brand navbar-brand-autodark">
    </a>
</div>

                <?php echo $__env->make('components.alert', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

                <?php if(session('status')): ?>
                    <div class="alert alert-info alert-dismissible" role="alert">
                        <h3 class="mb-1">Success</h3>
                        <p><?php echo e(session('status')); ?></p>

                        <a class="btn-close" data-bs-dismiss="alert" aria-label="close"></a>
                    </div>
                <?php endif; ?>

                <?php echo $__env->yieldContent('content'); ?>
            </div>
        </div>

        <!-- Libs JS -->
        <!-- Tabler Core -->
        <script src="<?php echo e(asset('dist/js/tabler.min.js')); ?>" defer></script>
        <script src="<?php echo e(asset('dist/js/demo.min.js')); ?>" defer></script>
        <?php echo $__env->yieldPushContent('page-scripts'); ?>
    </body>
</html>
<?php /**PATH C:\rstoresV1R\busflow\resources\views\layouts\auth.blade.php ENDPATH**/ ?>