@extends('layouts.app')
@section('title', 'Products')

@section('content')
    <h1 class="h3 mb-4">Products</h1>
    <form method="GET" action="{{ route('products.index') }}" class="row g-2 mb-4">
        <div class="col-md-5">
            <input type="search" name="q" value="{{ $filters['q'] ?? '' }}"
                   class="form-control" placeholder="Search products...">
        </div>
        <div class="col-md-4">
            <select name="category" class="form-select">
                <option value="">All categories</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}"
                        @selected((int) ($filters['category'] ?? 0) === $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button class="btn btn-primary flex-grow-1">Filter</button>
            <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">Reset</a>
        </div>
    </form>

    <div class="row g-4">
        @forelse ($products as $product)
            <div class="col-12 col-sm-6 col-lg-4">
                <div class="card h-100 shadow-sm">
                    @if ($product->image_path)
                        <img src="{{ asset('storage/' . $product->image_path) }}"
                             class="card-img-top" alt="{{ $product->name }}">
                    @else
                        <div class="bg-secondary-subtle text-center py-5 text-muted">
                            <i class="bi bi-image fs-1"></i>
                        </div>
                    @endif
                    <div class="card-body d-flex flex-column">
                        <span class="badge text-bg-light align-self-start mb-2">
                            {{ $product->category->name }}
                        </span>
                        <h2 class="h5 card-title">{{ $product->name }}</h2>
                        <p class="fw-bold mb-1">${{ number_format((float) $product->price, 2) }}</p>
                        <p class="small mb-3 {{ $product->stock > 0 ? 'text-success' : 'text-danger' }}">
                            {{ $product->stock > 0 ? $product->stock . ' in stock' : 'Out of stock' }}
                        </p>
                        <a href="{{ route('products.show', $product) }}"
                           class="btn btn-outline-primary mt-auto">View details</a>
                        <div class="mt-2">@include('partials.add-to-cart', ['product' => $product])</div>
                    </div>
                </div>
            </div>
        @empty
            <p class="text-muted">No products found.</p>
        @endforelse
    </div>

    <div class="mt-4">
        {{ $products->links() }}
    </div>
@endsection