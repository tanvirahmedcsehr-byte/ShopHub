@extends('layouts.admin')
@section('title', 'Edit Product')
@section('heading', 'Edit product')
@section('content')
@include('admin.products._form', ['product' => $product, 'action' => route('admin.products.update', $product), 'method' => 'PUT'])
@endsection
