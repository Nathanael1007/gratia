<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\GalleryItems\GalleryItemResource;
use App\Models\GalleryItem;
use Filament\Actions\Action;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class RecentGalleryVideosWidget extends TableWidget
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
            ->heading('Daftar Dokumentasi Video Terbaru')
            ->query(
                GalleryItem::query()->orderBy('order')->orderByDesc('id')->limit(5)
            )
            ->columns([
                TextColumn::make('title')
                    ->label('Judul Video Dokumentasi')
                    ->limit(50),
                TextColumn::make('category')
                    ->label('Kategori / Tahun')
                    ->badge(),
                TextColumn::make('youtube_url')
                    ->label('Tautan YouTube')
                    ->limit(40),
                IconColumn::make('is_published')
                    ->label('Tayang')
                    ->boolean(),
            ])
            ->headerActions([
                Action::make('create_gallery')
                    ->label('Tambah Dokumentasi')
                    ->url(GalleryItemResource::getUrl('create')),
            ])
            ->paginated(false);
    }
}
