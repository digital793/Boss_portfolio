<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/bootstrap.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <?php seo_render_meta_tags('press_kit', 'Press Kit - Thiru. Dayanidhi Maran', 'Press kit for Dayanidhi Maran\'s official website.'); ?>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Fjalla+One&family=Instrument+Sans:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    :root {
      --navy: #0d1b2a;
      --navy-light: #162233;
      --navy-mid: #1d2e42;
      --gold: #c9922b;
      --gold-gradient: linear-gradient(to right, #C69214 0%, #E6C200 35%, #C78207 75%, #D0A208 100%);
      --gold-light: #e8ab45;
      --cream: #f7f4ef;
      --cream-dark: #ede9e1;
      --white: #ffffff;
      --text-dark: #1a1a1a;
      --text-mid: #4a4a4a;
      --text-light: #888;
      --border: #d8d2c8;
      --font-display: 'Fjalla One', sans-serif;
      --font-body: 'Instrument Sans', sans-serif;
      --transition: 0.25s ease;
    }

    html { scroll-behavior: smooth; }
    body { font-family: var(--font-body); background: var(--cream); color: var(--text-dark); line-height: 1.6; -webkit-font-smoothing: antialiased; }

    /* ── NAV (Styles moved to shared footer) ── */

    /* ── HERO ── */

    /* ── HERO ── */
    .press-hero {
      background: var(--navy);
      padding: 142px 48px 56px;
      position: relative;
      overflow: hidden;
    }
    .press-hero::before {
      content: '';
      position: absolute; inset: 0;
      background-image:
        linear-gradient(45deg, rgba(255,255,255,0.025) 25%, transparent 25%),
        linear-gradient(-45deg, rgba(255,255,255,0.025) 25%, transparent 25%),
        linear-gradient(45deg, transparent 75%, rgba(255,255,255,0.025) 75%),
        linear-gradient(-45deg, transparent 75%, rgba(255,255,255,0.025) 75%);
      background-size: 36px 36px;
      background-position: 0 0, 0 18px, 18px -18px, -18px 0;
    }
    .press-hero::after {
      content: '';
      position: absolute; bottom: 0; left: 0; right: 0; height: 1px;
      background: rgba(255,255,255,0.08);
    }
    .press-hero-inner { max-width: 1120px; margin: 0 auto; position: relative; z-index: 1; }
    .hero-eyebrow { font-size: 11px; letter-spacing: 0.18em; text-transform: uppercase; background: var(--gold-gradient); -webkit-background-clip: text; -webkit-text-fill-color: transparent; font-weight: 600; margin-bottom: 16px; display: inline-block; }
    .press-hero h1 { font-family: var(--font-display); font-size: 25px; font-weight: 400; color: var(--white); line-height: 1.1; margin-bottom: 12px; letter-spacing: -0.4px; text-transform: uppercase; }
    .press-hero h1 span { background: var(--gold-gradient); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
    .press-hero p { font-size: 15px; color: rgba(255,255,255,0.6); max-width: 560px; line-height: 1.75; }

    /* ── MAIN CONTENT AREA ── */
    .press-body {
      background: var(--white);
      padding: 64px 48px;
    }
    .press-body-inner {
      max-width: 1120px; margin: 0 auto;
      display: grid;
      grid-template-columns: 1fr 1.1fr;
      gap: 56px;
      align-items: start;
    }

    /* ── LEFT: DOWNLOAD CARD ── */
    .download-card {
      background: var(--navy);
      border-radius: 12px;
      padding: 32px 28px 28px;
      position: sticky;
      top: 100px;
      box-shadow: 0 20px 40px rgba(0,0,0,0.15);
    }
    .download-card .kit-eyebrow { font-size: 10px; letter-spacing: 0.18em; text-transform: uppercase; background: var(--gold-gradient); -webkit-background-clip: text; -webkit-text-fill-color: transparent; font-weight: 600; margin-bottom: 16px; display: inline-block; }
    .download-card h2 { font-family: var(--font-display); font-size: clamp(22px, 2.5vw, 28px); font-weight: 700; color: var(--white); line-height: 1.25; margin-bottom: 12px; }
    .download-card .kit-desc { font-size: 13.5px; color: rgba(255,255,255,0.55); line-height: 1.7; margin-bottom: 28px; }

    /* File list */
    .file-list { display: flex; flex-direction: column; gap: 0; margin-bottom: 24px; border-top: 1px solid rgba(255,255,255,0.08); }
    .file-item {
      display: flex; align-items: flex-start; justify-content: space-between;
      padding: 16px 0;
      border-bottom: 1px solid rgba(255,255,255,0.08);
      gap: 12px;
    }
    .file-item-left { display: flex; align-items: flex-start; gap: 12px; flex: 1; min-width: 0; }
    .file-icon { width: 32px; height: 32px; border-radius: 6px; background: rgba(255,255,255,0.07); display: flex; align-items: center; justify-content: center; flex-shrink: 0; margin-top: -2px; }
    .file-icon svg { width: 16px; height: 16px; fill: rgba(255,255,255,0.5); }
    .file-name { font-size: 13px; color: rgba(255,255,255,0.8); font-weight: 500; line-height: 1.4; word-wrap: break-word; overflow-wrap: break-word; }
    .file-size { font-size: 11px; color: rgba(255,255,255,0.35); flex-shrink: 0; margin-top: 2px; text-transform: uppercase; }

    .btn-download-main {
      width: 100%; padding: 16px;
      background: var(--gold-gradient); color: var(--white);
      border: none; border-radius: 8px;
      font-family: var(--font-body); font-size: 14px; font-weight: 700;
      cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 10px;
      letter-spacing: 0.04em;
      transition: background var(--transition), transform 0.15s ease;
    }
    .btn-download-main:hover { background: var(--gold-light); transform: translateY(-1px); }
    .btn-download-main svg { width: 18px; height: 18px; fill: currentColor; }

    /* ── RIGHT: GUIDELINES ── */
    .guidelines-col { }
    .guidelines-col h2 { font-family: var(--font-display); font-size: clamp(24px, 3vw, 32px); font-weight: 700; color: var(--navy); margin-bottom: 8px; }
    .guidelines-col .g-sub { font-size: 14.5px; color: var(--text-mid); margin-bottom: 40px; }

    .guideline-list { display: flex; flex-direction: column; gap: 0; }
    .guideline-item {
      display: flex;
      gap: 24px;
      padding: 24px 0;
      border-bottom: 1px solid var(--border);
    }
    .guideline-item:first-child { border-top: 1px solid var(--border); }
    .g-num {
      font-family: var(--font-display); font-size: 20px; font-weight: 700;
      background: var(--gold-gradient); -webkit-background-clip: text; -webkit-text-fill-color: transparent; line-height: 1.2; flex-shrink: 0; min-width: 28px;
    }
    .g-content h4 { font-size: 16px; font-weight: 700; color: var(--navy); margin-bottom: 8px; line-height: 1.3; }
    .g-content p { font-size: 14px; color: var(--text-mid); line-height: 1.75; }
    .g-content .g-highlight { background: var(--gold-gradient); -webkit-background-clip: text; -webkit-text-fill-color: transparent; font-weight: 600; }

    /* Full Guidelines Row */
    .full-guidelines-row {
      display: flex; align-items: center; justify-content: space-between;
      padding: 32px 0 0;
      flex-wrap: wrap; gap: 20px;
    }
    .full-guidelines-row p { font-size: 14.5px; color: var(--text-mid); font-weight: 600; }
    .btn-download-pdf {
      display: flex; align-items: center; gap: 8px;
      background: #fff; border: 1.5px solid var(--border); border-radius: 8px;
      padding: 12px 24px;
      font-family: var(--font-body); font-size: 13.5px; font-weight: 700; color: var(--navy);
      cursor: pointer; transition: all var(--transition);
      text-decoration: none;
    }
    .btn-download-pdf:hover { border-color: var(--gold); background: var(--gold-gradient); -webkit-background-clip: text; -webkit-text-fill-color: transparent; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
    .btn-download-pdf svg { width: 16px; height: 16px; fill: currentColor; }

    /* ── ANIMATIONS ── */
    @keyframes fadeUp { from { opacity: 0; transform: translateY(18px); } to { opacity: 1; transform: translateY(0); } }
    .fade-up { opacity: 0; }
    .fade-up.visible { animation: fadeUp 0.55s ease forwards; }
    .delay-1 { animation-delay: 0.1s; }
    .delay-2 { animation-delay: 0.22s; }

    /* ── RESPONSIVE ── */
    @media (max-width: 900px) {
      nav { height: 70px; }
      .nav-links, .nav-right { display: none; }
      .nav-hamburger { display: flex; }
      .press-hero { padding: 110px 24px 40px; }
      .press-body { padding: 40px 20px; }
      .press-body-inner { grid-template-columns: 1fr; gap: 48px; }
      .download-card { position: static; order: -1; padding: 28px 20px 24px; }
      .footer-inner { grid-template-columns: 1fr 1fr; gap: 28px; padding: 0 24px 40px; }
      .footer-bottom { padding: 16px 24px; }
    }
    @media (max-width: 520px) {
      .press-hero h1 { font-size: 32px; }
      .guideline-item { gap: 16px; padding: 20px 0; }
      .g-num { font-size: 18px; min-width: 24px; }
      .file-item { gap: 8px; }
      .file-icon { width: 28px; height: 28px; }
      .file-name { font-size: 12.5px; }
      .footer-inner { grid-template-columns: 1fr; }
      .full-guidelines-row { flex-direction: column; align-items: stretch; gap: 16px; text-align: center; }
      .btn-download-pdf { justify-content: center; }
    }
  </style>
</head>
<body>
<?php seo_render_gtm_noscript(); ?>
<?php seo_render_fb_pixel_noscript(); ?>

<?php $activePage = 'press'; require __DIR__ . '/includes/partials/header.php'; ?>

<!-- HERO -->
<section class="press-hero" id="press-kit-top">
  <div class="press-hero-inner fade-up">
    <p class="hero-eyebrow">Constituency Map</p>
    <h1>Chennai Central  –<br><span>Ward by Ward</span></h1>
    <p>Official assets, media guidelines, and contact details for journalists, photographers, and broadcasters covering Chennai Central  and Thiru Dayanidhi Maran.</p>
  </div>
</section>

<!-- MAIN BODY -->
<div class="press-body">
  <div class="press-body-inner">

    <!-- LEFT: Download Card -->
    <div class="download-card fade-up delay-1">
      <p class="kit-eyebrow">Official Press Kit</p>
      <h2>Download the full kit – one file, everything inside.</h2>
      <p class="kit-desc">Includes high-resolution portraits, official statements, biography, party affiliation details, and approved quotes for publication.</p>

      <div class="file-list">
        <!-- File 1 -->
        <div class="file-item">
          <div class="file-item-left">
            <div class="file-icon">
              <svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8l-6-6zm2 16H8v-2h8v2zm0-4H8v-2h8v2zm-3-5V3.5L18.5 9H13z"/></svg>
            </div>
            <span class="file-name">Official Biography &amp; Profile (PDF)</span>
          </div>
          <span class="file-size">180 KB</span>
        </div>
        <!-- File 2 -->
        <div class="file-item">
          <div class="file-item-left">
            <div class="file-icon">
              <svg viewBox="0 0 24 24"><path d="M21 19V5c0-1.1-.9-2-2-2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2zM8.5 13.5l2.5 3.01L14.5 12l4.5 6H5l3.5-4.5z"/></svg>
            </div>
            <span class="file-name">High-Res Portraits (ZIP, 12 images)</span>
          </div>
          <span class="file-size">48 MB</span>
        </div>
        <!-- File 3 -->
        <div class="file-item">
          <div class="file-item-left">
            <div class="file-icon">
              <svg viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 14H9V8h2v8zm4 0h-2V8h2v8z"/></svg>
            </div>
            <span class="file-name">Official Logo Files (SVG &amp; PNG)</span>
          </div>
          <span class="file-size">2.4 MB</span>
        </div>
        <!-- File 4 -->
        <div class="file-item">
          <div class="file-item-left">
            <div class="file-icon">
              <svg viewBox="0 0 24 24"><path d="M9 11H7v2h2v-2zm4 0h-2v2h2v-2zm4 0h-2v2h2v-2zm2-7h-1V2h-2v2H8V2H6v2H5c-1.11 0-1.99.9-1.99 2L3 20c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 16H5V9h14v11z"/></svg>
            </div>
            <span class="file-name">Key Achievements &amp; Fact Sheet</span>
          </div>
          <span class="file-size">95 KB</span>
        </div>
      </div>

      <button class="btn-download-main" onclick="handleDownload()">
        <svg viewBox="0 0 24 24"><path d="M19 9h-4V3H9v6H5l7 7 7-7zM5 18v2h14v-2H5z"/></svg>
        Download Press Kit – ZIP (51 MB)
      </button>
    </div>

    <!-- RIGHT: Media Usage Guidelines -->
    <div class="guidelines-col fade-up delay-2">
      <h2>Media Usage Guidelines</h2>
      <p class="g-sub">Please read before publishing any official assets.</p>

      <div class="guideline-list">

        <div class="guideline-item">
          <div class="g-num">01</div>
          <div class="g-content">
            <h4>Portrait usage</h4>
            <p>Portraits may be used unaltered for editorial purposes only. Cropping to remove context or adding overlays is not permitted without written approval.</p>
          </div>
        </div>

        <div class="guideline-item">
          <div class="g-num">02</div>
          <div class="g-content">
            <h4>Quotes &amp; Statements</h4>
            <p>Only pre-approved quotes from official press releases or verified statements may be attributed directly. Paraphrasing must be clearly indicated.</p>
          </div>
        </div>

        <div class="guideline-item">
          <div class="g-num">03</div>
          <div class="g-content">
            <h4>Logo &amp; Watermark</h4>
            <p>Do not alter colours, proportions, or spacing. Minimum clear space equals the height of the wordmark on all sides.</p>
          </div>
        </div>

        <div class="guideline-item">
          <div class="g-num">04</div>
          <div class="g-content">
            <h4>Embargo &amp; Embargoed Materials</h4>
            <p>Materials marked <span class="g-highlight">EMBARGOED</span> must not be published before the stated date and time. Breach of embargo will result in revocation of accreditation.</p>
          </div>
        </div>

        <div class="guideline-item">
          <div class="g-num">05</div>
          <div class="g-content">
            <h4>Accreditation for Events</h4>
            <p>All media attending constituency events must be accredited 72 hours in advance. Contact the press office directly.</p>
          </div>
        </div>

      </div>

      <div class="full-guidelines-row">
        <p>Full Guidelines Document</p>
        <a href="#" class="btn-download-pdf" onclick="return false;">
          <svg viewBox="0 0 24 24"><path d="M19 9h-4V3H9v6H5l7 7 7-7zM5 18v2h14v-2H5z"/></svg>
          Download (PDF)
        </a>
      </div>
    </div>

  </div>
</div>

<?php require __DIR__ . '/includes/partials/footer.php'; ?>

<script>
  // Hamburger is handled globally by footer include (window.bossToggleMenu)

  // Download button
  function handleDownload() {
    const btn = document.querySelector('.btn-download-main');
    const orig = btn.innerHTML;
    btn.innerHTML = `<svg viewBox="0 0 24 24" style="width:16px;height:16px;fill:currentColor"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg> Preparing download…`;
    btn.disabled = true;
    setTimeout(() => {
      btn.innerHTML = orig;
      btn.disabled = false;
    }, 2000);
  }

  // Scroll observer
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(e => { if (e.isIntersecting) { e.target.classList.add('visible'); observer.unobserve(e.target); } });
  }, { threshold: 0.12 });
  document.querySelectorAll('.fade-up').forEach(el => observer.observe(el));
</script>
</body>
</html>
