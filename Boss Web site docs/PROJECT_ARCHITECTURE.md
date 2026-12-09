# Project Architecture & Technical Reference

This document details the internal architecture, directory structure, core PHP modules, database schema, frontend features, and technical behavior of the **Thiru. Dayanidhi Maran — Official MP Website & CMS** (`Boss_website`).

---

## 1. Tech Stack Overview

| Layer | Technology / Details |
| :--- | :--- |
| **Backend** | PHP 8.x (strict types enabled via `declare(strict_types=1)`), PDO MySQL |
| **Database** | MySQL / MariaDB (`utf8mb4` character set) |
| **Web Server** | Apache (`mod_rewrite` used via `.htaccess` for `robots.txt`) |
| **Frontend** | Server-rendered HTML5, embedded CSS3 (custom properties, responsive grids), Vanilla JavaScript |
| **Typography** | Google Fonts (`Fjalla One`, `Instrument Sans`, `Public Sans`, `Source Serif 4`) |
| **Translation (Optional)** | Google Translate Widget + DB-driven `cms_translations` overrides |
| **Admin Panel** | Custom session-authenticated PHP CMS (`/admin/`) |

---

## 2. Directory & File Map

```text
Boss_website/
├── .htaccess                        # Apache rewrite rule: /robots.txt -> robots.php
├── index.php                        # Public Home page (Hero, About, Stats, Reach MP, Map, Initiatives, News, Speeches, Press, Sports, Testimonials, Contact)
├── about-us.php                     # Public About Us page (Biography, Recognized Work, Sports Wing, Beyond Parliament, Voices of Trust, Legacy)
├── work-as-MP.php                   # Public Work as MP page (Constituency Map, Featured Projects filterable grid)
├── speeches.php                     # Public Speeches page (Featured speech + slider of all Parliament speeches)
├── portfolio.php                    # Public Portfolio page
├── press_kit.php                    # Public Press Kit & Media Usage Guidelines page
├── project-detail.php               # Dynamic detail page (?id=<cms_content.id>) with hero, split body, and gallery
├── contact-us.php                   # Public Contact page
├── contact_submit.php               # JSON POST endpoint saving contact form submissions to MySQL
├── robots.php                       # Serves dynamic robots.txt from seo_global table
├── seed_map_data.php                # CLI/Web utility script that resets and seeds sample map_projects rows
│
├── includes/
│   ├── bootstrap.php                # Loads config.php, db.php, cms.php, seo.php
│   ├── config.php                   # Defines ROOT_PATH, dynamic SITE_BASE, DB_* constants, ADMIN_SESSION_NAME
│   ├── db.php                       # Singleton PDO connection factory: db()
│   ├── cms.php                      # CMS query helpers, URL helpers, map data builder, settings getter/setter
│   ├── seo.php                      # SEO metadata, Open Graph, Twitter Cards, JSON-LD, GTM & FB Pixel renderers
│   └── partials/
│       ├── header.php               # Shared top navigation bar & slide-out mobile menu
│       └── footer.php               # Shared footer, dynamic social/contact info, Google Translate + override JS
│
├── admin/
│   ├── bootstrap.php                # Starts named session (boss_admin_sess), auth guard helpers
│   ├── login.php                    # Admin authentication form (password_verify against admin_users)
│   ├── logout.php                   # Destroys admin session and redirects to login.php
│   ├── index.php                    # Admin Dashboard (stats + quick module cards)
│   ├── content_manager.php          # Unified CRUD engine for all 12 cms_content modules + Visual SVG Map Picker
│   ├── manage_hero_banners.php      # Module wrapper: hero_banners
│   ├── manage_featured_initiatives.php # Module wrapper: featured_initiatives
│   ├── manage_in_the_news.php       # Module wrapper: in_the_news
│   ├── manage_speeches.php          # Module wrapper: speeches
│   ├── manage_press_release.php     # Module wrapper: press_release
│   ├── manage_sports_wing.php       # Module wrapper: sports_wing
│   ├── manage_video_testimonials.php# Module wrapper: video_testimonials
│   ├── manage_recognized_work.php   # Module wrapper: recognized_work
│   ├── manage_beyond_parliament.php # Module wrapper: beyond_parliament
│   ├── manage_voices_trust.php      # Module wrapper: voices_trust
│   ├── manage_featured_projects.php # Module wrapper: featured_projects
│   ├── manage_map_projects.php      # Module wrapper: map_projects (includes Map Enable/Disable toggle)
│   ├── manage_translations.php      # CRUD manager for Tamil translation overrides (cms_translations)
│   ├── contact_submissions.php      # Inbox to view contact form submissions and update status
│   ├── seo_dashboard.php            # Global SEO, analytics/pixel IDs, robots.txt, and per-page SEO overview
│   ├── edit_page_seo.php            # Per-page SEO editor with live SERP preview & score calculator
│   ├── site_settings.php            # Tabbed settings (Map visibility toggle, Favicon/Webclip, Contact, Socials)
│   ├── assets/
│   │   └── admin.css                # Admin panel styling
│   └── inc/
│       ├── layout_start.php         # Admin sidebar navigation & HTML header
│       └── layout_end.php           # Admin closing wrapper tags
│
├── database/
│   ├── schema.sql                   # Full database structure and seed data dump
│   ├── install.php                  # One-time web installer (creates DB, runs schema.sql, creates admin user)
│   └── migrate_seo.php              # Web migration tool for seo_global and seo_pages tables/columns
│
└── Boss Website Assets/             # Static assets & CMS upload storage
    ├── About us/                    # Static portraits & background patterns
    ├── Home/                        # Home page static assets (including Hero/Mobile/hero_vid.mp4)
    ├── Speeches/                    # Speech thumbnails & Speeches.zip
    ├── social icons/                # Social icon assets
    ├── beyond_parliament/           # CMS uploads for beyond_parliament
    ├── featured_initiatives/        # CMS uploads for featured_initiatives
    ├── featured_projects/           # CMS uploads for featured_projects
    ├── hero_banners/                # CMS uploads for hero_banners
    ├── map_projects/                # CMS uploads for map_projects
    ├── recognized_work/             # CMS uploads for recognized_work
    ├── sports_wing/                 # CMS uploads for sports_wing
    └── settings/                    # Created automatically on favicon/webclip upload
```

