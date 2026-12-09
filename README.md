# Website Resmi UKM Gratia Choir
### Soegijapranata Catholic University (SCU) Semarang
**Basis Laravel Framework & Filament Admin Panel**

Website resmi untuk Unit Kegiatan Mahasiswa (UKM) Paduan Suara **Gratia Choir** Universitas Katolik Soegijapranata dengan tagline *"Singing for His Grace"*.

---

## 🛠 Tech Stack

- **Backend**: Laravel 12 (PHP 8.4+)
- **Admin Panel / CMS**: Filament v5
- **Frontend / Rendering**: Blade + Livewire + Alpine.js
- **Styling**: Tailwind CSS + Vite
- **Smooth Scroll & Animation**: Lenis + GSAP ScrollTrigger
- **Media Management**: Spatie Laravel Media Library
- **SEO & Sitemap**: Spatie Laravel Sitemap + Open Graph + Schema.org (MusicGroup)
- **Database**: MySQL 8 (Laragon)
- **Testing**: Pest PHP
- **Code Quality**: Laravel Pint (PSR-12)

---

## 🚀 Panduan Instalasi & Menjalankan di Lokal (Laragon)

### 1. Kredensial Database (.env)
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
Untuk menjalankan migrasi dan mengisi data awal website Gratia Choir (`AdminSeeder` & `GratiaChoirSeeder`):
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
Buka virtual host Laragon di browser:
- **Website Publik**: [http://ip-klien.test](http://ip-klien.test) (atau `php artisan serve` di [http://127.0.0.1:8000](http://127.0.0.1:8000))
- **Sitemap XML**: [http://ip-klien.test/sitemap.xml](http://ip-klien.test/sitemap.xml)
- **Admin Panel**: [http://ip-klien.test/admin](http://ip-klien.test/admin)

---

## 🔐 Akun Admin Default

| Field | Nilai Default |
|---|---|
| **URL Login** | `/admin/login` |
| **Email** | `admin@gratiachoir.com` |
| **Password** | `password` |

*Disarankan untuk segera mengganti password setelah pertama kali login.*

---

## 📂 Struktur Section & Manajemen Konten di Filament

1. **Hero**: Menampilkan logo resmi Gratia Choir, tagline *"Singing for His Grace"*, dan tombol CTA smooth scroll.
2. **Sejarah**: Dikelola di menu **Profiles** (bagian: `history`).
3. **Profil, Visi & Misi**: Dikelola di menu **Profiles** (`profile`, `vision`, `mission`).
4. **Struktur Organisasi**: Dikelola di menu **Org Members**. Dilengkapi pemilihan atasan (`parent_id`) untuk membentuk bagan hierarki pohon (*tree*) satu periode aktif. Pada mobile otomatis menjadi daftar bertingkat/accordion yang dapat dilipat.
5. **Prestasi (Achievements)**: Dikelola di menu **Achievements**. Dilengkapi filter instan Nasional / Internasional, counter animasi, foto piagam, dan peringkat.
6. **Milestone**: Dikelola di menu **Milestones**. Menampilkan linimasa vertikal bersejarah dengan penanda tahun emas.
7. **Galeri (Foto & Video)**: Dikelola di menu **Gallery Items**. Mendukung foto (media library) dan embed YouTube (lazy-load mode privasi).
8. **Contact Person**: Dikelola di menu **Contact People**. Menyediakan tombol langsung WhatsApp (`wa.me`) dan email (`mailto:`) tanpa formulir pengunjung.
9. **Pengaturan Situs**: Dikelola di menu **Site Settings** (tagline, label periode aktif `org_period`, link Instagram, YouTube, alamat, embed Google Maps).
10. **Footer**: Menampilkan logo Gratia Choir dan logo Soegijapranata Catholic University berdampingan di atas latar terang `#F7F5F8` agar warna ungu kedua logo tetap terbaca jernih.

---

## 🧪 Testing

Jalankan test suite menggunakan Pest:
```bash
php artisan test
```

Semua 8 unit & feature tests mencakup:
- Response 200 halaman publik
- Filter konten draft vs `is_published`
- Pengurutan data milestone sesuai urutan
- Hierarki org chart (pembina dan ketua)
- Ketersediaan endpoint `/sitemap.xml`
- Akses halaman login admin `/admin/login`

---

## 📦 Checklist Deployment ke Server Produksi

- [ ] Pastikan PHP versi 8.3+ terpasang dengan ekstensi: `pdo_mysql`, `mbstring`, `fileinfo`, `gd`, `openssl`.
- [ ] Konfigurasi `.env` produksi:
  - `APP_ENV=production`
  - `APP_DEBUG=false`
  - `APP_URL=https://domain-resmi.ac.id`
  - Kredensial database MySQL produksi.
- [ ] Jalankan perintah optimasi produksi:
  ```bash
  composer install --no-dev --optimize-autoloader
  npm run build
  php artisan migrate --force
  php artisan storage:link
  php artisan optimize
  ```
- [ ] Pasang SSL Certificate (HTTPS / Let's Encrypt).
- [ ] Setup scheduled backup untuk database dan direktori `storage/app/public`.
