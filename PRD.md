# Product Requirements Document (PRD)
## Aplikasi Web Katalog & Pemesanan Grosir Sembako **Toko Firman**

**Versi Dokumen:** 1.0 (Tahap 1 — Inisiasi Proyek & Implementasi Awal)  
**Tanggal:** 2 Desember 2026  
**Tech Stack:** Laravel 13 (Backend) + Inertia.js (Bridge) + Vue.js 3 (Frontend) + Tailwind CSS 4 + SQLite/MySQL

---

## 1. Latar Belakang dan Permasalahan
Toko Firman merupakan usaha perdagangan grosir dan eceran kebutuhan pokok (sembako) yang melayani pemilik warung kelontong, pelaku usaha kuliner/UMKM, serta konsumen rumah tangga. Selama ini, proses informasi produk, pengecekan stok, dan pemesanan masih dilakukan secara manual melalui pesan WhatsApp atau datang langsung ke toko.

Permasalahan utama yang dihadapi:
1. **Pelanggan tidak dapat melihat daftar produk dan harga terkini** secara mandiri sebelum memesan.
2. **Perbedaan harga eceran dan harga grosir** sering harus ditanyakan berulang kali melalui chat, memperlambat pelayanan.
3. **Pencatatan pesanan dan pemantauan stok** masih manual sehingga berisiko terjadi kesalahan hitung atau kehabisan stok mendadak.
4. **Tidak ada pelacakan status pesanan**, sehingga pelanggan harus menanyakan berulang kali apakah barang sudah siap diambil atau sedang diantar.

---

## 2. Tujuan dan Deskripsi Aplikasi
### Deskripsi Aplikasi
**Web Toko Firman** adalah aplikasi web berbasis arsitektur modern monolith menggunakan **Laravel**, **Inertia.js**, dan **Vue.js 3**. Aplikasi ini menyediakan katalog produk sembako digital lengkap dengan foto asli, kalkulasi harga eceran vs grosir otomatis, keranjang belanja, pencatatan pesanan ke database, integrasi konfirmasi WhatsApp, pelacakan status pesanan, serta panel admin untuk pengelolaan produk, kategori, dan pesanan.

### Tujuan Pengembangan
- Menyediakan katalog produk sembako yang informatif, menarik, dan mudah diakses dari ponsel maupun desktop.
- Mempercepat proses pemesanan pelanggan warung dan rumah tangga melalui keranjang online + struk WhatsApp otomatis.
- Memberikan transparansi harga eceran dan syarat minimal pembelian harga grosir.
- Mempermudah pemilik toko (Admin) dalam mengelola data produk, stok, kategori, dan status pesanan melalui satu dashboard terintegrasi.

---

## 3. Target Pengguna Aplikasi
1. **Pemilik Warung & UMKM Kuliner (Pelanggan Grosir):** Membutuhkan informasi harga grosir, minimal pembelian, stok tersedia, dan pemesanan cepat untuk kulakan.
2. **Konsumen Rumah Tangga (Pelanggan Eceran):** Membutuhkan kemudahan memilih barang harian (beras, minyak, telur, gas, air mineral) untuk diambil di toko atau diantar.
3. **Pemilik / Admin Toko Firman:** Mengelola katalog produk, memperbarui harga dan stok, serta memantau dan mengubah status pesanan masuk.

---

## 4. Identifikasi Kebutuhan dan Fitur Utama
### A. Fitur Halaman Publik (Pelanggan)
1. **Beranda & Hero Interaktif:** Menampilkan profil Toko Firman, jam operasional, keunggulan layanan, serta foto suasana toko.
2. **Katalog Produk Real-Time:** Filter berdasarkan kategori (Beras, Tepung, Minyak, Mie, Telur, Sabun, Minuman, Gas & Galon, Jajanan, Permen), pencarian kata kunci, serta toggle tampilan harga eceran/grosir.
3. **Detail Produk:** Menampilkan foto besar produk, deskripsi lengkap, stok tersedia, perbandingan harga eceran vs grosir, kalkulator subtotal, dan produk terkait.
4. **Keranjang Belanja & Checkout (Slide-over Drawer):**
   - Menghitung harga grosir secara otomatis ketika jumlah memenuhi `wholesale_min_qty`.
   - Menyimpan pesanan ke database (`orders` dan `order_items`) sekaligus mengurangi stok produk secara transaksional.
   - Menghasilkan kode pesanan unik (contoh: `TF-20261202-001`) dan tautan kirim struk langsung ke WhatsApp Toko Firman.
5. **Lacak Pesanan (`/lacak-pesanan`):** Pelanggan dapat mencari status pesanan berdasarkan kode pesanan atau nomor WhatsApp.

### B. Fitur Panel Admin (`/admin`)
1. **Autentikasi Admin (`/login` & `/logout`):** Keamanan akses panel manajemen toko.
2. **Dashboard Ringkasan:** Statistik total produk, kategori, pesanan aktif, estimasi omzet, daftar pesanan terbaru, dan peringatan stok menipis (`stock <= 20`).
3. **Manajemen Produk (CRUD):** Tambah, ubah, hapus produk, atur harga eceran & grosir, minimal qty grosir, stok, status aktif/unggulan, serta unggah atau pilih foto produk.
4. **Manajemen Kategori (CRUD):** Tambah, ubah, hapus kategori dan urutan tampilnya.
5. **Manajemen Pesanan:** Melihat rincian item setiap pesanan dan memperbarui status (`pending`, `confirmed`, `ready`, `completed`, `cancelled`).

