@extends('layouts.tabler')

@section('title')
    {{ __('Add Team Member') }}
@endsection

@section('content')
<div class="container">
    <div class="page-header">
        <h2 class="page-title">{{ __('Add Team Member') }}</h2>
    </div>

    <div class="card">
        <div class="card-body">
            <!-- General error -->
            <div class="alert alert-danger d-none mb-3" id="form_error"></div>

            <form id="createForm">
                @csrf

                <!-- Name -->
                <div class="mb-3">
                    <label class="form-label" for="name">{{ __('Name') }} <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="name" id="name" placeholder="{{ __('Enter full name') }}" required>
                    <div class="text-danger small mt-1 d-none" id="name_error"></div>
                </div>

                <!-- Email -->
                <div class="mb-3">
                    <label class="form-label" for="email">{{ __('Email') }} <span class="text-danger">*</span></label>
                    <input type="email" class="form-control" name="email" id="email" placeholder="{{ __('Enter email address') }}" required>
                    <div class="text-danger small mt-1 d-none" id="email_error"></div>
                </div>

                <!-- Role -->
                <div class="mb-4">
                    <label class="form-label" for="role">{{ __('Role') }} <span class="text-danger">*</span></label>
                    <select class="form-select" name="role" id="role" required>
                        <option value="" disabled selected>{{ __('Select a role') }}</option>
                        @foreach($roles as $role)
                            <option value="{{ $role->name }}">{{ ucfirst($role->name) }}</option>
                        @endforeach
                    </select>
                    <div class="text-danger small mt-1 d-none" id="role_error"></div>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('admin.team.index') }}" class="btn btn-secondary">{{ __('Cancel') }}</a>
                    <button type="submit" class="btn btn-primary" id="submitButton">
                        <span class="spinner-border spinner-border-sm d-none me-1" id="spinner"></span>
                        <span id="submitText">{{ __('Create User') }}</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('page-scripts')
<script>
    // Clear & show helpers
    function clearErrors() {
        document.querySelectorAll('#createForm .text-danger').forEach(el => el.classList.add('d-none'));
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

    document.getElementById('createForm').addEventListener('submit', function (e) {
        e.preventDefault();
        clearErrors();

        const submitBtn = document.getElementById('submitButton');
        const spinner = document.getElementById('spinner');
        const submitText = document.getElementById('submitText');

        submitBtn.disabled = true;
        spinner.classList.remove('d-none');
        submitText.textContent = '{{ __("Creating...") }}';

        fetch('{{ route("admin.team.storeOrUpdate") }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'X-Requested-With': 'XMLHttpRequest',
            },
            body: new FormData(this),
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                window.location.href = '{{ route("admin.team.index") }}';
            }
        })
        .catch(error => {
            if (error.response) {
                error.response.json().then(data => {
                    if (error.response.status === 422) {
                        showFieldErrors(data.errors);
                        const ge = document.getElementById('form_error');
                        ge.textContent = '{{ __("Please fix the errors below and try again.") }}';
                        ge.classList.remove('d-none');
                    } else if (data.message) {
                        alert(data.message);
                    }
                });
            }
        })
        .finally(() => {
            submitBtn.disabled = false;
            spinner.classList.add('d-none');
            submitText.textContent = '{{ __("Create User") }}';
        });
    });
</script>
@endpush

@endsection
