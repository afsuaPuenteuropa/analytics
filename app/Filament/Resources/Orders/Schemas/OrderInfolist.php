<?php

namespace App\Filament\Resources\Orders\Schemas;

use App\Models\Order;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class OrderInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Order summary')
                    ->columns(3)
                    ->components([
                        TextEntry::make('number')
                            ->label('Order')
                            ->weight('semibold'),
                        TextEntry::make('status')
                            ->badge()
                            ->formatStateUsing(fn (string $state): string => match ($state) {
                                Order::STATUS_PENDING => 'Pending payment',
                                Order::STATUS_PAID => 'Paid',
                                Order::STATUS_SHIPPED => 'Shipped',
                                Order::STATUS_DELIVERED => 'Delivered',
                                Order::STATUS_CANCELLED => 'Cancelled',
                                default => ucfirst($state),
                            })
                            ->color(fn (string $state): string => match ($state) {
                                Order::STATUS_PENDING => 'warning',
                                Order::STATUS_PAID => 'info',
                                Order::STATUS_SHIPPED => 'primary',
                                Order::STATUS_DELIVERED => 'success',
                                Order::STATUS_CANCELLED => 'danger',
                                default => 'gray',
                            }),
                        TextEntry::make('placed_at')
                            ->dateTime()
                            ->placeholder('-'),
                        TextEntry::make('user.name')
                            ->label('Customer'),
                        TextEntry::make('user.email')
                            ->label('Email')
                            ->copyable(),
                        TextEntry::make('total')
                            ->money('EUR')
                            ->weight('bold'),
                    ]),
                Section::make('Shipping')
                    ->columns(2)
                    ->components([
                        TextEntry::make('shipping_name')
                            ->label('Recipient'),
                        TextEntry::make('shipping_email')
                            ->label('Email')
                            ->copyable(),
                        TextEntry::make('shipping_address')
                            ->label('Address'),
                        TextEntry::make('shipping_city')
                            ->label('City'),
                        TextEntry::make('shipping_postal_code')
                            ->label('Postal code'),
                        TextEntry::make('shipping_country')
                            ->label('Country'),
                        TextEntry::make('carrier')
                            ->placeholder('-'),
                        TextEntry::make('tracking_number')
                            ->placeholder('-')
                            ->copyable(),
                        TextEntry::make('shipped_at')
                            ->dateTime()
                            ->placeholder('-'),
                        TextEntry::make('delivered_at')
                            ->dateTime()
                            ->placeholder('-'),
                    ]),
                Section::make('Totals')
                    ->columns(3)
                    ->components([
                        TextEntry::make('subtotal')
                            ->money('EUR'),
                        TextEntry::make('shipping_cost')
                            ->money('EUR'),
                        TextEntry::make('total')
                            ->money('EUR')
                            ->weight('bold'),
                    ]),
            ]);
    }
}
