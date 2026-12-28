<?php
declare(strict_types=1);

require_once __DIR__ . '/auth.php';

header('Cache-Control: no-store, no-cache, must-revalidate');

if (get_auth_user() !== null) {
    header('Location: dashboard.php');
    exit;
}

$server = get_server_info();
$error = '';
$notice = (isset($_GET['status']) && $_GET['status'] === 'logged_out')
    ? 'Anda telah keluar dari sistem.'
    : '';
$usernameInput = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usernameInput = trim((string)($_POST['username'] ?? ''));
    $passwordInput = (string)($_POST['password'] ?? '');

    if ($usernameInput === '' || $passwordInput === '') {
        $error = 'Username dan password wajib diisi.';
    } else {
        try {
            $pdo = get_db();
            $stmt = $pdo->prepare(
                'SELECT id, username, password_hash, full_name, role FROM users WHERE username = :username LIMIT 1'
            );
            $stmt->execute([':username' => $usernameInput]);
            $user = $stmt->fetch();

            if ($user && password_verify($passwordInput, $user['password_hash'])) {
                set_auth_cookie($user);
                header('Location: dashboard.php');
                exit;
            }

            $error = 'Username atau password tidak valid.';
        } catch (Throwable $e) {
            $error = 'Gagal terhubung ke database server. Pastikan db-server-1 aktif dan konfigurasi .env sudah benar.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login – Tugas Besar Komputasi Awan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="page-auth">
    <main class="auth-card">
        <div class="auth-header">
            <span class="pill-instance pill-<?= e($server['instance_id']) ?>">
                Instance <?= e($server['instance_id']) ?>
            </span>
            <h1>Portal Kelompok</h1>
            <p class="subtitle">Tugas Besar BBK3CAB3 – Komputasi Awan (SI-48-01)</p>
        </div>

        <?php if ($notice !== ''): ?>
            <div class="alert alert-info"><?= e($notice) ?></div>
        <?php endif; ?>

        <?php if ($error !== ''): ?>
            <div class="alert alert-error"><?= e($error) ?></div>
        <?php endif; ?>

        <form method="POST" action="index.php" class="auth-form" autocomplete="off">
            <div class="form-group">
                <label for="username">Username</label>
                <input
                    type="text"
                    id="username"
                    name="username"
                    value="<?= e($usernameInput) ?>"
                    placeholder="Masukkan username"
                    required
                    autofocus
                >
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Masukkan password"
                    required
                >
            </div>

            <button type="submit" class="btn btn-primary btn-block">Masuk</button>
        </form>

        <footer class="auth-footer">
            <span>Dilayani oleh <strong>web-server-<?= e($server['instance_id']) ?></strong></span>
            <span>Host: <?= e($server['hostname']) ?></span>
        </footer>
    </main>
</body>
</html>
