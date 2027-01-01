<?php
require_once 'koneksi.php';
require_once 'security.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method tidak diizinkan.');
}
verify_csrf_token();
$nama = trim($_POST['nama_barang'] ?? '');
$harga = filter_input(INPUT_POST, 'harga', FILTER_VALIDATE_INT);
$stok = filter_input(INPUT_POST, 'stok', FILTER_VALIDATE_INT);
$kategori = filter_input(INPUT_POST, 'kategori_id', FILTER_VALIDATE_INT);
if ($nama === '' || mb_strlen($nama) > 150 || $harga === false || $harga === null || $harga < 0 || $stok === false || $stok === null || $stok < 0 || $kategori === false || $kategori === null || $kategori < 1) {
    header('Location: index.php?page=barangtambah&error=invalid');
    exit;
}
$check = $pdo->prepare("SELECT COUNT(*) FROM kategori WHERE id = ?");
$check->execute([$kategori]);
if ((int)$check->fetchColumn() === 0) {
    header('Location: index.php?page=barangtambah&error=invalid');
    exit;
}
$stmt = $pdo->prepare("INSERT INTO barang (nama_barang, harga, stok, kategori_id) VALUES (:nama, :harga, :stok, :kategori)");
$stmt->execute([':nama' => $nama, ':harga' => $harga, ':stok' => $stok, ':kategori' => $kategori]);
header('Location: index.php?page=barang&pesan=ditambahkan');
exit;