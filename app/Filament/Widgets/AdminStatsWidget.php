<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Achievements\AchievementResource;
use App\Filament\Resources\GalleryItems\GalleryItemResource;
use App\Models\Achievement;
use App\Models\GalleryItem;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class AdminStatsWidget extends StatsOverviewWidget
{
    protected static ?bool $isLazyLoaded = false;

    protected ?string $heading = 'Ringkasan Konten Admin';

    public static function canView(): bool
    {
        return auth()->user()?->isContentAdmin() ?? false;
    }

    protected function getStats(): array
    {
        $totalAchievements = Achievement::count();
        $publishedAchievements = Achievement::where('is_published', true)->count();
        $totalVideos = GalleryItem::count();
        $publishedVideos = GalleryItem::where('is_published', true)->count();

        return [
            Stat::make('Total Prestasi', $totalAchievements)
                ->description("{$publishedAchievements} prestasi tayang di website")
                ->descriptionIcon(Heroicon::OutlinedTrophy)
                ->color('primary')
                ->url(AchievementResource::getUrl('index')),
            Stat::make('Total Dokumentasi Video', $totalVideos)
                ->description("{$publishedVideos} video dokumentasi aktif")
                ->descriptionIcon(Heroicon::OutlinedVideoCamera)
                ->color('success')
                ->url(GalleryItemResource::getUrl('index')),
            Stat::make('Hak Akses Role', 'Admin Konten')
                ->description('Akses khusus modul Prestasi & Dokumentasi Video')
                ->descriptionIcon(Heroicon::OutlinedShieldCheck)
                ->color('warning'),
        ];
    }
}
