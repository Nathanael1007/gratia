<?php

namespace App\Filament\Resources\AdminActivityLogs\Tables;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class AdminActivityLogsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('occurred_at', 'desc')
            ->columns([
                TextColumn::make('occurred_at')
                    ->label('Waktu')
                    ->dateTime('d M Y, H:i:s')
                    ->sortable(),
                TextColumn::make('user_name')
                    ->label('Pengguna')
                    ->searchable()
                    ->description(fn ($record): string => $record->user_email),
                TextColumn::make('user_role')
                    ->label('Role')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'super_admin' => 'Super-Admin',
                        'admin' => 'Admin',
                        default => ucfirst($state),
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'super_admin' => 'danger',
                        'admin' => 'warning',
                        default => 'gray',
                    }),
                TextColumn::make('event')
                    ->label('Aksi')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'LOGIN' => 'info',
                        'CREATE' => 'success',
                        'UPDATE' => 'warning',
                        'DELETE' => 'danger',
                        default => 'gray',
                    }),
                TextColumn::make('feature')
                    ->label('Fitur')
                    ->badge()
                    ->color('primary')
                    ->searchable(),
                TextColumn::make('description')
                    ->label('Keterangan Aktivitas')
                    ->wrap()
                    ->searchable(),
                TextColumn::make('triggerLog.id')
                    ->label('Sinkron Trigger')
                    ->badge()
                    ->placeholder('Pending')
                    ->formatStateUsing(fn ($state): string => $state ? "Trigger #{$state}" : 'Pending')
                    ->color(fn ($state): string => $state ? 'success' : 'gray'),
                TextColumn::make('ip_address')
                    ->label('IP')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('event')
                    ->label('Jenis Aksi')
                    ->options([
                        'LOGIN' => 'Login Admin',
                        'CREATE' => 'Tambah Data (CREATE)',
                        'UPDATE' => 'Ubah Data (UPDATE)',
                        'DELETE' => 'Hapus Data (DELETE)',
                    ]),
                SelectFilter::make('feature')
                    ->label('Fitur')
                    ->options([
                        'Autentikasi' => 'Autentikasi',
                        'Prestasi' => 'Prestasi',
                        'Dokumentasi Video' => 'Dokumentasi Video',
                        'Profil & Tentang' => 'Profil & Tentang',
                        'Struktur Organisasi' => 'Struktur Organisasi',
                        'Narahubung' => 'Narahubung',
                        'Pengaturan Situs' => 'Pengaturan Situs',
                        'Manajemen Pengguna' => 'Manajemen Pengguna',
                    ]),
                SelectFilter::make('user_role')
                    ->label('Role')
                    ->options([
                        'admin' => 'Admin',
                        'super_admin' => 'Super-Admin',
                    ]),
            ]);
    }
}
