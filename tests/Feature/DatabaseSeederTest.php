<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class DatabaseSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_creates_admin_with_admin_role_and_no_default_password(): void
    {
        $this->seed(DatabaseSeeder::class);

        $admin = User::where('username', 'admin')->first();

        $this->assertNotNull($admin);
        $this->assertSame('admin', $admin->role);
        $this->assertFalse(Hash::check('admin123', $admin->password));
        $this->assertDatabaseMissing('users', ['username' => 'siswa']); // demo hanya di environment local
    }

    public function test_reseeding_keeps_existing_admin_password(): void
    {
        $this->seed(DatabaseSeeder::class);
        $hash = User::where('username', 'admin')->value('password');

        $this->seed(DatabaseSeeder::class);

        $this->assertSame($hash, User::where('username', 'admin')->value('password'));
    }
}
