@extends('layouts.app')
@section('title', 'Checkout')

@section('content')
<h1 class="h3 mb-4">Checkout</h1>
<div class="row g-4">
    <div class="col-lg-7">
        <div class="card shadow-sm"><div class="card-body">
            <form method="POST" action="{{ route('checkout.store') }}" novalidate>
                @csrf
                <div class="mb-3">
                    <label class="form-label" for="shipping_name">Full name</label>
                    <input id="shipping_name" name="shipping_name"
                           value="{{ old('shipping_name', auth()->user()->name) }}"
                           class="form-control @error('shipping_name') is-invalid @enderror" required>
                    @error('shipping_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label" for="shipping_address">Shipping address</label>
                    <textarea id="shipping_address" name="shipping_address" rows="3"
                              class="form-control @error('shipping_address') is-invalid @enderror"
                              required>{{ old('shipping_address') }}</textarea>
                    @error('shipping_address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <button class="btn btn-success">Place order</button>
                <a href="{{ route('cart.index') }}" class="btn btn-link">Back to cart</a>
            </form>
        </div></div>
    </div>
    <div class="col-lg-5">
        <div class="card shadow-sm"><div class="card-body">
            <h2 class="h5">Order summary</h2>
            <ul class="list-group list-group-flush">
                @foreach ($lines as $line)
                    <li class="list-group-item d-flex justify-content-between px-0">
                        <span>{{ $line->product->name }} &times; {{ $line->quantity }}</span>
                        <span>${{ number_format($line->subtotal, 2) }}</span>
                    </li>
                @endforeach
                <li class="list-group-item d-flex justify-content-between px-0 fw-bold">
                    <span>Total</span><span>${{ number_format($total, 2) }}</span>
                </li>
            </ul>
        </div></div>
    </div>
</div>
@endsection