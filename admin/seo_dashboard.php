<?php
declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';
admin_require_login();

$pageTitle = 'SEO Dashboard';
$activeNav = 'seo';

$global = seo_global_settings();
$pages = [];
try {
    $st = db()->query('SELECT * FROM seo_pages ORDER BY id ASC');
    $pages = $st->fetchAll();
} catch (Throwable $e) {
    $error = $e->getMessage();
}

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_global'])) {
    try {
        $st = db()->prepare("UPDATE seo_global SET
            site_title = ?,
            site_tagline = ?,
            google_site_verification = ?,
            bing_webmaster = ?,
            yandex_webmaster = ?,
            google_analytics_id = ?,
            google_tag_manager = ?,
            facebook_pixel = ?,
            global_canonical_url = ?,
            social_image = ?,
            facebook_app_id = ?,
            twitter_site = ?,
            twitter_creator = ?,
            site_keywords = ?,
            robots_txt = ?
            WHERE id = 1
        ");
        $st->execute([
            $_POST['site_title'] ?? '',
            $_POST['site_tagline'] ?? '',
            $_POST['google_site_verification'] ?? '',
            $_POST['bing_webmaster'] ?? '',
            $_POST['yandex_webmaster'] ?? '',
            $_POST['google_analytics_id'] ?? '',
            $_POST['google_tag_manager'] ?? '',
            $_POST['facebook_pixel'] ?? '',
            $_POST['global_canonical_url'] ?? '',
            $_POST['social_image'] ?? '',
            $_POST['facebook_app_id'] ?? '',
            $_POST['twitter_site'] ?? '',
            $_POST['twitter_creator'] ?? '',
            $_POST['site_keywords'] ?? '',
            $_POST['robots_txt'] ?? ''
        ]);
        $success = 'Global SEO settings saved successfully!';
        $global = seo_global_settings();
    } catch (Throwable $e) {
        $error = 'Error saving settings: ' . $e->getMessage();
    }
}

require __DIR__ . '/inc/layout_start.php';
?>

<div class="admin-topbar">
    <h1>SEO Dashboard</h1>
    <div class="admin-topbar-actions">
        <a href="index.php" class="admin-btn admin-btn-outline">← Back to Admin</a>
    </div>
</div>

<?php if ($success): ?>
    <div class="admin-alert admin-alert-success"><?php echo h($success); ?></div>
<?php endif; ?>

<?php if ($error): ?>
    <div class="admin-alert admin-alert-error"><?php echo h($error); ?></div>
<?php endif; ?>

<div class="admin-grid-modules" style="margin-bottom: 2rem;">
    <div class="admin-module-card">
        <div class="icon" style="font-size: 2rem;">🌐</div>
        <h3>Global SEO</h3>
        <p>Site-wide SEO settings, search console, and tracking codes.</p>
    </div>
    <div class="admin-module-card">
        <div class="icon" style="font-size: 2rem;">📄</div>
        <h3>Page SEO</h3>
        <p>Optimize each page's meta tags, social cards, and search snippets.</p>
    </div>
    <div class="admin-module-card">
        <div class="icon" style="font-size: 2rem;">📊</div>
        <h3>Analytics</h3>
        <p>Connect Google Analytics, GTM, and Facebook Pixel.</p>
    </div>
</div>

