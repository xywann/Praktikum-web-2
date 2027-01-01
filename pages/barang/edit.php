<?php
require_once 'koneksi.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    http_response_code(400);
    exit('ID barang tidak valid.');
}
$stmt = $pdo->prepare("SELECT * FROM barang WHERE id = ?");
$stmt->execute([$id]);
$barang = $stmt->fetch();
if (!$barang) {
    http_response_code(404);
    exit('Data barang tidak ditemukan.');
}
$stmt_kategori = $pdo->query("SELECT id, nama_kategori FROM kategori ORDER BY nama_kategori");
?>
<div class="container mt-4">
    <?php if (($_GET['error'] ?? '') === 'invalid'): ?>
        <div class="alert alert-danger">Data tidak valid. Periksa kembali harga, stok, dan kategori.</div>
    <?php endif; ?>
    <div class="row justify-content-center"><div class="col-md-6"><div class="card shadow">
        <div class="card-header bg-warning text-dark"><h4 class="mb-0">Form Edit Barang</h4></div>
        <div class="card-body">
            <form action="?page=barangeditproses" method="POST">
                <input type="hidden" name="_method" value="PUT">
                <input type="hidden" name="_csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8'); ?>">
                <input type="hidden" name="id" value="<?= (int)$barang['id']; ?>">
                <div class="form-group"><label>Nama Barang</label><input type="text" name="nama_barang" class="form-control" maxlength="150" value="<?= htmlspecialchars($barang['nama_barang'], ENT_QUOTES, 'UTF-8'); ?>" required></div>
                <div class="form-group"><label>Harga</label><input type="number" name="harga" class="form-control" min="0" step="1" value="<?= (int)$barang['harga']; ?>" required></div>
                <div class="form-group"><label>Stok</label><input type="number" name="stok" class="form-control" min="0" step="1" value="<?= (int)$barang['stok']; ?>" required></div>
                <div class="form-group"><label>Kategori</label><select name="kategori_id" class="form-control" required>
                    <?php while ($kat = $stmt_kategori->fetch()): ?>
                        <option value="<?= (int)$kat['id']; ?>" <?= ((int)$kat['id'] === (int)$barang['kategori_id']) ? 'selected' : ''; ?>><?= htmlspecialchars($kat['nama_kategori'], ENT_QUOTES, 'UTF-8'); ?></option>
                    <?php endwhile; ?>
                </select></div>
                <button type="submit" class="btn btn-warning"><i class="fas fa-save"></i> Update Data</button>
                <a href="?page=barang" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali</a>
            </form>
        </div>
    </div></div></div>
</div>