<?php
require_once __DIR__ . '/../auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nm_brand'] ?? '');
    $ket  = trim($_POST['keterangan'] ?? '');

    if ($nama === '') {
        set_flash('danger', 'Nama brand wajib diisi.');
    } else {
        $stmt = $pdo->prepare("INSERT INTO brand (nm_brand, keterangan) VALUES (?, ?)");
        $stmt->execute([$nama, $ket]);
        set_flash('success', 'Brand berhasil ditambahkan.');
        redirect('index.php');
    }
}

$judul = 'Tambah Brand';
$menu  = 'brand';
require_once __DIR__ . '/../layout/header.php';
?>

<div class="card">
    <form method="post">
        <div class="card-body">
            <div class="mb-3">
                <label class="form-label">Nama Brand</label>
                <input type="text" name="nm_brand" class="form-control" value="<?= e($_POST['nm_brand'] ?? '') ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Keterangan</label>
                <textarea name="keterangan" class="form-control" rows="3"><?= e($_POST['keterangan'] ?? '') ?></textarea>
            </div>
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="index.php" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>