@extends('layouts.admin')
@section('title', 'Add Product')
@section('heading', 'Add product')
@section('content')
@include('admin.products._form', ['product' => new \App\Models\Product(['is_active' => true]), 'action' => route('admin.products.store'), 'method' => 'POST'])
@endsection
