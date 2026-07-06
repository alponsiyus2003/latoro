<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';

requireLogin(); // semua role (admin, staff, user) boleh mengubah profil sendiri

$user = currentUser();

$stmt = $pdo->prepare('SELECT * FROM users WHERE id = ?');
$stmt->execute([$user['id']]);
$me = $stmt->fetch();

if (!$me) {
    header('Location: /logout.php');
    exit;
}

$error = '';
$success = '';

if (isset($_SESSION['flash_success'])) {
    $success = $_SESSION['flash_success'];
    unset($_SESSION['flash_success']);
}

if (isset($_SESSION['flash_error'])) {
    $error = $_SESSION['flash_error'];
    unset($_SESSION['flash_error']);
}

// ==== Update data profil (nama, email, no_hp, alamat) ====
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profil'])) {
    $nama   = trim($_POST['nama'] ?? '');
    $email  = trim($_POST['email'] ?? '');
    $no_hp  = trim($_POST['no_hp'] ?? '');
    $alamat = trim($_POST['alamat'] ?? '');

    if ($nama === '' || $email === '') {
        $error = 'Nama dan email wajib diisi.';
    } else {
        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ? AND id != ?');
        $stmt->execute([$email, $me['id']]);
        if ($stmt->fetch()) {
            $error = 'Email sudah digunakan oleh akun lain.';
        } else {
            $fotoUpload = uploadUserImage($_FILES['foto'] ?? null, __DIR__ . '/assets/public/images/users', $me['foto']);
            if (!$fotoUpload['ok']) {
                $error = $fotoUpload['error'];
            } else {
                $fotoPath = $fotoUpload['path'] ?? $me['foto'];
                $stmt = $pdo->prepare('UPDATE users SET nama = ?, email = ?, no_hp = ?, alamat = ?, foto = ? WHERE id = ?');
                $stmt->execute([$nama, $email, $no_hp ?: null, $alamat ?: null, $fotoPath, $me['id']]);

                // Sinkronkan data session supaya langsung terlihat di header
                $_SESSION['user_nama']  = $nama;
                $_SESSION['user_email'] = $email;

                $_SESSION['flash_success'] = 'Profil berhasil diperbarui.';
                header('Location: /profile.php');
                exit;
            }
        }
    }
}

// ==== Ubah password ====
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_password'])) {
    $passLama  = $_POST['password_lama'] ?? '';
    $passBaru  = $_POST['password_baru'] ?? '';
    $passUlang = $_POST['password_ulang'] ?? '';

    if ($passLama === '' || $passBaru === '' || $passUlang === '') {
        $error = 'Semua field password wajib diisi.';
    } elseif (!password_verify($passLama, $me['password'])) {
        $error = 'Password lama tidak sesuai.';
    } elseif (strlen($passBaru) < 6) {
        $error = 'Password baru minimal 6 karakter.';
    } elseif ($passBaru !== $passUlang) {
        $error = 'Konfirmasi password baru tidak cocok.';
    } else {
        $hash = password_hash($passBaru, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare('UPDATE users SET password = ? WHERE id = ?');
        $stmt->execute([$hash, $me['id']]);
        $_SESSION['flash_success'] = 'Password berhasil diperbarui.';
        header('Location: /profile.php');
        exit;
    }
}

$pageTitle = 'Ubah Profil';

// Admin/staff yang sedang di mode dashboard tetap memakai tampilan dashboard,
// selain itu (termasuk role user) memakai tampilan halaman publik.
$useDashboardLayout = in_array($me['role'], ['admin', 'staff']) && getViewMode() === 'dashboard';

if ($useDashboardLayout) {
    require __DIR__ . '/includes/dash_header.php';
} else {
    require __DIR__ . '/includes/public_header.php';
}
?>

<div class="<?= $useDashboardLayout ? '' : 'container page-section' ?>" style="<?= $useDashboardLayout ? '' : 'margin-top:140px; margin-bottom:80px;' ?>">
    <div class="row justify-content-center">
        <div class="col-lg-8">

            <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
            <?php if ($success): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?>

            <div class="<?= $useDashboardLayout ? 'card mb-4' : 'latoro-card mb-4' ?>">
                <div class="<?= $useDashboardLayout ? 'card-header' : 'latoro-card-header' ?>">
                    <i class="fas fa-user-circle mr-1"></i> Data Profil
                </div>
                <div class="<?= $useDashboardLayout ? 'card-body' : 'latoro-card-body' ?>">
                    <form method="POST" action="/profile.php" class="latoro-form" enctype="multipart/form-data">
                        <?php if ($me['foto']): ?>
                            <div class="text-center mb-3">
                                <img src="<?= userImageUrl($me['foto']) ?>" alt="Foto profil" style="width:110px;height:110px;object-fit:cover;border-radius:50%;">
                            </div>
                        <?php endif; ?>
                        <div class="form-group mb-3">
                            <label>Nama</label>
                            <input type="text" name="nama" class="form-control" value="<?= e($me['nama']) ?>" required>
                        </div>
                        <div class="form-group mb-3">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" value="<?= e($me['email']) ?>" required>
                        </div>
                        <div class="form-group mb-3">
                            <label>No. HP</label>
                            <input type="text" name="no_hp" class="form-control" value="<?= e($me['no_hp']) ?>" placeholder="08xxxxxxxxxx">
                        </div>
                        <div class="form-group mb-3">
                            <label>Alamat</label>
                            <textarea name="alamat" class="form-control" rows="3"><?= e($me['alamat']) ?></textarea>
                        </div>
                        <div class="form-group mb-3">
                            <label>Foto Profil</label>
                            <input type="file" name="foto" class="form-control-file">
                            <small class="text-secondary">Format JPG, PNG, WebP, GIF. Maks 2MB.</small>
                        </div>
                        <div class="form-group mb-0">
                            <label>Role</label>
                            <input type="text" class="form-control" value="<?= e(ucfirst($me['role'])) ?>" disabled>
                            <small class="text-secondary">Role hanya bisa diubah oleh Admin.</small>
                        </div>
                        <button type="submit" name="update_profil" class="btn btn-primary mt-3">
                            <i class="fas fa-save"></i> Simpan Perubahan
                        </button>
                    </form>
                </div>
            </div>

            <div class="<?= $useDashboardLayout ? 'card' : 'latoro-card' ?>">
                <div class="<?= $useDashboardLayout ? 'card-header' : 'latoro-card-header' ?>">
                    <i class="fas fa-lock mr-1"></i> Ubah Password
                </div>
                <div class="<?= $useDashboardLayout ? 'card-body' : 'latoro-card-body' ?>">
                    <form method="POST" action="/profile.php" class="latoro-form">
                        <div class="form-group mb-3">
                            <label>Password Lama</label>
                            <input type="password" name="password_lama" class="form-control" required>
                        </div>
                        <div class="form-group mb-3">
                            <label>Password Baru</label>
                            <input type="password" name="password_baru" class="form-control" minlength="6" required>
                        </div>
                        <div class="form-group mb-0">
                            <label>Ulangi Password Baru</label>
                            <input type="password" name="password_ulang" class="form-control" minlength="6" required>
                        </div>
                        <button type="submit" name="update_password" class="btn btn-warning mt-3">
                            <i class="fas fa-key"></i> Ubah Password
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

<?php
if ($useDashboardLayout) {
    require __DIR__ . '/includes/dash_footer.php';
} else {
    require __DIR__ . '/includes/public_footer.php';
}
?>
