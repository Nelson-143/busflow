<?php
    $editing = isset($member) && $member;
    $profile = $editing ? $member->teamProfile : null;

    $defaultRoles = ['dispatcher', 'front_desk_clerk', 'company_admin'];
    $storedRole = old('role', $member->role ?? 'dispatcher');
    $isCustom = !in_array($storedRole, $defaultRoles);
    $selectedRole = $isCustom ? 'custom' : $storedRole;

    $roleDefaults = [
        'company_admin' => [
            'access_owner_workspace', 'access_dispatch_workspace', 'access_front_desk_workspace', 'access_finance_workspace',
            'view_trips', 'assign_trips', 'cancel_trips', 'create_waybills', 'scan_barcodes', 'contact_drivers',
            'approve_expenses', 'collect_payments', 'generate_invoices', 'record_payments', 'reconcile_advances',
            'manage_vehicles', 'manage_drivers', 'view_tracking', 'manage_customers',
            'log_maintenance', 'schedule_service',
        ],
        'dispatcher' => ['access_dispatch_workspace', 'view_trips', 'assign_trips', 'cancel_trips', 'contact_drivers', 'view_tracking', 'approve_expenses'],
        'front_desk_clerk' => ['access_front_desk_workspace', 'create_waybills', 'scan_barcodes', 'collect_payments', 'view_tracking'],
        'custom' => [],
    ];

    $selectedPermissions = old('permissions', $profile?->permissions ?? ($roleDefaults[$storedRole] ?? []));
    $customRoleName = old('role_settings.access_profile_name', $profile?->role_settings['access_profile_name'] ?? '');
    $primaryLimit = old('role_settings.primary_limit', $profile?->role_settings['primary_limit'] ?? '');
?>

