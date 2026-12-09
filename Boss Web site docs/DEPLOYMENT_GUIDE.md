# Complete Deployment Guide

This guide provides step-by-step instructions to run **Boss_website** locally (XAMPP) and deploy it to production (Shared Hosting / cPanel / Hostinger or a Linux VPS with Apache & SSL).

---

## 1. Server Requirements

| Requirement | Minimum / Recommended | Notes |
| :--- | :--- | :--- |
| **PHP** | PHP 8.1+ (tested on PHP 8.2.12) | `declare(strict_types=1)` and `str_contains()` / `str_starts_with()` are used (requires PHP 8.0+). |
| **PHP Extensions** | `pdo_mysql`, `mbstring`, `json`, `fileinfo` | Required for PDO database access, UTF-8/Tamil text, JSON encoding, and uploads. |
| **Database** | MariaDB 10.4+ or MySQL 5.7+ / 8.0+ | `utf8mb4` character set (`utf8mb4_unicode_ci` / `utf8mb4_general_ci`). |
| **Web Server** | Apache 2.4+ with `mod_rewrite` | Required so `.htaccess` routes `/robots.txt` to `robots.php`. |
| **Disk Space** | ~500 MB+ recommended | Current repository + assets is ~368 MB (`Boss Website Assets/` includes large images & `hero_vid.mp4` at 57.8 MB). |

---

## 2. Pre-Deployment Checklist (Before Uploading)

Before deploying from your local workspace to any server, verify these critical items:

1. **Check Git Status & Untracked Files**:
   - Several runtime files and uploaded media inside `Boss Website Assets/` (for example, `admin/site_settings.php`, `project-detail.php`, `Boss Website Assets/featured_initiatives/*`, `Boss Website Assets/map_projects/*`, `Boss Website Assets/featured_projects/*`, `Boss Website Assets/recognized_work/*`, `Boss Website Assets/beyond_parliament/*`, `Boss Website Assets/sports_wing/*`) may be untracked in Git.
   - If you deploy via **Git**, ensure all required files and assets are committed/pushed (or transfer `Boss Website Assets/` separately via SFTP/SCP/File Manager).
   - Commit `9818c22` noted large video files; verify that `Boss Website Assets/Home/Hero/Mobile/hero_vid.mp4` (~57.8 MB) is present on the target server, as the Home page hero video depends on it.
2. **Prepare Production Database Credentials**:
   - Note down your target `DB_HOST`, `DB_NAME`, `DB_USER`, and `DB_PASS` for `includes/config.php`.
3. **Export Latest Database (If Moving Existing Local Content)**:
   - If you have added new CMS items or SEO entries locally beyond `database/schema.sql`, export a fresh SQL dump from phpMyAdmin (`boss_web_home` database) before deploying.

---

## 3. Local Development Setup (XAMPP on Windows)

Follow these steps to run the project on a local machine:

### Step 1: Install & Start XAMPP
1. Install XAMPP (PHP 8.2+ & MariaDB).
2. Open **XAMPP Control Panel** and click **Start** on both **Apache** and **MySQL**.

### Step 2: Place Project Files
Place the repository inside `htdocs`:
```text
C:\xampp\htdocs\boss_web_home\Boss_website\
```
*(Because `includes/config.php` calculates `SITE_BASE` dynamically from `$_SERVER['DOCUMENT_ROOT']`, placing it at `htdocs/boss_web_home/Boss_website` automatically sets `SITE_BASE` to `/boss_web_home/Boss_website`.)*

### Step 3: Verify `includes/config.php`
Open `includes/config.php` and confirm the local database settings:
```php
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'boss_web_home');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');
```

### Step 4: Create & Seed the Database
Choose **either** Method A or Method B:

- **Method A — Web Installer (Fastest)**:
  1. Visit `http://localhost/boss_web_home/Boss_website/database/install.php`.
  2. Click **Create database & tables**.
  3. This creates `boss_web_home`, imports `database/schema.sql`, and creates admin user `admin` / `Admin@2026`.
  4. *(Optional)* Visit `http://localhost/boss_web_home/Boss_website/database/migrate_seo.php` and click **Run Migration** to ensure all SEO columns exist.

