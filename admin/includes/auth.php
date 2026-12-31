<?php
require_once __DIR__ . '/../../includes/config.php';
require_once __DIR__ . '/../../includes/db.php';

// The password set on the Change Password page is kept in the database.
// Until one is set, the hash in config.php is used.
function admin_password_hash(): string {
    $pdo = get_db();
    $pdo->exec("CREATE TABLE IF NOT EXISTS admin_settings (name TEXT PRIMARY KEY, value TEXT NOT NULL)");
    $hash = $pdo->query("SELECT value FROM admin_settings WHERE name = 'password_hash'")->fetchColumn();
    return $hash !== false ? $hash : ADMIN_PASSWORD_HASH;
}

function set_admin_password(string $password): void {
    admin_password_hash(); // makes sure the table exists
    get_db()->prepare("INSERT OR REPLACE INTO admin_settings (name, value) VALUES ('password_hash', :hash)")
        ->execute([':hash' => password_hash($password, PASSWORD_DEFAULT)]);
}

// A login is tied to the password it was made with, so changing the password
// logs out every other device.
function start_admin_session(): void {
    session_regenerate_id(true);
    $_SESSION['is_admin'] = true;
    $_SESSION['admin_key'] = hash('sha256', admin_password_hash());
}

function admin_logged_in(): bool {
    return !empty($_SESSION['is_admin'])
        && hash_equals(hash('sha256', admin_password_hash()), $_SESSION['admin_key'] ?? '');
}

function require_admin(): void {
    if (!admin_logged_in()) {
        header('Location: login');
        exit;
    }
}
