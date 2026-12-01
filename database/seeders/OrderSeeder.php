<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $customer = User::where('email', 'customer@example.com')->firstOrFail();

        foreach (range(1, 3) as $i) {
            $order = Order::factory()->for($customer)->create([
                'total' => 0,
                'status' => Order::STATUSES[array_rand(Order::STATUSES)],
            ]);

            $total = 0.0;

            foreach (Product::inRandomOrder()->take(2)->get() as $product) {
                $quantity = random_int(1, 3);
                $order->items()->create([
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'unit_price' => $product->price,
                ]);
                $total += (float) $product->price * $quantity;
            }

            $order->update(['total' => round($total, 2)]);
        }
    }
}