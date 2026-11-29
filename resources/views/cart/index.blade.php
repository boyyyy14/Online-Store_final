@extends('layouts.app')
@section('title', 'Your cart')

@section('content')
<h1 class="h3 mb-4">Your cart</h1>

@if ($lines->isEmpty())
    <div class="alert alert-info">
        Your cart is empty. <a href="{{ route('products.index') }}">Browse products</a>
    </div>
@else
    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Product</th><th class="text-end">Price</th>
                        <th style="width: 220px">Quantity</th>
                        <th class="text-end">Subtotal</th><th></th>
                    </tr>
                </thead>
                <tbody>
                @foreach ($lines as $line)
                    <tr>
                        <td>
                            <a href="{{ route('products.show', $line->product) }}" class="text-decoration-none">
                                {{ $line->product->name }}
                            </a>
                        </td>
                        <td class="text-end">${{ number_format((float) $line->product->price, 2) }}</td>
                        <td>
                            <form method="POST" action="{{ route('cart.update', $line->product) }}"
                                  class="d-flex gap-2">
                                @csrf
                                @method('PATCH')
                                <input type="number" name="quantity" value="{{ $line->quantity }}"
                                       min="0" max="99" class="form-control form-control-sm"
                                       aria-label="Quantity">
                                <button class="btn btn-sm btn-outline-secondary">Update</button>
                            </form>
                        </td>
                        <td class="text-end">${{ number_format($line->subtotal, 2) }}</td>
                        <td class="text-end">
                            <form method="POST" action="{{ route('cart.remove', $line->product) }}">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" aria-label="Remove">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="3" class="text-end">Total</th>
                        <th class="text-end">${{ number_format($total, 2) }}</th>
                        <th></th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <div class="text-end mt-3">
        <a href="{{ route('products.index') }}" class="btn btn-link">Continue shopping</a>
        <a href="#" class="btn btn-success disabled" aria-disabled="true">Proceed to checkout</a>
    </div>
@endif
@endsection