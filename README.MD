DIYO RAKA KURNIAWAN

SAMMY AULIA IBRAHIM TETE  LEPTA 

SAPRUDIN

# Toko Sepatu - Web E-Commerce

Aplikasi web e-commerce untuk toko sepatu yang dibangun dari nol menggunakan **PHP Native**, **MySQL**, dan **AdminLTE 4** untuk dashboard admin. Konsep tampilan toko terinspirasi dari marketplace sneakers seperti Kick Avenue.

> **Status proyek: dalam pengembangan.** Saat ini yang sudah selesai adalah fondasi proyek, login admin, dashboard, dan CRUD Brand. Bagian lain masih dikerjakan bertahap (lihat [Roadmap](#roadmap)).

---

## Teknologi

| Bagian | Teknologi |
|---|---|
| Bahasa backend | PHP 8 (native, PDO) |
| Database | MySQL / MariaDB (via phpMyAdmin) |
| Web server lokal | XAMPP (Apache + MySQL) |
| Dashboard admin | [AdminLTE](https://adminlte.io/) v4.10.0 (Bootstrap 5) |
| Ikon | Bootstrap Icons |
| Editor | Visual Studio Code |

---

## Fitur

### Sudah tersedia
- Koneksi database menggunakan PDO (prepared statement)
- Login dan logout admin (session, `password_hash` / `password_verify`)
- Proteksi halaman admin (hanya role `admin`)
- Layout admin reusable (header, sidebar, footer)
- Dashboard: total produk, total pesanan, jumlah pelanggan, pendapatan, dan 5 pesanan terbaru
- CRUD Brand (tambah, lihat, ubah, hapus) beserta notifikasi berhasil/gagal

### Direncanakan
- CRUD master: Kategori, Ukuran, Warna, Distributor
- CRUD Produk, varian (ukuran + warna + stok), dan upload banyak foto
- Pencatatan stok masuk dari distributor
- Sisi toko: beranda, daftar produk dengan filter, detail produk
- Register/login pelanggan, keranjang belanja, checkout
- Pembayaran, verifikasi bukti bayar, dan manajemen status pesanan
- Laporan penjualan

---

## Struktur Folder

```
toko-sepatu/
├── config/
│   └── koneksi.php            # koneksi database + fungsi bantu
├── database/
│   └── db_toko_sepatu.sql     # skema dan data awal database
├── admin/
│   ├── assets/adminlte/dist/  # file AdminLTE (css, js, assets)
│   ├── layout/
│   │   ├── header.php         # navbar + sidebar
│   │   └── footer.php
│   ├── brand/                 # CRUD Brand
│   │   ├── index.php
│   │   ├── tambah.php
│   │   ├── edit.php
│   │   └── hapus.php
│   ├── auth.php               # penjaga halaman admin
│   ├── login.php
│   ├── logout.php
│   └── index.php              # dashboard
└── README.md
```

---

## Struktur Database

Database: `db_toko_sepatu`

| Kelompok | Tabel |
|---|---|
| Master | `brand`, `kategori`, `ukuran`, `warna`, `distributor`, `user` |
| Produk | `produk`, `produk_varian`, `foto`, `stok_produk` |
| Transaksi | `keranjang_belanja`, `pesanan`, `detail_pesanan`, `pembayaran` |

Catatan desain:
- Satu produk dapat memiliki banyak varian (kombinasi ukuran dan warna), stok dihitung per varian di `produk_varian`.
- Satu produk dapat memiliki banyak foto, ditandai foto utama lewat kolom `is_utama`.
- Pesanan dan pembayaran dipisah. Harga di `detail_pesanan` disimpan sebagai snapshot saat transaksi.
- Tabel `user` memiliki kolom `role` (`admin` / `customer`).
- Harga menggunakan tipe `DECIMAL(12,2)`.

---

## Cara Menjalankan (Lokal)

### 1. Persiapan
- Install [XAMPP](https://www.apachefriends.org/) dan jalankan **Apache** serta **MySQL**.
- Download [AdminLTE v4.10.0](https://github.com/ColorlibHQ/AdminLTE/releases).

### 2. Ambil proyek
Clone atau download repositori ini ke folder `htdocs`:

```bash
cd C:\xampp\htdocs
git clone https://github.com/USERNAME/toko-sepatu.git
```

> Nama folder harus `toko-sepatu` agar sesuai dengan `BASE_URL`.

### 3. Pasang AdminLTE
Jika folder `admin/assets/adminlte/dist/` belum ada, ekstrak AdminLTE lalu salin folder **`dist`** ke:

```
toko-sepatu/admin/assets/adminlte/dist/
```

Pastikan file ini ada:
- `admin/assets/adminlte/dist/css/adminlte.min.css`
- `admin/assets/adminlte/dist/js/adminlte.min.js`

### 4. Import database
1. Buka `http://localhost/phpmyadmin`.
2. Buat database `db_toko_sepatu` (atau langsung import, karena file SQL sudah membuatnya).
3. Buka tab **Import**, pilih `database/db_toko_sepatu.sql`, lalu klik **Import**.

### 5. Atur koneksi
Cek `config/koneksi.php` dan sesuaikan jika perlu:

```php
define('BASE_URL', 'http://localhost/toko-sepatu/');

$host = 'localhost';
$db   = 'db_toko_sepatu';
$user = 'root';
$pass = '';
```

### 6. Buat password admin
Password admin pada file SQL masih berupa placeholder. Buat file `buat_admin.php` di root proyek:

```php
<?php
require_once __DIR__ . '/config/koneksi.php';

$passwordBaru = 'admin123';   // ganti dengan password pilihan Anda
$hash = password_hash($passwordBaru, PASSWORD_DEFAULT);

$stmt = $pdo->prepare("UPDATE user SET password = ? WHERE username = 'admin'");
$stmt->execute([$hash]);

echo 'Password admin berhasil diubah.';
```

Buka `http://localhost/toko-sepatu/buat_admin.php` satu kali, lalu **hapus file tersebut**. File ini tidak boleh ikut di-commit ke GitHub.

### 7. Masuk ke admin
Buka `http://localhost/toko-sepatu/admin/login.php`

| Username | Password |
|---|---|
| `admin` | password yang Anda set pada langkah 6 |

---

## Keamanan

- Password disimpan dalam bentuk hash (`password_hash`).
- Semua query memakai prepared statement (PDO) untuk mencegah SQL Injection.
- Output ditampilkan lewat fungsi `e()` (`htmlspecialchars`) untuk mencegah XSS.
- Penghapusan data memakai method POST.
- Jangan upload file `buat_admin.php` dan jangan gunakan password default pada server publik.

---

## Roadmap

- [x] Struktur proyek dan koneksi database
- [x] Login admin dan dashboard
- [x] CRUD Brand
- [ ] CRUD Kategori, Ukuran, Warna, Distributor
- [ ] CRUD Produk + varian + upload foto
- [ ] Stok masuk
- [ ] Halaman toko (beranda, katalog, detail produk)
- [ ] Register/login pelanggan
- [ ] Keranjang dan checkout
- [ ] Pembayaran dan manajemen pesanan
- [ ] Laporan penjualan

---

## Lisensi

Proyek ini dibuat untuk keperluan pembelajaran. AdminLTE dilisensikan di bawah [MIT License](https://github.com/ColorlibHQ/AdminLTE/blob/master/LICENSE).
