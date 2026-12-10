<?php

use App\Models\Achievement;
use App\Models\OrgMember;
use App\Models\Profile;
use App\Models\SiteSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

test('halaman utama merespons 200 ok', function () {
    SiteSetting::set('tagline', 'Singing for His Grace');

    $response = $this->get('/');

    $response->assertStatus(200);
    $response->assertSee('Gratia Choir');
    $response->assertSee('Singing for His Grace');
});

test('halaman tentang kami merespons 200 ok', function () {
    SiteSetting::set('tagline', 'Singing for His Grace');

    Profile::create([
        'section' => 'history',
        'title' => 'Sejarah Gratia Choir',
        'body' => 'Didirikan pada tahun 1991.',
        'is_published' => true,
    ]);

    $response = $this->get('/tentang');

    $response->assertStatus(200);
    $response->assertSee('Sejarah Gratia Choir');
    $response->assertSee('Visi, Misi & Karakter');
});

test('hanya konten is_published yang tampil di halaman publik', function () {
    SiteSetting::set('tagline', 'Singing for His Grace');

    $publishedAchievement = Achievement::create([
        'title' => 'Prestasi Terbit Nasional',
        'year' => 2025,
        'level' => 'nasional',
        'is_published' => true,
    ]);

    $draftAchievement = Achievement::create([
        'title' => 'Prestasi Rahasia Belum Terbit',
        'year' => 2025,
        'level' => 'nasional',
        'is_published' => false,
    ]);

    $response = $this->get('/prestasi');

    $response->assertStatus(200);
    $response->assertSee('Prestasi Terbit Nasional');
    $response->assertDontSee('Prestasi Rahasia Belum Terbit');
});

test('halaman prestasi menampilkan prestasi berdasarkan tahun terbaru tanpa section milestone', function () {
    SiteSetting::set('tagline', 'Singing for His Grace');

    Achievement::create([
        'title' => 'Kompetisi Tahun 2023',
        'year' => 2023,
        'level' => 'internasional',
        'is_published' => true,
    ]);

    Achievement::create([
        'title' => 'Kompetisi Tahun 2025',
        'year' => 2025,
        'level' => 'internasional',
        'is_published' => true,
    ]);

    $response = $this->get('/prestasi');

    $response->assertStatus(200);
    $response->assertSeeInOrder(['Kompetisi Tahun 2025', 'Kompetisi Tahun 2023']);
    $response->assertDontSee('Milestone Bersejarah');
});

test('tree organisasi tampil dengan hierarki pembina dan ketua', function () {
    SiteSetting::set('tagline', 'Singing for His Grace');

    $pembina = OrgMember::create([
        'name' => 'Nama Pembina',
        'position' => 'Pembina',
        'order' => 1,
        'is_published' => true,
    ]);

    $ketua = OrgMember::create([
        'parent_id' => $pembina->id,
        'name' => 'Nama Ketua',
        'position' => 'Ketua',
        'order' => 1,
        'is_published' => true,
    ]);

    $response = $this->get('/struktur');

    $response->assertStatus(200);
    $response->assertSee('Nama Pembina');
    $response->assertSee('Nama Ketua');
});

test('halaman dokumentasi merespons 200 ok', function () {
    SiteSetting::set('tagline', 'Singing for His Grace');

    $response = $this->get('/dokumentasi');

    $response->assertStatus(200);
    $response->assertSee('Dokumentasi');
    $response->assertSee('Galeri Video Penampilan');
});

test('halaman sitemap xml dapat diakses', function () {
    $response = $this->get('/sitemap.xml');

    $response->assertStatus(200);
});

test('halaman admin panel login dapat diakses', function () {
    $response = $this->get('/admin/login');

    $response->assertStatus(200);
});

test('halaman publik mengirim header keamanan http dan bebas script eksternal tanpa sri', function () {
    $response = $this->get('/');

    $response->assertStatus(200);
    $response->assertHeader('X-Content-Type-Options', 'nosniff');
    $response->assertHeader('X-Frame-Options', 'DENY');
    $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
    $response->assertHeader('Cross-Origin-Opener-Policy', 'same-origin-allow-popups');
    $csp = $response->headers->get('Content-Security-Policy');
    expect($csp)->toContain("script-src 'self'")
        ->toContain("frame-ancestors 'none'");
    $response->assertDontSee('cdn.jsdelivr.net/npm/alpinejs');
    $response->assertDontSee('instagram.com/embed.js');
});
