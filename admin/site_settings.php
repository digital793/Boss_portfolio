<?php
declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';
admin_require_login();

$flashOk = '';
$flashErr = '';

if (isset($_GET['saved'])) {
    $flashOk = 'Settings saved successfully.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Handle Favicon upload
        if (isset($_FILES['favicon_file']) && !empty($_FILES['favicon_file']['name']) && (int)($_FILES['favicon_file']['error'] ?? 0) === UPLOAD_ERR_OK) {
            $allowedExt = ['ico', 'png', 'jpg', 'jpeg', 'gif', 'webp'];
            $ext = strtolower(pathinfo($_FILES['favicon_file']['name'], PATHINFO_EXTENSION));
            if (!in_array($ext, $allowedExt, true)) {
                throw new RuntimeException('Favicon must be: ico, png, jpg, gif, webp');
            }
            $dir = ROOT_PATH . '/Boss Website Assets/settings';
            if (!is_dir($dir) && !mkdir($dir, 0755, true) && !is_dir($dir)) {
                throw new RuntimeException('Could not create settings upload directory');
            }
            $basename = 'favicon_' . bin2hex(random_bytes(4)) . '.' . $ext;
            $target = $dir . DIRECTORY_SEPARATOR . $basename;
            if (move_uploaded_file($_FILES['favicon_file']['tmp_name'], $target)) {
                cms_setting_set('site_favicon', 'Boss Website Assets/settings/' . $basename);
            }
        }

        // Handle Webclip upload
        if (isset($_FILES['webclip_file']) && !empty($_FILES['webclip_file']['name']) && (int)($_FILES['webclip_file']['error'] ?? 0) === UPLOAD_ERR_OK) {
            $allowedExt = ['png', 'jpg', 'jpeg', 'gif', 'webp'];
            $ext = strtolower(pathinfo($_FILES['webclip_file']['name'], PATHINFO_EXTENSION));
            if (!in_array($ext, $allowedExt, true)) {
                throw new RuntimeException('Webclip must be: png, jpg, gif, webp');
            }
            $dir = ROOT_PATH . '/Boss Website Assets/settings';
            if (!is_dir($dir) && !mkdir($dir, 0755, true) && !is_dir($dir)) {
                throw new RuntimeException('Could not create settings upload directory');
            }
            $basename = 'webclip_' . bin2hex(random_bytes(4)) . '.' . $ext;
            $target = $dir . DIRECTORY_SEPARATOR . $basename;
            if (move_uploaded_file($_FILES['webclip_file']['tmp_name'], $target)) {
                cms_setting_set('site_webclip', 'Boss Website Assets/settings/' . $basename);
            }
        }

        // Save text settings
        $settingsToSave = [
            'contact_email',
            'contact_phone',
            'contact_address',
            'social_facebook',
            'social_youtube',
            'social_instagram',
            'social_twitter'
        ];
        foreach ($settingsToSave as $key) {
            if (isset($_POST[$key])) {
                cms_setting_set($key, trim((string)$_POST[$key]));
            }
        }

        // Checkbox settings
        cms_setting_set('enable_map', isset($_POST['enable_map']) ? '1' : '0');

        // Handle deletions
        if (isset($_POST['delete_favicon'])) {
            cms_setting_set('site_favicon', '');
        }
        if (isset($_POST['delete_webclip'])) {
            cms_setting_set('site_webclip', '');
        }

        header('Location: site_settings.php?saved=1');
        exit;
    } catch (Throwable $e) {
        $flashErr = $e->getMessage();
    }
}

