@extends('layouts.app')
@section('title', 'Edit product')

@section('content')
<h1 class="h3 mb-3">Edit product</h1>
<div class="card shadow-sm"><div class="card-body">
    <form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data" novalidate>
        @method('PUT')
        @include('admin.products._form')
        <button class="btn btn-primary">Save changes</button>
        <a href="{{ route('admin.products.index') }}" class="btn btn-link">Cancel</a>
    </form>
</div></div>
@endsection