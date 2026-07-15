<?php $__env->startSection('content'); ?>
<div class="card card-md" style="
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(16px);
    -webkit-backdrop-filter: blur(16px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
">
    <div class="card-body">
        <div class="text-center mb-4">
            <div class="text-secondary text-uppercase fw-semibold small mb-1">Verification</div>
            <h2 class="h2 mb-2">Enter your code</h2>
            <p class="text-secondary mb-0">We sent a 6 digit code to the phone number attached to this shipment.</p>
        </div>

        <?php if(session('message')): ?>
            <div class="alert alert-success"><?php echo e(session('message')); ?></div>
        <?php endif; ?>

        <form method="POST" action="<?php echo e(route('tracking.otp.verify')); ?>" autocomplete="off">
            <?php echo csrf_field(); ?>
            <div class="mb-3">
                <label for="otp" class="form-label">
                    Verification code
                </label>
                <input type="text"
                       name="otp"
                       id="otp"
                       class="form-control text-center <?php $__errorArgs = ['otp'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                       inputmode="numeric"
                       maxlength="6"
                       placeholder="000000"
                       autocomplete="off"
                       autofocus
                       required
                >

                <?php $__errorArgs = ['otp'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <div class="invalid-feedback text-center">
                        <?php echo e($message); ?>

                    </div>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div class="form-footer">
                <button type="submit" class="btn btn-primary w-100">
                    Verify and track
                </button>
            </div>
        </form>
    </div>
</div>
<div class="text-center text-secondary mt-3">
    Wrong tracking number? <a href="<?php echo e(route('tracking.form')); ?>" tabindex="-1">
        Use another tracking number
    </a>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.auth', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\busflow\resources\views\auth\track-verify.blade.php ENDPATH**/ ?>