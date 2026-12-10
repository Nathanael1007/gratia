<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\AdminActivityLogs\AdminActivityLogResource;
use App\Filament\Resources\Users\UserResource;
use App\Models\Achievement;
use App\Models\AdminActivityLog;
use App\Models\GalleryItem;
use App\Models\User;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class SuperAdminStatsWidget extends StatsOverviewWidget
{
    protected static ?bool $isLazyLoaded = false;

    protected ?string $heading = 'Monitoring Keamanan & Aktivitas Admin';

    public static function canView(): bool
    {
        return auth()->user()?->isSuperAdmin() ?? false;
    }

    protected function getStats(): array
    {
        $totalLogins = AdminActivityLog::where('event', 'LOGIN')
            ->where('user_role', 'admin')
            ->count();

        $totalAdminActions = AdminActivityLog::whereIn('event', ['CREATE', 'UPDATE', 'DELETE'])
            ->where('user_role', 'admin')
            ->count();

        $adminUsersCount = User::where('role', 'admin')->count();
        $publishedTotal = Achievement::where('is_published', true)->count() + GalleryItem::where('is_published', true)->count();

        return [
            Stat::make('Akun Admin Konten', $adminUsersCount)
                ->description('Kelola akun Admin, Super-Admin & Guest')
                ->descriptionIcon(Heroicon::OutlinedUsers)
                ->color('primary')
                ->url(UserResource::getUrl('index')),
            Stat::make('Total Login Admin', $totalLogins)
                ->description('Riwayat autentikasi user role Admin')
                ->descriptionIcon(Heroicon::OutlinedKey)
                ->color('info')
                ->url(AdminActivityLogResource::getUrl('index')),
            Stat::make('Aktivitas Fitur Admin', $totalAdminActions)
                ->description('Create / Update / Delete oleh Admin')
                ->descriptionIcon(Heroicon::OutlinedClipboardDocumentList)
                ->color('warning')
                ->url(AdminActivityLogResource::getUrl('index')),
            Stat::make('Konten Publik Aktif', $publishedTotal)
                ->description('Total Prestasi + Dokumentasi tayang')
                ->descriptionIcon(Heroicon::OutlinedShieldCheck)
                ->color('success'),
        ];
    }
}
