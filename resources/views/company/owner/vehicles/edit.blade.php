@extends('layouts.tabler')
@section('title', 'Edit Vehicle')
@section('content')
    @include('company.owner.vehicles._form', ['vehicle' => $vehicle])
@endsection
