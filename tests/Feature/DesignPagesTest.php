<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DesignPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_design_pages_render_from_named_routes(): void
    {
        $pages = [
            'home' => 'beranda',
            'profile' => 'profil-akademik',
            'news' => 'berita-pengumuman',
            'legal-services' => 'layanan-bantuan-hukum',
            'login' => 'login-admin-editor',
        ];

        foreach ($pages as $routeName => $view) {
            $response = $this->get(route($routeName));

            $response->assertOk()
                ->assertViewIs($view)
                ->assertSee('Portal STIH Nusantara')
                ->assertDontSee('â€”')
                ->assertDontSee('../beranda/Beranda.html');
        }
    }
}
