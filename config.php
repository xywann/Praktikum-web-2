<?php
// Local configuration is intentionally not committed to GitHub.
$localConfig = __DIR__ . '/config.local.php';
$config = is_file($localConfig) ? require $localConfig : [];

if (!is_array($config)) {
    $config = [];
}

return [
    'db_host' => $config['db_host'] ?? (getenv('DB_HOST') ?: '127.0.0.1'),
    'db_name' => $config['db_name'] ?? (getenv('DB_NAME') ?: 'db_praktikum_php'),
    'db_user' => $config['db_user'] ?? (getenv('DB_USER') ?: 'root'),
    'db_pass' => $config['db_pass'] ?? (getenv('DB_PASS') !== false ? getenv('DB_PASS') : ''),
    'admin_email' => $config['admin_email'] ?? (getenv('ADMIN_EMAIL') ?: ''),
    'admin_password_hash' => $config['admin_password_hash'] ?? (getenv('ADMIN_PASSWORD_HASH') ?: ''),
];