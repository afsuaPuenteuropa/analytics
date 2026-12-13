<?php

namespace App\Filament\Widgets;

use App\Models\Analytic;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class PopularProductsChart extends ChartWidget
{
    protected static ?int $sort = 4;

    protected static ?bool $isLazyLoaded = false;

    protected ?string $pollingInterval = null;

    protected ?string $heading = 'Discos más consultados';

    protected ?string $description = 'Fichas de producto con más visitas en los últimos 30 días.';

    protected ?string $maxHeight = '300px';

    protected function getData(): array
    {
        $products = DB::table('products')
            ->join('analytics', 'products.id', '=', 'analytics.product_id')
            ->where('products.is_active', true)
            ->where('analytics.key', Analytic::KEY_PRODUCT_VIEWED)
            ->where('analytics.created_at', '>=', now()->subDays(30))
            ->select(['products.id', 'products.name'])
            ->selectRaw('COUNT(analytics.id) as views')
            ->groupBy('products.id', 'products.name')
            ->orderByDesc('views')
            ->limit(6)
            ->pluck('views', 'name');

        return [
            'datasets' => [
                [
                    'label' => 'Visitas a la ficha',
                    'data' => $products->values()->map(fn (mixed $views): int => (int) $views)->all(),
                    'backgroundColor' => '#6366f1',
                    'borderRadius' => 6,
                ],
            ],
            'labels' => $products->keys()->all(),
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
