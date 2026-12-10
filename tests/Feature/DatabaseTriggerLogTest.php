<?php

use App\Models\Achievement;
use App\Models\AdminActivityLog;
use App\Models\ContactPerson;
use App\Models\DatabaseLog;
use App\Models\ErrorLog;
use App\Models\GalleryItem;
use App\Models\OrgMember;
use App\Models\Profile;
use App\Models\SiteSetting;
use App\Models\User;
use App\Services\ErrorReportingService;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

test('sql trigger mencatat operasi insert, update, dan delete achievements ke database_logs', function () {
    $achievement = Achievement::create([
        'title' => 'Gold Medal Bali Choir Festival',
        'year' => 2024,
        'level' => 'internasional',
        'is_published' => true,
    ]);

    $insertLog = DatabaseLog::where('table_name', 'achievements')
        ->where('action', 'INSERT')
        ->where('record_id', $achievement->id)
        ->first();

    expect($insertLog)->not->toBeNull();
    expect($insertLog->level)->toBe('INFO');
    expect($insertLog->new_data['title'])->toBe('Gold Medal Bali Choir Festival');

    $achievement->update(['title' => 'Grand Prix Bali Choir Festival']);

    $updateLog = DatabaseLog::where('table_name', 'achievements')
        ->where('action', 'UPDATE')
        ->where('record_id', $achievement->id)
        ->first();

    expect($updateLog)->not->toBeNull();
    expect($updateLog->old_data['title'])->toBe('Gold Medal Bali Choir Festival');
    expect($updateLog->new_data['title'])->toBe('Grand Prix Bali Choir Festival');

    $id = $achievement->id;
    $achievement->delete();

    $deleteLog = DatabaseLog::where('table_name', 'achievements')
        ->where('action', 'DELETE')
        ->where('record_id', $id)
        ->first();

    expect($deleteLog)->not->toBeNull();
    expect($deleteLog->level)->toBe('WARNING');
    expect($deleteLog->old_data['title'])->toBe('Grand Prix Bali Choir Festival');
});

test('sql trigger mencatat perubahan data org_members ke database_logs', function () {
    $member = OrgMember::create([
        'name' => 'Thea Atra Vania',
        'position' => 'Ketua Umum',
        'order' => 1,
        'is_published' => true,
    ]);

    $this->assertDatabaseHas('database_logs', [
        'table_name' => 'org_members',
        'action' => 'INSERT',
        'record_id' => $member->id,
    ]);
});

test('database level error trigger menolak tahun tidak valid di bawah 1991 dan menyinkronkan error_logs ke database_logs', function () {
    $caughtException = null;

    try {
        Achievement::create([
            'title' => 'Data Tahun Tidak Valid',
            'year' => 1850,
            'level' => 'nasional',
            'is_published' => true,
        ]);
    } catch (QueryException $e) {
        $caughtException = $e;
        app(ErrorReportingService::class)->report($e, null, 'critical');
    }

    expect($caughtException)->toBeInstanceOf(QueryException::class);
    expect($caughtException->getMessage())->toContain('DB_TRIGGER_ERROR');

    $this->assertDatabaseMissing('achievements', [
        'title' => 'Data Tahun Tidak Valid',
    ]);

    $errorLog = ErrorLog::latest('id')->first();
    expect($errorLog)->not->toBeNull();
    expect($errorLog->triggerLog)->not->toBeNull();
    expect($errorLog->triggerLog->action)->toBe('ERROR_EVENT');
    expect($errorLog->triggerLog->level)->toBe('CRITICAL');
});

