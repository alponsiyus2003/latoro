<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';

if (isLoggedIn()) {
    header('Location: ' . baseRoleHome());
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama     = trim($_POST['nama'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $no_hp    = trim($_POST['no_hp'] ?? '');
    $alamat   = trim($_POST['alamat'] ?? '');
    $password = $_POST['password'] ?? '';
    $konfirmasi = $_POST['konfirmasi'] ?? '';

    if ($nama === '' || $email === '' || $password === '') {
        $error = 'Nama, email, dan password wajib diisi.';
    } elseif ($password !== $konfirmasi) {
        $error = 'Konfirmasi password tidak sama.';
    } elseif (strlen($password) < 6) {
        $error = 'Password minimal 6 karakter.';
    } else {
        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $error = 'Email sudah terdaftar. Silakan login.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);

            $insertColumns = ['nama', 'email', 'password', 'no_hp', 'alamat', 'role'];
            $insertValues = [$nama, $email, $hash, $no_hp, $alamat, 'user'];

            $stmt = $pdo->query("SHOW COLUMNS FROM users LIKE 'images'");
            if ($stmt->fetch()) {
                $insertColumns[] = 'images';
                $insertValues[] = null;
            }

            $stmt = $pdo->query("SHOW COLUMNS FROM users LIKE 'foto'");
            if ($stmt->fetch()) {
                $insertColumns[] = 'foto';
                $insertValues[] = null;
            }

            $placeholders = implode(', ', array_fill(0, count($insertValues), '?'));
            $sql = 'INSERT INTO users (' . implode(', ', $insertColumns) . ') VALUES (' . $placeholders . ')';
            $stmt = $pdo->prepare($sql);
            $stmt->execute($insertValues);

            $success = 'Akun berhasil dibuat! Silakan login.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Daftar Akun - Latoro Laundry</title>
    <link rel="icon" href="/assets/pictures/latoro.svg" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <link href="assets/public/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/public/css/templatemo-space-dynamic.css">
    <link rel="stylesheet" href="assets/public/css/latoro-public.css">
</head>
<body>

<div class="auth-wrapper">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-10 col-lg-11">
                <div class="auth-card">
                    <div class="row g-0">
                        <div class="col-lg-5 d-none d-lg-flex">
                            <div class="auth-side">
                                <img src="/assets/pictures/latoro.svg" alt="Logo Latoro" style="height:120px;width:auto;max-width:220px;">
                                <p class="mt-3">Daftar &amp; Nikmati Laundry Praktis</p>
                            </div>
                        </div>
                        <div class="col-lg-7">
                            <div class="p-5">
                                <div class="text-center mb-4">
                                    <h3 class="fw-bold">Buat Akun Baru!</h3>
                                    <p class="text-secondary">Isi data di bawah untuk mulai memesan laundry.</p>
                                </div>

                                <?php if ($error): ?>
                                    <div class="alert alert-danger"><?= e($error) ?></div>
                                <?php endif; ?>
                                <?php if ($success): ?>
                                    <div class="alert alert-success"><?= e($success) ?> <a href="login.php">Login sekarang</a>.</div>
                                <?php endif; ?>

                                <?php if (!$success): ?>
                                <form class="latoro-form" method="POST" action="register.php">
                                    <div class="row">
                                        <div class="col-sm-6 mb-3">
                                            <input type="text" name="nama" class="form-control form-control-auth"
                                                   placeholder="Nama Lengkap" value="<?= e($_POST['nama'] ?? '') ?>" required>
                                        </div>
                                        <div class="col-sm-6 mb-3">
                                            <input type="email" name="email" class="form-control form-control-auth"
                                                   placeholder="Alamat Email" value="<?= e($_POST['email'] ?? '') ?>" required>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-sm-6 mb-3">
                                            <input type="text" name="no_hp" class="form-control form-control-auth"
                                                   placeholder="No. HP" value="<?= e($_POST['no_hp'] ?? '') ?>">
                                        </div>
                                        <div class="col-sm-6 mb-3">
                                            <input type="text" name="alamat" class="form-control form-control-auth"
                                                   placeholder="Alamat" value="<?= e($_POST['alamat'] ?? '') ?>">
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-sm-6 mb-3">
                                            <input type="password" name="password" class="form-control form-control-auth"
                                                   placeholder="Password" required>
                                        </div>
                                        <div class="col-sm-6 mb-3">
                                            <input type="password" name="konfirmasi" class="form-control form-control-auth"
                                                   placeholder="Konfirmasi Password" required>
                                        </div>
                                    </div>
                                    <button type="submit" class="btn btn-latoro-primary w-100">Daftar Akun</button>
                                </form>
                                <hr>
                                <?php endif; ?>
                                <div class="text-center">
                                    <a class="small text-decoration-none" href="login.php">Sudah punya akun? Login!</a>
                                </div>
                                <div class="text-center mt-2">
                                    <a class="small text-decoration-none" href="index.php">&larr; Kembali ke Beranda</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="assets/public/vendor/jquery/jquery.min.js"></script>
<script src="assets/public/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
