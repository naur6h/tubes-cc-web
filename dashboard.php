<?php
declare(strict_types=1);

require_once __DIR__ . '/auth.php';

header('Cache-Control: no-store, no-cache, must-revalidate');

$user = require_auth();
$server = get_server_info();
$members = [];
$dbError = '';

try {
    $pdo = get_db();
    $stmt = $pdo->query('SELECT id, nim, name, role_in_team, email FROM team_members ORDER BY id ASC');
    $members = $stmt->fetchAll();
} catch (Throwable $e) {
    $dbError = 'Gagal mengambil data anggota dari database server.';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard (Instance <?= e($server['instance_id']) ?>) – Komputasi Awan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="topbar">
        <div class="container topbar-inner">
            <div>
                <div class="brand">Portal Kelompok – Komputasi Awan</div>
                <div class="brand-sub">BBK3CAB3 | Kelas SI-48-01</div>
            </div>
            <div class="topbar-actions">
                <span class="user-badge">
                    <?= e($user['full_name']) ?> (<?= e($user['username']) ?>)
                </span>
                <a href="dashboard.php" class="btn btn-outline">Refresh</a>
                <a href="logout.php" class="btn btn-danger">Logout</a>
            </div>
        </div>
    </header>

    <main class="container main-content">
        <!-- Indikator Instance untuk Pembuktian Load Balancer -->
        <section class="instance-banner instance-<?= e($server['instance_id']) ?>">
            <div class="instance-number"><?= e($server['instance_id']) ?></div>
            <div class="instance-details">
                <div class="instance-label">Dilayani oleh Webserver Instance</div>
                <h2>web-server-<?= e($server['instance_id']) ?> (Instance <?= e($server['instance_id']) ?>)</h2>
                <div class="meta-row">
                    <span>Hostname: <strong><?= e($server['hostname']) ?></strong></span>
                    <span>Server IP: <strong><?= e($server['server_ip']) ?></strong></span>
                    <span>Waktu: <strong><?= e($server['timestamp']) ?></strong></span>
                </div>
            </div>
        </section>

        <!-- Data Anggota Kelompok dari Integrated Database -->
        <section class="card">
            <div class="card-header">
                <div>
                    <h3>Data Anggota Kelompok</h3>
                    <p class="card-sub">
                        Sumber data: <code><?= e($server['db_name']) ?>.team_members</code>
                        pada <code><?= e($server['db_host']) ?></code>
                    </p>
                </div>
                <span class="status-pill <?= $dbError === '' ? 'status-ok' : 'status-err' ?>">
                    <?= $dbError === '' ? 'Database Connected' : 'Database Error' ?>
                </span>
            </div>

            <?php if ($dbError !== ''): ?>
                <div class="alert alert-error"><?= e($dbError) ?></div>
            <?php else: ?>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>NIM</th>
                                <th>Nama Lengkap</th>
                                <th>Peran dalam Tim</th>
                                <th>Email</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($members as $idx => $m): ?>
                                <tr>
                                    <td><?= $idx + 1 ?></td>
                                    <td><code><?= e($m['nim']) ?></code></td>
                                    <td><strong><?= e($m['name']) ?></strong></td>
                                    <td><?= e($m['role_in_team']) ?></td>
                                    <td><?= e($m['email']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </section>
    </main>
</body>
</html>
