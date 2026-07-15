<?php $__env->startSection('title'); ?>
TruckFlow Pricing | Transport Management Software Plans
<?php $__env->stopSection(); ?>

<?php $__env->startSection('meta_description'); ?>
Choose a TruckFlow plan for fleet management, cargo operations, driver expenses, fuel control, tyre tracking, maintenance, and fleet profitability.
<?php $__env->stopSection(); ?>

<?php $__env->startSection('me'); ?>
    <?php echo \Illuminate\View\Factory::parentPlaceholder('me'); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="stg-container">
    <section class="backlight-bottom">
        <div class="stg-row">
            <div class="stg-col-6 stg-offset-3 align-center stg-tp-col-10 stg-tp-offset-1">
                <h1 class="bringer-page-title" data-appear="fade-up" data-unload="fade-up">Pricing built for transport teams that need control.</h1>
                <p class="bringer-large-text" data-appear="fade-up" data-delay="100" data-unload="fade-up">Start with the tools your fleet needs today, then scale into deeper cargo, expense, tyre, maintenance, and profitability control as your operations grow.</p>
            </div>
        </div>
    </section>

    <section>
        <div class="stg-row stg-large-gap stg-m-normal-gap">
            <div class="stg-col-6 stg-tp-bottom-gap-l stg-m-bottom-gap" data-appear="fade-right" data-unload="fade-left">
                <div class="bringer-parallax-media">
                    <img class="bringer-lazy" src="<?php echo e(asset('frontend/assets/img/null.png')); ?>" data-src="<?php echo e(asset('frontend/assets/img/inner-pages/sal.jpg')); ?>" alt="TruckFlow pricing for logistics companies" width="1200" height="1200">
                </div>
            </div>
            <div class="stg-col-6 stg-vertical-space-between" data-appear="fade-left" data-unload="fade-right">
                <div>
                    <h2>Every plan is focused on operational return.</h2>
                    <p class="bringer-large-text">TruckFlow is designed to reduce fuel leakage, tyre loss, fake expenses, vehicle downtime, customer complaints, and unprofitable trips.</p>
                    <p>New companies can start with a 7-day free trial, configure their fleet, invite the right roles, and test real transport workflows before committing.</p>
                </div>
                <div class="tp-align-right">
                    <a href="<?php echo e(route('contact.route')); ?>" class="bringer-icon-link">
                        <div class="bringer-icon-wrap"><i class="bringer-icon bringer-icon-explore"></i></div>
                        <div class="bringer-icon-link-content">
                            <h6>Need<br>guidance?</h6>
                            <span class="bringer-label">Talk to sales</span>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="divider-top">
        <div class="stg-row stg-bottom-gap-l">
            <div class="stg-col-6 stg-offset-3 align-center">
                <h2 data-split-appear="fade-up" data-unload="fade-up">What affects your plan</h2>
            </div>
        </div>
        <div class="bringer-grid-3cols bringer-tp-grid-2cols bringer-tp-stretch-last-item" data-stagger-appear="fade-up" data-delay="100" data-stagger-unload="fade-up">
            <div class="bringer-block stg-aspect-square stg-vertical-space-between">
                <h5>Fleet size<span class="bringer-accent">.</span></h5>
                <p class="bringer-large-text bringer-tp-normal-text">Plans can scale by number of vehicles, users, branches, and operational workflows.</p>
            </div>
            <div class="bringer-block stg-aspect-square stg-vertical-space-between">
                <h5>Workflow depth<span class="bringer-accent">.</span></h5>
                <p class="bringer-large-text bringer-tp-normal-text">Use essentials first, then add cargo tracking, expense approvals, tyre lifecycle, workshop, and P&amp;L reporting.</p>
            </div>
            <div class="bringer-block stg-aspect-square stg-vertical-space-between">
                <h5>Support needs<span class="bringer-accent">.</span></h5>
                <p class="bringer-large-text">Get help with setup, team onboarding, data migration, role configuration, and process alignment.</p>
            </div>
        </div>
    </section>

    <section class="divider-both tp-is-fullwidth tp-is-stretched">
        <div class="stg-row stg-bottom-gap" data-unload="fade-up">
            <div class="stg-col-8 stg-offset-2 stg-tp-col-6 stg-tp-offset-3">
                <div class="align-center"><h2 data-split-appear="fade-up">Choose your TruckFlow plan</h2></div>
            </div>
        </div>
        <div class="stg-row stg-bottom-gap-l" data-unload="fade-up" data-delay="100">
            <div class="stg-col-6 stg-offset-3 stg-tp-col-6 stg-tp-offset-3">
                <div class="align-center">
                    <p class="bringer-large-text" data-appear="fade-up" data-delay="100">Start with a 7-day free trial. Prices can be maintained manually as your packages evolve.</p>
                </div>
            </div>
        </div>

        <div class="swiper bringer-carousel" data-appear="fade-up" data-delay="200" data-tp-count="2" data-unload="fade-up">
            <div class="swiper-wrapper">
                <?php $__empty_1 = true; $__currentLoopData = ($plans ?? collect()); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $plan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <?php
                        $isCustom = $plan->key === 'flow_custom';
                        $monthlyPrice = (float) $plan->monthly_price;
                        $annualPrice = (float) $plan->annual_price;
                        $features = collect($plan->features ?? [])
                            ->map(fn ($feature) => $feature === '*' ? 'Full TruckFlow platform access' : \Illuminate\Support\Str::headline((string) $feature))
                            ->whenEmpty(fn ($items) => $items->push('Core TruckFlow operations'))
                            ->take(6);
                        $label = match ($plan->key) {
                            'flow_start' => 'Starter operations',
                            'flow_scale' => 'Most requested',
                            'flow_core' => 'Advanced operations',
                            default => 'Custom implementation',
                        };
                        $highlight = match ($plan->key) {
                            'flow_start' => 'Good for getting started',
                            'flow_scale' => 'Popular for growing fleets',
                            'flow_core' => 'For larger teams',
                            default => 'Built around your operation',
                        };
                    ?>
                    <div class="bringer-block bringer-price-table swiper-slide">
                        <h6><?php echo e($plan->name); ?><span class="bringer-accent">.</span></h6>
                        <p><?php echo e($plan->description); ?></p>
                        <div class="bringer-price-wrapper">
                            <div class="bringer-label"><?php echo e($label); ?></div>
                            <h2><?php echo e($isCustom || $monthlyPrice <= 0 ? 'Custom' : 'TZS '.number_format($monthlyPrice)); ?></h2>
                        </div>
                        <div class="bringer-label bringer-highlight"><?php echo e($highlight); ?></div>
                        <ul class="bringer-marked-list">
                            <li>Users: <?php echo e($plan->user_limit ?: 'Unlimited'); ?></li>
                            <li>Vehicles: <?php echo e($plan->vehicle_limit ?: 'Unlimited'); ?></li>
                            <?php if(!$isCustom && $annualPrice > 0): ?>
                                <li>Annual: TZS <?php echo e(number_format($annualPrice)); ?></li>
                            <?php endif; ?>
                            <?php $__currentLoopData = $features; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $feature): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li><?php echo e($feature); ?></li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                        <a href="<?php echo e($isCustom ? route('contact.route') : route('register')); ?>" class="bringer-button is-fullwidth">
                            <?php echo e($isCustom ? 'Request Custom Plan' : ($plan->key === 'flow_start' ? 'Start 7-Day Trial' : 'Choose '.$plan->name)); ?>

                        </a>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="bringer-block bringer-price-table swiper-slide">
                        <h6>TruckFlow<span class="bringer-accent">.</span></h6>
                        <p>Plans are being updated.</p>
                        <div class="bringer-price-wrapper">
                            <div class="bringer-label">Talk to sales</div>
                            <h2>Custom</h2>
                        </div>
                        <div class="bringer-label bringer-highlight">We will help you choose the right setup</div>
                        <ul class="bringer-marked-list">
                            <li>Fleet operations</li>
                            <li>Cargo workflows</li>
                            <li>Expense controls</li>
                            <li>Tracking and reporting</li>
                        </ul>
                        <a href="<?php echo e(route('contact.route')); ?>" class="bringer-button is-fullwidth">Request Pricing</a>
                    </div>
                <?php endif; ?>
            </div>
            <div class="swiper-pagination bringer-dots"></div>
        </div>
    </section>

    <section>
        <div class="stg-row stg-bottom-gap-l">
            <div class="stg-col-8 stg-offset-2">
                <div class="align-center">
                    <h2 data-split-appear="fade-up" data-unload="fade-up">Pricing questions</h2>
                    <p class="bringer-large-text" data-appear="fade-up" data-delay="100" data-unload="fade-up">Clear answers before you choose your plan.</p>
                </div>
            </div>
        </div>
        <div class="bringer-faq-list">
            <div class="bringer-toggles-item bringer-block" data-appear="fade-up" data-unload="fade-up">
                <div class="bringer-toggles-item--title"><span class="bringer-label">Trial</span><h4><sup>01.</sup> Does TruckFlow offer a trial?</h4></div>
                <div class="bringer-toggles-item--content"><p>Yes. New companies can start with a 7-day free trial. A 5-day full-access grace period can help teams complete renewal without immediate interruption.</p></div>
            </div>

            <div class="bringer-toggles-item bringer-block" data-appear="fade-up" data-unload="fade-up">
                <div class="bringer-toggles-item--title"><span class="bringer-label">Enterprise</span><h4><sup>02.</sup> Can pricing be customized for a large fleet?</h4></div>
                <div class="bringer-toggles-item--content"><p>Yes. Enterprise pricing can be shaped around fleet size, users, branches, onboarding needs, integrations, custom reports, and support requirements.</p></div>
            </div>
        </div>
    </section>

    <section class="backlight-top is-fullwidth">
        <div class="stg-row stg-valign-middle stg-cta-with-image stg-tp-column-reverse">
            <div class="stg-col-5" data-unload="fade-left">
                <div class="bringer-offset-image" data-bg-src="<?php echo e(asset('frontend/assets/img/fleet.jpg')); ?>" data-appear="fade-up" data-threshold="0.25"></div>
                <form action="<?php echo e(route('website-leads.store')); ?>" method="post" class="bringer-contact-form bringer-block" data-fill-error="Please, fill out the contact form." data-appear="fade-right" data-threshold="0.25">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="source" value="pricing">
                    <div class="bringer-form-content">
                        <label for="name">Your Name</label>
                        <input type="text" id="name" name="name" placeholder="Your Name" required>
                        <label for="email">Your Email</label>
                        <input type="email" id="email" name="email" placeholder="email@example.com" required>
                        <label for="phone">Phone Number</label>
                        <input type="tel" id="phone" name="phone" placeholder="+255 7XX XXX XXX" required>
                        <label for="message">Your Message</label>
                        <textarea id="message" name="message" placeholder="Tell us about your fleet size and operations" required></textarea>
                        <button type="submit" value="Send Message">Request Pricing</button>
                        <div class="bringer-contact-form__response"></div>
                    </div>
                    <span class="bringer-form-spinner"></span>
                </form>
            </div>
            <div class="stg-col-6 stg-offset-1" data-unload="fade-right">
                <div class="bringer-cta-form-content">
                    <div class="bringer-cta-form-title" data-split-appear="fade-up" data-split-delay="100" data-split-by="line">Get pricing that matches your fleet and workflows.</div>
                    <div class="bringer-cta-text">
                        <div class="stg-row stg-valign-middle">
                            <div class="stg-col-8 stg-tp-col-7 stg-m-col-8 stg-m-offset-1" data-appear="fade-left">
                                <p class="bringer-large-text">Tell us your vehicle count, routes, cargo model, and operational challenges. We will recommend the right TruckFlow setup.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('front.themefront', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\busflow\resources\views\front\price.blade.php ENDPATH**/ ?>