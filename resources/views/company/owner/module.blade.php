@extends('layouts.tabler')

@section('title', $title)

@section('content')
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">Company Owner</div>
                <h2 class="page-title">{{ $title }}</h2>
                <div class="text-secondary mt-1">{{ auth()->user()->tenant->name ?? 'TruckFlow' }}</div>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        <div class="card">
            <div class="card-body">
                <h3 class="card-title mb-2">{{ $title }} Module</h3>
                <p class="text-secondary mb-0">
                    This owner-side module is now reserved in the TruckFlow navigation. The next step is to connect it to the existing models, forms, and tables for this workflow.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
