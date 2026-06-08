<?php
/**
 * Copy values for your XAMPP MySQL. SITE_BASE is the URL path to this site (no trailing slash).
 */
declare(strict_types=1);

define('ROOT_PATH', dirname(__DIR__));
define('SITE_BASE', '/boss_web_home/Boss_website'); // change if your folder name differs

define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'boss_web_home');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

define('ADMIN_SESSION_NAME', 'boss_admin_sess');
