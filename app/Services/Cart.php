<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Collection;

class Cart
{
    private const KEY = 'cart';

    public function raw(): array
    {
        return session(self::KEY, []);
    }

    public function add(Product $product, int $quantity = 1): int
    {
        return $this->set($product, ($this->raw()[$product->id] ?? 0) + $quantity);
    }

    public function set(Product $product, int $quantity): int
    {
        $cart = $this->raw();
        $quantity = min($quantity, $product->stock);

        if ($quantity <= 0) {
            unset($cart[$product->id]);
            $quantity = 0;
        } else {
            $cart[$product->id] = $quantity;
        }

        session([self::KEY => $cart]);

        return $quantity;
    }

    public function remove(Product $product): void
    {
        $this->set($product, 0);
    }

    public function clear(): void
    {
        session()->forget(self::KEY);
    }

    public function count(): int
    {
        return array_sum($this->raw());
    }

    public function lines(): Collection
    {
        $raw = $this->raw();

        if ($raw === []) {
            return collect();
        }

        $products = Product::whereIn('id', array_keys($raw))->get()->keyBy('id');

        return collect($raw)
            ->filter(fn (int $qty, int $id): bool => $products->has($id))
            ->map(fn (int $qty, int $id): object => (object) [
                'product' => $products[$id],
                'quantity' => $qty,
                'subtotal' => round((float) $products[$id]->price * $qty, 2),
            ])
            ->values();
    }
}