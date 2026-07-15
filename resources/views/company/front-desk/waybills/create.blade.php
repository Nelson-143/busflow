@extends('layouts.tabler')

@section('title', 'New Waybill')

@section('content')
<div class="page-header d-print-none"><div class="container-xl"><div class="row g-2 align-items-center"><div class="col"><div class="page-pretitle">Front desk</div><h2 class="page-title">Create Waybill</h2></div></div></div></div>
<div class="page-body"><div class="container-xl">@livewire('front-desk-waybill-create')</div></div>
@endsection
