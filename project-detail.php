<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/bootstrap.php';

$projectId = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$project = null;

if ($projectId > 0) {
    try {
        $st = db()->prepare('SELECT * FROM cms_content WHERE id = ? LIMIT 1');
        $st->execute([$projectId]);
        $project = $st->fetch();
    } catch (Throwable $e) {
        $project = null;
    }
}

if (!$project || !$project['is_active']) {
    header('Location: work-as-MP.php');
    exit;
}

$title = (string) ($project['title'] ?? 'Project Detail');
$tag = (string) ($project['tag'] ?? 'Project');
$cost = (string) ($project['subtitle'] ?? '');
$year = (string) ($project['year_label'] ?? '');
$body = (string) ($project['body'] ?? '');
$img = cms_media_img($project);
$gallery = json_decode((string) ($project['gallery_images'] ?? ''), true) ?: [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<?php seo_render_meta_tags('project_detail', $title . ' — Project Detail', (string) ($project['excerpt'] ?? '')); ?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fjalla+One&family=Instrument+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

  :root {
    --navy: #0d1b2e;
    --navy-mid: #152236;
    --cream: #f5f0e8;
    --off-white: #faf8f4;
    --gold: #C9902B;
    --gold-gradient: linear-gradient(to right, #C69214 0%, #E6C200 35%, #C78207 75%, #D0A208 100%);
    --gold-light: #e0b060;
    --gold-dark: #a07828;
    --text-dark: #1a1a2e;
    --text-mid: #3d3d50;
    --text-light: #6b6b80;
    --border: #e0d8cc;
    --font-display: 'Fjalla One', sans-serif;
    --font-body: 'Instrument Sans', sans-serif;
    --transition: 0.25s ease;
  }

  body {
    background-color: #ffffff;
    color: var(--text-dark);
    font-family: var(--font-body);
    line-height: 1.6;
    -webkit-font-smoothing: antialiased;
  }

  h1, h2, h3, .project-detail-title {
    font-family: var(--font-display);
    text-transform: uppercase;
  }

  .detail-hero {
    position: relative;
    width: 100%;
    height: auto;
    background: #000;
  }
  .detail-hero img {
    width: 100%;
    height: auto;
    display: block;
    opacity: 0.85;
  }
  .detail-hero-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(to bottom, rgba(0,0,0,0.05), rgba(0,0,0,0.4));
    pointer-events: none;
  }

  .detail-container {
    max-width: 800px;
    margin: 60px auto 100px;
    position: relative;
    z-index: 10;
    background: transparent;
    padding: 0 24px;
  }

  .detail-header {
    margin-bottom: 32px;
  }
  .detail-cat {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: #f7f4ed;
    color: var(--gold-dark);
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.06em;
    padding: 6px 14px;
    border-radius: 100px;
    text-transform: uppercase;
    margin-bottom: 16px;
  }
  .detail-cat-dot {
    width: 5px;
    height: 5px;
    border-radius: 50%;
    background-color: var(--gold);
  }
  .detail-title {
    font-family: var(--font-body);
    font-weight: 600;
    font-size: 22px;
    color: var(--navy);
    line-height: 1.35;
    margin-bottom: 0;
    letter-spacing: -0.01em;
    text-transform: none;
  }
  @media (max-width: 768px) {
    .detail-title {
      font-size: 18px;
    }
  }

  .detail-content {
    font-size: 16px;
    color: var(--text-mid);
    line-height: 1.75;
  }
  .detail-content p {
    margin-bottom: 24px;
  }

  .detail-gallery {
    margin-top: 60px;
    border-top: 1px solid #eee;
    padding-top: 40px;
  }
  .detail-gallery h3 {
    font-size: 20px;
    color: var(--navy);
    margin-bottom: 24px;
    letter-spacing: 0.05em;
  }
  .gallery-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 24px;
  }
  .gallery-grid-item {
    border-radius: 12px;
    overflow: hidden;
    height: 320px;
    border: 1px solid rgba(0,0,0,0.05);
    box-shadow: 0 4px 12px rgba(0,0,0,0.02);
  }
  .gallery-grid-item img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
  }
  .gallery-grid-item:hover img {
    transform: scale(1.02);
  }

  @media (max-width: 960px) {
    .detail-hero { height: 360px; }
    .detail-container { padding: 40px 30px; margin: -60px 20px 60px; }
    .detail-meta-grid { grid-template-columns: 1fr; gap: 16px; }
    .gallery-grid { grid-template-columns: 1fr; gap: 16px; }
    .gallery-grid-item { height: 240px; }
  }
