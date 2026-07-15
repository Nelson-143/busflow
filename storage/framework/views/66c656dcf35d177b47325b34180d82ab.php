<?php $__env->startSection('title', 'Import Preview - Products'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-body">
    <div class="container-xl">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Import Products - Column Mapping</h3>
                <div class="card-actions">
                    <a href="<?php echo e(route('products.import')); ?>" class="btn btn-secondary">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M9 11l-4 4l4 4m-4 -4h11a4 4 0 0 0 0 -8h-1" />
                        </svg>
                        Back
                    </a> 
                </div>
            </div>
            <div class="card-body">
                <form action="<?php echo e(route('products.import.store')); ?>" method="POST" id="importForm">
                    <?php echo csrf_field(); ?>

                    <div class="alert alert-info">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M3 12a9 9 0 1 0 18 0a9 9 0 0 0 -18 0" />
                            <path d="M12 9h.01" />
                            <path d="M11 12h1v4h1" />
                        </svg>
                        Map your Excel/CSV columns to the corresponding product fields. Fields marked with <span class="text-danger">*</span> are required.
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h4 class="card-title">Column Mapping</h4>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr>
                                                    <th>System Field</th>
                                                    <th>CSV/Excel Column</th>
                                                    <th>Required</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php $__currentLoopData = $availableColumns; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $field => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <tr>
                                                    <td>
                                                        <strong><?php echo e($label); ?></strong>
                                                        <?php if(in_array($field, ['name', 'buying_price', 'selling_price'])): ?>
                                                            <span class="text-danger">*</span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td>
                                                        <select name="mappings[<?php echo e($field); ?>]" class="form-select form-select-sm">
                                                            <option value="">-- Skip Column --</option>
                                                            <?php $__currentLoopData = $headers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $header): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                <option value="<?php echo e($header); ?>"
                                                                    <?php if(strtolower($header) == str_replace('_', ' ', $field) ||
                                                                       strtolower($header) == $field ||
                                                                       ($field == 'name' && strtolower($header) == 'product name') ||
                                                                       ($field == 'code' && strtolower($header) == 'product code')): ?>
                                                                        selected
                                                                    <?php endif; ?>>
                                                                    <?php echo e($header); ?>

                                                                </option>
                                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                        </select>
                                                    </td>
                                                    <td class="text-center">
                                                        <?php if(in_array($field, ['name', 'buying_price', 'selling_price'])): ?>
                                                            <span class="badge bg-danger">Required</span>
                                                        <?php else: ?>
                                                            <span class="badge bg-secondary">Optional</span>
                                                        <?php endif; ?>
                                                    </td>
                                                </tr>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h4 class="card-title">Import Options</h4>
                                </div>
                                <div class="card-body">
                                    <div class="mb-3">
                                        <label class="form-label">Duplicate Handling</label>
                                        <select name="update_existing" class="form-select">
                                            <option value="skip">Skip existing products</option>
                                            <option value="update">Update existing products</option>
                                        </select>
                                        <small class="form-text text-muted">
                                            Choose how to handle products that already exist in the system (matched by name or code).
                                        </small>
                                    </div>

                                    <div class="alert alert-warning">
                                        <h5>Important Notes:</h5>
                                        <ul class="mb-0">
                                            <li>Products will be imported under your current account</li>
                                            <li>Categories, Suppliers, Units, and Locations will be created automatically if they don't exist</li>
                                            <li>Date format should be YYYY-MM-DD or Excel serial date</li>
                                            <li>Tax Type can be: inclusive, exclusive, or fixed</li>
                                            <li>Price fields should be numeric values</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            <div class="card mt-3">
                                <div class="card-header">
                                    <h4 class="card-title">Data Preview (First 10 rows)</h4>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
                                        <table class="table table-sm table-bordered">
                                            <thead class="sticky-top bg-white">
                                                <tr>
                                                    <?php $__currentLoopData = $headers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $header): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                        <th><?php echo e($header); ?></th>
                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php $__currentLoopData = $sampleData; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <tr>
                                                    <?php $__currentLoopData = $row; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cell): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                        <td><?php echo e(Str::limit($cell, 30)); ?></td>
                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                </tr>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer text-end mt-3">
                        <button type="submit" class="btn btn-primary" id="importBtn">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2 -2v-2" />
                                <path d="M7 11l5 5l5 -5" />
                                <path d="M12 4l0 12" />
                            </svg>
                            Start Import
                        </button>
                        <a href="<?php echo e(route('products.import')); ?>" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    .sticky-top {
        position: sticky;
        top: 0;
        z-index: 10;
        background-color: white;
    }
</style>

<script>
document.getElementById('importForm').addEventListener('submit', function(e) {
    const requiredFields = ['name', 'buying_price', 'selling_price'];
    let missingFields = [];

    requiredFields.forEach(function(field) {
        const select = document.querySelector(`select[name="mappings[${field}]"]`);
        if (select && !select.value) {
            missingFields.push(field);
        }
    });

    if (missingFields.length > 0) {
        e.preventDefault();
        alert('Please map the following required fields: ' + missingFields.join(', '));
    }
});
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.tabler', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\busflow\resources\views\products\import-preview.blade.php ENDPATH**/ ?>