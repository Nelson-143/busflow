<?php $__env->startSection('title', 'Front Desk'); ?>

<?php $__env->startSection('content'); ?>
<?php ($currency = auth()->user()->tenant?->settings['currency'] ?? 'TZS'); ?>
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">Front desk portal</div>
                <h2 class="page-title">Counter Operations</h2>
                <div class="text-secondary mt-1"><?php echo e(now()->format('M d, Y')); ?> · <?php echo e(auth()->user()->teamProfile?->work_location ?? auth()->user()->tenant->name ?? 'Branch counter'); ?></div>
            </div>
            <div class="col-auto d-print-none">
                <a href="<?php echo e(route('front-desk.waybills.create')); ?>" class="btn btn-primary">New waybill</a>
            </div>
        </div>
    </div>
</div>
<div class="page-body">
    <div class="container-xl">
        <?php echo $__env->make('company.front-desk.partials.flash', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

        <div class="card tf-hero-card mb-3">
            <div class="card-body">
                <div class="row g-3 align-items-center">
                    <div class="col-lg">
                        <div class="subheader">Counter shift</div>
                        <h2 class="mb-1">Receive cargo, collect payment, release arrivals.</h2>
                        <div class="text-secondary">The clerk workflow stays focused on waybills, manifests, pickup verification, and cash control.</div>
                    </div>
                    <div class="col-lg-auto">
                        <div class="btn-list">
                            <a href="<?php echo e(route('front-desk.waybills.create')); ?>" class="btn btn-primary">New waybill</a>
                            <a href="<?php echo e(route('front-desk.pickups.index')); ?>" class="btn">Release cargo</a>
                            <a href="<?php echo e(route('front-desk.search')); ?>" class="btn">Find cargo</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="mb-3">
            <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('counter-cargo-search');

$__html = app('livewire')->mount($__name, $__params, 'lw-2870889301-0', $__slots ?? [], get_defined_vars());

echo $__html;

unset($__html);
unset($__name);
unset($__params);
unset($__split);
if (isset($__slots)) unset($__slots);
?>
        </div>

        <div class="row row-cards">
            <div class="col-sm-6 col-lg-3">
                <a href="<?php echo e(route('front-desk.waybills.index')); ?>" class="card tf-stat-card tf-action-card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div><div class="subheader">Waybills today</div><div class="h1 mb-1"><?php echo e($stats['waybills']); ?></div></div>
                            <span class="tf-icon-box"><svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M9 5h-2a2 2 0 0 0 -2 2v12"/><path d="M15 5h2a2 2 0 0 1 2 2v12"/><path d="M9 3h6v4h-6z"/><path d="M9 14h6"/><path d="M9 18h6"/></svg></span>
                        </div>
                        <div class="text-secondary">Created at counter</div>
                    </div>
                </a>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card tf-stat-card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div><div class="subheader">Collections</div><div class="h1 mb-1"><?php echo e(number_format($stats['collections'])); ?></div></div>
                            <span class="tf-icon-box"><svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M17 8v-3a1 1 0 0 0 -1 -1h-10a2 2 0 0 0 0 4h12a1 1 0 0 1 1 1v3"/><path d="M19 12v5a1 1 0 0 1 -1 1h-12a2 2 0 0 1 -2 -2v-10"/><path d="M16 14h.01"/></svg></span>
                        </div>
                        <div class="text-secondary"><?php echo e($currency); ?> today</div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <a href="<?php echo e(route('front-desk.manifests.index')); ?>" class="card tf-stat-card tf-action-card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div><div class="subheader">Ready cargo</div><div class="h1 mb-1"><?php echo e($stats['ready']); ?></div></div>
                            <span class="tf-icon-box"><svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M3 7h18"/><path d="M5 7l1 12h12l1 -12"/><path d="M9 11h6"/></svg></span>
                        </div>
                        <div class="text-secondary">Awaiting manifest</div>
                    </div>
                </a>
            </div>
            <div class="col-sm-6 col-lg-3">
                <a href="<?php echo e(route('front-desk.unclaimed.index')); ?>" class="card tf-stat-card tf-action-card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div><div class="subheader">Unclaimed</div><div class="h1 mb-1"><?php echo e($stats['unclaimed']); ?></div></div>
                            <span class="tf-icon-box"><svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 8v4l3 3"/><path d="M5.64 5.64a9 9 0 1 0 12.72 0"/><path d="M12 2v3"/></svg></span>
                        </div>
                        <div class="text-secondary">Needs follow up</div>
                    </div>
                </a>
            </div>

            <div class="col-lg-4">
                <div class="row row-cards">
                    <div class="col-12">
                        <a href="<?php echo e(route('front-desk.waybills.create')); ?>" class="card tf-action-card">
                            <div class="card-body d-flex gap-3">
                                <span class="tf-icon-box"><svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 5v14"/><path d="M5 12h14"/></svg></span>
                                <div><div class="h3 mb-1">Create waybill</div><div class="text-secondary">Record sender, receiver, cargo, payment, then print.</div></div>
                            </div>
                        </a>
                    </div>
                    <div class="col-12">
                        <a href="<?php echo e(route('front-desk.pickups.index')); ?>" class="card tf-action-card">
                            <div class="card-body d-flex gap-3">
                                <span class="tf-icon-box"><svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M9 11l3 3l8 -8"/><path d="M20 12v6a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-12a2 2 0 0 1 2 -2h9"/></svg></span>
                                <div><div class="h3 mb-1">Release cargo</div><div class="text-secondary">Verify OTP, ID, receiver name, and capture ePOD.</div></div>
                            </div>
                        </a>
                    </div>
                    <div class="col-12">
                        <a href="<?php echo e(route('front-desk.manifests.index')); ?>" class="card tf-action-card">
                            <div class="card-body d-flex gap-3">
                                <span class="tf-icon-box"><svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M7 7h10v10h-10z"/><path d="M4 4h16v16h-16z"/></svg></span>
                                <div><div class="h3 mb-1">Build manifest</div><div class="text-secondary">Group ready cargo for dispatcher handoff.</div></div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Latest Waybills</h3>
                        <div class="card-actions"><a href="<?php echo e(route('front-desk.waybills.index')); ?>">View all</a></div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-vcenter card-table">
                            <thead><tr><th>Tracking</th><th>Route</th><th>Customer</th><th>Amount</th><th>Status</th><th></th></tr></thead>
                            <tbody>
                                <?php $__empty_1 = true; $__currentLoopData = $recentWaybills; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $waybill): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <tr>
                                        <td><div class="fw-semibold"><?php echo e($waybill->tracking_number); ?></div><div class="text-secondary"><?php echo e($waybill->barcode); ?></div></td>
                                        <td><?php echo e($waybill->origin_location); ?><br><span class="text-secondary"><?php echo e($waybill->destination_location); ?></span></td>
                                        <td><?php echo e($waybill->shipper_name); ?><br><span class="text-secondary"><?php echo e($waybill->consignee_name); ?></span></td>
                                        <td><?php echo e($waybill->currency); ?> <?php echo e(number_format((float) $waybill->amount)); ?></td>
                                        <td><span class="badge bg-<?php echo e($waybill->status_badge); ?>-lt"><?php echo e(str_replace('_', ' ', $waybill->status)); ?></span></td>
                                        <td><a href="<?php echo e(route('front-desk.waybills.show', $waybill)); ?>" class="btn btn-sm">Open</a></td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <tr><td colspan="6" class="text-center text-secondary py-4">No waybills created today.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card mb-3">
                    <div class="card-header"><h3 class="card-title">Payment Mix</h3></div>
                    <div class="list-group list-group-flush">
                        <div class="list-group-item d-flex justify-content-between"><span>Cash</span><strong><?php echo e(number_format($stats['cash'])); ?></strong></div>
                        <div class="list-group-item d-flex justify-content-between"><span>M-Pesa / mobile money</span><strong><?php echo e(number_format($stats['mobile_money'])); ?></strong></div>
                        <div class="list-group-item d-flex justify-content-between"><span>Card</span><strong><?php echo e(number_format($stats['card'])); ?></strong></div>
                        <div class="list-group-item d-flex justify-content-between"><span>Credit account</span><strong><?php echo e(number_format($stats['credit'])); ?></strong></div>
                    </div>
                </div>
                <div class="card">
                    <div class="card-header"><h3 class="card-title">Open Manifests</h3></div>
                    <div class="list-group list-group-flush">
                        <?php $__empty_1 = true; $__currentLoopData = $openManifests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $manifest): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <a class="list-group-item list-group-item-action" href="<?php echo e(route('front-desk.manifests.show', $manifest)); ?>">
                                <div class="fw-semibold"><?php echo e($manifest->manifest_number); ?></div>
                                <div class="text-secondary"><?php echo e($manifest->destination_location); ?> · <?php echo e($manifest->waybills_count); ?> scanned</div>
                            </a>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <div class="list-group-item text-secondary">No open manifests.</div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.tabler', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\busflow\resources\views\company\front-desk\dashboard.blade.php ENDPATH**/ ?>