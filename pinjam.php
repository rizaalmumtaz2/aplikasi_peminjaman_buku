<?php
require_once 'config.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

$id_buku     = (int)($_POST['id_buku'] ?? 0);
$id_peminjam = (int)$_SESSION['user']['id'];
$tgl_pinjam  = date('Y-m-d');

if ($id_buku <= 0) {
    setFlash('error', 'Eksemplar buku tidak valid.');
    header("Location: index.php");
    exit;
}

try {
    $pdo->beginTransaction();

    // 1. Kunci baris buku dengan SELECT ... FOR UPDATE
    $stmtBuku = $pdo->prepare("SELECT id, judul FROM buku WHERE id = ? FOR UPDATE");
    $stmtBuku->execute([$id_buku]);
    $buku = $stmtBuku->fetch();

    if (!$buku) {
        $pdo->rollBack();
        setFlash('error', 'Eksemplar buku tidak ditemukan.');
        header("Location: index.php");
        exit;
    }

    // 2. Cek apakah buku masih memiliki pinjaman aktif (tanggal_kembali IS NULL)
    $stmtCek = $pdo->prepare("SELECT id FROM peminjaman WHERE id_buku = ? AND tanggal_kembali IS NULL LIMIT 1");
    $stmtCek->execute([$id_buku]);
    $pinjamanAktif = $stmtCek->fetch();

    if ($pinjamanAktif) {
        $pdo->rollBack();
        setFlash('error', 'Buku "' . $buku['judul'] . '" (Eksemplar #' . $id_buku . ') sedang dipinjam dan belum dikembalikan.');
        header("Location: index.php");
        exit;
    }

    // 3. Simpan peminjaman baru dengan tanggal_kembali = NULL
    $stmtInsert = $pdo->prepare("
        INSERT INTO peminjaman (id_buku, id_peminjam, tanggal_pinjam, tanggal_kembali) 
        VALUES (?, ?, ?, NULL)
    ");
    $stmtInsert->execute([$id_buku, $id_peminjam, $tgl_pinjam]);

    $pdo->commit();
    setFlash('success', 'Berhasil meminjam buku "' . $buku['judul'] . '" (Eksemplar #' . $id_buku . ').');
} catch (Exception $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    setFlash('error', 'Gagal memproses peminjaman: ' . $e->getMessage());
}

header("Location: index.php");
exit;
