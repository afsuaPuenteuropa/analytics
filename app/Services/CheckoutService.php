<?php

namespace App\Services;

use App\Models\Analytic;
use App\Models\Cart;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CheckoutService
{
    public const FREE_SHIPPING_THRESHOLD_CENTS = 5000;

    public const STANDARD_SHIPPING_CENTS = 499;

    public function __construct(private AnalyticsService $analytics) {}

    /**
     * Convert the user's active cart into an order, decrement inventory, and record purchase analytics per product.
     *
     * @param  array{
     *     shipping_name: string,
     *     shipping_email: string,
     *     shipping_address: string,
     *     shipping_city: string,
     *     shipping_postal_code: string,
     *     shipping_country?: string,
     *     notes?: ?string,
     * }  $shippingDetails
     */
    public function placeOrder(User $user, array $shippingDetails): Order
    {
        return DB::transaction(function () use ($user, $shippingDetails): Order {
            $cart = Cart::query()
                ->whereBelongsTo($user)
                ->lockForUpdate()
                ->first();

            if ($cart === null) {
                throw ValidationException::withMessages([
                    'cart' => 'Tu cesta está vacía.',
                ]);
            }

            $items = $cart->items()->with('product')->get();

            if ($items->isEmpty()) {
                throw ValidationException::withMessages([
                    'cart' => 'Tu cesta está vacía.',
                ]);
            }

            $linePayloads = [];
            $subtotalCents = 0;

            foreach ($items as $item) {
                $product = Product::query()->lockForUpdate()->findOrFail($item->product_id);

                if (! $product->is_active || $product->stock < $item->quantity) {
                    throw ValidationException::withMessages([
                        'cart' => "No hay unidades suficientes de «{$product->name}».",
                    ]);
                }

                $unitPriceCents = (int) round((float) $item->unit_price * 100);
                $lineTotalCents = $unitPriceCents * $item->quantity;
                $subtotalCents += $lineTotalCents;

                $product->decrement('stock', $item->quantity);

                $linePayloads[] = [
                    'product' => $product,
                    'quantity' => $item->quantity,
                    'unit_price' => number_format($unitPriceCents / 100, 2, '.', ''),
                    'subtotal' => number_format($lineTotalCents / 100, 2, '.', ''),
                ];
            }

            $shippingCents = self::calculateShippingCents($subtotalCents);
            $totalCents = $subtotalCents + $shippingCents;

            $order = $user->orders()->create([
                'number' => Order::generateNumber(),
                'status' => Order::STATUS_PENDING,
                'subtotal' => number_format($subtotalCents / 100, 2, '.', ''),
                'shipping_cost' => number_format($shippingCents / 100, 2, '.', ''),
                'total' => number_format($totalCents / 100, 2, '.', ''),
                'shipping_name' => $shippingDetails['shipping_name'],
                'shipping_email' => $shippingDetails['shipping_email'],
                'shipping_address' => $shippingDetails['shipping_address'],
                'shipping_city' => $shippingDetails['shipping_city'],
                'shipping_postal_code' => $shippingDetails['shipping_postal_code'],
                'shipping_country' => $shippingDetails['shipping_country'] ?? 'España',
                'notes' => $shippingDetails['notes'] ?? null,
                'placed_at' => now(),
            ]);

            foreach ($linePayloads as $payload) {
                /** @var Product $product */
                $product = $payload['product'];

                $order->items()->create([
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'product_sku' => $product->sku,
                    'unit_price' => $payload['unit_price'],
                    'quantity' => $payload['quantity'],
                    'subtotal' => $payload['subtotal'],
                ]);

                $this->analytics->track(
                    Analytic::KEY_ORDER_PLACED,
                    [
                        'order_number' => $order->number,
                        'quantity' => $payload['quantity'],
                        'unit_price' => $payload['unit_price'],
                        'line_total' => $payload['subtotal'],
                        'order_total' => (float) $order->total,
                    ],
                    $product,
                    $order,
                    $user->id,
                );
            }

            $cart->items()->delete();

            return $order->load('items.product');
        }, attempts: 3);
    }

    public static function calculateShippingCents(int $subtotalCents): int
    {
        if ($subtotalCents <= 0) {
            return 0;
        }

        return $subtotalCents >= self::FREE_SHIPPING_THRESHOLD_CENTS
            ? 0
            : self::STANDARD_SHIPPING_CENTS;
    }

    public static function calculateShipping(float $subtotal): float
    {
        $subtotalCents = (int) round($subtotal * 100);

        return round(self::calculateShippingCents($subtotalCents) / 100, 2);
    }
}
