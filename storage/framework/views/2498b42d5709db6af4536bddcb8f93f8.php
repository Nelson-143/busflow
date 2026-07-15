<?php $__env->startSection('title'); ?>
TruckFlow Platform | Fleet, Cargo, Expense, Tyre and Maintenance Software
<?php $__env->stopSection(); ?>

<?php $__env->startSection('meta_description'); ?>
Explore TruckFlow features for fleet management, trip planning, cargo management, fuel control, tyre tracking, maintenance, spare parts, driver expenses, and vehicle profitability.
<?php $__env->stopSection(); ?>

<?php $__env->startSection('me'); ?>
    <?php echo \Illuminate\View\Factory::parentPlaceholder('me'); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="stg-container">
    <section>
        <div class="stg-row stg-large-gap stg-tp-normal-gap stg-tp-column-reverse">
            <div class="stg-col-6 stg-vertical-space-between" data-unload="fade-left">
                <div class="stg-tp-bottom-gap">
                    <h1 class="bringer-page-title" data-split-appear="fade-up">One platform for transport operations.</h1>
                    <p class="bringer-large-text bringer-tp-normal-text" data-appear="fade-right" data-delay="200">TruckFlow connects fleet management, trips, cargo, expenses, tyres, maintenance, spare parts, customer tracking, and profitability so transport teams can run operations from one system.</p>
                </div>
                <div class="align-right" data-appear="fade-right">
                    <a href="<?php echo e(route('price.route')); ?>" class="bringer-icon-link">
                        <div class="bringer-icon-link-content">
                            <h6>Compare<br>plans</h6>
                            <span class="bringer-label">View pricing</span>
                        </div>
                        <div class="bringer-icon-wrap"><i class="bringer-icon bringer-icon-explore"></i></div>
                    </a>
                </div>
            </div>
            <div class="stg-col-6 stg-tp-bottom-gap-l" data-appear="fade-left" data-unload="fade-right">
                <img class="bringer-lazy" src="<?php echo e(asset('frontend/assets/img/null.png')); ?>" data-src="<?php echo e(asset('frontend/assets/img/inner-pages/bgg.jpg')); ?>" alt="TruckFlow logistics management software" width="800" height="1200">
            </div>
        </div>
    </section>

    <section class="backlight-both">
        <div class="stg-row stg-bottom-gap-l">
            <div class="stg-col-7">
                <h2 data-split-appear="fade-up" data-unload="fade-up">What TruckFlow helps you manage</h2>
            </div>
            <div class="stg-col-5"></div>
        </div>

        <div class="stg-row stg-bottom-gap stg-valign-middle stg-m-bottom-gap-l" data-unload="fade-left">
            <div class="stg-col-3 stg-offset-3 stg-tp-col-6 stg-m-bottom-gap" data-appear="fade-right">
                <div class="bringer-parallax-media"><img class="bringer-lazy" src="<?php echo e(asset('frontend/assets/img/null.png')); ?>" data-src="<?php echo e(asset('frontend/assets/img/fleet.jpg')); ?>" alt="Fleet management software" width="960" height="960"></div>
            </div>
            <div class="stg-col-6 stg-tp-col-6" data-appear="fade-right" data-delay="100">
                <span class="bringer-label">Fleet Management</span>
                <h4>Know every vehicle's status, location, documents, and utilization</h4>
                <p>Register trucks, track vehicle history, monitor availability, manage documents, follow current location, and understand which assets are active, idle, under maintenance, or unavailable.</p>
            </div>
        </div>

        <div class="stg-row stg-bottom-gap stg-valign-middle stg-tp-row-reverse stg-m-bottom-gap-l" data-unload="fade-right">
            <div class="stg-col-3 stg-tp-col-6 stg-m-bottom-gap" data-appear="fade-left">
                <div class="bringer-parallax-media"><img class="bringer-lazy" src="<?php echo e(asset('frontend/assets/img/null.png')); ?>" data-src="<?php echo e(asset('frontend/assets/img/route.jpg')); ?>" alt="Trip and route management" width="960" height="960"></div>
            </div>
            <div class="stg-col-6 stg-tp-col-6" data-appear="fade-left" data-delay="100">
                <span class="bringer-label">Trip and Route Management</span>
                <h4>Plan trips around real vehicle availability</h4>
                <p>Schedule local, transit, cross-border, multi-stop, and reposition trips. TruckFlow validates that a truck starts from its current location, helping dispatchers plan routes that match real operations.</p>
            </div>
            <div class="stg-col-3"></div>
        </div>

        <div class="stg-row stg-bottom-gap stg-valign-middle stg-m-bottom-gap-l" data-unload="fade-left">
            <div class="stg-col-3 stg-offset-3 stg-tp-col-6 stg-m-bottom-gap" data-appear="fade-right">
                <div class="bringer-parallax-media"><img class="bringer-lazy" src="<?php echo e(asset('frontend/assets/img/null.png')); ?>" data-src="<?php echo e(asset('frontend/assets/img/cargo.jpg')); ?>" alt="Cargo management system" width="960" height="960"></div>
            </div>
            <div class="stg-col-6 stg-tp-col-6" data-appear="fade-right" data-delay="100">
                <span class="bringer-label">Cargo Management</span>
                <h4>Manage FTL, LTL, waybills, consignments, and manifests</h4>
                <p>Support B2B shipments, B2C cargo, full truck loads, less-than-truck loads, multi-stop drops, waybills, manifests, and customer-facing status updates without forcing customers to log in.</p>
            </div>
        </div>

        <div class="stg-row stg-bottom-gap stg-valign-middle stg-tp-row-reverse stg-m-bottom-gap-l" data-unload="fade-right">
            <div class="stg-col-3 stg-tp-col-6 stg-m-bottom-gap" data-appear="fade-left">
                <div class="bringer-parallax-media"><img class="bringer-lazy" src="<?php echo e(asset('frontend/assets/img/null.png')); ?>" data-src="<?php echo e(asset('frontend/assets/img/fuel.jpg')); ?>" alt="Expense and fuel control" width="960" height="960"></div>
            </div>
            <div class="stg-col-6 stg-tp-col-6" data-appear="fade-left" data-delay="100">
                <span class="bringer-label">Expense and Fuel Control</span>
                <h4>Drivers account for money. Owners stay in control.</h4>
                <p>Manage driver advances, receipt uploads, dispatcher verification, owner approvals, partner fuel stations, odometer checks, litres, abnormal consumption flags, and trip reconciliation.</p>
            </div>
            <div class="stg-col-3"></div>
        </div>

        <div class="stg-row stg-bottom-gap stg-valign-middle stg-m-bottom-gap-l" data-unload="fade-left">
            <div class="stg-col-3 stg-offset-3 stg-tp-col-6 stg-m-bottom-gap" data-appear="fade-right">
                <div class="bringer-parallax-media"><img class="bringer-lazy" src="<?php echo e(asset('frontend/assets/img/null.png')); ?>" data-src="<?php echo e(asset('frontend/assets/img/tyre.jpg')); ?>" alt="Tyre management software" width="960" height="960"></div>
            </div>
            <div class="stg-col-6 stg-tp-col-6" data-appear="fade-right" data-delay="100">
                <span class="bringer-label">Tyre Management</span>
                <h4>Track every tyre by serial number and cost per kilometre</h4>
                <p>Record tyre brand, purchase cost, installation vehicle, installation odometer, removal odometer, transfers, kilometres used, remaining life, and cost per kilometre to reduce tyre theft and waste.</p>
            </div>
        </div>

        <div class="stg-row stg-valign-middle stg-tp-row-reverse" data-unload="fade-right">
            <div class="stg-col-3 stg-tp-col-6 stg-m-bottom-gap" data-appear="fade-left">
                <div class="bringer-parallax-media"><img class="bringer-lazy" src="<?php echo e(asset('frontend/assets/img/null.png')); ?>" data-src="<?php echo e(asset('frontend/assets/img/profit.jpg')); ?>" alt="Fleet maintenance software" width="960" height="960"></div>
            </div>
            <div class="stg-col-6 stg-tp-col-6" data-appear="fade-left" data-delay="100">
                <span class="bringer-label">Maintenance, Workshop and Profitability</span>
                <h4>Connect service work, spare parts, downtime, and vehicle P&amp;L</h4>
                <p>Plan service schedules, raise workshop requests, approve purchases, track spare parts, update vehicle history, record incidents, and view profitability by vehicle and trip.</p>
            </div>
            <div class="stg-col-3"></div>
        </div>
    </section>

    <section>
        <div class="bringer-grid-3cols bringer-tp-grid-2cols bringer-tp-stretch-last-item" data-stagger-appear="fade-up" data-stagger-unload="fade-up">
            <div class="bringer-block stg-aspect-square stg-vertical-space-between">
                <h5>Owner visibility<span class="bringer-accent">.</span></h5>
                <p>See expenses, approvals, subscriptions, reports, vehicle P&amp;L, and operational performance from one owner view.</p>
            </div>
            <div class="bringer-block stg-aspect-square stg-vertical-space-between">
                <h5>Dispatcher control<span class="bringer-accent">.</span></h5>
                <p>Plan trips, assign vehicles and drivers, manage manifests, review expenses, and handle incidents without switching tools.</p>
            </div>
            <div class="bringer-masked-block bringer-grid-more-masked">
                <div class="bringer-block stg-aspect-square stg-vertical-space-between is-accented bringer-masked-media">
                    <h5>Ready for a demo?<span class="bringer-accent">.</span></h5>
                    <p class="bringer-large-text">See how TruckFlow can fit your transport operations, fleet size, routes, and approval workflows.</p>
                </div>
                <div class="bringer-masked-content at-bottom-right"><span class="bringer-square-button is-secondary"><span class="bringer-icon bringer-icon-explore"></span></span></div>
                <a href="<?php echo e(route('contact.route')); ?>"></a>
            </div>
        </div>
    </section>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('front.themefront', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\busflow\resources\views\front\service.blade.php ENDPATH**/ ?>