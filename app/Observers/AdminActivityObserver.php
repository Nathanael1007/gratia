<?php

namespace App\Observers;

use App\Models\Achievement;
use App\Models\AdminActivityLog;
use App\Models\ContactPerson;
use App\Models\GalleryItem;
use App\Models\OrgMember;
use App\Models\Profile;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;

class AdminActivityObserver
{
    public function created(Model $model): void
    {
        $this->record('CREATE', $model, [
            'attributes' => Arr::except($model->getAttributes(), ['password', 'remember_token']),
        ]);
    }

    public function updated(Model $model): void
    {
        $changes = Arr::except($model->getChanges(), ['updated_at', 'password', 'remember_token']);

        if ($changes === []) {
            return;
        }

        $original = [];
        foreach (array_keys($changes) as $key) {
            $original[$key] = $model->getOriginal($key);
        }

        $this->record('UPDATE', $model, [
            'old' => $original,
            'new' => $changes,
        ]);
    }

    public function deleted(Model $model): void
    {
        $this->record('DELETE', $model, [
            'deleted_attributes' => Arr::except($model->getAttributes(), ['password', 'remember_token']),
        ]);
    }

    private function record(string $event, Model $model, array $properties): void
    {
        $user = Auth::user();

        if (! $user instanceof User || ! $user->isAdmin()) {
            return;
        }

        $feature = $this->resolveFeature($model);
        $label = $this->resolveLabel($model);
        $verb = match ($event) {
            'CREATE' => 'menambahkan',
            'UPDATE' => 'memperbarui',
            'DELETE' => 'menghapus',
            default => strtolower($event),
        };

        $request = request();

        AdminActivityLog::create([
            'user_id' => $user->id,
            'user_name' => $user->name,
            'user_email' => $user->email,
            'user_role' => $user->role,
            'event' => $event,
            'feature' => $feature,
            'subject_type' => $model::class,
            'subject_id' => $model->getKey(),
            'subject_label' => $label,
            'description' => "{$user->name} {$verb} {$feature}: {$label}",
            'properties' => $properties,
            'ip_address' => $request?->ip(),
            'user_agent' => $request?->userAgent(),
            'occurred_at' => now(),
        ]);
    }

    private function resolveFeature(Model $model): string
    {
        return match ($model::class) {
            Achievement::class => 'Prestasi',
            GalleryItem::class => 'Dokumentasi Video',
            Profile::class => 'Profil & Tentang',
            OrgMember::class => 'Struktur Organisasi',
            ContactPerson::class => 'Narahubung',
            SiteSetting::class => 'Pengaturan Situs',
            User::class => 'Manajemen Pengguna',
            default => class_basename($model),
        };
    }

    private function resolveLabel(Model $model): string
    {
        return match (true) {
            $model instanceof Achievement => trim("{$model->title} ({$model->year})"),
            $model instanceof GalleryItem => (string) ($model->caption ?: "Video #{$model->getKey()}"),
            $model instanceof Profile => (string) ($model->title ?: "Profil #{$model->getKey()}"),
            $model instanceof OrgMember => (string) ($model->name ?: "Pengurus #{$model->getKey()}"),
            $model instanceof ContactPerson => (string) ($model->name ?: "Narahubung #{$model->getKey()}"),
            $model instanceof SiteSetting => (string) ($model->label ?: $model->key),
            $model instanceof User => "{$model->name} ({$model->email})",
            default => class_basename($model)." #{$model->getKey()}",
        };
    }
}
