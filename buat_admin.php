<?php
require_once __DIR__ . '/config/koneksi.php';

$passwordBaru = 'admin123';   // ganti sesuka lo
$hash = password_hash($passwordBaru, PASSWORD_DEFAULT);

$stmt = $pdo->prepare("UPDATE user SET password = ? WHERE username = 'admin'");
$stmt->execute([$hash]);

echo 'Password admin berhasil diubah jadi: ' . $passwordBaru;