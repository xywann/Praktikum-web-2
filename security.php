<?php
// Session and CSRF helpers shared by the application.
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf_token(): void
{
    $token = $_POST['_csrf_token'] ?? '';
    if (!is_string($token) || empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
        http_response_code(403);
        exit('Permintaan tidak valid atau sesi telah berakhir. Silakan kembali dan coba lagi.');
    }
}

function redirect_barang(string $message): void
{
    header('Location: index.php?page=barang&pesan=' . rawurlencode($message));
    exit;
}
