<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
requireLogin(['staff']);
setViewMode('dashboard');

$staff = currentUser();

$stmt = $pdo->prepare("
    SELECT dr.*, t.nama AS target_nama, t.email AS target_email, t.role AS target_role
    FROM delete_requests dr
    LEFT JOIN users t ON t.id = dr.target_user_id
    WHERE dr.staff_id = ?
    ORDER BY dr.created_at DESC
");
$stmt->execute([$staff['id']]);
$requests = $stmt->fetchAll();

$pageTitle = 'Pengajuan Saya';
require __DIR__ . '/../includes/dash_header.php';
?>

<div class="card">
    <div class="card-header"><i class="fas fa-paper-plane mr-1"></i> Riwayat Pengajuan (Ubah Data/Role & Hapus Akun)</div>
    <div class="card-body table-responsive">
        <table class="table table-bordered">
            <thead class="thead-light">
            <tr><th>Target</th><th>Role Saat Ini</th><th>Tipe</th><th>Alasan</th><th>Status</th><th>Catatan Admin</th><th>Tanggal</th></tr>
            </thead>
            <tbody>
            <?php foreach ($requests as $r): ?>
                <tr>
                    <td><?= e($r['target_nama'] ?? '(sudah dihapus)') ?></td>
                    <td><span class="badge badge-secondary"><?= e($r['target_role'] ?? '-') ?></span></td>
                    <td>
                        <?php if ($r['tipe'] === 'edit'): ?>
                            <span class="badge badge-warning">Ubah Data/Role</span>
                        <?php else: ?>
                            <span class="badge badge-danger">Hapus Akun</span>
                        <?php endif; ?>
                    </td>
                    <td><?= e($r['alasan']) ?></td>
                    <td>
                        <?php if ($r['status'] === 'pending'): ?>
                            <span class="badge badge-warning">Menunggu</span>
                        <?php elseif ($r['status'] === 'disetujui'): ?>
                            <span class="badge badge-success">Disetujui</span>
                        <?php else: ?>
                            <span class="badge badge-danger">Ditolak</span>
                        <?php endif; ?>
                    </td>
                    <td><?= e($r['catatan_admin']) ?></td>
                    <td><?= date('d M Y H:i', strtotime($r['created_at'])) ?></td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($requests)): ?>
                <tr><td colspan="7" class="text-center text-secondary">Belum ada pengajuan.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require __DIR__ . '/../includes/dash_footer.php'; ?>
