<?php

namespace App\Filament\Pages;

use App\Filament\Resources\Achievements\AchievementResource;
use App\Filament\Resources\AdminActivityLogs\AdminActivityLogResource;
use App\Filament\Resources\DatabaseLogs\DatabaseLogResource;
use App\Filament\Resources\GalleryItems\GalleryItemResource;
use App\Filament\Resources\Users\UserResource;
use App\Filament\Widgets\AdminActivityFeedWidget;
use App\Filament\Widgets\AdminLoginHistoryWidget;
use App\Filament\Widgets\AdminStatsWidget;
use App\Filament\Widgets\DatabaseTriggerLogWidget;
use App\Filament\Widgets\RecentAchievementsWidget;
use App\Filament\Widgets\RecentGalleryVideosWidget;
use App\Filament\Widgets\SuperAdminStatsWidget;
use Filament\Actions\Action;
use Filament\Pages\Dashboard as BaseDashboard;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\AccountWidget;
use Illuminate\Contracts\Support\Htmlable;

class Dashboard extends BaseDashboard
{
    public function getTitle(): string|Htmlable
    {
        $user = auth()->user();

        if ($user?->isSuperAdmin()) {
            return 'Dasbor Super-Admin';
        }

        return 'Dasbor Admin Konten';
    }

    public function getSubheading(): string|Htmlable|null
    {
        $user = auth()->user();

        if ($user?->isSuperAdmin()) {
            return 'Monitoring login Admin, aktivitas fitur konten, serta sinkronisasi penuh dengan Database SQL Trigger.';
        }

        return 'Kelola publikasi Prestasi dan Dokumentasi Video Gratia Choir.';
    }

    protected function getHeaderActions(): array
    {
        $user = auth()->user();

        if ($user?->isSuperAdmin()) {
            return [
                Action::make('activity_logs')
                    ->label('Log Aktivitas Admin')
                    ->icon(Heroicon::OutlinedClipboardDocumentList)
                    ->color('primary')
                    ->url(AdminActivityLogResource::getUrl('index')),
                Action::make('trigger_logs')
                    ->label('Log Trigger Database')
                    ->icon(Heroicon::OutlinedCircleStack)
                    ->color('gray')
                    ->url(DatabaseLogResource::getUrl('index')),
                Action::make('manage_users')
                    ->label('Kelola Pengguna')
                    ->icon(Heroicon::OutlinedUsers)
                    ->color('gray')
                    ->url(UserResource::getUrl('index')),
            ];
        }

        return [
            Action::make('add_achievement')
                ->label('+ Tambah Prestasi')
                ->icon(Heroicon::OutlinedTrophy)
                ->color('primary')
                ->url(AchievementResource::getUrl('create')),
            Action::make('add_gallery')
                ->label('+ Tambah Dokumentasi')
                ->icon(Heroicon::OutlinedVideoCamera)
                ->color('gray')
                ->url(GalleryItemResource::getUrl('create')),
        ];
    }

    public function getWidgets(): array
    {
        $user = auth()->user();

        if ($user?->isSuperAdmin()) {
            return [
                AccountWidget::class,
                SuperAdminStatsWidget::class,
                AdminLoginHistoryWidget::class,
                AdminActivityFeedWidget::class,
                DatabaseTriggerLogWidget::class,
            ];
        }

        return [
            AccountWidget::class,
            AdminStatsWidget::class,
            RecentAchievementsWidget::class,
            RecentGalleryVideosWidget::class,
        ];
    }
}
