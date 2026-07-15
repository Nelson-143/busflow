<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php echo $__env->yieldContent('meta_description', config('brand.description')); ?>">
    <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1">

    <title><?php echo $__env->yieldContent('title', config('brand.name').' | Passenger and Parcel Transport Operations'); ?></title>

    <meta name="author" content="<?php echo e(config('brand.name')); ?>">
    <meta name="keywords" content="BusFlow, bus booking software, passenger transport software, bus ticketing system, parcel tracking, bus fleet management, branch reconciliation, transport ERP Africa">
    <meta name="application-name" content="<?php echo e(config('brand.name')); ?>">
    <meta name="msapplication-TileColor" content="#4ba600">
    <meta name="theme-color" content="#4ba600">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="HandheldFriendly" content="True">
    <meta name="MobileOptimized" content="320">

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="<?php echo e(config('brand.name')); ?>">
    <meta property="og:locale" content="en_US">
    <meta property="og:title" content="<?php echo $__env->yieldContent('title', config('brand.name').' | Passenger and Parcel Transport Operations'); ?>">
    <meta property="og:description" content="<?php echo $__env->yieldContent('meta_description', config('brand.description')); ?>">
    <meta property="og:image" content="<?php echo e(asset('frontend/assets/img/logo.png')); ?>">
    <meta property="og:url" content="<?php echo e(url()->current()); ?>">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo $__env->yieldContent('title', config('brand.name').' | Passenger and Parcel Transport Operations'); ?>">
    <meta name="twitter:description" content="<?php echo $__env->yieldContent('meta_description', config('brand.description')); ?>">
    <meta name="twitter:image" content="<?php echo e(asset('frontend/assets/img/logo.png')); ?>">

    <link rel="canonical" href="<?php echo e(url()->current()); ?>">
    <link rel="icon" href="<?php echo e(asset('frontend/assets/img/favicon.png')); ?>" type="image/x-icon">

    <link rel="stylesheet" href="<?php echo e(asset('frontend/assets/css/config.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('frontend/assets/css/libs.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('frontend/assets/css/style.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('frontend/assets/css/responsive.css')); ?>">

    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "SoftwareApplication",
        "name": "BusFlow",
        "applicationCategory": "BusinessApplication",
        "operatingSystem": "Web",
        "description": "BusFlow helps intercity bus companies manage passenger bookings, parcels, branches, fleets, payments, reconciliation, and profitability from one platform.",
        "publisher": {
            "@type": "Organization",
            "name": "RomanSofts",
            "url": "https://romansofts.co.tz"
        },
        "areaServed": ["Tanzania", "Kenya", "Uganda", "Rwanda", "Zambia", "Africa"],
        "offers": {
            "@type": "Offer",
            "category": "SaaS"
        },
        "featureList": [
            "Passenger Booking",
            "Seat Inventory",
            "Parcel Tracking",
            "Branch Operations",
            "Fleet Management",
            "Financial Reconciliation"
        ]
    }
    </script>

    <style>
        .main-menu li a.nav-active {
            color: #4ba600;
            border-bottom: 2px solid #4ba600;
            padding-bottom: 3px;
        }

        .main-menu li a {
            font-size: 13px;
            letter-spacing: 0.6px;
            transition: color 0.2s ease;
        }

        .bringer-header-actions,
        .bringer-header-rp {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* Force Login/Register buttons to always be visible in mobile menu,
           overriding any stagger-reveal animation that only accounts for original item count */
        .bringer-mobile-menu {
            max-height: none !important;
        }

        .bringer-mobile-menu .bringer-menu-divider {
            height: 1px;
            background: rgba(0,0,0,0.08);
            margin: 12px 0;
            list-style: none;
            opacity: 1 !important;
            visibility: visible !important;
        }

        .bringer-mobile-menu li {
            display: block !important;
            opacity: 1 !important;
            visibility: visible !important;
            transform: none !important;
            max-height: none !important;
            height: auto !important;
        }

        .bringer-mobile-menu li a.bringer-button {
            display: block !important;
            opacity: 1 !important;
            visibility: visible !important;
            width: 100%;
            text-align: center;
            padding: 12px 16px;
            border-radius: 6px;
            background: #0054a6;
            color: #fff !important;
            box-sizing: border-box;
            margin-top: 10px;
        }

        .bringer-mobile-menu li a.bringer-button:last-child {
            background: #4ba600;
        }
    </style>
</head>
<body>
    <header id="bringer-header" class="is-frosted is-sticky" data-appear="fade-down" data-unload="fade-up">
        <div class="bringer-header-inner">
            <div class="bringer-header-lp">
                <a href="<?php echo e(route('about_master.route')); ?>" class="bringer-logo">
                    <img src="<?php echo e(asset('frontend/assets/img/logo.png')); ?>" alt="<?php echo e(config('brand.name')); ?>" width="150">
                </a>
            </div>

            <div class="bringer-header-mp">

            </div>

            <div class="bringer-header-rp">

             <nav class="bringer-nav">
                    <ul class="main-menu" data-stagger-appear="fade-down" data-stagger-delay="75">
                        <li><a href="<?php echo e(route('service.route')); ?>">Features</a></li>
                        <li><a href="<?php echo e(route('habout.route')); ?>">About</a></li>
                        <li><a href="<?php echo e(route('price.route')); ?>">Pricing</a></li>
                        <li><a href="<?php echo e(route('faq.route')); ?>">FAQ</a></li>
                        <li><a href="<?php echo e(route('contact.route')); ?>">Contact</a></li>

                    </ul>
                </nav>
                <a href="<?php echo e(route('login')); ?>" class="bringer-button">Login</a>
                <a href="<?php echo e(route('register')); ?>" class="bringer-button">Start 7-Day Trial</a>
            </div>
        </div>

        <div class="bringer-mobile-header-inner">
            <a href="<?php echo e(route('about_master.route')); ?>" class="bringer-logo">
                <img src="<?php echo e(asset('frontend/assets/img/logo.png')); ?>" alt="<?php echo e(config('brand.name')); ?>" width="180">
            </a>

            <a href="#" class="bringer-mobile-menu-toggler">
                <i class="bringer-menu-toggler-icon">
                    <span></span>
                    <span></span>
                    <span></span>
                </i>
            </a>
        </div>
    </header>

    <div class="bringer-mobile-nav">
        <ul class="bringer-mobile-menu">
            <li><a href="<?php echo e(route('service.route')); ?>">Features</a></li>
            <li><a href="<?php echo e(route('habout.route')); ?>">About</a></li>
            <li><a href="<?php echo e(route('price.route')); ?>">Pricing</a></li>
            <li><a href="<?php echo e(route('faq.route')); ?>">FAQ</a></li>
            <li><a href="<?php echo e(route('contact.route')); ?>">Contact</a></li>
            <li class="bringer-menu-divider"></li>
            <li><a href="<?php echo e(route('login')); ?>">Login</a></li>
            <li><a href="<?php echo e(route('register')); ?>">Start 7-Day Trial</a></li>
        </ul>
    </div>
    <div class="bringer-mobile-menu-overlay"></div>

    <main id="bringer-main">


        <footer id="bringer-footer" data-appear="fade-up" data-unload="fade-down">
            <div class="bringer-footer-widgets">
                <div class="stg-container">
                    <div class="stg-row" data-stagger-appear="fade-left" data-stagger-delay="100">
                        <div class="stg-col-5 stg-tp-col-12 stg-tp-bottom-gap-l">
                            <div class="bringer-info-widget">
                                <a href="<?php echo e(route('about_master.route')); ?>" class="bringer-logo footer-logo">
                                    <img src="<?php echo e(asset('frontend/assets/img/logo.png')); ?>" alt="<?php echo e(config('brand.name')); ?>" width="100" height="100">
                                </a>
                                <div class="bringer-info-description"><?php echo e(config('brand.description')); ?></div>
                                <span class="bringer-label">Follow us:</span>
                                <ul class="bringer-socials-list" data-stagger-appear="fade-up" data-stagger-delay="75">
                                    <li><a href="#" target="_blank" class="bringer-socials-facebook"><i></i></a></li>
                                    <li><a href="https://www.instagram.com/romansofts/" target="_blank" class="bringer-socials-instagram"><i></i></a></li>
                                    <li><a href="#" target="_blank" class="bringer-socials-x"><i></i></a></li>
                                    <li><a href="#" target="_blank" class="bringer-socials-tiktok"><i></i></a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="stg-col-2 stg-offset-1 stg-tp-col-4 stg-m-col-4">
                            <div class="bringer-widget">
                                <h6>Features</h6>
                                <div class="bringer-menu-widget">
                                    <ul>
                                        <li><a href="<?php echo e(route('service.route')); ?>">Fleet Management</a></li>
                                        <li><a href="<?php echo e(route('service.route')); ?>">Passenger Booking</a></li>
                                        <li><a href="<?php echo e(route('service.route')); ?>">Parcel Operations</a></li>
                                        <li><a href="<?php echo e(route('service.route')); ?>">Branch Reconciliation</a></li>
                                        <li><a href="<?php echo e(route('service.route')); ?>">Fleet Operations</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="stg-col-2 stg-tp-col-4 stg-m-col-4">
                            <div class="bringer-widget">
                                <h6>Company</h6>
                                <div class="bringer-menu-widget">
                                    <ul>
                                        <li><a href="<?php echo e(route('habout.route')); ?>">About <?php echo e(config('brand.name')); ?></a></li>
                                        <li><a href="<?php echo e(route('price.route')); ?>">Pricing</a></li>
                                        <li><a href="<?php echo e(route('faq.route')); ?>">FAQ</a></li>
                                        <li><a href="<?php echo e(route('blog.route')); ?>">Blog</a></li>
                                        <li><a href="<?php echo e(route('contact.route')); ?>">Request Demo</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="stg-col-2 stg-tp-col-4 stg-m-col-4">
                            <div class="bringer-widget">
                                <h6>Solutions</h6>
                                <div class="bringer-menu-widget">
                                    <ul>
                                        <li><a href="<?php echo e(route('service.route')); ?>">Intercity Operators</a></li>
                                        <li><a href="<?php echo e(route('service.route')); ?>">Passenger Transport</a></li>
                                        <li><a href="<?php echo e(route('service.route')); ?>">Branch Operations</a></li>
                                        <li><a href="<?php echo e(route('service.route')); ?>">Parcel and Courier</a></li>
                                        <li><a href="<?php echo e(route('service.route')); ?>">Fleet and Workshop</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bringer-footer-line stg-container">
                <div class="align-center">
                    Copyright &copy; <?php echo e(date('Y')); ?> | <?php echo e(config('brand.name')); ?>. Powered by <a href="https://romansofts.co.tz">RomanSofts</a>.
                </div>
            </div>
        </footer>
    </main>

    <div class="bringer-rcp-wrap">
        <div class="bringer-rcp-overlay"></div>
        <div class="bringer-rcp-container">
            <h2>#<?php echo e(config('brand.name')); ?></h2>
        </div>
    </div>

    <div class="bringer-backlight"></div>

    <script src="<?php echo e(asset('frontend/assets/js/lib/jquery.min.js')); ?>"></script>
    <script src="<?php echo e(asset('frontend/assets/js/lib/libs.js')); ?>"></script>
    <script src="<?php echo e(asset('frontend/assets/js/contact_form.js')); ?>"></script>
    <script src="<?php echo e(asset('frontend/assets/js/st-core.js')); ?>"></script>
    <script src="<?php echo e(asset('frontend/assets/js/classes.js')); ?>"></script>
    <script src="<?php echo e(asset('frontend/assets/js/main.js')); ?>"></script>

    
    <script>
    (function () {
        function forceShowAuthButtons() {
            var mobileMenu = document.querySelector('.bringer-mobile-menu');
            if (!mobileMenu) return;

            if (!mobileMenu.querySelector('a.bringer-button')) {
                var divider = document.createElement('li');
                divider.className = 'bringer-menu-divider';

                var loginLi = document.createElement('li');
                loginLi.innerHTML = '<a href="<?php echo e(route('login')); ?>" class="bringer-button">Login</a>';

                var registerLi = document.createElement('li');
                registerLi.innerHTML = '<a href="<?php echo e(route('register')); ?>" class="bringer-button">Start 7-Day Trial</a>';

                mobileMenu.appendChild(divider);
                mobileMenu.appendChild(loginLi);
                mobileMenu.appendChild(registerLi);
            }

            mobileMenu.querySelectorAll('a.bringer-button').forEach(function (btn) {
                btn.style.setProperty('display', 'inline-block', 'important');
                btn.style.setProperty('opacity', '1', 'important');
                btn.style.setProperty('visibility', 'visible', 'important');
                btn.parentElement.style.setProperty('display', 'block', 'important');
                btn.parentElement.style.setProperty('opacity', '1', 'important');
                btn.parentElement.style.setProperty('visibility', 'visible', 'important');
            });
        }

        // Run once on load
        forceShowAuthButtons();

        // Re-run every time the mobile toggler is tapped, in case the theme
        // rebuilds or re-animates the menu on open
        var toggler = document.querySelector('.bringer-mobile-menu-toggler');
        if (toggler) {
            toggler.addEventListener('click', function () {
                setTimeout(forceShowAuthButtons, 50);
            });
        }

        // Safety net: watch for the theme replacing the menu's contents entirely
        var mobileMenuEl = document.querySelector('.bringer-mobile-menu');
        if (mobileMenuEl && window.MutationObserver) {
            var observer = new MutationObserver(function () {
                forceShowAuthButtons();
            });
            observer.observe(mobileMenuEl, { childList: true, subtree: true });
        }
    })();
    </script>
</body>
</html>
<?php /**PATH C:\rstoresV1R\busflow\resources\views\front\themefront.blade.php ENDPATH**/ ?>