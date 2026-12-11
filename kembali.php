<?php
require_once 'config.php';
requirePetugas();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: riwayat.php");
    exit;
}

$id_peminjaman   = (int)($_POST['id_peminjaman'] ?? 0);
$tanggal_kembali = trim($_POST['tanggal_kembali'] ?? '');

if ($id_peminjaman <= 0 || $tanggal_kembali === '') {
    setFlash('error', 'Data pengembalian tidak valid.');
    header("Location: riwayat.php");
    exit;
}

// Ambil data pinjaman aktif (tanggal_kembali IS NULL)
$stmt = $pdo->prepare("SELECT * FROM peminjaman WHERE id = ? AND tanggal_kembali IS NULL");
$stmt->execute([$id_peminjaman]);
$pinjaman = $stmt->fetch();

if (!$pinjaman) {
    setFlash('error', 'Transaksi peminjaman tidak ditemukan atau sudah dikembalikan sebelumnya.');
    header("Location: riwayat.php");
    exit;
}

// Validasi aturan halaman 4 PDF: "Tanggal kembali harus sama dengan atau sesudah tanggal pinjam."
if ($tanggal_kembali < $pinjaman['tanggal_pinjam']) {
    setFlash('error', "Tanggal kembali ($tanggal_kembali) tidak boleh sebelum tanggal pinjam ({$pinjaman['tanggal_pinjam']}).");
    header("Location: riwayat.php");
    exit;
}

// Update tanggal_kembali (transaksi tetap ada di riwayat, buku otomatis tersedia lagi)
$upd = $pdo->prepare("UPDATE peminjaman SET tanggal_kembali = ? WHERE id = ? AND tanggal_kembali IS NULL");
$upd->execute([$tanggal_kembali, $id_peminjaman]);

setFlash('success', "Pengembalian transaksi #{$id_peminjaman} berhasil dicatat. Buku kembali tersedia.");
header("Location: riwayat.php");
exit;
