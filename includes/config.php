<?php
/**
 * Copy values for your XAMPP MySQL. SITE_BASE is the URL path to this site (no trailing slash).
 */
declare(strict_types=1);

define('ROOT_PATH', str_replace('\\', '/', dirname(__DIR__)));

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

define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'boss_web_home');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

define('ADMIN_SESSION_NAME', 'boss_admin_sess');