<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';

requireLogin(); // semua role yang login boleh memesan (user, staff, admin)

$user = currentUser();
$error = '';
$success = '';

$layananHarga = [
    'Cuci + Setrika (Reguler)' => 6000,
    'Cuci Saja'                => 4000,
    'Setrika Saja'             => 3000,
    'Laundry Kilat (6 Jam)'    => 10000,
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $jenis  = $_POST['jenis_layanan'] ?? '';
    $berat  = floatval($_POST['berat'] ?? 0);
    $catatan = trim($_POST['catatan'] ?? '');

    if (!isset($layananHarga[$jenis]) || $berat <= 0) {
        $error = 'Pilih jenis layanan dan isi berat pakaian dengan benar.';
    } else {
        $hargaPerKg = $layananHarga[$jenis];
        $totalHarga = $hargaPerKg * $berat;
        $lamaHari = ($jenis === 'Laundry Kilat (6 Jam)') ? 0 : 2;

        $tanggalMasuk = date('Y-m-d');
        $tanggalSelesai = $lamaHari > 0
            ? date('Y-m-d', strtotime("+{$lamaHari} days"))
            : date('Y-m-d'); // kilat selesai hari yang sama

        $stmt = $pdo->prepare('INSERT INTO orders (user_id, jenis_layanan, berat, harga, catatan, tanggal_masuk, tanggal_selesai)
                                VALUES (?, ?, ?, ?, ?, ?, ?)');
        $stmt->execute([$user['id'], $jenis, $berat, $totalHarga, $catatan, $tanggalMasuk, $tanggalSelesai]);

        $success = 'Pesanan berhasil dibuat! Estimasi selesai: ' . date('d M Y', strtotime($tanggalSelesai));
    }
}

$pageTitle = 'Pesan Laundry - Latoro';
require __DIR__ . '/includes/public_header.php';
?>

<div class="container page-section" style="margin-top:140px; margin-bottom:80px;">
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="latoro-card">
                <div class="latoro-card-header">
                    <i class="fas fa-plus-circle"></i> Form Pesan Laundry
                </div>
                <div class="latoro-card-body">
                    <?php if ($error): ?>
                        <div class="alert alert-danger"><?= e($error) ?></div>
                    <?php endif; ?>
                    <?php if ($success): ?>
                        <div class="alert alert-success"><?= e($success) ?></div>
                    <?php endif; ?>

                    <form method="POST" action="order.php" class="latoro-form">
                        <div class="mb-3">
                            <label>Jenis Layanan</label>
                            <select name="jenis_layanan" class="form-select" required>
                                <option value="">-- Pilih Layanan --</option>
                                <?php foreach ($layananHarga as $nama => $harga): ?>
                                    <option value="<?= e($nama) ?>">
                                        <?= e($nama) ?> (Rp <?= number_format($harga, 0, ',', '.') ?>/kg)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label>Berat Pakaian (kg)</label>
                            <input type="number" step="0.1" min="0.1" name="berat" class="form-control" placeholder="Contoh: 3.5" required>
                        </div>
                        <div class="mb-3">
                            <label>Catatan (opsional)</label>
                            <textarea name="catatan" class="form-control" rows="2" placeholder="Contoh: pisahkan baju putih"></textarea>
                        </div>
                        <button type="submit" class="btn btn-latoro-primary"><i class="fas fa-check"></i> Buat Pesanan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/includes/public_footer.php'; ?>
