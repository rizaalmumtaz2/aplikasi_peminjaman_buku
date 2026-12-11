<?php
require_once 'config.php';
requireLogin();

$user_id = (int)$_SESSION['user']['id'];
$petugas = isPetugas();

// Petugas melihat semua transaksi; Peminjam hanya melihat riwayatnya sendiri
if ($petugas) {
    $sql = "
        SELECT 
            p.id,
            p.id_buku,
            b.judul,
            b.penulis,
            p.id_peminjam,
            u.nama AS nama_peminjam,
            u.kode AS kode_peminjam,
            p.tanggal_pinjam,
            p.tanggal_kembali
        FROM peminjaman p
        JOIN buku b ON p.id_buku = b.id
        JOIN users u ON p.id_peminjam = u.id
        ORDER BY (p.tanggal_kembali IS NULL) DESC, p.id DESC
    ";
    $stmt = $pdo->query($sql);
} else {
    $sql = "
        SELECT 
            p.id,
            p.id_buku,
            b.judul,
            b.penulis,
            p.id_peminjam,
            u.nama AS nama_peminjam,
            u.kode AS kode_peminjam,
            p.tanggal_pinjam,
            p.tanggal_kembali
        FROM peminjaman p
        JOIN buku b ON p.id_buku = b.id
        JOIN users u ON p.id_peminjam = u.id
        WHERE p.id_peminjam = ?
        ORDER BY (p.tanggal_kembali IS NULL) DESC, p.id DESC
    ";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$user_id]);
}

$riwayat = $stmt->fetchAll();
include 'header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h3 class="mb-0"><?= $petugas ? 'Daftar Transaksi & Pengembalian Buku' : 'Riwayat Peminjaman Saya' ?></h3>
        <small class="text-muted">
            <?= $petugas ? 'Petugas dapat mencatat pengembalian untuk pinjaman yang masih aktif.' : 'Daftar buku yang sedang maupun pernah Anda pinjam.' ?>
        </small>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>ID Transaksi</th>
                    <th>Eksemplar & Judul Buku</th>
                    <?php if ($petugas): ?>
                        <th>Peminjam</th>
                    <?php endif; ?>
                    <th>Tanggal Pinjam</th>
                    <th>Tanggal Kembali</th>
                    <th>Status</th>
                    <?php if ($petugas): ?>
                        <th class="text-end">Aksi Pengembalian</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($riwayat)): ?>
                    <tr>
                        <td colspan="<?= $petugas ? 7 : 5 ?>" class="text-center py-4 text-muted">Belum ada riwayat peminjaman.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($riwayat as $row): ?>
                        <?php $aktif = is_null($row['tanggal_kembali']); ?>
                        <tr>
                            <td>#<?= e($row['id']) ?></td>
                            <td>
                                <span class="badge bg-secondary me-1">#<?= e($row['id_buku']) ?></span>
                                <strong><?= e($row['judul']) ?></strong>
                                <div class="small text-muted"><?= e($row['penulis']) ?></div>
                            </td>
                            <?php if ($petugas): ?>
                                <td>
                                    <?= e($row['nama_peminjam']) ?>
                                    <div class="small text-muted">ID: <?= e($row['id_peminjam']) ?> (<?= e($row['kode_peminjam']) ?>)</div>
                                </td>
                            <?php endif; ?>
                            <td><?= e($row['tanggal_pinjam']) ?></td>
                            <td>
                                <?= $aktif ? '<span class="text-muted fst-italic">Belum kembali (NULL)</span>' : e($row['tanggal_kembali']) ?>
                            </td>
                            <td>
                                <?php if ($aktif): ?>
                                    <span class="badge bg-warning text-dark">Dipinjam (Aktif)</span>
                                <?php else: ?>
                                    <span class="badge bg-success">Dikembalikan</span>
                                <?php endif; ?>
                            </td>
                            <?php if ($petugas): ?>
                                <td class="text-end">
                                    <?php if ($aktif): ?>
                                        <form method="POST" action="kembali.php" class="d-inline-flex gap-1 align-items-center" onsubmit="return confirm('Catat pengembalian untuk transaksi #<?= e($row['id']) ?>?');">
                                            <input type="hidden" name="id_peminjaman" value="<?= e($row['id']) ?>">
                                            <input type="date" name="tanggal_kembali" class="form-control form-control-sm" value="<?= date('Y-m-d') ?>" min="<?= e($row['tanggal_pinjam']) ?>" required>
                                            <button type="submit" class="btn btn-sm btn-primary text-nowrap">
                                                <i class="bi bi-check2-circle me-1"></i>Kembalikan
                                            </button>
                                        </form>
                                    <?php else: ?>
                                        <span class="text-muted small"><i class="bi bi-check-all"></i> Selesai</span>
                                    <?php endif; ?>
                                </td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include 'footer.php'; ?>
