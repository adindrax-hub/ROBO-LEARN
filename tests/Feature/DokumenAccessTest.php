<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DokumenAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/admin/dokumen')->assertRedirect(route('login'));
    }

    public function test_siswa_cannot_open_document_manager(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/admin/dokumen')
            ->assertRedirect(route('simulasi'));
    }

    public function test_siswa_cannot_upload_document(): void
    {
        $this->actingAs(User::factory()->create())
            ->post('/admin/dokumen', [])
            ->assertRedirect(route('simulasi'));
    }

    public function test_siswa_cannot_delete_document(): void
    {
        $this->actingAs(User::factory()->create())
            ->delete('/admin/dokumen/1')
            ->assertRedirect(route('simulasi'));
    }

    public function test_guru_can_open_document_manager(): void
    {
        $this->actingAs(User::factory()->guru()->create())
            ->get('/admin/dokumen')
            ->assertOk();
    }
}
