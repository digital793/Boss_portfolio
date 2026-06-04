<?php
declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';
admin_require_login();

$activeNav = 'tr';
$MODULE_TITLE = 'Translation Overrides';

$flashOk = '';
if (isset($_GET['saved'])) {
    $flashOk = 'Saved successfully.';
} elseif (isset($_GET['deleted'])) {
    $flashOk = 'Override removed.';
}
$flashErr = '';

// Handle Delete
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $delId = (int) $_POST['delete_id'];
    if ($delId > 0) {
        try {
            $st = db()->prepare('DELETE FROM cms_translations WHERE id = ?');
            $st->execute([$delId]);
            header('Location: manage_translations.php?deleted=1');
            exit;
        } catch (Throwable $e) {
            $flashErr = 'Delete failed.';
        }
    }
}

// Handle Save
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_item'])) {
    $id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
    $originalText = trim((string) ($_POST['original_text'] ?? ''));
    $translatedText = trim((string) ($_POST['translated_text'] ?? ''));
    $isActive = !empty($_POST['is_active']) ? 1 : 0;

    if ($originalText === '' || $translatedText === '') {
        $flashErr = 'Both original and translated text are required.';
    } else {
        try {
            if ($id > 0) {
                $st = db()->prepare('UPDATE cms_translations SET original_text=?, translated_text=?, is_active=? WHERE id=?');
                $st->execute([$originalText, $translatedText, $isActive, $id]);
            } else {
                $st = db()->prepare('INSERT INTO cms_translations (original_text, translated_text, is_active) VALUES (?,?,?)');
                $st->execute([$originalText, $translatedText, $isActive]);
            }
            header('Location: manage_translations.php?saved=1');
            exit;
        } catch (Throwable $e) {
            $flashErr = 'Save failed: ' . $e->getMessage();
        }
    }
}

// Get Items
$items = [];
try {
    $st = db()->prepare('SELECT * FROM cms_translations ORDER BY created_at DESC');
    $st->execute();
    $items = $st->fetchAll();
} catch (Throwable $e) {}

// Get Edit Item
$editItem = null;
if (isset($_GET['edit'])) {
    $editId = (int) $_GET['edit'];
    foreach ($items as $it) {
        if ((int)$it['id'] === $editId) {
            $editItem = $it;
            break;
        }
    }
}

require __DIR__ . '/inc/layout_start.php';
?>

<main class="admin-main">
  <div class="admin-header">
    <h1><?= h($MODULE_TITLE) ?></h1>
    <p>Define manual overrides for Tamil translations. If a word is translated incorrectly by Google, add it here.</p>
  </div>

  <?php if ($flashOk): ?>
    <div class="admin-flash flash-ok"><?= h($flashOk) ?></div>
  <?php endif; ?>
  <?php if ($flashErr): ?>
    <div class="admin-flash flash-err"><?= h($flashErr) ?></div>
  <?php endif; ?>

  <div class="admin-content-grid" style="display: grid; grid-template-columns: 1fr 2fr; gap: 2rem;">
    
    <!-- FORM -->
    <div class="admin-card">
      <h3><?= $editItem ? 'Edit Override' : 'Add New Override' ?></h3>
      <form method="POST" action="manage_translations.php" style="margin-top: 1.5rem;">
        <input type="hidden" name="id" value="<?= (int)($editItem['id'] ?? 0) ?>">
        
        <div style="margin-bottom: 1.5rem;">
          <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Original Word/Phrase (English)</label>
          <input type="text" name="original_text" value="<?= h((string)($editItem['original_text'] ?? '')) ?>" required style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 6px;">
          <small style="color: #666; display: block; margin-top: 0.25rem;">The exact English word as it appears in the code.</small>
        </div>

        <div style="margin-bottom: 1.5rem;">
          <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Correct Tamil Word</label>
          <input type="text" name="translated_text" value="<?= h((string)($editItem['translated_text'] ?? '')) ?>" required style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 6px;">
          <small style="color: #666; display: block; margin-top: 0.25rem;">Your preferred Tamil translation.</small>
        </div>

        <div style="margin-bottom: 1.5rem;">
          <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
            <input type="checkbox" name="is_active" value="1" <?= ($editItem['is_active'] ?? 1) ? 'checked' : '' ?>>
            <span>Active</span>
          </label>
        </div>

        <div style="display: flex; gap: 1rem;">
          <button type="submit" name="save_item" class="admin-btn btn-save" style="background: var(--gold); color: #fff; border: none; padding: 0.75rem 1.5rem; border-radius: 6px; cursor: pointer; font-weight: 600;">
            <?= $editItem ? 'Update Override' : 'Add Override' ?>
          </button>
          <?php if ($editItem): ?>
            <a href="manage_translations.php" class="admin-btn" style="text-decoration: none; color: #666; padding: 0.75rem;">Cancel</a>
          <?php endif; ?>
        </div>
      </form>
    </div>

    <!-- LIST -->
    <div class="admin-card">
      <h3>Active Overrides</h3>
      <div class="admin-table-wrap" style="margin-top: 1.5rem;">
        <table class="admin-table" style="width: 100%; border-collapse: collapse;">
          <thead>
            <tr style="text-align: left; border-bottom: 2px solid #eee;">
              <th style="padding: 1rem;">English</th>
              <th style="padding: 1rem;">Tamil Override</th>
              <th style="padding: 1rem;">Status</th>
              <th style="padding: 1rem; text-align: right;">Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($items)): ?>
              <tr><td colspan="4" style="padding: 2rem; text-align: center; color: #999;">No overrides added yet.</td></tr>
            <?php else: foreach ($items as $it): ?>
              <tr style="border-bottom: 1px solid #eee;">
                <td style="padding: 1rem; font-weight: 500;"><?= h($it['original_text']) ?></td>
                <td style="padding: 1rem; color: var(--gold); font-weight: 600;"><?= h($it['translated_text']) ?></td>
                <td style="padding: 1rem;">
                  <span style="font-size: 0.75rem; padding: 2px 8px; border-radius: 99px; background: <?= $it['is_active'] ? '#e6f4ea; color: #1e7e34;' : '#f8d7da; color: #721c24;' ?>">
                    <?= $it['is_active'] ? 'Active' : 'Inactive' ?>
                  </span>
                </td>
                <td style="padding: 1rem; text-align: right;">
                  <div style="display: flex; gap: 0.5rem; justify-content: flex-end;">
                    <a href="manage_translations.php?edit=<?= $it['id'] ?>" style="color: #007bff; text-decoration: none; font-size: 0.85rem;">Edit</a>
                    <form method="POST" onsubmit="return confirm('Remove this override?')" style="display: inline;">
                      <input type="hidden" name="delete_id" value="<?= $it['id'] ?>">
                      <button type="submit" style="background: none; border: none; color: #dc3545; cursor: pointer; font-size: 0.85rem; padding: 0;">Delete</button>
                    </form>
                  </div>
                </td>
              </tr>
            <?php endforeach; endif; ?>
          </tbody>
        </table>
      </div>
    </div>

  </div>
</main>

<?php require __DIR__ . '/inc/layout_end.php'; ?>
