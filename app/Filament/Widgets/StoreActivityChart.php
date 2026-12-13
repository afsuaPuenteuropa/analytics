<?php

namespace App\Filament\Widgets;

use App\Models\Analytic;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class StoreActivityChart extends ChartWidget
{
    protected static ?int $sort = 3;

    protected static ?bool $isLazyLoaded = false;

    protected ?string $pollingInterval = null;

    protected ?string $heading = 'Actividad diaria de la tienda';

    protected ?string $description = 'Visitas, fichas de disco, cesta, checkouts, registros y pedidos en los últimos 14 días.';

    protected int|string|array $columnSpan = 'full';

    protected ?string $maxHeight = '320px';

    protected function getData(): array
    {
        $start = today()->subDays(13)->startOfDay();
        $end = now();

        $events = [
            Analytic::KEY_CATALOG_VIEWED => ['label' => 'Catálogo abierto', 'color' => '#6366f1'],
            Analytic::KEY_PRODUCT_VIEWED => ['label' => 'Fichas consultadas', 'color' => '#0ea5e9'],
            Analytic::KEY_CART_ITEM_ADDED => ['label' => 'Añadidos a cesta', 'color' => '#f59e0b'],
            Analytic::KEY_CHECKOUT_STARTED => ['label' => 'Checkouts iniciados', 'color' => '#ec4899'],
            Analytic::KEY_USER_REGISTERED => ['label' => 'Cuentas creadas', 'color' => '#8b5cf6'],
        ];

        $days = collect(range(0, 13))
            ->map(fn (int $offset) => $start->copy()->addDays($offset));

        /** @var array<string, int> $dailyMap */
        $dailyMap = [];

        $rows = DB::table('analytics')
            ->whereBetween('created_at', [$start, $end])
            ->whereIn('key', array_keys($events))
            ->selectRaw('DATE(created_at) as day, key, COUNT(*) as total')
            ->groupByRaw('DATE(created_at), key')
            ->get();

        foreach ($rows as $row) {
            $dailyMap["{$row->day}:{$row->key}"] = (int) $row->total;
        }

        $dailyOrders = DB::table('orders')
            ->whereBetween('created_at', [$start, $end])
            ->selectRaw('DATE(created_at) as day, COUNT(*) as total')
            ->groupByRaw('DATE(created_at)')
            ->pluck('total', 'day');

        $datasets = collect($events)
            ->map(function (array $config, string $key) use ($days, $dailyMap): array {
                return [
                    'label' => $config['label'],
                    'borderColor' => $config['color'],
                    'backgroundColor' => $config['color'].'33',
                    'tension' => 0.3,
                    'data' => $days->map(
                        fn ($day): int => $dailyMap["{$day->toDateString()}:{$key}"] ?? 0,
                    )->all(),
                ];
            })
            ->values()
            ->all();

        $datasets[] = [
            'label' => 'Pedidos recibidos',
            'borderColor' => '#10b981',
            'backgroundColor' => '#10b98133',
            'tension' => 0.3,
            'data' => $days->map(
                fn ($day): int => (int) ($dailyOrders->get($day->toDateString()) ?? 0),
            )->all(),
        ];

        return [
            'datasets' => $datasets,
            'labels' => $days->map(fn ($day): string => $day->format('d/m'))->all(),
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
