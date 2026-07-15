<?php $__env->startSection('title', 'Subscription Payment'); ?>

<?php $__env->startSection('content'); ?>
<?php
    $lipa = config('subscriptions.lipa', [
        'provider' => 'Mobile money',
        'number' => 'Not configured',
        'beneficiary' => 'TruckFlow',
    ]);
?>

<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">Billing</div>
                <h2 class="page-title">Submit payment proof</h2>
                <div class="text-secondary">Your subscription will activate after admin approval.</div>
            </div>
            <div class="col-auto">
                <a href="<?php echo e(route('subscriptions.index')); ?>" class="btn">Back to plans</a>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        <div class="row row-cards justify-content-center">
            <div class="col-lg-5">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="subheader">Selected plan</div>
                        <h2 class="mb-1"><?php echo e($displayName ?? $subscription->name); ?></h2>
                        <div class="text-secondary mb-3"><?php echo e($subscription->description); ?></div>

                        <div class="display-6 mb-1">TZS <?php echo e(number_format((float) $amount)); ?></div>
                        <div class="text-secondary"><?php echo e(ucfirst($cycle)); ?> billing · amount to pay today</div>

                        <div class="mt-3 border rounded p-3 bg-light">
                            <div class="d-flex justify-content-between">
                                <span class="text-secondary">Plan price</span>
                                <strong>TZS <?php echo e(number_format((float) $quote['base_amount'])); ?></strong>
                            </div>
                            <?php if((float) $quote['credit_amount'] > 0): ?>
                                <div class="d-flex justify-content-between mt-2 text-success">
                                    <span>Unused time credit</span>
                                    <strong>- TZS <?php echo e(number_format((float) $quote['credit_amount'])); ?></strong>
                                </div>
                            <?php endif; ?>
                            <div class="d-flex justify-content-between mt-2 pt-2 border-top">
                                <span class="fw-semibold">Payable now</span>
                                <strong>TZS <?php echo e(number_format((float) $quote['payable_amount'])); ?></strong>
                            </div>
                            <?php if($quote['credit_note']): ?>
                                <div class="form-hint mt-2"><?php echo e($quote['credit_note']); ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="hr-text">Plan limits</div>
                        <div class="row g-3">
                            <div class="col-6">
                                <div class="subheader">Users</div>
                                <div class="h3"><?php echo e($subscription->user_limit ?: 'Unlimited'); ?></div>
                            </div>
                            <div class="col-6">
                                <div class="subheader">Vehicles</div>
                                <div class="h3"><?php echo e($subscription->vehicle_limit ?: 'Unlimited'); ?></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <form method="POST" action="<?php echo e(route('subscriptions.process-payment', $subscription->id)); ?>" enctype="multipart/form-data" class="card">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="billing_cycle" value="<?php echo e($cycle); ?>">

                    <div class="card-header">
                        <h3 class="card-title">Payment details</h3>
                    </div>
                    <div class="card-body">
                        <?php if($errors->any()): ?>
                            <div class="alert alert-danger">
                                Please review the highlighted fields and try again.
                            </div>
                        <?php endif; ?>

                        <div class="row g-3">
                            <div class="col-md-4">
                                <div class="subheader">Provider</div>
                                <div class="fw-semibold"><?php echo e($lipa['provider']); ?></div>
                            </div>
                            <div class="col-md-4">
                                <div class="subheader">Pay number</div>
                                <div class="fw-semibold"><?php echo e($lipa['number']); ?></div>
                            </div>
                            <div class="col-md-4">
                                <div class="subheader">Beneficiary</div>
                                <div class="fw-semibold"><?php echo e($lipa['beneficiary']); ?></div>
                            </div>

                            <div class="col-12">
                                <label class="form-label">Confirmation message</label>
                                <textarea name="payment_message" rows="4" class="form-control <?php $__errorArgs = ['payment_message'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required maxlength="500" placeholder="Paste the mobile money or bank confirmation message"><?php echo e(old('payment_message')); ?></textarea>
                                <?php $__errorArgs = ['payment_message'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Phone used to pay</label>
                                <input name="payer_phone" value="<?php echo e(old('payer_phone')); ?>" class="form-control <?php $__errorArgs = ['payer_phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required placeholder="2557XXXXXXXX">
                                <?php $__errorArgs = ['payer_phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Proof screenshot or PDF</label>
                                <input type="file" name="payment_screenshot" class="form-control <?php $__errorArgs = ['payment_screenshot'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" accept="image/*,.pdf">
                                <?php $__errorArgs = ['payment_screenshot'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                <div class="form-hint">PNG, JPG, or PDF. Maximum 10 MB.</div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer d-flex justify-content-end gap-2">
                        <a href="<?php echo e(route('subscriptions.index')); ?>" class="btn">Cancel</a>
                        <button class="btn btn-primary">Submit for approval</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.tabler', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\busflow\resources\views\subscriptions\pay.blade.php ENDPATH**/ ?>