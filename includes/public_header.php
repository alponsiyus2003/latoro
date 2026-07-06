<?php
// Diharapkan $pageTitle sudah didefinisikan sebelum include file ini
$user = currentUser();
$current = basename($_SERVER['PHP_SELF']);
function navActiveP($file, $current) { return $file === $current ? 'active' : ''; }
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title><?= e($pageTitle ?? 'Latoro Laundry') ?></title>
    <meta name="description" content="Latoro Laundry - Cuci kilat, wangi tahan lama, siap antar tepat waktu.">
    <link rel="icon" href="/assets/pictures/latoro.svg" type="image/svg+xml">

    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

    <link href="/assets/public/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/assets/public/css/templatemo-space-dynamic.css">
    <link rel="stylesheet" href="/assets/public/css/animated.css">
    <link rel="stylesheet" href="/assets/public/css/owl.css">
    <link rel="stylesheet" href="/assets/public/css/latoro-public.css">
</head>
<body>

<div id="js-preloader" class="js-preloader">
    <div class="preloader-inner">
        <span class="dot"></span>
        <div class="dots"><span></span><span></span><span></span></div>
    </div>
</div>

<header class="header-area header-sticky wow slideInDown" data-wow-duration="0.75s" data-wow-delay="0s">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <nav class="main-nav">
                    <a href="/index.php" class="logo">
                        <img src="/assets/pictures/latoro.svg" alt="Logo Latoro" style="height:48px;width:auto;max-width:220px;">
                    </a>
                    <ul class="nav">
                        <li class="scroll-to-section">
                            <a href="/index.php" class="<?= navActiveP('index.php', $current) ?>">Beranda</a>
                        </li>
                        <?php if (!$user): ?>
                            <li class="scroll-to-section"><a href="/index.php#layanan">Layanan</a></li>
                            <li class="scroll-to-section"><a href="/index.php#tentang">Tentang Kami</a></li>
                        <?php endif; ?>
                        <?php if ($user): ?>
                            <li class="scroll-to-section">
                                <a href="/order.php" class="<?= navActiveP('order.php', $current) ?>">Pesan Laundry</a>
                            </li>
                            <li class="scroll-to-section">
                                <a href="/my_orders.php" class="<?= navActiveP('my_orders.php', $current) ?>">Pesanan Saya</a>
                            </li>
                            <li class="scroll-to-section">
                                <a href="/profile.php" class="<?= navActiveP('profile.php', $current) ?>"><i class="fas fa-user-pen mr-1"></i> Ubah Profil</a>
                            </li>
                        <?php endif; ?>

                        <?php if ($user): ?>
                            <?php if (in_array($user['role'], ['admin', 'staff'])): ?>
                                <li class="scroll-to-section">
                                    <a href="/switch_view.php?to=dashboard"><i class="fas fa-gauge mr-1"></i> Dashboard</a>
                                </li>
                            <?php endif; ?>
                            <li class="scroll-to-section">
                                <a href="/logout.php">Keluar (<?= e($user['nama']) ?>)</a>
                            </li>
                        <?php else: ?>
                            <li class="scroll-to-section"><a href="/login.php">Login</a></li>
                            <li class="scroll-to-section"><div class="main-red-button"><a href="/register.php">Daftar Sekarang</a></div></li>
                        <?php endif; ?>
                    </ul>
                    <a class='menu-trigger'><span>Menu</span></a>
                </nav>
            </div>
        </div>
    </div>
</header>
