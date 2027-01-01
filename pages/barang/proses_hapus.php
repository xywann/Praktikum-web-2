<?php
require_once 'koneksi.php';
require_once 'security.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || ($_POST['_method'] ?? '') !== 'DELETE') {
    http_response_code(405);
    exit('Method tidak diizinkan.');
}
verify_csrf_token();
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    header('Location: index.php?page=barang&pesan=id-invalid');
    exit;
}
$stmt = $pdo->prepare("DELETE FROM barang WHERE id = ?");
$stmt->execute([$id]);
header('Location: index.php?page=barang&pesan=dihapus');
exit;