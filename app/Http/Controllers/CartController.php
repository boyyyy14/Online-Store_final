<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\Cart;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(Cart $cart): View
    {
        $lines = $cart->lines();

        return view('cart.index', [
            'lines' => $lines,
            'total' => round($lines->sum('subtotal'), 2),
        ]);
    }

    public function store(Request $request, Product $product, Cart $cart): RedirectResponse
    {
        $data = $request->validate([
            'quantity' => ['nullable', 'integer', 'min:1', 'max:99'],
        ]);

        if ($product->stock < 1) {
            return back()->with('error', 'This product is out of stock.');
        }

        $cart->add($product, (int) ($data['quantity'] ?? 1));

        return back()->with('success', "{$product->name} added to cart.");
    }

    public function update(Request $request, Product $product, Cart $cart): RedirectResponse
    {
        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:0', 'max:99'],
        ]);

        $requested = (int) $data['quantity'];
        $actual = $cart->set($product, $requested);

        if ($requested > $actual) {
            return back()->with('error', "Only {$product->stock} of {$product->name} in stock.");
        }

        return back()->with('success', 'Cart updated.');
    }

    public function destroy(Product $product, Cart $cart): RedirectResponse
    {
        $cart->remove($product);

        return back()->with('success', 'Item removed.');
    }
}