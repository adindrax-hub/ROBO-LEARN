<?php

namespace Tests\Feature;

use App\Models\Dokumen;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MateriTest extends TestCase
{
    use RefreshDatabase;

    private function makeDokumen(array $overrides = []): Dokumen
    {
        return Dokumen::create(array_merge([
            'title'       => 'Modul Servo',
            'description' => 'Dasar kendali servo',
            'file_path'   => 'dokumen/modul.txt',
            'file_name'   => 'modul.txt',
            'file_type'   => 'text/plain',
            'file_size'   => 1024,
        ], $overrides));
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get(route('materi.index'))->assertRedirect(route('login'));
    }

    public function test_siswa_can_see_materi_list(): void
    {
        $this->makeDokumen();

        $this->actingAs(User::factory()->create())
            ->get(route('materi.index'))
            ->assertOk()
            ->assertSee('Modul Servo')
            ->assertSee('Dasar kendali servo');
    }

    public function test_materi_can_be_searched(): void
    {
        $this->makeDokumen();
        $this->makeDokumen(['title' => 'Skematik ESP32', 'description' => 'Rangkaian', 'file_name' => 'skema.pdf']);

        $this->actingAs(User::factory()->create())
            ->get(route('materi.index', ['q' => 'Skematik']))
            ->assertOk()
            ->assertSee('Skematik ESP32')
            ->assertDontSee('Modul Servo');
    }

    public function test_siswa_can_download_a_document(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('dokumen/modul.txt', 'isi modul');
        $dokumen = $this->makeDokumen();

        $this->actingAs(User::factory()->create())
            ->get(route('dokumen.download', $dokumen->id))
            ->assertOk()
            ->assertDownload('modul.txt');
    }

    public function test_guest_cannot_download_a_document(): void
    {
        $dokumen = $this->makeDokumen();

        $this->get(route('dokumen.download', $dokumen->id))->assertRedirect(route('login'));
    }
}
