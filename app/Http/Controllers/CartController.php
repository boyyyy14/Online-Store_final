<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\Cart;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\JsonResponse;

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

    public function store(Request $request, Product $product, Cart $cart): RedirectResponse|JsonResponse
    {
        $data = $request->validate([
        'quantity' => ['nullable', 'integer', 'min:1', 'max:99'],
    ]);

        $inStock = $product->stock > 0;

        if ($inStock) {
            $cart->add($product, (int) ($data['quantity'] ?? 1));
        }

        $message = $inStock ? "{$product->name} added to cart." : 'This product is out of stock.';

        if ($request->wantsJson()) {
            return response()->json([
                'ok' => $inStock,
                'message' => $message,
                'count' => $cart->count(),
            ], $inStock ? 200 : 422);
        }

        return back()->with($inStock ? 'success' : 'error', $message);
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