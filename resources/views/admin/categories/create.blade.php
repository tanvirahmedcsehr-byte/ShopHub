@extends('layouts.admin')
@section('title', 'Add Category')
@section('heading', 'Add category')
@section('content')
@include('admin.categories._form', ['category' => new \App\Models\Category(), 'action' => route('admin.categories.store'), 'method' => 'POST'])
@endsection
