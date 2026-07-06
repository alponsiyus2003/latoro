<?php
/**
 * Helper autentikasi & otorisasi role - Latoro Laundry
 * Native PHP - session based
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function currentUser() {
    if (!isLoggedIn()) return null;
    return [
        'id'    => $_SESSION['user_id'],
        'nama'  => $_SESSION['user_nama'],
        'email' => $_SESSION['user_email'],
        'role'  => $_SESSION['user_role'],
    ];
}

/**
 * Wajib login. Jika $roles diisi, batasi hanya role tsb yang boleh akses.
 * Contoh: requireLogin(['admin']); atau requireLogin(['admin','staff']);
 */
function requireLogin($roles = []) {
    if (!isLoggedIn()) {
        header('Location: /login.php');
        exit;
    }
    if (!empty($roles) && !in_array($_SESSION['user_role'], $roles)) {
        header('Location: /forbidden.php');
        exit;
    }
}

function logoutUser() {
    $_SESSION = [];
    session_destroy();
}

/**
 * Mode tampilan untuk admin/staff: 'dashboard' atau 'public'
 * Supaya admin/staff bisa "beralih" ke halaman publik seperti user biasa.
 */
function getViewMode() {
    return $_SESSION['view_mode'] ?? 'dashboard';
}

function setViewMode($mode) {
    $_SESSION['view_mode'] = $mode;
}

function baseRoleHome() {
    if (!isLoggedIn()) return '/index.php';
    switch ($_SESSION['user_role']) {
        case 'admin': return '/admin/dashboard.php';
        case 'staff': return '/staff/dashboard.php';
        default:      return '/index.php';
    }
}

function uploadUserImage($file, $targetDir, $currentFile = null) {
    if (!is_array($file) || empty($file['name']) || empty($file['tmp_name'])) {
        return ['ok' => true, 'path' => null];
    }

    if (!is_uploaded_file($file['tmp_name'])) {
        return ['ok' => false, 'error' => 'File upload tidak valid.'];
    }

    $allowedMime = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
    $mime = $file['type'] ?? '';
    if (function_exists('finfo_open')) {
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);
    }

    if (!in_array($mime, $allowedMime, true)) {
        return ['ok' => false, 'error' => 'Format gambar tidak didukung. Gunakan JPG, PNG, WebP, atau GIF.'];
    }

    if (($file['size'] ?? 0) > 2 * 1024 * 1024) {
        return ['ok' => false, 'error' => 'Ukuran gambar maksimal 2MB.'];
    }

    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if ($ext === '') {
        $ext = 'jpg';
    }

    if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif'], true)) {
        return ['ok' => false, 'error' => 'Ekstensi file tidak valid.'];
    }

    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0777, true);
    }

    $fileName = uniqid('user_', true) . '.' . $ext;
    $targetPath = rtrim($targetDir, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $fileName;

    if (!move_uploaded_file($file['tmp_name'], $targetPath)) {
        return ['ok' => false, 'error' => 'Gagal menyimpan gambar.'];
    }

    if ($currentFile) {
        $oldPath = rtrim($targetDir, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . basename($currentFile);
        if (is_file($oldPath)) {
            unlink($oldPath);
        }
    }

    return ['ok' => true, 'path' => $fileName];
}

function userImageUrl($fileName) {
    if (!$fileName) {
        return '';
    }
    return '/assets/public/images/users/' . rawurlencode($fileName);
}

function e($str) {
    return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
}
