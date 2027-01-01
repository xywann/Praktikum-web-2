<?php
require_once __DIR__ . '/security.php';

if (!empty($_SESSION['logged_in'])) {
    header('Location: index.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf_token();
    $email = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
    $password = $_POST['password'] ?? '';
    $adminEmail = getenv('ADMIN_EMAIL') ?: '';
    $passwordHash = getenv('ADMIN_PASSWORD_HASH') ?: '';

    if (!$email || $password === '' || $adminEmail === '' || $passwordHash === '') {
        $error = 'Login belum dikonfigurasi atau data yang dimasukkan tidak valid.';
    } elseif (hash_equals(strtolower($adminEmail), strtolower($email)) && password_verify($password, $passwordHash)) {
        session_regenerate_id(true);
        $_SESSION['logged_in'] = true;
        $_SESSION['user_email'] = $email;
        header('Location: index.php');
        exit;
    } else {
        $error = 'Email atau password salah.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Login - Praktikum Web 2</title>
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
</head>
<body class="bg-gradient-primary">
    <div class="container">
        <div class="row justify-content-center mt-5">
            <div class="col-xl-5 col-lg-6 col-md-8 mt-5">
                <div class="card o-hidden border-0 shadow-lg my-5">
                    <div class="card-body p-0">
                        <div class="p-5">
                            <div class="text-center"><h1 class="h4 text-gray-900 mb-4">Selamat Datang!</h1></div>
                            <?php if ($error !== ''): ?>
                                <div class="alert alert-danger"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
                            <?php endif; ?>
                            <form class="user" action="login.php" method="POST">
                                <input type="hidden" name="_csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8'); ?>">
                                <div class="form-group">
                                    <input type="email" name="email" class="form-control form-control-user" placeholder="Masukkan Email..." autocomplete="username" required>
                                </div>
                                <div class="form-group">
                                    <input type="password" name="password" class="form-control form-control-user" placeholder="Password" autocomplete="current-password" required>
                                </div>
                                <button type="submit" class="btn btn-primary btn-user btn-block">Login</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>