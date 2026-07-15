<?php
    $editing = isset($customer) && $customer;
    $profile = $editing ? $customer->profile : null;
    $type = old('type', $customer->type ?? 'company');
?>
<?php $__env->startPush('page-styles'); ?>
<style>
.segment-choice{display:grid;grid-template-columns:1fr 1fr;gap:12px}.segment-choice input{position:absolute;opacity:0}.segment-choice label{display:block;border:1px solid var(--tblr-border-color);padding:16px;cursor:pointer;background:var(--tblr-bg-surface);min-height:92px}.segment-choice input:checked+label{border:2px solid #69c148;background:rgba(126,217,87,.08)}@media(max-width:768px){.segment-choice{grid-template-columns:1fr}}
</style>
<?php $__env->stopPush(); ?>
<div class="page-header d-print-none"><div class="container-xl"><div class="row align-items-center"><div class="col"><div class="page-pretitle">Customer accounts</div><h2 class="page-title"><?php echo e($editing ? 'Edit customer' : 'Add customer'); ?></h2></div><div class="col-auto"><a href="<?php echo e(route('owner.customers.index')); ?>" class="btn btn-ghost-secondary">Cancel</a></div></div></div></div>
<div class="page-body"><div class="container-xl"><form method="POST" action="<?php echo e($editing ? route('owner.customers.update',$customer) : route('owner.customers.store')); ?>"><?php echo csrf_field(); ?> <?php if($editing): ?><?php echo method_field('PUT'); ?><?php endif; ?>
<?php if(isset($errors) && $errors->any()): ?><div class="alert alert-danger">Please review the highlighted customer details.</div><?php endif; ?>
<div class="row row-cards">
<div class="col-12"><div class="card"><div class="card-header"><h3 class="card-title">Customer segment</h3></div><div class="card-body"><div class="segment-choice"><div><input type="radio" name="type" id="company" value="company" <?php if($type==='company'): echo 'checked'; endif; ?>><label for="company"><strong>B2B corporate shipper</strong><div class="text-muted mt-1">Corporate profile, account contact, portal access, credit terms, and negotiated rate cards.</div></label></div><div><input type="radio" name="type" id="individual" value="individual" <?php if($type==='individual'): echo 'checked'; endif; ?>><label for="individual"><strong>B2C walk-in customer</strong><div class="text-muted mt-1">Individual or one-time sender. Prepaid shipments and public tracking through OTP later.</div></label></div></div></div></div></div>
<div class="col-lg-8">
<div class="card"><div class="card-header"><h3 class="card-title">Customer identity</h3></div><div class="card-body"><div class="row g-3">
<div class="col-md-8"><label class="form-label required">Company or customer name</label><input name="name" value="<?php echo e(old('name',$customer->name ?? '')); ?>" class="form-control <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required><?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div>
<div class="col-md-4 b2b-fields"><label class="form-label">Registration number</label><input name="registration_number" value="<?php echo e(old('registration_number',$profile->registration_number ?? '')); ?>" class="form-control"></div>
<div class="col-md-4 b2b-fields"><label class="form-label">Tax / VAT ID</label><input name="tax_id" value="<?php echo e(old('tax_id',$customer->tax_id ?? '')); ?>" class="form-control"></div>
<div class="col-md-4 b2b-fields"><label class="form-label">Industry</label><input name="industry" value="<?php echo e(old('industry',$profile->industry ?? '')); ?>" class="form-control"></div>
<div class="col-md-4 b2b-fields"><label class="form-label">Website</label><input name="website" value="<?php echo e(old('website',$profile->website ?? '')); ?>" class="form-control"></div>
</div></div></div>
<div class="card mt-3"><div class="card-header"><h3 class="card-title">Primary contact</h3></div><div class="card-body"><div class="row g-3">
<div class="col-md-6 b2b-fields"><label class="form-label">Contact person</label><input name="contact_person" value="<?php echo e(old('contact_person',$profile->contact_person ?? '')); ?>" class="form-control"></div>
<div class="col-md-6 b2b-fields"><label class="form-label">Title</label><input name="contact_title" value="<?php echo e(old('contact_title',$profile->contact_title ?? '')); ?>" class="form-control"></div>
<div class="col-md-4"><label class="form-label">Phone number</label><input name="phone" value="<?php echo e(old('phone',$customer->phone ?? '')); ?>" class="form-control"></div>
<div class="col-md-4"><label class="form-label">Alternative phone</label><input name="alternative_phone" value="<?php echo e(old('alternative_phone',$profile->alternative_phone ?? '')); ?>" class="form-control"></div>
<div class="col-md-4"><label class="form-label">Email address</label><input type="email" name="email" value="<?php echo e(old('email',$customer->email ?? '')); ?>" class="form-control"></div>
</div></div></div>
<div class="card mt-3"><div class="card-header"><h3 class="card-title">Billing address</h3></div><div class="card-body"><div class="row g-3">
<div class="col-12"><label class="form-label">Address summary</label><textarea name="address" class="form-control" rows="2"><?php echo e(old('address',$customer->address ?? '')); ?></textarea></div>
<div class="col-md-6 b2b-fields"><label class="form-label">Address line 1</label><input name="address_line_1" value="<?php echo e(old('address_line_1',$profile->address_line_1 ?? '')); ?>" class="form-control"></div>
<div class="col-md-6 b2b-fields"><label class="form-label">Address line 2</label><input name="address_line_2" value="<?php echo e(old('address_line_2',$profile->address_line_2 ?? '')); ?>" class="form-control"></div>
<div class="col-md-4 b2b-fields"><label class="form-label">City</label><input name="city" value="<?php echo e(old('city',$profile->city ?? '')); ?>" class="form-control"></div>
<div class="col-md-4 b2b-fields"><label class="form-label">Country</label><input name="country" value="<?php echo e(old('country',$profile->country ?? '')); ?>" class="form-control"></div>
<div class="col-md-4 b2b-fields"><label class="form-label">Postal code</label><input name="postal_code" value="<?php echo e(old('postal_code',$profile->postal_code ?? '')); ?>" class="form-control"></div>
</div></div></div>
<div class="card mt-3 b2b-fields"><div class="card-header"><h3 class="card-title">Shipping preferences</h3></div><div class="card-body"><div class="row g-3">
<div class="col-md-4"><label class="form-label">Default origin</label><input name="default_origin" value="<?php echo e(old('default_origin',$profile->default_origin ?? '')); ?>" class="form-control"></div>
<div class="col-md-4"><label class="form-label">Default destination</label><input name="default_destination" value="<?php echo e(old('default_destination',$profile->default_destination ?? '')); ?>" class="form-control"></div>
<div class="col-md-4"><label class="form-label">Preferred carrier</label><input name="preferred_carrier" value="<?php echo e(old('preferred_carrier',$profile->preferred_carrier ?? '')); ?>" class="form-control"></div>
<div class="col-12"><label class="form-label">Special instructions</label><textarea name="special_instructions" rows="3" class="form-control"><?php echo e(old('special_instructions',$profile->special_instructions ?? '')); ?></textarea></div>
</div></div></div>
</div>
<div class="col-lg-4">
<div class="card b2b-fields"><div class="card-header"><h3 class="card-title">Credit and payment terms</h3></div><div class="card-body">
<label class="form-label">Payment terms</label><select name="payment_terms_type" class="form-select mb-3"><?php $__currentLoopData = ['prepaid'=>'Prepaid','cod'=>'COD','net_15'=>'Net 15','net_30'=>'Net 30']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value=>$label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($value); ?>" <?php if(old('payment_terms_type',$profile->payment_terms_type ?? 'net_30')===$value): echo 'selected'; endif; ?>><?php echo e($label); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select>
<label class="form-label">Credit limit</label><input type="number" step=".01" min="0" name="credit_limit" value="<?php echo e(old('credit_limit',$customer->credit_limit ?? 0)); ?>" class="form-control mb-3">
<label class="form-label">Payment terms days</label><input type="number" min="0" max="365" name="payment_terms_days" value="<?php echo e(old('payment_terms_days',$customer->payment_terms_days ?? 30)); ?>" class="form-control mb-3">
<label class="form-label">Credit rating</label><select name="credit_rating" class="form-select mb-3"><?php $__currentLoopData = ['A','B','C','D']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rating): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($rating); ?>" <?php if(old('credit_rating',$customer->credit_rating ?? 'B')===$rating): echo 'selected'; endif; ?>><?php echo e($rating); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select>
<label class="form-label">Credit hold until</label><input type="date" name="credit_hold_until" value="<?php echo e(old('credit_hold_until',$customer?->credit_hold_until?->format('Y-m-d'))); ?>" class="form-control mb-3">
<label class="form-check"><input type="checkbox" class="form-check-input" name="auto_hold_overdue" value="1" <?php if(old('auto_hold_overdue',$profile->auto_hold_overdue ?? false)): echo 'checked'; endif; ?>><span class="form-check-label">Auto-hold overdue accounts</span></label>
</div></div>
<div class="card mt-3 b2b-fields"><div class="card-header"><h3 class="card-title">Portal access</h3></div><div class="card-body">
<label class="form-check form-switch mb-3"><input class="form-check-input" type="checkbox" name="portal_access" value="1" <?php if(old('portal_access',$customer->portal_access ?? false)): echo 'checked'; endif; ?>><span class="form-check-label">Enable client portal</span></label>
<?php $__currentLoopData = ['allow_self_booking'=>'Allow self-booking','allow_live_tracking'=>'Allow live tracking','allow_document_upload'=>'Allow document upload']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $name=>$label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><label class="form-check mb-2"><input class="form-check-input" type="checkbox" name="<?php echo e($name); ?>" value="1" <?php if(old($name,$profile->{$name} ?? ($name==='allow_live_tracking'))): echo 'checked'; endif; ?>><span class="form-check-label"><?php echo e($label); ?></span></label><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<label class="form-label mt-3">Account manager</label><select name="account_manager_id" class="form-select"><option value="">Not assigned</option><?php $__currentLoopData = $accountManagers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $manager): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($manager->id); ?>" <?php if(old('account_manager_id',$profile->account_manager_id ?? '')===$manager->id): echo 'selected'; endif; ?>><?php echo e($manager->name); ?> - <?php echo e(ucwords(str_replace('_',' ',$manager->role))); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select>
</div></div>
</div>
<div class="col-12 text-end"><button class="btn btn-primary"><?php echo e($editing ? 'Save changes' : 'Add customer'); ?></button></div>
</div></form></div></div>
<?php $__env->startPush('page-scripts'); ?><script>document.addEventListener('DOMContentLoaded',()=>{function sync(){const isB2B=document.querySelector('input[name="type"]:checked').value==='company';document.querySelectorAll('.b2b-fields').forEach(e=>e.style.display=isB2B?'':'none')}document.querySelectorAll('input[name="type"]').forEach(i=>i.addEventListener('change',sync));sync()})</script><?php $__env->stopPush(); ?>
<?php /**PATH C:\rstoresV1R\busflow\resources\views\company\owner\customers\_form.blade.php ENDPATH**/ ?>