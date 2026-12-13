<?php

namespace App\Filament\Pages;

use App\Filament\Widgets\AnalyticsOverview;
use App\Filament\Widgets\FunnelChart;
use App\Filament\Widgets\OrderStatusChart;
use App\Filament\Widgets\PopularProductsChart;
use App\Filament\Widgets\ProductFunnelTable;
use App\Filament\Widgets\StoreActivityChart;
use App\Filament\Widgets\StoreSnapshotOverview;
use BackedEnum;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

class StoreStatistics extends Page
{
    protected static ?string $slug = 'estadisticas';

    protected static ?string $title = 'Estadísticas de la tienda';

    protected static ?string $navigationLabel = 'Estadísticas y embudo';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChartBarSquare;

    protected static string|UnitEnum|null $navigationGroup = 'Analytics';

    protected static ?int $navigationSort = 0;

    protected string $view = 'filament.pages.store-statistics';

    protected function getHeaderWidgets(): array
    {
        return [
            StoreSnapshotOverview::class,
            AnalyticsOverview::class,
            FunnelChart::class,
            StoreActivityChart::class,
            PopularProductsChart::class,
            OrderStatusChart::class,
            ProductFunnelTable::class,
        ];
    }

    public function getHeaderWidgetsColumns(): int|array
    {
        return 2;
    }
}
