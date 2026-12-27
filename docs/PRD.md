# PRD — Portal Sekolah Tinggi Ilmu Hukum (STIH)

**Nama Mahasiswa:** Muhammad Zaini  
**NIM:** C030325033  
**Nomor Project:** 9 (Sekolah Tinggi Hukum)  
**Modul Khusus:** Layanan Bantuan Hukum & Artikel Hukum (`legal_services`)

---

## 1. Gambaran Umum
Aplikasi ini adalah portal institusi resmi untuk **Sekolah Tinggi Ilmu Hukum (STIH)** yang menyediakan informasi akademik dan profil kampus untuk publik, serta layanan khusus berupa informasi **Layanan Bantuan Hukum & Artikel Hukum** yang dikelola melalui panel admin.

**Stack Teknologi:**
- Backend: Laravel 13 (PHP)
- Frontend: Blade, Tailwind CSS, Alpine.js
- Database: MySQL (lokal) → PostgreSQL di Supabase (produksi)
- Storage: Supabase Storage (untuk unggahan gambar)
- Deployment: Vercel

---

## 2. Fitur Publik (Tanpa Login)
Pengunjung umum dapat mengakses halaman berikut:
1. **Beranda:** Hero banner, sambutan Ketua STIH, ringkasan berita terbaru, pengumuman penting, dan cuplikan layanan bantuan hukum.
2. **Profil & Akademik:** Visi & Misi, Program Studi, serta Fasilitas kampus.
3. **Berita & Pengumuman:** Daftar berita/pengumuman dengan paginasi, pencarian sederhana, dan halaman detail berbasis `slug` unik.
4. **Modul Khusus — Layanan Bantuan Hukum & Artikel Hukum:**
   - Daftar layanan bantuan hukum (misal: konsultasi hukum gratis, pendampingan litigasi/non-litigasi, jadwal layanan) dan artikel edukasi hukum.
   - Filter berdasarkan kategori (`layanan` / `artikel`).
   - Halaman detail dengan `slug` unik.
5. **Footer:** Alamat kampus, kontak, tautan cepat, dan hak cipta.

---

## 3. Fitur Admin (Wajib Login)
1. **Autentikasi:** Login dan Logout untuk Admin & Editor.
2. **Dashboard:** Ringkasan jumlah berita, pengumuman, program studi, fasilitas, dan `legal_services`.
3. **CRUD Berita & Pengumuman:** Tambah, lihat, ubah, hapus, unggah gambar sampul, dan buat `slug` otomatis/unik.
4. **CRUD Program Studi & Fasilitas:** Tambah, lihat, ubah, hapus data prodi dan fasilitas kampus beserta gambar.
5. **CRUD Modul Khusus (`legal_services`):** Tambah, lihat, ubah, hapus layanan bantuan hukum dan artikel hukum (judul, kategori, ringkasan, isi, jadwal/kontak jika berupa layanan, gambar, dan status publikasi).
6. **Manajemen Pengguna:** Tambah, lihat, ubah, hapus akun dan atur role (`admin` atau `editor`).

---

## 4. Hak Akses (Role)
| Fitur / Modul | Admin | Editor |
|---|---|---|
| Login / Logout & Dashboard | Ya | Ya |
| CRUD Berita & Pengumuman | Ya | Ya |
| CRUD Layanan Bantuan Hukum & Artikel Hukum (`legal_services`) | Ya | Ya |
| CRUD Program Studi & Fasilitas | Ya | Tidak |
| Manajemen Pengguna (Users) | Ya | **Tidak (403 Forbidden)** |

---

## 5. Rancangan Data (Database)
Minimal 4 tabel utama selain `users`:
1. **`users`**: `id`, `name`, `email`, `password`, `role` (`admin` / `editor`), `timestamps`
2. **`news`**: `id`, `user_id`, `title`, `slug` (unik), `excerpt`, `content`, `image_path`, `published_at`, `timestamps`
3. **`announcements`**: `id`, `user_id`, `title`, `slug` (unik), `content`, `published_at`, `timestamps`
4. **`study_programs`**: `id`, `name`, `slug` (unik), `degree` (S1/S2), `accreditation`, `description`, `timestamps`
5. **`facilities`**: `id`, `name`, `slug` (unik), `description`, `image_path`, `timestamps`
6. **`legal_services`** *(Modul Khusus)*: `id`, `user_id`, `title`, `slug` (unik), `category` (`layanan` / `artikel`), `summary`, `content`, `schedule_or_contact` (nullable), `image_path` (nullable), `is_published` (boolean), `timestamps`

---

## 6. Kriteria Selesai (Definition of Done)
- Semua halaman publik (termasuk `legal_services`) berjalan tanpa login dan responsif pada lebar **360 px** (mobile) dan **1366 px** (desktop).
- Seluruh form input memiliki validasi di sisi server.
- Daftar konten publik menggunakan paginasi dan URL detail memakai `slug` unik.
- Sistem role membedakan `admin` dan `editor` dengan benar.
- Tersedia minimal **5 feature test** (`php artisan test`), termasuk minimal **1 test yang membuktikan `editor` ditolak (status 403)** saat mengakses manajemen pengguna.
- Aplikasi berhasil dimigrasikan ke PostgreSQL Supabase (Data API nonaktif), gambar tersimpan di Supabase Storage, dan berhasil di-deploy ke Vercel.
- Tidak ada file `.env`, API key, atau password yang diunggah ke GitHub.