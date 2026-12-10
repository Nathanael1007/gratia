<?php

namespace App\Filament\Widgets;

use App\Models\AdminActivityLog;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class AdminLoginHistoryWidget extends TableWidget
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
            ->heading('Riwayat Login Admin (Tersinkronisasi dengan Trigger Database)')
            ->query(
                AdminActivityLog::query()
                    ->with('triggerLog')
                    ->where('event', 'LOGIN')
                    ->orderByDesc('occurred_at')
                    ->limit(8)
            )
            ->columns([
                TextColumn::make('occurred_at')
                    ->label('Waktu Login')
                    ->dateTime('d M Y, H:i:s'),
                TextColumn::make('user_name')
                    ->label('Nama')
                    ->description(fn ($record): string => $record->user_email),
                TextColumn::make('user_role')
                    ->label('Role')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => $state === 'super_admin' ? 'Super-Admin' : 'Admin')
                    ->color(fn (string $state): string => $state === 'super_admin' ? 'danger' : 'warning'),
                TextColumn::make('ip_address')
                    ->label('Alamat IP'),
                TextColumn::make('triggerLog.id')
                    ->label('Sinkron Trigger')
                    ->badge()
                    ->placeholder('Pending')
                    ->formatStateUsing(fn ($state): string => $state ? "Trigger #{$state}" : 'Pending')
                    ->color(fn ($state): string => $state ? 'success' : 'gray'),
                TextColumn::make('description')
                    ->label('Detail')
                    ->wrap(),
            ])
            ->paginated(false);
    }
}
