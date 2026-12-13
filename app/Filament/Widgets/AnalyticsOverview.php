<?php

namespace App\Filament\Widgets;

use App\Models\Analytic;
use App\Models\ExceptionLog;
use App\Models\Order;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\DB;

class AnalyticsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected static ?bool $isLazyLoaded = false;

    protected ?string $heading = 'Resumen del embudo de compra';

    protected ?string $description = 'Actividad registrada durante los últimos 30 días.';

    protected function getStats(): array
    {
        $since = now()->subDays(30);

        $revenue = (float) Order::query()
            ->whereNotIn('status', [Order::STATUS_CANCELLED])
            ->sum('total');

        $orders = Order::query()->where('created_at', '>=', $since)->count();

        $counts = Analytic::query()
            ->where('created_at', '>=', $since)
            ->selectRaw('key, count(*) as total')
            ->groupBy('key')
            ->pluck('total', 'key');

        $countSessions = static function (string $key) use ($since): int {
            return Analytic::query()
                ->where('created_at', '>=', $since)
                ->where('key', $key)
                ->whereNotNull('session_id')
                ->distinct()
                ->count('session_id');
        };

        $catalogViews = (int) ($counts[Analytic::KEY_CATALOG_VIEWED] ?? 0);
        $catalogSessions = $countSessions(Analytic::KEY_CATALOG_VIEWED);
        $productViews = (int) ($counts[Analytic::KEY_PRODUCT_VIEWED] ?? 0);
        $addToCart = (int) ($counts[Analytic::KEY_CART_ITEM_ADDED] ?? 0);
        $checkoutSessions = $countSessions(Analytic::KEY_CHECKOUT_STARTED);
        $purchaseSessions = $countSessions(Analytic::KEY_ORDER_PLACED);

        $exceptions = ExceptionLog::query()
            ->where('created_at', '>=', now()->subDay())
            ->count();

        $dailyViews = DB::table('analytics')
            ->where('key', Analytic::KEY_PRODUCT_VIEWED)
            ->where('created_at', '>=', now()->subDays(6)->startOfDay())
            ->selectRaw('date(created_at) as day, count(*) as total')
            ->groupBy('day')
            ->pluck('total', 'day');

        $viewsChart = collect(range(6, 0))
            ->map(fn (int $daysAgo): int => (int) ($dailyViews[now()->subDays($daysAgo)->toDateString()] ?? 0))
            ->all();

        $viewToCart = $productViews > 0 ? round($addToCart / $productViews * 100, 1) : 0.0;
        $sessionConversion = $catalogSessions > 0 ? round($purchaseSessions / $catalogSessions * 100, 1) : 0.0;

        return [
            Stat::make('Ventas totales', number_format($revenue, 2, ',', '.').' €')
                ->description($orders.' pedidos en los últimos 30 días')
                ->descriptionIcon(Heroicon::OutlinedBanknotes)
                ->color('success'),
            Stat::make('Catálogo abierto', number_format($catalogViews, 0, ',', '.'))
                ->description(number_format($catalogSessions, 0, ',', '.').' sesiones únicas')
                ->descriptionIcon(Heroicon::OutlinedBuildingStorefront)
                ->color('info'),
            Stat::make('Fichas de producto', number_format($productViews, 0, ',', '.'))
                ->description('Últimos 30 días')
                ->descriptionIcon(Heroicon::OutlinedEye)
                ->chart($viewsChart)
                ->color('info'),
            Stat::make('Añadidos a la cesta', number_format($addToCart, 0, ',', '.'))
                ->description($viewToCart.'% de vistas de producto')
                ->descriptionIcon(Heroicon::OutlinedShoppingCart)
                ->color('warning'),
            Stat::make('Checkouts iniciados', number_format($checkoutSessions, 0, ',', '.'))
                ->description($checkoutSessions > 0 ? round($orders / $checkoutSessions * 100, 1).'% convertidos a pedido' : 'Sin checkouts todavía')
                ->descriptionIcon(Heroicon::OutlinedCreditCard)
                ->color('primary'),
            Stat::make('Conversión a pedido', $sessionConversion.'%')
                ->description('Sesiones con compra ÷ visitas al catálogo')
                ->descriptionIcon(Heroicon::OutlinedArrowTrendingUp)
                ->color('success'),
            Stat::make('Errores (24h)', number_format($exceptions, 0, ',', '.'))
                ->description($exceptions > 0 ? 'Requiere revisión' : 'Sin errores recientes')
                ->descriptionIcon(Heroicon::OutlinedExclamationTriangle)
                ->color($exceptions > 0 ? 'danger' : 'success'),
        ];
    }
}
