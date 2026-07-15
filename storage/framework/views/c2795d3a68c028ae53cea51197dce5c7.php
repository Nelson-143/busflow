<?php $__env->startSection('title'); ?>
    <?php echo e(__('Your Team')); ?>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="container">
    <!-- Page Header -->
    <div class="page-header d-flex justify-content-between mb-4">
        <div>
            <h2 class="page-title"><?php echo e(__('Team Management')); ?></h2>
            <p class="text-muted mb-0"><?php echo e(__('Manage your team with a glance and ease')); ?>.</p>
        </div>
        <div class="d-flex flex-row gap-2">
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#userModal">
                <i class="ti ti-circle-plus"></i> <?php echo e(__('Add Team Member')); ?>

            </button>
            <a class="btn btn-primary" href="<?php echo e(route('admin.team.logs.show')); ?>">
                <i class="ti ti-eye"></i> <?php echo e(__('View Team Logs')); ?>

            </a>
        </div>
    </div>

    <!-- Success Message -->
    <?php if(session('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?php echo e(session('success')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <!-- Users Table -->
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-striped mb-0">
                    <thead>
                        <tr>
                            <th><?php echo e(__('Name')); ?></th>
                            <th><?php echo e(__('Email')); ?></th>
                            <th><?php echo e(__('Role')); ?></th>
                            <th class="text-end"><?php echo e(__('Actions')); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr class="align-middle">
                                <td class="fw-semibold">
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="avatar avatar-sm" style="background-color:#7ed957; color:#000; width:32px; height:32px; line-height:32px; text-align:center; font-size:11px; font-weight:700; border-radius:50%;">
                                            <?php echo e(Str::upper(substr($user->name, 0, 1))); ?>

                                        </span>
                                        <?php echo e($user->name); ?>

                                    </div>
                                </td>
                                <td><?php echo e($user->email); ?></td>
                                <td>
                                    <?php $__currentLoopData = $user->roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <span class="badge bg-primary me-1"><?php echo e($role->name); ?></span>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </td>
                                <td class="text-end">
                                    <div class="dropdown">
                                        <button class="btn btn-sm btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                            <?php echo e(__('Actions')); ?>

                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end">
                                            <li>
                                                <a class="dropdown-item" href="#" onclick="editUser(<?php echo e(json_encode($user)); ?>)">
                                                    <i class="ti ti-edit me-2"></i> <?php echo e(__('Edit')); ?>

                                                </a>
                                            </li>
                                            <li>
                                                <form action="<?php echo e(route('admin.team.destroy', $user->id)); ?>" method="POST" onsubmit="return handleDelete(this, event)">
                                                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                                    <button type="submit" class="dropdown-item text-danger">
                                                        <i class="ti ti-trash me-2"></i> <?php echo e(__('Delete')); ?>

                                                    </button>
                                                </form>
                                            </li>
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">
                                    <?php echo e(__('No team members found.')); ?>

                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- User Modal (Create / Edit) -->
<div class="modal modal-blur fade" id="userModal" tabindex="-1" aria-labelledby="userModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form id="userForm">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="user_id" id="user_id" value="">

                <div class="modal-header">
                    <h5 class="modal-title" id="userModalLabel"><?php echo e(__('Add Team Member')); ?></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <!-- Name -->
                    <div class="mb-3">
                        <label class="form-label" for="name"><?php echo e(__('Name')); ?> <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="name" id="name" placeholder="<?php echo e(__('Enter full name')); ?>" required>
                        <div class="text-danger small mt-1 d-none" id="name_error"></div>
                    </div>

                    <!-- Email -->
                    <div class="mb-3">
                        <label class="form-label" for="email"><?php echo e(__('Email')); ?> <span class="text-danger">*</span></label>
                        <input type="email" class="form-control" name="email" id="email" placeholder="<?php echo e(__('Enter email address')); ?>" required>
                        <div class="text-danger small mt-1 d-none" id="email_error"></div>
                    </div>

                    <!-- Password (optional on edit; new users receive an invite link) -->
                    <div class="mb-3">
                        <label class="form-label" for="password"><?php echo e(__('Password')); ?> <span class="text-muted" id="password_hint">(<?php echo e(__('invite sent on create')); ?>)</span></label>
                        <input type="password" class="form-control" name="password" id="password" placeholder="<?php echo e(__('Enter password')); ?>">
                        <div class="text-danger small mt-1 d-none" id="password_error"></div>
                    </div>

                    <!-- Role -->
                    <div class="mb-3">
                        <label class="form-label" for="role"><?php echo e(__('Role')); ?> <span class="text-danger">*</span></label>
                        <select class="form-select" name="role" id="role" required>
                            <option value="" disabled selected><?php echo e(__('Select a role')); ?></option>
                            <?php $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($role->name); ?>"><?php echo e(ucfirst($role->name)); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                        <div class="text-danger small mt-1 d-none" id="role_error"></div>
                    </div>

                    <!-- General error -->
                    <div class="alert alert-danger d-none mb-0" id="form_error"></div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><?php echo e(__('Cancel')); ?></button>
                    <button type="submit" class="btn btn-primary" id="submitButton">
                        <span class="spinner-border spinner-border-sm d-none me-1" id="spinner"></span>
                        <span id="submitText"><?php echo e(__('Save')); ?></span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal modal-blur fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content">
            <form id="deleteForm" method="POST">
                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                <div class="modal-header">
                    <h5 class="modal-title text-danger" id="deleteModalLabel"><i class="ti ti-alert-triangle me-2"></i><?php echo e(__('Confirm Delete')); ?></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <p><?php echo e(__('Are you sure you want to delete this team member?')); ?></p>
                    <p class="text-muted small mb-0" id="deleteUserName"></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><?php echo e(__('Cancel')); ?></button>
                    <button type="submit" class="btn btn-danger"><?php echo e(__('Delete')); ?></button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php $__env->startPush('page-scripts'); ?>
<script>
    // Reset modal state when closed
    document.getElementById('userModal').addEventListener('hidden.bs.modal', function () {
        resetForm();
    });

    function resetForm() {
        document.getElementById('userForm').reset();
        document.getElementById('user_id').value = '';
        document.getElementById('userModalLabel').textContent = '<?php echo e(__('Add Team Member')); ?>';
        document.getElementById('submitText').textContent = '<?php echo e(__('Save')); ?>';
        document.getElementById('password_hint').textContent = '(<?php echo e(__('invite sent on create')); ?>)';
        document.getElementById('password').required = false;
        clearErrors();
    }

    function clearErrors() {
        // Hide all error fields
        document.querySelectorAll('#userForm .text-danger').forEach(el => el.classList.add('d-none'));
        document.getElementById('form_error').classList.add('d-none');
    }

    function showFieldErrors(errors) {
        Object.keys(errors).forEach(field => {
            const errorEl = document.getElementById(field + '_error');
            if (errorEl) {
                errorEl.textContent = errors[field][0];
                errorEl.classList.remove('d-none');
            }
        });
    }

    function editUser(user) {
        clearErrors();
        document.getElementById('user_id').value = user.id;
        document.getElementById('name').value = user.name || '';
        document.getElementById('email').value = user.email || '';
        document.getElementById('password').value = '';
        document.getElementById('password_hint').textContent = '(<?php echo e(__('leave blank to keep current')); ?>)';
        document.getElementById('password').required = false;

        // Set role from user.roles array (handles single or multiple roles)
        if (user.roles && user.roles.length > 0) {
            document.getElementById('role').value = user.roles[0].name || '';
        } else if (user.role) {
            document.getElementById('role').value = user.role;
        } else {
            document.getElementById('role').value = '';
        }

        document.getElementById('userModalLabel').textContent = '<?php echo e(__("Edit Team Member")); ?>';
        document.getElementById('submitText').textContent = '<?php echo e(__("Update")); ?>';

        var modal = new bootstrap.Modal(document.getElementById('userModal'));
        modal.show();
    }

    // Form submission via AJAX
    document.getElementById('userForm').addEventListener('submit', function (e) {
        e.preventDefault();
        clearErrors();

        const submitBtn = document.getElementById('submitButton');
        const spinner = document.getElementById('spinner');
        const submitText = document.getElementById('submitText');

        submitBtn.disabled = true;
        spinner.classList.remove('d-none');
        submitText.textContent = '<?php echo e(__("Saving...")); ?>';

        const formData = new FormData(this);

        fetch('<?php echo e(route("admin.team.storeOrUpdate")); ?>', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'X-Requested-With': 'XMLHttpRequest',
            },
            body: formData,
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Success: reload page to reflect changes
                location.reload();
            }
        })
        .catch(error => {
            if (error.response) {
                const status = error.response.status;
                error.response.json().then(data => {
                    if (status === 422) {
                        // Validation errors
                        showFieldErrors(data.errors);
                        const generalError = document.getElementById('form_error');
                        generalError.textContent = '<?php echo e(__("Please fix the errors below and try again.")); ?>';
                        generalError.classList.remove('d-none');
                    } else if (data.message) {
                        alert(data.message);
                    }
                });
            }
        })
        .finally(() => {
            submitBtn.disabled = false;
            spinner.classList.add('d-none');
            submitText.textContent = '<?php echo e(__("Save")); ?>';
        });
    });

    // Handle delete with AJAX
    function handleDelete(form, event) {
        event.preventDefault();
        clearErrors();

        const formData = new FormData(form);

        fetch(form.action, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'X-HTTP-Method-Override': 'DELETE',
            },
            body: formData,
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            }
        })
        .catch(err => {
            console.error(err);
            alert('<?php echo e(__("Something went wrong. Please try again.")); ?>');
        });

        return false;
    }
</script>
<?php $__env->stopPush(); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.tabler', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\busflow\resources\views\admin\team\index.blade.php ENDPATH**/ ?>