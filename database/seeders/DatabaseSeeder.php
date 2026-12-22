<?php

namespace Database\Seeders;

use App\Models\Berita;
use App\Models\Fasilitas;
use App\Models\LegalService;
use App\Models\Pengumuman;
use App\Models\Prodi;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@stih.ac.id'],
            ['name' => 'Administrator STIH', 'password' => Hash::make('password'), 'role' => 'admin'],
        );
        $editor = User::updateOrCreate(
            ['email' => 'editor@stih.ac.id'],
            ['name' => 'Editor STIH', 'password' => Hash::make('password'), 'role' => 'editor'],
        );

        $programs = [
            ['nama' => 'Ilmu Hukum', 'jenjang' => 'S1', 'akreditasi' => 'Baik Sekali', 'deskripsi' => 'Program sarjana yang membekali mahasiswa dengan dasar hukum nasional, praktik peradilan, dan etika profesi.', 'visi' => 'Menjadi program studi ilmu hukum yang unggul dan berintegritas.', 'misi' => 'Menyelenggarakan pendidikan hukum berkualitas; mengembangkan penelitian hukum; melaksanakan pengabdian kepada masyarakat.'],
            ['nama' => 'Magister Hukum', 'jenjang' => 'S2', 'akreditasi' => 'Baik', 'deskripsi' => 'Program magister untuk pengembangan keilmuan dan praktik hukum yang responsif terhadap perubahan regulasi.', 'visi' => 'Menjadi program magister hukum yang berdaya saing dan berorientasi keadilan.', 'misi' => 'Mengembangkan pembelajaran berbasis riset; menghasilkan penelitian hukum terapan; membangun kolaborasi akademik dan profesi.'],
        ];
        foreach ($programs as $program) {
            Prodi::updateOrCreate(['nama' => $program['nama']], $program);
        }

        $facilities = [
            ['nama' => 'Perpustakaan Hukum', 'kategori' => 'Akademik', 'deskripsi' => 'Koleksi literatur hukum, jurnal, dan ruang baca untuk mendukung pembelajaran serta penelitian.', 'kapasitas' => 120],
            ['nama' => 'Ruang Peradilan Semu', 'kategori' => 'Praktik', 'deskripsi' => 'Ruang simulasi persidangan untuk latihan praktik hukum acara dan peradilan semu.', 'kapasitas' => 60],
            ['nama' => 'Klinik Bantuan Hukum', 'kategori' => 'Layanan', 'deskripsi' => 'Ruang konsultasi privat untuk pelayanan dan pendampingan hukum bagi masyarakat.', 'kapasitas' => 20],
        ];
        foreach ($facilities as $facility) {
            Fasilitas::updateOrCreate(['nama' => $facility['nama']], $facility);
        }

        $news = [
            ['judul' => 'STIH Membuka Klinik Konsultasi Hukum Gratis bagi Masyarakat', 'kategori' => 'Pengabdian', 'ringkasan' => 'Klinik hukum kampus menyediakan konsultasi awal dan edukasi hukum bagi warga.', 'isi' => 'Sekolah Tinggi Ilmu Hukum membuka layanan konsultasi hukum gratis yang dilaksanakan oleh dosen dan praktisi pendamping. Masyarakat dapat menghubungi sekretariat untuk memperoleh jadwal layanan.', 'sumber_url' => null, 'published_at' => now()->subDays(2)],
            ['judul' => 'Mahasiswa STIH Mengikuti Kompetisi Peradilan Semu Nasional', 'kategori' => 'Prestasi', 'ringkasan' => 'Tim mahasiswa mengikuti kompetisi peradilan semu untuk memperkuat keterampilan praktik hukum.', 'isi' => 'Delegasi mahasiswa mengikuti rangkaian kompetisi peradilan semu nasional. Kegiatan ini menjadi ruang latihan riset perkara, penyusunan dokumen, dan penyampaian argumentasi hukum.', 'sumber_url' => null, 'published_at' => now()->subDays(5)],
        ];
        foreach ($news as $item) {
            Berita::updateOrCreate(['slug' => Str::slug($item['judul'])], $item + ['slug' => Str::slug($item['judul']), 'user_id' => $editor->id]);
        }

        $announcements = [
            ['judul' => 'Pendaftaran Konsultasi Hukum Periode Januari', 'isi' => 'Pendaftaran konsultasi hukum dibuka pada hari kerja melalui sekretariat Klinik Bantuan Hukum STIH.', 'tanggal_berlaku' => now()->addDays(10)->toDateString(), 'is_active' => true],
            ['judul' => 'Kalender Akademik Semester Genap', 'isi' => 'Mahasiswa dapat melihat kalender akademik semester genap melalui bagian akademik kampus.', 'tanggal_berlaku' => now()->addDays(20)->toDateString(), 'is_active' => true],
        ];
        foreach ($announcements as $item) {
            Pengumuman::updateOrCreate(['slug' => Str::slug($item['judul'])], $item + ['slug' => Str::slug($item['judul']), 'user_id' => $admin->id]);
        }

        $legalItems = [
            ['judul' => 'Konsultasi Hukum Perdata dan Keluarga', 'tipe' => 'bantuan_hukum', 'ringkasan' => 'Konsultasi awal untuk persoalan perdata dan keluarga bagi masyarakat yang membutuhkan.', 'isi' => 'Klinik Bantuan Hukum menyediakan konsultasi awal, informasi prosedur, serta rujukan layanan untuk persoalan perdata dan keluarga. Hubungi sekretariat untuk membuat janji dan membawa dokumen yang relevan.', 'sumber_referensi' => null, 'status' => 'published'],
            ['judul' => 'Memahami Hak atas Bantuan Hukum di Indonesia', 'tipe' => 'artikel_hukum', 'ringkasan' => 'Ringkasan dasar mengenai hak warga negara untuk memperoleh bantuan hukum.', 'isi' => 'Bantuan hukum merupakan bagian penting dari akses terhadap keadilan. Masyarakat dapat mencari informasi tentang syarat penerima bantuan, ruang lingkup pendampingan, dan lembaga pemberi bantuan hukum yang terakreditasi.', 'sumber_referensi' => "Undang-Undang Republik Indonesia Nomor 16 Tahun 2011 tentang Bantuan Hukum.\nPeraturan Pemerintah Republik Indonesia Nomor 42 Tahun 2013 tentang Syarat dan Tata Cara Pemberian Bantuan Hukum dan Penyaluran Dana Bantuan Hukum.\nSumber resmi: https://peraturan.bpk.go.id/Details/39267/uu-no-16-tahun-2011", 'status' => 'published'],
            ['judul' => 'Mengenal Mediasi sebagai Alternatif Penyelesaian Sengketa', 'tipe' => 'artikel_hukum', 'ringkasan' => 'Pengantar mengenai mediasi dan prinsip penyelesaian sengketa secara damai.', 'isi' => 'Mediasi mempertemukan para pihak dengan bantuan mediator untuk mencari kesepakatan. Prosesnya menekankan partisipasi sukarela, komunikasi, dan solusi yang dapat diterima bersama sesuai ketentuan yang berlaku.', 'sumber_referensi' => "Peraturan Mahkamah Agung Republik Indonesia Nomor 1 Tahun 2016 tentang Prosedur Mediasi di Pengadilan.\nSumber resmi: https://peraturan.bpk.go.id/", 'status' => 'published'],
        ];
        foreach ($legalItems as $item) {
            LegalService::updateOrCreate(['slug' => Str::slug($item['judul'])], $item + ['slug' => Str::slug($item['judul']), 'user_id' => $editor->id]);
        }
    }
}
