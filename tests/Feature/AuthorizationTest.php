<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

test('guest yang mengakses admin panel diarahkan ke halaman login', function () {
    $response = $this->get('/admin');

    $response->assertRedirect('/admin/login');
});

test('user dengan role member ditolak akses ke admin panel (403 forbidden)', function () {
    $member = User::factory()->create(['role' => 'member']);

    $response = $this->actingAs($member)->get('/admin');

    $response->assertStatus(403);
});

test('user dengan role admin dapat mengakses dashboard admin panel', function () {
    $admin = User::factory()->admin()->create();

    $response = $this->actingAs($admin)->get('/admin');

    $response->assertStatus(200);
});
