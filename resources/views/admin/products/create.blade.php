@extends('layouts.app')
@section('title', 'New product')

@section('content')
<h1 class="h3 mb-3">New product</h1>
<div class="card shadow-sm"><div class="card-body">
    <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data" novalidate>
        @include('admin.products._form')
        <button class="btn btn-primary">Create</button>
        <a href="{{ route('admin.products.index') }}" class="btn btn-link">Cancel</a>
    </form>
</div></div>
@endsection