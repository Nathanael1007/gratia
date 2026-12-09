<?php

use App\Models\Achievement;
use App\Models\DatabaseLog;
use App\Models\OrgMember;
use App\Services\ErrorReportingService;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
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

test('database level error trigger menolak tahun tidak valid di bawah 1991', function () {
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

    $this->assertDatabaseHas('database_logs', [
        'table_name' => 'error_logs',
        'action' => 'ERROR_EVENT',
        'level' => 'CRITICAL',
    ]);
});
