<?php $__env->startSection('title', $shipment->order_number); ?>
<?php $__env->startSection('heading', $customer->name); ?>

<?php $__env->startSection('content'); ?>
<div class="container-xl">
    <div class="d-flex align-items-center justify-content-between mb-3"><div><div class="page-pretitle">Shipment</div><h2 class="page-title"><?php echo e($shipment->order_number); ?></h2><div class="text-secondary"><?php echo e($shipment->origin_location); ?> to <?php echo e($shipment->destination_location); ?></div></div><a href="<?php echo e(route('customer.shipments.index')); ?>" class="btn">Back</a></div>
    <div class="row row-cards">
        <div class="col-lg-8">
            <div class="card mb-3"><div class="card-header"><h3 class="card-title">Quote and Movement</h3></div><div class="card-body">
                <div class="row g-3">
                    <div class="col-md-4"><div class="subheader">Quote status</div><span class="badge bg-<?php echo e($shipment->quote_status === 'accepted' ? 'success' : ($shipment->quote_status === 'quoted' ? 'warning' : 'secondary')); ?>-lt"><?php echo e($shipment->quote_status); ?></span></div>
                    <div class="col-md-4"><div class="subheader">Amount</div><div class="h3"><?php echo e($shipment->quoted_amount ? $shipment->currency.' '.number_format((float) $shipment->quoted_amount) : 'Awaiting quote'); ?></div></div>
                    <div class="col-md-4"><div class="subheader">Shipment status</div><?php echo e(str_replace('_', ' ', $shipment->derived_status)); ?></div>
                </div>
                <?php if($shipment->quoted_amount): ?>
                    <div class="table-responsive mt-3">
                        <table class="table table-sm">
                            <tbody>
                                <tr><td>Transportation rate</td><td class="text-end"><?php echo e($shipment->currency); ?> <?php echo e(number_format((float) ($shipment->quote_breakdown['transport_rate'] ?? $shipment->quoted_amount), 2)); ?></td></tr>
                                <?php $__currentLoopData = $shipment->quote_charge_lines; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $charge): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr><td><?php echo e($charge['label']); ?></td><td class="text-end"><?php echo e($shipment->currency); ?> <?php echo e(number_format((float) $charge['amount'], 2)); ?></td></tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
                <?php if(in_array($shipment->quote_status, ['pending', 'quoted'], true) && $shipment->quoted_amount): ?>
                    <form method="POST" action="<?php echo e(route('customer.shipments.accept-quote', $shipment)); ?>" class="mt-4"><?php echo csrf_field(); ?><button class="btn btn-primary">Accept quote</button></form>
                <?php endif; ?>
            </div></div>
            <div class="card"><div class="card-header"><h3 class="card-title">Trip Updates</h3></div><div class="list-group list-group-flush">
                <?php $__empty_1 = true; $__currentLoopData = $shipment->trips; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $trip): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <?php ($tripRegion = in_array($trip->status, ['arrived', 'delivered', 'completed'], true) ? $trip->destination_location : ($trip->status === 'planned' ? $trip->origin_location : 'En route to '.$trip->destination_location)); ?>
                    <div class="list-group-item"><span class="step-dot me-2"></span><strong><?php echo e($trip->trip_number); ?></strong> · <?php echo e($trip->status_label); ?><div class="text-secondary small">Region: <?php echo e($tripRegion); ?></div></div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="list-group-item text-secondary">No trip assigned yet.</div>
                <?php endif; ?>
            </div></div>
        </div>
        <div class="col-lg-4">
            <div class="card mb-3"><div class="card-header"><h3 class="card-title">Documents</h3></div><div class="list-group list-group-flush"><?php $__empty_1 = true; $__currentLoopData = $documents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $document): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><div class="list-group-item"><div class="fw-semibold"><?php echo e($document->file_name); ?></div><div class="text-secondary small"><?php echo e($document->status); ?></div></div><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><div class="list-group-item text-secondary">No uploaded documents.</div><?php endif; ?></div></div>
            <div class="card"><div class="card-header"><h3 class="card-title">Invoices</h3></div><div class="list-group list-group-flush">
                <?php $__empty_1 = true; $__currentLoopData = $shipment->invoices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $invoice): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="list-group-item"><div class="fw-semibold"><?php echo e($invoice->invoice_number); ?></div><div class="text-secondary"><?php echo e($invoice->currency); ?> <?php echo e(number_format((float) $invoice->total_amount)); ?> · <?php echo e($invoice->status); ?></div><a class="btn btn-sm mt-2" target="_blank" href="<?php echo e(route('finance.invoices.print', [$invoice, 'full'])); ?>">Open invoice</a><?php if($invoice->status !== 'paid'): ?><form method="POST" action="<?php echo e(route('customer.payments.store', $invoice)); ?>" class="mt-2"><?php echo csrf_field(); ?><div class="row g-2"><div class="col-6"><input type="number" step="0.01" min="1" name="amount" value="<?php echo e($invoice->balance_due); ?>" class="form-control form-control-sm"></div><div class="col-6"><select name="method" class="form-select form-select-sm"><option value="bank_transfer">Bank</option><option value="mpesa">M-Pesa</option><option value="cash">Cash</option></select></div><div class="col-12"><input name="transaction_reference" class="form-control form-control-sm" placeholder="Reference"></div><div class="col-12"><button class="btn btn-sm w-100">Submit payment proof</button></div></div></form><?php endif; ?></div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="list-group-item text-secondary">No invoice yet.</div>
                <?php endif; ?>
            </div></div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('company.customer.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\busflow\resources\views\company\customer\shipments\show.blade.php ENDPATH**/ ?>