---

## 3. Core Backend Systems

### 3.1 Configuration & Dynamic Base Path (`includes/config.php`)
- **`ROOT_PATH`**: Resolved to the repository root with forward slashes (`str_replace('\\', '/', dirname(__DIR__))`).
- **`SITE_BASE`**: Automatically calculated by comparing `ROOT_PATH` against `$_SERVER['DOCUMENT_ROOT']`.
  - If deployed inside a subfolder (e.g., `http://localhost/boss_web_home/Boss_website`), `SITE_BASE` becomes `/boss_web_home/Boss_website`.
  - If deployed at a domain root (e.g., `https://example.com`), `SITE_BASE` becomes `''` (empty string).
- **Database Constants**:
  - `DB_HOST` (default `127.0.0.1`)
  - `DB_NAME` (default `boss_web_home`)
  - `DB_USER` (default `root`)
  - `DB_PASS` (default `''`)
  - `DB_CHARSET` (`utf8mb4`)
- **Session**: `ADMIN_SESSION_NAME` is set to `'boss_admin_sess'`.

### 3.2 Database Connection (`includes/db.php`)
- `db(): PDO` returns a static singleton `PDO` instance using `ERRMODE_EXCEPTION` and `FETCH_ASSOC`.

### 3.3 CMS Helper Layer (`includes/cms.php`)
Key functions:
- `cms_modules()`: Returns the 12 registered `cms_content` module keys and labels.
- `site_url(string $path = '')`: Builds relative root URLs prefixed by `SITE_BASE`.
- `asset_public_url(?string $relativePath)`: Normalizes backslashes and prefixes `SITE_BASE`.
- `cms_list(string $module, ?int $limit = null, bool $activeOnly = true)`: Queries `cms_content` ordered by `sort_order ASC, id ASC`. Fails safely by returning `[]` on DB error.
- `cms_list_featured_first(string $module, ?int $limit = null)`: Orders by `is_featured DESC, sort_order ASC, id ASC`.
- `cms_latest(string $module)`: Returns the most recent active entry by `published_on DESC, id DESC`.
- `cms_one(string $module, int $id)`: Fetches a single record by module and ID.
- `cms_featured_by_flag(string $module)`: Fetches the first active item with `is_featured = 1`.
- `cms_translation_overrides()`: Returns `original_text => translated_text` map from `cms_translations WHERE is_active = 1`.
- `cms_map_data()`: Builds the nested period → constituency → projects JSON structure used by the interactive Chennai Central map on `index.php` and `work-as-MP.php`.
- `cms_setting_get(string $key, string $default = '')` and `cms_setting_set(string $key, string $val)`: Read/write key-value pairs in `site_settings`.
- `h(?string $s)`: HTML-escapes output using `ENT_QUOTES | ENT_SUBSTITUTE`, UTF-8.

