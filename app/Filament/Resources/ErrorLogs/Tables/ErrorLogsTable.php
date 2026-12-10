<?php

namespace App\Filament\Resources\ErrorLogs\Tables;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ErrorLogsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('reported_at', 'desc')
            ->columns([
                TextColumn::make('reported_at')
                    ->label('Waktu')
                    ->dateTime('d M Y, H:i:s')
                    ->sortable(),
                TextColumn::make('level')
                    ->label('Level')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => strtoupper($state))
                    ->color(fn (string $state): string => match (strtolower($state)) {
                        'critical', 'error' => 'danger',
                        'warning' => 'warning',
                        default => 'info',
                    }),
                TextColumn::make('exception_class')
                    ->label('Tipe Exception')
                    ->searchable()
                    ->limit(40),
                TextColumn::make('message')
                    ->label('Pesan Error')
                    ->wrap()
                    ->searchable(),
                TextColumn::make('triggerLog.id')
                    ->label('Sinkron Trigger')
                    ->badge()
                    ->placeholder('Pending')
                    ->formatStateUsing(fn ($state): string => $state ? "Trigger #{$state}" : 'Pending')
                    ->color(fn ($state): string => $state ? 'success' : 'gray'),
            ])
            ->filters([
                SelectFilter::make('level')
                    ->options([
                        'error' => 'ERROR',
                        'critical' => 'CRITICAL',
                        'warning' => 'WARNING',
                    ]),
            ]);
    }
}
