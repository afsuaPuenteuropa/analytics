<?php

namespace App\Providers\Filament;

use App\Filament\Pages\StoreStatistics;
use App\Filament\Widgets\AnalyticsOverview;
use App\Filament\Widgets\FunnelChart;
use App\Filament\Widgets\OrderStatusChart;
use App\Filament\Widgets\PopularProductsChart;
use App\Filament\Widgets\ProductFunnelTable;
use App\Filament\Widgets\StoreActivityChart;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationItem;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\AccountWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()
            ->brandName('Surco Discos · Analíticas')
            ->colors([
                'primary' => Color::Indigo,
            ])
            ->navigationItems([
                NavigationItem::make('Volver a la tienda')
                    ->url(fn (): string => route('home'))
                    ->icon(Heroicon::OutlinedHome)
                    ->sort(-1),
            ])
            ->sidebarCollapsibleOnDesktop()
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
                StoreStatistics::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([
                AnalyticsOverview::class,
                FunnelChart::class,
                StoreActivityChart::class,
                PopularProductsChart::class,
                OrderStatusChart::class,
                ProductFunnelTable::class,
                AccountWidget::class,
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
