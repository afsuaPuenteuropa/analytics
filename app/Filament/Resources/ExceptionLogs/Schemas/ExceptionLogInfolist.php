<?php

namespace App\Filament\Resources\ExceptionLogs\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ExceptionLogInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Exception')
                    ->columns(2)
                    ->components([
                        TextEntry::make('type')
                            ->label('Type')
                            ->badge()
                            ->color('danger')
                            ->formatStateUsing(fn (string $state): string => class_basename($state)),
                        TextEntry::make('created_at')
                            ->dateTime(),
                        TextEntry::make('message')
                            ->columnSpanFull()
                            ->weight('semibold'),
                        TextEntry::make('file')
                            ->columnSpanFull()
                            ->copyable()
                            ->placeholder('—'),
                        TextEntry::make('line')
                            ->numeric(),
                        TextEntry::make('code')
                            ->placeholder('—'),
                    ]),
                Section::make('Request')
                    ->columns(2)
                    ->components([
                        TextEntry::make('method')
                            ->badge()
                            ->color('gray'),
                        TextEntry::make('url')
                            ->copyable()
                            ->placeholder('—'),
                        TextEntry::make('user.name')
                            ->label('User')
                            ->placeholder('Guest'),
                        TextEntry::make('user.email')
                            ->label('Email')
                            ->placeholder('—'),
                        TextEntry::make('ip_address')
                            ->label('IP address')
                            ->placeholder('—'),
                        TextEntry::make('user_agent')
                            ->columnSpanFull()
                            ->placeholder('—'),
                    ]),
                Section::make('Trace')
                    ->collapsible()
                    ->components([
                        TextEntry::make('trace')
                            ->columnSpanFull()
                            ->placeholder('—')
                            ->formatStateUsing(fn (?string $state): string => $state ?: '—')
                            ->extraAttributes(['class' => 'font-mono text-xs whitespace-pre-wrap break-all']),
                        TextEntry::make('context')
                            ->columnSpanFull()
                            ->placeholder('—')
                            ->formatStateUsing(fn (?array $state): string => $state
                                ? (string) json_encode($state, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)
                                : '—')
                            ->extraAttributes(['class' => 'font-mono text-xs whitespace-pre-wrap']),
                    ]),
            ]);
    }
}
