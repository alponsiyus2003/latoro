<?php
// $pageTitle harus didefinisikan sebelum include file ini
$user = currentUser();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title><?= e($pageTitle ?? 'Dashboard') ?> - Latoro</title>
    <link rel="icon" href="/assets/pictures/latoro.svg" type="image/svg+xml">

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,300,400,600,700,800,900" rel="stylesheet">

    <link href="/assets/admin/css/sb-admin-2.min.css" rel="stylesheet">
    <link href="/assets/admin/css/latoro-admin.css" rel="stylesheet">
</head>
<body id="page-top">

<div id="wrapper">

    <?php require __DIR__ . '/dash_sidebar.php'; ?>

    <div id="content-wrapper" class="d-flex flex-column">
        <div id="content">

            <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
                <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                    <i class="fa fa-bars"></i>
                </button>

                <span class="h6 mb-0 text-gray-800 font-weight-bold d-none d-sm-inline-block ml-2">
                    <?= e($pageTitle ?? '') ?>
                </span>

                <ul class="navbar-nav ml-auto">
                    <div class="topbar-divider d-none d-sm-block"></div>

                    <li class="nav-item dropdown no-arrow">
                        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                           data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <span class="mr-2 d-none d-lg-inline text-gray-600 small"><?= e($user['nama']) ?></span>
                            <span class="badge badge-primary badge-role align-middle"><?= e($user['role']) ?></span>
                            <i class="fas fa-user-circle fa-lg ml-2 text-gray-400"></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="userDropdown">
                            <a class="dropdown-item" href="/profile.php">
                                <i class="fas fa-user-pen fa-sm fa-fw mr-2 text-gray-400"></i> Ubah Profil
                            </a>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item" href="/switch_view.php?to=public">
                                <i class="fas fa-globe fa-sm fa-fw mr-2 text-gray-400"></i> Halaman Publik
                            </a>
                            <a class="dropdown-item" href="/order.php">
                                <i class="fas fa-cart-plus fa-sm fa-fw mr-2 text-gray-400"></i> Pesan Laundry (Sendiri)
                            </a>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item" href="#" data-toggle="modal" data-target="#logoutModal">
                                <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i> Keluar
                            </a>
                        </div>
                    </li>
                </ul>
            </nav>

            <div class="container-fluid">
