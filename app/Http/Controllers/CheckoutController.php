<?php

namespace App\Http\Controllers;

use App\Models\Analytic;
use App\Models\Cart;
use App\Models\User;
use App\Services\AnalyticsService;
use App\Services\CheckoutService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class CheckoutController extends Controller
{
    public function index(Request $request, AnalyticsService $analytics): Response|RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();
        $cart = Cart::forUser($user)->load('items.product');

        if ($cart->items->isEmpty()) {
            Inertia::flash('toast', ['type' => 'error', 'message' => 'Tu cesta está vacía.']);

            return to_route('products.index');
        }

        $subtotal = $cart->subtotal();

        foreach ($cart->items as $item) {
            $analytics->track(Analytic::KEY_CHECKOUT_STARTED, [
                'quantity' => $item->quantity,
                'line_subtotal' => $item->subtotal(),
                'cart_items' => $cart->items->count(),
                'cart_subtotal' => $subtotal,
            ], $item->product);
        }

        return Inertia::render('checkout/Index', [
            'items' => $cart->items,
            'subtotal' => $subtotal,
            'shippingCost' => CheckoutService::calculateShipping($subtotal),
            'user' => $user->only(['name', 'email']),
        ]);
    }

    public function store(Request $request, CheckoutService $checkout): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        $validated = $request->validate([
            'shipping_name' => ['required', 'string', 'max:120'],
            'shipping_email' => ['required', 'email', 'max:255'],
            'shipping_address' => ['required', 'string', 'max:255'],
            'shipping_city' => ['required', 'string', 'max:120'],
            'shipping_postal_code' => ['required', 'string', 'max:30'],
            'shipping_country' => ['required', 'string', 'max:120'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $order = $checkout->placeOrder($user, $validated);

        Inertia::flash('toast', ['type' => 'success', 'message' => "Pedido {$order->number} recibido."]);

        return to_route('orders.show', $order);
    }
}
