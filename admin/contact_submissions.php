<?php
declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';
admin_require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $sid = (int) ($_POST['submission_id'] ?? 0);
    $status = (string) ($_POST['status'] ?? 'new');
    $allowed = ['new', 'read', 'replied', 'archived'];
    if ($sid > 0 && in_array($status, $allowed, true)) {
        try {
            $st = db()->prepare('UPDATE contact_submissions SET status = ? WHERE id = ?');
            $st->execute([$status, $sid]);
        } catch (Throwable $e) {
        }
    }
    header('Location: contact_submissions.php');
    exit;
}

$rows = [];
try {
    $rows = db()->query('SELECT * FROM contact_submissions ORDER BY created_at DESC')->fetchAll();
} catch (Throwable $e) {
}

$pageTitle = 'Contact submissions';
$activeNav = 'contact';
require __DIR__ . '/inc/layout_start.php';
?>

<div class="admin-topbar">
  <h1>Contact submissions</h1>
  <a class="admin-btn admin-btn-outline" href="index.php">← Dashboard</a>
</div>

<div class="admin-table-wrap">
  <table class="admin-table">
    <thead>
      <tr>
        <th>Date</th>
        <th>Name</th>
        <th>Phone</th>
        <th>Query / Ward</th>
        <th>Message</th>
        <th>Status</th>
      </tr>
    </thead>
    <tbody>
      <?php if (!$rows): ?>
        <tr><td colspan="6" style="padding:2rem;text-align:center;color:var(--text-light);">No submissions yet.</td></tr>
      <?php endif; ?>
      <?php foreach ($rows as $r): ?>
        <tr>
          <td style="white-space:nowrap;font-size:0.78rem;"><?= h($r['created_at']) ?></td>
          <td><?= h($r['name']) ?></td>
          <td><?= h((string) ($r['phone'] ?? '')) ?></td>
          <td style="max-width:140px;font-size:0.78rem;">
            <?= h((string) ($r['query_type'] ?? '')) ?><br>
            <span class="muted"><?= h((string) ($r['ward'] ?? '')) ?></span>
          </td>
          <td style="max-width:280px;font-size:0.78rem;line-height:1.45;"><?php
            $msg = (string) $r['message'];
            if (strlen($msg) > 200) {
                $msg = substr($msg, 0, 197) . '…';
            }
            echo nl2br(h($msg));
          ?></td>
          <td>
            <form method="post" style="display:flex;flex-direction:column;gap:0.35rem;">
              <input type="hidden" name="update_status" value="1">
              <input type="hidden" name="submission_id" value="<?= (int) $r['id'] ?>">
              <select name="status" onchange="this.form.submit()" style="font-size:0.78rem;padding:0.35rem;">
                <?php foreach (['new' => 'New', 'read' => 'Read', 'replied' => 'Replied', 'archived' => 'Archived'] as $k => $lab): ?>
                  <option value="<?= h($k) ?>" <?= ($r['status'] ?? '') === $k ? 'selected' : '' ?>><?= h($lab) ?></option>
                <?php endforeach; ?>
              </select>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<?php require __DIR__ . '/inc/layout_end.php'; ?>
