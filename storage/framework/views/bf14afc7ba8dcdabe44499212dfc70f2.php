<?php $__env->startSection('title', $driver->name); ?>
<?php $__env->startSection('content'); ?>

<div class="page-header d-print-none">
  <div class="container-xl">
    <div class="row align-items-center">
      <div class="col">
        <div class="page-pretitle">Driver lifecycle</div>
        <h2 class="page-title"><?php echo e($driver->name); ?></h2>
      </div>
      <div class="col-auto">
        <div class="btn-list">
          <a href="<?php echo e(route('owner.drivers.index')); ?>" class="btn">Back</a>
          <a href="<?php echo e(route('owner.drivers.edit',$driver)); ?>" class="btn btn-primary">Edit driver</a>
          <form method="POST" action="<?php echo e(route('owner.drivers.destroy',$driver)); ?>"
                onsubmit="return confirm('Archive this driver? Existing trips and expenses stay linked, but the driver leaves the active roster.')">
            <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
            <button class="btn btn-outline-danger">Archive</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="page-body">
  <div class="container-xl">

    <?php if(session('success')): ?>
      <div class="alert alert-success"><?php echo e(session('success')); ?></div>
    <?php endif; ?>

    <?php if(!$driver->is_ready_for_assignment): ?>
      <div class="alert alert-warning"><strong>Not ready for assignment.</strong> <?php echo e($driver->readiness_reason); ?></div>
    <?php endif; ?>

    
    <div class="row row-cards align-items-start mb-3">
      <div class="col-lg-4">
        <div class="card">
          <div class="card-body text-center">
            <span class="avatar avatar-xl mb-3"
                  style="<?php echo e($driver->passport_photo_url ? "background-image:url('".asset('storage/'.$driver->passport_photo_url)."')" : ''); ?>">
              <?php echo e(!$driver->passport_photo_url ? strtoupper(substr($driver->name,0,2)) : ''); ?>

            </span>
            <h3><?php echo e($driver->name); ?></h3>
            <div class="text-muted"><?php echo e($driver->employee_number); ?></div>
            <div class="mt-3">
              <span class="badge bg-<?php echo e($driver->status_badge); ?>-lt"><?php echo e(ucwords(str_replace('_',' ',$driver->status))); ?></span>
              <span class="badge bg-blue-lt"><?php echo e(ucwords(str_replace('_',' ',$driver->availability_status))); ?></span>
            </div>
          </div>
        </div>

        <div class="card mt-3">
          <div class="card-header"><h3 class="card-title">Vehicle assignment</h3></div>
          <div class="card-body">
            <?php if($driver->currentVehicle?->vehicle): ?>
              <div class="mb-3">
                <div class="text-muted small">Current vehicle</div>
                <a class="h3 text-reset" href="<?php echo e(route('owner.vehicles.show',$driver->currentVehicle->vehicle)); ?>">
                  <?php echo e($driver->currentVehicle->vehicle->registration_number); ?>

                </a>
              </div>
              <form method="POST" action="<?php echo e(route('owner.drivers.unassign-vehicle',$driver)); ?>">
                <?php echo csrf_field(); ?>
                <input name="reason" class="form-control mb-2" placeholder="Reason for unassignment">
                <button class="btn btn-outline-danger w-100">Unassign vehicle</button>
              </form>
            <?php else: ?>
              <form method="POST" action="<?php echo e(route('owner.drivers.assign-vehicle',$driver)); ?>">
                <?php echo csrf_field(); ?>
                <label class="form-label">Available vehicle</label>
                <select name="vehicle_id" class="form-select mb-3" required>
                  <option value="">Select vehicle</option>
                  <?php $__currentLoopData = $vehicles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $vehicle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($vehicle->id); ?>"><?php echo e($vehicle->registration_number); ?> - <?php echo e(ucfirst($vehicle->type)); ?></option>
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <button class="btn btn-primary w-100" <?php if(!$driver->is_ready_for_assignment): echo 'disabled'; endif; ?>>Assign vehicle</button>
              </form>
            <?php endif; ?>
          </div>
        </div>

        <div class="card mt-3">
          <div class="card-header"><h3 class="card-title">Driver app access</h3></div>
          <div class="card-body">
            <div class="mb-2 text-muted"><?php echo e($driver->user?->hasVerifiedEmail() ? 'Email verified' : 'Invite pending'); ?></div>
            <?php if($driver->email): ?>
              <form method="POST" action="<?php echo e(route('owner.drivers.resend-invitation',$driver)); ?>" class="mb-2">
                <?php echo csrf_field(); ?>
                <button class="btn btn-primary w-100">Resend invitation email</button>
              </form>
            <?php endif; ?>
            <form method="POST" action="<?php echo e(route('owner.drivers.pwa',$driver)); ?>">
              <?php echo csrf_field(); ?>
              <select name="pwa_status" class="form-select mb-3">
                <?php $__currentLoopData = ['not_invited','invited','active','disabled']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $state): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <option value="<?php echo e($state); ?>" <?php if($driver->pwa_status===$state): echo 'selected'; endif; ?>><?php echo e(ucwords(str_replace('_',' ',$state))); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
              </select>
              <button class="btn btn-outline-primary w-100">Update app state</button>
            </form>
          </div>
        </div>
      </div>

      <div class="col-lg-8">
        <div class="row row-cards mb-3">
          <?php $__currentLoopData = [
            ['Completed trips', $performance['completed_trips'], 'blue'],
            ['On-time rate', $performance['on_time_rate'].'%', 'green'],
            ['Fuel efficiency', $performance['fuel_efficiency'].' km/L', 'cyan'],
            ['Fraud flags', $performance['fraud_flags'], 'red'],
          ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$label, $value, $color]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="col-md-3">
              <div class="card">
                <div class="card-body">
                  <div class="subheader"><?php echo e($label); ?></div>
                  <div class="h2 text-<?php echo e($color); ?> mb-0"><?php echo e($value); ?></div>
                </div>
              </div>
            </div>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <div class="card">
          <div class="card-header"><h3 class="card-title">Profile and employment</h3></div>
          <div class="card-body">
            <div class="row g-4">
              <?php $__currentLoopData = [
                'Phone' => $driver->phone,
                'Email' => $driver->email,
                'National ID' => $driver->national_id,
                'Home address' => $driver->home_address,
                'License' => $driver->license_number.' / '.($driver->license_class ?: 'No class'),
                'License expiry' => $driver->license_expiry->format('d M Y'),
                'Employment' => ucwords(str_replace('_',' ',$driver->employment_type)),
                'Hire date' => $driver->hire_date?->format('d M Y'),
                'Daily rate' => number_format($driver->daily_rate,2),
                'Monthly salary' => number_format($driver->monthly_salary,2),
                'Payment method' => ucwords(str_replace('_',' ',$driver->payment_method)),
                'Emergency contact' => $driver->emergency_contact_name ? $driver->emergency_contact_name.' / '.$driver->emergency_contact_phone : null,
              ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $label => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="col-md-4">
                  <div class="text-muted small"><?php echo e($label); ?></div>
                  <div class="fw-medium"><?php echo e($value ?: 'Not set'); ?></div>
                </div>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
          </div>
        </div>

        <div class="card mt-3">
          <div class="card-header">
            <div>
              <h3 class="card-title">Optional documents</h3>
              <div class="card-subtitle">Documents support compliance review but are not required to create the driver.</div>
            </div>
          </div>
          <div class="table-responsive">
            <table class="table card-table">
              <thead><tr><th>Document</th><th>Expiry</th><th>Status</th></tr></thead>
              <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $driver->documents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $document): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                  <tr>
                    <td><a href="<?php echo e(asset('storage/'.$document->file_url)); ?>" target="_blank"><?php echo e(ucwords(str_replace('_',' ',$document->type))); ?></a></td>
                    <td><?php echo e($document->expiry_date?->format('d M Y') ?? 'No expiry'); ?></td>
                    <td><?php echo e($document->is_verified ? 'Verified' : 'Uploaded'); ?></td>
                  </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                  <tr><td colspan="3" class="text-center text-muted py-3">No documents uploaded. This does not block the driver profile.</td></tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
          <div class="card-body border-top">
            <form method="POST" enctype="multipart/form-data" action="<?php echo e(route('owner.drivers.documents.store',$driver)); ?>">
              <?php echo csrf_field(); ?>
              <div class="row g-2">
                <div class="col-md-3">
                  <select name="type" class="form-select">
                    <?php $__currentLoopData = ['license','medical_cert','training_cert','police_clearance']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                      <option value="<?php echo e($type); ?>"><?php echo e(ucwords(str_replace('_',' ',$type))); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                  </select>
                </div>
                <div class="col-md-4"><input type="file" name="document" class="form-control" accept=".pdf,image/*" required></div>
                <div class="col-md-3"><input type="date" name="expiry_date" class="form-control"></div>
                <div class="col-md-2"><button class="btn btn-outline-primary w-100">Upload</button></div>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>

    
    <div class="row row-cards align-items-start mb-3">
      <div class="col-lg-8">
        <div class="card">
          <div class="card-header"><h3 class="card-title">Assignment history</h3></div>
          <div class="table-responsive">
            <table class="table card-table">
              <thead><tr><th>Vehicle</th><th>Assigned</th><th>Unassigned</th><th>Reason</th></tr></thead>
              <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $driver->vehicleAssignments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $assignment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                  <tr>
                    <td><?php echo e($assignment->vehicle->registration_number); ?></td>
                    <td><?php echo e($assignment->assigned_at->format('d M Y H:i')); ?></td>
                    <td><?php echo e($assignment->unassigned_at?->format('d M Y H:i') ?? 'Current'); ?></td>
                    <td><?php echo e($assignment->unassigned_reason ?: 'Not set'); ?></td>
                  </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                  <tr><td colspan="4" class="text-center text-muted py-3">No assignment history.</td></tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <div class="col-lg-4">
        <div class="card">
          <div class="card-header"><h3 class="card-title">Change roster status</h3></div>
          <div class="card-body">
            <form method="POST" action="<?php echo e(route('owner.drivers.status',$driver)); ?>">
              <?php echo csrf_field(); ?>
              <label class="form-label">Status</label>
              <select name="status" class="form-select mb-3">
                <?php $__currentLoopData = ['active','suspended','on_leave','terminated']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <option value="<?php echo e($status); ?>" <?php if($driver->status===$status): echo 'selected'; endif; ?>><?php echo e(ucwords(str_replace('_',' ',$status))); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
              </select>
              <label class="form-label">Effective until</label>
              <input type="datetime-local" name="suspended_until" class="form-control mb-3">
              <label class="form-label">Reason</label>
              <textarea name="reason" class="form-control mb-3" rows="3"></textarea>
              <label class="form-check mb-3">
                <input type="checkbox" name="disable_pwa" value="1" class="form-check-input">
                <span class="form-check-label">Disable driver app access</span>
              </label>
              <button class="btn btn-outline-danger w-100">Update status</button>
            </form>
          </div>
        </div>
      </div>
    </div>

    
    <div class="row row-cards">
      <div class="col-12">
        <div class="card">
          <div class="card-header"><h3 class="card-title">Status history</h3></div>
          <div class="table-responsive">
            <table class="table card-table">
              <thead><tr><th>Date</th><th>Change</th><th>Effective until</th><th>Reason</th></tr></thead>
              <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $driver->statusEvents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $event): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                  <tr>
                    <td><?php echo e($event->created_at->format('d M Y H:i')); ?></td>
                    <td><?php echo e(ucwords(str_replace('_',' ',$event->from_status ?? 'new'))); ?> to <?php echo e(ucwords(str_replace('_',' ',$event->to_status))); ?></td>
                    <td><?php echo e($event->effective_until?->format('d M Y H:i') ?? 'Not set'); ?></td>
                    <td><?php echo e($event->reason ?: 'Not set'); ?></td>
                  </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                  <tr><td colspan="4" class="text-center text-muted py-3">No status changes recorded.</td></tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

  </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.tabler', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\busflow\resources\views\company\owner\drivers\show.blade.php ENDPATH**/ ?>