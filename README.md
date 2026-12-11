# Aplikasi Koleksi Buku & Riwayat Peminjaman

Aplikasi web berbasis **PHP Native (PDO)** dan **MySQL (InnoDB)** yang dibangun 100% sesuai spesifikasi pada dokumen `Rancangan_Peminjaman_Buku.pdf`.

## Struktur File
- `database.sql` — Skema tabel `users`, `buku` (per eksemplar), `peminjaman`, indeks, foreign key, serta data uji (Rina, Andi, buku Dasar Laravel, dll.).
- `config.php` — Koneksi database PDO dan konfigurasi hak akses `isPetugas()` di sisi server.
- `login.php` & `register.php` & `logout.php` — Autentikasi satu akun untuk identitas pengguna, petugas, dan peminjam.
- `index.php` — Katalog seluruh eksemplar buku dan status ketersediaannya secara real-time.
- `buku_tambah.php` & `buku_edit.php` — Form khusus Petugas untuk menambah eksemplar (otomatis mengisi `id_petugas`) dan mengubah data buku.
- `pinjam.php` — Proses peminjaman menggunakan transaksi MySQL dan penguncian baris (`SELECT ... FOR UPDATE`) untuk mencegah bentrok peminjaman bersamaan.
- `riwayat.php` & `kembali.php` — Riwayat peminjaman dan pencatatan pengembalian oleh Petugas dengan validasi `tanggal_kembali >= tanggal_pinjam`.

## Cara Menjalankan (XAMPP / Laragon)
1. Salin folder `aplikasi_peminjaman_buku` ke dalam folder `htdocs` (XAMPP) atau `www` (Laragon).
2. Buka **phpMyAdmin**, lalu impor file `database.sql`.
3. Sesuaikan pengaturan koneksi database di `config.php` jika diperlukan (default: user `root`, password kosong).
4. Buka browser dan akses `http://localhost/aplikasi_peminjaman_buku/`.

## Akun Uji Bawaan (Password: `123456`)
- **Petugas:** `rina` (ID: 2) atau `admin` (ID: 1)
- **Peminjam:** `andi` (ID: 5) atau `budi` (ID: 6)
