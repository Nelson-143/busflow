<?php $__env->startSection('title', 'Pickup '.($waybill->consignment?->consignment_number ?? $waybill->tracking_number)); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-print-none"><div class="container-xl"><div class="row g-2 align-items-center"><div class="col"><div class="page-pretitle">Consignment pickup</div><h2 class="page-title"><?php echo e($waybill->consignment?->consignment_number ?? $waybill->tracking_number); ?></h2><div class="text-secondary"><?php echo e($waybill->destination_location); ?></div></div><div class="col-auto"><a href="<?php echo e(route('front-desk.pickups.index')); ?>" class="btn">Back to queue</a></div></div></div></div>
<div class="page-body"><div class="container-xl">
    <?php echo $__env->make('company.front-desk.partials.flash', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <div class="row row-cards">
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header"><h3 class="card-title">Pickup details</h3></div>
                <div class="card-body">
                    <div class="subheader">Cargo owner</div><div class="fw-semibold"><?php echo e($waybill->consignment?->owner_name ?? $waybill->shipper_name); ?></div>
                    <div class="text-secondary"><?php echo e($waybill->consignment?->owner_type_label ?? 'Individual'); ?></div>
                    <div class="subheader mt-3">Expected receiver</div><div class="h3"><?php echo e($waybill->consignee_name); ?></div>
                    <div class="subheader mt-3">Phone</div><div><?php echo e($waybill->consignee_phone); ?></div>
                    <div class="subheader mt-3">Cargo</div><div><?php echo e($waybill->package_description ?: 'No description'); ?></div>
                    <div class="subheader mt-3">Pieces</div><div><?php echo e($waybill->pieces); ?> pieces · <?php echo e(number_format((float)$waybill->weight_kg, 2)); ?> kg</div>
                    <div class="subheader mt-3">Payment</div><div><?php echo e(ucwords(str_replace('_', ' ', $waybill->payment_status))); ?></div>
                </div>
            </div>
        </div>
        <div class="col-lg-8">
            <form method="POST" action="<?php echo e(route('front-desk.pickups.complete', $waybill)); ?>" class="card">
                <?php echo csrf_field(); ?>
                <div class="card-header"><h3 class="card-title">Verify receiver and capture ePOD</h3></div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6"><label class="form-label required">Actual receiver name</label><input name="signed_by_name" class="form-control" value="<?php echo e(old('signed_by_name', $waybill->consignee_name)); ?>" required></div>
                        <div class="col-md-6"><label class="form-label">Phone</label><input name="signed_by_phone" class="form-control" value="<?php echo e(old('signed_by_phone', $waybill->consignee_phone)); ?>"></div>
                        <div class="col-md-6"><label class="form-label required">Collection OTP</label><input name="collection_otp" class="form-control" inputmode="numeric" maxlength="12" required><div class="form-hint">Use the release code sent to the receiver when the package arrived.</div></div>
                        <div class="col-md-6"><label class="form-label required">ID type</label><select name="signed_by_id_type" class="form-select" required><option value="national_id">National ID</option><option value="passport">Passport</option><option value="drivers_license">Driver license</option><option value="employee_id">Employee ID</option></select></div>
                        <div class="col-md-6"><label class="form-label required">ID number</label><input name="signed_by_id_number" class="form-control" required></div>
                        <div class="col-12"><label class="form-label">Signature</label><textarea name="signature_svg" rows="4" class="form-control" placeholder="Signature data or typed confirmation"></textarea></div>
                        <div class="col-md-6"><label class="form-label">Receiver/cargo photo URL</label><input name="delivery_photo_url" class="form-control"></div>
                        <div class="col-md-6"><label class="form-label">Receiver photo URL</label><input name="signer_photo_url" class="form-control"></div>
                        <div class="col-md-6"><label class="form-label required">Package condition</label><select name="cargo_condition" class="form-select" required><option value="excellent">Excellent</option><option value="good">Good</option><option value="damaged">Damaged</option><option value="missing_items">Missing items</option></select></div>
                        <div class="col-md-6"><label class="form-label">Pickup location</label><input name="delivery_location_name" class="form-control" value="<?php echo e($waybill->destination_location); ?>"></div>
                        <div class="col-12"><label class="form-label">Exception notes</label><textarea name="damage_description" rows="2" class="form-control"></textarea></div>
                    </div>
                </div>
                <div class="card-footer d-flex justify-content-between align-items-center">
                    <div class="text-secondary">This marks the consignment delivered and sends delivery notifications.</div>
                    <button class="btn btn-primary">Confirm delivery</button>
                </div>
            </form>
        </div>
    </div>
</div></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.tabler', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\busflow\resources\views\company\front-desk\pickups\show.blade.php ENDPATH**/ ?>