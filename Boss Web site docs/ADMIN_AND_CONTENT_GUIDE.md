# Admin Panel & Content Management Guide

This guide walks through every section of the **Boss_website Admin CMS** (`/admin/`), explaining how to log in, manage content modules, configure the interactive constituency map, handle contact messages, and optimize SEO.

---

## 1. Accessing & Logging In

1. Open your browser and navigate to:
   - **Local**: `http://localhost/boss_web_home/Boss_website/admin/login.php`
   - **Production**: `https://yourdomain.com/admin/login.php`
2. Sign in with your administrator credentials:
   - Default created by `database/install.php`: Username `admin` / Password `Admin@2026`
   - *(Always change the default password on production servers — see [Deployment Guide](DEPLOYMENT_GUIDE.md#7-post-deployment-security-hardening).)*
3. After signing in, you are redirected to **Dashboard** (`admin/index.php`), which displays:
   - Count of **New contact messages** (`status = 'new'`)
   - Total **Content items** across all CMS modules
   - Quick-access cards for each CMS section, plus links to **SEO Dashboard** and **View public site**.

---

## 2. Managing Content Modules (`admin/content_manager.php`)

All 12 content sections share a unified CMS manager with list view, create/edit view, **Duplicate**, **Edit**, **Delete**, and **Sort Order** controls.

### 2.1 Available CMS Modules

| Sidebar Name | Admin File | `module` Key | Where It Appears |
| :--- | :--- | :--- | :--- |
| **Hero Banners** | `manage_hero_banners.php` | `hero_banners` | Home page hero *(Note: currently overridden by hardcoded video in `index.php`)* |
| **Featured Initiatives** | `manage_featured_initiatives.php` | `featured_initiatives` | Home page initiatives section & `project-detail.php?id=...` |
| **In the News** | `manage_in_the_news.php` | `in_the_news` | Home page & About Us page |
| **Speeches** | `manage_speeches.php` | `speeches` | Home page (top 3) & Speeches page (Featured + All Speeches slider) |
| **Press Release** | `manage_press_release.php` | `press_release` | Press release module in CMS |
| **Sports Wing** | `manage_sports_wing.php` | `sports_wing` | Home page slider & About Us page cards |
| **Video Testimonials** | `manage_video_testimonials.php` | `video_testimonials` | Home page testimonial carousel |
| **Recognized for Work** | `manage_recognized_work.php` | `recognized_work` | About Us page awards section |
| **Beyond Parliament** | `manage_beyond_parliament.php` | `beyond_parliament` | About Us page personal carousel |
| **Voices That Trust** | `manage_voices_trust.php` | `voices_trust` | About Us page constituency voices |
| **Featured Projects** | `manage_featured_projects.php` | `featured_projects` | Work as MP page filterable grid & `project-detail.php?id=...` |
| **Map Projects** | `manage_map_projects.php` | `map_projects` | Interactive Constituency Map on Home & Work as MP |

### 2.2 Step-by-Step: Creating or Editing an Item

1. Click any module in the left sidebar.
2. Click **+ New entry** (or click **Edit** next to an existing row).
3. Fill in the tabs (for modules with more than 5 fields, tabs are shown: **Content**, **Media & links**, **Map Settings**, **Publishing**):
   - **Content Tab**:
     - **Title** *(required)*: Headline, project name, person name, or speech title.
     - **Subtitle / Cost / Source**: Used for publication name (`The Hindu`), cost (`₹ 780 CR`), issuer, or location depending on the module.
     - **Tag / Category**: Category badge (e.g., `Infrastructure`, `Healthcare`, `Education`, `Roads & Connectivity`, `Parliament`, `Sports`).
       - *Tip for Speeches*: Tags containing `sport`, `health`, or `infra` automatically receive dedicated badge colors on `speeches.php`.
     - **Excerpt**: Short preview text shown on cards.
     - **Body**: Full article/project description. HTML `<p>...</p>` tags or line breaks are supported. On `project-detail.php`, paragraphs are automatically split around the first gallery image!
   - **Media & links Tab**:
     - **Media Type**: `image` (Image / thumbnail), `video` (uses Video URL), or `none`.
     - **Primary / Desktop Image Upload**: Allowed formats: `jpg`, `jpeg`, `png`, `gif`, `webp`, `mp4`. Stored in `Boss Website Assets/<module>/` with a randomized filename.
     - **Project Gallery Images** *(Featured Initiatives, Featured Projects, Map Projects)*: Upload multiple images at once. The first gallery image renders as a wide mid-article banner on `project-detail.php`, and subsequent images render in the **Project Gallery** grid. Existing gallery items can be removed individually by clicking `×`.
     - **Mobile Image**: Optional mobile-specific asset (e.g., for `hero_banners`).
     - **Video URL / External Link**: YouTube URL or external article/Sansad stream link.
   - **Map Settings Tab** *(Available for `map_projects`, `featured_projects`, `featured_initiatives`)*:
     - **Map Constituency**: Choose one of:
       - `annanagar` — Anna Nagar
       - `villivakkam` — Villivakkam
       - `egmore` — Egmore (SC)
       - `thousandlights` — Thousand Lights
       - `ct` — Chepauk-Triplicane
       - `harbour` — Harbour
     - **Map Period**:
       - `2024-present` (18th Lok Sabha · 2024 - Present)
       - `2019-2024` (17th Lok Sabha · 2019 - 2024)
       - `2014-2019` (16th Lok Sabha · 2014 - 2019)
       - `1999-2014` (14th & 15th Lok Sabha · 1999 - 2014)
     - **Visual Pin Picker**: Click anywhere on the interactive SVG map (`739 × 566` coordinate grid). It automatically populates **Pin X Coordinate**, **Pin Y Coordinate**, and auto-selects the matching **Map Constituency**.
     - **Investment Label** & **Beneficiaries Label**: Displayed on map project popups/cards (e.g., `₹11 Cr` and `35,000+`).
   - **Publishing Tab**:
     - **Year Label**: e.g., `2024–25` or `2006`.
     - **Published On**: Date (`YYYY-MM-DD`).
     - **Sort Order**: Lower numbers appear first (`0`, `1`, `2`...).
     - **Featured** (`is_featured`): Check to highlight (e.g., sets the featured hero speech on `speeches.php`).
     - **Active on website** (`is_active`): Uncheck to hide an item without deleting it.
4. Click **Save**.

### 2.3 Enabling / Disabling the Constituency Map
You can toggle the interactive map on/off for the public website in two ways:
- Go to **Map Projects** (`admin/manage_map_projects.php`) and click **Enable Map Section** / **Disable Map Section** in the top bar.
- Or go to **Site Settings** (`admin/site_settings.php`) → **General & Modules** tab → toggle **Enable Constituency Map Section** → click **Save All Configurations**.

---

## 3. Translation Overrides (`admin/manage_translations.php`)

When Tamil translation mode is active, Google Translate translates DOM text automatically. Because automatic translation can mis-translate political titles or proper nouns, **Translation Overrides** lets you enforce exact replacements:
1. Open **Translation Overrides** from the sidebar.
2. Enter **Original Word/Phrase (English)** (exact phrase as it appears in the DOM, e.g., `work as mp`).
3. Enter **Correct Tamil Word** (e.g., `நாடாளுமன்ற உறுப்பினர்`).
4. Ensure **Active** is checked and click **Add Override**.
5. *Note*: On the public site, the language toggle button in `includes/partials/header.php` is currently hidden via `<?php if (false): ... ?>`. Enable that block if you want visitors to switch between English and Tamil.

---

## 4. Contact Submissions Inbox (`admin/contact_submissions.php`)

Messages submitted from the Home page or `contact-us.php` are stored via `contact_submit.php` and appear in **Contact submissions**:
- View **Date**, **Name**, **Phone**, **Query / Ward**, and **Message** (truncated at 200 chars in the table).
- Update the **Status** dropdown (`New`, `Read`, `Replied`, `Archived`) — changes save immediately on selection.

---

## 5. SEO Dashboard & Per-Page SEO (`admin/seo_dashboard.php`, `admin/edit_page_seo.php`)

### 5.1 Global SEO Settings (`admin/seo_dashboard.php`)
Configure site-wide metadata and analytics:
- **Site Title & Tagline**
- **Global Canonical URL** (e.g., `https://dayanidhimaran.in`) and **Default Social Image URL**
- **Search Console Verification**: Google Site Verification, Bing Webmaster (`msvalidate.01`), Yandex Webmaster
- **Analytics & Tracking**: Google Analytics ID (`G-XXXXXX`), Google Tag Manager ID (`GTM-XXXXXX`), Facebook Pixel ID, Facebook App ID
- **Social Profiles**: Twitter Site (`@handle`), Twitter Creator (`@handle`)
- **Global Keywords** and **`robots.txt` Content** (served dynamically at `/robots.txt` via `.htaccess` → `robots.php`)

### 5.2 Per-Page SEO (`admin/edit_page_seo.php?slug=<slug>`)
In the **Page SEO Overview** table, click **Edit SEO** next to any page (`index`, `about-us`, `speeches`, `portfolio`, `work-as-MP`, `press_kit`, `Contact-us`):
- **General SEO tab**: Live Google Search SERP preview, Title Tag (max 60 chars), Focus Keyphrase, Meta Description (max 160 chars), Meta Keywords, Secondary Keywords, Robots Meta (`index, follow`, etc.), Include in Sitemap, Page Canonical URL.
- **Social Cards tab**: Open Graph (`og:title`, `og:type`, `og:description`, `og:image`) and Twitter Card (`twitter:card`, `twitter:title`, `twitter:description`, `twitter:image`).
- **Advanced tab**: Search Title/Description/Image and **JSON-LD Schema Markup**.
- **SEO Score (0–100)** is automatically computed upon saving:
  - Title Tag (+25), Meta Description (+25), Focus Keyphrase (+10), OG Image (+10), OG Title & Description (+10), JSON-LD Schema (+10), Meta Keywords (+10).

---

## 6. Global Site Settings (`admin/site_settings.php`)

Organized into 4 tabs:
1. **General & Modules**: Toggle **Enable Constituency Map Section** (`enable_map`).
2. **Icons & Branding**: Upload or remove **Browser Tab Favicon** (`.ico, .png, .jpg, .gif, .webp`) and **Webclip Icon / Apple Touch Icon** (recommended `180x180 png`). Stored in `Boss Website Assets/settings/`.
3. **Contact Information**: Configure footer **Contact Email**, **Contact Phone Number**, and **Office Address**.
4. **Social Media Links**: Configure footer links for **Facebook**, **YouTube**, **Instagram**, and **X (Twitter)**.

Click **Save All Configurations** at the bottom to persist changes.
