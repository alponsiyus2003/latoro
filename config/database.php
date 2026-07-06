<?php
/**
 * Konfigurasi koneksi database - Latoro Laundry
 * Sesuaikan DB_HOST, DB_USER, DB_PASS, DB_NAME dengan environment Anda (XAMPP/Laragon/dll)
 */
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'latoro');

try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );

    $stmt = $pdo->query("SHOW COLUMNS FROM users LIKE 'foto'");
    if ($stmt->fetch() === false) {
        $pdo->exec("ALTER TABLE users ADD COLUMN foto VARCHAR(255) DEFAULT NULL AFTER alamat");
    }

    $stmt = $pdo->query("SHOW COLUMNS FROM users LIKE 'images'");
    if ($stmt->fetch() === false) {
        $pdo->exec("ALTER TABLE users ADD COLUMN images VARCHAR(255) DEFAULT NULL AFTER alamat");
    } else {
        $pdo->exec("ALTER TABLE users MODIFY images VARCHAR(255) NULL DEFAULT NULL");
    }

    $stmt = $pdo->query("SHOW COLUMNS FROM orders LIKE 'review_rating'");
    if ($stmt->fetch() === false) {
        $pdo->exec("ALTER TABLE orders ADD COLUMN review_rating TINYINT UNSIGNED DEFAULT NULL AFTER status_bayar");
    }

    $stmt = $pdo->query("SHOW COLUMNS FROM orders LIKE 'review_comment'");
    if ($stmt->fetch() === false) {
        $pdo->exec("ALTER TABLE orders ADD COLUMN review_comment TEXT DEFAULT NULL AFTER review_rating");
    }

    $stmt = $pdo->query("SHOW COLUMNS FROM orders LIKE 'reviewed_at'");
    if ($stmt->fetch() === false) {
        $pdo->exec("ALTER TABLE orders ADD COLUMN reviewed_at DATETIME DEFAULT NULL AFTER review_comment");
    }
} catch (PDOException $e) {
    die('Koneksi database gagal: ' . $e->getMessage());
}
