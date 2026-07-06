<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';

if (isLoggedIn()) {
    header('Location: ' . baseRoleHome());
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $error = 'Email dan password wajib diisi.';
    } else {
        $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            if ($user['status'] === 'nonaktif') {
                $error = 'Akun Anda dinonaktifkan. Hubungi admin.';
            } else {
                $_SESSION['user_id']    = $user['id'];
                $_SESSION['user_nama']  = $user['nama'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['user_role']  = $user['role'];
                setViewMode($user['role'] === 'user' ? 'public' : 'dashboard');

                header('Location: ' . baseRoleHome());
                exit;
            }
        } else {
            $error = 'Email atau password salah.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Login - Latoro Laundry</title>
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
                                <p class="mt-3">Laundry Kilat &amp; Terpercaya</p>
                            </div>
                        </div>
                        <div class="col-lg-7">
                            <div class="p-5">
                                <div class="text-center mb-4">
                                    <h3 class="fw-bold">Selamat Datang Kembali!</h3>
                                    <p class="text-secondary">Masuk untuk melanjutkan pemesanan laundry Anda.</p>
                                </div>

                                <?php if ($error): ?>
                                    <div class="alert alert-danger"><?= e($error) ?></div>
                                <?php endif; ?>

                                <form class="latoro-form" method="POST" action="login.php">
                                    <div class="mb-3">
                                        <input type="email" name="email" class="form-control form-control-auth"
                                               placeholder="Alamat Email" value="<?= e($_POST['email'] ?? '') ?>" required>
                                    </div>
                                    <div class="mb-3">
                                        <input type="password" name="password" class="form-control form-control-auth"
                                               placeholder="Password" required>
                                    </div>
                                    <button type="submit" class="btn btn-latoro-primary w-100">Login</button>
                                </form>
                                <hr>
                                <div class="text-center">
                                    <a class="small text-decoration-none" href="register.php">Buat Akun Baru!</a>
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