</style>
</head>
<body>
<?php seo_render_gtm_noscript(); ?>
<?php seo_render_fb_pixel_noscript(); ?>

<?php $activePage = 'work'; require __DIR__ . '/includes/partials/header.php'; ?>

<!-- HERO BANNER -->
<div class="detail-hero">
  <?php if ($img): ?>
    <img src="<?= h($img) ?>" alt="<?= h($title) ?>">
  <?php else: ?>
    <div style="width:100%; height:100%; background:var(--navy-mid);"></div>
  <?php endif; ?>
  <div class="detail-hero-overlay"></div>
</div>

<!-- CONTAINER -->
<div class="detail-container">
  <div class="detail-header">
    <div class="detail-cat">
      <span class="detail-cat-dot"></span>
      <span><?= h($tag) ?></span>
    </div>
    <h1 class="detail-title"><?= h($title) ?></h1>
  </div>

  <div class="detail-content">
    <?php if ($body !== ''): ?>
      <?php
      $paragraphs = [];
      if (str_contains($body, '</p>')) {
          $parts = explode('</p>', $body);
          foreach ($parts as $p) {
              $p = trim($p);
              if ($p !== '') {
                  $paragraphs[] = $p . '</p>';
              }
          }
      } else {
          $parts = explode("\n", $body);
          foreach ($parts as $p) {
              $p = trim($p);
              if ($p !== '') {
                  $paragraphs[] = '<p>' . nl2br(h($p)) . '</p>';
              }
          }
      }

      $totalParas = count($paragraphs);
      $halfCount = (int) ceil($totalParas / 2);
      $firstPart = array_slice($paragraphs, 0, $halfCount);
      $secondPart = array_slice($paragraphs, $halfCount);

      // Output first part
      echo implode(PHP_EOL, $firstPart);
      ?>

      <!-- Middle Large Banner (First image of gallery if uploaded) -->
      <?php if (!empty($gallery)): ?>
        <div class="middle-banner" style="margin: 48px 0; width: 100%; height: 480px; overflow: hidden; border-radius: 12px; border: 1px solid rgba(0,0,0,0.05); box-shadow: 0 4px 20px rgba(0,0,0,0.02);">
          <img src="<?= h(asset_public_url($gallery[0])) ?>" style="width: 100%; height: 100%; object-fit: cover;" alt="Project Gallery Banner">
        </div>
      <?php endif; ?>

      <?php
      // Output second part
      if (!empty($secondPart)) {
          echo implode(PHP_EOL, $secondPart);
      }
      ?>

    <?php else: ?>
      <p>No project description available.</p>
    <?php endif; ?>
  </div>

  <!-- Bottom gallery grid (for remaining images, from index 1 onwards) -->
  <?php if (!empty($gallery) && count($gallery) > 1): ?>
    <div class="detail-gallery">
      <h3>Project Gallery</h3>
      <div class="gallery-grid">
        <?php foreach (array_slice($gallery, 1) as $imgUrl): ?>
          <div class="gallery-grid-item">
            <img src="<?= h(asset_public_url($imgUrl)) ?>" alt="Gallery Image">
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  <?php endif; ?>
</div>

<?php require __DIR__ . '/includes/partials/footer.php'; ?>
</body>
</html>
