<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Admin / Guru (Login via username: admin)
        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'name'     => 'Administrator Lab',
                'email'    => 'admin@gmail.com',
                'password' => Hash::make('admin123'),
                'role'     => 'admin',
            ]
        );

        // 2. Akun Siswa (Login via username: siswa)
        User::updateOrCreate(
            ['username' => 'siswa'],
            [
                'name'     => 'Siswa Praktik',
                'email'    => 'siswa@gmail.com',
                'password' => Hash::make('siswa123'),
                'role'     => 'siswa',
            ]
        );
    }
}