<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'httponly' => true,
        'samesite' => 'Lax',
        'secure' => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
    ]);
    session_start();
}

const SFF_DATA_FILE    = __DIR__ . '/data/site-data.json';
const SFF_DEFAULT_FILE = __DIR__ . '/data/default-data.json';
const SFF_BACKUP_FILE  = __DIR__ . '/data/site-data.backup.json';
const SFF_CONFIG_FILE  = __DIR__ . '/data/admin-config.json';
const SFF_UPLOAD_DIR   = __DIR__ . '/uploads/';

function sff_get_admin_config(): array {
    if (!file_exists(SFF_CONFIG_FILE)) {
        $config = [
            'username' => 'admin',
            'password_hash' => password_hash('pipu123', PASSWORD_DEFAULT),
            'updated_at' => date('c'),
        ];
        if (!is_dir(dirname(SFF_CONFIG_FILE))) {
            mkdir(dirname(SFF_CONFIG_FILE), 0755, true);
        }
        file_put_contents(SFF_CONFIG_FILE, json_encode($config, JSON_PRETTY_PRINT), LOCK_EX);
        return $config;
    }
    $decoded = json_decode((string)file_get_contents(SFF_CONFIG_FILE), true);
    return is_array($decoded) ? $decoded : [];
}

function sff_is_logged_in(): bool {
    return !empty($_SESSION['sff_admin_logged_in']) && $_SESSION['sff_admin_logged_in'] === true;
}

function sff_csrf_token(): string {
    if (empty($_SESSION['sff_csrf_token'])) {
        $_SESSION['sff_csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['sff_csrf_token'];
}

function sff_verify_csrf(string $token): bool {
    if (empty($_SESSION['sff_csrf_token']) || $token === '') {
        return false;
    }
    return hash_equals($_SESSION['sff_csrf_token'], $token);
}

function sff_load_site_data(): array {
    $path = file_exists(SFF_DATA_FILE) ? SFF_DATA_FILE : SFF_DEFAULT_FILE;
    if (!file_exists($path)) {
        return [];
    }
    $decoded = json_decode((string)file_get_contents($path), true);
    return is_array($decoded) ? $decoded : [];
}

function sff_require_admin_page(): void {
    if (!sff_is_logged_in()) {
        header('Location: login.php');
        exit;
    }
}
