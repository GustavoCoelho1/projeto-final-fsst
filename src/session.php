<?php

declare(strict_types=1);

function startSession(): void
{
    $started = session_start([
        'use_strict_mode' => true,
        'use_only_cookies' => true,
        'cache_limiter' => '',
        'cookie_path' => '/',
        'cookie_httponly' => true,
        'cookie_secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'cookie_samesite' => 'Lax',
    ]);
    if (!$started) {
        throw new RuntimeException('Não foi possível iniciar a sessão.');
    }
}

function signIn(int $userId): void
{
    if (!session_regenerate_id(true)) {
        throw new RuntimeException('Falha ao iniciar a sessão autenticada.');
    }
    $_SESSION = ['user_id' => $userId];
}

function endSession(): void
{
    $_SESSION = [];
    $cookie = session_get_cookie_params();
    setcookie(session_name(), '', [
        'expires' => time() - 3600,
        'path' => $cookie['path'],
        'domain' => $cookie['domain'],
        'secure' => $cookie['secure'],
        'httponly' => $cookie['httponly'],
        'samesite' => $cookie['samesite'],
    ]);
    session_destroy();
}

function csrfToken(): string
{
    return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
}

function validCsrfToken(string $token): bool
{
    return isset($_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $token);
}
