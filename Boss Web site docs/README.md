# Thiru. Dayanidhi Maran — Official MP Website & Custom CMS

Official constituency website and custom PHP/MySQL Content Management System for **Thiru. Dayanidhi Maran** (Member of Parliament, Chennai Central).

---

## Documentation Index

Every part of this project — from architecture and database design to day-to-day CMS editing and production server deployment — is documented step-by-step in the guides below:

| Guide | Purpose |
| :--- | :--- |
| **[Project Architecture & Technical Reference](PROJECT_ARCHITECTURE.md)** | Full codebase map, `includes/` backend helpers, 8-table MySQL schema, public pages, SEO engine, and known technical notes. |
| **[Admin Panel & Content Management Guide](ADMIN_AND_CONTENT_GUIDE.md)** | Step-by-step walkthrough for all 12 CMS modules, Visual SVG Map Pin Picker, Translation Overrides, Contact Inbox, SEO Dashboard, and Site Settings. |
| **[Complete Deployment Guide](DEPLOYMENT_GUIDE.md)** | End-to-end setup & deployment instructions for Local XAMPP, Shared Hosting (cPanel / Hostinger), Linux VPS (Ubuntu + Apache2 + MariaDB + SSL), PHP limits, security hardening, and troubleshooting. |

---

## Key Features

- **Public Constituency Website**:
  - **Home (`index.php`)**: Full-bleed video hero with knockout typography, About & animated SVG signature, key impact metrics, Reach MP section, toggleable Interactive Constituency Map, Featured Initiatives, In the News, Parliament Speeches, Sports Wing, Video Testimonials, and inline Contact Form.
  - **About Us (`about-us.php`)**: Biography, Recognized Work / Awards, Sports Wing, Beyond the Parliament, Voices That Trust Him, and Legacy.
  - **Work as MP (`work-as-MP.php`)**: Toggleable interactive ward-by-ward map + filterable Featured Projects grid.
  - **Project Detail (`project-detail.php`)**: Dynamic detail pages (`?id=<id>`) with hero banner, split narrative layout, and multi-image project gallery.
  - **Speeches (`speeches.php`)**: Highlighted featured speech + interactive slider of Parliament speeches with share links.
  - **Portfolio (`portfolio.php`)**, **Press Kit (`press_kit.php`)**, and **Contact Us (`contact-us.php`)**.
- **Custom Admin CMS (`/admin/`)**:
  - Session-authenticated dashboard managing 12 modular content types (`cms_content`).
  - Interactive SVG **Visual Pin Picker** (`739 × 566` Chennai Central grid) for placing projects by constituency and Lok Sabha term.
  - **Contact Submissions Inbox** with workflow statuses (`new`, `read`, `replied`, `archived`).
  - **PRO SEO Dashboard** managing global tags, Google/Bing/Yandex verification, GTM, GA4, Facebook Pixel, dynamic `robots.txt`, Open Graph/Twitter cards, JSON-LD schema, and live SERP previews with SEO scoring.
  - **Global Site Settings** for toggling the Constituency Map, uploading Favicon & Apple Touch Webclip icons, and editing footer contact & social links.
  - **Tamil Translation Overrides** (`cms_translations`) for refining Google Translate output when Tamil mode is enabled.

---

## Tech Stack & Requirements

- **Backend**: PHP 8.1+ (tested on PHP 8.2.12) with `pdo_mysql`, `mbstring`, `json`, `fileinfo`
- **Database**: MySQL 5.7+ / MariaDB 10.4+ (`utf8mb4`)
- **Web Server**: Apache 2.4+ with `mod_rewrite` enabled (`.htaccess` rewrites `/robots.txt` → `robots.php`)
- **Frontend**: Server-rendered HTML5/CSS3 + Vanilla JavaScript (no Node/npm build step required)

---

## Quick Start (Local XAMPP)

1. **Clone / Place Files** into your XAMPP web root:
   ```text
   C:\xampp\htdocs\boss_web_home\Boss_website\
   ```
2. **Start Services**: Open XAMPP Control Panel and start **Apache** and **MySQL**.
3. **Check Database Config** in `includes/config.php`:
   - Default values: `DB_HOST = '127.0.0.1'`, `DB_NAME = 'boss_web_home'`, `DB_USER = 'root'`, `DB_PASS = ''`.
4. **Install Database**:
   - Open `http://localhost/boss_web_home/Boss_website/database/install.php` and click **Create database & tables** *(or manually import `database/schema.sql` in phpMyAdmin)*.
   - *(Optional)* Run `http://localhost/boss_web_home/Boss_website/database/migrate_seo.php` to verify all SEO schema columns.
5. **Access the Site**:
   - **Public Site**: `http://localhost/boss_web_home/Boss_website/`
   - **Admin Panel**: `http://localhost/boss_web_home/Boss_website/admin/login.php`
   - **Default Admin Credentials**: `admin` / `Admin@2026` *(change immediately in production)*.

For full production deployment instructions (cPanel/Hostinger, Ubuntu VPS, large file upload limits, SSL, and security hardening), follow the **[Complete Deployment Guide](DEPLOYMENT_GUIDE.md)**.
