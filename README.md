# ValteraTravel

Landing page + admin sederhana untuk ValteraTravel (Laravel 12, Blade, SQLite
default). Duplikat dari landing page
https://frontend-sooty-three-94.vercel.app — hanya landing + formulir
inquiry, **tanpa pemesanan, tanpa pembayaran, tanpa akun pengunjung**.

## Yang sudah ada

- Landing page `/` — data paket dibaca dari database (tabel `packages`).
  Hero, 3 paket, Kenapa ValteraTravel, 4 langkah, FAQ, formulir inquiry.
- Formulir inquiry `POST /inquiry` — tersimpan ke tabel `inquiries`
  (nama, email, telepon, paket, pesan, status `baru`).
  Belum ada pengiriman email.
- Admin di `/admin` (login session, satu akun dari `.env`):
  - Dashboard: jumlah paket + jumlah inquiry (angka asli dari database).
  - CRUD paket: tambah / ubah / hapus / aktif-nonaktif, harga per orang
    dan tanggal keberangkatan bisa diisi belakangan (di landing sumber
    keduanya belum ada, jadi dibiarkan kosong).
  - Daftar inquiry + detail + ubah status (`baru` / `dihubungi` / `selesai`).

## Yang BELUM ada (sengaja)

Booking, pembayaran, email notifikasi, multi-admin / role, dan statistik
lainnya. Tambahkan belakangan kalau client memintanya.

## Instalasi (PC / Laragon / server)

Persyaratan: PHP 8.2+ (ekstensi `sqlite3`, `mbstring`, `xml`, `curl`,
`zip`, `intl`), Composer 2.

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Lalu buka http://localhost:8000

Login admin awal (dari `.env`, **ganti setelah login pertama**):

- URL: http://localhost:8000/admin/login
- Email: `admin@valtera.test`
- Password: `admin123`

### Laragon (Windows)

1. Clone / copy folder ini ke `C:\laragon\www\valtera-travel`.
2. Jalankan perintah di atas lewat terminal Laragon
   (`Menu > Terminal` atau klik kanan folder > terminal).
3. Buka http://valtera-travel.test — Laragon otomatis mengarahkan
   document root ke folder `public/`.
4. Kalau memakai MySQL Laragon, bukan SQLite: buat database kosong
   (mis. `valtera_travel`), lalu di `.env` uncomment 5 baris MySQL
   dan ubah `DB_CONNECTION=mysql`, baru jalankan
   `php artisan migrate --seed`.

## Struktur

```
app/Http/Controllers/
  HomeController.php            # landing page /
  InquiryController.php         # simpan inquiry
  Admin/AuthController.php      # login / logout admin
  Admin/DashboardController.php # dashboard admin
  Admin/PackageController.php   # CRUD paket
  Admin/InquiryController.php   # daftar + status inquiry
app/Models/Package.php          # slug, nama, lokasi, durasi, highlight,
                                # image_url, price_per_person, departure_dates
app/Models/Inquiry.php          # nama, email, telepon, package_id, pesan, status
database/migrations/            # packages, inquiries (+ bawaan Laravel)
database/seeders/
  PackageSeeder.php             # 3 paket dari landing sumber
  AdminUserSeeder.php           # akun admin dari ADMIN_EMAIL / ADMIN_PASSWORD
resources/views/
  layouts/app.blade.php         # layout publik
  layouts/admin.blade.php       # layout admin
  home.blade.php                # landing page
  admin/auth/login.blade.php
  admin/dashboard.blade.php
  admin/packages/               # index, create, edit, _form
  admin/inquiries/              # index, show
public/css/app.css              # CSS polos, tanpa build step (tanpa Tailwind/Vite)
routes/web.php
```

## Catatan

- Gambar paket memakai URL Unsplash dari landing sumber (hotlink).
  Kalau mau self-host, unduh gambarnya ke `public/images/` dan ubah
  `image_url` lewat admin.
- `.env` tidak ikut repo — setiap mesin memakai `.env`-nya sendiri.
- `vendor/` dan `node_modules/` tidak perlu dikirim; jalankan
  `composer install` di mesin tujuan.
