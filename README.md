# NaikOmzet — Smart Cashier Berbasis Digital (Mitra: Toko Firman)

Aplikasi **NaikOmzet** dikembangkan oleh kelompok **IF 23 Dx** untuk mitra UMKM **Toko Firman** (Labuhan Ratu, Kec. Kedaton, Kota Bandar Lampung, seberang Mie Goyang Palapa) menggunakan **Laravel 13**, **Inertia.js**, **Vue.js 3**, dan **Tailwind CSS 4**.

## Anggota Kelompok (IF 23 Dx)
- **Faurel Ridho Permana** (`24312107`)
- **Jefry Altaqqiyuddin** (`24312109`)
- **Alfin Triwahyudi** (`24312135`)

## 6 Fitur Utama NaikOmzet
1. **Pengelolaan Produk:** Tambah, lihat, ubah, hapus produk sembako + unggah gambar produk dengan *live preview*.
2. **Pengelolaan Stok:** Pemantauan stok barang, peringatan stok menipis, dan tombol **+Stok** cepat.
3. **Smart Cashier (Kasir POS) & Kalkulator:** Pilih produk, hitung total & harga grosir otomatis, hitung uang kembalian, cetak struk, serta kalkulator toko bawaan.
4. **Pembaruan Stok Otomatis:** Stok langsung berkurang otomatis saat transaksi berhasil disimpan.
5. **Riwayat Transaksi:** Penelusuran transaksi yang tersimpan secara terstruktur.
6. **Laporan Omzet & Grafik Pendapatan:** Grafik pendapatan **Harian, Mingguan, Bulanan, dan Tahunan**, filter tanggal, produk terlaris, cetak laporan, dan **Export CSV**.

## Akun Demo (Pemilik Toko / Kasir)
- **URL Login:** `/login`
- **Email:** `admin@tokofirman.id`
- **Kata Sandi:** `password`

## Cara Menjalankan di Lingkungan Lokal
```bash
composer install
npm install --legacy-peer-deps
php artisan migrate --seed
npm run build
php artisan serve
```
Buka `http://127.0.0.1:8000` di browser.
