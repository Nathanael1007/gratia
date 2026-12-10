# Website Resmi UKM Gratia Choir
### Soegijapranata Catholic University (SCU) Semarang
**Basis Laravel 13 Framework & Filament v5 Admin Panel**

Website resmi untuk Unit Kegiatan Mahasiswa (UKM) Paduan Suara **Gratia Choir** Universitas Katolik Soegijapranata dengan tagline *"Singing for His Grace"*.

---

## 🛠 Tech Stack

- **Backend**: Laravel 13 (PHP 8.4+)
- **Admin Panel / CMS**: Filament v5
- **Frontend / Rendering**: Blade + Livewire + Vanilla JS interaktif
- **Styling**: Tailwind CSS + Vite
- **Smooth Scroll & Animation**: Lenis + GSAP ScrollTrigger
- **Security**: CSP Strict (`script-src 'self'`), Security Headers Middleware (MDN HTTP Observatory **A+ 145/100**)
- **Media Management**: Spatie Laravel Media Library
- **SEO & Sitemap**: Spatie Laravel Sitemap + Open Graph + Schema.org (`MusicGroup`)
- **Database**: MySQL 8 (Laragon) + Audit Log & Database-Level Trigger Error Logging
- **Deployment**: Vercel Static Mirror (`https://gratia-nine.vercel.app`) & Laravel Production Server
- **Testing & Quality**: Pest PHP + PHPStan + Laravel Pint (PSR-12)

---

## 👥 Sistem 3 Role & Dasbor Masing-Masing

Aplikasi menerapkan **Role-Based Access Control (RBAC)** dengan 3 role berbeda beserta dasbor khusus untuk setiap role:

| Role | Nilai `role` | Hak Akses & Fitur | Dasbor |
|---|---|---|---|
| **Guest (Read-Only)** | `guest` (tanpa login) | Hanya dapat melihat website publik dan berinteraksi di sisi tampilan (filter prestasi, bagan struktur organisasi, pemutar video YouTube, feed Instagram, CTA WhatsApp) tanpa method mutasi dan tanpa perlu login. Akun `guest` atau `member` ditolak masuk `/admin` (`403 Forbidden`). | **Portal Publik Gratia Choir (`/`)** |
| **Admin Konten** | `admin` | Login ke panel admin dan mengelola fitur **Prestasi** (`AchievementResource`) serta **Dokumentasi Video** (`GalleryItemResource`). Menu sistem lain (Profil, Pengurus, Narahubung, Pengaturan, User, Log Aktivitas) disembunyikan dan diblokir (`403 Forbidden`). | **Dasbor Admin Konten (`/admin`)** — Ringkasan jumlah Prestasi & Video, tombol cepat `+ Tambah Prestasi` & `+ Tambah Dokumentasi`, serta daftar konten terbaru. |
| **Super-Admin** | `super_admin` | Kontrol penuh seluruh CMS (Prestasi, Dokumentasi Video, Profil, Struktur Organisasi, Narahubung, Pengaturan Situs), **Manajemen Pengguna** (`UserResource`), serta **Log Aktivitas Admin** (`AdminActivityLogResource`). | **Dasbor Super-Admin (`/admin`)** — Statistik keamanan, widget **Riwayat Login Admin** (siapa yang login sebagai Admin, email, waktu, IP), dan widget **Aktivitas Fitur Admin** (`CREATE`, `UPDATE`, `DELETE` pada Prestasi & Dokumentasi). |

### Audit Trail & Sinkronisasi Database Trigger untuk Setiap Log
- **Pelacakan Login (`LogAdminLogin`)**: Setiap login dari `admin` maupun `super_admin` otomatis tercatat ke tabel `admin_activity_logs` dengan event `LOGIN`, fitur `Autentikasi`, alamat IP, dan timestamp.
- **Pelacakan Aktivitas Model (`AdminActivityObserver`)**: Setiap aksi `CREATE`, `UPDATE` (termasuk selisih atribut `old` -> `new`), dan `DELETE` yang dilakukan Admin di panel tercatat otomatis ke `admin_activity_logs` dan tampil real-time di Dasbor Super-Admin.
- **Sinkronisasi SQL Trigger (`database_logs`)**: Seluruh tabel log maupun tabel fitur disinkronkan secara otomatis di level mesin database (MySQL 8 & SQLite) ke tabel `database_logs` beserta indikator relasi `Trigger #ID` pada Dasbor Super-Admin:
  - `trg_admin_activity_logs_after_insert`: Menyinkronkan setiap log `LOGIN`, `CREATE`, `UPDATE`, dan `DELETE` dari `admin_activity_logs` ke `database_logs` (`ADMIN_LOGIN`, `ADMIN_CREATE`, `ADMIN_UPDATE`, `ADMIN_DELETE`).
  - `trg_error_logs_after_insert`: Menyinkronkan setiap error aplikasi/database dari `error_logs` ke `database_logs` (`ERROR_EVENT`).
  - `trg_achievements_before_insert_validate` & `trg_achievements_before_update_validate`: Guard trigger validasi tahun prestasi (`1991–2100`).
  - `trg_achievements_after_*` & `trg_gallery_items_after_*`: Audit trigger `INSERT` / `UPDATE` / `DELETE` untuk fitur Prestasi & Dokumentasi Video.
  - `trg_org_members_after_*`, `trg_profiles_after_*`, `trg_contact_persons_after_*`, `trg_site_settings_after_*`, dan `trg_users_after_*`: Audit trigger penuh seluruh entitas CMS & perubahan akun/role pengguna.

---

