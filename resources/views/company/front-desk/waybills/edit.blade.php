@extends('layouts.tabler')

@section('title', 'Edit Waybill')

@section('content')
<div class="page-header d-print-none"><div class="container-xl"><div class="row g-2 align-items-center"><div class="col"><div class="page-pretitle">Front desk</div><h2 class="page-title">Edit {{ $waybill->tracking_number }}</h2><div class="text-secondary">Edits are allowed only before dispatch.</div></div></div></div></div>
<div class="page-body"><div class="container-xl">@include('company.front-desk.partials.flash')<form method="POST" action="{{ route('front-desk.waybills.update', $waybill) }}" class="card">@include('company.front-desk.waybills._form')</form></div></div>
@endsection
