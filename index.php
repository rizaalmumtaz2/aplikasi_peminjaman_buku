<?php
require_once 'config.php';
requireLogin();

$search = trim($_GET['q'] ?? '');

// Query mengambil setiap eksemplar buku beserta info petugas pencatat & status pinjaman aktif (tanggal_kembali IS NULL)
$sql = "
    SELECT 
        b.id,
        b.judul,
        b.penulis,
        b.id_petugas,
        u_petugas.nama AS nama_petugas,
        p_aktif.id AS id_pinjaman_aktif,
        p_aktif.tanggal_pinjam,
        u_peminjam.nama AS nama_peminjam
    FROM buku b
    JOIN users u_petugas ON b.id_petugas = u_petugas.id
    LEFT JOIN peminjaman p_aktif ON b.id = p_aktif.id_buku AND p_aktif.tanggal_kembali IS NULL
    LEFT JOIN users u_peminjam ON p_aktif.id_peminjam = u_peminjam.id
";

$params = [];
if ($search !== '') {
    $sql .= " WHERE b.judul LIKE ? OR b.penulis LIKE ? OR b.id = ?";
    $params = ["%$search%", "%$search%", is_numeric($search) ? (int)$search : 0];
}
$sql .= " ORDER BY b.judul ASC, b.id ASC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$daftar_buku = $stmt->fetchAll();

include 'header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <div>
        <h3 class="mb-0">Katalog Eksemplar Buku</h3>
        <small class="text-muted">Setiap baris mewakili 1 eksemplar fisik buku dengan ID unik.</small>
    </div>
    <?php if (isPetugas()): ?>
        <a href="buku_tambah.php" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i>Tambah Eksemplar Buku
        </a>
    <?php endif; ?>
</div>

<div class="card p-3 mb-4">
    <form method="GET" class="row g-2">
        <div class="col-md-10">
            <input type="text" name="q" class="form-control" placeholder="Cari berdasarkan ID eksemplar, judul buku, atau penulis..." value="<?= e($search) ?>">
        </div>
        <div class="col-md-2 d-grid">
            <button type="submit" class="btn btn-secondary"><i class="bi bi-search me-1"></i>Cari</button>
        </div>
    </form>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th width="10%">ID Eksemplar</th>
                    <th width="30%">Judul Buku</th>
                    <th width="20%">Penulis</th>
                    <th width="15%">Dicatat Oleh</th>
                    <th width="12%">Status</th>
                    <th width="13%" class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($daftar_buku)): ?>
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">Belum ada data eksemplar buku.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($daftar_buku as $buku): ?>
                        <?php $sedang_dipinjam = !is_null($buku['id_pinjaman_aktif']); ?>
                        <tr>
                            <td><span class="badge bg-secondary">#<?= e($buku['id']) ?></span></td>
                            <td class="fw-semibold"><?= e($buku['judul']) ?></td>
                            <td><?= e($buku['penulis']) ?></td>
                            <td class="small text-muted">
                                <?= e($buku['nama_petugas']) ?> (ID: <?= e($buku['id_petugas']) ?>)
                            </td>
                            <td>
                                <?php if ($sedang_dipinjam): ?>
                                    <span class="badge badge-dipinjam">Sedang Dipinjam</span>
                                    <?php if (isPetugas()): ?>
                                        <div class="small text-muted mt-1">Oleh: <?= e($buku['nama_peminjam']) ?></div>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <span class="badge badge-tersedia">Tersedia</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end">
                                <div class="btn-group btn-group-sm">
                                    <?php if (!$sedang_dipinjam): ?>
                                        <form method="POST" action="pinjam.php" class="d-inline" onsubmit="return confirm('Pinjam eksemplar #<?= e($buku['id']) ?> - <?= e(addslashes($buku['judul'])) ?>?');">
                                            <input type="hidden" name="id_buku" value="<?= e($buku['id']) ?>">
                                            <button type="submit" class="btn btn-success">
                                                <i class="bi bi-journal-arrow-up me-1"></i>Pinjam
                                            </button>
                                        </form>
                                    <?php else: ?>
                                        <button class="btn btn-outline-secondary" disabled>Dipinjam</button>
                                    <?php endif; ?>

                                    <?php if (isPetugas()): ?>
                                        <a href="buku_edit.php?id=<?= e($buku['id']) ?>" class="btn btn-warning ms-1" title="Ubah Data Buku">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include 'footer.php'; ?>
