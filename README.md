# Website Resmi Universitas (Laravel 12)

Website kampus + panel admin. Semua identitas kampus (nama, logo, warna, kontak, PMB, SEO) diatur dari **Admin → Pengaturan**. Kalau pengaturan masih kosong, situs memakai teks bawaan yang rapi (mis. "Nama Universitas").

## Stack
Laravel 12 · PHP 8.2+ · MySQL/SQLite · Blade + Tailwind CSS 4 (Vite) · Alpine.js · Trix editor · mews/purifier · Blade Heroicons

## Instalasi lokal
```bash
composer install
npm install
cp .env.example .env        # atur DB_*, APP_URL, ADMIN_EMAIL, ADMIN_PASSWORD
php artisan key:generate
php artisan migrate --seed  # akun admin + halaman statis + kategori berita
php artisan db:seed --class=DemoSeeder   # opsional: konten contoh fiktif
php artisan storage:link
npm run build               # atau: npm run dev
php artisan serve
```
Login admin: `/admin/login` dengan `ADMIN_EMAIL` / `ADMIN_PASSWORD` dari `.env`
(bawaan: `admin@kampus.test` / `Admin12345`). **Segera ganti kata sandinya** lewat menu Profil.

## Deploy ke cPanel
1. Di komputer lokal: `composer install --no-dev --optimize-autoloader` dan `npm run build`.
2. Unggah seluruh proyek **kecuali** `node_modules` ke mis. `/home/USER/app-universitas`.
   Pastikan folder `public/build` ikut terunggah. Hasil `npm run build` dapat di-commit ke GitHub.
3. Isi `public_html` dengan isi folder `public/`, lalu ubah dua path di `public_html/index.php`:
   ```php
   require __DIR__.'/../app-universitas/vendor/autoload.php';
   $app = require_once __DIR__.'/../app-universitas/bootstrap/app.php';
   ```
   (Alternatif: jadikan `app-universitas/public` sebagai document root domain.)
4. Buat database MySQL di cPanel, isi `.env` (`APP_ENV=production`, `APP_DEBUG=false`, `APP_URL`, `DB_*`).
5. Lewat Terminal cPanel: `php artisan migrate --seed --force`, `php artisan storage:link`,
   lalu `php artisan config:cache route:cache view:cache`.
   Jika `storage:link` tidak bisa dipakai (public_html terpisah), buat symlink manual:
   `ln -s /home/USER/app-universitas/storage/app/public /home/USER/public_html/storage`.
6. Folder `storage/` dan `bootstrap/cache/` harus bisa ditulis (755/775).

## Struktur penting
| Bagian | Lokasi |
|---|---|
| Definisi pengaturan (form, validasi, fallback) | `config/settings.php` |
| Struktur menu publik | `config/navigation.php` |
| Pengaturan di-cache | `app/Services/SettingService.php` (`setting('key')` di mana saja) |
| Sanitasi HTML editor | `app/Casts/CleanHtml.php` + `config/purifier.php` |
| Slug unik otomatis | `app/Models/Concerns/HasUniqueSlug.php` |
| Hak akses | `app/Policies/*` (Admin: semua; Editor: konten saja) |
| Halaman statis | tabel `pages` (`section` + `slug`) → `/profil/sejarah`, `/akademik/kurikulum`, … |

Halaman statis baru yang dibuat admin otomatis masuk ke menu dan sidebar grupnya.
Halaman di grup **PMB** tampil sebagai tab informasi (alur, syarat, biaya) di halaman `/pmb`.

## Tes
```bash
php artisan test
```
