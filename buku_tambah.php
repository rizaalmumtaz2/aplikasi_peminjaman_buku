<?php
require_once 'config.php';
requirePetugas();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul      = trim($_POST['judul'] ?? '');
    $penulis    = trim($_POST['penulis'] ?? '');
    $jumlah     = max(1, min(50, (int)($_POST['jumlah'] ?? 1)));
    $id_petugas = $_SESSION['user']['id'];

    if ($judul === '' || $penulis === '') {
        setFlash('error', 'Judul dan Penulis wajib diisi.');
    } else {
        $stmt = $pdo->prepare("INSERT INTO buku (judul, penulis, id_petugas) VALUES (?, ?, ?)");
        for ($i = 0; $i < $jumlah; $i++) {
            $stmt->execute([$judul, $penulis, $id_petugas]);
        }
        setFlash('success', 'Berhasil menambahkan ' . $jumlah . ' eksemplar buku "' . $judul . '" (Dicatat oleh ID Petugas: ' . $id_petugas . ').');
        header("Location: index.php");
        exit;
    }
}

include 'header.php';
?>
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card p-4">
            <h4 class="mb-3"><i class="bi bi-book-fill me-2"></i>Tambah Eksemplar Buku</h4>
            <p class="text-muted small">
                Petugas pencatat otomatis tercatat sebagai: <strong><?= e($_SESSION['user']['nama']) ?> (ID: <?= e($_SESSION['user']['id']) ?>)</strong>
            </p>
            <form method="POST" action="">
                <div class="mb-3">
                    <label class="form-label">Judul Buku</label>
                    <input type="text" name="judul" class="form-control" maxlength="150" placeholder="Contoh: Dasar Laravel" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Penulis</label>
                    <input type="text" name="penulis" class="form-control" maxlength="100" placeholder="Contoh: Taylor Otwell" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Jumlah Eksemplar Fisik</label>
                    <input type="number" name="jumlah" class="form-control" value="1" min="1" max="50" required>
                    <div class="form-text">Setiap eksemplar akan disimpan sebagai baris terpisah dengan ID unik.</div>
                </div>
                <div class="d-flex justify-content-between">
                    <a href="index.php" class="btn btn-outline-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary">Simpan Buku</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php include 'footer.php'; ?>