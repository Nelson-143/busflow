@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif
@if(isset($errors) && $errors->any())
    <div class="alert alert-danger">
        <div class="fw-semibold">Please check the form.</div>
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
