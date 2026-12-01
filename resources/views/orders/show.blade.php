@extends('layouts.app')
@section('title', 'Order #' . $order->id)

@section('content')
<h1 class="h3 mb-1">Order #{{ $order->id }}</h1>
<p class="text-muted">
    Placed {{ $order->created_at->format('Y-m-d H:i') }} &middot;
    @include('partials.order-status', ['status' => $order->status])
</p>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card shadow-sm"><div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr><th>Product</th><th class="text-end">Unit price</th>
                        <th class="text-end">Qty</th><th class="text-end">Subtotal</th></tr>
                </thead>
                <tbody>
                @foreach ($order->items as $item)
                    <tr>
                        <td>{{ $item->product->name }}</td>
                        <td class="text-end">${{ number_format((float) $item->unit_price, 2) }}</td>
                        <td class="text-end">{{ $item->quantity }}</td>
                        <td class="text-end">${{ number_format($item->subtotal, 2) }}</td>
                    </tr>
                @endforeach
                </tbody>
                <tfoot>
                    <tr><th colspan="3" class="text-end">Total</th>
                        <th class="text-end">${{ number_format((float) $order->total, 2) }}</th></tr>
                </tfoot>
            </table>
        </div></div>
    </div>
    <div class="col-lg-4">
        <div class="card shadow-sm"><div class="card-body">
            <h2 class="h6">Ship to</h2>
            <p class="mb-0">{{ $order->shipping_name }}</p>
            <p class="mb-0 text-muted" style="white-space: pre-line">{{ $order->shipping_address }}</p>
        </div></div>
    </div>
</div>
@endsection