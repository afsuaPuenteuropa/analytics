<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StoreSnapshotOverview extends StatsOverviewWidget
{
    protected static bool $isDiscovered = false;

    protected static ?bool $isLazyLoaded = false;

    protected ?string $pollingInterval = null;

    protected ?string $heading = 'La tienda de un vistazo';

    protected ?string $description = 'Catálogo, clientes e inventario actuales.';

    protected function getStats(): array
    {
        return [
            Stat::make(
                'Discos publicados',
                number_format(Product::query()->where('is_active', true)->count(), 0, ',', '.'),
            )
                ->description('Activos en el catálogo')
                ->descriptionIcon(Heroicon::OutlinedMusicalNote)
                ->color('info'),
            Stat::make(
                'Cuentas de cliente',
                number_format(User::query()->where('is_admin', false)->count(), 0, ',', '.'),
            )
                ->description('Compradores registrados')
                ->descriptionIcon(Heroicon::OutlinedUsers)
                ->color('gray'),
            Stat::make(
                'Pedidos totales',
                number_format(Order::query()->count(), 0, ',', '.'),
            )
                ->description('Histórico de compras')
                ->descriptionIcon(Heroicon::OutlinedTruck)
                ->color('success'),
            Stat::make(
                'Unidades disponibles',
                number_format(
                    (int) Product::query()->where('is_active', true)->sum('stock'),
                    0,
                    ',',
                    '.',
                ),
            )
                ->description('Stock total en tienda')
                ->descriptionIcon(Heroicon::OutlinedCube)
                ->color('warning'),
        ];
    }
}
