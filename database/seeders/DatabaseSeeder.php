<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@dynagear.co.id'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('password123'),
                'role' => 'admin', // sesuaikan dengan role yang dipakai aplikasi
                // 'company_id' => 1, // aktifkan dan sesuaikan jika memakai relasi company
            ]
        );
    }
}