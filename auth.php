<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';

const AUTH_COOKIE_NAME = 'tubes_auth';
const AUTH_COOKIE_TTL  = 7200; // 2 jam

function base64url_encode(string $data): string
{
    return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
}

function base64url_decode(string $data): string|false
{
    $pad = strlen($data) % 4;
    if ($pad > 0) {
        $data .= str_repeat('=', 4 - $pad);
    }
    return base64_decode(strtr($data, '-_', '+/'), true);
}

function get_session_secret(): string
{
    $secret = env_get('SESSION_SECRET', '');
    if ($secret === '') {
        throw new RuntimeException('SESSION_SECRET belum diatur di file .env.');
    }
    return $secret;
}

/**
 * Membuat stateless signed cookie (HMAC-SHA256).
 * Aman dipakai di belakang Load Balancer tanpa Sticky Session selama
 * SESSION_SECRET pada web-server-1 dan web-server-2 identik.
 */
function set_auth_cookie(array $user): void
{
    $payload = [
        'uid'       => (int)$user['id'],
        'username'  => (string)$user['username'],
        'full_name' => (string)$user['full_name'],
        'role'      => (string)$user['role'],
        'exp'       => time() + AUTH_COOKIE_TTL,
    ];

    $encodedPayload = base64url_encode(json_encode($payload, JSON_THROW_ON_ERROR));
    $signature = base64url_encode(hash_hmac('sha256', $encodedPayload, get_session_secret(), true));
    $token = $encodedPayload . '.' . $signature;

    setcookie(AUTH_COOKIE_NAME, $token, [
        'expires'  => $payload['exp'],
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
        'secure'   => false, // ALB menggunakan HTTP port 80
    ]);
}

function get_auth_user(): ?array
{
    $token = $_COOKIE[AUTH_COOKIE_NAME] ?? '';
    if (!is_string($token) || $token === '' || !str_contains($token, '.')) {
        return null;
    }

    [$encodedPayload, $encodedSig] = explode('.', $token, 2);
    if ($encodedPayload === '' || $encodedSig === '') {
        return null;
    }

    $expectedSig = base64url_encode(hash_hmac('sha256', $encodedPayload, get_session_secret(), true));
    if (!hash_equals($expectedSig, $encodedSig)) {
        return null;
    }

    $decoded = base64url_decode($encodedPayload);
    if ($decoded === false) {
        return null;
    }

    $data = json_decode($decoded, true);
    if (!is_array($data) || !isset($data['exp'], $data['username'])) {
        return null;
    }

    if ((int)$data['exp'] < time()) {
        return null;
    }

    return $data;
}

function require_auth(): array
{
    $user = get_auth_user();
    if ($user === null) {
        header('Location: index.php');
        exit;
    }
    return $user;
}

function clear_auth_cookie(): void
{
    setcookie(AUTH_COOKIE_NAME, '', [
        'expires'  => time() - 3600,
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
        'secure'   => false,
    ]);
    unset($_COOKIE[AUTH_COOKIE_NAME]);
}
