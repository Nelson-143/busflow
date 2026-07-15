@extends('layouts.tabler')
@section('title', 'Edit Customer')
@section('content') @include('company.owner.customers._form', ['customer'=>$customer]) @endsection
