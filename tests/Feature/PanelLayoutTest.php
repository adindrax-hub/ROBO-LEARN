<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Menjaga layout panel yang seragam, tombol kembali, editor blok, dan aset lokal (tanpa CDN). */
class PanelLayoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_simulasi_contains_block_editor_and_local_script(): void
    {
        $this->get(route('simulasi'))
            ->assertOk()
            ->assertSee('id="blocks-app"', false)
            ->assertSee('js/robolearn-blocks.js', false)
            ->assertSee('js/robolearn-motion.js', false)
            ->assertSee('id="smooth-toggle"', false)
            ->assertSee('Berhenti darurat');
    }

    public function test_favicon_exists_and_is_linked_without_changing_the_brand_logo(): void
    {
        $this->assertFileExists(public_path('favicon.ico'));

        foreach (['/', '/login', route('simulasi')] as $url) {
            $this->get($url)
                ->assertOk()
                ->assertSee('rel="icon"', false)
                ->assertSee('favicon.ico', false)
                ->assertSee('precision_manufacturing');   // ikon merek asli di halaman tidak diganti
        }
    }

    public function test_public_assets_exist(): void
    {
        foreach (['js/robolearn-blocks.js', 'js/robolearn-motion.js', 'js/alpine.min.js', 'css/robolearn-public.css', 'css/robolearn-app.css'] as $file) {
            $this->assertFileExists(public_path($file));
        }
    }

    public function test_pages_do_not_depend_on_tailwind_cdn(): void
    {
        foreach (['/', '/login', route('simulasi')] as $url) {
            $this->get($url)->assertOk()->assertDontSee('cdn.tailwindcss.com', false);
        }

        $this->actingAs(User::factory()->admin()->create())
            ->get(route('users.index'))
            ->assertDontSee('cdn.tailwindcss.com', false);
    }

    public function test_materi_for_siswa_has_back_button_to_simulasi_without_panel_sidebar(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('materi.index'))
            ->assertOk()
            ->assertSee('Kembali ke Simulasi')
            ->assertDontSee('Kelola Robot');
    }

    public function test_materi_for_guru_uses_panel_layout(): void
    {
        $this->actingAs(User::factory()->guru()->create())
            ->get(route('materi.index'))
            ->assertOk()
            ->assertSee('Kembali ke Dashboard')
            ->assertSee('Kelola Robot')
            ->assertSee('Kelola Dokumen')
            ->assertDontSee('Kelola Pengguna');   // hanya admin
    }

    public function test_user_management_has_back_button_and_shared_sidebar(): void
    {
        $this->actingAs(User::factory()->admin()->create())
            ->get(route('users.index'))
            ->assertOk()
            ->assertSee('Kembali ke Dashboard')
            ->assertSee('Kelola Robot')
            ->assertSee('Kelola Dokumen')
            ->assertSee('Lihat Materi')
            ->assertSee('Ruang Simulasi');
    }

    public function test_dashboard_uses_shared_sidebar_for_admin_and_hides_users_link_for_guru(): void
    {
        $this->actingAs(User::factory()->admin()->create())
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Kelola Pengguna')
            ->assertSee('Lihat Materi');

        $this->actingAs(User::factory()->guru()->create())
            ->get(route('dashboard'))
            ->assertOk()
            ->assertDontSee('Kelola Pengguna');
    }
}
