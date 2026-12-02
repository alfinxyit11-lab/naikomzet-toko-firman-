# Toko Firman — Aplikasi Web Katalog & Pemesanan Grosir Sembako

Aplikasi web **Toko Firman** dibangun menggunakan **Laravel 13**, **Inertia.js**, **Vue.js 3**, dan **Tailwind CSS 4** dengan dukungan database **SQLite** (bawaan, siap jalan) maupun **MySQL**.

## Teknologi yang Digunakan
- **Backend:** Laravel 13 (PHP 8.3+)
- **Frontend:** Vue.js 3 (Composition API) + Tailwind CSS 4 + Lucide Icons
- **Penghubung (Bridge):** Inertia.js (`inertiajs/inertia-laravel` & `@inertiajs/vue3`)
- **Database:** SQLite (`database/database.sqlite`) / MySQL
- **Build Tool:** Vite 8

## Fitur Utama
### Halaman Publik (Pelanggan)
- **Beranda & Katalog Interaktif (`/`):** Hero banner toko, keunggulan layanan, filter kategori dinamis dari database, pencarian produk real-time, dan toggle harga eceran/grosir.
- **Detail Produk (`/produk/{slug}`):** Informasi lengkap produk, perbandingan harga eceran vs grosir, stok tersedia, dan produk terkait.
- **Keranjang & Checkout Otomatis:** Perhitungan harga grosir otomatis jika jumlah memenuhi minimal pembelian, simpan pesanan ke database, pengurangan stok otomatis, serta tombol kirim struk pesanan ke WhatsApp.
- **Lacak Pesanan (`/lacak-pesanan`):** Pencarian status pesanan pelanggan berdasarkan kode pesanan (`TF-YYYYMMDD-XXX`) atau nomor WhatsApp.

### Panel Admin (`/admin`)
- **Login Admin (`/login`):** Autentikasi pemilik toko.
- **Dashboard (`/admin`):** Ringkasan total produk, kategori, pesanan aktif, estimasi omzet, pesanan terbaru, dan peringatan stok menipis.
- **Kelola Produk (`/admin/produk`):** Tambah, edit, hapus produk, atur harga eceran/grosir, stok, dan unggah foto produk.
- **Kelola Kategori (`/admin/kategori`):** Tambah, edit, hapus kategori produk.
- **Kelola Pesanan (`/admin/pesanan`):** Pantau daftar pesanan masuk dan ubah status (`pending`, `confirmed`, `ready`, `completed`, `cancelled`).

## Akun Demo Admin
- **URL Login:** `/login`
- **Email:** `admin@tokofirman.id`
- **Kata Sandi:** `password`

## Cara Menjalankan di Lingkungan Lokal
Pastikan sudah terpasang **PHP >= 8.2**, **Composer**, dan **Node.js >= 18**.

1. **Clone repository & masuk ke folder proyek:**
   ```bash
   git clone <url-repository-anda>
   cd toko-firman
   ```

2. **Install dependensi PHP & JavaScript:**
   ```bash
   composer install
   npm install --legacy-peer-deps
   ```

3. **Salin file konfigurasi & generate app key (jika belum ada `.env`):**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Jalankan migrasi & seeder database:**
   ```bash
   php artisan migrate --seed
   ```
   *(Secara default menggunakan SQLite di `database/database.sqlite` sehingga langsung berjalan tanpa konfigurasi server database tambahan.)*

5. **Build aset frontend atau jalankan mode development:**
   - Untuk development (2 terminal):
     ```bash
     php artisan serve
     npm run dev
     ```
   - Atau build produksi lalu jalankan server Laravel:
     ```bash
     npm run build
     php artisan serve
     ```

6. **Buka di browser:**
   Akses `http://127.0.0.1:8000`

## Struktur Dokumentasi
- `PRD.md` — Product Requirements Document (kebutuhan, user flow, wireframe, arsitektur).
- `docs/LOG_PENGERJAAN.md` — Catatan hasil pengerjaan dan kendala Tahap 1.
