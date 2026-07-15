<?php $__env->startSection('title', 'Schedule Maintenance'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row align-items-center">
            <div class="col">
                <div class="page-pretitle">Maintenance work order</div>
                <h2 class="page-title">Schedule maintenance</h2>
            </div>
            <div class="col-auto">
                <a href="<?php echo e(route('owner.maintenance.index')); ?>" class="btn btn-ghost-secondary">Cancel</a>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        <?php if(isset($errors) && $errors->any()): ?>
            <div class="alert alert-danger">
                <ul class="mb-0">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="POST" action="<?php echo e(route('owner.maintenance.store')); ?>">
            <?php echo csrf_field(); ?>
            <div class="row row-cards">
                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Work required</h3>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label required">Vehicle</label>
                                    <select name="vehicle_id" class="form-select" required>
                                        <option value="">Select vehicle</option>
                                        <?php $__currentLoopData = $vehicles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $vehicle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($vehicle->id); ?>" <?php if(old('vehicle_id', $selectedVehicle) === $vehicle->id): echo 'selected'; endif; ?>>
                                                <?php echo e($vehicle->registration_number); ?> - <?php echo e(number_format($vehicle->current_odometer_km)); ?> km
                                            </option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Mechanic</label>
                                    <select name="mechanic_id" class="form-select">
                                        <option value="">Assign later</option>
                                        <?php $__currentLoopData = $mechanics; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mechanic): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($mechanic->id); ?>" <?php if(old('mechanic_id') === $mechanic->id): echo 'selected'; endif; ?>><?php echo e($mechanic->name); ?></option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                </div>

                                <?php if($workshopUsesOperationLocation): ?>
                                    <div class="col-md-6">
                                        <label class="form-label required">Operation location</label>
                                        <select name="operation_location" class="form-select" required>
                                            <?php $__currentLoopData = $operationLocations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $location): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <option value="<?php echo e($location); ?>" <?php if(old('operation_location', $defaultOperationLocation) === $location): echo 'selected'; endif; ?>><?php echo e($location); ?></option>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </select>
                                        <div class="form-hint">This station will print on the job card and follow linked workshop activity.</div>
                                    </div>
                                <?php endif; ?>

                                <div class="col-md-6">
                                    <label class="form-label required">Service type</label>
                                    <div class="input-group">
                                        <select name="service_type" class="form-select js-service-type" required>
                                            <?php $__currentLoopData = $serviceTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <option value="<?php echo e($key); ?>" <?php if(old('service_type', 'inspection') === $key): echo 'selected'; endif; ?>><?php echo e($label); ?></option>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            <option value="__new" <?php if(old('service_type') === '__new'): echo 'selected'; endif; ?>>Add new service type</option>
                                        </select>
                                        <button type="button" class="btn btn-icon js-add-service-type" title="Add service type">+</button>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Checklist template</label>
                                    <select name="checklist_template_key" class="form-select">
                                        <?php $__currentLoopData = $checklistTemplates; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $template): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($template['key']); ?>" <?php if(old('checklist_template_key') === $template['key']): echo 'selected'; endif; ?>>
                                                <?php echo e($template['name']); ?>

                                            </option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                    <div class="form-hint">Configured in Company Settings > Workshop checklists.</div>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label required">Priority</label>
                                    <select name="priority" class="form-select">
                                        <?php $__currentLoopData = ['low','medium','high','critical']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $priority): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($priority); ?>" <?php if(old('priority', 'medium') === $priority): echo 'selected'; endif; ?>><?php echo e(ucfirst($priority)); ?></option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                </div>

                                <div class="col-12 d-none js-new-service-type-panel">
                                    <div class="border rounded p-3">
                                        <label class="form-label required">New service type</label>
                                        <input name="new_service_type" value="<?php echo e(old('new_service_type')); ?>" class="form-control" placeholder="e.g. Gearbox calibration">
                                        <div class="form-hint">This service type will be saved for this company and reused in future work orders.</div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label required">Scheduled date and time</label>
                                    <input type="datetime-local" name="scheduled_at" value="<?php echo e(old('scheduled_at')); ?>" class="form-control" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Expected finish</label>
                                    <input type="datetime-local" name="expected_finish_at" value="<?php echo e(old('expected_finish_at')); ?>" class="form-control">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Estimated cost</label>
                                    <input type="number" step=".01" min="0" name="estimated_cost" value="<?php echo e(old('estimated_cost', 0)); ?>" class="form-control">
                                </div>

                                <div class="col-12">
                                    <label class="form-label required">Work requested</label>
                                    <textarea name="work_requested" class="form-control" rows="4" required><?php echo e(old('work_requested')); ?></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card">
                        <div class="card-body">
                            <h3 class="card-title">Work-order behavior</h3>
                            <p class="text-muted">Critical work orders and services more than 500 km overdue lock the vehicle from normal operation until the service is completed.</p>
                            <button class="btn btn-primary w-100">Create work order</button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('page-scripts'); ?>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const serviceType = document.querySelector('.js-service-type');
    const panel = document.querySelector('.js-new-service-type-panel');
    const addButton = document.querySelector('.js-add-service-type');

    function refreshServiceTypePanel() {
        panel?.classList.toggle('d-none', serviceType?.value !== '__new');
    }

    addButton?.addEventListener('click', () => {
        serviceType.value = '__new';
        refreshServiceTypePanel();
        panel?.querySelector('input')?.focus();
    });

    serviceType?.addEventListener('change', refreshServiceTypePanel);
    refreshServiceTypePanel();
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.tabler', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\busflow\resources\views\company\owner\maintenance\create.blade.php ENDPATH**/ ?>