<?php $__env->startSection('title', 'Quotations'); ?>

<?php $__env->startSection('content'); ?>
<?php
    $statusTone = fn (?string $status) => match($status) {
        'accepted' => 'success',
        'rejected' => 'danger',
        'quoted', 'pending' => 'warning',
        default => 'secondary',
    };
?>

<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">Finance</div>
                <div class="d-flex align-items-center gap-2">
                    <h2 class="page-title mb-0">Quotations</h2>
                    <span class="badge bg-secondary-lt"><?php echo e($quotations->total()); ?></span>
                </div>
                <div class="text-secondary">Quotes and proforma invoices prepared from enterprise bookings.</div>
            </div>
            <div class="col-auto">
                <a href="<?php echo e(route('dispatcher.shipments.create')); ?>" class="btn btn-primary">Add quote</a>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        <?php echo $__env->make('company.finance.partials.flash', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

        <div class="row row-cards mb-3">
            <div class="col-sm-6 col-lg-3"><div class="card card-sm"><div class="card-body"><div class="subheader">Quoted</div><div class="h2 mb-0"><?php echo e(number_format($stats['total'])); ?></div></div></div></div>
            <div class="col-sm-6 col-lg-3"><div class="card card-sm"><div class="card-body"><div class="subheader">Pending acceptance</div><div class="h2 mb-0 text-warning"><?php echo e(number_format($stats['pending'])); ?></div></div></div></div>
            <div class="col-sm-6 col-lg-3"><div class="card card-sm"><div class="card-body"><div class="subheader">Accepted</div><div class="h2 mb-0 text-success"><?php echo e(number_format($stats['accepted'])); ?></div></div></div></div>
            <div class="col-sm-6 col-lg-3"><div class="card card-sm"><div class="card-body"><div class="subheader">Converted to invoice</div><div class="h2 mb-0 text-primary"><?php echo e(number_format($stats['converted'])); ?></div></div></div></div>
        </div>

        <form method="GET" class="card mb-3">
            <div class="card-body row g-2 align-items-end">
                <div class="col-md-5">
                    <label class="form-label">Search</label>
                    <input name="search" value="<?php echo e(request('search')); ?>" class="form-control" placeholder="Order number or customer">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="">All statuses</option>
                        <?php $__currentLoopData = ['pending', 'quoted', 'accepted', 'rejected']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($status); ?>" <?php if(request('status') === $status): echo 'selected'; endif; ?>><?php echo e(ucfirst($status)); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="col-md-auto"><button class="btn">Filter</button></div>
            </div>
        </form>

        <div class="card">
            <div class="table-responsive">
                <table class="table table-vcenter card-table">
                    <thead>
                        <tr>
                            <th>Quotation</th>
                            <th>Customer</th>
                            <th>Route</th>
                            <th class="text-end">Amount</th>
                            <th>Status</th>
                            <th>Invoice</th>
                            <th class="w-1">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $quotations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $quote): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <?php ($invoice = $quote->invoices->sortByDesc('created_at')->first()); ?>
                            <tr>
                                <td>
                                    <div class="fw-semibold"><?php echo e($quote->order_number); ?></div>
                                    <div class="text-secondary small">Sent <?php echo e($quote->quote_sent_at?->format('d M Y') ?? 'Not sent'); ?></div>
                                    <?php if($quote->quote_expires_at): ?>
                                        <div class="text-secondary small">Expires <?php echo e($quote->quote_expires_at->format('d M Y')); ?></div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="fw-semibold"><?php echo e($quote->customer?->name ?? 'Customer removed'); ?></div>
                                    <div class="text-secondary small"><?php echo e($quote->customer?->phone ?: $quote->customer?->email); ?></div>
                                </td>
                                <td>
                                    <div><?php echo e($quote->origin_location); ?></div>
                                    <div class="text-secondary">to <?php echo e($quote->destination_location); ?></div>
                                </td>
                                <td class="text-end">
                                    <div class="fw-semibold"><?php echo e($quote->currency); ?> <?php echo e(number_format((float) ($quote->quoted_amount ?? $quote->final_amount), 2)); ?></div>
                                    <?php if($quote->quote_breakdown): ?>
                                        <div class="text-secondary small">Tax <?php echo e(number_format((float) ($quote->quote_breakdown['tax_amount'] ?? 0), 2)); ?></div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge bg-<?php echo e($statusTone($quote->quote_status)); ?>-lt"><?php echo e(ucwords(str_replace('_', ' ', $quote->quote_status ?? 'draft'))); ?></span>
                                    <?php if($quote->quote_accepted_at): ?>
                                        <div class="text-secondary small"><?php echo e($quote->quote_accepted_at->format('d M Y H:i')); ?></div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if($invoice): ?>
                                        <a href="<?php echo e(route('finance.invoices.show', $invoice)); ?>" class="fw-semibold"><?php echo e($invoice->invoice_number); ?></a>
                                        <div><span class="badge bg-<?php echo e($invoice->status_badge); ?>-lt"><?php echo e(ucwords(str_replace('_', ' ', $invoice->status))); ?></span></div>
                                    <?php elseif($quote->quote_status === 'accepted'): ?>
                                        <span class="badge bg-orange-lt">Ready to invoice</span>
                                    <?php else: ?>
                                        <span class="text-secondary">Not converted</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="btn-list flex-nowrap">
                                        <a class="btn btn-sm" href="<?php echo e(route('dispatcher.shipments.show', $quote)); ?>">Booking</a>
                                        <a class="btn btn-sm" target="_blank" href="<?php echo e(route('finance.quotations.print', [$quote, 'quotation'])); ?>">Quote</a>
                                        <a class="btn btn-sm" target="_blank" href="<?php echo e(route('finance.quotations.print', [$quote, 'proforma'])); ?>">Proforma</a>
                                        <?php if(!$invoice && $quote->quote_status === 'accepted'): ?>
                                            <a class="btn btn-sm btn-primary" href="<?php echo e(route('finance.invoices.create', ['shipment_order_id' => $quote->id])); ?>">Invoice</a>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="7" class="text-center text-secondary py-5">
                                    No quotations yet. Start from a B2B booking and add pricing there.
                                    <div class="mt-3"><a href="<?php echo e(route('dispatcher.shipments.create')); ?>" class="btn btn-primary btn-sm">Create booking / quote</a></div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <div class="card-footer"><?php echo e($quotations->links()); ?></div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.tabler', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\busflow\resources\views\company\finance\quotations\index.blade.php ENDPATH**/ ?>