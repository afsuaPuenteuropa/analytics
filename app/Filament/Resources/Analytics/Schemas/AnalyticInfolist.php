<?php

namespace App\Filament\Resources\Analytics\Schemas;

use App\Models\Analytic;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class AnalyticInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Event')
                    ->columns(2)
                    ->components([
                        TextEntry::make('key')
                            ->label('Event')
                            ->badge()
                            ->formatStateUsing(fn (string $state): string => Analytic::labelFor($state))
                            ->color(fn (string $state): string => Analytic::colorFor($state)),
                        TextEntry::make('created_at')
                            ->dateTime(),
                        TextEntry::make('user.name')
                            ->label('User')
                            ->placeholder('Guest'),
                        TextEntry::make('user.email')
                            ->label('Email')
                            ->placeholder('—')
                            ->copyable(),
                        TextEntry::make('product.name')
                            ->label('Product')
                            ->placeholder('—'),
                        TextEntry::make('order.number')
                            ->label('Order')
                            ->placeholder('—'),
                        TextEntry::make('metadata')
                            ->columnSpanFull()
                            ->placeholder('—')
                            ->formatStateUsing(fn (?array $state): string => $state
                                ? (string) json_encode($state, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)
                                : '—')
                            ->extraAttributes(['class' => 'font-mono text-xs whitespace-pre-wrap']),
                    ]),
                Section::make('Request')
                    ->columns(2)
                    ->components([
                        TextEntry::make('url')
                            ->columnSpanFull()
                            ->copyable()
                            ->placeholder('—'),
                        TextEntry::make('path')
                            ->placeholder('—'),
                        TextEntry::make('referrer')
                            ->placeholder('—'),
                        TextEntry::make('ip_address')
                            ->label('IP address')
                            ->placeholder('—'),
                        TextEntry::make('session_id')
                            ->label('Session')
                            ->placeholder('—'),
                        TextEntry::make('user_agent')
                            ->columnSpanFull()
                            ->placeholder('—'),
                    ]),
            ]);
    }
}
