<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Achievements\AchievementResource;
use App\Models\Achievement;
use Filament\Actions\Action;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class RecentAchievementsWidget extends TableWidget
{
    protected static ?bool $isLazyLoaded = false;

    protected int|string|array $columnSpan = 'full';

    public static function canView(): bool
    {
        return auth()->user()?->isContentAdmin() ?? false;
    }

    public function table(Table $table): Table
    {
        return $table
            ->heading('Daftar Prestasi Terbaru')
            ->query(
                Achievement::query()->orderByDesc('year')->orderByDesc('id')->limit(5)
            )
            ->columns([
                TextColumn::make('title')
                    ->label('Kompetisi / Penghargaan')
                    ->searchable(),
                TextColumn::make('year')
                    ->label('Tahun'),
                TextColumn::make('level')
                    ->label('Tingkat')
                    ->badge(),
                TextColumn::make('rank')
                    ->label('Capaian'),
                IconColumn::make('is_published')
                    ->label('Tayang')
                    ->boolean(),
            ])
            ->headerActions([
                Action::make('create_achievement')
                    ->label('Tambah Prestasi')
                    ->url(AchievementResource::getUrl('create')),
            ])
            ->paginated(false);
    }
}
