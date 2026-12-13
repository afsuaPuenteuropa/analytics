<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Legacy NovaStore products that are no longer part of the Surco Discos catalog.
     *
     * @var list<string>
     */
    private array $legacySlugs = [
        'orbit-wireless-headphones',
        'pulse-bluetooth-speaker',
        'echo-studio-earbuds',
        'slate-mechanical-keyboard',
        'arc-ergonomic-mouse',
        'lumen-desk-lamp',
        'halo-monitor-stand',
        'trail-smartwatch',
        'flux-fitness-band',
        'summit-backpack-28l',
        'terra-insulated-bottle',
        'cinder-camp-stove',
    ];

    /**
     * Point every order line and analytics event that still references an old or
     * unpublished product at a disc that is actually on sale, then remove the
     * legacy products so their names can never leak into the store again.
     */
    public function up(): void
    {
        $active = DB::table('products')
            ->where('is_active', true)
            ->orderBy('id')
            ->get(['id', 'name', 'slug', 'sku', 'price'])
            ->values();

        if ($active->isEmpty()) {
            return;
        }

        $activeIds = $active->pluck('id')->all();
        $activeCount = $active->count();

        $mapProduct = function (int $legacyId) use ($active, $activeCount): object {
            return $active[$legacyId % $activeCount];
        };

        $this->remapOrderItems($activeIds, $mapProduct);
        $this->recalculateOrders();
        $this->remapAnalytics($activeIds, $mapProduct);
        $this->deleteLegacyProducts();
    }

    /**
     * @param  list<int>  $activeIds
     * @param  callable(int): object  $mapProduct
     */
    private function remapOrderItems(array $activeIds, callable $mapProduct): void
    {
        $items = DB::table('order_items')->get();

        foreach ($items as $item) {
            if (in_array((int) $item->product_id, $activeIds, true)) {
                continue;
            }

            $product = $mapProduct((int) $item->product_id);
            $unitPrice = (float) $product->price;
            $quantity = max(1, (int) $item->quantity);

            DB::table('order_items')->where('id', $item->id)->update([
                'product_id' => $product->id,
                'product_name' => $product->name,
                'product_sku' => $product->sku,
                'unit_price' => $unitPrice,
                'subtotal' => round($unitPrice * $quantity, 2),
            ]);
        }
    }

    private function recalculateOrders(): void
    {
        foreach (DB::table('orders')->pluck('id') as $orderId) {
            $subtotal = round((float) DB::table('order_items')
                ->where('order_id', $orderId)
                ->sum('subtotal'), 2);

            $shipping = $subtotal >= 50 ? 0.0 : 4.99;

            DB::table('orders')->where('id', $orderId)->update([
                'subtotal' => $subtotal,
                'shipping_cost' => $shipping,
                'total' => round($subtotal + $shipping, 2),
            ]);
        }
    }

    /**
     * @param  list<int>  $activeIds
     * @param  callable(int): object  $mapProduct
     */
    private function remapAnalytics(array $activeIds, callable $mapProduct): void
    {
        $events = DB::table('analytics')->whereNotNull('product_id')->get();

        $orderTotals = DB::table('orders')->pluck('total', 'id');
        $orderSubtotals = DB::table('orders')->pluck('subtotal', 'id');

        foreach ($events as $event) {
            if (in_array((int) $event->product_id, $activeIds, true)) {
                continue;
            }

            $product = $mapProduct((int) $event->product_id);
            $price = (float) $product->price;

            $metadata = json_decode((string) $event->metadata, true);
            $metadata = is_array($metadata) ? $metadata : [];

            if (array_key_exists('name', $metadata)) {
                $metadata['name'] = $product->name;
            }

            if (array_key_exists('price', $metadata)) {
                $metadata['price'] = $price;
            }

            if (array_key_exists('subtotal', $metadata)) {
                $quantity = max(1, (int) ($metadata['quantity'] ?? 1));
                $metadata['subtotal'] = round($price * $quantity, 2);
            }

            if ($event->order_id !== null) {
                if (array_key_exists('total', $metadata)) {
                    $metadata['total'] = (float) ($orderTotals[$event->order_id] ?? 0);
                }

                if (array_key_exists('subtotal', $metadata) && isset($orderSubtotals[$event->order_id])) {
                    $metadata['subtotal'] = (float) $orderSubtotals[$event->order_id];
                }
            }

            [$path, $url] = $this->resolveEventPath($event, $product);

            DB::table('analytics')->where('id', $event->id)->update([
                'product_id' => $product->id,
                'metadata' => $metadata === [] ? null : json_encode($metadata),
                'path' => $path,
                'url' => $url,
            ]);
        }
    }

    /**
     * @return array{0: string|null, 1: string|null}
     */
    private function resolveEventPath(object $event, object $product): array
    {
        $path = (string) ($event->path ?? '');
        $url = (string) ($event->url ?? '');

        $scheme = $url !== '' ? parse_url($url, PHP_URL_SCHEME) : null;
        $host = $url !== '' ? parse_url($url, PHP_URL_HOST) : null;

        $baseUrl = $scheme && $host
            ? $scheme.'://'.$host
            : rtrim((string) config('app.url'), '/');

        if ($event->key === 'product.viewed') {
            $path = '/products/'.$product->slug;

            return [$path, $baseUrl.$path];
        }

        if (str_starts_with((string) $event->key, 'cart.')) {
            return ['/cart', $baseUrl.'/cart'];
        }

        if ($path === '' && $event->key === 'catalog.viewed') {
            $path = '/products';
        }

        return [$path === '' ? null : $path, $url === '' ? null : $url];
    }

    private function deleteLegacyProducts(): void
    {
        DB::table('products')->whereIn('slug', $this->legacySlugs)->delete();
    }

    public function down(): void
    {
        // The legacy products and their references are intentionally not restored.
    }
};
