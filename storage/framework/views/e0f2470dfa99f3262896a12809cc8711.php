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
            <div class="text-secondary text-uppercase fw-semibold small mb-1">Public tracking</div>
            <h2 class="h2 mb-2"><?php echo e($tenant?->name ?? 'Track Your Shipment'); ?></h2>
            <p class="text-secondary mb-0">Enter the tracking number and the phone number attached to that shipment to get a verification code.</p>
        </div>

        <?php if(session('message')): ?>
            <div class="alert alert-info"><?php echo e(session('message')); ?></div>
        <?php endif; ?>

        <form method="POST" action="<?php echo e(route('tracking.otp.request')); ?>" autocomplete="off">
            <?php echo csrf_field(); ?>
            <div class="mb-3">
                <label for="identifier" class="form-label">
                    Tracking number
                </label>
                <input type="text"
                       name="identifier"
                       id="identifier"
                       class="form-control <?php $__errorArgs = ['identifier'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                       placeholder="DAR-ARU-2606050001"
                       autocomplete="off"
                       autofocus
                       value="<?php echo e(old('identifier', $identifier ?? '')); ?>"
                >

                <?php $__errorArgs = ['identifier'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <div class="invalid-feedback">
                        <?php echo e($message); ?>

                    </div>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div class="mb-2">
                <label for="phone" class="form-label">
                    Phone number
                </label>

                <div class="input-group input-group-flat">
                    <input type="text"
                           name="phone"
                           id="phone"
                           class="form-control <?php $__errorArgs = ['phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                           placeholder="0755 123 456"
                           autocomplete="off"
                           value="<?php echo e(old('phone')); ?>"
                    >

                    <?php $__errorArgs = ['phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="invalid-feedback">
                            <?php echo e($message); ?>

                        </div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
            </div>

            <div class="form-footer">
                <button type="submit" class="btn btn-primary w-100">
                    Send verification code
                </button>
            </div>
        </form>
    </div>
</div>
<!-- <div class="text-center text-secondary mt-3">
    Work at <?php echo e($tenant?->name ?? 'this company'); ?>? <a href="<?php echo e(route('login')); ?>" tabindex="-1">
        Sign in instead
    </a>
</div> -->
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.auth', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\busflow\resources\views\auth\track.blade.php ENDPATH**/ ?>