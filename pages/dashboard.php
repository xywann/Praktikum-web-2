<?php
require_once __DIR__ . '/../koneksi.php';

$totalBarang = (int) $pdo->query("SELECT COUNT(*) FROM barang")->fetchColumn();
$totalKategori = (int) $pdo->query("SELECT COUNT(*) FROM kategori")->fetchColumn();
$totalStok = (int) $pdo->query("SELECT COALESCE(SUM(stok), 0) FROM barang")->fetchColumn();
$stokMenipis = (int) $pdo->query("SELECT COUNT(*) FROM barang WHERE stok < 6")->fetchColumn();

$barangTerbaru = $pdo->query(
    "SELECT b.id, b.nama_barang, b.harga, b.stok, k.nama_kategori
     FROM barang b
     INNER JOIN kategori k ON k.id = b.kategori_id
     ORDER BY b.id DESC
     LIMIT 5"
)->fetchAll();
?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h3 mb-1 text-gray-800">Dashboard</h1>
        <p class="mb-0 text-muted">Ringkasan pengelolaan inventaris barang.</p>
    </div>
    <a href="?page=barangtambah" class="btn btn-primary shadow-sm mt-3 mt-sm-0">
        <i class="fas fa-plus fa-sm text-white-50"></i> Tambah Barang
    </a>
</div>

<div class="row">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body"><div class="row no-gutters align-items-center">
                <div class="col mr-2">
                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Barang</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800"><?= number_format($totalBarang); ?></div>
                </div>
                <div class="col-auto"><i class="fas fa-boxes fa-2x text-gray-300"></i></div>
            </div></div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body"><div class="row no-gutters align-items-center">
                <div class="col mr-2">
                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Kategori</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800"><?= number_format($totalKategori); ?></div>
                </div>
                <div class="col-auto"><i class="fas fa-tags fa-2x text-gray-300"></i></div>
            </div></div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-info shadow h-100 py-2">
            <div class="card-body"><div class="row no-gutters align-items-center">
                <div class="col mr-2">
                    <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Total Stok</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800"><?= number_format($totalStok); ?></div>
                </div>
                <div class="col-auto"><i class="fas fa-cubes fa-2x text-gray-300"></i></div>
            </div></div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-warning shadow h-100 py-2">
            <div class="card-body"><div class="row no-gutters align-items-center">
                <div class="col mr-2">
                    <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Stok Menipis</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800"><?= number_format($stokMenipis); ?></div>
                </div>
                <div class="col-auto"><i class="fas fa-exclamation-triangle fa-2x text-gray-300"></i></div>
            </div></div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-8 mb-4">
        <div class="card shadow">
            <div class="card-header py-3 d-flex align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-primary">Barang Terbaru</h6>
                <a href="?page=barang" class="small">Lihat semua</a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover mb-0">
                        <thead class="thead-light">
                            <tr><th>Nama Barang</th><th>Kategori</th><th>Harga</th><th>Stok</th></tr>
                        </thead>
                        <tbody>
                        <?php if (!$barangTerbaru): ?>
                            <tr><td colspan="4" class="text-center text-muted py-4">Belum ada barang. Klik Tambah Barang untuk mulai mengisi inventaris.</td></tr>
                        <?php else: foreach ($barangTerbaru as $barang): ?>
                            <tr>
                                <td><?= htmlspecialchars($barang['nama_barang'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?= htmlspecialchars($barang['nama_kategori'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td>Rp <?= number_format((float) $barang['harga'], 0, ',', '.'); ?></td>
                                <td><?= (int) $barang['stok']; ?></td>
                            </tr>
                        <?php endforeach; endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-4 mb-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">Akses Cepat</h6></div>
            <div class="card-body">
                <p class="text-muted small">Kelola inventaris melalui menu berikut.</p>
                <a href="?page=barang" class="btn btn-outline-primary btn-block mb-2"><i class="fas fa-list mr-2"></i> Lihat Data Barang</a>
                <a href="?page=barangtambah" class="btn btn-outline-success btn-block"><i class="fas fa-plus mr-2"></i> Tambah Barang</a>
            </div>
        </div>
        <div class="card shadow">
            <div class="card-body">
                <div class="font-weight-bold text-primary mb-2"><i class="fas fa-info-circle mr-1"></i> Informasi</div>
                <p class="small text-muted mb-0">Data pada ringkasan ini diperbarui otomatis berdasarkan isi database inventaris.</p>
            </div>
        </div>
    </div>
</div>
