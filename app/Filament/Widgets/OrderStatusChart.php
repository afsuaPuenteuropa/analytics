<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class OrderStatusChart extends ChartWidget
{
    protected static ?int $sort = 5;

    protected static ?bool $isLazyLoaded = false;

    protected ?string $pollingInterval = null;

    protected ?string $heading = 'Pedidos por estado de envío';

    protected ?string $description = 'Distribución de los pedidos registrados en los últimos 30 días.';

    protected ?string $maxHeight = '300px';

    protected function getData(): array
    {
        $counts = DB::table('orders')
            ->where('created_at', '>=', now()->subDays(30))
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $colors = [
            Order::STATUS_PENDING => '#d97706',
            Order::STATUS_PAID => '#2563eb',
            Order::STATUS_SHIPPED => '#7c3aed',
            Order::STATUS_DELIVERED => '#16a34a',
            Order::STATUS_CANCELLED => '#dc2626',
        ];

        $labels = Order::statusOptions();

        return [
            'datasets' => [
                [
                    'label' => 'Pedidos',
                    'data' => $counts->values()->map(fn (mixed $total): int => (int) $total)->all(),
                    'backgroundColor' => $counts->keys()
                        ->map(fn (string $status): string => $colors[$status] ?? '#78716c')
                        ->all(),
                ],
            ],
            'labels' => $counts->keys()
                ->map(fn (string $status): string => $labels[$status] ?? ucfirst($status))
                ->all(),
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}
