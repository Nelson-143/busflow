<?php $__env->startSection('content'); ?>
<div class="email-container">
    <div class="email-header">
        <div class="logo-container">
            <p style="font-size: 24px; margin: 0; font-weight: 700; color: #1f2937;"><?php echo e(config('brand.name')); ?></p>
            <p style="font-size: 14px; margin: 6px 0 0; color: #6b7280;">Passenger and parcel operations by RomanSofts</p>
        </div>
    </div>
    <div class="email-body">
        <h1>Verify your email address</h1>
        <p>Your <?php echo e(config('brand.name')); ?> workspace is ready. Please confirm this email address so your company account can securely access its operations.</p>

        <a href="<?php echo e($verificationUrl); ?>" class="btn" style="background-color:#1a3c6e; color:#fff; padding:12px 24px; border-radius:6px; text-decoration:none;">
            Verify Email Address
        </a>

        <p style="font-size: 14px; color: #64748b;">Please verify your email within 24 hours to complete your registration.</p>

        <p>If the button does not work, copy and paste this link into your browser:</p>
        <p style="font-size: 13px; word-break: break-all; color: #206bc4;"><?php echo e($verificationUrl); ?></p>
    </div>
    <div class="email-footer">
        <p>If you did not request this account, please disregard this email.</p>
        <div class="separator"></div>

        <p>&copy; <?php echo e(date('Y')); ?> <?php echo e(config('brand.name')); ?> by RomanSofts. All rights reserved.</p>
        <div class="contact-info">
            <p>
                <?php echo e(config('brand.name')); ?> | Tanzania, Dar es Salaam
                <?php if(config('brand.support_email')): ?>
                    | <a href="mailto:<?php echo e(config('brand.support_email')); ?>" style="color: #1a3c6e; text-decoration: none;"><?php echo e(config('brand.support_email')); ?></a>
                <?php endif; ?>
            </p>
            <p><a href="https://romansofts.co.tz" style="color: #206bc4; text-decoration: none;">RomanSofts</a></p>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.email', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\busflow\resources\views/emails/verify-email.blade.php ENDPATH**/ ?>