<?php
declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';
admin_require_login();

if (!isset($MODULE) || !isset($MODULE_TITLE)) {
    http_response_code(500);
    exit('Module not configured');
}

$modules = cms_modules();
if (!isset($modules[$MODULE])) {
    http_response_code(500);
    exit('Invalid module');
}

/**
 * @return ?string relative path under site root
 */
function admin_process_upload(string $moduleKey, string $fieldName = 'image_file'): ?string
{
    if (empty($_FILES[$fieldName]['name']) || (int) ($_FILES[$fieldName]['error'] ?? 0) !== UPLOAD_ERR_OK) {
        return null;
    }
    $allowedExt = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'mp4'];
    $ext = strtolower(pathinfo($_FILES[$fieldName]['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowedExt, true)) {
        throw new RuntimeException('Allowed: jpg, png, gif, webp, mp4');
    }
    $safeMod = preg_replace('/[^a-z0-9_-]/i', '', $moduleKey) ?: 'misc';
    // Exclusive repository: Boss Website Assets
    $dir = ROOT_PATH . '/Boss Website Assets/' . $safeMod;
    if (!is_dir($dir) && !mkdir($dir, 0755, true) && !is_dir($dir)) {
        throw new RuntimeException('Could not create upload directory');
    }
    $basename = bin2hex(random_bytes(8)) . '.' . $ext;
    $target = $dir . DIRECTORY_SEPARATOR . $basename;
    if (!move_uploaded_file($_FILES[$fieldName]['tmp_name'], $target)) {
        throw new RuntimeException('Could not move uploaded file');
    }
    return 'Boss Website Assets/' . $safeMod . '/' . $basename;
}

$flashOk = '';
if (isset($_GET['saved'])) {
    $flashOk = 'Saved successfully.';
} elseif (isset($_GET['deleted'])) {
    $flashOk = 'Item deleted.';
} elseif (isset($_GET['map_toggled'])) {
    $flashOk = $_GET['map_toggled'] === '1' ? 'Constituency Map section enabled on public site.' : 'Constituency Map section hidden on public site.';
}
$flashErr = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['toggle_map'])) {
    $currentStatus = cms_setting_get('enable_map', '0');
    $newStatus = $currentStatus === '1' ? '0' : '1';
    cms_setting_set('enable_map', $newStatus);
    header('Location: ' . basename($_SERVER['PHP_SELF']) . '?map_toggled=' . $newStatus);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $delId = (int) $_POST['delete_id'];
    if ($delId > 0) {
        try {
            $st = db()->prepare('DELETE FROM cms_content WHERE id = ? AND module = ?');
            $st->execute([$delId, $MODULE]);
            header('Location: ' . basename($_SERVER['PHP_SELF']) . '?deleted=1');
            exit;
        } catch (Throwable $e) {
            $flashErr = 'Delete failed.';
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['duplicate_id'])) {
    $dupId = (int) $_POST['duplicate_id'];
    if ($dupId > 0) {
        try {
            $st = db()->prepare('SELECT * FROM cms_content WHERE id = ? AND module = ? LIMIT 1');
            $st->execute([$dupId, $MODULE]);
            $row = $st->fetch();
            if ($row) {
                unset($row['id']);
                $row['title'] .= ' (Copy)';
                $row['is_active'] = 1; // Set to Active so it represents on the page immediately
                
                $cols = array_keys($row);
                $placeholders = array_fill(0, count($cols), '?');
                $sql = 'INSERT INTO cms_content (' . implode(',', $cols) . ') VALUES (' . implode(',', $placeholders) . ')';
                
                $st = db()->prepare($sql);
                $st->execute(array_values($row));
                header('Location: ' . basename($_SERVER['PHP_SELF']) . '?saved=1');
                exit;
            }
        } catch (Throwable $e) {
            $flashErr = 'Duplicate failed.';
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_item'])) {
    $id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
    $title = trim((string) ($_POST['title'] ?? ''));
    $subtitle = trim((string) ($_POST['subtitle'] ?? ''));
    $excerpt = trim((string) ($_POST['excerpt'] ?? ''));
    $body = trim((string) ($_POST['body'] ?? ''));
    $mediaType = (string) ($_POST['media_type'] ?? 'image');
    if (!in_array($mediaType, ['none', 'image', 'video'], true)) {
        $mediaType = 'image';
    }
    $videoUrl = trim((string) ($_POST['video_url'] ?? ''));
    $tag = trim((string) ($_POST['tag'] ?? ''));
    $linkUrl = trim((string) ($_POST['link_url'] ?? ''));
    $yearLabel = trim((string) ($_POST['year_label'] ?? ''));
    $publishedOn = trim((string) ($_POST['published_on'] ?? ''));
    $publishedOn = $publishedOn === '' ? null : $publishedOn;
    $isFeatured = !empty($_POST['is_featured']) ? 1 : 0;
    $isActive = !empty($_POST['is_active']) ? 1 : 0;
    $sortOrder = (int) ($_POST['sort_order'] ?? 0);
    $imagePath = trim((string) ($_POST['existing_image_path'] ?? ''));
    $mobileImagePath = trim((string) ($_POST['existing_mobile_image_path'] ?? ''));

    // Map fields
    $mapConstituency = trim((string) ($_POST['map_constituency'] ?? ''));
    $mapPeriod = trim((string) ($_POST['map_period'] ?? ''));
    $mapPinX = isset($_POST['map_pin_x']) && $_POST['map_pin_x'] !== '' ? (float) $_POST['map_pin_x'] : null;
    $mapPinY = isset($_POST['map_pin_y']) && $_POST['map_pin_y'] !== '' ? (float) $_POST['map_pin_y'] : null;
    $investmentLabel = trim((string) ($_POST['investment_label'] ?? ''));
    $beneficiariesLabel = trim((string) ($_POST['beneficiaries_label'] ?? ''));

    // Gallery images processing
    $galleryImages = [];
    if (isset($_POST['existing_gallery_images'])) {
        $galleryImages = json_decode((string) $_POST['existing_gallery_images'], true) ?: [];
    }
    // Handle deleted gallery images
    if (isset($_POST['delete_gallery_image'])) {
        $delImg = (string) $_POST['delete_gallery_image'];
        $galleryImages = array_values(array_filter($galleryImages, function($img) use ($delImg) {
            return $img !== $delImg;
        }));
    }
    // Handle new uploads in multiple files input
    if (!empty($_FILES['gallery_files']['name'][0])) {
        $filesCount = count($_FILES['gallery_files']['name']);
        for ($i = 0; $i < $filesCount; $i++) {
            if ((int) ($_FILES['gallery_files']['error'][$i] ?? 0) === UPLOAD_ERR_OK) {
                $_FILES['single_gallery_file'] = [
                    'name' => $_FILES['gallery_files']['name'][$i],
                    'type' => $_FILES['gallery_files']['type'][$i],
                    'tmp_name' => $_FILES['gallery_files']['tmp_name'][$i],
                    'error' => $_FILES['gallery_files']['error'][$i],
                    'size' => $_FILES['gallery_files']['size'][$i]
                ];
                try {
                    $uploadedPath = admin_process_upload($MODULE, 'single_gallery_file');
                    if ($uploadedPath !== null) {
                        $galleryImages[] = $uploadedPath;
                    }
                } catch (RuntimeException $e) {
                    $flashErr = $e->getMessage();
                }
            }
        }
    }
    $galleryImagesJson = json_encode($galleryImages);

    try {
        $newPath = admin_process_upload($MODULE, 'image_file');
        if ($newPath !== null) {
            $imagePath = $newPath;
        }
        $newMobilePath = admin_process_upload($MODULE, 'mobile_image_file');
        if ($newMobilePath !== null) {
            $mobileImagePath = $newMobilePath;
        }
    } catch (RuntimeException $e) {
        $flashErr = $e->getMessage();
    }

    if ($flashErr === '') {
        try {
            if ($id > 0) {
                $st = db()->prepare(
                    'UPDATE cms_content SET title=?, subtitle=?, excerpt=?, body=?, media_type=?, image_path=?, mobile_image_path=?, video_url=?,
                     tag=?, link_url=?, year_label=?, published_on=?, is_featured=?, sort_order=?, is_active=?,
                     map_constituency=?, map_period=?, map_pin_x=?, map_pin_y=?, investment_label=?, beneficiaries_label=?, gallery_images=?
                     WHERE id=? AND module=?'
                );
                $st->execute([
                    $title, $subtitle, $excerpt, $body, $mediaType,
                    $imagePath === '' ? null : $imagePath,
                    $mobileImagePath === '' ? null : $mobileImagePath,
                    $videoUrl === '' ? null : $videoUrl,
                    $tag === '' ? null : $tag,
                    $linkUrl === '' ? null : $linkUrl,
                    $yearLabel === '' ? null : $yearLabel,
                    $publishedOn,
                    $isFeatured, $sortOrder, $isActive,
                    $mapConstituency === '' ? null : $mapConstituency,
                    $mapPeriod === '' ? null : $mapPeriod,
                    $mapPinX, $mapPinY,
                    $investmentLabel === '' ? null : $investmentLabel,
                    $beneficiariesLabel === '' ? null : $beneficiariesLabel,
                    $galleryImagesJson === '' ? null : $galleryImagesJson,
                    $id, $MODULE,
                ]);
            } else {
                $st = db()->prepare(
                    'INSERT INTO cms_content (module, title, subtitle, excerpt, body, media_type, image_path, mobile_image_path, video_url,
                     tag, link_url, year_label, published_on, is_featured, sort_order, is_active,
                     map_constituency, map_period, map_pin_x, map_pin_y, investment_label, beneficiaries_label, gallery_images)
                     VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)'
                );
                $st->execute([
                    $MODULE, $title, $subtitle, $excerpt, $body, $mediaType,
                    $imagePath === '' ? null : $imagePath,
                    $mobileImagePath === '' ? null : $mobileImagePath,
                    $videoUrl === '' ? null : $videoUrl,
                    $tag === '' ? null : $tag,
                    $linkUrl === '' ? null : $linkUrl,
                    $yearLabel === '' ? null : $yearLabel,
                    $publishedOn,
                    $isFeatured, $sortOrder, $isActive,
                    $mapConstituency === '' ? null : $mapConstituency,
                    $mapPeriod === '' ? null : $mapPeriod,
                    $mapPinX, $mapPinY,
                    $investmentLabel === '' ? null : $investmentLabel,
                    $beneficiariesLabel === '' ? null : $beneficiariesLabel,
                    $galleryImagesJson === '' ? null : $galleryImagesJson,
                ]);
            }
            header('Location: ' . basename($_SERVER['PHP_SELF']) . '?saved=1');
            exit;
        } catch (Throwable $e) {
            $flashErr = 'Save failed. Check database connection.';
        }
    }
}

$editRow = null;
if (isset($_GET['edit'])) {
    $eid = (int) $_GET['edit'];
    if ($eid > 0) {
        $editRow = cms_one($MODULE, $eid);
    }
}
$isNew = isset($_GET['new']);

$pageTitle = $MODULE_TITLE;
$activeNavMap = [
    'hero_banners' => 'hero',
    'featured_initiatives' => 'fi',
    'in_the_news' => 'news',
    'speeches' => 'sp',
    'press_release' => 'pr',
    'sports_wing' => 'sw',
    'video_testimonials' => 'vt',
    'recognized_work' => 'rw',
    'beyond_parliament' => 'bp',
    'voices_trust' => 'vo',
    'featured_projects' => 'fp',
];
$activeNav = $activeNavMap[$MODULE] ?? '';

// Field visibility configuration
$moduleFields = [
    'in_the_news' => [
        'title' => 'Headline',
        'subtitle' => 'Publication Source (The Hindu, NDTV, etc.)',
        'link_url' => 'Article URL',
        'published_on' => 'Date of Publication',
        'body' => 'Full Content (Optional)',
        'sort_order' => true,
        'is_active' => true,
    ],
    'featured_initiatives' => [
        'title' => 'Initiative Title',
        'tag' => 'Category (e.g. Infrastructure)',
        'subtitle' => 'Cost (e.g. ₹ 780 CR)',
        'year_label' => 'Year completed (e.g. 2024–25)',
        'excerpt' => 'Short Description',
        'body' => 'Full Content (Custom Card Text)',
        'image_file' => 'Initiative Image',
        'gallery_images' => true,
        'map_constituency' => 'Map Constituency',
        'map_period' => 'Map Period',
        'map_pin_x' => 'Pin X Coordinate',
        'map_pin_y' => 'Pin Y Coordinate',
        'investment_label' => 'Investment (Label)',
        'beneficiaries_label' => 'Beneficiaries (Label)',
        'sort_order' => true,
        'is_active' => true,
    ],
    'hero_banners' => [
        'title' => 'Slide Name (Internal)',
        'image_file' => 'Desktop Banner',
        'mobile_image_file' => 'Mobile Banner',
        'media_type' => true,
        'video_url' => 'Background Video URL',
        'sort_order' => true,
        'is_active' => true,
    ],
    'press_release' => [
        'title' => 'Title',
        'subtitle' => 'Source / Publication',
        'body' => 'Full Content',
        'link_url' => 'Article Link',
        'published_on' => 'Date',
        'sort_order' => true,
        'is_active' => true,
    ],
    'video_testimonials' => [
        'title' => 'Person Name',
        'subtitle' => 'Location / Designation',
        'excerpt' => 'Short Quote / Description',
        'body' => 'Full Content',
        'video_url' => 'YouTube URL',
        'image_file' => 'Thumbnail Image',
        'sort_order' => true,
        'is_active' => true,
    ],
    'speeches' => [
        'title' => 'Speech Title',
        'tag' => 'Tag (e.g. Parliament)',
        'excerpt' => 'Short Summary',
        'body' => 'Full Content',
        'image_file' => 'Thumbnail',
        'link_url' => 'Link',
        'published_on' => 'Date',
        'sort_order' => true,
        'is_active' => true,
    ],
    'sports_wing' => [
        'title' => 'Card Title',
        'excerpt' => 'Short Desc',
        'body' => 'Full Content',
        'image_file' => 'Image',
        'sort_order' => true,
        'is_active' => true,
    ],
    'recognized_work' => [
        'title' => 'Title',
        'subtitle' => 'Issuer',
        'excerpt' => 'Short Summary',
        'body' => 'Full Content',
        'image_file' => 'Image',
        'year_label' => 'Year',
        'sort_order' => true,
        'is_active' => true,
    ],
    'beyond_parliament' => [
        'title' => 'Title',
        'tag' => 'Tag',
        'excerpt' => 'Short Desc',
        'body' => 'Full Content',
        'image_file' => 'Image',
        'sort_order' => true,
        'is_active' => true,
    ],
    'voices_trust' => [
        'title' => 'Name',
        'subtitle' => 'Location',
        'excerpt' => 'Short Description (Quote)',
        'body' => 'Full Content',
        'image_file' => 'Image',
        'sort_order' => true,
        'is_active' => true,
    ],
    'featured_projects' => [
        'title' => 'Project Name',
        'tag' => 'Category',
        'subtitle' => 'Cost (e.g. ₹ 780 CR)',
        'year_label' => 'Year completed (e.g. 2024–25)',
        'excerpt' => 'Short Description',
        'body' => 'Full Content (Custom Card Text)',
        'image_file' => 'Primary Banner Image',
        'gallery_images' => true,
        'map_constituency' => 'Map Constituency',
        'map_period' => 'Map Period',
        'map_pin_x' => 'Pin X Coordinate',
        'map_pin_y' => 'Pin Y Coordinate',
        'investment_label' => 'Investment (Label)',
        'beneficiaries_label' => 'Beneficiaries (Label)',
        'sort_order' => true,
        'is_active' => true,
    ],
    'map_projects' => [
        'title' => 'Project Name',
        'tag' => 'Category',
        'subtitle' => 'Cost (e.g. ₹ 780 CR)',
        'year_label' => 'Year completed (e.g. 2024–25)',
        'excerpt' => 'Short Description',
        'body' => 'Full Content (Custom Card Text)',
        'image_file' => 'Primary Banner Image',
        'gallery_images' => true,
        'map_constituency' => 'Map Constituency',
        'map_period' => 'Map Period',
        'map_pin_x' => 'Pin X Coordinate',
        'map_pin_y' => 'Pin Y Coordinate',
        'investment_label' => 'Investment (Label)',
        'beneficiaries_label' => 'Beneficiaries (Label)',
        'sort_order' => true,
        'is_active' => true,
    ],
    'default' => [
        'title' => 'Title',
        'subtitle' => 'Subtitle',
        'tag' => 'Tag',
        'excerpt' => 'Short text',
        'body' => 'Full content',
        'media_type' => true,
        'image_file' => 'Image',
        'video_url' => 'Video URL',
        'link_url' => 'Link URL',
        'year_label' => 'Year',
        'published_on' => 'Date',
        'is_featured' => true,
        'sort_order' => true,
        'is_active' => true,
    ]
];

$fields = $moduleFields[$MODULE] ?? $moduleFields['default'];
$hasTabs = count($fields) > 5;

require __DIR__ . '/inc/layout_start.php';
?>

<div class="admin-topbar">
  <h1><?= h($MODULE_TITLE) ?></h1>
  <div class="admin-topbar-actions">
    <?php if ($MODULE === 'map_projects' && !$isNew && !$editRow): ?>
      <?php $mapEnabled = cms_setting_get('enable_map', '0') === '1'; ?>
      <form method="post" style="display:inline-block; margin-right:1rem;">
        <input type="hidden" name="toggle_map" value="1">
        <button type="submit" class="admin-btn <?= $mapEnabled ? 'admin-btn-danger' : 'admin-btn-outline' ?>">
          <?= $mapEnabled ? 'Disable Map Section' : 'Enable Map Section' ?>
        </button>
      </form>
    <?php endif; ?>
    <?php if (!$isNew && !$editRow): ?>
      <a class="admin-btn admin-btn-primary" href="?new=1">+ New entry</a>
    <?php else: ?>
      <a class="admin-btn admin-btn-outline" href="<?= h(basename($_SERVER['PHP_SELF'])) ?>">← Back to list</a>
    <?php endif; ?>
  </div>
</div>

<?php if ($flashOk !== ''): ?><div class="admin-alert admin-alert-success"><?= h($flashOk) ?></div><?php endif; ?>
<?php if ($flashErr !== ''): ?><div class="admin-alert admin-alert-error"><?= h($flashErr) ?></div><?php endif; ?>

<?php if ($isNew || $editRow): ?>
  <?php
    $r = $editRow ?? [];
  ?>
  <div class="admin-form-panel">
    <form method="post" enctype="multipart/form-data" class="admin-form">
      <input type="hidden" name="save_item" value="1">
      <?php if (!empty($r['id'])): ?>
        <input type="hidden" name="id" value="<?= (int) $r['id'] ?>">
        <input type="hidden" name="existing_image_path" value="<?= h((string) ($r['image_path'] ?? '')) ?>">
        <input type="hidden" name="existing_mobile_image_path" value="<?= h((string) ($r['mobile_image_path'] ?? '')) ?>">
      <?php endif; ?>

      <?php if ($hasTabs): ?>
      <div class="admin-tabs" role="tablist">
        <button type="button" class="active" data-tab="main">Content</button>
        <button type="button" data-tab="media">Media &amp; links</button>
        <?php if (in_array($MODULE, ['map_projects', 'featured_projects', 'featured_initiatives'], true)): ?>
        <button type="button" data-tab="map">Map Settings</button>
        <?php endif; ?>
        <button type="button" data-tab="pub">Publishing</button>
      </div>
      <?php endif; ?>

      <div data-panel="main">
        <?php if (isset($fields['title'])): ?>
        <label><?= h($fields['title']) ?></label>
        <input type="text" name="title" value="<?= h((string) ($r['title'] ?? '')) ?>" required>
        <?php endif; ?>

        <?php if (isset($fields['subtitle']) || isset($fields['tag'])): ?>
        <div class="admin-form-row">
          <?php if (isset($fields['subtitle'])): ?>
          <div>
            <label><?= h($fields['subtitle']) ?> (e.g. cost line, outlet name)</label>
            <input type="text" name="subtitle" value="<?= h((string) ($r['subtitle'] ?? '')) ?>" placeholder="₹ 780 CR · The Hindu">
          </div>
          <?php endif; ?>
          <?php if (isset($fields['tag'])): ?>
          <div>
            <label><?= h($fields['tag']) ?> / category badge</label>
            <input type="text" name="tag" value="<?= h((string) ($r['tag'] ?? '')) ?>" placeholder="Infrastructure · Parliament">
          </div>
          <?php endif; ?>
        </div>
        <?php endif; ?>

        <?php if (isset($fields['excerpt'])): ?>
        <label><?= h($fields['excerpt']) ?> (card / list preview)</label>
        <textarea name="excerpt" rows="4"><?= h((string) ($r['excerpt'] ?? '')) ?></textarea>
        <?php endif; ?>

        <?php if (isset($fields['body'])): ?>
        <label><?= h($fields['body']) ?> (detail page, modals — HTML allowed)</label>
        <textarea name="body" class="admin-body-lg"><?= h((string) ($r['body'] ?? '')) ?></textarea>
        <?php endif; ?>

        <?php if (!$hasTabs): ?>
          <?php /* Inline media fields for simplified modules like hero_banners */ ?>
          <?php if (isset($fields['image_file'])): ?>
            <label style="margin-top:1rem"><?= h($fields['image_file']) ?> (Desktop)</label>
            <input type="file" name="image_file" accept="image/jpeg,image/png,image/gif,image/webp">
            <?php if (!empty($r['image_path'])): ?>
              <p style="margin-top:0.5rem;font-size:0.8rem;color:var(--text-mid);">Current: <a href="<?= h(asset_public_url($r['image_path'])) ?>" target="_blank" rel="noopener"><?= h($r['image_path']) ?></a></p>
              <p style="margin-top:0.25rem"><img src="<?= h(asset_public_url($r['image_path'])) ?>" alt="" style="max-width:240px;border-radius:8px;border:1px solid var(--border)"></p>
            <?php endif; ?>
          <?php endif; ?>

          <?php if (isset($fields['mobile_image_file'])): ?>
            <label style="margin-top:1rem"><?= h($fields['mobile_image_file']) ?> (Mobile)</label>
            <input type="file" name="mobile_image_file" accept="image/jpeg,image/png,image/gif,image/webp">
            <?php if (!empty($r['mobile_image_path'])): ?>
              <p style="margin-top:0.5rem;font-size:0.8rem;color:var(--text-mid);">Current: <a href="<?= h(asset_public_url($r['mobile_image_path'])) ?>" target="_blank" rel="noopener"><?= h($r['mobile_image_path']) ?></a></p>
              <p style="margin-top:0.25rem"><img src="<?= h(asset_public_url($r['mobile_image_path'])) ?>" alt="" style="max-width:240px;border-radius:8px;border:1px solid var(--border)"></p>
            <?php endif; ?>
          <?php endif; ?>

          <div class="admin-form-row" style="margin-top:1.5rem">
            <?php if (isset($fields['sort_order'])): ?>
            <div>
              <label>Sort order (lower first)</label>
              <input type="number" name="sort_order" value="<?= (int) ($r['sort_order'] ?? 0) ?>">
            </div>
            <?php endif; ?>
            <div style="padding-top:1.6rem;display:flex;flex-direction:column;gap:0.5rem;">
              <?php if (isset($fields['is_active'])): ?>
              <label style="display:flex;align-items:center;gap:0.5rem;text-transform:none;font-size:0.88rem;">
                <input type="checkbox" name="is_active" value="1" <?= ($r['is_active'] ?? 1) ? 'checked' : '' ?>> Active on website
              </label>
              <?php endif; ?>
            </div>
          </div>
        <?php endif; ?>
      </div>

      <?php if ($hasTabs): ?>
      <div data-panel="media" hidden>
        <?php if (isset($fields['media_type'])): ?>
        <label>Media type</label>
        <select name="media_type" id="media_type">
          <?php
            $mt = (string) ($r['media_type'] ?? 'image');
          foreach (['image' => 'Image / thumbnail', 'video' => 'Video (use URL below)', 'none' => 'No media'] as $k => $lab):
              ?>
          <option value="<?= h($k) ?>" <?= $mt === $k ? 'selected' : '' ?>><?= h($lab) ?></option>
          <?php endforeach; ?>
        </select>
        <?php endif; ?>

        <?php if (isset($fields['image_file'])): ?>
        <label><?= h($fields['image_file']) ?> (Desktop)</label>
        <input type="file" name="image_file" accept="image/jpeg,image/png,image/gif,image/webp,video/mp4">
        <?php if (!empty($r['image_path'])): ?>
          <p style="margin-top:0.5rem;font-size:0.8rem;color:var(--text-mid);">Current Desktop: <a href="<?= h(asset_public_url($r['image_path'])) ?>" target="_blank" rel="noopener"><?= h($r['image_path']) ?></a></p>
          <p style="margin-top:0.25rem"><img src="<?= h(asset_public_url($r['image_path'])) ?>" alt="" style="max-width:240px;border-radius:8px;border:1px solid var(--border)"></p>
        <?php endif; ?>
        <?php endif; ?>

        <?php if (isset($fields['gallery_images'])): ?>
        <label style="margin-top:1.5rem">Project Gallery Images (Upload multiple)</label>
        <input type="file" name="gallery_files[]" multiple accept="image/jpeg,image/png,image/gif,image/webp">
        
        <?php
          $gallery = json_decode((string) ($r['gallery_images'] ?? ''), true) ?: [];
        ?>
        <input type="hidden" name="existing_gallery_images" id="existing_gallery_images" value="<?= h(json_encode($gallery)) ?>">
        
        <?php if (!empty($gallery)): ?>
          <div class="gallery-preview-container" style="display:flex; flex-wrap:wrap; gap:10px; margin-top:10px;">
            <?php foreach ($gallery as $imgUrl): ?>
              <div class="gallery-item" style="position:relative; width:100px; height:75px; border:1px solid #ccc; border-radius:4px; overflow:hidden;">
                <img src="<?= h(asset_public_url($imgUrl)) ?>" style="width:100%; height:100%; object-fit:cover;">
                <button type="button" class="btn-delete-gallery-img" data-img="<?= h($imgUrl) ?>" style="position:absolute; top:2px; right:2px; background:rgba(255,0,0,0.8); color:white; border:none; border-radius:50%; width:20px; height:20px; font-size:12px; cursor:pointer; display:flex; align-items:center; justify-content:center;">×</button>
              </div>
            <?php endforeach; ?>
          </div>
          <script>
            document.querySelectorAll('.btn-delete-gallery-img').forEach(btn => {
              btn.addEventListener('click', function(e) {
                e.preventDefault();
                const img = this.getAttribute('data-img');
                if (confirm('Remove this gallery image?')) {
                  const input = document.getElementById('existing_gallery_images');
                  let current = JSON.parse(input.value || '[]');
                  current = current.filter(x => x !== img);
                  input.value = JSON.stringify(current);
                  
                  const form = this.closest('form');
                  const hiddenDel = document.createElement('input');
                  hiddenDel.type = 'hidden';
                  hiddenDel.name = 'delete_gallery_image';
                  hiddenDel.value = img;
                  form.appendChild(hiddenDel);
                  
                  this.closest('.gallery-item').remove();
                }
              });
            });
          </script>
        <?php endif; ?>
        <?php endif; ?>

        <?php if (isset($fields['mobile_image_file'])): ?>
        <label style="margin-top:1.5rem"><?= h($fields['mobile_image_file']) ?> (Mobile)</label>
        <input type="file" name="mobile_image_file" accept="image/jpeg,image/png,image/gif,image/webp">
        <?php if (!empty($r['mobile_image_path'])): ?>
          <p style="margin-top:0.5rem;font-size:0.8rem;color:var(--text-mid);">Current Mobile: <a href="<?= h(asset_public_url($r['mobile_image_path'])) ?>" target="_blank" rel="noopener"><?= h($r['mobile_image_path']) ?></a></p>
          <p style="margin-top:0.25rem"><img src="<?= h(asset_public_url($r['mobile_image_path'])) ?>" alt="" style="max-width:240px;border-radius:8px;border:1px solid var(--border)"></p>
        <?php endif; ?>
        <?php endif; ?>

        <?php if (isset($fields['video_url'])): ?>
        <label><?= h($fields['video_url']) ?> (YouTube or direct file)</label>
        <input type="url" name="video_url" value="<?= h((string) ($r['video_url'] ?? '')) ?>" placeholder="https://www.youtube.com/watch?v=...">
        <?php endif; ?>

        <?php if (isset($fields['link_url'])): ?>
        <label>External link (Read more)</label>
        <input type="url" name="link_url" value="<?= h((string) ($r['link_url'] ?? '')) ?>">
        <?php endif; ?>
      </div>

      <?php if (in_array($MODULE, ['map_projects', 'featured_projects', 'featured_initiatives'], true)): ?>
      <div data-panel="map" hidden>
        <div class="admin-form-row">
          <div>
            <label>Map Constituency</label>
            <select name="map_constituency">
              <option value="">-- Select --</option>
              <?php
                $consts = [
                    'annanagar' => 'Anna Nagar',
                    'villivakkam' => 'Villivakkam',
                    'egmore' => 'Egmore (SC)',
                    'thousandlights' => 'Thousand Lights',
                    'ct' => 'Chepauk-Triplicane',
                    'harbour' => 'Harbour'
                ];
                foreach ($consts as $k => $v):
              ?>
              <option value="<?= h($k) ?>" <?= ($r['map_constituency'] ?? '') === $k ? 'selected' : '' ?>><?= h($v) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div>
            <label>Map Period</label>
            <select name="map_period">
              <option value="">-- Select --</option>
              <?php
                $periods = [
                    '2024-present' => '18th Lok Sabha · 2024 - Present',
                    '2019-2024' => '17th Lok Sabha · 2019 - 2024',
                    '2014-2019' => '16th Lok Sabha · 2014 - 2019',
                    '1999-2014' => '14th & 15th Lok Sabha · 1999 - 2014'
                ];
                foreach ($periods as $k => $v):
              ?>
              <option value="<?= h($k) ?>" <?= ($r['map_period'] ?? '') === $k ? 'selected' : '' ?>><?= h($v) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>

        <div class="admin-form-row">
          <div>
            <label>Pin X Coordinate (0-739)</label>
            <input type="number" step="0.1" name="map_pin_x" id="map_pin_x" value="<?= h((string) ($r['map_pin_x'] ?? '')) ?>" placeholder="e.g. 160">
          </div>
          <div>
            <label>Pin Y Coordinate (0-566)</label>
            <input type="number" step="0.1" name="map_pin_y" id="map_pin_y" value="<?= h((string) ($r['map_pin_y'] ?? '')) ?>" placeholder="e.g. 238">
          </div>
        </div>

        <div id="picker-container" style="position:relative; margin-top:1.5rem; background:#f5f5f5; border:1px solid #ddd; border-radius:8px; overflow:hidden; cursor:crosshair; user-select:none;">
          <div style="padding:10px; background:#eee; border-bottom:1px solid #ddd; display:flex; justify-content:space-between; align-items:center;">
            <span style="font-size:0.8rem; font-weight:600; color:#444;">Visual Pin Picker</span>
            <span style="font-size:0.7rem; color:#666;">Click on the map to set coordinates</span>
          </div>
          <div style="position:relative; width:100%; height:0; padding-bottom:76.6%;"> <!-- 566/739 = 0.766 -->
            <svg id="adminMapPicker" viewBox="0 0 739 566" style="position:absolute; top:0; left:0; width:100%; height:100%;">
              <!-- Reusing map paths from frontend -->
              <style>
                .picker-path { fill:#e0e0e0; stroke:#fff; stroke-width:1; transition:fill 0.2s; }
                .picker-path:hover { fill:#d0d0d0; }
                .picker-path.active { fill:#C9902B; fill-opacity:0.3; }
                .picker-pin { pointer-events:none; }
              </style>
              <!-- ANNA NAGAR -->
              <path class="picker-path" data-const="annanagar" d="M210 153C214.2 156.2 219.9 156.7 224.7 158.8C243.9 167.2 255.7 188.6 275 195.5C278 196.6 290.5 198.5 291.5 200C293.8 203.4 287.3 225.5 286.9 231.5C286.2 241.1 288.3 251.5 290 261C305.2 259.8 320.5 254.9 335.5 253C350.5 251.1 348.5 252.6 354.5 252C367.9 250.7 380.6 247.6 394.4 249C395.2 253.8 400.1 266.9 397.1 270.7C394.1 274.5 393.2 272 392.5 273.1C391 275.4 393.7 279 390 281.6C386.3 284.2 374.9 280.7 376 289.2C375.7 289.6 373.3 288.3 372.4 288.3C365.9 288.4 343.7 303.7 340.1 301.1L338.5 296.2L296.5 294.2L291.5 292.2L287 310.2L278 308.7L272.9 327.1C261.8 327.3 250.9 325 240 324.2V319.2L228.1 318.2C226.3 331.7 226.3 341 211.5 345.1C206.6 346.5 202.4 345.4 198.1 347.2H176.1C174.4 345.6 172.1 346.2 170.1 344.7C168.1 343.2 166.2 338 164.4 337.4C162.6 336.8 160.6 337.6 158.8 337C155.2 335.8 150.6 332.4 146.2 332.1L145.1 299.8L152 272.3L129.1 267.2L130 251.3L121 252.3L120 246.3V199.3L145.5 201.4L146.1 198.4L153 198.1L153.2 195.4C157.2 195.2 157.6 195 158.6 191.3C160.8 183.3 159.8 174.4 160.1 166.3C165.7 166.6 172 168.1 177.7 167.4C179.6 167.2 179 165.5 179.8 165.3C183.1 164.5 188.2 166 191.4 165.3C194.6 164.6 191.7 163.5 193.5 163.2C196.2 162.9 198.9 163.6 201.5 164.1L206.1 153.3H210.1L210 153Z"/>
              <!-- VILLIVAKKAM -->
              <path class="picker-path" data-const="villivakkam" d="M137.2 66.3V80.3L172.2 84.2C173.6 66.2 182 74.7 192.6 77.4C203.2 80.1 203.1 79.1 208.2 80.3L210.2 67.3C211.8 65.9 244.7 80.3 249.9 82C255.1 83.7 266.9 84.9 271.5 86.4C276.1 87.9 272.8 88.7 273.3 89C276.2 90.8 279 86.8 276.2 96.6C276.5 97.4 277 97.7 277.8 98C285.1 100.3 297.2 99 305.1 100.2C304.6 109.5 305.7 119.4 305.1 128.7C304.5 138 303.5 137.8 301.8 141.9C300.1 146 298.6 144.2 300.2 148.2L331.8 153.1C333 154.8 327.6 173.3 327.2 177.7C326.6 185.6 328 196.8 335.6 201.2C343.2 205.6 344 202.6 347.2 207.1V210.1C342.7 210.7 336.4 216.5 332.6 217.1C328.8 217.7 315.6 215.9 312.9 214.9C310.2 213.9 308 211.8 305.2 210.6C302.4 209.4 296 208.3 295.2 207.6C293.7 206.5 294.5 203.7 293.7 202.1C292.4 199.6 281.3 198.4 277.7 197.1C258.8 190.6 248.5 172.2 231.9 162.9C215.3 153.6 207.7 152.6 206.2 154.1C204.7 167.8 202 163 193.6 164C185.2 165 186.5 166.3 183.7 166.6C179.2 167.1 179.1 168 177.7 168.2C172.2 169 166.5 166.9 161.1 167.5C158.2 169.6 162.8 188.7 157.6 195.1C156.4 196.6 154.7 195.1 154.1 195.5L153 198.9C152.2 199.6 148.4 198.6 146.8 199C145.2 199.4 146.5 201.6 142.7 202.1C138.9 202.6 121.2 199 120.1 200L121.1 247H112.1L99.0996 243.5C97.9996 242.8 97.9996 241.7 98.0996 240.5C98.3996 236.7 107.2 222.8 109.1 217.5C112.8 207 114.3 194.6 118.1 184L88.0996 182V174C89.9996 173.3 90.0996 171.6 90.5996 170C99.3996 142.5 104.1 111.7 112.1 83.8C112.8 82 129.1 73.2 132 70.5C134.9 67.8 134.4 68.4 134 66H137L137.2 66.3Z"/>
              <!-- EGMORE -->
              <path class="picker-path" data-const="egmore" d="M441.9 174.1C443 176.1 444.1 175.4 445.7 175.4C455.3 175.7 468.6 178.2 478.5 180C481.1 180.5 482.4 182.1 485.4 182.2C493.4 182.4 496.9 173.6 504.8 175.3C504.8 177.8 508.4 180.4 508.7 181.8C509 183.2 507.1 188.2 507 190.7C506.3 203.5 509.6 219.8 513 232.2V237.2L491.9 239.6C484.2 253.4 500.7 250.4 505.8 259.8C510.9 269.2 510.3 273.1 510.7 275.9C511.1 278.7 512 283.2 508 283.1C507.2 279.6 508 275.9 504.7 273.9C501.4 271.9 475.9 264.9 471.2 264.4C457.4 262.8 473.7 279.6 473.7 282.5C473.7 285.4 473 284.3 472.8 285C465.1 283.9 467.1 286.3 463.5 289.2C459.9 292.1 460.5 289.9 460.2 290.3C458.6 292.2 459.2 306.8 459 310.1C450.8 310.6 433.3 315.3 436 326.4C438.7 337.5 438.1 327.1 438.1 327.6C438.3 331.5 427.7 339.5 424 341.1H419C413.6 338.1 409.3 331.8 409 325.5C408.9 323.1 410.1 321.2 409.8 318.9C409.2 315.2 396.8 300.9 393.5 298.1C390.2 295.3 376.6 288.7 376.1 287.5C375.6 286.3 375.6 285.1 376.6 285L390.8 281.8L392.2 273.2L397.9 270.9C399.8 267.8 394.9 252.8 394.1 248.5C381.1 246 368.9 249.8 356.5 251.1C344.1 252.4 343.1 251.3 336.5 252.1C321.5 253.9 306.6 258.5 291.5 260.1L289.5 259.1L287 249.1V224.1L292.5 206.3C299.6 206.3 305.8 212.2 311.8 213.8C317.8 215.4 329.7 216.4 332.8 215.3C335.9 214.2 342.8 208.5 345.8 208.2C348.8 207.9 348.8 211.5 351.6 212C359.2 213.4 373 211.6 381.6 212C390.2 212.4 391.3 214.1 395.6 214.1C402.2 214.1 408.8 210.4 415.1 209L412.1 199L417.1 197.4L415.1 187H423.1L424.1 174H442.1L441.9 174.1Z"/>
              <!-- THOUSAND LIGHTS -->
              <path class="picker-path" data-const="thousandlights" d="M377.227 288C382.027 291 388.327 293.6 392.727 297C396.227 299.7 405.327 309.4 407.627 313C411.927 319.7 407.327 327.5 413.127 335.5C422.327 347.9 434.327 336 440.527 327.3C445.527 326.5 449.727 334.6 451.727 334.9C453.727 335.2 453.827 333.4 454.827 333.1C458.627 332 464.127 342.2 466.027 344.9V353.9L424.127 361C422.927 365.6 423.327 369.4 425.227 373.8L456.427 377.1L458.027 378.6C459.127 386 453.027 387.9 450.727 392.1C448.427 396.3 449.327 398.3 448.027 401.4C445.427 407.6 439.527 413.5 437.427 418.8C435.327 424.1 436.327 429 434.627 434C432.927 439 426.827 449.3 424.527 452.9C417.327 464 407.127 473.6 399.927 484.8L363.227 479.9L361.627 472C349.227 484.4 330.627 488.1 316.827 497.2C303.027 506.3 310.027 503.6 306.527 505.9C303.027 508.2 295.627 510.4 291.227 514.1H284.227L278.227 469.1C289.027 469.9 301.127 473.7 311.727 474.1C322.327 474.5 321.227 469.7 327.027 467.9L328.127 452C333.027 453.4 333.527 448.1 334.227 444.1L350.227 445.5C352.627 444.4 353.527 436.6 353.027 434.1L345.127 432.6L344.027 426.1C340.827 425.2 337.027 425.4 334.127 423.5C331.227 421.6 328.427 413.9 325.427 412.2C322.427 410.5 307.827 408.2 303.327 407.3C294.227 405.6 284.927 404.6 275.827 403.1L274.327 404.7L272.527 413.1L227.627 401.1L226.127 405C225.127 405.7 216.027 402.5 213.827 403C211.627 403.5 212.927 405.4 211.527 405.9C210.127 406.4 207.127 405.9 205.127 406C205.427 401 204.727 395.9 205.127 391C205.527 386.1 208.327 376.9 209.027 370.4C209.727 363.9 209.127 345.8 210.127 345C214.127 346.4 214.227 343.1 215.127 342.6C216.827 341.8 218.727 341.8 220.427 340.9C227.327 337 228.127 324.1 229.027 317L238.927 319.1V324L273.927 327L277.927 308L287.927 310L290.927 292L297.427 294L337.327 294.9L339.027 300.9C342.027 303.4 365.627 289.7 369.927 288H376.927H377.227Z"/>
              <!-- CHEPAUK-TRIPLICANE -->
              <path class="picker-path" data-const="ct" d="M469.2 263.3C477.5 267.4 487.6 268.1 496.2 270.8C504.8 273.5 503.6 273.8 506.8 282.2C510 290.6 509.6 285.4 510 287C512.1 295.4 493.3 296.6 499.7 306.2C501.6 309 506 309.6 506.2 313.2H497.2C496.9 314.7 497.8 318.2 497 319.1C495.6 320.7 488.9 319.5 491.2 326.2L483.2 325.2V331.1C483.3 331.1 487.1 332.8 487.1 332.8V340.2C487.2 340.2 493.2 340.2 493.2 340.2V344.2L529.3 342.6C532.5 344.8 527 355.6 530.2 357.7L560.3 362.6L565.3 377.1V385.1C563.1 385.9 562.6 387.4 562.1 389.5C560.4 396.4 562.2 405.8 561.4 412.7C561.1 415.3 558.9 417.2 559.3 420.1L516.3 413.5V408.2C511.2 408.9 505.7 404.1 506.3 412.2L470.3 409.2C469.5 410 473.3 422.9 474.1 424.9C475.7 428.9 480 432.3 480.9 436.1C481.8 439.9 481.9 449 480.2 450C475.4 451.2 470.5 448.3 465.9 448.3C461.3 448.3 451.4 450.3 446.1 451.5C440.8 452.7 440.3 452.4 438.3 454.2H425.3C423.9 447.5 431.5 441.1 433.6 435C435.4 430 434.6 425.6 435.8 421.2C437 416.7 442.9 410.8 445.1 406.5C447.3 402.2 447.8 397.1 449.5 393.9C452.1 389 458.5 385.8 457.5 377.9C457.3 376.8 454.7 376.5 453.8 376.4C446.6 375 431.4 375.6 425.9 373.3C420.4 371 423.7 371.2 422.4 369.3V365.3C423.6 363.8 422.6 362.9 424.9 362.2C437.6 358.3 451.1 357 464.3 356.2C466.6 348.4 465.9 344.4 460.9 338.3C455.9 332.2 456.1 333.1 455.4 332.8C453.3 331.8 451.8 334.5 450.1 334.2C448.4 333.9 445.7 329.4 444 328.3C439.3 325.5 433.1 328.6 437.4 318.7C439.4 313.9 454.3 309.5 459.5 310.3L459.7 290.4C463.2 290.7 465.1 285.8 465.7 285.5C467.2 284.6 476.2 286.6 474 280.4C471.8 274.2 464 271.1 466.5 263.3H469.5H469.2Z"/>
              <!-- HARBOUR -->
              <path class="picker-path" data-const="harbour" d="M505 175C508.4 177.3 510.1 179.9 510 181C510.4 182.1 511.4 184.2 508 191C507.3 203.8 510.6 220.1 514 232.5V237.5L524 236.5L534 237.5L539 231.5L541 230.5C544.1 228.1 547.4 227.4 551 228.5C554.6 229.6 558 230.5 561 229.5C564 228.5 565.3 226.2 569 226.5C572.7 226.8 584.1 230.3 588 229.5C591.9 228.7 598.6 222.1 602 221.5C605.4 220.9 610.1 222.8 614 221.5L621 217.5V194.5C620 193.5 617.9 193.4 617 192.5C614 189.5 613.9 187.6 612 184.5C610.1 181.4 606.3 177.6 605 174.5C603.7 171.4 602.8 171.4 601 168.5C599.2 165.6 597.2 155.1 596 152.5C594.8 149.9 594.3 148.9 593 146.5L592 143.5C590.8 141 588.6 137.9 587 135.5C585.4 133.1 584.1 133.1 582 130.5C579.9 127.9 577.2 121.1 576 118.5C574.8 115.9 574.6 114.9 573 112.5C571.4 110.1 568.2 104.9 567 102.5C565.8 100.1 565.3 99.1 564 96.5C562.7 93.9 559.7 89.1 558 86.5C556.3 83.9 555.8 82.9 554 80.5C552.2 78.1 549.4 72.1 548 69.5L547 66.5L462 55.5V67.5L443 68.5L444 80.5L425 81.5V93.5L416 94.5V106.5L424 107.5V120.5L416 121.5V133.5L424 134.5V146.5L416 147.5V159.5L424 160.5V173.5H442L505 175Z"/>
              
              <g id="activePin" class="picker-pin" style="display:none;">
                <path d="M0 0C-4.4 -7.6 -8 -14 -8 -18C-8 -22.4 -4.4 -26 0 -26C4.4 -26 8 -22.4 8 -18C8 -14 4.4 -7.6 0 0Z" fill="#C9902B" />
                <circle cx="0" cy="-18" r="3" fill="white" />
              </g>
            </svg>
          </div>
          <div style="padding:8px 12px; background:#fff; font-size:0.7rem; color:#888; border-top:1px solid #ddd; display:flex; gap:15px;">
            <span>X: <strong id="coord-x">0</strong></span>
            <span>Y: <strong id="coord-y">0</strong></span>
            <span id="detected-const" style="margin-left:auto;">Area: <strong>None</strong></span>
          </div>
        </div>

        <script>
          (function() {
            const svg = document.getElementById('adminMapPicker');
            const inputX = document.getElementById('map_pin_x');
            const inputY = document.getElementById('map_pin_y');
            const displayX = document.getElementById('coord-x');
            const displayY = document.getElementById('coord-y');
            const displayConst = document.getElementById('detected-const').querySelector('strong');
            const activePin = document.getElementById('activePin');
            const constSelect = document.getElementsByName('map_constituency')[0];

            function updatePin(x, y) {
              if (x && y) {
                activePin.setAttribute('transform', `translate(${x}, ${y})`);
                activePin.style.display = 'block';
                displayX.textContent = x;
                displayY.textContent = y;
              }
            }

            // Initial position
            updatePin(inputX.value, inputY.value);

            svg.addEventListener('click', function(e) {
              const pt = svg.createSVGPoint();
              pt.x = e.clientX;
              pt.y = e.clientY;
              const cursorpt = pt.matrixTransform(svg.getScreenCTM().inverse());
              
              const x = parseFloat(cursorpt.x.toFixed(1));
              const y = parseFloat(cursorpt.y.toFixed(1));
              
              inputX.value = x;
              inputY.value = y;
              updatePin(x, y);

              // Auto-detect constituency if clicked inside a path
              const target = e.target;
              if (target.classList.contains('picker-path')) {
                const constId = target.dataset.const;
                if (constSelect) {
                  constSelect.value = constId;
                  highlightPath(constId);
                }
              }
            });

            function highlightPath(id) {
              document.querySelectorAll('.picker-path').forEach(p => {
                p.classList.toggle('active', p.dataset.const === id);
              });
              const path = document.querySelector(`.picker-path[data-const="${id}"]`);
              displayConst.textContent = id ? id.charAt(0).toUpperCase() + id.slice(1) : 'None';
            }

            if (constSelect) {
              constSelect.addEventListener('change', (e) => highlightPath(e.target.value));
              highlightPath(constSelect.value);
            }
          })();
        </script>

        <div class="admin-form-row">
          <div>
            <label>Investment Label (e.g. ₹11 Cr)</label>
            <input type="text" name="investment_label" value="<?= h((string) ($r['investment_label'] ?? '')) ?>">
          </div>
          <div>
            <label>Beneficiaries Label (e.g. 35,000+)</label>
            <input type="text" name="beneficiaries_label" value="<?= h((string) ($r['beneficiaries_label'] ?? '')) ?>">
          </div>
        </div>

        <p style="font-size:0.8rem; color:var(--text-light); margin-top:1rem;">Coordinates are based on the map's 739x566 grid. Use existing projects as a reference for positions.</p>
      </div>
      <?php endif; ?>

      <div data-panel="pub" hidden>
        <div class="admin-form-row">
          <?php if (isset($fields['year_label'])): ?>
          <div>
            <label><?= h($fields['year_label']) ?> label (projects / press)</label>
            <input type="text" name="year_label" value="<?= h((string) ($r['year_label'] ?? '')) ?>" placeholder="2024–25">
          </div>
          <?php endif; ?>
          <?php if (isset($fields['published_on'])): ?>
          <div>
            <label><?= h($fields['published_on']) ?> date</label>
            <input type="date" name="published_on" value="<?= h((string) ($r['published_on'] ?? '')) ?>">
          </div>
          <?php endif; ?>
        </div>
        <div class="admin-form-row">
          <?php if (isset($fields['sort_order'])): ?>
          <div>
            <label>Sort order (lower first)</label>
            <input type="number" name="sort_order" value="<?= (int) ($r['sort_order'] ?? 0) ?>">
          </div>
          <?php endif; ?>
          <div style="padding-top:1.6rem;display:flex;flex-direction:column;gap:0.5rem;">
            <?php if (isset($fields['is_featured'])): ?>
            <label style="display:flex;align-items:center;gap:0.5rem;text-transform:none;font-size:0.88rem;">
              <input type="checkbox" name="is_featured" value="1" <?= !empty($r['is_featured']) ? 'checked' : '' ?>> Featured (e.g. hero speech)
            </label>
            <?php endif; ?>
            <?php if (isset($fields['is_active'])): ?>
            <label style="display:flex;align-items:center;gap:0.5rem;text-transform:none;font-size:0.88rem;">
              <input type="checkbox" name="is_active" value="1" <?= ($r['is_active'] ?? 1) ? 'checked' : '' ?>> Active on website
            </label>
            <?php endif; ?>
          </div>
        </div>
      </div>
      <?php endif; ?>

      <div style="margin-top:1.5rem;display:flex;gap:0.75rem;flex-wrap:wrap;">
        <button type="submit" class="admin-btn admin-btn-primary">Save</button>
        <a class="admin-btn admin-btn-outline" href="<?= h(basename($_SERVER['PHP_SELF'])) ?>">Cancel</a>
      </div>
    </form>
  </div>
  <script>
    document.querySelectorAll('.admin-tabs button').forEach(function(btn, i) {
      btn.addEventListener('click', function() {
        document.querySelectorAll('.admin-tabs button').forEach(function(b) { b.classList.remove('active'); });
        btn.classList.add('active');
        document.querySelectorAll('[data-panel]').forEach(function(p) { p.hidden = true; });
        var id = btn.getAttribute('data-tab');
        document.querySelector('[data-panel=\"' + id + '\"]').hidden = false;
      });
    });
  </script>
<?php else: ?>
  <?php
    $rows = cms_list($MODULE, null, false);
    $config = $moduleFields[$MODULE] ?? $moduleFields['default'];
    $hasImage = isset($config['image_file']) || isset($config['mobile_image_file']);
    
    // Determine labels
    $titleLabel = $config['title'] ?? 'Title';
    $secondaryLabel = '';
    $secondaryField = '';
    
    if (isset($config['subtitle'])) {
        $secondaryLabel = str_contains($config['subtitle'], 'Source') ? 'Source' : 'Subtitle';
        $secondaryField = 'subtitle';
    } elseif (isset($config['tag'])) {
        $secondaryLabel = 'Tag';
        $secondaryField = 'tag';
    } elseif (isset($config['published_on'])) {
        $secondaryLabel = 'Date';
        $secondaryField = 'published_on';
    }
  ?>
  <div class="admin-table-wrap">
    <table class="admin-table">
      <thead>
        <tr>
          <?php if ($hasImage): ?><th></th><?php endif; ?>
          <th><?= h($titleLabel) ?></th>
          <?php if ($secondaryLabel): ?><th><?= h($secondaryLabel) ?></th><?php endif; ?>
          <th style="width:80px">Order</th>
          <th style="width:80px">Active</th>
          <th style="width:260px; text-align:right">Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!$rows): ?>
          <tr><td colspan="10" style="padding:2rem;text-align:center;color:var(--text-light);">No entries yet. Click “New entry”.</td></tr>
        <?php endif; ?>
        <?php foreach ($rows as $row): ?>
          <tr>
            <?php if ($hasImage): ?>
            <td style="width:80px">
              <?php if (!empty($row['image_path'])): ?>
                <img class="thumb" src="<?= h(asset_public_url($row['image_path'])) ?>" alt="">
              <?php elseif (!empty($row['mobile_image_path'])): ?>
                <img class="thumb" src="<?= h(asset_public_url($row['mobile_image_path'])) ?>" alt="" style="border-color:var(--gold);">
              <?php else: ?>
                <span class="thumb" style="display:inline-flex;align-items:center;justify-content:center;color:#999;font-size:0.65rem;">—</span>
              <?php endif; ?>
            </td>
            <?php endif; ?>
            <td>
              <div style="font-weight:700; color:var(--navy); line-height:1.4"><?= h($row['title']) ?><?= !empty($row['is_featured']) ? ' ★' : '' ?></div>
            </td>
            <?php if ($secondaryLabel): ?>
              <td><span style="color:var(--text-mid); font-size:0.75rem"><?= h((string) ($row[$secondaryField] ?? '')) ?></span></td>
            <?php endif; ?>
            <td><?= (int) $row['sort_order'] ?></td>
            <td>
              <span class="badge <?= !empty($row['is_active']) ? 'badge-replied' : 'badge-read' ?>" style="font-size:0.65rem">
                <?= !empty($row['is_active']) ? 'Yes' : 'No' ?>
              </span>
            </td>
            <td class="actions" style="border-top:0 !important; vertical-align:middle !important;">
              <form method="post" style="display:inline-block !important; margin:0 !important;">
                <input type="hidden" name="duplicate_id" value="<?= (int) $row['id'] ?>">
                <button type="submit" class="admin-btn admin-btn-outline" style="padding:0.35rem 0.75rem; font-size:0.72rem; min-width:60px">Duplicate</button>
              </form>
              <a class="admin-btn admin-btn-outline" style="padding:0.35rem 0.75rem; font-size:0.72rem; min-width:60px" href="?edit=<?= (int) $row['id'] ?>">Edit</a><form method="post" onsubmit="return confirm('Delete this item?');" style="display:inline-block !important; margin:0 !important;"><input type="hidden" name="delete_id" value="<?= (int) $row['id'] ?>"><button type="submit" class="admin-btn admin-btn-danger" style="padding:0.35rem 0.75rem; font-size:0.72rem; min-width:70px">Delete</button></form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
<?php endif; ?>

<?php require __DIR__ . '/inc/layout_end.php'; ?>
