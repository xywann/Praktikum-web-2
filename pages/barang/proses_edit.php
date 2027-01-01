<?php
require_once 'koneksi.php';
require_once 'security.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || ($_POST['_method'] ?? '') !== 'PUT') {
    http_response_code(405);
    exit('Method tidak diizinkan.');
}
verify_csrf_token();
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$nama = trim($_POST['nama_barang'] ?? '');
$harga = filter_input(INPUT_POST, 'harga', FILTER_VALIDATE_INT);
$stok = filter_input(INPUT_POST, 'stok', FILTER_VALIDATE_INT);
$kategori = filter_input(INPUT_POST, 'kategori_id', FILTER_VALIDATE_INT);
if (!$id || $id < 1 || $nama === '' || mb_strlen($nama) > 150 || $harga === false || $harga === null || $harga < 0 || $stok === false || $stok === null || $stok < 0 || $kategori === false || $kategori === null || $kategori < 1) {
    header('Location: index.php?page=barang&pesan=data-invalid');
    exit;
}
$check = $pdo->prepare("SELECT COUNT(*) FROM kategori WHERE id = ?");
$check->execute([$kategori]);
if ((int)$check->fetchColumn() === 0) {
    header('Location: index.php?page=barang&pesan=data-invalid');
    exit;
}
$stmt = $pdo->prepare("UPDATE barang SET nama_barang = ?, harga = ?, stok = ?, kategori_id = ? WHERE id = ?");
$stmt->execute([$nama, $harga, $stok, $kategori, $id]);
header('Location: index.php?page=barang&pesan=diperbarui');
exit;