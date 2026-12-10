<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\DatabaseLogs\DatabaseLogResource;
use App\Models\DatabaseLog;
use Filament\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class DatabaseTriggerLogWidget extends TableWidget
{
    protected static ?bool $isLazyLoaded = false;

    protected int|string|array $columnSpan = 'full';

    public static function canView(): bool
    {
        return auth()->user()?->isSuperAdmin() ?? false;
    }

    public function table(Table $table): Table
    {
        return $table
            ->heading('Log Sinkronisasi Trigger Database (SQL Engine Level)')
            ->query(
                DatabaseLog::query()
                    ->orderByDesc('id')
                    ->limit(10)
            )
            ->columns([
                TextColumn::make('id')
                    ->label('ID Trigger')
                    ->formatStateUsing(fn ($state): string => "#{$state}"),
                TextColumn::make('logged_at')
                    ->label('Waktu')
                    ->dateTime('d M Y, H:i:s'),
                TextColumn::make('table_name')
                    ->label('Tabel')
                    ->badge()
                    ->color('primary'),
                TextColumn::make('action')
                    ->label('Event Trigger')
                    ->badge()
                    ->color(fn (string $state): string => match (true) {
                        str_contains($state, 'LOGIN') => 'info',
                        str_contains($state, 'INSERT'), str_contains($state, 'CREATE') => 'success',
                        str_contains($state, 'UPDATE') => 'warning',
                        str_contains($state, 'DELETE'), str_contains($state, 'ERROR') => 'danger',
                        default => 'gray',
                    }),
                TextColumn::make('level')
                    ->label('Level')
                    ->badge()
                    ->color(fn (string $state): string => match (strtoupper($state)) {
                        'CRITICAL', 'ERROR' => 'danger',
                        'WARNING' => 'warning',
                        default => 'info',
                    }),
                TextColumn::make('message')
                    ->label('Pesan Sinkronisasi Trigger')
                    ->wrap(),
            ])
            ->headerActions([
                Action::make('view_trigger_logs')
                    ->label('Buka Semua Log Trigger')
                    ->url(DatabaseLogResource::getUrl('index')),
            ])
            ->paginated(false);
    }
}