### 3.4 SEO & Analytics Engine (`includes/seo.php`)
- `seo_global_settings()`: Reads row `id = 1` from `seo_global`.
- `seo_page_settings(string $slug)`: Reads per-page overrides from `seo_pages` by `page_slug`.
- `seo_render_meta_tags(string $pageSlug, string $defaultTitle, string $defaultDescription)`:
  - Renders dynamic Favicon (`site_favicon`) and Apple Touch Webclip (`site_webclip`) from `site_settings`.
  - Renders `<title>`, meta `description`, `keywords`, `robots`, search console verification tags (Google, Bing, Yandex), `<link rel="canonical">`.
  - Renders Open Graph (`og:title`, `og:description`, `og:image`, `og:type`, `fb:app_id`) and Twitter Card tags.
  - Injects raw `<script type="application/ld+json">` schema if configured.
  - Injects Google Tag Manager (`google_tag_manager`) and Facebook Pixel (`facebook_pixel`) `<head>` snippets.
- `seo_render_gtm_noscript()` and `seo_render_fb_pixel_noscript()`: Called immediately after `<body>` on public pages.

---

## 4. Database Schema

The database `boss_web_home` contains **8 tables** defined in `database/schema.sql`:

1. **`admin_users`**
   - Columns: `id`, `username` (unique), `password_hash` (`password_hash()` bcrypt/default), `created_at`.
   - Default seeded user (via `install.php` / `schema.sql`): `admin`.

2. **`cms_content`**
   - Unified polymorphic content table storing all 12 CMS modules.
   - Core columns: `id`, `module`, `title`, `subtitle`, `excerpt`, `body`, `media_type` (`none|image|video`), `image_path`, `mobile_image_path`, `video_url`, `tag`, `link_url`, `year_label`, `published_on`, `is_featured`, `sort_order`, `is_active`, `created_at`, `updated_at`.
   - Map & Gallery extensions: `map_constituency`, `map_period`, `map_pin_x`, `map_pin_y`, `investment_label`, `beneficiaries_label`, `gallery_images` (JSON array of relative asset paths).
   - Indexed on `(module, is_active, sort_order)`.

3. **`cms_translations`**
   - Columns: `id`, `original_text`, `translated_text`, `is_active`, `created_at`.
   - Used by `footer.php` JavaScript (`TAMIL_OVERRIDES`) to replace specific English/Google-translated strings when Tamil mode (`ta`) is active.

4. **`contact_submissions`**
   - Active contact inbox table written by `contact_submit.php` and managed in `admin/contact_submissions.php`.
   - Columns: `id`, `name`, `phone`, `query_type`, `ward`, `message`, `status` (`new|read|replied|archived`), `ip_address`, `created_at`.

5. **`contact_messages`**
   - Legacy/unused contact table present in `schema.sql` (`name`, `phone`, `email`, `subject`, `message`, `created_at`). Current forms submit to `contact_submit.php` -> `contact_submissions`.

6. **`seo_global`**
   - Single-row (`id = 1`) global SEO configuration: `site_title`, `site_tagline`, verification codes, `google_analytics_id`, `google_tag_manager`, `facebook_pixel`, `global_canonical_url`, `social_image`, `facebook_app_id`, `twitter_site`, `twitter_creator`, `site_keywords`, `robots_txt`, `updated_at`.

7. **`seo_pages`**
   - Per-page SEO configurations keyed by unique `page_slug`.
   - Default seeded slugs: `index`, `about-us`, `speeches`, `portfolio`, `work-as-MP`, `press_kit`, `Contact-us`.
   - Stores title/description, keywords, robots directive, `sitemap_indexing`, canonical URL, OG tags, Twitter tags, search snippet fields, `jsonld_schema`, `focus_keyphrase`, `secondary_keywords`, `seo_score`.

8. **`site_settings`**
   - Key-value configuration store (`setting_key` unique, `setting_value` longtext).
   - Active keys used by `admin/site_settings.php`, `includes/seo.php`, `includes/partials/footer.php`, `index.php`, `work-as-MP.php`:
     - `enable_map` (`'1'` or `'0'`)
     - `site_favicon`
     - `site_webclip`
     - `contact_email`, `contact_phone`, `contact_address`
     - `social_facebook`, `social_youtube`, `social_instagram`, `social_twitter`
   - Also contains legacy JSON seed keys (`site`, `hero`, `stats`, `about`, `initiatives`, `news`, `speeches`, `press`, `testimonials`, `contact`) from initial project scaffolding.

