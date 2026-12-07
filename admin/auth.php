<?php
require_once __DIR__ . '/../config/koneksi.php';

// Kalau belum login sebagai admin, tendang ke halaman login
if (!isset($_SESSION['admin'])) {
    redirect(ADMIN_URL . 'login.php');
}