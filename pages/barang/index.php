<?php
require_once 'koneksi.php';
$stmt = $pdo->query("SELECT barang.*, kategori.nama_kategori
                     FROM barang INNER JOIN kategori ON barang.kategori_id = kategori.id
                     ORDER BY barang.id DESC");
$pesan = $_GET['pesan'] ?? '';
$pesanSukses = ['ditambahkan' => 'ditambahkan', 'diperbarui' => 'diperbarui', 'dihapus' => 'dihapus'];
$berhasil = array_key_exists($pesan, $pesanSukses);
?>
<?php if ($pesan !== ''): ?>
    <div class="alert <?= $berhasil ? 'alert-success' : 'alert-warning'; ?> alert-dismissible fade show" role="alert">
        <?= $berhasil ? 'Data berhasil ' . htmlspecialchars($pesanSukses[$pesan], ENT_QUOTES, 'UTF-8') . '.' : 'Permintaan tidak dapat diproses. Periksa kembali data yang dimasukkan.'; ?>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
    </div>
<?php endif; ?>
<div class="container mt-5 bg-white p-4 rounded border shadow-sm">
    <h2 class="mb-4">Data Barang Toko</h2>
    <div class="mb-3">
        <a href="?page=barangtambah" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah Barang</a>
        <a href="pages/barang/cetak.php" target="_blank" rel="noopener" class="btn btn-success"><i class="fas fa-print"></i> Cetak PDF</a>
    </div>
    <div class="table-responsive">
        <table class="table table-striped table-hover table-bordered">
            <thead><tr><th>No</th><th>Nama Barang</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Status Stok</th><th>Aksi</th></tr></thead>
            <tbody>
            <?php $no = 1; while ($row = $stmt->fetch()): ?>
                <?php $lowStock = (int)$row['stok'] < 6; ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= htmlspecialchars($row['nama_barang'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?= htmlspecialchars($row['nama_kategori'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td>Rp <?= number_format((float)$row['harga'], 0, ',', '.'); ?></td>
                    <td><?= (int)$row['stok']; ?></td>
                    <td class="<?= $lowStock ? 'text-danger font-weight-bold' : 'text-success'; ?>"><?= $lowStock ? 'Hampir Habis' : 'Tersedia'; ?></td>
                    <td class="text-nowrap">
                        <a href="?page=barangedit&id=<?= (int)$row['id']; ?>" class="btn btn-warning btn-sm"><i class="fas fa-pencil-alt"></i> Edit</a>
                        <form action="?page=baranghapusproses" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus data?')">
                            <input type="hidden" name="_method" value="DELETE">
                            <input type="hidden" name="_csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8'); ?>">
                            <input type="hidden" name="id" value="<?= (int)$row['id']; ?>">
                            <button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i> Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>