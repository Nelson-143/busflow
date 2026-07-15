@extends('layouts.tabler')

@section('title', 'Edit Expense')

@section('content')
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">Expenses</div>
                <h2 class="page-title">Edit Expense</h2>
                <div class="text-secondary">{{ $expense->category_label }} · {{ $expense->currency }} {{ number_format((float) $expense->amount, 2) }}</div>
            </div>
            <div class="col-auto">
                <a href="{{ $indexRoute }}" class="btn">Back to expenses</a>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
        @if(isset($errors) && $errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
        @if($expense->status === 'reimbursed')
            <div class="alert alert-warning">This expense has been reimbursed and is read-only. Create an adjustment expense for corrections.</div>
        @endif
        @include('company.finance.expenses._manual_form')
    </div>
</div>
@endsection
