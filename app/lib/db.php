<?php
/** Accès à la base de données (SQLite par défaut, MySQL possible) et création des tables. */

function db(): PDO
{
    static $pdo = null;
    if ($pdo !== null) {
        return $pdo;
    }
    $conf = cfg('db');
    if (($conf['driver'] ?? 'sqlite') === 'mysql') {
        $dsn = 'mysql:host=' . $conf['host'] . ';dbname=' . $conf['name'] . ';charset=utf8mb4';
        $pdo = new PDO($dsn, $conf['user'], $conf['password']);
    } else {
        $dir = dirname($conf['path']);
        if (!is_dir($dir)) {
            mkdir($dir, 0750, true);
        }
        $pdo = new PDO('sqlite:' . $conf['path']);
        $pdo->exec('PRAGMA journal_mode = WAL');
        $pdo->exec('PRAGMA busy_timeout = 3000');
    }
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    db_migrate($pdo, ($conf['driver'] ?? 'sqlite') === 'mysql');
    return $pdo;
}

function db_migrate(PDO $pdo, bool $mysql): void
{
    $version = 0;
    try {
        $version = (int) $pdo->query("SELECT v FROM settings WHERE k = 'schema_version'")->fetchColumn();
    } catch (Throwable $e) {
        // Première exécution : la table n'existe pas encore.
    }
    if ($version >= 1) {
        return;
    }
    $id = $mysql ? 'INT AUTO_INCREMENT PRIMARY KEY' : 'INTEGER PRIMARY KEY AUTOINCREMENT';
    $tail = $mysql ? ' ENGINE=InnoDB DEFAULT CHARSET=utf8mb4' : '';
    $tables = [
        "CREATE TABLE IF NOT EXISTS settings (k VARCHAR(64) PRIMARY KEY, v TEXT)$tail",
        "CREATE TABLE IF NOT EXISTS admins (id $id, username VARCHAR(80) NOT NULL UNIQUE, pass_hash VARCHAR(255) NOT NULL, created_at INT NOT NULL)$tail",
        "CREATE TABLE IF NOT EXISTS login_attempts (id $id, ip_hash VARCHAR(32) NOT NULL, ts INT NOT NULL)$tail",
        "CREATE TABLE IF NOT EXISTS pageviews (id $id, ts INT NOT NULL, day CHAR(10) NOT NULL, path VARCHAR(190) NOT NULL, source VARCHAR(40) NOT NULL, channel VARCHAR(20) NOT NULL, device VARCHAR(10) NOT NULL, visitor CHAR(16) NOT NULL, campaign VARCHAR(80) NOT NULL DEFAULT '')$tail",
        "CREATE TABLE IF NOT EXISTS events (id $id, ts INT NOT NULL, day CHAR(10) NOT NULL, type VARCHAR(20) NOT NULL, path VARCHAR(190) NOT NULL, visitor CHAR(16) NOT NULL)$tail",
        "CREATE TABLE IF NOT EXISTS leads (id $id, created_at INT NOT NULL, updated_at INT NOT NULL, name VARCHAR(120) NOT NULL, company VARCHAR(160) NOT NULL DEFAULT '', phone VARCHAR(30) NOT NULL, email VARCHAR(160) NOT NULL DEFAULT '', client_type VARCHAR(20) NOT NULL, service VARCHAR(40) NOT NULL DEFAULT '', urgency VARCHAR(20) NOT NULL DEFAULT '', city VARCHAR(80) NOT NULL DEFAULT '', lots VARCHAR(20) NOT NULL DEFAULT '', message TEXT, page VARCHAR(190) NOT NULL DEFAULT '', source VARCHAR(40) NOT NULL DEFAULT '', channel VARCHAR(20) NOT NULL DEFAULT '', status VARCHAR(20) NOT NULL DEFAULT 'nouveau', amount INT NOT NULL DEFAULT 0, notes TEXT)$tail",
        "CREATE TABLE IF NOT EXISTS gsc_cache (k VARCHAR(64) PRIMARY KEY, fetched_at INT NOT NULL, payload TEXT)$tail",
    ];
    foreach ($tables as $sql) {
        $pdo->exec($sql);
    }
    $indexes = [
        'CREATE INDEX idx_pv_day ON pageviews (day)',
        'CREATE INDEX idx_pv_visitor ON pageviews (visitor, day)',
        'CREATE INDEX idx_ev_day ON events (day)',
        'CREATE INDEX idx_leads_created ON leads (created_at)',
        'CREATE INDEX idx_login_ts ON login_attempts (ts)',
    ];
    foreach ($indexes as $sql) {
        try {
            $pdo->exec($sql);
        } catch (Throwable $e) {
            // L'index existe déjà.
        }
    }
    setting_set('schema_version', '1', $pdo);
}

function setting_get(string $key, ?string $default = null): ?string
{
    $stmt = db()->prepare('SELECT v FROM settings WHERE k = ?');
    $stmt->execute([$key]);
    $value = $stmt->fetchColumn();
    return $value === false ? $default : (string) $value;
}

function setting_set(string $key, string $value, ?PDO $pdo = null): void
{
    $pdo = $pdo ?: db();
    $pdo->prepare('DELETE FROM settings WHERE k = ?')->execute([$key]);
    $pdo->prepare('INSERT INTO settings (k, v) VALUES (?, ?)')->execute([$key, $value]);
}

/** Clé secrète propre à l'installation, créée au premier besoin. */
function app_secret(): string
{
    static $secret = null;
    if ($secret === null) {
        $secret = setting_get('app_secret');
        if (!$secret) {
            $secret = bin2hex(random_bytes(32));
            setting_set('app_secret', $secret);
        }
    }
    return $secret;
}