- **Method B — phpMyAdmin Manual Import**:
  1. Open `http://localhost/phpmyadmin`.
  2. Create a new database named `boss_web_home` with collation `utf8mb4_unicode_ci`.
  3. Select `boss_web_home` → **Import** → choose `database/schema.sql` → click **Import**.

### Step 5: Verify Local Site & Admin
- **Public Site**: `http://localhost/boss_web_home/Boss_website/`
- **Admin Login**: `http://localhost/boss_web_home/Boss_website/admin/login.php` (Default: `admin` / `Admin@2026`)
- **Robots.txt**: `http://localhost/boss_web_home/Boss_website/robots.txt`

---

## 4. Production Deployment: Shared Hosting (cPanel / Hostinger)

### Step 1: Create MySQL Database & User
1. Log in to **cPanel** or **Hostinger hPanel** → **Databases / MySQL Databases**.
2. Create a new database (e.g., `u123456_boss_web`).
3. Create a new MySQL user with a strong password (e.g., `u123456_boss_usr`).
4. Assign the user to the database with **ALL PRIVILEGES**.

### Step 2: Import Database Schema
1. Open **phpMyAdmin** from your hosting control panel.
2. Select your newly created database in the left sidebar.
3. Click **Import**, select `database/schema.sql` (or your updated local SQL export), and click **Go / Import**.
4. *(Optional)* If you want to verify SEO tables/columns after importing, upload `database/migrate_seo.php`, run it once in the browser, and then delete it.

### Step 3: Upload Application Files
1. Compress your project folder (or deploy via Git/SFTP) excluding `.git/`.
2. Upload the contents of `Boss_website/` into your domain's web root (usually `public_html/` for the main domain, or `public_html/subfolder/` if hosted in a subdirectory).
   - **Important**: Put `index.php`, `.htaccess`, `includes/`, `admin/`, `Boss Website Assets/`, etc. directly inside `public_html/` (not nested inside `public_html/Boss_website/` unless you want `/Boss_website` in the URL).
   - Ensure hidden files like `.htaccess` are included and visible in File Manager.
3. Verify that `Boss Website Assets/Home/Hero/Mobile/hero_vid.mp4` (57.8 MB) uploaded completely without truncation.

### Step 4: Configure Production Database (`includes/config.local.php`)
Do **not** put production database passwords in `includes/config.php` if you deploy via Git. Instead, create an untracked `includes/config.local.php` directly on the server (using `includes/config.local.example.php` as a template):
1. In **Hostinger hPanel → Files → File Manager**, open `public_html/includes/`.
2. Create a new file named `config.local.php` (gitignored by `.gitignore` so future Git deploys never overwrite it):
   ```php
   <?php
   declare(strict_types=1);

   define('DB_HOST', 'localhost'); // Or 127.0.0.1 if required by your host
   define('DB_NAME', 'uXXXXXXXXX_your_db_name');
   define('DB_USER', 'uXXXXXXXXX_your_db_user');
   define('DB_PASS', 'YOUR_STRONG_DB_PASSWORD');
   define('DB_CHARSET', 'utf8mb4');
   ```
*Note: `SITE_BASE` is computed automatically from `$_SERVER['DOCUMENT_ROOT']`. If your hosting uses symlinks or a reverse proxy where `DOCUMENT_ROOT` does not match `ROOT_PATH`, add `define('SITE_BASE', '');` inside `includes/config.local.php`.*

### Step 5: Set Directory Permissions & PHP Limits
1. Ensure `Boss Website Assets/` and all its subdirectories are writable by the web server (`0755` for directories, `0644` for files).
2. In cPanel/hPanel **PHP Configuration / MultiPHP INI Editor**, set:
   - `PHP Version`: **8.2** (or 8.1+)
   - `upload_max_filesize`: `64M` (CMS images in the repo are up to ~10.6 MB; hero video is ~57.8 MB)
   - `post_max_size`: `128M` (needed when uploading multiple gallery images at once)
   - `memory_limit`: `256M`
   - `max_execution_time`: `120`

