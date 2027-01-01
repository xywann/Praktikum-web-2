<?php
require_once __DIR__ . '/../../vendor/autoload.php';
require_once __DIR__ . '/../../koneksi.php';
use Spipu\Html2Pdf\Html2Pdf;

$idKategori = filter_input(INPUT_GET, 'id_kategori', FILTER_VALIDATE_INT);
if ($idKategori !== null && $idKategori !== false && $idKategori > 0) {
    $stmt = $pdo->prepare("SELECT barang.*, kategori.nama_kategori FROM barang INNER JOIN kategori ON barang.kategori_id = kategori.id WHERE barang.kategori_id = ? ORDER BY barang.id");
    $stmt->execute([$idKategori]);
} else {
    $stmt = $pdo->query("SELECT barang.*, kategori.nama_kategori FROM barang INNER JOIN kategori ON barang.kategori_id = kategori.id ORDER BY barang.id");
}
$data = $stmt->fetchAll();
ob_start();
?>
<page backtop="25mm" backbottom="18mm">
    <style>
        body { font-family: Arial, Helvetica, sans-serif; color: #333; font-size: 11px; }
        table { width: 100%; border-collapse: collapse; }
        th { background-color: #34495e; color: #fff; font-weight: bold; padding: 8px 5px; text-align: center; border: 1px solid #34495e; }
        td { border: 1px solid #bdc3c7; padding: 7px 5px; }
        .text-center { text-align: center; } .text-right { text-align: right; }
    </style>
    <page_header><div style="text-align:center;border-bottom:2px solid #2c3e50;padding-bottom:8px;"><img src="<?= __DIR__ . '/../../image/Logo Uniska.png'; ?>" style="height:55px;" alt="Logo"></div></page_header>
    <page_footer><div style="text-align:right;border-top:1px solid #ddd;padding-top:7px;">Dicetak: <?= date('d-m-Y H:i'); ?> | Halaman [[page_cu]] dari [[page_nb]]</div></page_footer>
    <h3 style="text-align:center;color:#2c3e50;">LAPORAN INVENTARIS BARANG</h3>
    <p style="text-align:center;">Tanggal Cetak: <?= date('d-m-Y'); ?></p>
    <table>
        <thead><tr><th style="width:7%;">No</th><th style="width:35%;">Nama Barang</th><th style="width:25%;">Kategori</th><th style="width:20%;">Harga</th><th style="width:13%;">Stok</th></tr></thead>
        <tbody>
        <?php if (!$data): ?><tr><td colspan="5" class="text-center">Belum ada data barang.</td></tr>
        <?php else: foreach ($data as $i => $row): ?>
            <tr>
                <td class="text-center"><?= $i + 1; ?></td>
                <td><?= htmlspecialchars($row['nama_barang'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td class="text-center"><?= htmlspecialchars($row['nama_kategori'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td class="text-right">Rp <?= number_format((float)$row['harga'], 0, ',', '.'); ?></td>
                <td class="text-center"><?= (int)$row['stok']; ?></td>
            </tr>
        <?php endforeach; endif; ?>
        </tbody>
    </table>
</page>
<?php
$html = ob_get_clean();
try {
    $pdf = new Html2Pdf('P', 'A4', 'id');
    $pdf->pdf->SetDisplayMode('fullpage');
    $pdf->writeHTML($html);
    $pdf->output('Laporan_Barang.pdf');
} catch (Throwable $e) {
    error_log('PDF generation failed: ' . $e->getMessage());
    http_response_code(500);
    echo 'PDF gagal dibuat. Pastikan dependensi Composer dan ekstensi PHP sudah terpasang.';
}
