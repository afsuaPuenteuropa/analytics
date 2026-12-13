<?php

namespace App\Filament\Resources\Orders\Schemas;

use App\Models\Order;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class OrderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Order')
                    ->columns(2)
                    ->components([
                        TextInput::make('number')
                            ->disabled()
                            ->dehydrated(false),
                        Select::make('status')
                            ->options([
                                Order::STATUS_PENDING => 'Pending payment',
                                Order::STATUS_PAID => 'Paid',
                                Order::STATUS_SHIPPED => 'Shipped',
                                Order::STATUS_DELIVERED => 'Delivered',
                                Order::STATUS_CANCELLED => 'Cancelled',
                            ])
                            ->required()
                            ->native(false),
                        TextInput::make('carrier')
                            ->maxLength(255)
                            ->placeholder('DHL Express'),
                        TextInput::make('tracking_number')
                            ->maxLength(255)
                            ->placeholder('Tracking number'),
                        Textarea::make('notes')
                            ->rows(2)
                            ->columnSpanFull(),
                    ]),
                Section::make('Shipping details')
                    ->columns(2)
                    ->components([
                        TextInput::make('shipping_name')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('shipping_email')
                            ->email()
                            ->required()
                            ->maxLength(255),
                        TextInput::make('shipping_address')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),
                        TextInput::make('shipping_city')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('shipping_postal_code')
                            ->required()
                            ->maxLength(30),
                        TextInput::make('shipping_country')
                            ->required()
                            ->maxLength(255),
                    ]),
            ]);
    }
}
