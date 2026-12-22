<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->admin()->create();
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get(route('users.index'))->assertRedirect(route('login'));
    }

    public function test_non_admin_cannot_manage_users(): void
    {
        foreach ([User::factory()->create(), User::factory()->guru()->create()] as $user) {
            $this->actingAs($user)->get(route('users.index'))->assertRedirect(route('dashboard'));
            $this->actingAs($user)->post(route('users.store'), [
                'name' => 'Penyusup', 'username' => 'penyusup', 'role' => 'admin',
            ])->assertRedirect(route('dashboard'));
        }

        $this->assertDatabaseMissing('users', ['username' => 'penyusup']);
    }

    public function test_admin_can_view_user_list(): void
    {
        $this->actingAs($this->admin())
            ->get(route('users.index'))
            ->assertOk()
            ->assertSee('Kelola Pengguna');
    }

    public function test_admin_can_create_user_with_generated_password(): void
    {
        $response = $this->actingAs($this->admin())->post(route('users.store'), [
            'name'     => 'Budi Santoso',
            'username' => ' Budi01 ',   // dinormalisasi: trim + huruf kecil
            'role'     => 'siswa',
        ]);

        $response->assertSessionHas('credentials');
        $this->assertDatabaseHas('users', [
            'username' => 'budi01',
            'role'     => 'siswa',
            'email'    => 'budi01@robolearn.local',
        ]);

        $credential = session('credentials')[0];
        $this->assertSame(10, strlen($credential['password']));
        $this->assertTrue(Hash::check($credential['password'], User::where('username', 'budi01')->value('password')));
    }

    public function test_duplicate_username_and_invalid_role_are_rejected(): void
    {
        User::factory()->create(['username' => 'budi01']);
        $admin = $this->admin();

        $this->actingAs($admin)
            ->post(route('users.store'), ['name' => 'Budi', 'username' => 'budi01', 'role' => 'siswa'])
            ->assertSessionHasErrors('username');

        $this->actingAs($admin)
            ->post(route('users.store'), ['name' => 'Andi', 'username' => 'andi01', 'role' => 'superuser'])
            ->assertSessionHasErrors('role');

        $this->assertDatabaseMissing('users', ['username' => 'andi01']);
    }

    public function test_admin_can_reset_password(): void
    {
        $target = User::factory()->create();
        $oldHash = $target->password;

        $this->actingAs($this->admin())
            ->post(route('users.reset', $target))
            ->assertSessionHas('credentials');

        $this->assertNotSame($oldHash, $target->fresh()->password);
    }

    public function test_admin_can_change_role_of_other_user_but_not_own(): void
    {
        $admin = $this->admin();
        $target = User::factory()->create();

        $this->actingAs($admin)->patch(route('users.role', $target), ['role' => 'guru']);
        $this->assertDatabaseHas('users', ['id' => $target->id, 'role' => 'guru']);

        $this->actingAs($admin)->patch(route('users.role', $admin), ['role' => 'siswa'])
            ->assertSessionHas('error');
        $this->assertDatabaseHas('users', ['id' => $admin->id, 'role' => 'admin']);
    }

    public function test_admin_can_delete_other_user_but_not_self(): void
    {
        $admin = $this->admin();
        $target = User::factory()->create();

        $this->actingAs($admin)->delete(route('users.destroy', $target));
        $this->assertDatabaseMissing('users', ['id' => $target->id]);

        $this->actingAs($admin)->delete(route('users.destroy', $admin))->assertSessionHas('error');
        $this->assertDatabaseHas('users', ['id' => $admin->id]);
    }

    public function test_admin_can_import_students_from_csv(): void
    {
        $csv = "nama,username\nAndi Pratama,Andi01\nSiti,siti02\nBad Name,bad name\n,\nAndi Dua,andi01\n";

        $response = $this->actingAs($this->admin())->post(route('users.import'), [
            'csv_file' => UploadedFile::fake()->createWithContent('siswa.csv', $csv),
        ]);

        $this->assertDatabaseHas('users', ['username' => 'andi01', 'role' => 'siswa']);
        $this->assertDatabaseHas('users', ['username' => 'siti02', 'role' => 'siswa']);
        $this->assertDatabaseMissing('users', ['username' => 'bad name']);
        $this->assertCount(2, session('credentials'));
        $this->assertCount(3, session('import_skipped')); // username tidak valid, baris kosong, duplikat
        $response->assertSessionHas('success');
    }

    public function test_import_accepts_semicolon_delimiter(): void
    {
        $this->actingAs($this->admin())->post(route('users.import'), [
            'csv_file' => UploadedFile::fake()->createWithContent('siswa.csv', "nama;username\nRina;rina03\n"),
        ]);

        $this->assertDatabaseHas('users', ['username' => 'rina03', 'role' => 'siswa']);
    }
}
