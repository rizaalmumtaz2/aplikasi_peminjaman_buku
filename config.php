<?php
session_start();

// Konfigurasi Database
$host = 'localhost';
$db   = 'db_perpustakaan';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    die("Koneksi database gagal: " . $e->getMessage());
}

/**
 * Pengaturan Hak Akses Petugas di Sisi Server
 * Sesuai PDF halaman 4: "Skema users yang diberikan belum memperlihatkan kolom peran.
 * Rancangan ini mengasumsikan hak petugas dikonfigurasi di aplikasi."
 * Aturan di aplikasi ini:
 * 1. Username termasuk dalam daftar PETUGAS_USERNAMES, ATAU
 * 2. Kolom `kode` user diawali dengan prefix 'PTG-'
 */
define('PETUGAS_USERNAMES', ['admin', 'rina']);

function isPetugas($userRow = null) {
    if ($userRow === null) {
        if (!isset($_SESSION['user'])) return false;
        $userRow = $_SESSION['user'];
    }
    $username = strtolower($userRow['username'] ?? '');
    $kode = strtoupper($userRow['kode'] ?? '');
    
    if (in_array($username, PETUGAS_USERNAMES)) {
        return true;
    }
    if (strpos($kode, 'PTG-') === 0) {
        return true;
    }
    return false;
}

function requireLogin() {
    if (!isset($_SESSION['user'])) {
        header("Location: login.php");
        exit;
    }
}

function requirePetugas() {
    requireLogin();
    if (!isPetugas()) {
        $_SESSION['flash_error'] = "Akses ditolak! Halaman/aksi ini hanya untuk Petugas.";
        header("Location: index.php");
        exit;
    }
}

function setFlash($type, $message) {
    $_SESSION['flash_' . $type] = $message;
}

function getFlash($type) {
    if (isset($_SESSION['flash_' . $type])) {
        $msg = $_SESSION['flash_' . $type];
        unset($_SESSION['flash_' . $type]);
        return $msg;
    }
    return null;
}

function e($str) {
    return htmlspecialchars((string)$str, ENT_QUOTES, 'UTF-8');
}
