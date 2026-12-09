<?php
/**
 * Environment-specific configuration override template.
 *
 * Copy this file to `includes/config.local.php` on your production server
 * (e.g., Hostinger) and fill in your live database credentials.
 * `includes/config.local.php` is gitignored and will not be overwritten by Git deploys.
 */
declare(strict_types=1);

define('DB_HOST', 'localhost');
define('DB_NAME', 'your_database_name');
define('DB_USER', 'your_database_user');
define('DB_PASS', 'your_database_password');
define('DB_CHARSET', 'utf8mb4');

// Optional: uncomment to force SITE_BASE if deploying behind a reverse proxy or symlink
// define('SITE_BASE', '');
