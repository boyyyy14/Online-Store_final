@extends('layouts.app')
@section('title', 'Edit category')

@section('content')
<h1 class="h3 mb-3">Edit category</h1>
<div class="card shadow-sm"><div class="card-body">
    <form method="POST" action="{{ route('admin.categories.update', $category) }}" novalidate>
        @method('PUT')
        @include('admin.categories._form')
        <button class="btn btn-primary">Save changes</button>
        <a href="{{ route('admin.categories.index') }}" class="btn btn-link">Cancel</a>
    </form>
</div></div>
@endsection