<?php $__env->startPush('page-styles'); ?>
<style>
    /* Role choice: 4 clean tiles, not big hero cards */
    .tf-role-row{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:8px;}
    .tf-role-opt{position:relative;}
    .tf-role-opt input{position:absolute;opacity:0;width:0;height:0;}
    .tf-role-tile{
        display:flex;flex-direction:column;justify-content:center;
        border:1.5px solid var(--tblr-border-color);
        border-radius:8px;padding:12px 14px;
        cursor:pointer;
        transition:border-color .12s, background .12s;
        min-height:72px;
    }
    .tf-role-tile:hover{border-color:var(--tblr-primary,#7ed957);}
    .tf-role-opt input:checked + .tf-role-tile{
        border-color:var(--tblr-primary,#7ed957);
        background:rgba(126,217,87,.07);
        box-shadow:0 0 0 3px rgba(126,217,87,.15);
    }
    .tf-role-tile-name{font-weight:700;font-size:.9rem;}
    .tf-role-tile-desc{font-size:.75rem;color:var(--tblr-secondary);margin-top:2px;line-height:1.35;}
    .tf-role-opt.is-custom .tf-role-tile{border-style:dashed;}
    .tf-role-opt.is-custom input:checked + .tf-role-tile{border-style:solid;}
    @media(max-width:640px){.tf-role-row{grid-template-columns:1fr 1fr;}}

    /* Permissions */
    .perm-section{margin-bottom:1.25rem;}
    .perm-section:last-child{margin-bottom:0;}
    .perm-section-label{
        font-size:.68rem;text-transform:uppercase;letter-spacing:.09em;
        font-weight:700;color:var(--tblr-secondary);
        border-bottom:1px solid var(--tblr-border-color);
        padding-bottom:.35rem;margin-bottom:.6rem;
    }
    .perm-list{display:flex;flex-direction:column;gap:4px;}
    .perm-row{
        display:flex;align-items:center;justify-content:space-between;
        padding:8px 12px;border-radius:6px;
        border:1px solid var(--tblr-border-color);
        cursor:pointer;transition:border-color .12s,background .12s;
    }
    .perm-row:has(input:checked){border-color:var(--tblr-primary,#7ed957);background:rgba(126,217,87,.06);}
    .perm-row span{font-size:.85rem;font-weight:500;}
    .perm-row input{width:17px;height:17px;margin:0;flex:none;cursor:pointer;}
    .perm-disabled{opacity:.45;pointer-events:none;}
</style>
<?php $__env->stopPush(); ?>

<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row align-items-center">
            <div class="col">
                <div class="page-pretitle">Company team</div>
                <h2 class="page-title"><?php echo e($editing ? 'Edit team member' : 'Add team member'); ?></h2>
            </div>
            <div class="col-auto">
                <a href="<?php echo e(route('owner.team.index')); ?>" class="btn btn-ghost-secondary">Cancel</a>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        <form method="POST" action="<?php echo e($editing ? route('owner.team.update', $member) : route('owner.team.store')); ?>">
            <?php echo csrf_field(); ?>
            <?php if($editing): ?> <?php echo method_field('PUT'); ?> <?php endif; ?>
            <?php if(isset($errors) && $errors->any()): ?>
                <div class="alert alert-danger mb-3">Please review the highlighted fields.</div>
            <?php endif; ?>

            <div class="row row-cards">
                <div class="col-lg-8">

                    
                    <div class="card mb-3">
                        <div class="card-body">
                            <div class="subheader mb-3">Choose a role</div>
                            <div class="tf-role-row">
                                <div class="tf-role-opt">
                                    <input type="radio" name="role" id="role-dispatcher" value="dispatcher" <?php if($selectedRole === 'dispatcher'): echo 'checked'; endif; ?>>
                                    <label class="tf-role-tile" for="role-dispatcher">
                                        <div class="tf-role-tile-name">Dispatcher</div>
                                        <div class="tf-role-tile-desc">Trips, tracking, and driver contact.</div>
                                    </label>
                                </div>
                                <div class="tf-role-opt">
                                    <input type="radio" name="role" id="role-front_desk_clerk" value="front_desk_clerk" <?php if($selectedRole === 'front_desk_clerk'): echo 'checked'; endif; ?>>
                                    <label class="tf-role-tile" for="role-front_desk_clerk">
                                        <div class="tf-role-tile-name">Clerk</div>
                                        <div class="tf-role-tile-desc">Counter, waybills, and scanning.</div>
                                    </label>
                                </div>
                                <div class="tf-role-opt">
                                    <input type="radio" name="role" id="role-company_admin" value="company_admin" <?php if($selectedRole === 'company_admin'): echo 'checked'; endif; ?>>
                                    <label class="tf-role-tile" for="role-company_admin">
                                        <div class="tf-role-tile-name">Manager</div>
                                        <div class="tf-role-tile-desc">Full access across all workspaces.</div>
                                    </label>
                                </div>
                                <div class="tf-role-opt is-custom">
                                    <input type="radio" name="role" id="role-custom" value="custom" <?php if($selectedRole === 'custom'): echo 'checked'; endif; ?>>
                                    <label class="tf-role-tile" for="role-custom">
                                        <div class="tf-role-tile-name">Custom</div>
                                        <div class="tf-role-tile-desc">You decide the name and access.</div>
                                    </label>
                                </div>
                            </div>

                            
                            <div id="custom-role-name-box" class="<?php echo e($selectedRole !== 'custom' ? 'd-none' : ''); ?> mt-3">
                                <label class="form-label required">What is this role called?</label>
                                <input name="role_settings[access_profile_name]"
                                       id="custom-role-name-input"
                                       value="<?php echo e($customRoleName); ?>"
                                       class="form-control"
                                       placeholder="e.g. Cashier, Branch Admin, Operations Supervisor"
                                       <?php echo e($selectedRole === 'custom' ? 'required' : ''); ?>>
                                <div class="form-hint">You'll pick their permissions below.</div>
                            </div>
                        </div>
                    </div>

                    
                    <div class="card mb-3">
                        <div class="card-header"><h3 class="card-title">User details</h3></div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label required">Full name</label>
                                    <input name="name" value="<?php echo e(old('name', $member->name ?? '')); ?>" class="form-control <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required>
                                    <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label required">Email address</label>
                                    <input type="email" name="email" value="<?php echo e(old('email', $member->email ?? '')); ?>" class="form-control <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required>
                                    <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Phone</label>
                                    <input name="phone" value="<?php echo e(old('phone', $member->phone ?? '')); ?>" class="form-control">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label required">Employee ID</label>
                                    <input name="employee_number" value="<?php echo e(old('employee_number', $profile?->employee_number)); ?>" class="form-control" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Hire date</label>
                                    <input type="date" name="hire_date" value="<?php echo e(old('hire_date', $profile?->hire_date?->format('Y-m-d'))); ?>" class="form-control">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Operating station</label>
                                    <?php ($stationValue = old('work_location', $profile?->work_location)); ?>
                                    <?php if(!empty($operatingStations)): ?>
                                        <select name="work_location" class="form-select">
                                            <option value="">Not assigned</option>
                                            <?php $__currentLoopData = $operatingStations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $station): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <?php if(!($station['is_active'] ?? true)) continue; ?>
                                                <option value="<?php echo e($station['name']); ?>" <?php if($stationValue === $station['name']): echo 'selected'; endif; ?>><?php echo e($station['name']); ?><?php echo e(!empty($station['code']) ? ' · '.$station['code'] : ''); ?></option>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            <?php if($stationValue && !collect($operatingStations)->pluck('name')->contains($stationValue)): ?>
                                                <option value="<?php echo e($stationValue); ?>" selected><?php echo e($stationValue); ?> · existing value</option>
                                            <?php endif; ?>
                                        </select>
                                    <?php else: ?>
                                        <input name="work_location" value="<?php echo e($stationValue); ?>" class="form-control" placeholder="Set stations in Company Settings">
                                    <?php endif; ?>
                                    <div class="form-hint">Used for simple station-based reporting and default work assignment.</div>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Warehouse</label>
                                    <select name="warehouse_id" class="form-select">
                                        <option value="">Not assigned</option>
                                        <?php $__currentLoopData = $warehouses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $warehouse): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($warehouse->id); ?>" <?php if(old('warehouse_id', $profile?->warehouse_id) === $warehouse->id): echo 'selected'; endif; ?>><?php echo e($warehouse->name); ?></option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Workstation / desk</label>
                                    <input name="workstation" value="<?php echo e(old('workstation', $profile?->workstation)); ?>" class="form-control">
                                </div>
                            </div>
                        </div>
                    </div>

                    
                    <div class="card mb-3">
                        <div class="card-header">
                            <div>
                                <h3 class="card-title">Access permissions</h3>
                                <div class="card-subtitle" id="perm-subtitle">
                                    <?php echo e($selectedRole !== 'custom' ? 'Pre-filled for the selected role. Untick anything this person should not access.' : 'Tick exactly what this person can access.'); ?>

                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <?php $__currentLoopData = $permissionGroups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $group => $permissions): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="perm-section">
                                    <div class="perm-section-label"><?php echo e($group); ?></div>
                                    <div class="perm-list">
                                        <?php $__currentLoopData = $permissions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $permission): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <label class="perm-row">
                                                <span><?php echo e(ucwords(str_replace('_', ' ', $permission))); ?></span>
                                                <input class="form-check-input permission-check"
                                                       type="checkbox"
                                                       name="permissions[]"
                                                       value="<?php echo e($permission); ?>"
                                                       <?php if(in_array($permission, $selectedPermissions, true)): echo 'checked'; endif; ?>>
                                            </label>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>

                </div>

                <div class="col-lg-4">
                    <div class="card mb-3">
                        <div class="card-header"><h3 class="card-title">Limits</h3></div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label">Approval limit</label>
                                <input type="number" step=".01" min="0" name="approval_limit" value="<?php echo e(old('approval_limit', $profile?->approval_limit ?? 0)); ?>" class="form-control">
                                <div class="form-hint">Maximum amount this user can approve.</div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Primary responsibility</label>
                                <input name="role_settings[primary_limit]" value="<?php echo e($primaryLimit); ?>" class="form-control" placeholder="e.g. Main counter, Dar routes">
                            </div>
                            <div>
                                <label class="form-label">Monthly salary reference <span class="text-secondary fw-normal">(optional)</span></label>
                                <input type="number" step=".01" min="0" name="monthly_salary_reference" value="<?php echo e(old('monthly_salary_reference', $profile?->monthly_salary_reference)); ?>" class="form-control">
                                <div class="form-hint">Reference only — not payroll.</div>
                            </div>
                        </div>
                    </div>

                    <div class="card mb-3">
                        <div class="card-header"><h3 class="card-title">Training &amp; notes</h3></div>
                        <div class="card-body">
                            <div class="subheader mb-2">Training completed</div>
                            <?php $__currentLoopData = ['system_training', 'safety_training', 'role_certification']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $training): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <label class="form-check mb-2">
                                    <input type="checkbox" class="form-check-input" name="training_completed[]" value="<?php echo e($training); ?>" <?php if(in_array($training, old('training_completed', $profile?->training_completed ?? []), true)): echo 'checked'; endif; ?>>
                                    <span class="form-check-label"><?php echo e(ucwords(str_replace('_', ' ', $training))); ?></span>
                                </label>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <label class="form-label mt-3">Notes</label>
                            <textarea name="notes" class="form-control" rows="3" placeholder="Anything worth noting"><?php echo e(old('notes', $profile?->notes)); ?></textarea>
                        </div>
                    </div>

                    <?php if($editing): ?>
                        <div class="card mb-3">
                            <div class="card-body">
                                <label class="form-label">Reason for this change</label>
                                <textarea name="change_reason" class="form-control" rows="2" placeholder="Promotion, department change..."></textarea>
                            </div>
                        </div>
                    <?php endif; ?>

                    <div class="d-grid">
                        <button class="btn btn-primary btn-lg"><?php echo e($editing ? 'Save changes' : 'Create team member'); ?></button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<?php $__env->startPush('page-scripts'); ?>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const defaults = <?php echo json_encode($roleDefaults, 15, 512) ?>;
    const nameBox = document.getElementById('custom-role-name-box');
    const nameInput = document.getElementById('custom-role-name-input');
    const subtitle = document.getElementById('perm-subtitle');

    document.querySelectorAll('input[name="role"]').forEach((radio) => {
        radio.addEventListener('change', () => {
            const isCustom = radio.value === 'custom';

            // Show/hide custom name field
            nameBox.classList.toggle('d-none', !isCustom);
            nameInput.required = isCustom;

            // Auto-fill or clear permissions
            document.querySelectorAll('.permission-check').forEach((cb) => {
                cb.checked = isCustom ? false : (defaults[radio.value] || []).includes(cb.value);
            });

            // Update subtitle
            subtitle.textContent = isCustom
                ? 'Tick exactly what this person can access.'
                : 'Pre-filled for the selected role. Untick anything this person should not access.';
        });
    });
});
</script>
<?php $__env->stopPush(); ?>
<?php /**PATH C:\rstoresV1R\busflow\resources\views\company\owner\team\_form.blade.php ENDPATH**/ ?>