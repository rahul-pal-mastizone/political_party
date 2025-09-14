<?php

declare(strict_types=1);

require_once __DIR__ . '/db.php';

function session_boot(): void {
    $config = require __DIR__ . '/../config.php';
    if (session_status() === PHP_SESSION_NONE) {
        session_name($config['session_name']);
        session_start([
            'cookie_httponly' => true,
            'cookie_secure' => false,
            'cookie_samesite' => 'Lax',
        ]);
    }
}

function csrf_token(): string {
    session_boot();
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(16));
    }
    return $_SESSION['csrf'];
}

function csrf_validate(string $token): bool {
    session_boot();
    return isset($_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $token);
}

function current_user(): ?array {
    session_boot();
    if (!empty($_SESSION['user_id'])) {
        $stmt = db()->prepare('SELECT id, username, role FROM users WHERE id = ?');
        $stmt->execute([$_SESSION['user_id']]);
        $user = $stmt->fetch();
        return $user ?: null;
    }
    return null;
}

function require_admin(): void {
    $user = current_user();
    if (!$user) {
        header('Location: /admin/login.php');
        exit;
    }
}

function attempt_login(string $username, string $password): bool {
    $stmt = db()->prepare('SELECT id, password_hash FROM users WHERE username = ?');
    $stmt->execute([$username]);
    $user = $stmt->fetch();
    if ($user && password_verify($password, $user['password_hash'])) {
        session_boot();
        $_SESSION['user_id'] = (int)$user['id'];
        return true;
    }
    return false;
}

function logout(): void {
    session_boot();
    $_SESSION = [];
    session_destroy();
}

