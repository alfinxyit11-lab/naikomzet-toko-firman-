# Log Pengerjaan Proyek — Tahap 1

**Tanggal:** 2 Desember 2026  
**Proyek:** Web Katalog & Pemesanan Grosir Sembako Toko Firman  
**Stack:** Laravel 13 + Inertia.js + Vue.js 3 + Tailwind CSS 4 + SQLite

---

## 1. Hasil Pengerjaan Tahap 1
1. **Konfigurasi Lingkungan & Project:**
   - Menginisialisasi proyek Laravel 13 dan menginstal `inertiajs/inertia-laravel`.
   - Menginstal `@inertiajs/vue3`, `vue`, `@vitejs/plugin-vue`, dan `lucide-vue-next`.
   - Mengonfigurasi `HandleInertiaRequests` middleware, `vite.config.js`, `resources/views/app.blade.php`, dan `resources/js/app.js`.
2. **Penyusunan Dokumen `PRD.md` & `README.md`:**
   - Menyusun spesifikasi kebutuhan sistem, target pengguna, user flow, wireframe awal, serta panduan instalasi lokal.
3. **Desain & Implementasi Database:**
   - Membuat 5 tabel utama: `categories`, `products`, `orders`, `order_items`, dan `store_settings` (serta `users`).
   - Membuat `DatabaseSeeder` berisi 10 kategori, 10 produk sembako beserta foto asli (`/images/produk/*.png`), pengaturan toko, 2 contoh pesanan, dan 1 akun admin.
4. **Implementasi Fitur Lengkap (Publik & Admin):**
   - Halaman Beranda (`/`), Detail Produk (`/produk/{slug}`), Keranjang & Checkout (`/pesanan`), dan Lacak Pesanan (`/lacak-pesanan`).
   - Panel Admin (`/admin`, `/admin/produk`, `/admin/kategori`, `/admin/pesanan`) lengkap dengan autentikasi (`/login`).
   - Menambahkan foto hero toko (`/images/hero-toko.jpg`) dan 10 foto produk di `public/images/produk/`.

## 2. Kendala yang Ditemukan & Solusi
| No | Kendala | Solusi |
|----|---------|--------|
| 1 | `npm` di PowerShell terblokir ExecutionPolicy (`npm.ps1 cannot be loaded`) | Menjalankan melalui `npm.cmd` agar eksekusi berjalan lancar di Windows. |
| 2 | Konflik peer dependency (`ERESOLVE`) antara `@inertiajs/vue3` dan Vite 8 saat instalasi npm | Menambahkan flag `--legacy-peer-deps` pada `npm install`. |
| 3 | `vite build` gagal karena `resources/js/app.js` mengimpor `./bootstrap` yang tidak lagi disertakan di template Laravel 13 | Menghapus baris `import './bootstrap';` pada `resources/js/app.js` dan melakukan build ulang hingga sukses. |
