<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
requireLogin(['admin']);
setViewMode('dashboard');

$error = '';
$success = '';

// Tambah user baru oleh admin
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
            $fotoUpload = uploadUserImage($_FILES['foto'] ?? null, __DIR__ . '/../assets/public/images/users');
            if (!$fotoUpload['ok']) {
                $error = $fotoUpload['error'];
            } else {
                $hash = password_hash($pass, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare('INSERT INTO users (nama, email, password, role, foto) VALUES (?, ?, ?, "user", ?)');
                $stmt->execute([$nama, $email, $hash, $fotoUpload['path']]);
                $success = 'User baru berhasil ditambahkan.';
            }
        }
    }
}

// Admin bisa edit data user & role secara langsung (tanpa persetujuan)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_user'])) {
    $id     = intval($_POST['id'] ?? 0);
    $nama   = trim($_POST['nama'] ?? '');
    $email  = trim($_POST['email'] ?? '');
    $no_hp  = trim($_POST['no_hp'] ?? '');
    $alamat = trim($_POST['alamat'] ?? '');
    $role   = $_POST['role'] ?? 'user';
    $status = $_POST['status'] ?? 'aktif';

    $rolesValid = ['admin', 'staff', 'user'];
    $statusValid = ['aktif', 'nonaktif'];

    if ($nama === '' || $email === '' || !in_array($role, $rolesValid) || !in_array($status, $statusValid)) {
        $error = 'Data edit tidak valid, pastikan semua field terisi dengan benar.';
    } else {
        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ? AND id != ?');
        $stmt->execute([$email, $id]);
        if ($stmt->fetch()) {
            $error = 'Email sudah digunakan oleh akun lain.';
        } else {
            $stmt = $pdo->prepare('SELECT foto FROM users WHERE id = ?');
            $stmt->execute([$id]);
            $currentFoto = $stmt->fetchColumn();

            $fotoUpload = uploadUserImage($_FILES['foto'] ?? null, __DIR__ . '/../assets/public/images/users', $currentFoto);
            if (!$fotoUpload['ok']) {
                $error = $fotoUpload['error'];
            } else {
                $fotoPath = $fotoUpload['path'] ?? $currentFoto;
                $stmt = $pdo->prepare('UPDATE users SET nama = ?, email = ?, no_hp = ?, alamat = ?, role = ?, status = ?, foto = ? WHERE id = ?');
                $stmt->execute([$nama, $email, $no_hp ?: null, $alamat ?: null, $role, $status, $fotoPath, $id]);
                $success = 'Data user berhasil diperbarui.';
            }
        }
    }
}

// Admin bisa hapus user langsung (tanpa perlu persetujuan)
if (isset($_GET['hapus'])) {
    $id = intval($_GET['hapus']);
    $stmt = $pdo->prepare("SELECT foto FROM users WHERE id = ? AND role = 'user'");
    $stmt->execute([$id]);
    $fotoUser = $stmt->fetchColumn();

    $stmt = $pdo->prepare("DELETE FROM users WHERE id = ? AND role = 'user'");
    $stmt->execute([$id]);
    if ($fotoUser) {
        $fotoPath = __DIR__ . '/../assets/public/images/users/' . basename($fotoUser);
        if (is_file($fotoPath)) {
            unlink($fotoPath);
        }
    }
    $success = 'User berhasil dihapus.';
}

$users = $pdo->query("SELECT * FROM users WHERE role = 'user' ORDER BY created_at DESC")->fetchAll();

$pageTitle = 'Kelola User';
require __DIR__ . '/../includes/dash_header.php';
?>

<?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
<?php if ($success): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?>

