<?php
require_once 'config.php';

if (isset($_SESSION['user'])) {
    header("Location: index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama     = trim($_POST['nama'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $kode     = trim($_POST['kode'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($nama === '' || $username === '' || $email === '' || $kode === '' || $password === '') {
        setFlash('error', 'Semua kolom wajib diisi.');
    } else {
        try {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (nama, username, email, kode, password) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$nama, $username, $email, $kode, $hash]);
            setFlash('success', 'Registrasi berhasil! Silakan login.');
            header("Location: login.php");
            exit;
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                setFlash('error', 'Username atau Email sudah terdaftar.');
            } else {
                setFlash('error', 'Terjadi kesalahan: ' . $e->getMessage());
            }
        }
    }
}
include 'header.php';
?>
<div class="row justify-content-center mt-3">
    <div class="col-md-6">
        <div class="card p-4">
            <h4 class="mb-3 text-center"><i class="bi bi-person-plus me-2"></i>Daftar Akun Baru</h4>
            <form method="POST" action="">
                <div class="mb-3">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="nama" class="form-control" required>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" name="username" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Kode Anggota / NIM / NIP</label>
                        <input type="text" name="kode" class="form-control" placeholder="Contoh: ANG-007" required>
                        <div class="form-text">Gunakan prefix <code>PTG-</code> hanya untuk kode petugas.</div>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-success w-100">Daftar</button>
            </form>
            <hr>
            <div class="text-center small">
                Sudah punya akun? <a href="login.php">Login di sini</a>
            </div>
        </div>
    </div>
</div>
<?php include 'footer.php'; ?>
