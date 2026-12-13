<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $customer = User::query()->where('email', 'customer@novastore.test')->first();

        if (! $customer) {
            return;
        }

        $products = Product::query()->where('is_active', true)->get();

        if ($products->isEmpty()) {
            return;
        }

        $statuses = [
            Order::STATUS_DELIVERED,
            Order::STATUS_DELIVERED,
            Order::STATUS_SHIPPED,
            Order::STATUS_PAID,
            Order::STATUS_PENDING,
            Order::STATUS_CANCELLED,
        ];

        foreach ($statuses as $index => $status) {
            $placedAt = now()->subDays(18 - $index * 3)->subHours(random_int(0, 8));

            $items = $products->random(random_int(1, 3))->map(function (Product $product): array {
                $quantity = random_int(1, 2);

                return [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'product_sku' => $product->sku,
                    'unit_price' => $product->price,
                    'quantity' => $quantity,
                    'subtotal' => round((float) $product->price * $quantity, 2),
                ];
            });

            $subtotal = round((float) $items->sum('subtotal'), 2);
            $shippingCost = $subtotal >= 50 ? 0 : 4.99;

            $order = Order::query()->create([
                'user_id' => $customer->id,
                'number' => 'ORD-'.$placedAt->format('Ymd').'-'.Str::upper(Str::random(5)),
                'status' => $status,
                'subtotal' => $subtotal,
                'shipping_cost' => $shippingCost,
                'total' => round($subtotal + $shippingCost, 2),
                'shipping_name' => $customer->name,
                'shipping_email' => $customer->email,
                'shipping_address' => 'Calle de Fuencarral 42',
                'shipping_city' => 'Madrid',
                'shipping_postal_code' => '28004',
                'shipping_country' => 'España',
                'carrier' => in_array($status, [Order::STATUS_SHIPPED, Order::STATUS_DELIVERED], true) ? 'DHL Express' : null,
                'tracking_number' => in_array($status, [Order::STATUS_SHIPPED, Order::STATUS_DELIVERED], true) ? 'DHL'.random_int(100000000, 999999999) : null,
                'placed_at' => $placedAt,
                'shipped_at' => in_array($status, [Order::STATUS_SHIPPED, Order::STATUS_DELIVERED], true) ? $placedAt->copy()->addDay() : null,
                'delivered_at' => $status === Order::STATUS_DELIVERED ? $placedAt->copy()->addDays(3) : null,
                'created_at' => $placedAt,
                'updated_at' => $placedAt,
            ]);

            $order->items()->createMany($items->all());
        }
    }
}
