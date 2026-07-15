@extends('layouts.tabler')
@section('title', 'Add Vehicle')
@section('content')
    @include('company.owner.vehicles._form', ['vehicle' => null])
@endsection
