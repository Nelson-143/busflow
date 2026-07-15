<?php $__env->startSection('title', 'Books'); ?>

<?php $__env->startSection('content'); ?>
<?php
    $enabled = (bool) ($settings['enabled'] ?? false);
    $connected = $enabled && (($settings['oauth_status'] ?? null) === 'connected' || filled($settings['organization_id'] ?? null));
    $isSyncPage = ($mode ?? 'overview') === 'sync';
?>

<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">Accounting add-on</div>
                <h2 class="page-title"><?php echo e($isSyncPage ? 'Books Sync' : 'Books'); ?></h2>
                <div class="text-secondary"><?php echo e($isSyncPage ? 'Push tenant-owned TruckFlow records to Zoho Books.' : 'Keep Zoho Books connected without leaving the TruckFlow workspace.'); ?></div>
            </div>
            <div class="col-auto ms-auto">
                <div class="btn-list">
                    <a href="<?php echo e(route('owner.settings.index')); ?>#tab-integrations" class="btn">Zoho settings</a>
                    <?php if($enabled): ?>
                        <a href="<?php echo e(route('books.zoho.connect')); ?>" class="btn btn-primary"><?php echo e($connected ? 'Reconnect Zoho' : 'Connect Zoho'); ?></a>
                    <?php endif; ?>
                    <a href="<?php echo e($zohoUrl); ?>" target="_blank" class="btn">Open Zoho Books</a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        <?php if(session('success')): ?><div class="alert alert-success"><?php echo e(session('success')); ?></div><?php endif; ?>
        <?php if($errors->any()): ?><div class="alert alert-danger"><?php echo e($errors->first()); ?></div><?php endif; ?>
        <?php if(!$planEnabled): ?>
            <div class="alert alert-warning">Zoho Books is available from Flow Scale and above.</div>
        <?php endif; ?>

        <div class="row row-cards mb-3">
            <div class="col-lg-6">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="subheader">Connection</div>
                        <div class="h2 mb-2">
                            <span class="badge bg-<?php echo e($connected ? 'success' : 'warning'); ?>-lt"><?php echo e($connected ? 'Connected' : 'Setup needed'); ?></span>
                        </div>
                        <div class="text-secondary">
                            <?php echo e($connected ? 'Organization '.($settings['organization_id'] ?? 'connected') : 'Enable Zoho and connect the company account.'); ?>

                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="subheader">Last sync</div>
                        <div class="h2 mb-2"><?php echo e($lastSync ? \Illuminate\Support\Carbon::parse($lastSync)->format('M d, H:i') : 'Never'); ?></div>
                        <div class="text-secondary">Manual sync only in this version.</div>
                    </div>
                </div>
            </div>
        </div>

        <?php if (! ($isSyncPage)): ?>
            <div class="card">
                <div class="card-header">
                    <div>
                        <h3 class="card-title mb-1">Zoho Books</h3>
                        <div class="text-secondary">Open your connected Zoho Books workspace in a separate tab.</div>
                    </div>
                    <div class="card-actions">
                        <a href="<?php echo e(route('books.sync.index')); ?>" class="btn">Books Sync</a>
                        <a href="<?php echo e($zohoUrl); ?>" target="_blank" rel="noopener" class="btn btn-primary">Open Zoho Books</a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row g-3 align-items-center">
                        <div class="col-lg">
                            <div class="subheader">Accounting workspace</div>
                            <div class="h2 mb-2">Zoho Books</div>
                            <div class="text-secondary">TruckFlow keeps operations here, while Zoho Books handles accounting, tax and reconciliation.</div>
                        </div>
                        <div class="col-lg-auto">
                            <a href="<?php echo e($zohoUrl); ?>" target="_blank" rel="noopener" class="btn btn-primary btn-lg">Open Zoho Books</a>
                        </div>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <form method="POST" action="<?php echo e(route('books.sync')); ?>" class="card mb-3" id="syncForm">
                <?php echo csrf_field(); ?>
                <div class="card-body">
                    <div class="row g-3 align-items-center">
                        <div class="col-lg">
                            <h3 class="card-title mb-1">One-button sync</h3>
                            <div class="text-secondary">Prepares waybill invoices, invoices, payments, expenses and purchase orders for Zoho push.</div>
                        </div>
                        <div class="col-lg-auto">
                            <button type="submit" class="btn btn-primary" id="syncBtn" <?php if(!$planEnabled || !$enabled): echo 'disabled'; endif; ?>>Sync to Zoho</button>
                        </div>
                    </div>
                </div>
            </form>

            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Sync queue</h3>
                </div>
                <div class="table-responsive">
                    <table class="table card-table table-vcenter">
                        <thead>
                            <tr>
                                <th>Record type</th>
                                <th class="text-end">Pending</th>
                                <th class="text-end">Ready</th>
                                <th class="text-end">Synced</th>
                                <th class="text-end">Errors</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $syncRows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td class="fw-semibold"><?php echo e($row['label']); ?></td>
                                    <td class="text-end"><?php echo e(number_format($row['pending'])); ?></td>
                                    <td class="text-end"><?php echo e(number_format($row['ready'])); ?></td>
                                    <td class="text-end"><?php echo e(number_format($row['synced'])); ?></td>
                                    <td class="text-end"><?php echo e(number_format($row['errors'])); ?></td>
                                    <td>
                                        <span class="badge bg-<?php echo e($row['available'] ? 'success' : 'secondary'); ?>-lt">
                                            <?php echo e($row['available'] ? 'Available' : 'Migration needed'); ?>

                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>