---

## 5. Public Pages & Behavior

| Page File | SEO Slug | Dynamic CMS Modules / Settings Used | Key Features |
| :--- | :--- | :--- | :--- |
| `index.php` | `index` | `featured_initiatives`, `in_the_news`, `speeches`, `sports_wing`, `video_testimonials`, `map_projects`, `enable_map` | Video hero with knockout title, About + animated SVG signature, stats bar, Reach MP card, toggleable interactive SVG constituency map, carousels, inline contact form (`contact_submit.php`). |
| `about-us.php` | `about-us` | `in_the_news`, `recognized_work`, `sports_wing`, `beyond_parliament`, `voices_trust` | Political biography, awards/recognition cards, Sports Wing showcase, personal life carousel, constituency testimonials. |
| `work-as-MP.php` | `work-as-MP` | `featured_projects`, `map_projects`, `enable_map` | Toggleable interactive constituency map, filterable project grid linking to `project-detail.php?id=<id>`, share URLs. |
| `speeches.php` | `speeches` | `speeches` | Displays featured speech (`is_featured = 1` first, else latest) + horizontal slider of all active speeches with external Sansad/video links & share buttons. |
| `portfolio.php` | `portfolio` | Global SEO + shared header/footer | Static ministerial & constituency portfolio showcase. |
| `press_kit.php` | `press_kit` | Global SEO + shared header/footer | Press kit summary & media usage guidelines. *(Note: download buttons are currently UI placeholders without wired file downloads.)* |
| `project-detail.php` | `project_detail` | `cms_content` by `$_GET['id']` | Renders hero banner (`image_path`), category pill, title, splits `body` paragraphs around a middle large gallery banner (`gallery_images[0]`), and displays remaining gallery images below. Redirects to `work-as-MP.php` if missing/inactive. |
| `contact-us.php` | `Contact-us` | Global SEO + `site_settings` (via footer) | Contact details + form submitting via `fetch()` to `contact_submit.php`. |
| `robots.php` | N/A | `seo_global.robots_txt` | Accessed at `/robots.txt` via `.htaccess`; outputs custom `robots_txt` or default `User-agent: *\nDisallow:`. |

---

## 6. Important Implementation Notes & Caveats

1. **Home Hero Section Override**: Although `index.php` line 9 fetches `$cmsHero = cms_list('hero_banners', 10)` and `admin/manage_hero_banners.php` exists in the admin panel, lines 2338–2346 of `index.php` currently hardcode the hero video path to `Boss Website Assets/Home/Hero/Mobile/hero_vid.mp4`. To make the hero dynamic again via Admin, update that block in `index.php` to read from `$cmsHero`.
2. **Language Toggle Visibility**: In `includes/partials/header.php`, both desktop (`#langToggle`) and mobile (`#langToggleMobile`) language switcher buttons are wrapped in `<?php if (false): ... ?>` (disabled in the UI). The underlying Google Translate script and `cms_translations` override engine remain active in `includes/partials/footer.php`.
3. **Interactive Map Toggle**: The Constituency Map section on both `index.php` and `work-as-MP.php` is hidden by default (`enable_map = '0'`) unless enabled in **Admin → Site Settings** or **Admin → Map Projects → Enable Map Section**.
4. **Contact Form Endpoint**: `contact_submit.php` validates that `name` and `message` are non-empty and stores records in `contact_submissions`. It does not currently send SMTP emails; submissions are reviewed in `admin/contact_submissions.php`.
5. **Security & Hardening Notes**:
   - Admin routes use `admin_require_login()`, which redirects unauthenticated users to `admin/login.php`.
   - `admin/content_manager.php` allows HTML in the `body` field (`project-detail.php` outputs HTML when `</p>` is detected in `body`), and `includes/seo.php` outputs raw `jsonld_schema`, `google_tag_manager`, and `facebook_pixel` IDs—ensure admin accounts are restricted to trusted personnel and change the default `Admin@2026` password immediately after installation.
   - Forms in `/admin/` do not use CSRF tokens; avoid exposing `database/install.php`, `database/migrate_seo.php`, or `seed_map_data.php` on a public production server.
