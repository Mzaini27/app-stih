<?php

namespace Tests\Feature;

use Tests\TestCase;

class DesignPagesTest extends TestCase
{
    public function test_all_design_pages_render_from_named_routes(): void
    {
        $pages = [
            'home' => 'beranda',
            'profile' => 'profil-akademik',
            'news' => 'berita-pengumuman',
            'legal-services' => 'layanan-bantuan-hukum',
            'login' => 'login-admin-editor',
            'admin.dashboard' => 'panel-admin',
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
