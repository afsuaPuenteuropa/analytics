<?php

namespace App\Filament\Resources\ExceptionLogs;

use App\Filament\Resources\ExceptionLogs\Pages\ListExceptionLogs;
use App\Filament\Resources\ExceptionLogs\Pages\ViewExceptionLog;
use App\Filament\Resources\ExceptionLogs\Schemas\ExceptionLogInfolist;
use App\Filament\Resources\ExceptionLogs\Tables\ExceptionLogsTable;
use App\Models\ExceptionLog;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class ExceptionLogResource extends Resource
{
    protected static ?string $model = ExceptionLog::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBugAnt;

    protected static string|\UnitEnum|null $navigationGroup = 'Monitoring';

    protected static ?int $navigationSort = 1;

    protected static ?string $navigationLabel = 'Errores';

    protected static ?string $modelLabel = 'error';

    protected static ?string $pluralModelLabel = 'errores';

    protected static ?string $recordTitleAttribute = 'message';

    public static function infolist(Schema $schema): Schema
    {
        return ExceptionLogInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ExceptionLogsTable::configure($table);
    }

    public static function getNavigationBadge(): ?string
    {
        $count = static::getModel()::query()
            ->where('created_at', '>=', now()->subDay())
            ->count();

        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'danger';
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit(Model $record): bool
    {
        return false;
    }

    public static function canDelete(Model $record): bool
    {
        return false;
    }

    public static function getPages(): array
    {
        return [
            'index' => ListExceptionLogs::route('/'),
            'view' => ViewExceptionLog::route('/{record}'),
        ];
    }
}
