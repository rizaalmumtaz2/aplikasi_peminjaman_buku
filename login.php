<?php
require_once 'config.php';

if (isset($_SESSION['user'])) {
    header("Location: index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login_id = trim($_POST['login_id'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($login_id === '' || $password === '') {
        setFlash('error', 'Username/Email dan Password wajib diisi.');
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? OR email = ? LIMIT 1");
        $stmt->execute([$login_id, $login_id]);
        $user = $stmt->fetch();

        // Mendukung password_verify (hash) maupun plain text jika data dummy dimasukkan manual
        if ($user && (password_verify($password, $user['password']) || $password === $user['password'])) {
            $_SESSION['user'] = [
                'id'       => $user['id'],
                'nama'     => $user['nama'],
                'username' => $user['username'],
                'email'    => $user['email'],
                'kode'     => $user['kode']
            ];
            setFlash('success', 'Selamat datang, ' . $user['nama'] . '!');
            header("Location: index.php");
            exit;
        } else {
            setFlash('error', 'Username/Email atau Password salah.');
        }
    }
}
include 'header.php';
?>
<div class="row justify-content-center mt-4">
    <div class="col-md-5">
        <div class="card p-4">
            <h4 class="mb-3 text-center"><i class="bi bi-box-arrow-in-right me-2"></i>Login Perpustakaan</h4>
            <form method="POST" action="">
                <div class="mb-3">
                    <label class="form-label">Username atau Email</label>
                    <input type="text" name="login_id" class="form-control" placeholder="Contoh: rina atau andi" required autofocus>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">Masuk</button>
            </form>
            <hr>
            <div class="text-center small">
                Belum punya akun? <a href="register.php">Daftar Akun Baru</a>
            </div>
            <div class="mt-3 p-2 bg-light rounded small text-muted">
                <strong>Akun Uji (Password: <code>123456</code>):</strong><br>
                • Petugas: <code>rina</code> (ID: 2) atau <code>admin</code> (ID: 1)<br>
                • Peminjam: <code>andi</code> (ID: 5) atau <code>budi</code> (ID: 6)
            </div>
        </div>
    </div>
</div>
<?php include 'footer.php'; ?>
