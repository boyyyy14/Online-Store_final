@extends('layouts.app')
@section('title', 'Order #' . $order->id)

@section('content')
<a href="{{ route('admin.orders.index') }}" class="text-decoration-none">&larr; All orders</a>
<h1 class="h3 mt-2">Order #{{ $order->id }}</h1>
<p class="text-muted">
    {{ $order->user->name }} ({{ $order->user->email }}) &middot;
    {{ $order->created_at->format('Y-m-d H:i') }}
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
        <div class="card shadow-sm mb-3"><div class="card-body">
            <h2 class="h6">Ship to</h2>
            <p class="mb-0">{{ $order->shipping_name }}</p>
            <p class="mb-0 text-muted" style="white-space: pre-line">{{ $order->shipping_address }}</p>
        </div></div>
        <div class="card shadow-sm"><div class="card-body">
            <h2 class="h6">Status</h2>
            <form method="POST" action="{{ route('admin.orders.update', $order) }}" class="d-flex gap-2">
                @csrf
                @method('PUT')
                <select name="status" class="form-select form-select-sm">
                    @foreach (\App\Models\Order::STATUSES as $s)
                        <option value="{{ $s }}" @selected($order->status === $s)>{{ ucfirst($s) }}</option>
                    @endforeach
                </select>
                <button class="btn btn-sm btn-primary">Save</button>
            </form>
        </div></div>
    </div>
</div>
@endsection