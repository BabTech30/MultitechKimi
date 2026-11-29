<?php
/** Connexion au tableau de bord : session, mot de passe, protection des formulaires. */

function admin_session_start(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }
    $secure = str_starts_with(site_url(), 'https://');
    session_name('mt34_admin');
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/admin',
        'secure'   => $secure,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

function admin_exists(): bool
{
    return (int) db()->query('SELECT COUNT(*) FROM admins')->fetchColumn() > 0;
}

function admin_logged_in(): bool
{
    admin_session_start();
    return !empty($_SESSION['admin_id']);
}

function admin_require(): void
{
    if (!admin_exists()) {
        redirect('/admin/installation');
    }
    if (!admin_logged_in()) {
        redirect('/admin/connexion');
    }
}

function csrf_token(): string
{
    admin_session_start();
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(24));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">';
}

function csrf_check(): void
{
    admin_session_start();
    $sent = (string) ($_POST['_csrf'] ?? '');
    if ($sent === '' || empty($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], $sent)) {
        http_response_code(400);
        exit('Session expirée. Revenez en arrière, rechargez la page et recommencez.');
    }
}

function ip_hash(): string
{
    return substr(hash('sha256', app_secret() . '|login|' . client_ip()), 0, 32);
}

/** 5 essais au maximum par quart d'heure. */
function login_blocked(): bool
{
    db()->prepare('DELETE FROM login_attempts WHERE ts < ?')->execute([time() - 86400]);
    $stmt = db()->prepare('SELECT COUNT(*) FROM login_attempts WHERE ip_hash = ? AND ts > ?');
    $stmt->execute([ip_hash(), time() - 900]);
    return (int) $stmt->fetchColumn() >= 5;
}

function admin_login(string $username, string $password): bool
{
    $stmt = db()->prepare('SELECT id, pass_hash FROM admins WHERE username = ?');
    $stmt->execute([trim($username)]);
    $row = $stmt->fetch();
    // Vérification systématique pour ne pas révéler si l'identifiant existe.
    $hash = $row['pass_hash'] ?? '$2y$10$usesomesillystringforsalt.ibfj5vOe8VgpNwVPbmFiO0fV0ZZb0OW';
    if (!password_verify($password, $hash) || !$row) {
        db()->prepare('INSERT INTO login_attempts (ip_hash, ts) VALUES (?, ?)')->execute([ip_hash(), time()]);
        return false;
    }
    admin_session_start();
    session_regenerate_id(true);
    $_SESSION['admin_id'] = (int) $row['id'];
    $_SESSION['admin_name'] = trim($username);
    return true;
}

function admin_create(string $username, string $password): void
{
    db()->prepare('INSERT INTO admins (username, pass_hash, created_at) VALUES (?, ?, ?)')
        ->execute([trim($username), password_hash($password, PASSWORD_DEFAULT), time()]);
}

function admin_logout(): void
{
    admin_session_start();
    $_SESSION = [];
    session_destroy();
}
