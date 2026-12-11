<?php
require_once 'config.php';
requirePetugas();

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM buku WHERE id = ?");
$stmt->execute([$id]);
$buku = $stmt->fetch();

if (!$buku) {
    setFlash('error', 'Data eksemplar buku tidak ditemukan.');
    header("Location: index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul   = trim($_POST['judul'] ?? '');
    $penulis = trim($_POST['penulis'] ?? '');

    if ($judul === '' || $penulis === '') {
        setFlash('error', 'Judul dan Penulis wajib diisi.');
    } else {
        $upd = $pdo->prepare("UPDATE buku SET judul = ?, penulis = ? WHERE id = ?");
        $upd->execute([$judul, $penulis, $id]);
        setFlash('success', "Data eksemplar #$id berhasil diperbarui.");
        header("Location: index.php");
        exit;
    }
}

include 'header.php';
?>
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card p-4">
            <h4 class="mb-3"><i class="bi bi-pencil-square me-2"></i>Ubah Data Eksemplar #<?= e($buku['id']) ?></h4>
            <form method="POST" action="">
                <div class="mb-3">
                    <label class="form-label">Judul Buku</label>
                    <input type="text" name="judul" class="form-control" maxlength="150" value="<?= e($buku['judul']) ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Penulis</label>
                    <input type="text" name="penulis" class="form-control" maxlength="100" value="<?= e($buku['penulis']) ?>" required>
                </div>
                <div class="d-flex justify-content-between">
                    <a href="index.php" class="btn btn-outline-secondary">Batal</a>
                    <button type="submit" class="btn btn-warning">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php include 'footer.php'; ?>
