<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Services\Cart;
use App\Services\CheckoutService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function create(Cart $cart): View|RedirectResponse
    {
        $lines = $cart->lines();

        if ($lines->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        return view('checkout.create', [
            'lines' => $lines,
            'total' => round($lines->sum('subtotal'), 2),
        ]);
    }

    public function store(Request $request, Cart $cart, CheckoutService $checkout): RedirectResponse
    {
        $data = $request->validate([
            'shipping_name' => ['required', 'string', 'max:255'],
            'shipping_address' => ['required', 'string', 'max:1000'],
        ]);

        try {
            $order = $checkout->placeOrder($request->user(), $data, $cart);
        } catch (DomainException $e) {
            return redirect()->route('cart.index')->with('error', $e->getMessage());
        }

        return redirect()->route('orders.show', $order)->with('success', 'Order placed. Thank you!');
    }
}