<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';

requireLogin();
$user = currentUser();

if (isset($_SESSION['flash_success'])) {
    $success = $_SESSION['flash_success'];
    unset($_SESSION['flash_success']);
} else {
    $success = '';
}

if (isset($_SESSION['flash_error'])) {
    $error = $_SESSION['flash_error'];
    unset($_SESSION['flash_error']);
} else {
    $error = '';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_review'])) {
    $orderId = (int)($_POST['order_id'] ?? 0);
    $rating = (int)($_POST['rating'] ?? 0);
    $comment = trim($_POST['comment'] ?? '');

    if ($orderId <= 0) {
        $_SESSION['flash_error'] = 'Data pesanan tidak valid.';
        header('Location: /my_orders.php');
        exit;
    }

    $stmt = $pdo->prepare('SELECT id, status_bayar, status_laundry FROM orders WHERE id = ? AND user_id = ?');
    $stmt->execute([$orderId, $user['id']]);
    $order = $stmt->fetch();

    if (!$order) {
        $_SESSION['flash_error'] = 'Pesanan tidak ditemukan.';
        header('Location: /my_orders.php');
        exit;
    }

    $eligible = $order['status_bayar'] === 'lunas' || in_array($order['status_laundry'], ['selesai', 'diambil'], true);
    if (!$eligible) {
        $_SESSION['flash_error'] = 'Ulasan hanya bisa diberikan untuk pesanan yang sudah lunas atau selesai.';
        header('Location: /my_orders.php');
        exit;
    }

    if ($rating < 1 || $rating > 5) {
        $_SESSION['flash_error'] = 'Silakan pilih rating 1 sampai 5.';
        header('Location: /my_orders.php');
        exit;
    }

    if ($comment === '') {
        $_SESSION['flash_error'] = 'Komentar tidak boleh kosong.';
        header('Location: /my_orders.php');
        exit;
    }

    $stmt = $pdo->prepare('UPDATE orders SET review_rating = ?, review_comment = ?, reviewed_at = NOW() WHERE id = ? AND user_id = ?');
    $stmt->execute([$rating, $comment, $orderId, $user['id']]);

    $_SESSION['flash_success'] = 'Terima kasih, ulasan Anda berhasil dikirim.';
    header('Location: /my_orders.php');
    exit;
}

$stmt = $pdo->prepare('SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC');
$stmt->execute([$user['id']]);
$orders = $stmt->fetchAll();

function badgeStatusLaundry($status) {
    $map = [
        'diproses' => 'warning text-dark',
        'selesai'  => 'info text-dark',
        'diambil'  => 'success',
    ];
    $cls = $map[$status] ?? 'secondary';
    return '<span class="badge bg-' . $cls . '">' . ucfirst($status) . '</span>';
}
function badgeStatusBayar($status) {
    return $status === 'lunas'
        ? '<span class="badge bg-success">Lunas</span>'
        : '<span class="badge bg-danger">Belum Bayar</span>';
}

$pageTitle = 'Pesanan Saya - Latoro';
require __DIR__ . '/includes/public_header.php';
?>

<div class="container page-section" style="margin-top:140px; margin-bottom:80px;">
    <div class="latoro-card">
        <div class="latoro-card-header">
            <i class="fas fa-receipt"></i> Riwayat Pesanan Saya
        </div>
        <div class="latoro-card-body table-responsive">
            <?php if ($success): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?>
            <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
            <table class="table table-bordered table-hover align-middle latoro-table">
                <thead>
                <tr>
                    <th>#</th>
                    <th>Layanan</th>
                    <th>Berat</th>
                    <th>Harga</th>
                    <th>Masuk</th>
                    <th>Selesai</th>
                    <th>Status Laundry</th>
                    <th>Pembayaran</th>
                    <th>Ulasan</th>
                    <th>Aksi</th>
                </tr>
                </thead>
                <tbody>
                <?php if (empty($orders)): ?>
                    <tr><td colspan="9" class="text-center text-secondary">Belum ada pesanan. <a href="order.php">Pesan sekarang</a>.</td></tr>
                <?php endif; ?>
                <?php foreach ($orders as $i => $o): ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td><?= e($o['jenis_layanan']) ?></td>
                        <td><?= e($o['berat']) ?> kg</td>
                        <td>Rp <?= number_format($o['harga'], 0, ',', '.') ?></td>
                        <td><?= date('d M Y', strtotime($o['tanggal_masuk'])) ?></td>
                        <td><strong><?= date('d M Y', strtotime($o['tanggal_selesai'])) ?></strong></td>
                        <td><?= badgeStatusLaundry($o['status_laundry']) ?></td>
                        <td><?= badgeStatusBayar($o['status_bayar']) ?></td>
                        <td>
                            <?php if ($o['status_bayar'] !== 'lunas'): ?>
                                <a href="pay.php?id=<?= (int)$o['id'] ?>" class="btn btn-sm btn-latoro-primary">
                                    <i class="fas fa-credit-card"></i> Bayar
                                </a>
                            <?php else: ?>
                                <span class="text-success"><i class="fas fa-check-circle"></i> Terbayar</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php $canReview = ($o['status_bayar'] === 'lunas' || in_array($o['status_laundry'], ['selesai', 'diambil'], true)) && empty($o['review_comment']) && empty($o['review_rating']); ?>
                            <?php if ($canReview): ?>
                                <form method="POST" class="mt-1 review-form">
                                    <input type="hidden" name="order_id" value="<?= (int)$o['id'] ?>">
                                    <input type="hidden" name="rating" class="review-hidden-rating" value="">
                                    <div class="mb-2">
                                        <div class="review-stars d-flex gap-1" data-order-id="<?= (int)$o['id'] ?>">
                                            <?php for ($r = 1; $r <= 5; $r++): ?>
                                                <button type="button" class="review-star-btn" data-value="<?= $r ?>" aria-label="<?= $r ?> bintang">★</button>
                                            <?php endfor; ?>
                                        </div>
                                        <div class="small text-muted mt-1">Pilih rating</div>
                                    </div>
                                    <textarea name="comment" class="form-control form-control-sm" rows="2" placeholder="Tulis ulasan Anda..." required></textarea>
                                    <button type="submit" name="submit_review" class="btn btn-sm btn-latoro-primary mt-2 w-100">
                                        <i class="fas fa-paper-plane"></i> Kirim
                                    </button>
                                </form>
                            <?php elseif (!empty($o['review_comment']) || !empty($o['review_rating'])): ?>
                                <div class="small">
                                    <strong>Rating:</strong> <?= (int)$o['review_rating'] ?>/5<br>
                                    <span><?= e($o['review_comment']) ?></span>
                                </div>
                            <?php else: ?>
                                <span class="text-muted small">Belum tersedia</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.review-form').forEach(function (form) {
        const hiddenInput = form.querySelector('.review-hidden-rating');
        if (!hiddenInput) return;

        form.querySelectorAll('.review-star-btn').forEach(function (button) {
            button.addEventListener('click', function () {
                const value = parseInt(this.dataset.value, 10);
                hiddenInput.value = value;

                form.querySelectorAll('.review-star-btn').forEach(function (star, index) {
                    star.classList.toggle('active', index < value);
                });
            });
        });

        form.addEventListener('submit', function (event) {
            if (!hiddenInput.value) {
                event.preventDefault();
                alert('Silakan pilih rating bintang terlebih dahulu.');
            }
        });
    });
});
</script>

<?php require __DIR__ . '/includes/public_footer.php'; ?>
