# BaliExplore — Project Capstone

Aplikasi web sederhana untuk menampilkan paket wisata Bali dan mengelola pemesanan paket wisata. Dibuat menggunakan HTML, CSS, JavaScript, PHP, dan MariaDB.

## Fitur
1. **Beranda** — navigasi aplikasi, daftar paket wisata, gambar, deskripsi, dan tautan video promosi YouTube.
2. **Pemesanan** — form data pemesan, pilihan paket, tanggal, durasi, jumlah peserta, dan layanan perjalanan.
3. **Kalkulasi otomatis** — estimasi biaya berubah sesuai layanan yang dipilih, durasi, dan jumlah peserta.
4. **Daftar pesanan** — menampilkan data pemesanan yang tersimpan.
5. **Edit dan hapus** — memperbarui pesanan atau menghapusnya melalui halaman konfirmasi.

## Aturan harga layanan
Harga dihitung per peserta per hari:
- Penginapan: Rp1.000.000
- Transportasi: Rp1.200.000
- Makanan: Rp500.000

Rumus:
`Total = (jumlah harga layanan yang dipilih) × durasi (hari) × jumlah peserta`

**Catatan koreksi contoh pada slide tugas:** jika memilih Penginapan dan Transportasi, harga layanan adalah Rp2.200.000. Untuk 2 hari dan 2 peserta, total yang benar adalah `Rp2.200.000 × 2 × 2 = Rp8.800.000`, bukan Rp4.800.000.

## Cara menjalankan dengan XAMPP
1. Pastikan Apache dan MySQL/MariaDB aktif dari XAMPP Control Panel.
2. Ekstrak folder `bali_capstone` ke `C:\xampp\htdocs\`.
3. Buka `http://localhost/phpmyadmin`.
4. Pilih menu **Import**, lalu impor file `database.sql`. File ini membuat database `wisata_bali`, tabel, dan contoh paket wisata Bali.
5. Jika username/password MariaDB berbeda dari konfigurasi default XAMPP, ubah nilai `$user` dan `$pass` di `config.php`.
6. Buka `http://localhost/bali_capstone/`.

## Struktur folder
```text
bali_capstone/
├── config.php
├── database.sql
├── index.php
├── pesan.php
├── pesanan.php
├── edit.php
├── hapus.php
├── style.css
├── script.js
└── README.md
```

## Catatan
- Foto dan tautan video menggunakan URL eksternal sehingga koneksi internet diperlukan untuk menampilkannya.
- Tautan video YouTube pada data awal berupa hasil pencarian video berdasarkan destinasi; dapat diganti dengan URL video promosi yang dipilih.
- Ini merupakan aplikasi demonstrasi tugas kuliah. Untuk penggunaan produksi, tambahkan autentikasi admin, CSRF protection, dan pembatasan akses halaman pengelolaan pesanan.
