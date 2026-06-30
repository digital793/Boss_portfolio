<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/bootstrap.php';

header('Content-Type: text/plain; charset=utf-8');

$global = seo_global_settings();
if (!empty($global['robots_txt'])) {
    echo $global['robots_txt'];
} else {
    // Default robots.txt
    echo "User-agent: *\n";
    echo "Disallow:\n";
}
