<?php

use App\Models\DatabaseLog;
use App\Models\ErrorLog;
use App\Services\ErrorReportingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

test('error reporting service menyimpan exception ke tabel error_logs dan trigger ke database_logs', function () {
    $request = Request::create('/prestasi', 'POST', [
        'title' => 'Test Input',
        'password' => 'rahasia123',
        '_token' => 'secret-csrf',
    ]);

    $exception = new RuntimeException('Simulasi kegagalan layanan');
    $log = app(ErrorReportingService::class)->report($exception, $request, 'error');

    expect($log)->not->toBeNull();
    expect($log->level)->toBe('error');
    expect($log->exception_class)->toBe(RuntimeException::class);
    expect($log->message)->toBe('Simulasi kegagalan layanan');
    expect($log->url)->toContain('/prestasi');
    expect($log->context['input']['title'])->toBe('Test Input');
    expect($log->context['input'])->not->toHaveKey('password');
    expect($log->context['input'])->not->toHaveKey('_token');

    // Trigger on error_logs automatically mirrors error event into database_logs
    $dbLog = DatabaseLog::where('table_name', 'error_logs')
        ->where('action', 'ERROR_EVENT')
        ->where('record_id', $log->id)
        ->first();

    expect($dbLog)->not->toBeNull();
    expect($dbLog->level)->toBe('ERROR');
    expect($dbLog->message)->toBe('Simulasi kegagalan layanan');
});

test('error reporting service mencatat pesan operasional dengan aman', function () {
    $log = app(ErrorReportingService::class)->reportMessage(
        'warning',
        'Percobaan akses dengan parameter tidak valid',
        ['module' => 'GalleryItem']
    );

    expect($log)->toBeInstanceOf(ErrorLog::class);
    expect($log->level)->toBe('warning');
    expect($log->context['module'])->toBe('GalleryItem');
});

test('global exception handler otomatis melaporkan exception via error reporting service', function () {
    $exception = new InvalidArgumentException('Parameter route bermasalah');

    report($exception);

    $this->assertDatabaseHas('error_logs', [
        'exception_class' => InvalidArgumentException::class,
        'message' => 'Parameter route bermasalah',
    ]);
});
