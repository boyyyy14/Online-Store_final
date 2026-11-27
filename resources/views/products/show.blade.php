@extends('layouts.app')
@section('title', $product->name)

@section('content')
    <a href="{{ route('products.index') }}" class="text-decoration-none">&larr; Back to products</a>

    <div class="card shadow-sm mt-3">
        <div class="row g-0">
            <div class="col-md-5">
                @if ($product->image_path)
                    <img src="{{ asset('storage/' . $product->image_path) }}"
                         class="img-fluid rounded-start" alt="{{ $product->name }}">
                @else
                    <div class="bg-secondary-subtle text-center py-5 text-muted h-100">
                        <i class="bi bi-image display-1"></i>
                    </div>
                @endif
            </div>
            <div class="col-md-7">
                <div class="card-body p-4">
                    <span class="badge text-bg-light mb-2">{{ $product->category->name }}</span>
                    <h1 class="h3">{{ $product->name }}</h1>
                    <p class="fs-4 fw-bold">${{ number_format((float) $product->price, 2) }}</p>
                    <p>{{ $product->description }}</p>
                    <p class="{{ $product->stock > 0 ? 'text-success' : 'text-danger' }}">
                        {{ $product->stock > 0 ? $product->stock . ' in stock' : 'Out of stock' }}
                    </p>
                    {{-- Add-to-cart button comes in the cart phase --}}
                </div>
            </div>
        </div>
    </div>
@endsection