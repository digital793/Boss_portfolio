<?php
/**
 * Application & Database Configuration.
 *
 * Environment-specific overrides (such as Hostinger production DB credentials)
 * should be placed in `includes/config.local.php` (gitignored) so Git deployments
 * never overwrite live server credentials.
 */
declare(strict_types=1);

define('ROOT_PATH', str_replace('\\', '/', dirname(__DIR__)));

if (is_file(__DIR__ . '/config.local.php')) {
    require_once __DIR__ . '/config.local.php';
}

// Dynamically determine SITE_BASE relative to DOCUMENT_ROOT
if (!defined('SITE_BASE')) {
    $docRoot = str_replace('\\', '/', $_SERVER['DOCUMENT_ROOT'] ?? '');
    $realPath = ROOT_PATH;
    if ($docRoot !== '' && stripos($realPath, $docRoot) === 0) {
        $base = substr($realPath, strlen($docRoot));
        $base = '/' . ltrim($base, '/');
    } else {
        $base = '';
    }
    define('SITE_BASE', rtrim($base, '/'));
}

if (!defined('DB_HOST')) {
    define('DB_HOST', '127.0.0.1');
}
if (!defined('DB_NAME')) {
    define('DB_NAME', 'boss_web_home');
}
if (!defined('DB_USER')) {
    define('DB_USER', 'root');
}
if (!defined('DB_PASS')) {
    define('DB_PASS', '');
}
if (!defined('DB_CHARSET')) {
    define('DB_CHARSET', 'utf8mb4');
}

if (!defined('ADMIN_SESSION_NAME')) {
    define('ADMIN_SESSION_NAME', 'boss_admin_sess');
}