### Step 6: Enable SSL (HTTPS)
1. Enable AutoSSL / Let's Encrypt in cPanel/hPanel so the site loads over `https://`.
2. Optionally add HTTPS redirect rules to `.htaccess` (see [Section 6](#6-apache-htaccess--https-configuration)).

---

## 5. Production Deployment: Linux VPS (Ubuntu + Apache2 + MariaDB)

### Step 1: Install Apache, PHP 8.2, and MariaDB
```bash
sudo apt update && sudo apt upgrade -y
sudo apt install -y apache2 mariadb-server php php-mysql php-mbstring php-xml php-curl libapache2-mod-php unzip
sudo a2enmod rewrite headers
sudo systemctl enable --now apache2 mariadb
```

### Step 2: Secure MariaDB & Create Database
```bash
sudo mysql_secure_installation
sudo mysql
```
Inside the MySQL prompt:
```sql
CREATE DATABASE boss_web_home CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'boss_user'@'localhost' IDENTIFIED BY 'STRONG_PASSWORD_HERE';
GRANT ALL PRIVILEGES ON boss_web_home.* TO 'boss_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

### Step 3: Deploy Files & Import SQL
1. Upload/clone the project to `/var/www/boss_website`:
   ```bash
   sudo mkdir -p /var/www/boss_website
   # Copy project files (including Boss Website Assets/) into /var/www/boss_website
   ```
2. Import the database schema:
   ```bash
   mysql -u boss_user -p boss_web_home < /var/www/boss_website/database/schema.sql
   ```
3. Update `/var/www/boss_website/includes/config.php` with `DB_HOST = '127.0.0.1'`, `DB_NAME = 'boss_web_home'`, `DB_USER = 'boss_user'`, `DB_PASS = 'STRONG_PASSWORD_HERE'`.

### Step 4: Configure Permissions
```bash
sudo chown -R www-data:www-data /var/www/boss_website
sudo find /var/www/boss_website -type d -exec chmod 755 {} \;
sudo find /var/www/boss_website -type f -exec chmod 644 {} \;
```

### Step 5: Configure PHP Upload Limits
Edit `/etc/php/8.2/apache2/php.ini` (adjust PHP version path if needed):
```ini
upload_max_filesize = 64M
post_max_size = 128M
memory_limit = 256M
max_execution_time = 120
```

### Step 6: Create Apache VirtualHost
Create `/etc/apache2/sites-available/boss_website.conf`:
```apache
<VirtualHost *:80>
    ServerName yourdomain.com
    ServerAlias www.yourdomain.com
    DocumentRoot /var/www/boss_website

    <Directory /var/www/boss_website>
        Options -Indexes +FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>

    ErrorLog ${APACHE_LOG_DIR}/boss_website_error.log
    CustomLog ${APACHE_LOG_DIR}/boss_website_access.log combined
</VirtualHost>
```
Enable the site and reload Apache:
```bash
sudo a2ensite boss_website.conf
sudo a2dissite 000-default.conf
sudo apache2ctl configtest
sudo systemctl reload apache2
```

### Step 7: Install Free SSL Certificate (Let's Encrypt)
```bash
sudo apt install -y certbot python3-certbot-apache
sudo certbot --apache -d yourdomain.com -d www.yourdomain.com
```

---

## 6. Apache `.htaccess` & HTTPS Configuration

The existing `.htaccess` contains:
```apache
<IfModule mod_rewrite.c>
RewriteEngine On
RewriteRule ^robots\.txt$ robots.php [L]
</IfModule>
```

For production, you can optionally expand `.htaccess` to force HTTPS, disable directory listing, and block direct access to `includes/` and `database/` SQL files:
```apache
Options -Indexes

<IfModule mod_rewrite.c>
RewriteEngine On

# Force HTTPS in production (skip on localhost)
RewriteCond %{HTTPS} !=on
RewriteCond %{HTTP_HOST} !^localhost [NC]
RewriteCond %{HTTP_HOST} !^127\.0\.0\.1 [NC]
RewriteRule ^ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]

# Dynamic robots.txt
RewriteRule ^robots\.txt$ robots.php [L]
</IfModule>

# Protect sensitive SQL/config files
<FilesMatch "\.(sql|md|log)$">
    Require all denied
</FilesMatch>
```
*(Test carefully after updating `.htaccess` to ensure your host supports `Require all denied`.)*

---

## 7. Post-Deployment Security Hardening (Mandatory)

Complete every item below immediately after deploying to production:

1. **Remove or Restrict Setup/Migration Scripts**:
   Delete these three files from the live server (or restrict access) so nobody can reset your database or re-seed test data:
   - `database/install.php`
   - `database/migrate_seo.php`
   - `database/schema.sql`
   - `seed_map_data.php`
2. **Change the Default Admin Password**:
   The seeded password in `schema.sql` / `install.php` is `Admin@2026`. Update it directly in MySQL using a PHP-generated `PASSWORD_DEFAULT` hash:
   - Generate a hash using PHP CLI:
     ```bash
     php -r "echo password_hash('YourNewStrongPassword!', PASSWORD_DEFAULT) . PHP_EOL;"
     ```
   - Update `admin_users` in MySQL/phpMyAdmin:
     ```sql
     UPDATE admin_users SET password_hash = '$2y$10$REPLACE_WITH_GENERATED_HASH' WHERE username = 'admin';
     ```
3. **Disable Error Display in Production**:
   In `php.ini` (or cPanel PHP settings), ensure `display_errors = Off` and `log_errors = On`.
4. **Update Global SEO Canonical URL**:
   Log in to `/admin/seo_dashboard.php` and set **Global Canonical URL** to `https://yourdomain.com` (no trailing slash), plus verify **Google Analytics / GTM / Verification** codes if needed.

---

## 8. Post-Deployment Verification Checklist

Test every route and feature after going live:

- [ ] **Home Page** (`/index.php`): Hero video (`hero_vid.mp4`) plays automatically, all sections load from MySQL, no broken images (`404`).
- [ ] **Navigation & Pages**: `about-us.php`, `work-as-MP.php`, `speeches.php`, `portfolio.php`, `press_kit.php`, `contact-us.php`.
- [ ] **Project Detail Page**: Click any initiative/project card → opens `project-detail.php?id=<id>` with hero image, body text, and gallery.
- [ ] **Contact Form**: Submit a test inquiry on `contact-us.php` → returns JSON `{ "ok": true }` and appears in **Admin → Contact submissions**.
- [ ] **Admin Login & Upload**: Log in to `/admin/login.php`, edit/create a test item with an image upload, verify the image saves to `Boss Website Assets/<module>/` and renders on the public page, then delete the test item.
- [ ] **Site Settings**: Check `/admin/site_settings.php` → verify Favicon, Contact details, Social URLs, and Constituency Map toggle (`enable_map`).
- [ ] **SEO & Robots**: Visit `https://yourdomain.com/robots.txt` and inspect page `<head>` tags (`<title>`, `meta description`, `og:*`, `canonical`).

---

## 9. Troubleshooting

| Issue | Likely Cause | Fix |
| :--- | :--- | :--- |
| **Broken CSS / images / links on subfolder or root** | `SITE_BASE` mismatch due to server symlinks or proxy | Hardcode `define('SITE_BASE', '');` (for root) or `define('SITE_BASE', '/subfolder');` in `includes/config.php`. |
| **`Database error. Run database/install.php first.` on Admin login** | Wrong DB credentials or `schema.sql` not imported | Verify `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS` in `includes/config.php` and confirm `admin_users` table exists. |
| **Image upload fails (`Could not move uploaded file` or silent failure)** | Directory permissions or PHP `upload_max_filesize` / `post_max_size` too small | Set `Boss Website Assets/` writable (`755` owned by `www-data`/web user) and raise `upload_max_filesize = 64M`, `post_max_size = 128M`. |
| **`/robots.txt` returns 404** | Apache `mod_rewrite` disabled or `AllowOverride All` not set | Enable `mod_rewrite` (`a2enmod rewrite`) and set `AllowOverride All` in Apache VirtualHost. |
| **Hero video doesn't play** | `Boss Website Assets/Home/Hero/Mobile/hero_vid.mp4` missing or blocked | Confirm the 57.8 MB `.mp4` file was uploaded completely and server serves `.mp4` with `video/mp4` MIME type. |
| **Constituency Map section not visible on Home / Work as MP** | Map toggle is turned off by default (`enable_map = '0'`) | Enable it in **Admin → Site Settings → General & Modules** or **Admin → Map Projects → Enable Map Section**. |