---

## 5. User Flow / Alur Penggunaan Aplikasi
### Alur Pelanggan (Pemesanan)
```
[Buka Beranda /]
   --> [Filter Kategori / Cari Produk]
   --> [Lihat Detail Produk atau Klik "+ Keranjang"]
   --> [Buka Drawer Keranjang] (Harga grosir otomatis aktif jika qty >= min_qty)
   --> [Isi Nama, No. WA, Metode Ambil/Antar]
   --> [Submit "Buat Pesanan"] --> (Tersimpan ke Database & Stok Berkurang)
   --> [Dapat Kode Pesanan + Klik "Kirim Struk ke WhatsApp"]
   --> [Pantau Status di /lacak-pesanan]
```

### Alur Admin (Pengelolaan Toko)
```
[Buka /login] --> [Login Admin]
   --> [Dashboard /admin] (Cek Statistik & Stok Menipis)
   --> [Kelola Produk /admin/produk] (Tambah/Edit Harga, Stok, Foto)
   --> [Kelola Pesanan /admin/pesanan] (Ubah Status: Pending -> Dikonfirmasi -> Siap -> Selesai)
```

---

## 6. Kebutuhan Fungsional dan Nonfungsional
### Kebutuhan Fungsional
- **FR-01:** Sistem menampilkan daftar produk aktif dari database beserta kategori, harga eceran, harga grosir, stok, dan foto.
- **FR-02:** Sistem mendukung pencarian dan penyaringan produk berdasarkan kategori.
- **FR-03:** Sistem memvalidasi stok sebelum pesanan dibuat dan menghitung harga grosir secara server-side di backend Laravel.
- **FR-04:** Sistem menyimpan data pesanan ke tabel `orders` dan `order_items` dalam transaksi database atomik (`DB::transaction`).
- **FR-05:** Sistem menyediakan halaman pelacakan pesanan publik berdasarkan kode pesanan atau nomor telepon.
- **FR-06:** Sistem menyediakan autentikasi dan panel admin untuk operasi CRUD produk, kategori, dan pembaruan status pesanan.

### Kebutuhan Nonfungsional
- **NFR-01 (Performa):** Navigasi antar halaman menggunakan Inertia.js SPA-like transition tanpa full-page reload sehingga terasa cepat dan responsif.
- **NFR-02 (Responsivitas):** Antarmuka menggunakan Tailwind CSS yang responsif untuk layar mobile (360px+), tablet, hingga desktop.
- **NFR-03 (Keamanan):** Proteksi CSRF bawaan Laravel, validasi input di backend, hashing password dengan Bcrypt, serta proteksi route `/admin/*` menggunakan middleware `auth`.
- **NFR-04 (Maintainability):** Struktur kode mengikuti pola MVC Laravel + komponen Vue 3 modular (`Layouts`, `Pages`, `composables`).

---

## 7. Gambaran Awal Antarmuka Aplikasi (Wireframe)
### Halaman Beranda (`/`)
```
+-------------------------------------------------------------------+
| [Logo Toko Firman]   Katalog | Keunggulan | Lacak Pesanan  [Cart] |
+-------------------------------------------------------------------+
| HERO SECTION                                                      |
|  "Belanja Stok Warung & Sembako Lebih Mudah & Hemat"  [Foto Toko] |
|  [Lihat Katalog]  [Tanya via WhatsApp]                            |
+-------------------------------------------------------------------+
| [Stok Lengkap] [Harga Grosir] [Barang Segar] [Ambil/Antar]        |
+-------------------------------------------------------------------+
| KATALOG PRODUK                         [Cari...] [Mode Grosir]    |
| [Semua] [Beras] [Tepung] [Minyak] [Mie] [Telur] [Minuman] ...     |
| +-------------+ +-------------+ +-------------+ +-------------+   |
| | Foto Beras  | | Foto Tepung | | Foto Minyak | | Foto Mie    |   |
| | Rp 74.000   | | Rp 13.500   | | Rp 210.000  | | Rp 118.000  |   |
| | [+Keranjang]| | [+Keranjang]| | [+Keranjang]| | [+Keranjang]|   |
| +-------------+ +-------------+ +-------------+ +-------------+   |
+-------------------------------------------------------------------+
```

---

## 8. Arsitektur Teknologi & Pedoman Pemanfaatan AI
### Peran Masing-Masing Teknologi
- **Laravel 13 (Backend):** Menangani routing, autentikasi, validasi bisnis (harga grosir & stok), Eloquent ORM, migrasi database, seeder, dan API/props Inertia.
- **Inertia.js (Bridge):** Menghubungkan controller Laravel langsung ke komponen halaman Vue.js tanpa perlu membangun REST/GraphQL API terpisah, tetap menjaga keamanan sesi Laravel.
- **Vue.js 3 (Frontend):** Membangun antarmuka reaktif menggunakan Composition API (`<script setup>`), manajemen state keranjang belanja (`useCart`), dan komponen UI interaktif.
- **Tailwind CSS 4:** Styling utility-first untuk tampilan modern, konsisten, dan responsif.

### Pedoman Pemanfaatan AI Coding Tools
Seluruh pengembangan menggunakan AI Coding Tools mengacu pada dokumen `PRD.md` ini sebagai konteks utama agar struktur database, penamaan route, alur harga grosir, dan desain antarmuka tetap konsisten dengan kebutuhan proyek.
