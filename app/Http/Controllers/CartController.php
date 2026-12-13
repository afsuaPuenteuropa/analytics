<?php

namespace App\Http\Controllers;

use App\Models\Analytic;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\User;
use App\Services\AnalyticsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class CartController extends Controller
{
    public function index(Request $request, AnalyticsService $analytics): Response
    {
        /** @var User $user */
        $user = $request->user();
        $cart = Cart::forUser($user)->load('items.product.category');

        if ($cart->items->isEmpty()) {
            $analytics->track(Analytic::KEY_CART_VIEWED, ['empty' => true]);
        } else {
            foreach ($cart->items as $item) {
                $analytics->track(Analytic::KEY_CART_VIEWED, [
                    'quantity' => $item->quantity,
                    'unit_price' => (float) $item->unit_price,
                ], $item->product);
            }
        }

        return Inertia::render('cart/Index', [
            'items' => $cart->items,
            'subtotal' => $cart->subtotal(),
            'count' => $cart->itemCount(),
            'suggestions' => Product::query()
                ->active()
                ->whereNotIn('id', $cart->items->pluck('product_id'))
                ->inRandomOrder()
                ->take(3)
                ->get(),
        ]);
    }

    public function store(Request $request, Product $product, AnalyticsService $analytics): RedirectResponse
    {
        abort_unless($product->is_active, 404);

        $validated = $request->validate([
            'quantity' => ['nullable', 'integer', 'min:1', 'max:99'],
        ]);

        $quantity = (int) ($validated['quantity'] ?? 1);

        /** @var User $user */
        $user = $request->user();
        $cart = Cart::forUser($user);

        if (! $product->isInStock()) {
            Inertia::flash('toast', ['type' => 'error', 'message' => 'Este disco está agotado.']);

            return back();
        }

        DB::transaction(function () use ($cart, $product, $quantity, $analytics): void {
            $lockedProduct = Product::query()->lockForUpdate()->findOrFail($product->id);

            if (! $lockedProduct->is_active) {
                abort(404);
            }

            if (! $lockedProduct->isInStock()) {
                throw ValidationException::withMessages([
                    'quantity' => 'No quedan unidades disponibles de este disco.',
                ]);
            }

            $item = $cart->items()->firstOrNew(['product_id' => $lockedProduct->id]);
            $newQuantity = min(($item->quantity ?? 0) + $quantity, $lockedProduct->stock);
            $item->quantity = $newQuantity;
            $item->unit_price = $lockedProduct->price;
            $item->save();

            $analytics->track(Analytic::KEY_CART_ITEM_ADDED, [
                'quantity' => $item->quantity,
                'added' => $quantity,
                'price' => (float) $lockedProduct->price,
            ], $lockedProduct);
        });

        Inertia::flash('toast', ['type' => 'success', 'message' => "{$product->name} añadido a tu cesta."]);

        return back();
    }

    public function update(Request $request, CartItem $cartItem, AnalyticsService $analytics): RedirectResponse
    {
        $this->authorizeItem($request, $cartItem);

        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:99'],
        ]);

        DB::transaction(function () use ($cartItem, $validated, $analytics): void {
            $lockedProduct = Product::query()->lockForUpdate()->findOrFail($cartItem->product_id);
            $previousQuantity = $cartItem->quantity;
            $newQuantity = min((int) $validated['quantity'], max(1, $lockedProduct->stock));

            $cartItem->update([
                'quantity' => $newQuantity,
            ]);

            $analytics->track(Analytic::KEY_CART_QUANTITY_UPDATED, [
                'quantity' => $newQuantity,
                'previous_quantity' => $previousQuantity,
                'price' => (float) $lockedProduct->price,
            ], $lockedProduct);
        });

        return back();
    }

    public function destroy(Request $request, CartItem $cartItem, AnalyticsService $analytics): RedirectResponse
    {
        $this->authorizeItem($request, $cartItem);

        $product = $cartItem->product;
        $quantity = $cartItem->quantity;

        if ($product) {
            $analytics->track(Analytic::KEY_CART_ITEM_REMOVED, ['quantity' => $quantity], $product);
        }

        $cartItem->delete();

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Disco eliminado de tu cesta.']);

        return back();
    }

    public function clear(Request $request, AnalyticsService $analytics): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();
        $cart = Cart::forUser($user)->load('items.product');

        foreach ($cart->items as $item) {
            if ($item->product) {
                $analytics->track(Analytic::KEY_CART_ITEM_REMOVED, ['quantity' => $item->quantity, 'cleared' => true], $item->product);
            }
        }

        $cart->items()->delete();

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Tu cesta está vacía.']);

        return back();
    }

    protected function authorizeItem(Request $request, CartItem $cartItem): void
    {
        /** @var User $user */
        $user = $request->user();

        abort_unless($cartItem->cart->user_id === $user->id, 403);
    }
}
