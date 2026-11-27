@extends('layouts.app')
@section('title', 'Products')

@section('content')
    <h1 class="h3 mb-4">Products</h1>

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