test('sql trigger menyinkronkan setiap admin_activity_logs (login, create, update, delete) dan gallery_items ke database_logs', function () {
    $admin = User::factory()->admin()->create([
        'name' => 'Admin Trigger Test',
        'email' => 'trigger.admin@gratiachoir.com',
    ]);

    // User INSERT trigger
    $this->assertDatabaseHas('database_logs', [
        'table_name' => 'users',
        'action' => 'INSERT',
        'record_id' => $admin->id,
    ]);

    // Admin LOGIN -> admin_activity_logs -> SQL trigger -> database_logs (ADMIN_LOGIN)
    Auth::login($admin);

    $loginLog = AdminActivityLog::where('user_id', $admin->id)->where('event', 'LOGIN')->first();
    expect($loginLog)->not->toBeNull();
    expect($loginLog->triggerLog)->not->toBeNull();
    expect($loginLog->triggerLog->action)->toBe('ADMIN_LOGIN');

    // Admin CRUD pada Dokumentasi Video (gallery_items) -> menyinkronkan baik tabel gallery_items maupun admin_activity_logs
    $video = GalleryItem::create([
        'title' => 'Baltic Sea Choir Competition 2023',
        'type' => 'video',
        'category' => '2023 • Internasional',
        'youtube_url' => 'https://youtu.be/LEnaVQB81gA',
        'order' => 1,
        'is_published' => true,
    ]);

    $video->update(['title' => '6th International Baltic Sea Choir Competition 2023']);
    $videoId = $video->id;
    $video->delete();

    // Tabel gallery_items tercatat di database_logs oleh SQL trigger
    expect(DatabaseLog::where('table_name', 'gallery_items')->where('record_id', $videoId)->pluck('action')->all())
        ->toEqual(['INSERT', 'UPDATE', 'DELETE']);

    // Semua admin_activity_logs tersinkron 1-ke-1 dengan database_logs melalui SQL trigger
    $activityLogs = AdminActivityLog::where('user_id', $admin->id)->with('triggerLog')->get();
    expect($activityLogs)->toHaveCount(4);

    foreach ($activityLogs as $log) {
        expect($log->triggerLog)->not->toBeNull()
            ->and($log->triggerLog->action)->toBe('ADMIN_'.$log->event);
    }
});

test('sql trigger menyinkronkan profiles, contact_persons, site_settings, dan perubahan role users tanpa spam remember_token', function () {
    $profile = Profile::create([
        'section' => 'vision',
        'title' => 'Visi Gratia Choir',
        'body' => 'Bernyanyi bagi kemuliaan Tuhan.',
        'order' => 1,
        'is_published' => true,
    ]);
    $profile->update(['title' => 'Visi & Semangat Gratia Choir']);
    $profileId = $profile->id;
    $profile->delete();

    expect(DatabaseLog::where('table_name', 'profiles')->where('record_id', $profileId)->pluck('action')->all())
        ->toEqual(['INSERT', 'UPDATE', 'DELETE']);

    $contact = ContactPerson::create([
        'name' => 'Humas Gratia',
        'position' => 'Divisi Humas',
        'whatsapp' => '6281234567890',
        'order' => 1,
    ]);
    $contact->update(['position' => 'Koordinator Humas']);
    $contactId = $contact->id;
    $contact->delete();

    expect(DatabaseLog::where('table_name', 'contact_persons')->where('record_id', $contactId)->pluck('action')->all())
        ->toEqual(['INSERT', 'UPDATE', 'DELETE']);

    $setting = SiteSetting::create([
        'key' => 'tagline',
        'value' => 'Singing for His Grace',
    ]);
    $setting->update(['value' => 'Singing for His Grace - SCU']);
    $settingId = $setting->id;
    $setting->delete();

    expect(DatabaseLog::where('table_name', 'site_settings')->where('record_id', $settingId)->pluck('action')->all())
        ->toEqual(['INSERT', 'UPDATE', 'DELETE']);

    // Perubahan remember_token saja tidak memicu log UPDATE user palsu
    $user = User::factory()->guest()->create();
    $user->forceFill(['remember_token' => 'newtoken123'])->save();

    expect(DatabaseLog::where('table_name', 'users')->where('record_id', $user->id)->where('action', 'UPDATE')->count())
        ->toBe(0);

    // Perubahan role memicu log UPDATE user via SQL trigger
    $user->update(['role' => 'admin']);

    expect(DatabaseLog::where('table_name', 'users')->where('record_id', $user->id)->where('action', 'UPDATE')->count())
        ->toBe(1);
});
