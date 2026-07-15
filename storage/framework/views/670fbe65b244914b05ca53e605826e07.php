<div>
    <div class="row row-cards">
        <div class="col-xl-7">
            <div class="card mb-3">
                <div class="card-header">
                    <h3 class="card-title">Load this vehicle</h3>
                </div>
                <div class="card-body">
                    <?php if($message): ?>
                        <div class="alert alert-<?php echo e($messageType); ?> mb-3"><?php echo e($message); ?></div>
                    <?php endif; ?>

                    <form wire:submit.prevent="scan" class="mb-3">
                        <label class="form-label">Tracking number or barcode</label>
                        <div class="input-group input-group-lg">
                            <input
                                id="manifest-scan-input"
                                type="text"
                                class="form-control"
                                wire:model.defer="trackingNumber"
                                autocomplete="off"
                                inputmode="text"
                                autofocus
                                placeholder="Scan barcode"
                            >
                            <button class="btn btn-primary" type="submit" wire:loading.attr="disabled">Add to load</button>
                        </div>
                        <div class="form-hint">Barcode scanners work like a keyboard. Keep this field focused and scan continuously.</div>
                    </form>

                    <div class="border rounded p-3">
                        <div class="d-flex justify-content-between align-items-center gap-2">
                            <div>
                                <div class="subheader">Phone camera</div>
                                <div class="text-secondary">Use camera scanning on supported mobile browsers.</div>
                            </div>
                            <button type="button" class="btn btn-outline-primary btn-sm" id="manifest-camera-toggle">Start camera</button>
                        </div>
                        <div id="manifest-camera-wrap" class="mt-3 d-none" wire:ignore>
                            <video id="manifest-camera-video" class="w-100 rounded border" style="max-height: 260px; object-fit: cover;" playsinline muted></video>
                            <div id="manifest-camera-status" class="text-secondary small mt-2">Point the camera at the package barcode.</div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
        <div class="col-xl-5">
            <div class="card h-100">
                <div class="card-header">
                    <h3 class="card-title">Load Summary</h3>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-6">
                            <div class="subheader">Loaded</div>
                            <div class="h1 mb-0"><?php echo e($waybills->count()); ?></div>
                        </div>
                        <div class="col-6">
                            <div class="subheader">Weight</div>
                            <div class="h1 mb-0"><?php echo e(number_format($totalWeight, 2)); ?></div>
                            <div class="text-secondary">kg</div>
                        </div>
                    </div>
                    <div class="mt-3 text-secondary">Target: <?php echo e($manifest->expected_packages ?: 'no fixed quantity'); ?></div>
                    <div class="mt-2 text-secondary">Waiting on this route: <?php echo e($waitingWaybillsCount); ?></div>
                    <?php if($manifest->status === 'closed'): ?>
                        <div class="alert alert-success mt-3 mb-0">This vehicle load is closed. Waiting parcels remain available for the next manifest.</div>
                    <?php else: ?>
                        <div class="alert alert-info mt-3 mb-0">If the vehicle becomes full, close this manifest. Unscanned parcels stay in received status for the next vehicle.</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Loaded on this vehicle</h3>
                    <div class="card-actions">
                        <span class="badge bg-primary-lt"><?php echo e($waybills->count()); ?> scanned</span>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-vcenter card-table">
                        <thead>
                            <tr>
                                <th>Tracking</th>
                                <th>Consignee</th>
                                <th>Weight</th>
                                <th>Status</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $waybills; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $waybill): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <td>
                                        <div class="fw-semibold"><?php echo e($waybill->tracking_number); ?></div>
                                        <div class="text-secondary"><?php echo e($waybill->barcode); ?></div>
                                    </td>
                                    <td><?php echo e($waybill->consignee_name); ?><br><span class="text-secondary"><?php echo e($waybill->destination_location); ?></span></td>
                                    <td><?php echo e(number_format((float) $waybill->weight_kg, 2)); ?> kg</td>
                                    <td><span class="badge bg-<?php echo e($waybill->status_badge); ?>-lt"><?php echo e($waybill->status); ?></span></td>
                                    <td class="text-end">
                                        <a href="<?php echo e(route('front-desk.waybills.print', [$waybill, 'label'])); ?>" target="_blank" class="btn btn-sm">Label</a>
                                        <a href="<?php echo e(route('front-desk.waybills.show', $waybill)); ?>" class="btn btn-sm">Open</a>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="5" class="text-center text-secondary py-4">No parcels scanned yet.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Still waiting for this route</h3>
                    <div class="card-actions">
                        <span class="badge bg-warning-lt"><?php echo e($waitingWaybillsCount); ?> not loaded</span>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-vcenter card-table">
                        <thead>
                            <tr>
                                <th>Tracking</th>
                                <th>Consignee</th>
                                <th>Received</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $waitingWaybills; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $waybill): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <td>
                                        <div class="fw-semibold"><?php echo e($waybill->tracking_number); ?></div>
                                        <div class="text-secondary"><?php echo e($waybill->barcode); ?></div>
                                    </td>
                                    <td><?php echo e($waybill->consignee_name); ?><br><span class="text-secondary"><?php echo e($waybill->package_name); ?></span></td>
                                    <td><?php echo e($waybill->received_at?->format('M d, H:i') ?? $waybill->created_at?->format('M d, H:i')); ?></td>
                                    <td class="text-end">
                                        <?php if(in_array($manifest->status, ['closed', 'dispatched', 'cancelled'], true)): ?>
                                            <span class="badge bg-warning-lt">Next load</span>
                                        <?php else: ?>
                                            <button type="button" class="btn btn-sm" wire:click="loadWaiting('<?php echo e($waybill->id); ?>')">Load now</button>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="4" class="text-center text-secondary py-4">No other received parcels are waiting for this route.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <?php if($waitingWaybillsCount > $waitingWaybills->count()): ?>
                    <div class="card-footer text-secondary">Showing latest <?php echo e($waitingWaybills->count()); ?> of <?php echo e($waitingWaybillsCount); ?> waiting parcels. Use scan for the rest.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>

        <?php
        $__scriptKey = '1514738899-1';
        ob_start();
    ?>
    <script>
        const input = document.getElementById('manifest-scan-input');
        const toggle = document.getElementById('manifest-camera-toggle');
        const wrap = document.getElementById('manifest-camera-wrap');
        const video = document.getElementById('manifest-camera-video');
        const status = document.getElementById('manifest-camera-status');
        let stream = null;
        let detector = null;
        let scanning = false;
        let lastValue = '';
        let lastAt = 0;

        const focusInput = () => setTimeout(() => input?.focus(), 80);
        focusInput();

        Livewire.on('manifest-scan-complete', focusInput);
        Livewire.on('manifest-scan-failed', focusInput);

        async function stopCamera() {
            scanning = false;
            if (stream) {
                stream.getTracks().forEach(track => track.stop());
                stream = null;
            }
            wrap?.classList.add('d-none');
            if (toggle) toggle.textContent = 'Start camera';
        }

        async function startCamera() {
            if (!('BarcodeDetector' in window)) {
                status.textContent = 'Camera barcode scanning is not supported on this browser. Use a scanner gun or type the barcode.';
                wrap?.classList.remove('d-none');
                return;
            }

            detector = new BarcodeDetector({ formats: ['code_128', 'code_39', 'ean_13', 'qr_code'] });
            stream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'environment' }, audio: false });
            video.srcObject = stream;
            await video.play();
            scanning = true;
            wrap?.classList.remove('d-none');
            if (toggle) toggle.textContent = 'Stop camera';
            scanFrame();
        }

        async function scanFrame() {
            if (!scanning || !detector || !video) return;

            try {
                const codes = await detector.detect(video);
                if (codes.length) {
                    const value = codes[0].rawValue || '';
                    const now = Date.now();

                    if (value && (value !== lastValue || now - lastAt > 2500)) {
                        lastValue = value;
                        lastAt = now;
                        status.textContent = 'Scanned ' + value;
                        input.value = value;
                        input.dispatchEvent(new Event('input', { bubbles: true }));
                        $wire.set('trackingNumber', value);
                        $wire.scan();
                    }
                }
            } catch (error) {
                status.textContent = 'Camera scan paused. Try again or use the barcode input.';
            }

            requestAnimationFrame(scanFrame);
        }

        toggle?.addEventListener('click', async () => {
            if (stream) {
                await stopCamera();
                return;
            }

            try {
                await startCamera();
            } catch (error) {
                status.textContent = 'Camera permission was not granted. Use a scanner gun or type the barcode.';
                wrap?.classList.remove('d-none');
            }
        });
    </script>
        <?php
        $__output = ob_get_clean();

        \Livewire\store($this)->push('scripts', $__output, $__scriptKey)
    ?>
</div><?php /**PATH C:\rstoresV1R\busflow\resources\views\livewire\manifest-scanner.blade.php ENDPATH**/ ?>