<?php

namespace App\Services;

use App\Models\Analytic;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Throwable;

class AnalyticsService
{
    /**
     * Track an application event across storefront, product funnel, orders, and user lifecycle.
     *
     * @param  array<string, mixed>  $metadata
     */
    public function track(
        string $key,
        array $metadata = [],
        ?Product $product = null,
        ?Order $order = null,
        ?int $userId = null,
        ?Request $request = null,
    ): ?Analytic {
        try {
            $request ??= app()->bound('request') ? request() : null;

            $sessionId = ($request !== null && $request->hasSession())
                ? $request->session()->getId()
                : null;

            $referrer = $request?->headers->get('referer');
            $userAgent = $request?->userAgent();

            return Analytic::query()->create([
                'user_id' => $userId ?? $request?->user()?->getAuthIdentifier(),
                'key' => $key,
                'session_id' => $sessionId !== null ? Str::limit($sessionId, 100, '') : null,
                'product_id' => $product?->getKey(),
                'order_id' => $order?->getKey(),
                'metadata' => $metadata === [] ? null : $metadata,
                'url' => $request !== null ? Str::limit($request->fullUrl(), 255, '') : null,
                'path' => $request !== null ? Str::limit('/'.ltrim($request->path(), '/'), 255, '') : null,
                'referrer' => is_string($referrer) && $referrer !== '' ? Str::limit($referrer, 255, '') : null,
                'ip_address' => $request?->ip(),
                'user_agent' => is_string($userAgent) && $userAgent !== '' ? Str::limit($userAgent, 255, '') : null,
                'created_at' => now(),
            ]);
        } catch (Throwable $exception) {
            // Analytics should never break the storefront.
            Log::debug('Unable to store analytic event.', [
                'key' => $key,
                'error' => $exception->getMessage(),
            ]);

            return null;
        }
    }

    /**
     * Aggregated counters for the admin dashboard.
     *
     * @return array<string, mixed>
     */
    public function overview(int $days = 30): array
    {
        $since = now()->subDays($days);

        $counts = Analytic::query()
            ->where('created_at', '>=', $since)
            ->selectRaw('key, count(*) as total')
            ->groupBy('key')
            ->pluck('total', 'key');

        $uniqueSessions = function (string $key) use ($since): int {
            return Analytic::query()
                ->where('created_at', '>=', $since)
                ->where('key', $key)
                ->whereNotNull('session_id')
                ->distinct()
                ->count('session_id');
        };

        $orderCount = Order::query()->where('created_at', '>=', $since)->count();
        $revenue = (float) Order::query()
            ->where('created_at', '>=', $since)
            ->whereNotIn('status', [Order::STATUS_CANCELLED])
            ->sum('total');

        $catalogViews = (int) ($counts[Analytic::KEY_CATALOG_VIEWED] ?? 0);
        $productViews = (int) ($counts[Analytic::KEY_PRODUCT_VIEWED] ?? 0);
        $addToCart = (int) ($counts[Analytic::KEY_CART_ITEM_ADDED] ?? 0);
        $checkouts = (int) ($counts[Analytic::KEY_CHECKOUT_STARTED] ?? 0);

        $storefrontSessions = $uniqueSessions(Analytic::KEY_CATALOG_VIEWED);
        $purchaseSessions = $uniqueSessions(Analytic::KEY_ORDER_PLACED);

        return [
            'counts' => $counts->toArray(),
            'catalog_views' => $catalogViews,
            'storefront_sessions' => $storefrontSessions,
            'product_views' => $productViews,
            'add_to_cart' => $addToCart,
            'checkouts' => $checkouts,
            'checkout_sessions' => $uniqueSessions(Analytic::KEY_CHECKOUT_STARTED),
            'purchase_sessions' => $purchaseSessions,
            'orders' => $orderCount,
            'revenue' => $revenue,
            'view_to_cart' => $productViews > 0 ? round($addToCart / $productViews * 100, 1) : 0.0,
            'cart_to_checkout' => $addToCart > 0 ? round($checkouts / $addToCart * 100, 1) : 0.0,
            'checkout_to_order' => $checkouts > 0 ? round($orderCount / $checkouts * 100, 1) : 0.0,
            'session_conversion' => $storefrontSessions > 0 ? round($purchaseSessions / $storefrontSessions * 100, 1) : 0.0,
        ];
    }
}
