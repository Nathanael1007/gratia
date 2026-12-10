<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'superadmin@gratiachoir.com'],
            [
                'name' => 'Super Admin Gratia Choir',
                'password' => Hash::make('password'),
                'role' => 'super_admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'admin@gratiachoir.com'],
            [
                'name' => 'Admin Gratia Choir',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );
    }
}