<div id="sync-overlay" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.92); z-index:9999; flex-direction:column; align-items:center; justify-content:center; gap:20px;">
    <script src="https://cdn.lordicon.com/lordicon.js"></script>
    <lord-icon
        src="https://cdn.lordicon.com/valwmkhs.json"
        trigger="loop"
        state="loop-autorenew"
        colors="primary:#ffffff,secondary:#4ba600"
        style="width:120px;height:120px;">
    </lord-icon>

    <div style="text-align:center;">
        <p style="font-size:20px; font-weight:600; margin:0; color:#ffffff; letter-spacing:0.3px;">Syncing to Zoho</p>
        <p style="font-size:14px; color:#4ba600; margin:6px 0 0; opacity:0.9;">
            Please wait<span class="dots"><span>.</span><span>.</span><span>.</span></span>
        </p>
    </div>

    <div style="width:280px; max-width:80vw; height:4px; background:rgba(255,255,255,0.08); border-radius:99px; overflow:hidden;">
        <div id="sync-progress-bar" style="height:100%; width:0%; background:#4ba600; border-radius:99px; transition:width 0.6s cubic-bezier(0.4, 0, 0.2, 1);"></div>
    </div>

    <p id="sync-step-label" style="font-size:13px; color:rgba(255,255,255,0.6); margin:0; font-weight:400;">Initializing connection...</p>

    <button id="cancel-sync" style="margin-top:10px; background:transparent; border:1px solid rgba(255,255,255,0.15); color:rgba(255,255,255,0.4); padding:6px 20px; border-radius:99px; cursor:pointer; font-size:12px; transition:all 0.3s ease; font-weight:500;">
        Cancel
    </button>
</div>

<style>
    .dots span {
        animation: dotblink 1.4s infinite both;
        color: #4ba600;
        font-size:18px;
    }
    .dots span:nth-child(2) { animation-delay: .2s; }
    .dots span:nth-child(3) { animation-delay: .4s; }
    @keyframes dotblink {
        0%, 80%, 100% { opacity: 0; transform: translateY(0); }
        40% { opacity: 1; transform: translateY(-2px); }
    }
    #cancel-sync:hover {
        background:rgba(255,255,255,0.05);
        border-color:rgba(255,255,255,0.25);
        color:rgba(255,255,255,0.7);
    }
    #sync-overlay {
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('syncForm');
    const btn = document.getElementById('syncBtn');
    const overlay = document.getElementById('sync-overlay');
    const bar = document.getElementById('sync-progress-bar');
    const stepLbl = document.getElementById('sync-step-label');
    const cancelBtn = document.getElementById('cancel-sync');

    if (!form) return;

    form.addEventListener('submit', function (e) {
        e.preventDefault();

        // Disable button and show overlay
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Syncing...';
        overlay.style.display = 'flex';

        // Simulate sync progress
        const steps = [
            { pct: 10, label: 'Connecting to Zoho Books...' },
            { pct: 25, label: 'Preparing waybill invoices...' },
            { pct: 40, label: 'Processing invoices & payments...' },
            { pct: 55, label: 'Syncing expenses...' },
            { pct: 70, label: 'Processing purchase orders...' },
            { pct: 85, label: 'Verifying data integrity...' },
            { pct: 95, label: 'Finalizing sync...' },
            { pct: 100, label: 'Sync complete! Redirecting...' },
        ];

        let i = 0;
        let syncCompleted = false;

        const totalDuration = 45000;
        const interval = setInterval(function () {
            if (i < steps.length) {
                bar.style.width = steps[i].pct + '%';
                stepLbl.textContent = steps[i].label;
                i++;
            } else {
                clearInterval(interval);
                syncCompleted = true;
                setTimeout(() => {
                    form.submit();
                }, 500);
            }
        }, totalDuration / steps.length);

        // Cancel functionality
        const cancelHandler = function () {
            if (syncCompleted) return;
            clearInterval(interval);
            overlay.style.display = 'none';
            btn.disabled = false;
            btn.innerHTML = 'Sync to Zoho';
            stepLbl.textContent = 'Sync cancelled';
            setTimeout(() => {
                stepLbl.textContent = 'Initializing connection...';
                bar.style.width = '0%';
            }, 1500);
            cancelBtn.removeEventListener('click', cancelHandler);
        };

        cancelBtn.addEventListener('click', cancelHandler);

        // Close overlay on escape key
        const escHandler = function (e) {
            if (e.key === 'Escape' && !syncCompleted) {
                cancelHandler();
                document.removeEventListener('keydown', escHandler);
            }
        };
        document.addEventListener('keydown', escHandler);

        // Also handle click on overlay background
        overlay.addEventListener('click', function (e) {
            if (e.target === overlay && !syncCompleted) {
                cancelHandler();
            }
        });
    });
});
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.tabler', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\busflow\resources\views\company\books\index.blade.php ENDPATH**/ ?>