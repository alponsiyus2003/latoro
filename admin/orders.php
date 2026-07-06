<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
requireLogin(['admin']);
setViewMode('dashboard');

$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_order'])) {
    $id = intval($_POST['order_id']);
    $status = $_POST['status_laundry'];
    $tglSelesai = $_POST['tanggal_selesai'];

    $stmt = $pdo->prepare('UPDATE orders SET status_laundry = ?, tanggal_selesai = ? WHERE id = ?');
    $stmt->execute([$status, $tglSelesai, $id]);
    $success = 'Pesanan berhasil diperbarui.';
}

$orders = $pdo->query("
    SELECT o.*, u.nama, u.email FROM orders o
    JOIN users u ON u.id = o.user_id
    ORDER BY o.created_at DESC
")->fetchAll();

$pageTitle = 'Kelola Pesanan';
require __DIR__ . '/../includes/dash_header.php';
?>

<?php if ($success): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?>

<div class="card">
    <div class="card-header"><i class="fas fa-box mr-1"></i> Semua Pesanan Laundry</div>
    <div class="card-body table-responsive">
        <table class="table table-bordered table-hover">
            <thead class="thead-light">
            <tr>
                <th>#</th><th>Pelanggan</th><th>Layanan</th><th>Berat</th><th>Harga</th>
                <th>Masuk</th><th>Selesai</th><th>Status</th><th>Bayar</th><th>Aksi</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($orders as $i => $o): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= e($o['nama']) ?><br><small class="text-secondary"><?= e($o['email']) ?></small></td>
                    <td><?= e($o['jenis_layanan']) ?></td>
                    <td><?= e($o['berat']) ?> kg</td>
                    <td>Rp <?= number_format($o['harga'], 0, ',', '.') ?></td>
                    <td><?= date('d M Y', strtotime($o['tanggal_masuk'])) ?></td>
                    <td>
                        <form method="POST" class="form-inline">
                            <input type="hidden" name="order_id" value="<?= (int)$o['id'] ?>">
                            <input type="date" name="tanggal_selesai" value="<?= e($o['tanggal_selesai']) ?>" class="form-control form-control-sm mb-1" style="width:135px;">
                    </td>
                    <td>
                            <select name="status_laundry" class="form-control form-control-sm mb-1">
                                <option value="diproses" <?= $o['status_laundry'] === 'diproses' ? 'selected' : '' ?>>Diproses</option>
                                <option value="selesai" <?= $o['status_laundry'] === 'selesai' ? 'selected' : '' ?>>Selesai</option>
                                <option value="diambil" <?= $o['status_laundry'] === 'diambil' ? 'selected' : '' ?>>Diambil</option>
                            </select>
                    </td>
                    <td>
                        <?= $o['status_bayar'] === 'lunas' ? '<span class="badge badge-success">Lunas</span>' : '<span class="badge badge-danger">Belum</span>' ?>
                    </td>
                    <td>
                            <button type="submit" name="update_order" class="btn btn-sm btn-primary mb-1"><i class="fas fa-save"></i></button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($orders)): ?>
                <tr><td colspan="10" class="text-center text-secondary">Belum ada pesanan.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require __DIR__ . '/../includes/dash_footer.php'; ?>
