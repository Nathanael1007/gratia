<?php

namespace App\Filament\Resources\DatabaseLogs\Tables;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class DatabaseLogsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('id', 'desc')
            ->columns([
                TextColumn::make('id')
                    ->label('ID Trigger')
                    ->sortable()
                    ->formatStateUsing(fn ($state): string => "#{$state}"),
                TextColumn::make('logged_at')
                    ->label('Waktu Trigger')
                    ->dateTime('d M Y, H:i:s')
                    ->sortable(),
                TextColumn::make('table_name')
                    ->label('Tabel Sumber')
                    ->badge()
                    ->color('primary')
                    ->searchable(),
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
                TextColumn::make('record_id')
                    ->label('Record ID')
                    ->sortable(),
                TextColumn::make('message')
                    ->label('Pesan Trigger SQL')
                    ->wrap()
                    ->searchable(),
            ])
            ->filters([
                SelectFilter::make('table_name')
                    ->label('Tabel Sumber')
                    ->options([
                        'admin_activity_logs' => 'admin_activity_logs (Login & Aktivitas Admin)',
                        'error_logs' => 'error_logs (Error Sistem)',
                        'achievements' => 'achievements (Prestasi)',
                        'gallery_items' => 'gallery_items (Dokumentasi Video)',
                        'org_members' => 'org_members (Struktur Organisasi)',
                        'profiles' => 'profiles (Profil & Tentang)',
                        'contact_persons' => 'contact_persons (Narahubung)',
                        'site_settings' => 'site_settings (Pengaturan Situs)',
                        'users' => 'users (Pengguna & Role)',
                    ]),
                SelectFilter::make('level')
                    ->label('Level')
                    ->options([
                        'INFO' => 'INFO',
                        'WARNING' => 'WARNING',
                        'ERROR' => 'ERROR',
                        'CRITICAL' => 'CRITICAL',
                    ]),
            ]);
    }
}
