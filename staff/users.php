<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
requireLogin(['staff']);
setViewMode('dashboard');

$staff = currentUser();
$error = '';
$success = '';

// Tambah user baru (staff boleh mengelola / menambah user)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tambah'])) {
    $nama  = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $pass  = $_POST['password'] ?? '';

    if ($nama === '' || $email === '' || $pass === '') {
        $error = 'Semua field wajib diisi.';
    } else {
        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $error = 'Email sudah digunakan.';
        } else {
            $hash = password_hash($pass, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare('INSERT INTO users (nama, email, password, role) VALUES (?, ?, ?, "user")');
            $stmt->execute([$nama, $email, $hash]);
            $success = 'User baru berhasil ditambahkan.';
        }
    }
}

// Staff TIDAK bisa hapus langsung -> hanya bisa mengajukan permintaan hapus ke admin
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ajukan_hapus'])) {
    $targetId = intval($_POST['target_user_id']);
    $alasan   = trim($_POST['alasan'] ?? '');

    // cek belum ada pengajuan pending untuk user yang sama
    $stmt = $pdo->prepare("SELECT id FROM delete_requests WHERE target_user_id = ? AND status = 'pending'");
    $stmt->execute([$targetId]);
    if ($stmt->fetch()) {
        $error = 'Sudah ada pengajuan yang menunggu untuk akun ini.';
    } else {
        $stmt = $pdo->prepare("INSERT INTO delete_requests (staff_id, target_user_id, tipe, alasan) VALUES (?, ?, 'hapus', ?)");
        $stmt->execute([$staff['id'], $targetId, $alasan]);
        $success = 'Pengajuan hapus berhasil dikirim, menunggu persetujuan admin.';
    }
}

// Staff TIDAK bisa ubah data/role langsung -> hanya bisa mengajukan permintaan ubah ke admin
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ajukan_edit'])) {
    $targetId = intval($_POST['target_user_id']);
    $alasan   = trim($_POST['alasan_edit'] ?? '');
    $newNama  = trim($_POST['new_nama'] ?? '');
    $newEmail = trim($_POST['new_email'] ?? '');
    $newHp    = trim($_POST['new_no_hp'] ?? '');
    $newAlamat= trim($_POST['new_alamat'] ?? '');
    $newRole  = $_POST['new_role'] ?? 'user';

    $rolesValid = ['admin', 'staff', 'user'];

    $stmt = $pdo->prepare("SELECT id FROM delete_requests WHERE target_user_id = ? AND status = 'pending'");
    $stmt->execute([$targetId]);
    if ($stmt->fetch()) {
        $error = 'Sudah ada pengajuan yang menunggu untuk akun ini.';
    } elseif ($newNama === '' || $newEmail === '' || !in_array($newRole, $rolesValid)) {
        $error = 'Data pengajuan ubah tidak lengkap/valid.';
    } else {
        $stmt = $pdo->prepare('INSERT INTO delete_requests
            (staff_id, target_user_id, tipe, alasan, new_nama, new_email, new_no_hp, new_alamat, new_role)
            VALUES (?, ?, "edit", ?, ?, ?, ?, ?, ?)');
        $stmt->execute([$staff['id'], $targetId, $alasan, $newNama, $newEmail, $newHp ?: null, $newAlamat ?: null, $newRole]);
        $success = 'Pengajuan ubah data/role berhasil dikirim, menunggu persetujuan admin.';
    }
}

$users = $pdo->query("SELECT * FROM users WHERE role = 'user' ORDER BY created_at DESC")->fetchAll();

// Ambil daftar request pending supaya tombol berubah jadi "Menunggu"
$pendingIds = $pdo->query("SELECT target_user_id FROM delete_requests WHERE status = 'pending'")
    ->fetchAll(PDO::FETCH_COLUMN);

$pageTitle = 'Kelola User';
require __DIR__ . '/../includes/dash_header.php';
?>

<?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
<?php if ($success): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?>

<div class="alert alert-warning">
    <i class="fas fa-shield-halved"></i>
    Staff tidak bisa mengubah role/data atau menghapus akun secara langsung. Setiap permintaan ubah maupun hapus akan dikirim ke Admin untuk disetujui.
</div>

