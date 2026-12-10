<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\AdminActivityLogs\AdminActivityLogResource;
use App\Filament\Resources\DatabaseLogs\DatabaseLogResource;
use App\Filament\Resources\Users\UserResource;
use App\Models\AdminActivityLog;
use App\Models\DatabaseLog;
use App\Models\User;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class SuperAdminStatsWidget extends StatsOverviewWidget
{
    protected static ?bool $isLazyLoaded = false;

    protected ?string $heading = 'Monitoring Keamanan, Aktivitas Admin & Sinkronisasi Trigger Database';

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
        $totalTriggerLogs = DatabaseLog::count();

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
            Stat::make('Log Trigger Tersinkron', $totalTriggerLogs)
                ->description('Seluruh log & mutasi tercatat via SQL Trigger')
                ->descriptionIcon(Heroicon::OutlinedCircleStack)
                ->color('success')
                ->url(DatabaseLogResource::getUrl('index')),
        ];
    }
}
