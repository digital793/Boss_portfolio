<?php
declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';
admin_require_login();

$newContacts = 0;
$totalContent = 0;
try {
    $newContacts = (int) db()->query("SELECT COUNT(*) FROM contact_submissions WHERE status = 'new'")->fetchColumn();
    $totalContent = (int) db()->query('SELECT COUNT(*) FROM cms_content')->fetchColumn();
} catch (Throwable $e) {
    // tables missing
}

$pageTitle = 'Dashboard';
$activeNav = 'dash';
require __DIR__ . '/inc/layout_start.php';
?>

<div class="admin-topbar">
  <h1>Dashboard</h1>
  <div style="display:flex;gap:0.75rem;">
    <a class="admin-btn" href="seo_dashboard.php">SEO Dashboard</a>
    <a class="admin-btn admin-btn-outline" href="../index.php" target="_blank" rel="noopener">View public site</a>
  </div>
</div>

<div class="admin-stats">
  <div class="admin-stat-card">
    <div class="num"><?= $newContacts ?></div>
    <div class="lbl">New contact messages</div>
  </div>
  <div class="admin-stat-card">
    <div class="num"><?= $totalContent ?></div>
    <div class="lbl">Content items (all modules)</div>
  </div>
</div>

<p style="margin-bottom:1.25rem;color:var(--text-mid);font-size:0.9rem;max-width:640px;">
  Manage each website section below. Uploads are stored under <code>Boss Website Assets/</code>. Run
  <a href="../database/install.php" target="_blank" rel="noopener"><code>database/install.php</code></a> once if the database is not set up.
</p>

<div class="admin-grid-modules">
  <?php
  $cards = [
    ['href' => 'manage_featured_initiatives.php', 'icon' => '🏛', 'title' => 'Featured Initiatives', 'desc' => 'Home page initiative cards with image and full story.'],
    ['href' => 'manage_in_the_news.php', 'icon' => '📰', 'title' => 'In the News', 'desc' => 'Media coverage on Home and About pages.'],
    ['href' => 'manage_speeches.php', 'icon' => '🎙', 'title' => 'Speeches', 'desc' => 'Parliament speeches for Home and Speeches page. Mark one as featured.'],
    ['href' => 'manage_press_release.php', 'icon' => '📄', 'title' => 'Press Release', 'desc' => 'Press list on the home page.'],
    ['href' => 'manage_sports_wing.php', 'icon' => '⚽', 'title' => 'Sports Wing', 'desc' => 'Slider on Home and cards on About.'],
    ['href' => 'manage_video_testimonials.php', 'icon' => '▶', 'title' => 'Video Testimonials', 'desc' => 'Home page testimonial carousel.'],
    ['href' => 'manage_recognized_work.php', 'icon' => '🏅', 'title' => 'Recognized for the Work', 'desc' => 'Awards and acknowledgements on About.'],
    ['href' => 'manage_beyond_parliament.php', 'icon' => '🌿', 'title' => 'Beyond the Parliament', 'desc' => 'Personal side — About page carousel.'],
    ['href' => 'manage_voices_trust.php', 'icon' => '💬', 'title' => 'Voices That Trust Him', 'desc' => 'Constituency voices on About.'],
    ['href' => 'manage_featured_projects.php', 'icon' => '🗺', 'title' => 'Featured Projects', 'desc' => 'Work as MP page — category, cost, year fields.'],
    ['href' => 'contact_submissions.php', 'icon' => '✉', 'title' => 'Contact Form', 'desc' => 'Read and update status of contact submissions.'],
    ['href' => 'site_settings.php', 'icon' => '⚙', 'title' => 'Global Site Settings', 'desc' => 'Upload favicon, webclip icons, and other site settings.'],
  ];
foreach ($cards as $c):
    ?>
  <a class="admin-module-card" href="<?= h($c['href']) ?>">
    <span class="icon"><?= h($c['icon']) ?></span>
    <h3><?= h($c['title']) ?></h3>
    <p><?= h($c['desc']) ?></p>
    <span class="go">Open →</span>
  </a>
  <?php endforeach; ?>
</div>

<?php require __DIR__ . '/inc/layout_end.php'; ?>
