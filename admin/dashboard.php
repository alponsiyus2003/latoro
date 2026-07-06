<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
requireLogin(['admin']);
setViewMode('dashboard');

$totalUser   = $pdo->query("SELECT COUNT(*) c FROM users WHERE role = 'user'")->fetch()['c'];
$totalStaff  = $pdo->query("SELECT COUNT(*) c FROM users WHERE role = 'staff'")->fetch()['c'];
$totalOrder  = $pdo->query("SELECT COUNT(*) c FROM orders")->fetch()['c'];
$belumBayar  = $pdo->query("SELECT COUNT(*) c FROM orders WHERE status_bayar = 'belum_bayar'")->fetch()['c'];
$pendingReq  = $pdo->query("SELECT COUNT(*) c FROM delete_requests WHERE status = 'pending'")->fetch()['c'];

$recentOrders = $pdo->query("SELECT o.*, u.nama FROM orders o JOIN users u ON u.id = o.user_id ORDER BY o.created_at DESC LIMIT 5")->fetchAll();

$pageTitle = 'Dashboard Admin';
require __DIR__ . '/../includes/dash_header.php';
?>

<div class="row">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary h-100 py-2">
            <div class="card-body">
                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total User</div>
                <div class="h5 mb-0 font-weight-bold text-gray-800"><?= (int)$totalUser ?></div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-success h-100 py-2">
            <div class="card-body">
                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Total Staff</div>
                <div class="h5 mb-0 font-weight-bold text-gray-800"><?= (int)$totalStaff ?></div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-info h-100 py-2">
            <div class="card-body">
                <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Total Pesanan</div>
                <div class="h5 mb-0 font-weight-bold text-gray-800"><?= (int)$totalOrder ?></div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-warning h-100 py-2">
            <div class="card-body">
                <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Belum Bayar</div>
                <div class="h5 mb-0 font-weight-bold text-gray-800"><?= (int)$belumBayar ?></div>
            </div>
        </div>
    </div>
</div>

<?php if ($pendingReq > 0): ?>
<div class="alert alert-warning">
    <i class="fas fa-clipboard-check"></i>
    Ada <strong><?= (int)$pendingReq ?></strong> pengajuan hapus akun dari staff yang menunggu persetujuan Anda.
    <a href="approvals.php" class="alert-link">Tinjau sekarang &rarr;</a>
</div>
<?php endif; ?>

<div class="card">
    <div class="card-header"><i class="fas fa-clock mr-1"></i> Pesanan Terbaru</div>
    <div class="card-body table-responsive">
        <table class="table table-bordered">
            <thead class="thead-light">
            <tr><th>Pelanggan</th><th>Layanan</th><th>Selesai</th><th>Status</th><th>Bayar</th></tr>
            </thead>
            <tbody>
            <?php foreach ($recentOrders as $o): ?>
                <tr>
                    <td><?= e($o['nama']) ?></td>
                    <td><?= e($o['jenis_layanan']) ?></td>
                    <td><?= date('d M Y', strtotime($o['tanggal_selesai'])) ?></td>
                    <td><span class="badge badge-secondary"><?= e($o['status_laundry']) ?></span></td>
                    <td><?= $o['status_bayar'] === 'lunas' ? '<span class="badge badge-success">Lunas</span>' : '<span class="badge badge-danger">Belum</span>' ?></td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($recentOrders)): ?>
                <tr><td colspan="5" class="text-center text-secondary">Belum ada pesanan.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require __DIR__ . '/../includes/dash_footer.php'; ?>
