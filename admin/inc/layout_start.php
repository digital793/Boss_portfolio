<?php
declare(strict_types=1);
/** @var string $pageTitle */
/** @var string $activeNav */
if (!isset($pageTitle)) {
    $pageTitle = 'Admin';
}
if (!isset($activeNav)) {
    $activeNav = '';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= h($pageTitle) ?> — Admin</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,100..900;1,100..900&family=Source+Serif+4:ital,opsz,wght@0,8..144,200..900;1,8..144,200..900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/admin.css">
</head>
<body class="admin-body">
  <aside class="admin-sidebar">
    <div class="admin-flex-sidebar">
      <div class="admin-sidebar-brand">
        <div class="main">Site Admin</div>
        <div class="sub">Central Chennai MP Office</div>
      </div>
      <div class="admin-nav-section">Overview</div>
      <nav class="admin-nav">
        <a href="index.php" class="<?= $activeNav === 'dash' ? 'active' : '' ?>">Dashboard</a>
        <a href="seo_dashboard.php" class="<?= $activeNav === 'seo' ? 'active' : '' ?>">SEO Dashboard</a>
      </nav>
      <div class="admin-nav-section">Content</div>
      <nav class="admin-nav">
        <?php
        $links = [
            'manage_hero_banners.php' => ['key' => 'hero', 'label' => 'Hero Banners'],
            'manage_featured_initiatives.php' => ['key' => 'fi', 'label' => 'Featured Initiatives'],
            'manage_in_the_news.php' => ['key' => 'news', 'label' => 'In the News'],
            'manage_speeches.php' => ['key' => 'sp', 'label' => 'Speeches'],
            'manage_press_release.php' => ['key' => 'pr', 'label' => 'Press Release'],
            'manage_sports_wing.php' => ['key' => 'sw', 'label' => 'Sports Wing'],
            'manage_video_testimonials.php' => ['key' => 'vt', 'label' => 'Video Testimonials'],
            'manage_recognized_work.php' => ['key' => 'rw', 'label' => 'Recognized for Work'],
            'manage_beyond_parliament.php' => ['key' => 'bp', 'label' => 'Beyond Parliament'],
            'manage_voices_trust.php' => ['key' => 'vo', 'label' => 'Voices That Trust'],
            'manage_featured_projects.php' => ['key' => 'fp', 'label' => 'Featured Projects'],
            'manage_map_projects.php' => ['key' => 'mp', 'label' => 'Map Projects'],
            'manage_translations.php' => ['key' => 'tr', 'label' => 'Translation Overrides'],
        ];
        foreach ($links as $href => $meta):
            $isActive = ($activeNav === $meta['key']);
        ?>
        <a href="<?= h($href) ?>" class="<?= $isActive ? 'active' : '' ?>"><?= h($meta['label']) ?></a>
        <?php endforeach; ?>
      </nav>
      <div class="admin-nav-section">Inbox</div>
      <nav class="admin-nav">
        <a href="contact_submissions.php" class="<?= $activeNav === 'contact' ? 'active' : '' ?>">Contact submissions</a>
      </nav>
      <div class="admin-nav-section">System</div>
      <nav class="admin-nav">
        <a href="site_settings.php" class="<?= $activeNav === 'settings' ? 'active' : '' ?>">Site Settings</a>
      </nav>
      <div class="admin-sidebar-footer">
        <p>Signed in as <strong><?= h(admin_user() ?? '') ?></strong></p>
        <p style="margin-top:0.5rem"><a href="../index.php" target="_blank" rel="noopener">View site</a> · <a href="logout.php">Logout</a></p>
      </div>
    </div>
  </aside>
  <div class="admin-main">
