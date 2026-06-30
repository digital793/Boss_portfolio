<?php
declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';
admin_require_login();

$pageTitle = 'Edit Page SEO';
$activeNav = 'seo';

$slug = $_GET['slug'] ?? '';
if (empty($slug)) {
    header('Location: seo_dashboard.php');
    exit;
}

$page = seo_page_settings($slug);
if (!$page) {
    header('Location: seo_dashboard.php');
    exit;
}

$success = '';
$error = '';

function calculateSeoScore(array $page): int
{
    $score = 0;
    if (!empty($page['title_tag'])) $score += 25;
    if (!empty($page['meta_description'])) $score += 25;
    if (!empty($page['focus_keyphrase'])) $score += 10;
    if (!empty($page['og_image_url'])) $score += 10;
    if (!empty($page['og_title']) && !empty($page['og_description'])) $score += 10;
    if (!empty($page['jsonld_schema'])) $score += 10;
    if (!empty($page['meta_keywords'])) $score += 10;
    return min(100, $score);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_page'])) {
    try {
        $seoScore = calculateSeoScore($_POST);
        $st = db()->prepare("UPDATE seo_pages SET
            title_tag = ?,
            meta_description = ?,
            meta_keywords = ?,
            robots = ?,
            sitemap_indexing = ?,
            page_canonical_url = ?,
            og_title = ?,
            og_description = ?,
            og_image_url = ?,
            og_type = ?,
            twitter_card = ?,
            twitter_title = ?,
            twitter_description = ?,
            twitter_image = ?,
            search_title = ?,
            search_description = ?,
            search_image_url = ?,
            jsonld_schema = ?,
            focus_keyphrase = ?,
            secondary_keywords = ?,
            seo_score = ?
            WHERE page_slug = ?
        ");
        $st->execute([
            $_POST['title_tag'] ?? '',
            $_POST['meta_description'] ?? '',
            $_POST['meta_keywords'] ?? '',
            $_POST['robots'] ?? 'index, follow',
            isset($_POST['sitemap_indexing']) ? 1 : 0,
            $_POST['page_canonical_url'] ?? '',
            $_POST['og_title'] ?? '',
            $_POST['og_description'] ?? '',
            $_POST['og_image_url'] ?? '',
            $_POST['og_type'] ?? 'website',
            $_POST['twitter_card'] ?? 'summary_large_image',
            $_POST['twitter_title'] ?? '',
            $_POST['twitter_description'] ?? '',
            $_POST['twitter_image'] ?? '',
            $_POST['search_title'] ?? '',
            $_POST['search_description'] ?? '',
            $_POST['search_image_url'] ?? '',
            $_POST['jsonld_schema'] ?? '',
            $_POST['focus_keyphrase'] ?? '',
            $_POST['secondary_keywords'] ?? '',
            $seoScore,
            $slug
        ]);
        $success = 'Page SEO settings saved successfully!';
        $page = seo_page_settings($slug);
    } catch (Throwable $e) {
        $error = 'Error saving settings: ' . $e->getMessage();
    }
}

require __DIR__ . '/inc/layout_start.php';
?>

<div class="admin-topbar">
    <h1>Edit SEO: <?php echo h($page['page_name']); ?></h1>
    <div class="admin-topbar-actions">
        <a href="seo_dashboard.php" class="admin-btn admin-btn-outline">← Back to SEO Dashboard</a>
    </div>
</div>

<?php if ($success): ?>
    <div class="admin-alert admin-alert-success"><?php echo h($success); ?></div>
<?php endif; ?>

<?php if ($error): ?>
    <div class="admin-alert admin-alert-error"><?php echo h($error); ?></div>
<?php endif; ?>

<form method="post" id="seoForm" class="admin-form-panel" style="max-width:100%;">
    <div class="admin-tabs" id="seoTabs">
        <button type="button" class="active" data-tab="general">General SEO</button>
        <button type="button" data-tab="social">Social Cards</button>
        <button type="button" data-tab="advanced">Advanced</button>
    </div>

    <div id="tab-general" class="tab-content">
        <div class="serp-preview" style="background:var(--cream); border:1px solid var(--border); border-radius:8px; padding:1.5rem; margin-bottom:2rem;">
            <h3 style="font-family:var(--font-display); color:var(--navy); margin-bottom:1rem;">Google Search Preview</h3>
            <div id="serpPreview" style="background:#fff; border-radius:6px; padding:1rem; border:1px solid var(--border);">
                <div id="serpTitle" style="font-size:1.2rem; color:#1a0dab; font-weight:500; margin-bottom:0.25rem;"><?php echo h($page['title_tag'] ?: ($page['page_name'] . ' - Thiru. Dayanidhi Maran')); ?></div>
                <div id="serpUrl" style="font-size:0.8rem; color:#006621; margin-bottom:0.5rem;"><?php echo h(($page['page_canonical_url'] ?: '/') . ($slug !== 'index' ? '/' . $slug : '')); ?></div>
                <div id="serpDesc" style="font-size:0.9rem; color:#545454;"><?php echo h($page['meta_description'] ?: 'Set a meta description to see it here'); ?></div>
            </div>
        </div>

        <div class="admin-form-row">
            <div>
                <label for="title_tag">Title Tag <span style="color:var(--gold);">*</span></label>
                <input type="text" id="title_tag" name="title_tag" value="<?php echo h($page['title_tag'] ?? ''); ?>" maxlength="60">
                <small class="form-hint">Recommended: 50-60 characters | Current: <span id="titleLength">0</span>/60</small>
            </div>
            <div>
                <label for="focus_keyphrase">Focus Keyphrase</label>
                <input type="text" id="focus_keyphrase" name="focus_keyphrase" value="<?php echo h($page['focus_keyphrase'] ?? ''); ?>">
                <small class="form-hint">Primary keyword you want this page to rank for</small>
            </div>
        </div>

        <div class="admin-form-row">
            <div style="grid-column:span 2;">
                <label for="meta_description">Meta Description <span style="color:var(--gold);">*</span></label>
                <textarea id="meta_description" name="meta_description" rows="3" maxlength="160"><?php echo h($page['meta_description'] ?? ''); ?></textarea>
                <small class="form-hint">Recommended: 120-160 characters | Current: <span id="descLength">0</span>/160</small>
            </div>
        </div>

        <div class="admin-form-row">
            <div>
                <label for="meta_keywords">Meta Keywords (comma separated)</label>
                <input type="text" id="meta_keywords" name="meta_keywords" value="<?php echo h($page['meta_keywords'] ?? ''); ?>">
            </div>
            <div>
                <label for="secondary_keywords">Secondary Keywords (comma separated)</label>
                <input type="text" id="secondary_keywords" name="secondary_keywords" value="<?php echo h($page['secondary_keywords'] ?? ''); ?>">
            </div>
        </div>

        <div class="admin-form-row">
            <div>
                <label for="robots">Robots Meta Tag</label>
                <select id="robots" name="robots">
                    <option value="index, follow" <?php echo $page['robots'] === 'index, follow' ? 'selected' : ''; ?>>index, follow (default)</option>
                    <option value="noindex, follow" <?php echo $page['robots'] === 'noindex, follow' ? 'selected' : ''; ?>>noindex, follow</option>
                    <option value="index, nofollow" <?php echo $page['robots'] === 'index, nofollow' ? 'selected' : ''; ?>>index, nofollow</option>
                    <option value="noindex, nofollow" <?php echo $page['robots'] === 'noindex, nofollow' ? 'selected' : ''; ?>>noindex, nofollow</option>
                </select>
            </div>
            <div>
                <label style="display:flex; align-items:center; gap:0.5rem;">
                    <input type="checkbox" name="sitemap_indexing" id="sitemap_indexing" <?php echo ($page['sitemap_indexing'] ?? 1) ? 'checked' : ''; ?>>
                    Include in Sitemap
                </label>
            </div>
        </div>

        <div class="admin-form-row">
            <div>
                <label for="page_canonical_url">Canonical URL (optional)</label>
                <input type="url" id="page_canonical_url" name="page_canonical_url" value="<?php echo h($page['page_canonical_url'] ?? ''); ?>">
            </div>
        </div>
    </div>

    <div id="tab-social" class="tab-content" style="display:none;">
        <div class="admin-form-row">
            <div>
                <label for="og_title">Open Graph Title</label>
                <input type="text" id="og_title" name="og_title" value="<?php echo h($page['og_title'] ?? ''); ?>">
            </div>
            <div>
                <label for="og_type">Open Graph Type</label>
                <select id="og_type" name="og_type">
                    <option value="website" <?php echo ($page['og_type'] ?? 'website') === 'website' ? 'selected' : ''; ?>>Website</option>
                    <option value="article" <?php echo ($page['og_type'] ?? 'website') === 'article' ? 'selected' : ''; ?>>Article</option>
                    <option value="profile" <?php echo ($page['og_type'] ?? 'website') === 'profile' ? 'selected' : ''; ?>>Profile</option>
                </select>
            </div>
        </div>

        <div class="admin-form-row">
            <div style="grid-column:span 2;">
                <label for="og_description">Open Graph Description</label>
                <textarea id="og_description" name="og_description" rows="2"><?php echo h($page['og_description'] ?? ''); ?></textarea>
            </div>
        </div>

        <div class="admin-form-row">
            <div>
                <label for="og_image_url">Open Graph Image URL</label>
                <input type="url" id="og_image_url" name="og_image_url" value="<?php echo h($page['og_image_url'] ?? ''); ?>">
                <small class="form-hint">Recommended: 1200x630px</small>
            </div>
        </div>

        <hr style="border:1px solid var(--border); margin:2rem 0;">

        <div class="admin-form-row">
            <div>
                <label for="twitter_card">Twitter Card Type</label>
                <select id="twitter_card" name="twitter_card">
                    <option value="summary_large_image" <?php echo ($page['twitter_card'] ?? 'summary_large_image') === 'summary_large_image' ? 'selected' : ''; ?>>Summary Large Image</option>
                    <option value="summary" <?php echo ($page['twitter_card'] ?? 'summary_large_image') === 'summary' ? 'selected' : ''; ?>>Summary</option>
                </select>
            </div>
            <div>
                <label for="twitter_title">Twitter Title</label>
                <input type="text" id="twitter_title" name="twitter_title" value="<?php echo h($page['twitter_title'] ?? ''); ?>">
            </div>
        </div>

        <div class="admin-form-row">
            <div style="grid-column:span 2;">
                <label for="twitter_description">Twitter Description</label>
                <textarea id="twitter_description" name="twitter_description" rows="2"><?php echo h($page['twitter_description'] ?? ''); ?></textarea>
            </div>
        </div>

        <div class="admin-form-row">
            <div>
                <label for="twitter_image">Twitter Image URL</label>
                <input type="url" id="twitter_image" name="twitter_image" value="<?php echo h($page['twitter_image'] ?? ''); ?>">
            </div>
        </div>
    </div>

    <div id="tab-advanced" class="tab-content" style="display:none;">
        <div class="admin-form-row">
            <div>
                <label for="search_title">Search Title</label>
                <input type="text" id="search_title" name="search_title" value="<?php echo h($page['search_title'] ?? ''); ?>">
            </div>
            <div>
                <label for="search_description">Search Description</label>
                <input type="text" id="search_description" name="search_description" value="<?php echo h($page['search_description'] ?? ''); ?>">
            </div>
        </div>

        <div class="admin-form-row">
            <div>
                <label for="search_image_url">Search Image URL</label>
                <input type="url" id="search_image_url" name="search_image_url" value="<?php echo h($page['search_image_url'] ?? ''); ?>">
            </div>
        </div>

        <div style="margin-top:1rem;">
            <label for="jsonld_schema">JSON-LD Schema Markup</label>
            <textarea id="jsonld_schema" name="jsonld_schema" rows="10" style="font-family: monospace; font-size: 0.85rem;"><?php echo h($page['jsonld_schema'] ?? ''); ?></textarea>
            <small class="form-hint">Add structured data (e.g., Article, Organization, Person)</small>
        </div>
    </div>

    <div style="margin-top:2rem; padding-top:1.5rem; border-top:1px solid var(--border);">
        <button type="submit" name="save_page" class="admin-btn admin-btn-primary">Save SEO Settings</button>
    </div>
</form>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Tabs
    const tabs = document.querySelectorAll('#seoTabs button');
    const contents = document.querySelectorAll('.tab-content');
    tabs.forEach(tab => {
        tab.addEventListener('click', function() {
            tabs.forEach(t => t.classList.remove('active'));
            this.classList.add('active');
            const activeTab = this.getAttribute('data-tab');
            contents.forEach(c => c.style.display = (c.id === 'tab-' + activeTab) ? 'block' : 'none');
        });
    });

    // Live SERP preview and character counters
    const titleInput = document.getElementById('title_tag');
    const descInput = document.getElementById('meta_description');
    const serpTitle = document.getElementById('serpTitle');
    const serpDesc = document.getElementById('serpDesc');
    const titleLength = document.getElementById('titleLength');
    const descLength = document.getElementById('descLength');

    function updateCounts() {
        titleLength.textContent = (titleInput.value || '').length;
        descLength.textContent = (descInput.value || '').length;
    }

    function updatePreview() {
        serpTitle.textContent = titleInput.value || '<?php echo addslashes($page['page_name'] . ' - Thiru. Dayanidhi Maran'); ?>';
        serpDesc.textContent = descInput.value || 'Set a meta description to see it here';
        updateCounts();
    }

    titleInput.addEventListener('input', updatePreview);
    descInput.addEventListener('input', updatePreview);
    updatePreview();
});
</script>

<?php require __DIR__ . '/inc/layout_end.php'; ?>