@extends('layouts.app')
@section('title', 'Admin')

@section('content')
<h1 class="h3 mb-3">Admin dashboard</h1>
<div class="list-group">
    <a href="{{ route('admin.products.index') }}" class="list-group-item list-group-item-action">
        <i class="bi bi-box-seam"></i> Manage products
    </a>
    <a href="{{ route('admin.categories.index') }}" class="list-group-item list-group-item-action">
        <i class="bi bi-tags"></i> Manage categories
    </a>
    <a href="{{ route('admin.orders.index') }}" class="list-group-item list-group-item-action">
        <i class="bi bi-receipt"></i> View orders
    </a>
</div>
@endsection