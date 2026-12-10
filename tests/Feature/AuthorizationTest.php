<?php

use App\Filament\Resources\Achievements\AchievementResource;
use App\Filament\Resources\AdminActivityLogs\AdminActivityLogResource;
use App\Filament\Resources\ContactPeople\ContactPersonResource;
use App\Filament\Resources\DatabaseLogs\DatabaseLogResource;
use App\Filament\Resources\ErrorLogs\ErrorLogResource;
use App\Filament\Resources\GalleryItems\GalleryItemResource;
use App\Filament\Resources\OrgMembers\OrgMemberResource;
use App\Filament\Resources\Profiles\ProfileResource;
use App\Filament\Resources\SiteSettings\SiteSettingResource;
use App\Filament\Resources\Users\UserResource;
use App\Models\Achievement;
use App\Models\AdminActivityLog;
use App\Models\GalleryItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

test('guest yang mengakses website publik read-only berhasil tanpa login dan mengakses admin diarahkan ke login', function () {
    $this->get('/')->assertStatus(200);
    $this->get('/admin')->assertRedirect('/admin/login');
});

test('user dengan role guest atau member ditolak akses ke admin panel (403 forbidden)', function () {
    $guest = User::factory()->guest()->create();
    $member = User::factory()->create(['role' => 'member']);

    $this->actingAs($guest)->get('/admin')->assertStatus(403);
    $this->actingAs($member)->get('/admin')->assertStatus(403);
});

test('user dengan role admin mendapat dasbor admin konten dan hanya bisa mengakses prestasi & dokumentasi', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->get('/admin')
        ->assertStatus(200)
        ->assertSee('Dasbor Admin Konten');

    // Fitur yang dimiliki Admin Konten
    $this->actingAs($admin)->get(AchievementResource::getUrl('index'))->assertStatus(200);
    $this->actingAs($admin)->get(AchievementResource::getUrl('create'))->assertStatus(200);
    $this->actingAs($admin)->get(GalleryItemResource::getUrl('index'))->assertStatus(200);
    $this->actingAs($admin)->get(GalleryItemResource::getUrl('create'))->assertStatus(200);

    // Fitur Super-Admin diblokir untuk role Admin
    $this->actingAs($admin)->get(ProfileResource::getUrl('index'))->assertStatus(403);
    $this->actingAs($admin)->get(OrgMemberResource::getUrl('index'))->assertStatus(403);
    $this->actingAs($admin)->get(ContactPersonResource::getUrl('index'))->assertStatus(403);
    $this->actingAs($admin)->get(SiteSettingResource::getUrl('index'))->assertStatus(403);
    $this->actingAs($admin)->get(AdminActivityLogResource::getUrl('index'))->assertStatus(403);
    $this->actingAs($admin)->get(DatabaseLogResource::getUrl('index'))->assertStatus(403);
    $this->actingAs($admin)->get(ErrorLogResource::getUrl('index'))->assertStatus(403);
    $this->actingAs($admin)->get(UserResource::getUrl('index'))->assertStatus(403);
});

test('user dengan role super_admin mendapat dasbor super-admin dan dapat mengakses seluruh modul log dan fitur', function () {
    $superAdmin = User::factory()->superAdmin()->create();

    $this->actingAs($superAdmin)
        ->get('/admin')
        ->assertStatus(200)
        ->assertSee('Dasbor Super-Admin');

    $this->actingAs($superAdmin)->get(AdminActivityLogResource::getUrl('index'))->assertStatus(200);
    $this->actingAs($superAdmin)->get(DatabaseLogResource::getUrl('index'))->assertStatus(200);
    $this->actingAs($superAdmin)->get(ErrorLogResource::getUrl('index'))->assertStatus(200);
    $this->actingAs($superAdmin)->get(UserResource::getUrl('index'))->assertStatus(200);
    $this->actingAs($superAdmin)->get(AchievementResource::getUrl('index'))->assertStatus(200);
    $this->actingAs($superAdmin)->get(GalleryItemResource::getUrl('index'))->assertStatus(200);
    $this->actingAs($superAdmin)->get(ProfileResource::getUrl('index'))->assertStatus(200);
    $this->actingAs($superAdmin)->get(OrgMemberResource::getUrl('index'))->assertStatus(200);
    $this->actingAs($superAdmin)->get(ContactPersonResource::getUrl('index'))->assertStatus(200);
    $this->actingAs($superAdmin)->get(SiteSettingResource::getUrl('index'))->assertStatus(200);
});

test('login admin dan aktivitas create update delete prestasi & dokumentasi tercatat otomatis serta tersinkron trigger', function () {
    $admin = User::factory()->admin()->create([
        'name' => 'Admin Konten Uji',
        'email' => 'admin.uji@gratiachoir.com',
    ]);

    Auth::login($admin);

    expect(AdminActivityLog::where('user_id', $admin->id)->where('event', 'LOGIN')->count())->toBe(1);

    $achievement = Achievement::create([
        'title' => 'Lomba Paduan Suara Nusantara',
        'year' => 2025,
        'level' => 'nasional',
        'organizer' => 'Kemendikbud',
        'rank' => 'Gold Medal',
        'is_published' => true,
    ]);

    $achievement->update(['rank' => 'Winner Category']);

    $gallery = GalleryItem::create([
        'title' => 'Konser Tahunan 2025',
        'type' => 'video',
        'category' => '2025 • Konser',
        'youtube_url' => 'https://youtu.be/LEnaVQB81gA',
        'order' => 1,
        'is_published' => true,
    ]);

    $gallery->delete();

    $logs = AdminActivityLog::where('user_id', $admin->id)->with('triggerLog')->get();

    expect($logs->where('event', 'LOGIN')->first()?->feature)->toBe('Autentikasi')
        ->and($logs->where('event', 'CREATE')->where('feature', 'Prestasi')->count())->toBe(1)
        ->and($logs->where('event', 'UPDATE')->where('feature', 'Prestasi')->count())->toBe(1)
        ->and($logs->where('event', 'CREATE')->where('feature', 'Dokumentasi Video')->count())->toBe(1)
        ->and($logs->where('event', 'DELETE')->where('feature', 'Dokumentasi Video')->count())->toBe(1);

    foreach ($logs as $log) {
        expect($log->triggerLog)->not->toBeNull();
    }

    $superAdmin = User::factory()->superAdmin()->create();
    $this->actingAs($superAdmin)
        ->get('/admin')
        ->assertStatus(200)
        ->assertSee('Admin Konten Uji')
        ->assertSee('Lomba Paduan Suara Nusantara')
        ->assertSee('Trigger #');
});
