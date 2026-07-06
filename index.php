<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';

if (isLoggedIn() && in_array($_SESSION['user_role'], ['admin','staff']) && getViewMode() === 'dashboard') {
    header('Location: ' . baseRoleHome());
    exit;
}

$pageTitle = 'Latoro Laundry - Cuci Kilat & Terpercaya';
require __DIR__ . '/includes/public_header.php';
?>

<div class="main-banner wow fadeIn" id="top" data-wow-duration="1s" data-wow-delay="0.5s">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="row">
                    <div class="col-lg-6 align-self-center">
                        <div class="left-content header-text wow fadeInLeft" data-wow-duration="1s" data-wow-delay="1s">
                            <span class="hero-latoro-badge"><i class="fas fa-bolt mr-1"></i> Layanan Laundry Kilat 6 Jam</span>
                            <h6>Selamat Datang di Latoro</h6>
                            <h2>Cuci <em>Kilat</em>, Wangi <span>Tahan Lama</span></h2>
                            <p>Pesan laundry dari rumah, pantau statusnya secara online, dan bayar dengan mudah. Latoro siap menjaga pakaian Anda tetap bersih dan rapi tepat waktu.</p>
                            <?php if (!isLoggedIn()): ?>
                                <div class="d-flex flex-wrap gap-2 mt-3">
                                    <div class="main-red-button"><a href="/register.php"><i class="fas fa-user-plus mr-1"></i> Daftar Sekarang</a></div>
                                    <div class="main-blue-button"><a href="/login.php"><i class="fas fa-sign-in-alt mr-1"></i> Login</a></div>
                                </div>
                            <?php else: ?>
                                <div class="main-red-button mt-3"><a href="/order.php"><i class="fas fa-plus mr-1"></i> Pesan Laundry Sekarang</a></div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="right-image wow fadeInRight" data-wow-duration="1s" data-wow-delay="0.5s">
                            <img src="/assets/public/images/banner-right-image.png" alt="Latoro Laundry">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div id="tentang" class="about-us section">
    <div class="container">
        <div class="row">
            <div class="col-lg-4">
                <div class="left-image wow fadeIn" data-wow-duration="1s" data-wow-delay="0.2s">
                    <img src="/assets/public/images/about-left-image.png" alt="Kenapa pilih Latoro">
                </div>
            </div>
            <div class="col-lg-8 align-self-center">
                <div class="services">
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="item wow fadeIn" data-wow-duration="1s" data-wow-delay="0.5s">
                                <div class="icon"><img src="/assets/public/images/service-icon-01.png" alt="Pantau status"></div>
                                <div class="right-text">
                                    <h4>Pantau Status Online</h4>
                                    <p>Cek status &amp; estimasi tanggal selesai laundry kapan saja lewat akun Anda.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="item wow fadeIn" data-wow-duration="1s" data-wow-delay="0.7s">
                                <div class="icon"><img src="/assets/public/images/service-icon-02.png" alt="Pembayaran mudah"></div>
                                <div class="right-text">
                                    <h4>Pembayaran Mudah</h4>
                                    <p>Bayar langsung dari akun Anda dengan transfer, QRIS, e-wallet, atau tunai.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="item wow fadeIn" data-wow-duration="1s" data-wow-delay="0.9s">
                                <div class="icon"><img src="/assets/public/images/service-icon-03.png" alt="Riwayat rapi"></div>
                                <div class="right-text">
                                    <h4>Riwayat Tersimpan Rapi</h4>
                                    <p>Semua riwayat pesanan Anda tercatat lengkap dan mudah ditelusuri.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="item wow fadeIn" data-wow-duration="1s" data-wow-delay="1.1s">
                                <div class="icon"><img src="/assets/public/images/service-icon-04.png" alt="Antar tepat waktu"></div>
                                <div class="right-text">
                                    <h4>Siap Antar Tepat Waktu</h4>
                                    <p>Estimasi selesai jelas di awal, laundry Anda siap sesuai jadwal.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div id="layanan" class="our-services section">
    <div class="container">
        <div class="row">
            <div class="col-lg-6 align-self-center wow fadeInLeft" data-wow-duration="1s" data-wow-delay="0.2s">
                <div class="left-image">
                    <img src="/assets/public/images/services-left-image.png" alt="Layanan Latoro">
                </div>
            </div>
            <div class="col-lg-6 wow fadeInRight" data-wow-duration="1s" data-wow-delay="0.2s">
                <div class="section-heading">
                    <h2>Pilihan <em>Layanan</em> &amp; <span>Harga</span> Latoro</h2>
                    <p>Pilih layanan sesuai kebutuhan Anda. Harga jelas, tanpa biaya tersembunyi.</p>
                </div>
                <div class="row">
                    <div class="col-lg-12">
                        <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                            <span><i class="fas fa-soap text-danger mr-2"></i> Cuci + Setrika (Reguler)</span>
                            <strong>Rp 6.000/kg</strong>
                        </div>
                    </div>
                    <div class="col-lg-12">
                        <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                            <span><i class="fas fa-water text-primary mr-2"></i> Cuci Saja</span>
                            <strong>Rp 4.000/kg</strong>
                        </div>
                    </div>
                    <div class="col-lg-12">
                        <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                            <span><i class="fas fa-temperature-high text-warning mr-2"></i> Setrika Saja</span>
                            <strong>Rp 3.000/kg</strong>
                        </div>
                    </div>
                    <div class="col-lg-12">
                        <div class="d-flex justify-content-between align-items-center py-2">
                            <span><i class="fas fa-bolt text-danger mr-2"></i> Laundry Kilat (6 Jam)</span>
                            <strong>Rp 10.000/kg</strong>
                        </div>
                    </div>
                </div>
                <?php if (!isLoggedIn()): ?>
                    <div class="main-red-button mt-4"><a href="/register.php">Mulai Sekarang</a></div>
                <?php else: ?>
                    <div class="main-red-button mt-4"><a href="/order.php">Pesan Layanan Ini</a></div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/includes/public_footer.php'; ?>
