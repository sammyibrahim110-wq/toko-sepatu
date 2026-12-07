<?php
require_once __DIR__ . '/../auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('index.php');
}

$id = (int)($_POST['id'] ?? 0);

try {
    $stmt = $pdo->prepare("DELETE FROM brand WHERE kd_brand = ?");
    $stmt->execute([$id]);
    set_flash('success', 'Brand berhasil dihapus.');
} catch (PDOException $e) {
    // Gagal kalau brand masih dipakai di tabel produk (foreign key)
    set_flash('danger', 'Brand tidak bisa dihapus karena masih dipakai oleh produk.');
}

redirect('index.php');