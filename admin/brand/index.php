<?php
require_once __DIR__ . '/../auth.php';

$data = $pdo->query("SELECT * FROM brand ORDER BY kd_brand DESC")->fetchAll();

$judul = 'Data Brand';
$menu  = 'brand';
require_once __DIR__ . '/../layout/header.php';
?>

<div class="card">
    <div class="card-header">
        <a href="tambah.php" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Tambah Brand</a>
    </div>
    <div class="card-body p-0">
        <table class="table table-striped mb-0">
            <thead>
                <tr><th style="width:60px">No</th><th>Nama Brand</th><th>Keterangan</th><th style="width:150px">Aksi</th></tr>
            </thead>
            <tbody>
            <?php if (!$data): ?>
                <tr><td colspan="4" class="text-center text-muted">Belum ada data.</td></tr>
            <?php endif; ?>
            <?php foreach ($data as $i => $row): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= e($row['nm_brand']) ?></td>
                    <td><?= e($row['keterangan']) ?></td>
                    <td>
                        <a href="edit.php?id=<?= (int)$row['kd_brand'] ?>" class="btn btn-warning btn-sm">Edit</a>
                        <form action="hapus.php" method="post" class="d-inline"
                              onsubmit="return confirm('Yakin hapus brand ini?')">
                            <input type="hidden" name="id" value="<?= (int)$row['kd_brand'] ?>">
                            <button class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>