<?php

namespace Database\Seeders;

use App\Models\Analytic;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class AnalyticsSeeder extends Seeder
{
    public function run(): void
    {
        Analytic::query()->delete();

        $users = User::query()->pluck('id');
        $products = Product::query()->where('is_active', true)->pluck('id');
        $orders = Order::query()->pluck('id');

        $events = [
            Analytic::KEY_PAGE_VIEWED => 160,
            Analytic::KEY_CATALOG_VIEWED => 120,
            Analytic::KEY_CATALOG_SEARCHED => 48,
            Analytic::KEY_PRODUCT_VIEWED => 340,
            Analytic::KEY_CART_VIEWED => 92,
            Analytic::KEY_CART_ITEM_ADDED => 140,
            Analytic::KEY_CART_QUANTITY_UPDATED => 34,
            Analytic::KEY_CART_ITEM_REMOVED => 22,
            Analytic::KEY_CHECKOUT_STARTED => 64,
            Analytic::KEY_ORDER_PLACED => 18,
            Analytic::KEY_ORDER_VIEWED => 52,
            Analytic::KEY_USER_REGISTERED => 14,
            Analytic::KEY_USER_LOGIN => 46,
        ];

        $paths = [
            Analytic::KEY_PAGE_VIEWED => '/',
            Analytic::KEY_CATALOG_VIEWED => '/products',
            Analytic::KEY_CATALOG_SEARCHED => '/products?q=SFDK',
            Analytic::KEY_PRODUCT_VIEWED => '/products/vivir-para-contarlo',
            Analytic::KEY_CART_VIEWED => '/cart',
            Analytic::KEY_CART_ITEM_ADDED => '/cart',
            Analytic::KEY_CART_QUANTITY_UPDATED => '/cart',
            Analytic::KEY_CART_ITEM_REMOVED => '/cart',
            Analytic::KEY_CHECKOUT_STARTED => '/checkout',
            Analytic::KEY_ORDER_PLACED => '/checkout',
            Analytic::KEY_ORDER_VIEWED => '/orders',
            Analytic::KEY_USER_REGISTERED => '/register',
            Analytic::KEY_USER_LOGIN => '/login',
        ];

        $rows = [];

        foreach ($events as $key => $count) {
            for ($i = 0; $i < $count; $i++) {
                $createdAt = now()->subMinutes(random_int(0, 60 * 24 * 13));

                $isProductStep = str_starts_with($key, 'product.')
                    || str_starts_with($key, 'cart.')
                    || in_array($key, [Analytic::KEY_CHECKOUT_STARTED, Analytic::KEY_ORDER_PLACED], true);

                $rows[] = [
                    'user_id' => $users->isNotEmpty() && random_int(0, 3) > 0 ? $users->random() : null,
                    'key' => $key,
                    'session_id' => 'seed-'.random_int(100000, 999999),
                    'product_id' => $isProductStep && $products->isNotEmpty() ? $products->random() : null,
                    'order_id' => in_array($key, [Analytic::KEY_ORDER_PLACED, Analytic::KEY_ORDER_VIEWED], true) && $orders->isNotEmpty()
                        ? $orders->random()
                        : null,
                    'metadata' => json_encode(['seeded' => true]),
                    'url' => config('app.url').$paths[$key],
                    'path' => $paths[$key],
                    'referrer' => null,
                    'ip_address' => '127.0.0.1',
                    'user_agent' => 'Mozilla/5.0 (seed data)',
                    'created_at' => $createdAt,
                ];
            }
        }

        foreach (array_chunk($rows, 200) as $chunk) {
            Analytic::query()->insert($chunk);
        }
    }
}
