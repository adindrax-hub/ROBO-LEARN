<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Membuat akun admin awal.
     * - Password dibaca dari SEED_ADMIN_PASSWORD (.env); jika kosong dibuat acak dan ditampilkan SEKALI.
     * - Menjalankan seeder lagi TIDAK mengubah password admin yang sudah ada (kecuali SEED_ADMIN_PASSWORD diisi).
     * - Akun demo siswa hanya dibuat di environment "local".
     */
    public function run(): void
    {
        $this->seedAccount(
            username: 'admin',
            name: 'Administrator Lab',
            email: env('SEED_ADMIN_EMAIL') ?: 'admin@robolearn.local',
            role: 'admin',
            password: env('SEED_ADMIN_PASSWORD') ?: null,
        );

        if (app()->environment('local')) {
            $this->seedAccount(
                username: 'siswa',
                name: 'Siswa Praktik (demo)',
                email: 'siswa@robolearn.local',
                role: 'siswa',
                password: env('SEED_DEMO_PASSWORD') ?: null,
            );
        }
    }

    private function seedAccount(string $username, string $name, string $email, string $role, ?string $password): void
    {
        $user = User::firstOrNew(['username' => $username]);
        $isNew = ! $user->exists;

        // forceFill: kolom `role` sengaja tidak masuk $fillable (mencegah mass assignment)
        $user->forceFill([
            'name' => $name,
            'email' => $user->email ?: $email,
            'role' => $role,
            'email_verified_at' => $user->email_verified_at ?? now(),
        ]);

        $generated = null;
        if ($isNew || $password) {
            $generated = $password ?: Str::password(14, symbols: false);
            $user->password = $generated; // cast 'hashed' di model meng-hash otomatis
        }

        $user->save();

        if ($generated !== null && ! $password) {
            $this->command?->warn("Akun {$username} dibuat. Password (catat sekarang, tidak ditampilkan lagi): {$generated}");
        }
    }
}
