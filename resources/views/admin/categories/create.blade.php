@extends('layouts.app')
@section('title', 'New category')

@section('content')
<h1 class="h3 mb-3">New category</h1>
<div class="card shadow-sm"><div class="card-body">
    <form method="POST" action="{{ route('admin.categories.store') }}" novalidate>
        @include('admin.categories._form')
        <button class="btn btn-primary">Create</button>
        <a href="{{ route('admin.categories.index') }}" class="btn btn-link">Cancel</a>
    </form>
</div></div>
@endsection