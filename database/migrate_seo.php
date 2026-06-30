<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/bootstrap.php';

header('Content-Type: text/html; charset=utf-8');

$errors = [];
$done = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['run'])) {
    try {
        $pdo = db();
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Check if seo_global exists
        $checkSeoGlobal = $pdo->query("SHOW TABLES LIKE 'seo_global'")->rowCount() > 0;

        if (!$checkSeoGlobal) {
            $pdo->exec("
                CREATE TABLE `seo_global` (
                  `id` int(11) NOT NULL AUTO_INCREMENT,
                  `site_title` varchar(255) DEFAULT NULL,
                  `site_tagline` varchar(512) DEFAULT NULL,
                  `google_site_verification` varchar(255) DEFAULT NULL,
                  `bing_webmaster` varchar(255) DEFAULT NULL,
                  `yandex_webmaster` varchar(255) DEFAULT NULL,
                  `google_analytics_id` varchar(255) DEFAULT NULL,
                  `google_tag_manager` varchar(255) DEFAULT NULL,
                  `facebook_pixel` varchar(255) DEFAULT NULL,
                  `global_canonical_url` varchar(1024) DEFAULT NULL,
                  `social_image` varchar(1024) DEFAULT NULL,
                  `facebook_app_id` varchar(255) DEFAULT NULL,
                  `twitter_site` varchar(255) DEFAULT NULL,
                  `twitter_creator` varchar(255) DEFAULT NULL,
                  `site_keywords` text DEFAULT NULL,
                  `robots_txt` text DEFAULT NULL,
                  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
                  PRIMARY KEY (`id`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
            ");

            $pdo->prepare("INSERT INTO `seo_global` (`id`, `site_title`, `site_tagline`) VALUES (1, ?, ?)")
                ->execute(['Thiru. Dayanidhi Maran - MP', 'Member of Parliament, Central Chennai']);
        } else {
            // Add missing columns to seo_global
            $columnsGlobal = $pdo->query("SHOW COLUMNS FROM `seo_global`")->fetchAll(PDO::FETCH_COLUMN);
            $requiredGlobal = ['site_title', 'site_tagline', 'bing_webmaster', 'yandex_webmaster', 'google_analytics_id', 'google_tag_manager', 'facebook_pixel', 'social_image', 'facebook_app_id', 'twitter_site', 'twitter_creator', 'site_keywords', 'robots_txt'];
            foreach ($requiredGlobal as $col) {
                if (!in_array($col, $columnsGlobal)) {
                    $default = $col === 'site_title' ? "DEFAULT 'Thiru. Dayanidhi Maran - MP'" : ($col === 'site_tagline' ? "DEFAULT 'Member of Parliament, Central Chennai'" : "DEFAULT NULL");
                    $pdo->exec("ALTER TABLE `seo_global` ADD COLUMN `$col` " . (in_array($col, ['site_keywords', 'robots_txt']) ? "TEXT $default" : "VARCHAR(255) $default"));
                }
            }
        }

        // Check if seo_pages exists
        $checkSeoPages = $pdo->query("SHOW TABLES LIKE 'seo_pages'")->rowCount() > 0;

        if (!$checkSeoPages) {
            $pdo->exec("
                CREATE TABLE `seo_pages` (
                  `id` int(11) NOT NULL AUTO_INCREMENT,
                  `page_slug` varchar(120) NOT NULL,
                  `page_name` varchar(255) NOT NULL,
                  `title_tag` varchar(60) DEFAULT NULL,
                  `meta_description` varchar(160) DEFAULT NULL,
                  `meta_keywords` text DEFAULT NULL,
                  `robots` varchar(255) DEFAULT 'index, follow',
                  `sitemap_indexing` tinyint(1) NOT NULL DEFAULT 1,
                  `page_canonical_url` varchar(1024) DEFAULT NULL,
                  `og_title` varchar(60) DEFAULT NULL,
                  `og_description` varchar(160) DEFAULT NULL,
                  `og_image_url` varchar(1024) DEFAULT NULL,
                  `og_type` varchar(50) DEFAULT 'website',
                  `twitter_card` varchar(50) DEFAULT 'summary_large_image',
                  `twitter_title` varchar(60) DEFAULT NULL,
                  `twitter_description` varchar(160) DEFAULT NULL,
                  `twitter_image` varchar(1024) DEFAULT NULL,
                  `search_title` varchar(60) DEFAULT NULL,
                  `search_description` varchar(160) DEFAULT NULL,
                  `search_image_url` varchar(1024) DEFAULT NULL,
                  `jsonld_schema` text DEFAULT NULL,
                  `focus_keyphrase` varchar(255) DEFAULT NULL,
                  `secondary_keywords` text DEFAULT NULL,
                  `seo_score` int(11) DEFAULT 0,
                  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
                  PRIMARY KEY (`id`),
                  UNIQUE KEY `page_slug` (`page_slug`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
            ");

            $defaultPages = [
                ['slug' => 'index', 'name' => 'Home'],
                ['slug' => 'about-us', 'name' => 'About Us'],
                ['slug' => 'speeches', 'name' => 'Speeches'],
                ['slug' => 'portfolio', 'name' => 'Portfolio'],
                ['slug' => 'work-as-MP', 'name' => 'Work as MP'],
                ['slug' => 'press_kit', 'name' => 'Press Kit'],
                ['slug' => 'Contact-us', 'name' => 'Contact Us'],
            ];
            $st = $pdo->prepare("INSERT INTO `seo_pages` (`page_slug`, `page_name`) VALUES (?, ?)");
            foreach ($defaultPages as $page) {
                $st->execute([$page['slug'], $page['name']]);
            }
        } else {
            // Add missing columns to seo_pages
            $columnsPages = $pdo->query("SHOW COLUMNS FROM `seo_pages`")->fetchAll(PDO::FETCH_COLUMN);
            $requiredPages = [
                'meta_keywords' => 'TEXT DEFAULT NULL',
                'robots' => "VARCHAR(255) DEFAULT 'index, follow'",
                'og_type' => "VARCHAR(50) DEFAULT 'website'",
                'twitter_card' => "VARCHAR(50) DEFAULT 'summary_large_image'",
                'twitter_title' => 'VARCHAR(60) DEFAULT NULL',
                'twitter_description' => 'VARCHAR(160) DEFAULT NULL',
                'twitter_image' => 'VARCHAR(1024) DEFAULT NULL',
                'focus_keyphrase' => 'VARCHAR(255) DEFAULT NULL',
                'secondary_keywords' => 'TEXT DEFAULT NULL',
                'seo_score' => 'INT(11) DEFAULT 0'
            ];
            foreach ($requiredPages as $col => $def) {
                if (!in_array($col, $columnsPages)) {
                    $pdo->exec("ALTER TABLE `seo_pages` ADD COLUMN `$col` $def");
                }
            }
            // Insert any missing default pages
            $defaultPages = [
                ['slug' => 'index', 'name' => 'Home'],
                ['slug' => 'about-us', 'name' => 'About Us'],
                ['slug' => 'speeches', 'name' => 'Speeches'],
                ['slug' => 'portfolio', 'name' => 'Portfolio'],
                ['slug' => 'work-as-MP', 'name' => 'Work as MP'],
                ['slug' => 'press_kit', 'name' => 'Press Kit'],
                ['slug' => 'Contact-us', 'name' => 'Contact Us'],
            ];
            $st = $pdo->prepare("INSERT IGNORE INTO `seo_pages` (`page_slug`, `page_name`) VALUES (?, ?)");
            foreach ($defaultPages as $page) {
                $st->execute([$page['slug'], $page['name']]);
            }
        }

        $done = true;
    } catch (Throwable $e) {
        $errors[] = $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SEO Migration</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@400;500;600;700&family=Source+Serif+4:wght@600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../admin/assets/admin.css">
  <style>
    body {
      font-family: 'Public Sans', system-ui, sans-serif;
      background: var(--off-white);
      padding: 3rem 1.5rem;
      min-height: 100vh;
    }
    .card {
      max-width: 680px;
      margin: 0 auto;
      background: #fff;
      border: 1px solid var(--border);
      border-radius: var(--radius);
      padding: 2.25rem;
      box-shadow: 0 20px 48px rgba(13,27,46,0.08);
    }
    .card h1 {
      font-family: 'Source Serif 4', serif;
      color: var(--navy);
      font-size: 1.75rem;
      margin-bottom: 0.5rem;
    }
    .card p { font-size: 0.9rem; color: var(--text-mid); margin-bottom: 1.5rem; }
    .card .error { color: var(--danger); }
    .card .success { color: var(--ok); }
  </style>
</head>
<body>
  <div class="card">
    <h1>SEO Migration</h1>
    <p>Run this migration to install/update all PRO-level SEO database fields.</p>
    <?php if ($done): ?>
      <p class="success">✅ Migration completed successfully!</p>
      <a href="../admin/seo_dashboard.php" class="admin-btn admin-btn-primary" style="margin-top: 1rem;">Go to SEO Dashboard</a>
    <?php else: ?>
      <?php foreach ($errors as $e): ?>
        <p class="error">❌ <?php echo htmlspecialchars($e, ENT_QUOTES, 'UTF-8'); ?></p>
      <?php endforeach; ?>
      <form method="post" style="margin-top: 1rem;">
        <button type="submit" name="run" value="1" class="admin-btn admin-btn-primary">Run Migration</button>
      </form>
    <?php endif; ?>
  </div>
</body>
</html>