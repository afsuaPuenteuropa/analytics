<?php

namespace App\Filament\Widgets;

use App\Models\Analytic;
use Filament\Widgets\ChartWidget;

class FunnelChart extends ChartWidget
{
    protected static ?int $sort = 2;

    protected static ?bool $isLazyLoaded = false;

    protected ?string $heading = 'Embudo completo de compra';

    protected ?string $description = 'Eventos registrados en los últimos 30 días desde el catálogo hasta la compra.';

    protected int|string|array $columnSpan = 'full';

    protected ?string $maxHeight = '320px';

    protected function getData(): array
    {
        $keys = [
            Analytic::KEY_CATALOG_VIEWED => 'Catálogo abierto',
            Analytic::KEY_PRODUCT_VIEWED => 'Producto visto',
            Analytic::KEY_CART_VIEWED => 'Cesta consultada',
            Analytic::KEY_CART_ITEM_ADDED => 'Añadido a cesta',
            Analytic::KEY_CHECKOUT_STARTED => 'Checkout iniciado',
            Analytic::KEY_ORDER_PLACED => 'Compra completada',
        ];

        $counts = Analytic::query()
            ->selectRaw('key, count(*) as total')
            ->whereIn('key', array_keys($keys))
            ->where('created_at', '>=', now()->subDays(30))
            ->groupBy('key')
            ->pluck('total', 'key');

        return [
            'datasets' => [
                [
                    'label' => 'Eventos',
                    'data' => collect($keys)
                        ->keys()
                        ->map(fn (string $key): int => (int) ($counts[$key] ?? 0))
                        ->all(),
                    'backgroundColor' => ['#6366f1', '#0ea5e9', '#14b8a6', '#f59e0b', '#ec4899', '#10b981'],
                    'borderRadius' => 8,
                ],
            ],
            'labels' => array_values($keys),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => [
                'legend' => ['display' => false],
            ],
            'scales' => [
                'y' => [
                    'beginAtZero' => true,
                    'ticks' => ['precision' => 0],
                ],
            ],
        ];
    }
}
