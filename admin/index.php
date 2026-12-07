<?php
require_once __DIR__ . '/auth.php';

// Ambil angka-angka ringkasan
$totalProduk    = $pdo->query("SELECT COUNT(*) FROM produk")->fetchColumn();
$totalPesanan   = $pdo->query("SELECT COUNT(*) FROM pesanan")->fetchColumn();
$totalPelanggan = $pdo->query("SELECT COUNT(*) FROM user WHERE role = 'customer'")->fetchColumn();
$pendapatan     = $pdo->query("SELECT COALESCE(SUM(total),0) FROM pesanan
                               WHERE status IN ('dibayar','diproses','dikirim','selesai')")->fetchColumn();

// 5 pesanan terbaru
$pesananBaru = $pdo->query("SELECT p.*, u.username
                            FROM pesanan p
                            JOIN user u ON u.kd_user = p.kd_user
                            ORDER BY p.tgl_pesanan DESC LIMIT 5")->fetchAll();

$judul = 'Dashboard';
$menu  = 'dashboard';
require_once __DIR__ . '/layout/header.php';
?>

<div class="row">
    <div class="col-md-6 col-xl-3">
        <div class="info-box">
            <span class="info-box-icon text-bg-primary shadow-sm"><i class="bi bi-box-seam"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Total Produk</span>
                <span class="info-box-number"><?= (int)$totalProduk ?></span>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="info-box">
            <span class="info-box-icon text-bg-success shadow-sm"><i class="bi bi-receipt"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Total Pesanan</span>
                <span class="info-box-number"><?= (int)$totalPesanan ?></span>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="info-box">
            <span class="info-box-icon text-bg-warning shadow-sm"><i class="bi bi-people"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Pelanggan</span>
                <span class="info-box-number"><?= (int)$totalPelanggan ?></span>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="info-box">
            <span class="info-box-icon text-bg-danger shadow-sm"><i class="bi bi-cash-stack"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Pendapatan</span>
                <span class="info-box-number">Rp <?= number_format($pendapatan, 0, ',', '.') ?></span>
            </div>
        </div>
    </div>
</div>

<div class="card mt-3">
    <div class="card-header"><h3 class="card-title">Pesanan Terbaru</h3></div>
    <div class="card-body p-0">
        <table class="table table-striped mb-0">
            <thead>
                <tr><th>Invoice</th><th>Pelanggan</th><th>Tanggal</th><th>Total</th><th>Status</th></tr>
            </thead>
            <tbody>
            <?php if (!$pesananBaru): ?>
                <tr><td colspan="5" class="text-center text-muted">Belum ada pesanan.</td></tr>
            <?php endif; ?>
            <?php foreach ($pesananBaru as $p): ?>
                <tr>
                    <td><?= e($p['invoice']) ?></td>
                    <td><?= e($p['username']) ?></td>
                    <td><?= e($p['tgl_pesanan']) ?></td>
                    <td>Rp <?= number_format($p['total'], 0, ',', '.') ?></td>
                    <td><span class="badge text-bg-secondary"><?= e($p['status']) ?></span></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/layout/footer.php'; ?>