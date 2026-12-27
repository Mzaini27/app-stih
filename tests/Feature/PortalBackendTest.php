<?php

namespace Tests\Feature;

use App\Models\Berita;
use App\Models\Fasilitas;
use App\Models\LegalService;
use App\Models\Prodi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortalBackendTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_render_database_backed_content(): void
    {
        $editor = User::factory()->create(['role' => 'editor']);
        Berita::create([
            'judul' => 'Berita Uji Portal',
            'slug' => 'berita-uji-portal',
            'kategori' => 'Akademik',
            'ringkasan' => 'Ringkasan uji.',
            'isi' => 'Isi uji.',
            'user_id' => $editor->id,
            'published_at' => now(),
        ]);

        foreach (['home', 'profile', 'news', 'legal-services'] as $routeName) {
            $this->get(route($routeName))->assertOk();
        }

        $this->get(route('news'))->assertSee('Berita Uji Portal');
    }

    public function test_admin_can_login_and_open_user_management(): void
    {
        User::factory()->create([
            'name' => 'Admin Portal',
            'email' => 'admin@example.test',
            'password' => 'password',
            'role' => 'admin',
        ]);

        $this->post(route('login.store'), [
            'email' => 'admin@example.test',
            'password' => 'password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->get(route('admin.users.index'))->assertOk();
    }

    public function test_editor_can_manage_legal_services_and_news(): void
    {
        User::factory()->create([
            'email' => 'editor@example.test',
            'password' => 'password',
            'role' => 'editor',
        ]);

        $this->post(route('login.store'), [
            'email' => 'editor@example.test',
            'password' => 'password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->get(route('admin.legal-services.index'))->assertOk();
        $this->get(route('admin.beritas.index'))->assertOk();
    }

    public function test_editor_receives_forbidden_response_for_user_management(): void
    {
        $editor = User::factory()->create(['role' => 'editor']);

        $this->actingAs($editor)
            ->get(route('admin.users.index'))
            ->assertForbidden();
    }

    public function test_legal_service_validation_and_unique_slug(): void
    {
        $editor = User::factory()->create(['role' => 'editor']);
        $this->actingAs($editor);

        $this->post(route('admin.legal-services.store'), [
            'tipe' => 'artikel_hukum',
            'ringkasan' => 'Ringkasan valid.',
            'isi' => 'Isi valid.',
            'status' => 'published',
        ])->assertSessionHasErrors(['judul']);

        $payload = [
            'judul' => 'Artikel Hukum Uji',
            'tipe' => 'artikel_hukum',
            'ringkasan' => 'Ringkasan valid.',
            'isi' => 'Isi valid.',
            'sumber_referensi' => "UU Nomor 16 Tahun 2011.\nhttps://peraturan.bpk.go.id/",
            'status' => 'published',
        ];
        $this->post(route('admin.legal-services.store'), $payload)->assertRedirect(route('admin.legal-services.index'));
        $this->post(route('admin.legal-services.store'), $payload)->assertRedirect(route('admin.legal-services.index'));

        $this->assertDatabaseHas('legal_services', ['slug' => 'artikel-hukum-uji']);
        $this->assertDatabaseHas('legal_services', ['slug' => 'artikel-hukum-uji-1']);
    }

    public function test_editor_cannot_manage_programs_or_facilities(): void
    {
        $editor = User::factory()->create(['role' => 'editor']);

        $this->actingAs($editor)->get(route('admin.prodis.index'))->assertForbidden();
        $this->get(route('admin.fasilitas.index'))->assertForbidden();
    }

    public function test_admin_can_create_update_and_delete_program_facility_and_user_records(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);

        $program = [
            'nama' => 'Program Hukum Uji',
            'jenjang' => 'S1',
            'akreditasi' => 'Baik',
            'deskripsi' => 'Program untuk pengujian.',
            'visi' => 'Menjadi program unggul.',
            'misi' => 'Mendidik dan meneliti.',
        ];
        $this->post(route('admin.prodis.store'), $program)->assertRedirect(route('admin.prodis.index'));
        $prodi = Prodi::where('nama', $program['nama'])->firstOrFail();
        $this->put(route('admin.prodis.update', $prodi), array_merge($program, ['nama' => 'Nama Diganti']))
            ->assertRedirect(route('admin.prodis.index'));
        $this->assertDatabaseHas('prodis', ['id' => $prodi->id, 'nama' => 'Nama Diganti']);
        $this->delete(route('admin.prodis.destroy', $prodi))->assertRedirect(route('admin.prodis.index'));

        $facility = ['nama' => 'Ruang Uji', 'kategori' => 'Akademik', 'deskripsi' => 'Ruang fasilitas uji.', 'kapasitas' => 30];
        $this->post(route('admin.fasilitas.store'), $facility)->assertRedirect(route('admin.fasilitas.index'));
        $facilityRecord = Fasilitas::where('nama', $facility['nama'])->firstOrFail();
        $this->put(route('admin.fasilitas.update', $facilityRecord), array_merge($facility, ['nama' => 'Ruang Uji Baru']))
            ->assertRedirect(route('admin.fasilitas.index'));
        $this->assertDatabaseHas('fasilitas', ['id' => $facilityRecord->id, 'nama' => 'Ruang Uji Baru']);
        $this->delete(route('admin.fasilitas.destroy', $facilityRecord))->assertRedirect(route('admin.fasilitas.index'));

        $this->post(route('admin.users.store'), [
            'name' => 'Editor Baru',
            'email' => 'new-editor@example.test',
            'password' => 'secretpass123',
            'role' => 'editor',
        ])->assertRedirect(route('admin.users.index'));
        $user = User::where('email', 'new-editor@example.test')->firstOrFail();
        $this->put(route('admin.users.update', $user), [
            'name' => 'Editor Diperbarui',
            'email' => 'new-editor@example.test',
            'password' => '',
            'role' => 'admin',
        ])->assertRedirect(route('admin.users.index'));
        $this->assertDatabaseHas('users', ['id' => $user->id, 'name' => 'Editor Diperbarui', 'role' => 'admin']);
        $this->delete(route('admin.users.destroy', $user))->assertRedirect(route('admin.users.index'));
    }

    public function test_admin_cannot_delete_a_user_with_authored_content(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $editor = User::factory()->create(['role' => 'editor']);
        LegalService::create([
            'judul' => 'Artikel Milik Editor',
            'slug' => 'artikel-milik-editor',
            'tipe' => 'artikel_hukum',
            'ringkasan' => 'Ringkasan artikel.',
            'isi' => 'Isi artikel.',
            'status' => 'draft',
            'user_id' => $editor->id,
        ]);

        $this->actingAs($admin)
            ->from(route('admin.users.index'))
            ->delete(route('admin.users.destroy', $editor))
            ->assertRedirect(route('admin.users.index'))
            ->assertSessionHasErrors('delete');

        $this->assertDatabaseHas('users', ['id' => $editor->id]);
    }

    public function test_login_rejects_invalid_credentials(): void
    {
        $this->from(route('login'))
            ->post(route('login.store'), ['email' => 'nobody@example.test', 'password' => 'wrong'])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');
    }

    public function test_legal_services_filter_schedule_and_slug_detail(): void
    {
        $editor = User::factory()->create(['role' => 'editor']);
        $service = LegalService::create([
            'judul' => 'Konsultasi Hukum Warga',
            'slug' => 'konsultasi-hukum-warga',
            'tipe' => 'bantuan_hukum',
            'ringkasan' => 'Ringkasan konsultasi warga.',
            'isi' => 'Isi lengkap konsultasi warga.',
            'jadwal_kontak' => 'Senin 09.00 WIB • (021) 384-9211',
            'status' => 'published',
            'user_id' => $editor->id,
        ]);
        $article = LegalService::create([
            'judul' => 'Panduan Bantuan Hukum Dasar',
            'slug' => 'panduan-bantuan-hukum-dasar',
            'tipe' => 'artikel_hukum',
            'ringkasan' => 'Ringkasan artikel edukasi.',
            'isi' => 'Isi artikel edukasi.',
            'status' => 'published',
            'user_id' => $editor->id,
        ]);

        $this->get(route('legal-services', ['tipe' => 'layanan']))
            ->assertOk()
            ->assertSee($service->judul)
            ->assertSee('Senin 09.00 WIB')
            ->assertDontSee($article->judul);

        $this->get(route('legal-services', ['tipe' => 'artikel']))
            ->assertOk()
            ->assertSee($article->judul)
            ->assertDontSee($service->judul);

        $this->get(route('legal-service.show', $service->slug))
            ->assertOk()
            ->assertSee($service->judul)
            ->assertSee('Senin 09.00 WIB');
    }

    public function test_news_search_is_case_insensitive_and_supports_kind_filter(): void
    {
        $editor = User::factory()->create(['role' => 'editor']);
        Berita::create([
            'judul' => 'Seminar Hukum Pidana Nasional',
            'slug' => 'seminar-hukum-pidana-nasional',
            'kategori' => 'Akademik',
            'ringkasan' => 'Ringkasan seminar.',
            'isi' => 'Isi seminar.',
            'user_id' => $editor->id,
            'published_at' => now(),
        ]);

        $this->get(route('news', ['q' => 'pidana', 'jenis' => 'berita']))
            ->assertOk()
            ->assertSee('Seminar Hukum Pidana Nasional');

        $this->get(route('news', ['q' => 'pidana', 'jenis' => 'pengumuman']))
            ->assertOk()
            ->assertDontSee('Seminar Hukum Pidana Nasional');
    }

    public function test_guests_are_redirected_from_admin_routes(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
        $this->get(route('admin.users.index'))->assertRedirect(route('login'));
        $this->get(route('admin.legal-services.index'))->assertRedirect(route('login'));
    }

    public function test_admin_can_create_legal_service_with_schedule_and_image_upload(): void
    {
        \Illuminate\Support\Facades\Storage::fake('public');
        config(['filesystems.media_disk' => 'public']);

        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);

        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');
        $file = \Illuminate\Http\UploadedFile::fake()->createWithContent('klinik.png', $png);
        $this->post(route('admin.legal-services.store'), [
            'judul' => 'Klinik Agraria Kampus',
            'tipe' => 'bantuan_hukum',
            'ringkasan' => 'Ringkasan klinik agraria.',
            'isi' => 'Isi lengkap klinik agraria.',
            'jadwal_kontak' => 'Rabu, 10.00 - 14.00 WIB',
            'gambar' => $file,
            'status' => 'published',
        ])->assertRedirect(route('admin.legal-services.index'));

        $item = LegalService::where('slug', 'klinik-agraria-kampus')->firstOrFail();
        $this->assertSame('Rabu, 10.00 - 14.00 WIB', $item->jadwal_kontak);
        $this->assertNotNull($item->gambar);
        \Illuminate\Support\Facades\Storage::disk('public')->assertExists($item->gambar);
    }

    public function test_admin_dashboard_displays_real_counts_and_recent_records(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        Berita::create([
            'judul' => 'Berita Dashboard Real',
            'slug' => 'berita-dashboard-real',
            'kategori' => 'Kampus',
            'ringkasan' => 'Ringkasan.',
            'isi' => 'Isi.',
            'user_id' => $admin->id,
            'published_at' => now(),
        ]);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Berita Dashboard Real');
    }
}
