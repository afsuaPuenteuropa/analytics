<?php

namespace App\Filament\Resources\ExceptionLogs\Pages;

use App\Filament\Resources\ExceptionLogs\ExceptionLogResource;
use Filament\Resources\Pages\ListRecords;

class ListExceptionLogs extends ListRecords
{
    protected static string $resource = ExceptionLogResource::class;
}