<div class="row">
    <div class="col-lg-4 mb-4">
        <div class="card">
            <div class="card-header"><i class="fas fa-user-plus mr-1"></i> Tambah User</div>
            <div class="card-body">
                <form method="POST">
                    <div class="form-group">
                        <label>Nama</label>
                        <input type="text" name="nama" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <button type="submit" name="tambah" class="btn btn-primary btn-block">Tambah</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-8 mb-4">
        <div class="card">
            <div class="card-header"><i class="fas fa-users mr-1"></i> Daftar User (Pembeli)</div>
            <div class="card-body table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="thead-light">
                    <tr><th>#</th><th>Nama</th><th>Email</th><th>Terdaftar</th><th>Aksi</th></tr>
                    </thead>
                    <tbody>
                    <?php foreach ($users as $i => $u): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td><?= e($u['nama']) ?></td>
                            <td><?= e($u['email']) ?></td>
                            <td><?= date('d M Y', strtotime($u['created_at'])) ?></td>
                            <td>
                                <?php if (in_array($u['id'], $pendingIds)): ?>
                                    <button class="btn btn-sm btn-secondary" disabled>
                                        <i class="fas fa-hourglass-half"></i> Menunggu Persetujuan
                                    </button>
                                <?php else: ?>
                                    <button type="button" class="btn btn-sm btn-warning"
                                            data-toggle="modal" data-target="#modalEdit<?= (int)$u['id'] ?>">
                                        <i class="fas fa-pen"></i> Ajukan Ubah
                                    </button>
                                    <button type="button" class="btn btn-sm btn-danger"
                                            data-toggle="modal" data-target="#modalHapus<?= (int)$u['id'] ?>">
                                        <i class="fas fa-paper-plane"></i> Ajukan Hapus
                                    </button>

                                    <!-- Modal ajukan ubah data/role -->
                                    <div class="modal fade" id="modalEdit<?= (int)$u['id'] ?>" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <form method="POST">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Ajukan Ubah: <?= e($u['nama']) ?></h5>
                                                        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <input type="hidden" name="target_user_id" value="<?= (int)$u['id'] ?>">
                                                        <div class="form-group">
                                                            <label>Nama Baru</label>
                                                            <input type="text" name="new_nama" class="form-control" value="<?= e($u['nama']) ?>" required>
                                                        </div>
                                                        <div class="form-group">
                                                            <label>Email Baru</label>
                                                            <input type="email" name="new_email" class="form-control" value="<?= e($u['email']) ?>" required>
                                                        </div>
                                                        <div class="form-group">
                                                            <label>No. HP Baru</label>
                                                            <input type="text" name="new_no_hp" class="form-control" value="<?= e($u['no_hp']) ?>">
                                                        </div>
                                                        <div class="form-group">
                                                            <label>Alamat Baru</label>
                                                            <textarea name="new_alamat" class="form-control" rows="2"><?= e($u['alamat']) ?></textarea>
                                                        </div>
                                                        <div class="form-group">
                                                            <label>Role Baru</label>
                                                            <select name="new_role" class="form-control">
                                                                <option value="user" selected>User</option>
                                                                <option value="staff">Staff</option>
                                                                <option value="admin">Admin</option>
                                                            </select>
                                                        </div>
                                                        <div class="form-group mb-0">
                                                            <label>Alasan Pengajuan</label>
                                                            <textarea name="alasan_edit" class="form-control" rows="2" required></textarea>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                                                        <button type="submit" name="ajukan_edit" class="btn btn-warning">Kirim Pengajuan</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Modal ajukan hapus -->
                                    <div class="modal fade" id="modalHapus<?= (int)$u['id'] ?>" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <form method="POST">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Ajukan Hapus: <?= e($u['nama']) ?></h5>
                                                        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <input type="hidden" name="target_user_id" value="<?= (int)$u['id'] ?>">
                                                        <div class="form-group">
                                                            <label>Alasan Pengajuan</label>
                                                            <textarea name="alasan" class="form-control" rows="3" required></textarea>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                                                        <button type="submit" name="ajukan_hapus" class="btn btn-danger">Kirim Pengajuan</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($users)): ?>
                        <tr><td colspan="5" class="text-center text-secondary">Belum ada user.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../includes/dash_footer.php'; ?>
