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
            [
                'nama' => 'Ilmu Hukum',
                'jenjang' => 'S1',
                'akreditasi' => 'Unggul',
                'deskripsi' => 'Program sarjana yang membekali mahasiswa dengan dasar hukum nasional, peminatan pidana, perdata & bisnis, hukum tata negara, serta praktik peradilan semu.',
                'visi' => 'Menjadi program studi ilmu hukum yang unggul, berintegritas moral, dan responsif terhadap keadilan nasional.',
                'misi' => "Menyelenggarakan pendidikan hukum berbasis praktik;\nMengembangkan penelitian hukum yang relevan;\nMelaksanakan pengabdian dan bantuan hukum bagi masyarakat.",
            ],
            [
                'nama' => 'Magister Hukum',
                'jenjang' => 'S2',
                'akreditasi' => 'Baik Sekali',
                'deskripsi' => 'Program magister untuk pengembangan riset lanjutan pada hukum pidana korporasi, ekonomi syariah, dan tata kelola regulasi nasional.',
                'visi' => 'Menjadi program magister hukum yang berdaya saing dan berorientasi keadilan substantif.',
                'misi' => "Mengembangkan pembelajaran berbasis riset terapan;\nMenghasilkan publikasi ilmiah hukum bereputasi;\nMembangun jejaring akademik dan lembaga peradilan.",
            ],
            [
                'nama' => 'Magister Kenotariatan',
                'jenjang' => 'S2',
                'akreditasi' => 'Baik Sekali',
                'deskripsi' => 'Mempersiapkan calon notaris dan PPAT profesional dengan penguasaan pembuatan akta otentik, hukum agraria, dan hukum waris.',
                'visi' => 'Menjadi pusat pendidikan kenotariatan yang profesional dan menjunjung tinggi kode etik.',
                'misi' => "Menyelenggarakan praktik penyusunan akta otentik;\nMeningkatkan kajian hukum pertanahan dan kenotariatan;\nMemperkuat kemitraan dengan organisasi profesi.",
            ],
        ];
        foreach ($programs as $program) {
            Prodi::updateOrCreate(['nama' => $program['nama']], $program);
        }

        $facilities = [
            [
                'nama' => 'Ruang Peradilan Semu',
                'kategori' => 'Praktik',
                'deskripsi' => 'Ruang simulasi persidangan yang dirancang menyerupai Pengadilan Negeri untuk latihan praktik hukum acara pidana, perdata, dan tata usaha negara.',
                'kapasitas' => 60,
                'gambar' => '/images/fasilitas_peradilan.jpg',
            ],
            [
                'nama' => 'Perpustakaan Hukum',
                'kategori' => 'Akademik',
                'deskripsi' => 'Koleksi lebih dari 18.000 buku hukum, himpunan yurisprudensi, jurnal hukum nasional dan internasional, serta ruang baca tenang.',
                'kapasitas' => 120,
                'gambar' => '/images/fasilitas_perpustakaan.jpg',
            ],
            [
                'nama' => 'Klinik Bantuan Hukum',
                'kategori' => 'Layanan',
                'deskripsi' => 'Ruang konsultasi privat bagi masyarakat pencari keadilan yang didampingi langsung oleh dosen, advokat publik, dan mahasiswa klinik hukum.',
                'kapasitas' => 20,
                'gambar' => '/images/hero_kampus_stih.jpg',
            ],
        ];
        foreach ($facilities as $facility) {
            Fasilitas::updateOrCreate(['nama' => $facility['nama']], $facility);
        }

        $news = [
            [
                'judul' => 'Seminar Nasional Pembaruan Hukum Acara Pidana 2026',
                'kategori' => 'Akademik',
                'ringkasan' => 'Menghadirkan hakim agung, akademisi, dan praktisi peradilan untuk membedah kesiapan implementasi pembaruan KUHAP.',
                'isi' => "Sekolah Tinggi Ilmu Hukum (STIH) Nusantara menyelenggarakan Seminar Nasional bertema Kesiapan Aparat Penegak Hukum dalam Implementasi Pembaruan Hukum Acara Pidana di Auditorium Yudisial.\n\nKegiatan ini menghadirkan narasumber dari lingkungan peradilan, kejaksaan, serta guru besar hukum pidana STIH Nusantara. Lebih dari 350 peserta dari unsur mahasiswa sarjana, pascasarjana, dan advokat hadir mengikuti diskusi panel.\n\nMelalui forum ini, kampus mendorong penguatan integritas penegak hukum agar asas peradilan cepat, sederhana, dan berbiaya ringan dirasakan langsung oleh masyarakat pencari keadilan.",
                'sumber_url' => null,
                'gambar' => '/images/berita_seminar.jpg',
                'published_at' => now()->subDay(),
            ],
            [
                'judul' => 'STIH Membuka Klinik Konsultasi Hukum Gratis bagi Masyarakat',
                'kategori' => 'Pengabdian',
                'ringkasan' => 'Klinik hukum kampus menyediakan konsultasi awal dan edukasi hukum pro bono bagi warga yang membutuhkan.',
                'isi' => "Sekolah Tinggi Ilmu Hukum membuka layanan konsultasi hukum gratis yang dilaksanakan oleh dosen dan praktisi pendamping. Masyarakat dapat menghubungi sekretariat untuk memperoleh jadwal layanan serta menyiapkan dokumen perkara yang relevan.\n\nProgram ini menjadi wujud pelaksanaan Tridarma Perguruan Tinggi sekaligus wahana praktik profesional bagi mahasiswa tingkat akhir.",
                'sumber_url' => null,
                'gambar' => '/images/hero_kampus_stih.jpg',
                'published_at' => now()->subDays(3),
            ],
            [
                'judul' => 'Mahasiswa STIH Mengikuti Kompetisi Peradilan Semu Nasional',
                'kategori' => 'Prestasi',
                'ringkasan' => 'Tim mahasiswa mengikuti kompetisi peradilan semu untuk memperkuat keterampilan riset perkara dan argumentasi hukum.',
                'isi' => "Delegasi mahasiswa mengikuti rangkaian kompetisi peradilan semu nasional yang diikuti puluhan perguruan tinggi hukum dari seluruh Indonesia.\n\nKegiatan ini menjadi ruang latihan riset perkara, penyusunan berkas persidangan, dan penyampaian argumentasi hukum di hadapan dewan juri praktisi peradilan.",
                'sumber_url' => null,
                'gambar' => '/images/fasilitas_peradilan.jpg',
                'published_at' => now()->subDays(6),
            ],
        ];
        foreach ($news as $item) {
            $slug = Str::slug($item['judul']);
            Berita::updateOrCreate(['slug' => $slug], $item + ['slug' => $slug, 'user_id' => $editor->id]);
        }

        $announcements = [
            [
                'judul' => 'Jadwal Ujian Akhir Semester Ganjil TA 2026/2027',
                'isi' => "Pelaksanaan Ujian Akhir Semester (UAS) Ganjil berlangsung sesuai kalender akademik secara luring di ruang kuliah utama.\n\nMahasiswa wajib membawa kartu peserta ujian dan mematuhi tata tertib akademik yang berlaku.",
                'tanggal_berlaku' => now()->addDays(14)->toDateString(),
                'is_active' => true,
            ],
            [
                'judul' => 'Pendaftaran Konsultasi Hukum Periode Januari',
                'isi' => 'Pendaftaran konsultasi hukum dibuka pada hari kerja melalui sekretariat Klinik Bantuan Hukum STIH Nusantara.',
                'tanggal_berlaku' => now()->addDays(10)->toDateString(),
                'is_active' => true,
            ],
            [
                'judul' => 'Kalender Akademik Semester Genap',
                'isi' => 'Mahasiswa dapat melihat rincian jadwal perkuliahan, masa KRS, dan jadwal yudisium semester genap melalui bagian akademik kampus.',
                'tanggal_berlaku' => now()->addDays(20)->toDateString(),
                'is_active' => true,
            ],
            [
                'judul' => 'Pendaftaran Beasiswa Prestasi Hukum dan Riset',
                'isi' => 'Beasiswa dibuka bagi mahasiswa aktif program S1 Ilmu Hukum semester 3 sampai 7 yang memenuhi persyaratan akademik dan administrasi dari yayasan.',
                'tanggal_berlaku' => now()->addDays(25)->toDateString(),
                'is_active' => true,
            ],
        ];
        foreach ($announcements as $item) {
            $slug = Str::slug($item['judul']);
            Pengumuman::updateOrCreate(['slug' => $slug], $item + ['slug' => $slug, 'user_id' => $admin->id]);
        }

        $legalItems = [
            [
                'judul' => 'Konsultasi Hukum Perdata dan Keluarga',
                'tipe' => 'bantuan_hukum',
                'ringkasan' => 'Konsultasi awal untuk persoalan kontrak, waris, perdata, dan keluarga bagi masyarakat yang membutuhkan.',
                'isi' => "Klinik Bantuan Hukum menyediakan konsultasi awal, informasi prosedur hukum, serta rujukan layanan untuk persoalan perdata dan keluarga.\n\nPemohon dianjurkan membawa fotokopi KTP, surat keterangan tidak mampu bila mengajukan layanan pro bono, serta salinan dokumen terkait agar tim pendamping dapat memberikan telaah awal secara akurat.",
                'jadwal_kontak' => 'Senin – Kamis, 09.00 – 15.00 WIB • (021) 384-9211',
                'gambar' => '/images/hero_kampus_stih.jpg',
                'sumber_referensi' => null,
                'status' => 'published',
            ],
            [
                'judul' => 'Pendampingan Perkara Pidana Pro Bono',
                'tipe' => 'bantuan_hukum',
                'ringkasan' => 'Pendampingan hukum cuma-cuma oleh advokat publik sejak tahap penyidikan hingga proses persidangan.',
                'isi' => "Layanan pendampingan perkara pidana ditujukan bagi masyarakat tidak mampu yang membutuhkan kuasa hukum sesuai syarat bantuan hukum yang berlaku.\n\nTim LBH STIH Nusantara mendampingi pemeriksaan, penyusunan nota pembelaan, hingga upaya hukum yang relevan.",
                'jadwal_kontak' => 'Senin – Jumat, 08.30 – 16.00 WIB • (021) 384-9212',
                'gambar' => '/images/fasilitas_peradilan.jpg',
                'sumber_referensi' => "Undang-Undang Nomor 16 Tahun 2011 tentang Bantuan Hukum.",
                'status' => 'published',
            ],
            [
                'judul' => 'Mediasi Hubungan Industrial dan Sengketa Warga',
                'tipe' => 'bantuan_hukum',
                'ringkasan' => 'Fasilitasi perundingan dan penyelesaian sengketa non-litigasi secara damai bagi pekerja dan komunitas.',
                'isi' => "Layanan non-litigasi ini mempertemukan para pihak dengan pendamping atau mediator kampus guna merumuskan kesepakatan damai yang berkeadilan di luar pengadilan.\n\nHubungi sekretariat LBH untuk penjadwalan sesi konsultasi dan mediasi awal.",
                'jadwal_kontak' => 'Selasa & Kamis, 10.00 – 15.00 WIB • mediasi@stih-nusantara.ac.id',
                'gambar' => '/images/fasilitas_perpustakaan.jpg',
                'sumber_referensi' => null,
                'status' => 'published',
            ],
            [
                'judul' => 'Memahami Hak atas Bantuan Hukum di Indonesia',
                'tipe' => 'artikel_hukum',
                'ringkasan' => 'Ringkasan dasar mengenai hak warga negara untuk memperoleh bantuan hukum cuma-cuma sesuai regulasi nasional.',
                'isi' => "Bantuan hukum merupakan bagian penting dari akses terhadap keadilan dan jaminan persamaan di hadapan hukum.\n\nMasyarakat dapat mencari informasi tentang syarat penerima bantuan, ruang lingkup pendampingan litigasi maupun non-litigasi, serta lembaga pemberi bantuan hukum yang terverifikasi.",
                'jadwal_kontak' => null,
                'gambar' => '/images/fasilitas_perpustakaan.jpg',
                'sumber_referensi' => "Undang-Undang Republik Indonesia Nomor 16 Tahun 2011 tentang Bantuan Hukum.\nPeraturan Pemerintah Republik Indonesia Nomor 42 Tahun 2013 tentang Syarat dan Tata Cara Pemberian Bantuan Hukum dan Penyaluran Dana Bantuan Hukum.\nSumber resmi: https://peraturan.bpk.go.id/Details/39267/uu-no-16-tahun-2011",
                'status' => 'published',
            ],
            [
                'judul' => 'Mengenal Mediasi sebagai Alternatif Penyelesaian Sengketa',
                'tipe' => 'artikel_hukum',
                'ringkasan' => 'Pengantar mengenai mekanisme mediasi dan prinsip penyelesaian sengketa secara damai di pengadilan maupun di luar pengadilan.',
                'isi' => "Mediasi mempertemukan para pihak dengan bantuan mediator netral untuk mencari kesepakatan yang saling menguntungkan.\n\nProses ini menekankan partisipasi sukarela, komunikasi efektif, kerahasiaan, dan solusi yang berorientasi pemulihan hubungan sesuai ketentuan peraturan perundang-undangan.",
                'jadwal_kontak' => null,
                'gambar' => '/images/berita_seminar.jpg',
                'sumber_referensi' => "Peraturan Mahkamah Agung Republik Indonesia Nomor 1 Tahun 2016 tentang Prosedur Mediasi di Pengadilan.\nSumber resmi: https://peraturan.bpk.go.id/",
                'status' => 'published',
            ],
            [
                'judul' => 'Syarat Pengajuan Layanan Bantuan Hukum Cuma-Cuma',
                'tipe' => 'artikel_hukum',
                'ringkasan' => 'Panduan praktis dokumen yang perlu disiapkan pemohon ketika mengajukan bantuan hukum ke LBH kampus.',
                'isi' => "Untuk mempermudah verifikasi administrasi, pemohon layanan bantuan hukum cuma-cuma pada umumnya diminta melampirkan identitas diri, surat keterangan tidak mampu dari kelurahan/desa setempat, serta dokumen terkait perkara yang dihadapi.\n\nSelanjutnya tim advokat publik akan melakukan telaah perkara dan menyampaikan tindak lanjut kepada pemohon.",
                'jadwal_kontak' => null,
                'gambar' => '/images/hero_kampus_stih.jpg',
                'sumber_referensi' => "Undang-Undang Republik Indonesia Nomor 16 Tahun 2011 tentang Bantuan Hukum.\nSumber resmi: https://peraturan.bpk.go.id/",
                'status' => 'published',
            ],
        ];
        foreach ($legalItems as $item) {
            $slug = Str::slug($item['judul']);
            LegalService::updateOrCreate(['slug' => $slug], $item + ['slug' => $slug, 'user_id' => $editor->id]);
        }
    }
}
