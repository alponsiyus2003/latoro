<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
requireLogin(['admin']);
setViewMode('dashboard');

$error = '';
$success = '';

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
            $stmt = $pdo->prepare('INSERT INTO users (nama, email, password, role) VALUES (?, ?, ?, "staff")');
            $stmt->execute([$nama, $email, $hash]);
            $success = 'Akun staff baru berhasil dibuat.';
        }
    }
}

// Admin bisa hapus staff langsung
if (isset($_GET['hapus'])) {
    $id = intval($_GET['hapus']);
    $stmt = $pdo->prepare("DELETE FROM users WHERE id = ? AND role = 'staff'");
    $stmt->execute([$id]);
    $success = 'Staff berhasil dihapus.';
}

$staffList = $pdo->query("SELECT * FROM users WHERE role = 'staff' ORDER BY created_at DESC")->fetchAll();

$pageTitle = 'Kelola Staff';
require __DIR__ . '/../includes/dash_header.php';
?>

<?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
<?php if ($success): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?>

<div class="row">
    <div class="col-lg-4 mb-4">
        <div class="card">
            <div class="card-header"><i class="fas fa-user-tie mr-1"></i> Tambah Staff</div>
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
                    <button type="submit" name="tambah" class="btn btn-success btn-block">Tambah Staff</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-8 mb-4">
        <div class="card">
            <div class="card-header"><i class="fas fa-user-tie mr-1"></i> Daftar Staff</div>
            <div class="card-body table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="thead-light">
                    <tr><th>#</th><th>Nama</th><th>Email</th><th>Terdaftar</th><th>Aksi</th></tr>
                    </thead>
                    <tbody>
                    <?php foreach ($staffList as $i => $s): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td><?= e($s['nama']) ?></td>
                            <td><?= e($s['email']) ?></td>
                            <td><?= date('d M Y', strtotime($s['created_at'])) ?></td>
                            <td>
                                <a href="staff.php?hapus=<?= (int)$s['id'] ?>" class="btn btn-sm btn-danger"
                                   onclick="return confirm('Yakin hapus staff ini?');">
                                    <i class="fas fa-trash"></i> Hapus
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($staffList)): ?>
                        <tr><td colspan="5" class="text-center text-secondary">Belum ada staff.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../includes/dash_footer.php'; ?>
