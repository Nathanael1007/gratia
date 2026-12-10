<?php

namespace App\Filament\Resources\DatabaseLogs\Pages;

use App\Filament\Resources\DatabaseLogs\DatabaseLogResource;
use Filament\Resources\Pages\ListRecords;

class ListDatabaseLogs extends ListRecords
{
    protected static string $resource = DatabaseLogResource::class;
}