## 🔐 Akun Default (Seeder)

| Role | URL Login | Email | Password |
|---|---|---|---|
| **Super-Admin** | `/admin/login` | `superadmin@gratiachoir.com` | `password` |
| **Admin Konten** | `/admin/login` | `admin@gratiachoir.com` | `password` |
| **Guest** | *(Tidak perlu login)* | — | — |

*Disarankan untuk segera mengganti password akun default setelah deployment pertama kali.*

---

## 🚀 Panduan Instalasi & Menjalankan di Lokal (Laragon)

### 1. Kredensial Database (`.env`)
Project ini telah dikonfigurasi untuk terhubung ke MySQL Laragon:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ip_klien
DB_USERNAME=root
DB_PASSWORD=
```

### 2. Migrasi & Seeder Database
Untuk menjalankan migrasi (termasuk tabel `admin_activity_logs` & trigger error log) dan mengisi data awal (`AdminSeeder` & `GratiaChoirSeeder`):
```bash
php artisan migrate:fresh --seed
```

### 3. Build Aset Frontend
```bash
# Mode development (live reload)
npm run dev

# Mode production
npm run build
```

### 4. Menjalankan Aplikasi
Buka virtual host Laragon atau Laravel dev server di browser:
- **Dasbor Guest (Publik Read-Only)**: `http://127.0.0.1:8000/`
- **Sitemap XML**: `http://127.0.0.1:8000/sitemap.xml`
- **Panel & Dasbor Admin / Super-Admin**: `http://127.0.0.1:8000/admin/login`

---

## 📂 Struktur Fitur & Manajemen Konten di Filament

1. **Dasbor Dinamis per Role (`/admin`)**: Otomatis menampilkan **Dasbor Admin Konten** untuk role `admin` dan **Dasbor Super-Admin** untuk role `super_admin`.
2. **Prestasi (`Achievements`)** *(Admin & Super-Admin)*: Kelola penghargaan Nasional & Internasional, tingkat, penyelenggara, peringkat, foto piagam, dan status publikasi.
3. **Dokumentasi Video (`Gallery Items`)** *(Admin & Super-Admin)*: Kelola galeri video penampilan YouTube dengan urutan tampil dan caption.
4. **Profil, Sejarah, Visi & Misi (`Profiles`)** *(Super-Admin)*: Konten halaman Tentang Kami (`history`, `profile`, `vision`, `mission`).
5. **Struktur Organisasi (`Org Members`)** *(Super-Admin)*: Kelola bagan pohon hierarki pengurus periode aktif (`parent_id`).
6. **Narahubung (`Contact People`)** *(Super-Admin)*: Kelola tombol kontak WhatsApp pengurus.
7. **Pengaturan Situs (`Site Settings`)** *(Super-Admin)*: Kelola tagline, link Instagram, YouTube, alamat kampus, dan embed Google Maps.
8. **Log Aktivitas Admin (`Admin Activity Logs`)** *(Super-Admin)*: Tabel read-only riwayat login Admin dan seluruh kegiatan `CREATE` / `UPDATE` / `DELETE` lengkap dengan badge status **`Trigger #ID`** dan filter aksi/fitur/role.
9. **Log Trigger Database (`Database Logs`)** *(Super-Admin)*: Ledger terpusat hasil eksekusi SQL Trigger dari seluruh tabel (`admin_activity_logs`, `error_logs`, `achievements`, `gallery_items`, `org_members`, `profiles`, `contact_persons`, `site_settings`, `users`).
10. **Log Error Sistem (`Error Logs`)** *(Super-Admin)*: Pemantauan exception aplikasi & pelanggaran constraint trigger (`DB_TRIGGER_ERROR`) yang tersinkron ke `database_logs`.
11. **Manajemen Pengguna (`Users`)** *(Super-Admin)*: Kelola akun `guest`, `admin`, dan `super_admin`.

---

## 🧪 Testing

Jalankan seluruh test suite menggunakan Pest PHP:
```bash
php artisan test
```

Cakupan pengujian meliputi:
- Akses Guest Read-Only di halaman publik dan penolakan akses panel admin (`403` / redirect `/admin/login`)
- Otorisasi 3-role (`guest`/`member` vs `admin` vs `super_admin`) pada seluruh halaman & resource Filament
- Verifikasi pencatatan otomatis log `LOGIN` admin serta log `CREATE`, `UPDATE`, `DELETE` pada fitur Prestasi & Dokumentasi Video
- Rendering dasbor khusus `Dasbor Admin Konten` vs `Dasbor Super-Admin`
- Ketersediaan endpoint `/sitemap.xml`, hierarki org chart, filter prestasi published, dan pelaporan error sistem

---

## 📦 Export Statis Vercel & Deployment Produksi

Untuk memperbarui build statis Vercel (`dist/`):
```bash
npm run build
php scripts/export-static.php
node scripts/prepare-vercel.mjs
```

Checklist deployment server Laravel penuh:
- [ ] Pastikan PHP 8.4+ terpasang dengan ekstensi: `pdo_mysql`, `mbstring`, `fileinfo`, `gd`, `openssl`.
- [ ] Konfigurasi `.env` produksi (`APP_ENV=production`, `APP_DEBUG=false`, `APP_URL`, database MySQL).
- [ ] Jalankan optimasi produksi:
  ```bash
  composer install --no-dev --optimize-autoloader
  npm run build
  php artisan migrate --force
  php artisan storage:link
  php artisan optimize
  ```
- [ ] Pasang SSL Certificate (HTTPS) dan jadwalkan backup database serta `storage/app/public`.
