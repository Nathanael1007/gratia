<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\AdminActivityLogs\AdminActivityLogResource;
use App\Models\AdminActivityLog;
use Filament\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class AdminActivityFeedWidget extends TableWidget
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
            ->heading('Aktivitas Kegiatan Admin pada Fitur (Prestasi, Dokumentasi, dll)')
            ->query(
                AdminActivityLog::query()
                    ->whereIn('event', ['CREATE', 'UPDATE', 'DELETE'])
                    ->orderByDesc('occurred_at')
                    ->limit(10)
            )
            ->columns([
                TextColumn::make('occurred_at')
                    ->label('Waktu')
                    ->dateTime('d M Y, H:i:s'),
                TextColumn::make('user_name')
                    ->label('Admin'),
                TextColumn::make('event')
                    ->label('Aksi')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'CREATE' => 'success',
                        'UPDATE' => 'warning',
                        'DELETE' => 'danger',
                        default => 'gray',
                    }),
                TextColumn::make('feature')
                    ->label('Fitur')
                    ->badge()
                    ->color('primary'),
                TextColumn::make('description')
                    ->label('Kegiatan yang Dilakukan')
                    ->wrap(),
            ])
            ->headerActions([
                Action::make('view_all')
                    ->label('Lihat Semua Log')
                    ->url(AdminActivityLogResource::getUrl('index')),
            ])
            ->paginated(false);
    }
}