<div class="row">
    <div class="col-lg-4 mb-4">
        <div class="card">
            <div class="card-header"><i class="fas fa-user-plus mr-1"></i> Tambah User</div>
            <div class="card-body">
                <form method="POST" enctype="multipart/form-data">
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
                    <div class="form-group">
                        <label>Foto Profil</label>
                        <input type="file" name="foto" class="form-control-file">
                        <small class="text-secondary">JPG, PNG, WebP, GIF. Maks 2MB.</small>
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
                    <tr><th>#</th><th>Foto</th><th>Nama</th><th>Email</th><th>Terdaftar</th><th>Aksi</th></tr>
                    </thead>
                    <tbody>
                    <?php foreach ($users as $i => $u): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td>
                                <?php if (!empty($u['foto'])): ?>
                                    <img src="<?= userImageUrl($u['foto']) ?>" alt="Foto <?= e($u['nama']) ?>" style="width:42px;height:42px;object-fit:cover;border-radius:50%;">
                                <?php else: ?>
                                    <i class="fas fa-user-circle fa-2x text-secondary"></i>
                                <?php endif; ?>
                            </td>
                            <td><?= e($u['nama']) ?></td>
                            <td><?= e($u['email']) ?></td>
                            <td><?= date('d M Y', strtotime($u['created_at'])) ?></td>
                            <td>
                                <button type="button" class="btn btn-sm btn-primary"
                                        data-toggle="modal" data-target="#modalEdit<?= (int)$u['id'] ?>">
                                    <i class="fas fa-pen"></i> Edit
                                </button>
                                <a href="users.php?hapus=<?= (int)$u['id'] ?>" class="btn btn-sm btn-danger"
                                   onclick="return confirm('Yakin hapus user ini? Admin bisa menghapus langsung tanpa persetujuan.');">
                                    <i class="fas fa-trash"></i> Hapus
                                </a>

                                <!-- Modal Edit -->
                                <div class="modal fade" id="modalEdit<?= (int)$u['id'] ?>" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <form method="POST" enctype="multipart/form-data">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Edit User: <?= e($u['nama']) ?></h5>
                                                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                                                </div>
                                                <div class="modal-body">
                                                    <input type="hidden" name="id" value="<?= (int)$u['id'] ?>">
                                                    <div class="form-group">
                                                        <label>Nama</label>
                                                        <input type="text" name="nama" class="form-control" value="<?= e($u['nama']) ?>" required>
                                                    </div>
                                                    <div class="form-group">
                                                        <label>Email</label>
                                                        <input type="email" name="email" class="form-control" value="<?= e($u['email']) ?>" required>
                                                    </div>
                                                    <div class="form-group">
                                                        <label>No. HP</label>
                                                        <input type="text" name="no_hp" class="form-control" value="<?= e($u['no_hp']) ?>">
                                                    </div>
                                                    <div class="form-group">
                                                        <label>Alamat</label>
                                                        <textarea name="alamat" class="form-control" rows="2"><?= e($u['alamat']) ?></textarea>
                                                    </div>
                                                    <div class="form-group">
                                                        <label>Foto Profil</label>
                                                        <?php if (!empty($u['foto'])): ?>
                                                            <div class="mb-2">
                                                                <img src="<?= userImageUrl($u['foto']) ?>" alt="Foto <?= e($u['nama']) ?>" style="width:90px;height:90px;object-fit:cover;border-radius:50%;">
                                                            </div>
                                                        <?php endif; ?>
                                                        <input type="file" name="foto" class="form-control-file">
                                                        <small class="text-secondary">Biarkan kosong jika tidak ingin mengubah foto.</small>
                                                    </div>
                                                    <div class="form-group">
                                                        <label>Role</label>
                                                        <select name="role" class="form-control">
                                                            <option value="user" <?= $u['role'] === 'user' ? 'selected' : '' ?>>User</option>
                                                            <option value="staff" <?= $u['role'] === 'staff' ? 'selected' : '' ?>>Staff</option>
                                                            <option value="admin" <?= $u['role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
                                                        </select>
                                                    </div>
                                                    <div class="form-group mb-0">
                                                        <label>Status</label>
                                                        <select name="status" class="form-control">
                                                            <option value="aktif" <?= $u['status'] === 'aktif' ? 'selected' : '' ?>>Aktif</option>
                                                            <option value="nonaktif" <?= $u['status'] === 'nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                                                    <button type="submit" name="edit_user" class="btn btn-primary">Simpan Perubahan</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($users)): ?>
                        <tr><td colspan="6" class="text-center text-secondary">Belum ada user.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../includes/dash_footer.php'; ?>
