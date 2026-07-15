@extends('layouts.tabler')
@section('title', 'Import Products')

@section('content')
<div class="page-body">
    <div class="container-xl">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">{{ __('Import Products') }}</h3>
                        <div class="card-actions">
                            <x-action.close route="{{ route('products.index') }}" />
                        </div>
                    </div>

                    <div class="card-body">
                        <!-- Supported Formats Alert -->
                        <div class="alert alert-info mb-4">
                            <div class="d-flex">
                                <div>
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M3 12a9 9 0 1 0 18 0a9 9 0 0 0 -18 0" />
                                        <path d="M12 8v4" />
                                        <path d="M12 16h.01" />
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="alert-title">Supported File Formats</h4>
                                    <div class="text-muted">
                                        You can import products using the following file formats:
                                        <strong>.xlsx</strong>, <strong>.xls</strong>, or <strong>.csv</strong>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Template Download Section -->
                        <div class="alert alert-success mb-4">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M12 3v12" />
                                        <path d="M8 11l4 4l4 -4" />
                                        <path d="M8 5H6a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h12a2 2 0 0 0 2 -2V7a2 2 0 0 0 -2 -2h-2" />
                                    </svg>
                                    <strong>Don't have a template?</strong> Download our sample template to get started.
                                </div>
                                <a href="{{ route('products.export.template') }}" class="btn btn-success">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2 -2v-2" />
                                        <path d="M7 11l5 5l5 -5" />
                                        <path d="M12 4l0 12" />
                                    </svg>
                                    Download Template
                                </a>
                            </div>
                        </div>

                        <!-- Import Instructions -->
                        <div class="alert alert-warning mb-4">
                            <h5>📋 Important Instructions:</h5>
                            <ul class="mb-0">
                                <li>File size should not exceed <strong>5MB</strong></li>
                                <li>Required columns: <strong>Product Name</strong>, <strong>Buying Price</strong>, <strong>Selling Price</strong></li>
                                <li>Dates should be in format: <strong>YYYY-MM-DD</strong> (e.g., 2024-12-31)</li>
                                <li>Tax Type can be: <strong>inclusive</strong>, <strong>exclusive</strong>, or <strong>fixed</strong></li>
                                <li>For best results, use the downloaded template</li>
                                <li>Categories, Suppliers, Units, and Locations will be created automatically if they don't exist</li>
                                <li>Products with existing codes or names can be skipped or updated (you'll choose during import)</li>
                            </ul>
                        </div>

                        <!-- File Upload Form -->
                        <form action="{{ route('products.import.preview') }}" method="POST" enctype="multipart/form-data" id="uploadForm">
                            @csrf

                            <div class="mb-3">
                                <label class="form-label required">Select File</label>
                                <input type="file"
                                       id="file"
                                       name="file"
                                       class="form-control @error('file') is-invalid @enderror"
                                       accept=".xlsx,.xls,.csv,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,application/vnd.ms-excel,text/csv"
                                       required>
                                <small class="form-hint">Accepted formats: .xlsx, .xls, .csv (Max: 5MB)</small>
                                @error('file')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="confirmTerms" required>
                                    <label class="form-check-label" for="confirmTerms">
                                        I confirm that my file follows the required format and contains valid data
                                    </label>
                                </div>
                            </div>

                            <div class="card-footer text-end">
                                <button type="submit" class="btn btn-primary" id="previewBtn">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M12 4v16" />
                                        <path d="M8 8l4 -4l4 4" />
                                        <path d="M8 16l4 4l4 -4" />
                                    </svg>
                                    Preview & Continue
                                </button>
                                <a href="{{ route('products.index') }}" class="btn btn-secondary">
                                    {{ __('Cancel') }}
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- File Validation Script -->
<script>
document.getElementById('uploadForm').addEventListener('submit', function(e) {
    const fileInput = document.getElementById('file');
    const file = fileInput.files[0];

    if (!file) {
        e.preventDefault();
        alert('Please select a file to import.');
        return false;
    }

    // Check file size (5MB = 5 * 1024 * 1024 bytes)
    const maxSize = 5 * 1024 * 1024;
    if (file.size > maxSize) {
        e.preventDefault();
        alert('File size exceeds 5MB. Please compress or split your file.');
        return false;
    }

    // Check file extension
    const allowedExtensions = ['xlsx', 'xls', 'csv'];
    const fileExtension = file.name.split('.').pop().toLowerCase();

    if (!allowedExtensions.includes(fileExtension)) {
        e.preventDefault();
        alert('Invalid file format. Please upload .xlsx, .xls, or .csv files only.');
        return false;
    }

    const confirmTerms = document.getElementById('confirmTerms');
    if (!confirmTerms.checked) {
        e.preventDefault();
        alert('Please confirm that your file follows the required format.');
        return false;
    }

    // Show loading state
    const submitBtn = document.getElementById('previewBtn');
    submitBtn.disabled = true;
    submitBtn.innerHTML = `
        <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
        Uploading & Processing...
    `;
});
</script>

<style>
    .alert-icon {
        margin-right: 12px;
    }
    .form-hint {
        font-size: 0.75rem;
        color: #6c757d;
        margin-top: 0.25rem;
    }
</style>
@endsection
