<?php

declare(strict_types=1);

namespace App\Services;

use App\Exceptions\InsufficientStockException;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use DomainException;
use Illuminate\Support\Facades\DB;

class CheckoutService
{
    /**
     * @param array{shipping_name: string, shipping_address: string} $shipping
     * @throws DomainException when the cart is empty or stock is insufficient
     */
    public function placeOrder(User $user, array $shipping, Cart $cart): Order
    {
        $lines = $cart->lines();

        if ($lines->isEmpty()) {
            throw new DomainException('Your cart is empty.');
        }

        // Everything inside succeeds together or is rolled back together.
        $order = DB::transaction(function () use ($user, $shipping, $lines): Order {
            $order = $user->orders()->create([
                'total' => 0,
                'status' => 'pending',
                'shipping_name' => $shipping['shipping_name'],
                'shipping_address' => $shipping['shipping_address'],
            ]);

            $total = 0.0;

            foreach ($lines as $line) {
                $product = $line->product;

                // Atomic: only decrements if enough stock remains (prevents overselling)
                $updated = Product::whereKey($product->id)
                    ->where('stock', '>=', $line->quantity)
                    ->decrement('stock', $line->quantity);

                if ($updated === 0) {
                    throw new InsufficientStockException("Not enough stock for {$product->name}.");
                }

                $order->items()->create([
                    'product_id' => $product->id,
                    'quantity' => $line->quantity,
                    'unit_price' => $product->price,
                ]);

                $total += (float) $product->price * $line->quantity;
            }

            $order->update(['total' => round($total, 2)]);

            return $order;
        });

        $cart->clear();

        return $order;
    }
}