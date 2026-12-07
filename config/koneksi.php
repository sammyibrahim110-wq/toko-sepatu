<?php
// Mulai session (dipakai buat login)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Alamat dasar website (sesuaikan kalau nama folder beda)
define('BASE_URL', 'http://localhost/toko-sepatu/');
define('ADMIN_URL', BASE_URL . 'admin/');

// Pengaturan database XAMPP bawaan
$host = 'localhost';
$db   = 'db_toko_sepatu';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$db;charset=utf8mb4",
        $user,
        $pass,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    die('Koneksi database gagal: ' . $e->getMessage());
}

// ---------- Fungsi bantu ----------

// Mengamankan teks sebelum ditampilkan (cegah XSS)
function e($teks)
{
    return htmlspecialchars($teks ?? '', ENT_QUOTES, 'UTF-8');
}

function redirect($url)
{
    header('Location: ' . $url);
    exit;
}

// Pesan sekali tampil (contoh: "Data berhasil disimpan")
function set_flash($tipe, $pesan)
{
    $_SESSION['flash'] = ['tipe' => $tipe, 'pesan' => $pesan];
}

function get_flash()
{
    if (isset($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $f;
    }
    return null;
}