<?php
// Variabel ini diisi dari masing-masing halaman sebelum include header:
// $judul = judul halaman, $menu = menu sidebar yang aktif
$judul = $judul ?? 'Admin';
$menu  = $menu ?? '';
$masterAktif = in_array($menu, ['brand', 'kategori', 'ukuran', 'warna', 'distributor']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($judul) ?> | Admin Toko Sepatu</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.10.1/styles/overlayscrollbars.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= ADMIN_URL ?>assets/adminlte/dist/css/adminlte.min.css">
</head>
<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
<div class="app-wrapper">

    <!-- NAVBAR ATAS -->
    <nav class="app-header navbar navbar-expand bg-body">
        <div class="container-fluid">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button">
                        <i class="bi bi-list"></i>
                    </a>
                </li>
                <li class="nav-item d-none d-md-block">
                    <a href="<?= BASE_URL ?>" target="_blank" class="nav-link">Lihat Toko</a>
                </li>
            </ul>
            <ul class="navbar-nav ms-auto">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown" href="#">
                        <i class="bi bi-person-circle"></i> <?= e($_SESSION['admin']['username']) ?>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="<?= ADMIN_URL ?>logout.php">Logout</a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </nav>

    <!-- SIDEBAR -->
    <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
        <div class="sidebar-brand">
            <a href="<?= ADMIN_URL ?>index.php" class="brand-link">
                <span class="brand-text fw-bold">Toko Sepatu</span>
            </a>
        </div>
        <div class="sidebar-wrapper">
            <nav class="mt-2">
                <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="menu" data-accordion="false">

                    <li class="nav-item">
                        <a href="<?= ADMIN_URL ?>index.php" class="nav-link <?= $menu === 'dashboard' ? 'active' : '' ?>">
                            <i class="nav-icon bi bi-speedometer2"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>

                    <li class="nav-item <?= $masterAktif ? 'menu-open' : '' ?>">
                        <a href="#" class="nav-link <?= $masterAktif ? 'active' : '' ?>">
                            <i class="nav-icon bi bi-database"></i>
                            <p>Master Data <i class="nav-arrow bi bi-chevron-right"></i></p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item"><a href="<?= ADMIN_URL ?>brand/index.php" class="nav-link <?= $menu === 'brand' ? 'active' : '' ?>"><i class="nav-icon bi bi-circle"></i><p>Brand</p></a></li>
                            <li class="nav-item"><a href="<?= ADMIN_URL ?>kategori/index.php" class="nav-link <?= $menu === 'kategori' ? 'active' : '' ?>"><i class="nav-icon bi bi-circle"></i><p>Kategori</p></a></li>
                            <li class="nav-item"><a href="<?= ADMIN_URL ?>ukuran/index.php" class="nav-link <?= $menu === 'ukuran' ? 'active' : '' ?>"><i class="nav-icon bi bi-circle"></i><p>Ukuran</p></a></li>
                            <li class="nav-item"><a href="<?= ADMIN_URL ?>warna/index.php" class="nav-link <?= $menu === 'warna' ? 'active' : '' ?>"><i class="nav-icon bi bi-circle"></i><p>Warna</p></a></li>
                            <li class="nav-item"><a href="<?= ADMIN_URL ?>distributor/index.php" class="nav-link <?= $menu === 'distributor' ? 'active' : '' ?>"><i class="nav-icon bi bi-circle"></i><p>Distributor</p></a></li>
                        </ul>
                    </li>

                    <li class="nav-item">
                        <a href="<?= ADMIN_URL ?>produk/index.php" class="nav-link <?= $menu === 'produk' ? 'active' : '' ?>">
                            <i class="nav-icon bi bi-box-seam"></i><p>Produk</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?= ADMIN_URL ?>stok/index.php" class="nav-link <?= $menu === 'stok' ? 'active' : '' ?>">
                            <i class="nav-icon bi bi-boxes"></i><p>Stok Masuk</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?= ADMIN_URL ?>pesanan/index.php" class="nav-link <?= $menu === 'pesanan' ? 'active' : '' ?>">
                            <i class="nav-icon bi bi-receipt"></i><p>Pesanan</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?= ADMIN_URL ?>user/index.php" class="nav-link <?= $menu === 'user' ? 'active' : '' ?>">
                            <i class="nav-icon bi bi-people"></i><p>Pelanggan</p>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    </aside>

    <!-- ISI HALAMAN -->
    <main class="app-main">
        <div class="app-content-header">
            <div class="container-fluid">
                <h3 class="mb-0"><?= e($judul) ?></h3>
            </div>
        </div>
        <div class="app-content">
            <div class="container-fluid">
                <?php if ($flash = get_flash()): ?>
                    <div class="alert alert-<?= e($flash['tipe']) ?> alert-dismissible fade show">
                        <?= e($flash['pesan']) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>