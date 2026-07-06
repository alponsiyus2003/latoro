<?php
$role = $_SESSION['user_role'];
$current = basename($_SERVER['PHP_SELF']);
function navActive($file, $current) { return $file === $current ? 'active' : ''; }
?>
<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="<?= e(baseRoleHome()) ?>">
        <div class="sidebar-brand-icon">
            <img src="/assets/pictures/latoro.svg" alt="Logo Latoro" style="height:40px;width:auto;max-width:140px;">
        </div>
    </a>

    <hr class="sidebar-divider my-0">

    <div class="sidebar-heading">Menu Utama</div>

    <li class="nav-item <?= navActive('dashboard.php', $current) ?>">
        <a class="nav-link" href="dashboard.php">
            <i class="fas fa-fw fa-gauge"></i>
            <span>Dashboard</span>
        </a>
    </li>
    <li class="nav-item <?= navActive('orders.php', $current) ?>">
        <a class="nav-link" href="orders.php">
            <i class="fas fa-fw fa-box"></i>
            <span>Kelola Pesanan</span>
        </a>
    </li>

    <hr class="sidebar-divider">
    <div class="sidebar-heading">Manajemen Akun</div>

    <li class="nav-item <?= navActive('users.php', $current) ?>">
        <a class="nav-link" href="users.php">
            <i class="fas fa-fw fa-users"></i>
            <span>Kelola User</span>
        </a>
    </li>
    <?php if ($role === 'admin'): ?>
    <li class="nav-item <?= navActive('staff.php', $current) ?>">
        <a class="nav-link" href="staff.php">
            <i class="fas fa-fw fa-user-tie"></i>
            <span>Kelola Staff</span>
        </a>
    </li>
    <li class="nav-item <?= navActive('approvals.php', $current) ?>">
        <a class="nav-link" href="approvals.php">
            <i class="fas fa-fw fa-clipboard-check"></i>
            <span>Persetujuan Ubah/Hapus</span>
        </a>
    </li>
    <?php else: ?>
    <li class="nav-item <?= navActive('my_requests.php', $current) ?>">
        <a class="nav-link" href="my_requests.php">
            <i class="fas fa-fw fa-paper-plane"></i>
            <span>Pengajuan Saya</span>
        </a>
    </li>
    <?php endif; ?>

    <hr class="sidebar-divider">
    <div class="sidebar-heading">Lainnya</div>

    <li class="nav-item">
        <a class="nav-link" href="/profile.php">
            <i class="fas fa-fw fa-user-pen"></i>
            <span>Ubah Profil</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="/switch_view.php?to=public">
            <i class="fas fa-fw fa-globe"></i>
            <span>Halaman Publik</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="/order.php">
            <i class="fas fa-fw fa-cart-plus"></i>
            <span>Pesan Laundry (Sendiri)</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="#" data-toggle="modal" data-target="#logoutModal">
            <i class="fas fa-fw fa-sign-out-alt"></i>
            <span>Keluar</span>
        </a>
    </li>

    <hr class="sidebar-divider d-none d-md-block">

    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>

</ul>