// Fetch values
$favicon = cms_setting_get('site_favicon', '');
$webclip = cms_setting_get('site_webclip', '');
$contact_email = cms_setting_get('contact_email', 'dm@sansad.nic.in');
$contact_phone = cms_setting_get('contact_phone', '+91-11-23034567');
$contact_address = cms_setting_get('contact_address', '104, North Avenue, Parliament House, New Delhi - 110001');
$social_facebook = cms_setting_get('social_facebook', 'https://www.facebook.com/dayanidhi.maran.official/');
$social_youtube = cms_setting_get('social_youtube', 'https://www.youtube.com/hashtag/dayanidhimaran');
$social_instagram = cms_setting_get('social_instagram', 'https://www.instagram.com/dayanidhimaranmp/?hl=en');
$social_twitter = cms_setting_get('social_twitter', 'https://x.com/Dayanidhi_Maran');
$enable_map = cms_setting_get('enable_map', '0') === '1';

$pageTitle = 'Global Site Settings';
$activeNav = 'settings';
require __DIR__ . '/inc/layout_start.php';
?>

<style>
  /* Premium Dark/Gold Theme overrides for Site Settings Page */
  :root {
    --primary-color: #0d1b2e;
    --gold-gradient: linear-gradient(135deg, #C69214 0%, #E6C200 35%, #C78207 75%, #D0A208 100%);
    --card-bg: #ffffff;
    --border-color: #e0d8cc;
  }

  /* Interactive Tab System styling */
  .settings-tabs {
    display: flex;
    gap: 0.5rem;
    border-bottom: 2px solid #e5e7eb;
    margin-bottom: 2rem;
    padding-bottom: 0.25rem;
  }
  .tab-btn {
    background: none;
    border: none;
    padding: 0.75rem 1.5rem;
    font-size: 0.95rem;
    font-weight: 600;
    color: var(--text-light);
    cursor: pointer;
    border-radius: 8px 8px 0 0;
    transition: all 0.25s ease;
    border-bottom: 3px solid transparent;
    margin-bottom: -5px;
  }
  .tab-btn:hover {
    color: var(--primary-color);
    background: rgba(13,27,46,0.03);
  }
  .tab-btn.active {
    color: #C69214;
    border-bottom-color: #C69214;
  }

  .tab-panel {
    display: none;
    animation: fadeIn 0.3s ease;
  }
  .tab-panel.active {
    display: block;
  }

  @keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
  }

  /* Switch Toggle Styling */
  .switch-container {
    display: flex;
    align-items: center;
    gap: 1.25rem;
    background: #FCFBF8;
    padding: 1.5rem;
    border-radius: 12px;
    border: 1px solid var(--border-color);
    box-shadow: 0 4px 12px rgba(0,0,0,0.02);
  }
  .switch {
    position: relative;
    display: inline-block;
    width: 52px;
    height: 28px;
    flex-shrink: 0;
  }
  .switch input {
    opacity: 0;
    width: 0;
    height: 0;
  }
  .slider {
    position: absolute;
    cursor: pointer;
    inset: 0;
    background-color: #d1d5db;
    transition: 0.3s;
    border-radius: 34px;
  }
  .slider:before {
    position: absolute;
    content: "";
    height: 20px;
    width: 20px;
    left: 4px;
    bottom: 4px;
    background-color: white;
    transition: 0.3s;
    border-radius: 50%;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
  }
  .switch input:checked + .slider {
    background: linear-gradient(135deg, #C69214 0%, #C78207 75%, #D0A208 100%);
  }
  .switch input:checked + .slider:before {
    transform: translateX(24px);
  }

  /* Custom File Upload Styling */
  .custom-file-upload {
    position: relative;
    border: 2px dashed #C9902B88;
    border-radius: 12px;
    background: #FCFBF8;
    padding: 2.25rem;
    text-align: center;
    transition: all 0.3s ease;
    cursor: pointer;
    margin-top: 0.5rem;
  }
  .custom-file-upload:hover {
    border-color: #C9902B;
    background: #fdfcf9;
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(201,144,43,0.06);
  }
  .custom-file-upload input[type="file"] {
    position: absolute;
    inset: 0;
    opacity: 0;
    width: 100%;
    height: 100%;
    cursor: pointer;
  }
  .custom-file-upload label {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 0.75rem;
    color: var(--text-mid);
    font-size: 0.9rem;
    pointer-events: none;
  }
  .custom-file-upload .upload-icon {
    font-size: 2.25rem;
    color: #C9902B;
  }

  /* Form Control Refinements */
  .form-control {
    border: 1.5px solid #e5e7eb;
    border-radius: 8px;
    padding: 0.75rem 1rem;
    font-size: 0.95rem;
    transition: all 0.2s ease;
  }
  .form-control:focus {
    border-color: #C9902B;
    box-shadow: 0 0 0 3px rgba(201,144,43,0.12);
    background: #fff;
  }

  /* Settings Section Container */
  .settings-section-card {
    background: #ffffff;
    border: 1px solid var(--border-color);
    border-radius: 16px;
    padding: 2.5rem;
    box-shadow: 0 10px 30px rgba(13,27,46,0.02);
  }
</style>

<div class="admin-topbar">
  <h1>Global Site Settings</h1>
  <a class="admin-btn admin-btn-outline" href="index.php">← Dashboard</a>
</div>

<?php if ($flashOk !== ''): ?>
  <div class="admin-alert admin-alert-ok"><?= h($flashOk) ?></div>
<?php endif; ?>
<?php if ($flashErr !== ''): ?>
  <div class="admin-alert admin-alert-error"><?= h($flashErr) ?></div>
<?php endif; ?>

<!-- Tabs Navigation -->
<div class="settings-tabs">
  <button type="button" class="tab-btn active" onclick="switchTab(event, 'general')">⚙️ General & Modules</button>
  <button type="button" class="tab-btn" onclick="switchTab(event, 'branding')">🎨 Icons & Branding</button>
  <button type="button" class="tab-btn" onclick="switchTab(event, 'contact')">📞 Contact Information</button>
  <button type="button" class="tab-btn" onclick="switchTab(event, 'social')">🌐 Social Media Links</button>
</div>

<div class="admin-panel" style="max-width: 800px; margin-top: 1rem;">
  <form method="post" enctype="multipart/form-data" class="admin-form">
    
    <!-- GENERAL TAB -->
    <div id="general" class="tab-panel active">
      <div class="settings-section-card">
        <h3 style="margin-bottom:0.5rem; font-family:'Source Serif 4', serif; font-size:1.4rem; color:var(--primary-color);">General Configurations</h3>
        <p style="color:var(--text-light); font-size:0.88rem; margin-bottom:2rem;">Configure dynamic visibility of modular sections on the public site layout.</p>
        
        <div class="switch-container">
          <label class="switch">
            <input type="checkbox" name="enable_map" id="enable_map" value="1" <?= $enable_map ? 'checked' : '' ?>>
            <span class="slider"></span>
          </label>
          <div style="cursor:pointer;" onclick="document.getElementById('enable_map').click()">
            <div style="font-weight:600; font-size:1rem; color:var(--primary-color);">Enable Constituency Map Section</div>
            <div style="font-size:0.8rem; color:var(--text-light);">Toggles rendering of the Ward projects map on Home and Work as MP page layouts.</div>
          </div>
        </div>
      </div>
    </div>

    <!-- BRANDING TAB -->
    <div id="branding" class="tab-panel">
      <div class="settings-section-card">
        <h3 style="margin-bottom:0.5rem; font-family:'Source Serif 4', serif; font-size:1.4rem; color:var(--primary-color);">Branding & Shortcut Icons</h3>
        <p style="color:var(--text-light); font-size:0.88rem; margin-bottom:2rem;">Upload favicon and mobile touch shortcuts for premium look and feel.</p>
        
        <div style="display:flex; flex-direction:column; gap:2.5rem;">
          <!-- Favicon -->
          <div>
            <label class="form-label" style="font-weight:600; display:block; margin-bottom:0.75rem; color:var(--primary-color);">Browser Tab Favicon</label>
            <?php if ($favicon !== ''): ?>
              <div style="display:flex; align-items:center; gap:1.5rem; margin-bottom:1.25rem; background:#FCFBF8; padding:1rem; border-radius:10px; border:1px solid var(--border-color);">
                <img src="<?= h(asset_public_url($favicon)) ?>" alt="Favicon" style="width:32px; height:32px; object-fit:contain; background:#fff; border:1px solid #ddd; padding:4px; border-radius:4px;">
                <div style="flex:1;">
                  <div style="font-size:0.85rem; font-weight:600;">Active Favicon File</div>
                  <div style="font-size:0.75rem; color:var(--text-light); word-break:break-all;"><?= h($favicon) ?></div>
                </div>
                <button type="submit" name="delete_favicon" value="1" class="admin-btn admin-btn-outline" style="font-size:0.75rem; color:var(--red-accent); border-color:rgba(184,64,64,0.25);" onclick="return confirm('Remove Favicon?')">Remove</button>
              </div>
            <?php endif; ?>
            <div class="custom-file-upload">
              <input type="file" name="favicon_file" id="favicon_file" accept=".ico,.png,.jpg,.jpeg,.gif,.webp" onchange="updateFileLabel(this, 'favicon-lbl')">
              <label for="favicon_file">
                <span class="upload-icon">📁</span>
                <span id="favicon-lbl" class="upload-text" style="font-weight:600;">Choose Favicon or drag it here</span>
                <span style="font-size:0.75rem; color:var(--text-light);">Supported formats: .ico, .png, .webp</span>
              </label>
            </div>
          </div>
          
          <!-- Webclip -->
          <div>
            <label class="form-label" style="font-weight:600; display:block; margin-bottom:0.75rem; color:var(--primary-color);">Webclip Icon (Apple Touch Shortcut)</label>
            <?php if ($webclip !== ''): ?>
              <div style="display:flex; align-items:center; gap:1.5rem; margin-bottom:1.25rem; background:#FCFBF8; padding:1rem; border-radius:10px; border:1px solid var(--border-color);">
                <img src="<?= h(asset_public_url($webclip)) ?>" alt="Webclip" style="width:54px; height:54px; object-fit:cover; background:#fff; border-radius:8px; border:1px solid #ddd;">
                <div style="flex:1;">
                  <div style="font-size:0.85rem; font-weight:600;">Active Webclip Shortcut Icon</div>
                  <div style="font-size:0.75rem; color:var(--text-light); word-break:break-all;"><?= h($webclip) ?></div>
                </div>
                <button type="submit" name="delete_webclip" value="1" class="admin-btn admin-btn-outline" style="font-size:0.75rem; color:var(--red-accent); border-color:rgba(184,64,64,0.25);" onclick="return confirm('Remove Webclip Icon?')">Remove</button>
              </div>
            <?php endif; ?>
            <div class="custom-file-upload">
              <input type="file" name="webclip_file" id="webclip_file" accept=".png,.jpg,.jpeg,.gif,.webp" onchange="updateFileLabel(this, 'webclip-lbl')">
              <label for="webclip_file">
                <span class="upload-icon">📱</span>
                <span id="webclip-lbl" class="upload-text" style="font-weight:600;">Choose Webclip Icon or drag it here</span>
                <span style="font-size:0.75rem; color:var(--text-light);">Recommended: 180x180 png</span>
              </label>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- CONTACT TAB -->
    <div id="contact" class="tab-panel">
      <div class="settings-section-card">
        <h3 style="margin-bottom:0.5rem; font-family:'Source Serif 4', serif; font-size:1.4rem; color:var(--primary-color);">Contact Details</h3>
        <p style="color:var(--text-light); font-size:0.88rem; margin-bottom:2rem;">Configure public email and address elements displayed across all footers.</p>
        
        <div class="form-group" style="margin-bottom:1.5rem;">
          <label for="contact_email" class="form-label" style="font-weight:600; color:var(--primary-color);">Contact Email</label>
          <input type="email" name="contact_email" id="contact_email" value="<?= h($contact_email) ?>" class="form-control" required>
        </div>
        
        <div class="form-group" style="margin-bottom:1.5rem;">
          <label for="contact_phone" class="form-label" style="font-weight:600; color:var(--primary-color);">Contact Phone Number</label>
          <input type="text" name="contact_phone" id="contact_phone" value="<?= h($contact_phone) ?>" class="form-control" required>
        </div>
        
        <div class="form-group">
          <label for="contact_address" class="form-label" style="font-weight:600; color:var(--primary-color);">Office Address</label>
          <textarea name="contact_address" id="contact_address" rows="3" class="form-control" required style="resize:vertical; font-family:inherit;"><?= h($contact_address) ?></textarea>
        </div>
      </div>
    </div>

    <!-- SOCIAL TAB -->
    <div id="social" class="tab-panel">
      <div class="settings-section-card">
        <h3 style="margin-bottom:0.5rem; font-family:'Source Serif 4', serif; font-size:1.4rem; color:var(--primary-color);">Social Profile Connections</h3>
        <p style="color:var(--text-light); font-size:0.88rem; margin-bottom:2rem;">Connect political and office socials to the respective footer links.</p>
        
        <div class="form-group" style="margin-bottom:1.5rem;">
          <label for="social_facebook" class="form-label" style="font-weight:600; color:var(--primary-color);">Facebook Profile URL</label>
          <input type="url" name="social_facebook" id="social_facebook" value="<?= h($social_facebook) ?>" class="form-control">
        </div>
        
        <div class="form-group" style="margin-bottom:1.5rem;">
          <label for="social_youtube" class="form-label" style="font-weight:600;">YouTube Profile/Hashtag URL</label>
          <input type="url" name="social_youtube" id="social_youtube" value="<?= h($social_youtube) ?>" class="form-control">
        </div>
        
        <div class="form-group" style="margin-bottom:1.5rem;">
          <label for="social_instagram" class="form-label" style="font-weight:600;">Instagram Account URL</label>
          <input type="url" name="social_instagram" id="social_instagram" value="<?= h($social_instagram) ?>" class="form-control">
        </div>
        
        <div class="form-group">
          <label for="social_twitter" class="form-label" style="font-weight:600;">X (formerly Twitter) Profile URL</label>
          <input type="url" name="social_twitter" id="social_twitter" value="<?= h($social_twitter) ?>" class="form-control">
        </div>
      </div>
    </div>
    
    <!-- SAVE BUTTON -->
    <div style="margin-top: 2rem;">
      <button type="submit" class="admin-btn" style="width:100%; padding:1.1rem; font-size:1.05rem; font-weight:600; border-radius:10px; background:var(--gold-gradient); color:#000 !important; cursor:pointer; border:none; outline:none; text-align:center;">Save All Configurations</button>
    </div>

  </form>
</div>

<script>
  function switchTab(evt, tabId) {
    // Hide all panels
    const panels = document.querySelectorAll('.tab-panel');
    panels.forEach(p => p.classList.remove('active'));
    
    // Deactivate all buttons
    const btns = document.querySelectorAll('.tab-btn');
    btns.forEach(b => b.classList.remove('active'));
    
    // Show active panel & button
    document.getElementById(tabId).classList.add('active');
    evt.currentTarget.classList.add('active');
  }

  function updateFileLabel(input, labelId) {
    const label = document.getElementById(labelId);
    if (input.files && input.files[0]) {
      label.textContent = "✓ Selected: " + input.files[0].name;
      label.style.color = "#C9902B";
    } else {
      label.textContent = "Choose file or drag it here";
      label.style.color = "inherit";
    }
  }
</script>

<?php require __DIR__ . '/inc/layout_end.php'; ?>
