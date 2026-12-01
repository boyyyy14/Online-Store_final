@extends('layouts.app')
@section('title', 'My orders')

@section('content')
<h1 class="h3 mb-4">My orders</h1>

@if ($orders->isEmpty())
    <div class="alert alert-info">You have no orders yet.</div>
@else
    <div class="card shadow-sm"><div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr><th>Order</th><th>Date</th><th>Items</th><th>Status</th>
                    <th class="text-end">Total</th><th></th></tr>
            </thead>
            <tbody>
            @foreach ($orders as $order)
                <tr>
                    <td>#{{ $order->id }}</td>
                    <td>{{ $order->created_at->format('Y-m-d H:i') }}</td>
                    <td>{{ $order->items_count }}</td>
                    <td>@include('partials.order-status', ['status' => $order->status])</td>
                    <td class="text-end">${{ number_format((float) $order->total, 2) }}</td>
                    <td class="text-end">
                        <a href="{{ route('orders.show', $order) }}" class="btn btn-sm btn-outline-primary">View</a>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div></div>
    <div class="mt-3">{{ $orders->links() }}</div>
@endif
@endsection