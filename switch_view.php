<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';

requireLogin(['admin', 'staff']);

$to = $_GET['to'] ?? 'public';

if ($to === 'dashboard') {
    setViewMode('dashboard');
    header('Location: ' . baseRoleHome());
} else {
    setViewMode('public');
    header('Location: index.php');
}
exit;
