<?php
require_once 'koneksi.php';
$stmt_kategori = $pdo->query("SELECT id, nama_kategori FROM kategori ORDER BY nama_kategori");
?>
<div class="row justify-content-center mt-4"><div class="col-md-6"><div class="card shadow">
    <div class="card-header bg-primary text-white"><h4 class="mb-0">Form Tambah Barang</h4></div>
    <div class="card-body">
        <?php if (($_GET['error'] ?? '') === 'invalid'): ?><div class="alert alert-danger">Data tidak valid. Periksa kembali semua isian.</div><?php endif; ?>
        <form action="?page=barangtambahproses" method="POST">
            <input type="hidden" name="_csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8'); ?>">
            <div class="form-group"><label>Nama Barang</label><input type="text" name="nama_barang" class="form-control" maxlength="150" required></div>
            <div class="form-group"><label>Harga</label><input type="number" name="harga" class="form-control" min="0" step="1" required></div>
            <div class="form-group"><label>Stok</label><input type="number" name="stok" class="form-control" min="0" step="1" required></div>
            <div class="form-group"><label>Kategori</label><select name="kategori_id" class="form-control" required>
                <option value="" disabled selected>-- Pilih Kategori --</option>
                <?php while ($kat = $stmt_kategori->fetch()): ?><option value="<?= (int)$kat['id']; ?>"><?= htmlspecialchars($kat['nama_kategori'], ENT_QUOTES, 'UTF-8'); ?></option><?php endwhile; ?>
            </select></div>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan Data</button>
            <a href="?page=barang" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali</a>
        </form>
    </div>
</div></div></div>