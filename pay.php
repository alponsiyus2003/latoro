<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';

requireLogin();
$user = currentUser();

$orderId = intval($_GET['id'] ?? $_POST['order_id'] ?? 0);

$stmt = $pdo->prepare('SELECT * FROM orders WHERE id = ? AND user_id = ?');
$stmt->execute([$orderId, $user['id']]);
$order = $stmt->fetch();

if (!$order) {
    header('Location: my_orders.php');
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $order['status_bayar'] !== 'lunas') {
    $metode = $_POST['metode_bayar'] ?? '';
    if ($metode === '') {
        $error = 'Pilih metode pembayaran.';
    } else {
        $stmt = $pdo->prepare('UPDATE orders SET status_bayar = "lunas", metode_bayar = ? WHERE id = ?');
        $stmt->execute([$metode, $order['id']]);
        $success = 'Pembayaran berhasil! Terima kasih.';
        $stmt = $pdo->prepare('SELECT * FROM orders WHERE id = ?');
        $stmt->execute([$order['id']]);
        $order = $stmt->fetch();
    }
}

$pageTitle = 'Pembayaran - Latoro';
require __DIR__ . '/includes/public_header.php';
?>

<div class="container page-section" style="margin-top:140px; margin-bottom:80px;">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="latoro-card">
                <div class="latoro-card-header"><i class="fas fa-credit-card"></i> Pembayaran Pesanan #<?= (int)$order['id'] ?></div>
                <div class="latoro-card-body">
                    <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
                    <?php if ($success): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?>

                    <table class="table table-borderless mb-4">
                        <tr><th>Layanan</th><td><?= e($order['jenis_layanan']) ?></td></tr>
                        <tr><th>Berat</th><td><?= e($order['berat']) ?> kg</td></tr>
                        <tr><th>Tanggal Selesai</th><td><?= date('d M Y', strtotime($order['tanggal_selesai'])) ?></td></tr>
                        <tr><th>Total Bayar</th><td><strong>Rp <?= number_format($order['harga'], 0, ',', '.') ?></strong></td></tr>
                    </table>

                    <?php if ($order['status_bayar'] === 'lunas'): ?>
                        <div class="alert alert-info">Pesanan ini sudah lunas via <?= e($order['metode_bayar']) ?>.</div>
                        <a href="my_orders.php" class="btn btn-outline-secondary rounded-pill px-4">Kembali ke Pesanan Saya</a>
                    <?php else: ?>
                        <form method="POST" action="pay.php?id=<?= (int)$order['id'] ?>" class="latoro-form" id="formBayar">
                            <div class="mb-3">
                                <label>Metode Pembayaran</label>
                                <select name="metode_bayar" id="metodeBayar" class="form-select" required>
                                    <option value="">-- Pilih Metode --</option>
                                    <option value="Transfer Bank">Transfer Bank</option>
                                    <option value="QRIS">QRIS</option>
                                    <option value="Tunai (Cash)">Tunai (Cash)</option>
                                    <option value="E-Wallet">E-Wallet</option>
                                </select>
                            </div>

                            <div id="qrisBox" class="text-center mb-3" style="display:none;">
                                <div class="p-3 border rounded d-inline-block bg-white">
                                    <div id="qrisCanvas"></div>
                                </div>
                                <p class="text-secondary small mt-2 mb-0">
                                    Pindai kode QR di atas menggunakan aplikasi e-wallet / mobile banking pendukung QRIS,
                                    lalu klik <strong>Bayar Sekarang</strong> untuk mengonfirmasi pembayaran.
                                </p>
                            </div>

                            <button type="submit" class="btn btn-latoro-primary"><i class="fas fa-check"></i> Bayar Sekarang</button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
(function () {
    var metodeSelect = document.getElementById('metodeBayar');
    var qrisBox = document.getElementById('qrisBox');
    var qrisCanvas = document.getElementById('qrisCanvas');
    if (!metodeSelect) return;

    var qrRendered = false;
    var qrisPayload = 'LATORO-PAY|ORDER:<?= (int)$order['id'] ?>|TOTAL:<?= (int)$order['harga'] ?>|METODE:QRIS';

    function renderQr() {
        if (qrRendered) return;
        qrisCanvas.innerHTML = '';
        new QRCode(qrisCanvas, {
            text: qrisPayload,
            width: 200,
            height: 200,
            colorDark: '#000000',
            colorLight: '#ffffff',
            correctLevel: QRCode.CorrectLevel.M
        });
        qrRendered = true;
    }

    metodeSelect.addEventListener('change', function () {
        if (this.value === 'QRIS') {
            qrisBox.style.display = 'block';
            renderQr();
        } else {
            qrisBox.style.display = 'none';
        }
    });
})();
</script>

<?php require __DIR__ . '/includes/public_footer.php'; ?>
