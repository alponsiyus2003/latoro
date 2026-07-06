<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
requireLogin(['staff']);
setViewMode('dashboard');

$staff = currentUser();

$totalUser    = $pdo->query("SELECT COUNT(*) c FROM users WHERE role = 'user'")->fetch()['c'];
$totalOrder   = $pdo->query("SELECT COUNT(*) c FROM orders")->fetch()['c'];
$diproses     = $pdo->query("SELECT COUNT(*) c FROM orders WHERE status_laundry = 'diproses'")->fetch()['c'];

$stmt = $pdo->prepare("SELECT COUNT(*) c FROM delete_requests WHERE staff_id = ? AND status = 'pending'");
$stmt->execute([$staff['id']]);
$myPending = $stmt->fetch()['c'];

$recentOrders = $pdo->query("SELECT o.*, u.nama FROM orders o JOIN users u ON u.id = o.user_id ORDER BY o.created_at DESC LIMIT 5")->fetchAll();

$pageTitle = 'Dashboard Staff';
require __DIR__ . '/../includes/dash_header.php';
?>

<div class="row">
    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card border-left-primary h-100 py-2">
            <div class="card-body">
                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total User</div>
                <div class="h5 mb-0 font-weight-bold text-gray-800"><?= (int)$totalUser ?></div>
            </div>
        </div>
    </div>
    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card border-left-info h-100 py-2">
            <div class="card-body">
                <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Pesanan Diproses</div>
                <div class="h5 mb-0 font-weight-bold text-gray-800"><?= (int)$diproses ?> / <?= (int)$totalOrder ?></div>
            </div>
        </div>
    </div>
    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card border-left-warning h-100 py-2">
            <div class="card-body">
                <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Pengajuan Hapus (Pending)</div>
                <div class="h5 mb-0 font-weight-bold text-gray-800"><?= (int)$myPending ?></div>
            </div>
        </div>
    </div>
</div>

<div class="alert alert-info">
    <i class="fas fa-info-circle"></i>
    Sebagai staff, Anda dapat mengelola data user tetapi <strong>penghapusan akun wajib disetujui admin</strong> terlebih dahulu.
    Ajukan lewat menu <a href="users.php" class="alert-link">Kelola User</a>.
</div>

<div class="card">
    <div class="card-header"><i class="fas fa-clock mr-1"></i> Pesanan Terbaru</div>
    <div class="card-body table-responsive">
        <table class="table table-bordered">
            <thead class="thead-light">
            <tr><th>Pelanggan</th><th>Layanan</th><th>Selesai</th><th>Status</th></tr>
            </thead>
            <tbody>
            <?php foreach ($recentOrders as $o): ?>
                <tr>
                    <td><?= e($o['nama']) ?></td>
                    <td><?= e($o['jenis_layanan']) ?></td>
                    <td><?= date('d M Y', strtotime($o['tanggal_selesai'])) ?></td>
                    <td><span class="badge badge-secondary"><?= e($o['status_laundry']) ?></span></td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($recentOrders)): ?>
                <tr><td colspan="4" class="text-center text-secondary">Belum ada pesanan.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require __DIR__ . '/../includes/dash_footer.php'; ?>