<form method="post" class="admin-form-panel">
    <h2 style="font-family: var(--font-display); color: var(--navy); margin-bottom: 1.5rem;">Global SEO Settings</h2>

    <div class="admin-form-row">
        <div>
            <label for="site_title">Site Title</label>
            <input type="text" id="site_title" name="site_title" value="<?php echo h($global['site_title'] ?? ''); ?>">
        </div>
        <div>
            <label for="site_tagline">Site Tagline</label>
            <input type="text" id="site_tagline" name="site_tagline" value="<?php echo h($global['site_tagline'] ?? ''); ?>">
        </div>
    </div>

    <div class="admin-form-row">
        <div>
            <label for="global_canonical_url">Global Canonical URL</label>
            <input type="url" id="global_canonical_url" name="global_canonical_url" placeholder="https://example.com" value="<?php echo h($global['global_canonical_url'] ?? ''); ?>">
        </div>
        <div>
            <label for="social_image">Default Social Image URL</label>
            <input type="url" id="social_image" name="social_image" placeholder="https://..." value="<?php echo h($global['social_image'] ?? ''); ?>">
        </div>
    </div>

    <h3 style="font-family: var(--font-display); color: var(--navy); margin: 1.5rem 0 0.75rem;">Search Console Verification</h3>

    <div class="admin-form-row">
        <div>
            <label for="google_site_verification">Google Site Verification</label>
            <input type="text" id="google_site_verification" name="google_site_verification" value="<?php echo h($global['google_site_verification'] ?? ''); ?>">
        </div>
        <div>
            <label for="bing_webmaster">Bing Webmaster (msvalidate.01)</label>
            <input type="text" id="bing_webmaster" name="bing_webmaster" value="<?php echo h($global['bing_webmaster'] ?? ''); ?>">
        </div>
    </div>

    <div class="admin-form-row">
        <div>
            <label for="yandex_webmaster">Yandex Webmaster</label>
            <input type="text" id="yandex_webmaster" name="yandex_webmaster" value="<?php echo h($global['yandex_webmaster'] ?? ''); ?>">
        </div>
    </div>

    <h3 style="font-family: var(--font-display); color: var(--navy); margin: 1.5rem 0 0.75rem;">Analytics & Tracking</h3>

    <div class="admin-form-row">
        <div>
            <label for="google_analytics_id">Google Analytics ID (G-XXXXXX)</label>
            <input type="text" id="google_analytics_id" name="google_analytics_id" value="<?php echo h($global['google_analytics_id'] ?? ''); ?>">
        </div>
        <div>
            <label for="google_tag_manager">Google Tag Manager ID (GTM-XXXXXX)</label>
            <input type="text" id="google_tag_manager" name="google_tag_manager" value="<?php echo h($global['google_tag_manager'] ?? ''); ?>">
        </div>
    </div>

    <div class="admin-form-row">
        <div>
            <label for="facebook_pixel">Facebook Pixel ID</label>
            <input type="text" id="facebook_pixel" name="facebook_pixel" value="<?php echo h($global['facebook_pixel'] ?? ''); ?>">
        </div>
        <div>
            <label for="facebook_app_id">Facebook App ID</label>
            <input type="text" id="facebook_app_id" name="facebook_app_id" value="<?php echo h($global['facebook_app_id'] ?? ''); ?>">
        </div>
    </div>

    <h3 style="font-family: var(--font-display); color: var(--navy); margin: 1.5rem 0 0.75rem;">Social Profiles</h3>

    <div class="admin-form-row">
        <div>
            <label for="twitter_site">Twitter Site (e.g., @yourprofile)</label>
            <input type="text" id="twitter_site" name="twitter_site" value="<?php echo h($global['twitter_site'] ?? ''); ?>">
        </div>
        <div>
            <label for="twitter_creator">Twitter Creator (e.g., @author)</label>
            <input type="text" id="twitter_creator" name="twitter_creator" value="<?php echo h($global['twitter_creator'] ?? ''); ?>">
        </div>
    </div>

    <div style="margin-top: 1rem;">
        <label for="site_keywords">Global Keywords (comma separated)</label>
        <textarea id="site_keywords" name="site_keywords" rows="2"><?php echo h($global['site_keywords'] ?? ''); ?></textarea>
    </div>

    <div style="margin-top: 1rem;">
        <label for="robots_txt">Robots.txt Content</label>
        <textarea id="robots_txt" name="robots_txt" rows="4" placeholder="User-agent: *
Disallow: "><?php echo h($global['robots_txt'] ?? ''); ?></textarea>
    </div>

    <div style="margin-top: 1.5rem;">
        <button type="submit" name="save_global" class="admin-btn admin-btn-primary">Save Global Settings</button>
    </div>
</form>

<div class="admin-table-wrap" style="margin-top: 2rem;">
    <h2 style="font-family: var(--font-display); color: var(--navy); margin-bottom: 1rem; padding: 1.5rem 1.5rem 0;">Page SEO Overview</h2>
    <table class="admin-table">
        <thead>
            <tr>
                <th>Page</th>
                <th>Title</th>
                <th>Description</th>
                <th>SEO Score</th>
                <th class="actions">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($pages as $page): ?>
            <tr>
                <td><?php echo h($page['page_name']); ?></td>
                <td><?php echo $page['title_tag'] ? h(substr($page['title_tag'], 0, 40)) . (strlen($page['title_tag']) > 40 ? '...' : '') : '<em class="text-muted">Not set</em>'; ?></td>
                <td><?php echo $page['meta_description'] ? h(substr($page['meta_description'], 0, 60)) . (strlen($page['meta_description']) > 60 ? '...' : '') : '<em class="text-muted">Not set</em>'; ?></td>
                <td>
                    <?php
                    $score = (int)($page['seo_score'] ?? 0);
                    $color = $score >= 80 ? 'var(--ok)' : ($score >= 50 ? 'var(--gold)' : 'var(--danger)');
                    echo '<span style="font-weight:700; color:' . $color . ';">' . $score . '/100</span>';
                    ?>
                </td>
                <td class="actions">
                    <a href="edit_page_seo.php?slug=<?php echo urlencode($page['page_slug']); ?>" class="admin-btn admin-btn-outline" style="padding:0.4rem 0.8rem; font-size:0.78rem;">Edit SEO</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require __DIR__ . '/inc/layout_end.php'; ?>