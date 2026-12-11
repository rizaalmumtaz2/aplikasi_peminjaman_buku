<?php
require_once 'config.php';
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Peminjaman Buku - Perpustakaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background-color: #f4f6f9; }
        .navbar-brand { font-weight: 700; letter-spacing: 0.5px; }
        .card { border: none; box-shadow: 0 2px 8px rgba(0,0,0,0.06); border-radius: 10px; }
        .badge-tersedia { background-color: #198754; }
        .badge-dipinjam { background-color: #dc3545; }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4 shadow-sm">
    <div class="container">
        <a class="navbar-brand" href="index.php"><i class="bi bi-book-half me-2"></i>Perpustakaan</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <?php if (isset($_SESSION['user'])): ?>
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link <?= $current_page == 'index.php' ? 'active' : '' ?>" href="index.php">
                            <i class="bi bi-collection me-1"></i>Katalog Eksemplar Buku
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $current_page == 'riwayat.php' ? 'active' : '' ?>" href="riwayat.php">
                            <i class="bi bi-clock-history me-1"></i>
                            <?= isPetugas() ? 'Semua Transaksi & Pengembalian' : 'Riwayat Peminjaman Saya' ?>
                        </a>
                    </li>
                    <?php if (isPetugas()): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= $current_page == 'buku_tambah.php' ? 'active' : '' ?>" href="buku_tambah.php">
                            <i class="bi bi-plus-circle me-1"></i>Tambah Eksemplar
                        </a>
                    </li>
                    <?php endif; ?>
                </ul>
                <div class="d-flex align-items-center text-white">
                    <span class="me-3 small">
                        <i class="bi bi-person-circle me-1"></i>
                        <strong><?= e($_SESSION['user']['nama']) ?></strong>
                        <span class="badge <?= isPetugas() ? 'bg-warning text-dark' : 'bg-info text-dark' ?> ms-1">
                            <?= isPetugas() ? 'Petugas' : 'Peminjam' ?> (ID: <?= e($_SESSION['user']['id']) ?>)
                        </span>
                    </span>
                    <a href="logout.php" class="btn btn-outline-light btn-sm"><i class="bi bi-box-arrow-right me-1"></i>Keluar</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</nav>
<div class="container pb-5">
    <?php if ($err = getFlash('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i><?= e($err) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    <?php if ($suc = getFlash('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i><?= e($suc) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
