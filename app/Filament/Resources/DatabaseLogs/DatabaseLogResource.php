<?php

namespace App\Filament\Resources\DatabaseLogs;

use App\Filament\Resources\DatabaseLogs\Pages\ListDatabaseLogs;
use App\Filament\Resources\DatabaseLogs\Tables\DatabaseLogsTable;
use App\Models\DatabaseLog;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class DatabaseLogResource extends Resource
{
    protected static ?string $model = DatabaseLog::class;

    protected static ?string $navigationLabel = 'Log Trigger Database';

    protected static ?string $modelLabel = 'Log Trigger Database';

    protected static ?string $pluralModelLabel = 'Log Trigger Database';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCircleStack;

    protected static ?int $navigationSort = 91;

    public static function canAccess(): bool
    {
        return auth()->user()?->isSuperAdmin() ?? false;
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

    public static function table(Table $table): Table
    {
        return DatabaseLogsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListDatabaseLogs::route('/'),
        ];
    }
}
