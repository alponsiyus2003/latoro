<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
requireLogin(['admin']);
setViewMode('dashboard');

$admin = currentUser();
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $reqId  = intval($_POST['request_id'] ?? 0);
    $aksi   = $_POST['aksi'] ?? '';
    $catatan = trim($_POST['catatan_admin'] ?? '');

    $stmt = $pdo->prepare('SELECT * FROM delete_requests WHERE id = ? AND status = "pending"');
    $stmt->execute([$reqId]);
    $req = $stmt->fetch();

    if ($req) {
        if ($aksi === 'setuju') {
            if ($req['tipe'] === 'edit') {
                // Terapkan perubahan data/role yang diajukan staff ke akun target
                $stmt = $pdo->prepare('UPDATE users SET nama = ?, email = ?, no_hp = ?, alamat = ?, role = ? WHERE id = ?');
                $stmt->execute([
                    $req['new_nama'],
                    $req['new_email'],
                    $req['new_no_hp'],
                    $req['new_alamat'],
                    $req['new_role'],
                    $req['target_user_id'],
                ]);
                $success = 'Pengajuan disetujui, data/role akun telah diperbarui.';
            } else {
                // Hapus target user/staff
                $pdo->prepare('DELETE FROM users WHERE id = ?')->execute([$req['target_user_id']]);
                $success = 'Pengajuan disetujui, akun telah dihapus.';
            }
            $stmt = $pdo->prepare('UPDATE delete_requests SET status = "disetujui", admin_id = ?, catatan_admin = ?, updated_at = NOW() WHERE id = ?');
            $stmt->execute([$admin['id'], $catatan, $reqId]);
        } elseif ($aksi === 'tolak') {
            $stmt = $pdo->prepare('UPDATE delete_requests SET status = "ditolak", admin_id = ?, catatan_admin = ?, updated_at = NOW() WHERE id = ?');
            $stmt->execute([$admin['id'], $catatan, $reqId]);
            $success = 'Pengajuan ditolak.';
        }
    }
}

$pending = $pdo->query("
    SELECT dr.*, s.nama AS staff_nama, t.nama AS target_nama, t.role AS target_role, t.email AS target_email
    FROM delete_requests dr
    JOIN users s ON s.id = dr.staff_id
    JOIN users t ON t.id = dr.target_user_id
    WHERE dr.status = 'pending'
    ORDER BY dr.created_at ASC
")->fetchAll();

$history = $pdo->query("
    SELECT dr.*, s.nama AS staff_nama, t.nama AS target_nama
    FROM delete_requests dr
    JOIN users s ON s.id = dr.staff_id
    LEFT JOIN users t ON t.id = dr.target_user_id
    WHERE dr.status != 'pending'
    ORDER BY dr.updated_at DESC LIMIT 10
")->fetchAll();

$pageTitle = 'Persetujuan Ubah/Hapus Akun';
require __DIR__ . '/../includes/dash_header.php';
?>

<?php if ($success): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?>

<div class="card mb-4">
    <div class="card-header"><i class="fas fa-clipboard-check mr-1"></i> Menunggu Persetujuan (<?= count($pending) ?>)</div>
    <div class="card-body table-responsive">
        <table class="table table-bordered">
            <thead class="thead-light">
            <tr><th>Diajukan Oleh</th><th>Target</th><th>Role Target</th><th>Tipe</th><th>Detail</th><th>Tanggal</th><th>Aksi</th></tr>
            </thead>
            <tbody>
            <?php foreach ($pending as $p): ?>
                <tr>
                    <td><?= e($p['staff_nama']) ?></td>
                    <td><?= e($p['target_nama']) ?><br><small class="text-secondary"><?= e($p['target_email']) ?></small></td>
                    <td><span class="badge badge-secondary"><?= e($p['target_role']) ?></span></td>
                    <td>
                        <?php if ($p['tipe'] === 'edit'): ?>
                            <span class="badge badge-warning">Ubah Data/Role</span>
                        <?php else: ?>
                            <span class="badge badge-danger">Hapus Akun</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if ($p['tipe'] === 'edit'): ?>
                            <small>
                                Nama: <?= e($p['new_nama']) ?><br>
                                Email: <?= e($p['new_email']) ?><br>
                                No HP: <?= e($p['new_no_hp']) ?><br>
                                Alamat: <?= e($p['new_alamat']) ?><br>
                                Role baru: <span class="badge badge-info"><?= e($p['new_role']) ?></span><br>
                                Alasan: <?= e($p['alasan']) ?>
                            </small>
                        <?php else: ?>
                            <?= e($p['alasan']) ?>
                        <?php endif; ?>
                    </td>
                    <td><?= date('d M Y H:i', strtotime($p['created_at'])) ?></td>
                    <td style="min-width:220px;">
                        <form method="POST" class="form-inline">
                            <input type="hidden" name="request_id" value="<?= (int)$p['id'] ?>">
                            <input type="text" name="catatan_admin" class="form-control form-control-sm mb-1 mr-1" placeholder="Catatan (opsional)" style="width:130px;">
                            <button type="submit" name="aksi" value="setuju" class="btn btn-sm btn-success mb-1" onclick="return confirm('Setujui pengajuan ini?');">
                                <i class="fas fa-check"></i> Setujui
                            </button>
                            <button type="submit" name="aksi" value="tolak" class="btn btn-sm btn-danger mb-1">
                                <i class="fas fa-times"></i> Tolak
                            </button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($pending)): ?>
                <tr><td colspan="7" class="text-center text-secondary">Tidak ada pengajuan yang menunggu.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="card">
    <div class="card-header"><i class="fas fa-history mr-1"></i> Riwayat Persetujuan</div>
    <div class="card-body table-responsive">
        <table class="table table-bordered">
            <thead class="thead-light">
            <tr><th>Diajukan Oleh</th><th>Target</th><th>Tipe</th><th>Status</th><th>Catatan Admin</th><th>Tanggal</th></tr>
            </thead>
            <tbody>
            <?php foreach ($history as $h): ?>
                <tr>
                    <td><?= e($h['staff_nama']) ?></td>
                    <td><?= e($h['target_nama'] ?? '(dihapus)') ?></td>
                    <td>
                        <?php if ($h['tipe'] === 'edit'): ?>
                            <span class="badge badge-warning">Ubah Data/Role</span>
                        <?php else: ?>
                            <span class="badge badge-danger">Hapus Akun</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if ($h['status'] === 'disetujui'): ?>
                            <span class="badge badge-success">Disetujui</span>
                        <?php else: ?>
                            <span class="badge badge-danger">Ditolak</span>
                        <?php endif; ?>
                    </td>
                    <td><?= e($h['catatan_admin']) ?></td>
                    <td><?= $h['updated_at'] ? date('d M Y H:i', strtotime($h['updated_at'])) : '-' ?></td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($history)): ?>
                <tr><td colspan="6" class="text-center text-secondary">Belum ada riwayat.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require __DIR__ . '/../includes/dash_footer.php'; ?>
