# Product Requirements Document (PRD)
## **NaikOmzet** — Smart Cashier Berbasis Digital untuk Meningkatkan Efisiensi Pengelolaan Penjualan UMKM (Mitra: Toko Firman)

**Versi Dokumen:** 1.1 (Diselaraskan dengan Presentasi Proyek Akhir)  
**Tanggal:** 2 Desember 2026  
**Kelas:** IF 23 Dx  
**Anggota Kelompok:**
- Faurel Ridho Permana — `24312107`
- Jefry Altaqqiyuddin — `24312109`
- Alfin Triwahyudi — `24312135`

**Mitra UMKM:** Toko Firman  
**Tech Stack:** Laravel 13 (Backend) + Inertia.js (Bridge) + Vue.js 3 (Frontend) + Tailwind CSS 4 + SQLite/MySQL

---

## 1. Latar Belakang dan Permasalahan
Pengelolaan produk, stok, dan transaksi merupakan bagian penting dalam operasional usaha UMKM seperti **Toko Firman** (berlokasi di Labuhan Ratu, Kecamatan Kedaton, Kota Bandar Lampung, tepat di seberang Mie Goyang Palapa). Selama ini, pencatatan transaksi, pemeriksaan stok, dan rekapitulasi omzet masih dilakukan secara manual sehingga menyulitkan penelusuran data dan pemantauan stok.

### Identifikasi Masalah
1. **Data produk & stok:** Membutuhkan pengelolaan yang terorganisasi.
2. **Pencatatan transaksi:** Penjualan perlu tersimpan secara terstruktur.
3. **Pembaruan stok:** Jumlah stok harus sesuai barang yang terjual.
4. **Riwayat penjualan:** Transaksi perlu mudah ditelusuri kembali.
5. **Rekap omzet:** Nilai penjualan perlu dirangkum otomatis dari data transaksi.

---

## 2. Tujuan dan Deskripsi Aplikasi
### Deskripsi Aplikasi
**NaikOmzet** adalah aplikasi **Smart Cashier berbasis digital** yang mengintegrasikan pengelolaan produk, stok, transaksi penjualan, kalkulator kasir, riwayat transaksi, dan laporan omzet (harian, mingguan, bulanan, tahunan) dalam satu platform web responsif untuk **Toko Firman**.

### Tujuan Proyek
1. **Mengembangkan aplikasi:** Menyediakan kasir digital untuk mendukung penjualan UMKM.
2. **Mengelola produk & stok:** Mempermudah pengaturan data produk, unggah gambar, dan tambah stok cepat.
3. **Mendigitalisasi transaksi:** Mencatat transaksi penjualan secara terstruktur.
4. **Mengotomatisasi stok:** Memperbarui stok otomatis setelah transaksi berhasil disimpan.
5. **Menyajikan laporan:** Menyediakan riwayat transaksi, grafik pendapatan, dan rekap omzet.

---

## 3. Profil Mitra & Target Pengguna
### Profil Mitra
- **Nama Usaha:** Toko Firman
- **Bidang Usaha:** UMKM perdagangan barang kebutuhan sehari-hari (beras, minyak goreng, gula, telur, mi instan, air mineral, gas & galon, dan kebutuhan rumah tangga lainnya).
- **Lokasi:** Labuhan Ratu, Kecamatan Kedaton, Kota Bandar Lampung, tepat di seberang Mie Goyang Palapa.

### Target Pengguna (Internal)
1. **Pemilik Toko:** Mengelola produk, stok, kategori, dan laporan omzet.
2. **Petugas Kasir:** Mencatat transaksi penjualan melalui fitur Smart Cashier (POS) dan kalkulator.
3. **Pengguna Internal:** Disesuaikan dengan kebutuhan operasional Toko Firman.

---

## 4. Identifikasi Kebutuhan dan 6 Fitur Utama
1. **01 — Pengelolaan Produk:** Tambah, lihat, ubah, dan hapus data produk lengkap dengan unggah foto produk dari web.
2. **02 — Pengelolaan Stok:** Mencatat dan memantau jumlah persediaan serta fitur **+Stok** cepat dan peringatan stok menipis (`stock <= 20`).
3. **03 — Transaksi Penjualan (Smart Cashier / POS):** Pilih produk, input jumlah, hitung total & kembalian otomatis, dilengkapi **Kalkulator Toko** dan cetak struk.
4. **04 — Pembaruan Stok Otomatis:** Stok barang berkurang otomatis di database saat transaksi kasir disimpan.
5. **05 — Riwayat Transaksi:** Melihat kembali seluruh transaksi tersimpan secara terstruktur.
6. **06 — Laporan Omzet:** Grafik pendapatan **Harian, Mingguan, Bulanan, dan Tahunan**, filter rentang tanggal, daftar produk terlaris, cetak laporan, dan **Export CSV**.

---

## 5. User Flow / Alur Proses Bisnis NaikOmzet
```
[1. Pilih Produk]
   --> [2. Input Jumlah]
   --> [3. Hitung Total & Kembalian]
   --> [4. Simpan Transaksi]
   --> [5. Stok Diperbarui Otomatis]
   --> [6. Riwayat & Laporan Omzet Tersedia]
```

---

## 6. Kebutuhan Fungsional dan Nonfungsional
- **FR-01:** Sistem menyediakan autentikasi pengguna internal (`/login`).
- **FR-02:** Sistem mendukung CRUD produk (termasuk upload gambar), kategori, dan restock cepat.
- **FR-03:** Sistem menyediakan antarmuka Kasir (POS) dan Kalkulator untuk mencatat transaksi penjualan.
- **FR-04:** Sistem mengurangi stok produk secara atomik dalam `DB::transaction` setiap transaksi berhasil disimpan.
- **FR-05:** Sistem menyajikan grafik pendapatan (harian, mingguan, bulanan, tahunan) dan laporan omzet yang dapat dicetak serta di-export ke CSV.
- **NFR-01:** Dibangun dengan Laravel 13, Inertia.js, Vue.js 3, dan Tailwind CSS 4 dengan transisi SPA yang cepat, responsif, dan beranimasi halus.
