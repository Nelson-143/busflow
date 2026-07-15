@extends('layouts.tabler')
@section('title', 'Edit Team Member')
@section('content') @include('company.owner.team._form', ['member'=>$member]) @endsection
