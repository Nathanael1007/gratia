<?php

namespace App\Listeners;

use App\Models\AdminActivityLog;
use App\Models\User;
use Illuminate\Auth\Events\Login;

class LogAdminLogin
{
    public function handle(Login $event): void
    {
        $user = $event->user;

        if (! $user instanceof User || ! $user->isAdmin()) {
            return;
        }

        $roleLabel = $user->isSuperAdmin() ? 'Super-Admin' : 'Admin';
        $request = request();

        AdminActivityLog::create([
            'user_id' => $user->id,
            'user_name' => $user->name,
            'user_email' => $user->email,
            'user_role' => $user->role,
            'event' => 'LOGIN',
            'feature' => 'Autentikasi',
            'subject_type' => User::class,
            'subject_id' => $user->id,
            'subject_label' => "{$user->name} ({$roleLabel})",
            'description' => "{$user->name} ({$user->email}) login sebagai {$roleLabel} ke panel admin.",
            'properties' => [
                'guard' => $event->guard,
                'remember' => $event->remember,
            ],
            'ip_address' => $request?->ip(),
            'user_agent' => $request?->userAgent(),
            'occurred_at' => now(),
        ]);
    }
}
