<?php
declare(strict_types=1);

date_default_timezone_set('Asia/Jakarta');

/**
 * Memuat file .env sederhana tanpa dependency eksternal (Composer).
 * Mencari .env di folder aplikasi atau 1 level di atasnya (/var/www/.env).
 */
function load_env(): array
{
    static $env = null;
    if ($env !== null) {
        return $env;
    }

    $env = [];
    $candidates = [
        __DIR__ . '/.env',
        dirname(__DIR__) . '/.env',
    ];

    $envPath = null;
    foreach ($candidates as $path) {
        if (is_file($path) && is_readable($path)) {
            $envPath = $path;
            break;
        }
    }

    if ($envPath === null) {
        return $env;
    }

    $lines = file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if ($lines === false) {
        return $env;
    }

    foreach ($lines as $line) {
        $trimmed = trim($line);
        if ($trimmed === '' || str_starts_with($trimmed, '#')) {
            continue;
        }

        $eqPos = strpos($trimmed, '=');
        if ($eqPos === false) {
            continue;
        }

        $key = trim(substr($trimmed, 0, $eqPos));
        $val = trim(substr($trimmed, $eqPos + 1));

        // Hapus komentar inline jika nilai tidak dibungkus tanda kutip
        if ($val !== '' && $val[0] !== '"' && $val[0] !== "'") {
            $hashPos = strpos($val, ' #');
            if ($hashPos !== false) {
                $val = trim(substr($val, 0, $hashPos));
            }
        }

        // Hapus tanda kutip pembungkus jika ada
        if (strlen($val) >= 2) {
            $first = $val[0];
            $last = $val[strlen($val) - 1];
            if (($first === '"' && $last === '"') || ($first === "'" && $last === "'")) {
                $val = substr($val, 1, -1);
            }
        }

        $env[$key] = $val;
    }

    return $env;
}

function env_get(string $key, string $default = ''): string
{
    $env = load_env();
    if (array_key_exists($key, $env) && $env[$key] !== '') {
        return $env[$key];
    }

    $sys = getenv($key);
    if ($sys !== false && $sys !== '') {
        return $sys;
    }

    return $default;
}

function get_instance_id(): string
{
    return env_get('INSTANCE_ID', '1');
}

function get_server_info(): array
{
    $hostname = gethostname() ?: 'unknown-host';
    $serverIp = $_SERVER['SERVER_ADDR'] ?? gethostbyname($hostname);
    return [
        'instance_id' => get_instance_id(),
        'hostname'    => $hostname,
        'server_ip'   => $serverIp,
        'db_host'     => env_get('DB_HOST', '127.0.0.1'),
        'db_name'     => env_get('DB_NAME', 'db_tubes_awan'),
        'timestamp'   => date('d M Y, H:i:s') . ' WIB',
    ];
}

function get_db(): PDO
{
    static $pdo = null;
    if ($pdo !== null) {
        return $pdo;
    }

    $host = env_get('DB_HOST', '127.0.0.1');
    $port = env_get('DB_PORT', '3306');
    $name = env_get('DB_NAME', 'db_tubes_awan');
    $user = env_get('DB_USER', 'app_user');
    $pass = env_get('DB_PASS', '');

    $dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4', $host, $port, $name);

    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
        PDO::ATTR_TIMEOUT            => 3,
    ]);

    return $pdo;
}

function e(?string $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
