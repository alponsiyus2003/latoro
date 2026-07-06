<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Akses Ditolak - Latoro</title>
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;900&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <link href="assets/public/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/public/css/templatemo-space-dynamic.css">
    <link rel="stylesheet" href="assets/public/css/latoro-public.css">
</head>
<body>
<div class="auth-wrapper">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="auth-card p-5 text-center">
                    <i class="fas fa-ban fa-4x text-danger mb-3"></i>
                    <h1 class="display-5 fw-bold">403</h1>
                    <p class="lead">Anda tidak memiliki izin untuk mengakses halaman ini.</p>
                    <a href="<?= e(baseRoleHome()) ?>" class="btn btn-latoro-primary mt-3">Kembali ke Beranda</a>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
