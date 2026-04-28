<?php
require_once __DIR__ . '/db.php';

function session_start_safe(): void {
    if (session_status() === PHP_SESSION_NONE) session_start();
}

function current_user(): ?array {
    session_start_safe();
    return $_SESSION['user'] ?? null;
}

function require_login(array $roles = []): array {
    $user = current_user();
    if (!$user) { header('Location: ' . APP_URL . '/login.php'); exit; }
    if ($roles && !in_array($user['role'], $roles, true)) {
        http_response_code(403); die('Kein Zugriff.');
    }
    return $user;
}

function is_admin(): bool {
    $u = current_user();
    return $u && $u['role'] === 'admin';
}

function login(string $email, string $pass): string {
    $db = db();
    $st = $db->prepare('SELECT * FROM ' . DB_PREFIX . 'users WHERE email = ? LIMIT 1');
    $st->bind_param('s', $email);
    $st->execute();
    $user = $st->get_result()->fetch_assoc();

    if (!$user) return 'Ungültige Zugangsdaten.';
    if (!$user['email_verified']) return 'Bitte bestätige zuerst deine E-Mail-Adresse.';
    if (!password_verify($pass, $user['password_hash'])) return 'Ungültige Zugangsdaten.';

    session_start_safe();
    session_regenerate_id(true);
    $_SESSION['user'] = [
        'id'    => $user['id'],
        'email' => $user['email'],
        'name'  => $user['name'],
        'role'  => $user['role'],
    ];
    return '';
}

function logout(): void {
    session_start_safe();
    session_destroy();
}

function csrf_token(): string {
    session_start_safe();
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(16));
    }
    return $_SESSION['csrf'];
}

function csrf_check(): void {
    if (($_POST['csrf'] ?? '') !== csrf_token()) {
        http_response_code(403); die('Ungültige Anfrage.');
    }
}
