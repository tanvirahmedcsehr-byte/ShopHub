@extends('layouts.admin')
@section('title', 'Edit Category')
@section('heading', 'Edit category')
@section('content')
@include('admin.categories._form', ['category' => $category, 'action' => route('admin.categories.update', $category), 'method' => 'PUT'])
@endsection
