<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/bootstrap.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<?php seo_render_meta_tags('speeches', 'Speeches-Thiru. Dayanidhi Maran', 'Watch and read speeches delivered by Dayanidhi Maran in Parliament and public events.'); ?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fjalla+One&family=Instrument+Sans:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
<style>
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

  :root {
    --navy: #0d1b2e;
    --navy-mid: #152236;
    --cream: #f5f0e8;
    --off-white: #faf8f4;
    --gold: #C9902B;
    --gold-gradient: linear-gradient(to right, #C69214 0%, #E6C200 35%, #C78207 75%, #D0A208 100%);
    --gold-light: #e0b060;
    --gold-dark: #a07828;
    --text-dark: #1a1a2e;
    --text-mid: #3d3d50;
    --text-light: #6b6b80;
    --border: #e0d8cc;
    --red-accent: #b84040;
    --dark: #0d0f14;
    --dark-2: #14171f;
    --dark-3: #1c2030;
    --white: #ffffff;
    --white-80: rgba(255,255,255,0.8);
    --white-50: rgba(255,255,255,0.5);
    --white-20: rgba(255,255,255,0.2);
    --white-10: rgba(255,255,255,0.1);
    --tag-parliament: #1a3a5c;
    --tag-parliament-text: #5ba3d9;
    --tag-sports: #1a3a2a;
    --tag-sports-text: #4db87a;
    --tag-infra: #2a2a1a;
    --tag-infra-text: #c8b040;
    --font-display: 'Fjalla One', sans-serif;
    --font-body: 'Instrument Sans', sans-serif;
  }

  html { scroll-behavior: smooth; }

  body {
    font-family: var(--font-body);
    background: var(--off-white);
    color: var(--text-dark);
    overflow-x: hidden;
  }

  /* ── NAV (Styles moved to shared footer) ── */

  /* ── HERO ── */
  .hero {
    background: #0D1B2A;
    padding: 120px 48px 80px;
    position: relative;
    overflow: hidden;
  }
  .hero::before {
    content: '';
    position: absolute;
    inset: 0;
    background:
      radial-gradient(circle at right, rgba(201,144,43,0.06) 0%, transparent 50%),
      repeating-linear-gradient(
        -28deg,
        rgba(255,255,255,0.015) 0,
        rgba(255,255,255,0.015) 1px,
        transparent 1px,
        transparent 24px
      );
    pointer-events: none;
  }
  .hero-inner {
    max-width: 1280px;
    margin: 0 auto;
    display: flex;
    align-items: center;
    gap: 80px;
    position: relative;
    z-index: 1;
  }
  .hero-text {
    flex: 1;
    max-width: 580px;
  }
  .hero-label {
    font-size: 11px;
    font-weight: 700;
    letter-spacing: .12em;
    text-transform: uppercase;
    color: var(--gold);
    margin-bottom: 24px;
    display: inline-block;
  }
  .hero-title {
    font-family: var(--font-display);
    font-size: 52px;
    font-weight: 700;
    line-height: 1.1;
    color: var(--white);
    margin-bottom: 20px;
  }
  .hero-title .gold {
    background: var(--gold-gradient);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    display: block;
    margin-top: 4px;
  }
  .hero-desc {
    color: rgba(255,255,255,0.6);
    font-size: 15px;
    line-height: 1.6;
    margin-top: 20px;
  }
  .hero-stats {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    margin-left: auto;
  }
  .stat {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 0 40px;
    border-right: 1px solid rgba(255,255,255,0.1);
    text-align: center;
  }
  .stat:last-child {
    border-right: none;
    padding-right: 0;
  }
  .stat:first-child {
    padding-left: 0;
  }
  .stat-num {
    font-family: var(--font-display);
    font-size: 44px;
    font-weight: 700;
    background: var(--gold-gradient);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    line-height: 1;
    margin-bottom: 12px;
  }
  .stat-label {
    font-size: 14px;
    color: var(--white);
    font-weight: 600;
  }

  /* ── SECTION ── */
  .section { padding: 72px 48px; }
  .section-inner { max-width: 1200px; margin: 0 auto; }
  .section-title {
    font-family: var(--font-display);
    font-size: 1.75rem;
    font-weight: 700;
    text-align: center;
    margin-bottom: 8px;
    color: var(--dark);
  }
  .section-sub {
    text-align: center;
    font-size: 14px;
    color: #666;
    margin-bottom: 40px;
  }

  /* ── FEATURED SPEECH ── */
  .featured-card {
    display: flex;
    gap: 0;
    border-radius: 10px;
    overflow: hidden;
    border: 1px solid #f0f0f0;
    background: #FCFBF8;
    box-shadow: 0 8px 30px rgba(0,0,0,.04);
    transition: box-shadow .3s;
    min-height: 480px;
  }
  .featured-card:hover { box-shadow: 0 12px 40px rgba(0,0,0,.08); }
  .featured-img {
    width: 45%;
    position: relative;
    overflow: hidden;
  }
  .featured-img img { width: 100%; height: 100%; object-fit: cover; object-position: center top; display: block; }
  .featured-img a { display: block; width: 100%; height: 100%; }
  .featured-img a .play-icon { position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); }
  .play-icon {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    width: 48px;
    height: 48px;
    background: #ffffff;
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
  }
  .play-icon svg { width: 20px; height: 20px; stroke: #333; fill: none; }
  .featured-body { padding: 48px 56px; flex: 1; display: flex; flex-direction: column; justify-content: center; }
  .tag {
    display: inline-flex;
    align-self: flex-start;
    padding: 6px 14px;
    border-radius: 999px;
    font-size: 11.5px;
    font-weight: 600;
    margin-bottom: 24px;
  }
  .tag-parliament { background: #eef2ff; color: #3730a3; }
  .tag-sports { background: #e8f7ee; color: #1a7a40; }
  .tag-infra { background: #fdf5e8; color: #8a6010; }
  .tag-healthcare { background: #fde8e8; color: #8a2020; }
  .featured-heading {
    font-family: var(--font-display);
    font-size: clamp(10px, 1vw, 12px);
    font-weight: 200;
    line-height: 1.25;
    color: #0d1b2a;
    letter-spacing: 0px;
    text-transform: capitalize;
    margin-bottom: 20px;
  }
  .featured-desc {
    font-size: 15px;
    color: #888;
    line-height: 1.6;
    margin-bottom: 48px;
  }
  .card-meta { display: flex; align-items: center; gap: 32px; }
  .card-date { display: flex; align-items: center; gap: 8px; font-size: 13px; color: #888; font-weight: 500; }
  .card-date svg { width: 14px; height: 14px; stroke: #999; fill: none; }
  
  /* Vanilla JS Social Button translation */
  .social-btn-container {
    position: relative;
    height: 40px;
    display: flex;
    align-items: center;
  }
  .btn-share-main {
    display: flex; align-items: center; gap: 8px;
    background: var(--white); border: 1px solid rgba(0,0,0,0.1); border-radius: 6px;
    color: var(--dark); font-size: 13.5px; font-weight: 600; cursor: pointer; font-family: inherit;
    padding: 0 16px; height: 40px; transition: opacity 0.2s ease-in-out, background 0.2s;
    white-space: nowrap; min-width: 120px; justify-content: center;
  }
  .btn-share-main svg { width: 14px; height: 14px; stroke: currentColor; fill: none; }
  .btn-share-main:hover { background: #f9f9f9; }

  .social-btn-expanded {
    position: absolute;
    top: 0; left: 0;
    height: 40px;
    display: flex;
    overflow: hidden;
    width: 0;
    opacity: 0;
    pointer-events: none;
    transition: width 0.3s cubic-bezier(0.23, 1, 0.32, 1), opacity 0.2s;
    background: #fff; border-radius: 6px; box-shadow: 0 6px 18px rgba(0,0,0,0.06);
  }
  /* Allow opening the share panel via click (for mobile / keyboard) */
  .social-btn-container.open .btn-share-main {
    opacity: 0;
    pointer-events: none;
  }
  .social-btn-container.open .social-btn-expanded {
    width: 160px;
    opacity: 1;
    pointer-events: auto;
  }
  .social-icon-btn {
    width: 40px; height: 40px; flex-shrink: 0;
    display: flex; align-items: center; justify-content: center;
    background: transparent; border: none; border-right: 1px solid rgba(0,0,0,0.06);
    color: #111; cursor: pointer; transition: background 0.2s, transform 0.15s;
  }
  .social-icon-btn:last-child { border-right: none; }
  .social-icon-btn:hover { background: rgba(255,255,255,0.1); }
  .social-icon-btn:active { transform: scale(0.85); }
  .social-icon-btn svg { width: 16px; height: 16px; stroke: currentColor; stroke-width: 2; fill: none; stroke-linecap: round; stroke-linejoin: round; transition: stroke 0.2s; }
  .social-icon-btn:hover svg { stroke: url(#goldGradientSVG); }

  .btn-read {
    display: flex; align-items: center; gap: 8px;
    background: none; border: none; color: var(--dark); font-size: 13.5px; font-weight: 600;
    cursor: pointer; font-family: inherit; padding: 0;
    transition: color .2s, opacity .2s; text-decoration: none;
  }
  .btn-read:hover { 
    background: var(--gold-gradient);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
  }
  .btn-read svg { width: 14px; height: 14px; stroke: currentColor; fill: none; transition: transform .2s; }
  .btn-read:hover svg { 
    stroke: #C78207; 
    transform: translateX(3px); 
  }

  /* ── SPEECH GRID ── */
  .speech-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; margin-top: 8px; }
  .speech-slider-arrows { display: none; }
  .speech-card {
    border-radius: 10px;
    overflow: hidden;
    border: 1px solid #ebebeb;
    background: #FCFBF8;
    transition: box-shadow .3s, transform .3s;
    cursor: pointer;
    display: flex;
    flex-direction: column;
  }
  .speech-card:hover { box-shadow: 0 6px 30px rgba(0,0,0,.1); transform: translateY(-3px); }
  .card-img-wrap { position: relative; overflow: hidden; height: 220px; flex-shrink: 0; }
  .card-img-wrap img { width: 100%; height: 100%; object-fit: cover; object-position: center top; display: block; transition: transform .5s; }
  .card-img-wrap a { display: block; width: 100%; height: 100%; }
  .card-img-wrap a .play-icon { position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); }
  .speech-card:hover .card-img-wrap img { transform: scale(1.06); }
  .card-body { padding: 24px; display: flex; flex-direction: column; flex: 1; }
  .card-title { font-family: var(--font-display); font-size: 18px; font-weight: 400; color: #000; margin-bottom: 12px; line-height: 1.3; }
  .card-desc { font-size: 13px; color: #888; line-height: 1.6; margin-bottom: 32px; }
  .card-footer { display: flex; align-items: center; justify-content: space-between; margin-top: auto; }

  /* ── RECORD BAND ── */
  .record-band {
    background: #0D1B2A;
    padding: 80px 48px;
    position: relative;
    overflow: hidden;
    min-height: 552px;
    display: flex;
    align-items: center;
  }
  .record-band::before {
    content: '';
    position: absolute;
    inset: 0;
    background: radial-gradient(ellipse 50% 100% at 20% 50%, rgba(201,144,43,0.1) 0%, transparent 65%);
    pointer-events: none;
  }
  .record-inner { max-width: 1280px; margin: 0 auto; display: flex; align-items: center; gap: 111px; }
  .record-text { flex: 1; max-width: 647px; }
  .record-label {
    font-size: 12px;
    font-weight: 600;
    letter-spacing: 1.32141px;
    text-transform: uppercase;
    background: var(--gold-gradient);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    margin-bottom: 16px;
    display: inline-block;
  }
  .record-title { font-family: var(--font-display); font-size: 48px; font-weight: 700; color: #FFFFFF; line-height: 66px; letter-spacing: -0.542118px; margin-bottom: 16px; }
  .record-title .gold {
    background: var(--gold-gradient);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
  }
  .record-desc { color: rgba(255, 255, 255, 0.7); font-size: 14px; line-height: 18px; max-width: 647px; margin-top: 16px; }
  .record-stats { display: grid; grid-template-columns: 1fr 1fr; gap: 18px 24px; width: 357.4px; }
  .record-stat { 
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 8px;
    padding: 0 24px 0 0;
    border-right: 1.39676px solid rgba(201, 144, 43, 0.2);
  }
  .record-stat:nth-child(even) {
    border-right: none;
    padding-right: 0;
  }
  .record-num {
    font-family: var(--font-display);
    font-size: 32px;
    font-weight: 700;
    background: var(--gold-gradient);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    line-height: 44px;
    text-align: center;
  }
  .record-slabel { font-size: 16px; font-weight: 600; color: #FFFFFF; line-height: 29px; text-align: center; margin-top: 0; }

  /* ── FOOTER ── */
  footer {
    background: var(--navy);
    padding: 4rem 5% 2rem;
    color: rgba(255,255,255,0.65);
  }
  .footer-grid { display: grid; grid-template-columns: 2fr 1fr 1fr 1fr; gap: 3rem; max-width: 1100px; margin: 0 auto 3rem; }
  .footer-brand .nav-logo { font-size: 1.1rem; display: block; margin-bottom: 1rem; }
  .footer-brand p { font-size: 0.82rem; line-height: 1.7; }
  .footer-brand .contact-row { margin-top: 1rem; }
  .footer-brand .contact-val { color: rgba(255,255,255,0.65); font-size: 0.82rem; font-weight: 400; }
  .footer-col h4 { font-size: 0.78rem; text-transform: uppercase; letter-spacing: 0.12em; color: rgba(255,255,255,0.4); margin-bottom: 1.2rem; font-weight: 600; }
  .footer-col ul { list-style: none; display: flex; flex-direction: column; gap: 0.6rem; }
  .footer-col a { color: rgba(255,255,255,0.6); text-decoration: none; font-size: 0.82rem; transition: color 0.2s; }
  .footer-col a:hover { color: var(--gold); }
  .footer-bottom { border-top: 1px solid rgba(255,255,255,0.1); padding-top: 2rem; max-width: 1100px; margin: 0 auto; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem; }
  .footer-bottom p { font-size: 0.75rem; }
  .footer-copyright { color: var(--gold); font-size: 0.75rem; }

  /* ── MOBILE ── */
  @media (max-width: 900px) {
    nav { height: 70px; }
    .nav-links, .nav-right { display: none; }
    .nav-hamburger { display: flex; }

    .hero { 
      padding: 102px 20px 36px; 
      min-height: 70vh;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }
    .hero-inner {
      flex-direction: column;
      gap: 32px;
      align-items: flex-start;
    }
    .hero-text { max-width: 100%; }
    .hero-title {
      font-size: clamp(2rem, 7vw, 2.45rem);
      max-width: 320px;
    }
    .hero-desc {
      max-width: 300px;
      font-size: 11px;
    }
    .hero-stats {
      margin-left: 0;
      width: 100%;
      gap: 16px;
    }
    .stat {
      min-height: 54px;
      padding: 0 10px;
    }
    .stat-num {
      font-size: 1.45rem;
      margin-bottom: 8px;
    }
    .stat-label {
      font-size: 9px;
    }

    .section { padding: 48px 20px; }
    .featured-card { flex-direction: column; }
    .featured-img { width: 100%; height: 220px; }
    .featured-body { padding: 24px; }
    .featured-heading { font-size: 1.2rem; }
    .card-meta { flex-wrap: wrap; gap: 12px; }
    .btn-read { margin-left: 0; }

    .speech-slider-container { overflow: hidden; width: 100%; }
    .speech-grid {
      display: flex;
      flex-wrap: nowrap;
      overflow-x: auto;
      scroll-snap-type: x mandatory;
      gap: 16px;
      padding-bottom: 16px;
      scrollbar-width: none;
      -ms-overflow-style: none;
    }
    .speech-grid::-webkit-scrollbar { display: none; }
    
    .speech-card {
      flex: 0 0 92%;
      scroll-snap-align: center;
    }

    .speech-slider-arrows {
      display: flex;
      justify-content: center;
      gap: 16px;
      margin-top: 16px;
    }
    .speech-arrow {
      width: 40px; height: 40px;
      border-radius: 50%;
      border: 1px solid rgba(0,0,0,0.1);
      background: #fff;
      display: flex; align-items: center; justify-content: center;
      color: #333;
      cursor: pointer;
      transition: background 0.2s;
    }
    .speech-arrow:active { background: #f0f0f0; }

    .record-band { padding: 56px 20px; }
    .record-inner { flex-direction: column; gap: 40px; }
    .record-stats { grid-template-columns: 1fr 1fr; gap: 24px; }
    .record-num { font-size: 2.2rem; }

    .footer-grid { grid-template-columns: 1fr 1fr; gap: 32px; }
  }

  @media (max-width: 600px) {
    .hero {
      padding: 96px 18px 32px;
    }
    .hero-inner {
      gap: 24px;
    }
    .hero-label {
      font-size: 9px;
      margin-bottom: 14px;
    }
    .hero-title {
      font-size: 2rem;
      max-width: 250px;
    }
    .hero-desc {
      max-width: 245px;
      font-size: 10px;
      line-height: 1.55;
      margin-top: 12px;
    }
    .hero-stats {
      max-width: 300px;
    }
    .stat {
      padding: 0 8px;
      min-height: 48px;
    }
    .stat-num {
      font-size: 1.25rem;
      margin-bottom: 6px;
    }
    .stat-label {
      font-size: 8px;
      line-height: 1.25;
    }

    .footer-grid { grid-template-columns: 1fr; }
    .footer-bottom { flex-direction: column; gap: 8px; text-align: center; }
  }

  /* Fade-in animation */
  .fade-up {
    opacity: 0;
    transform: translateY(24px);
    transition: opacity .6s ease, transform .6s ease;
  }
  .fade-up.visible { opacity: 1; transform: none; }
</style>
</head>
<body>
<?php seo_render_gtm_noscript(); ?>
<?php seo_render_fb_pixel_noscript(); ?>

<svg style="width:0;height:0;position:absolute;" aria-hidden="true" focusable="false">
  <linearGradient id="goldGradientSVG" x1="0%" y1="0%" x2="100%" y2="0%">
    <stop offset="0%" stop-color="#C69214" />
    <stop offset="35%" stop-color="#E6C200" />
    <stop offset="75%" stop-color="#C78207" />
    <stop offset="100%" stop-color="#D0A208" />
  </linearGradient>
</svg>

<?php $activePage = 'speeches'; require __DIR__ . '/includes/partials/header.php'; ?>

<!-- HERO -->
<section class="hero" id="hero">
  <div class="hero-inner">
    <div class="hero-text">
      <p class="hero-label fade-up">PARLIAMENTARY SPEECHES</p>
      <h1 class="hero-title fade-up delay-1">Every Word Spoken.<span class="gold">Every Stand Taken</span></h1>
      <p class="hero-desc fade-up delay-2">The complete record of Dayanidhi Maran's speeches, questions, and debates in Parliament – indexed, searchable, and in his own words.</p>
    </div>
    <div class="hero-stats fade-up delay-3">
      <div class="stat">
        <div class="stat-num">142+</div>
        <div class="stat-label">Speeches on record</div>
      </div>
      <div class="stat">
        <div class="stat-num">214</div>
        <div class="stat-label">Questions Raised</div>
      </div>
      <div class="stat">
        <div class="stat-num">38</div>
        <div class="stat-label">Debates participated</div>
      </div>
    </div>
  </div>
</section>

<!-- FEATURED SPEECH -->
<section class="section" style="background: #ffffff;">
  <div class="section-inner" style="max-width: 1160px;">
    <h2 class="section-title fade-up" style="margin-bottom: 48px; font-family: var(--font-display); font-size: clamp(10px, 1vw, 12px); font-weight: 200; color: #0d1b2a; text-transform: uppercase; letter-spacing: 0px; text-align: center;">Featured Speech</h2>

    <?php
    // Fetch featured speech (fall back to latest if none explicitly featured)
    $featSp = null;
    $allActiveSpeeches = cms_list('speeches', null, true);
    if (!empty($allActiveSpeeches)) {
      $featFirst = cms_list_featured_first('speeches', 1);
      $featSp = $featFirst[0] ?? null;
    }
    if ($featSp === null) {
      $featSp = cms_latest('speeches');
    }

    $featImg = $featSp ? cms_media_img($featSp) : '';
    $featDate = $featSp ? cms_format_date($featSp['published_on'] ?? null) : '';
    $featLink = $featSp ? (string) ($featSp['link_url'] ?? '#') : '#';
    // Ensure an absolute URL for sharing (use site_url for relative links)
    $featShareUrl = $featLink;
    if ($featShareUrl === '#' || $featShareUrl === '') {
      $featShareUrl = site_url('speeches.php');
    } elseif (!str_starts_with($featShareUrl, 'http')) {
      $featShareUrl = site_url(ltrim($featShareUrl, '/'));
    }
    $featTag = (string) ($featSp['tag'] ?? 'Parliament');
    $featTagClass = 'tag-parliament';
    if (str_contains(strtolower($featTag), 'sport')) {
      $featTagClass = 'tag-sports';
    } elseif (str_contains(strtolower($featTag), 'health')) {
      $featTagClass = 'tag-healthcare';
    } elseif (str_contains(strtolower($featTag), 'infra')) {
      $featTagClass = 'tag-infra';
    }
    $featButtonTarget = str_starts_with($featLink, 'http') ? ' target="_blank" rel="noopener"' : '';
    ?>
    <div class="featured-card fade-up">
      <div class="featured-img">
        <a href="<?= h($featLink) ?>"<?= $featButtonTarget ?> class="featured-link">
        <?php if ($featImg !== ''): ?>
          <img src="<?= h($featImg) ?>" alt="<?= h($featSp['title'] ?? 'Featured speech') ?>">
        <?php else: ?>
          <img src="Boss Website Assets/Speeches/speech1.png" alt="Featured speech">
        <?php endif; ?>
        <div class="play-icon">
          <svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="23 7 16 12 23 17 23 7"></polygon><rect x="1" y="5" width="15" height="14" rx="2" ry="2"></rect></svg>
        </div>
        </a>
      </div>
      <div class="featured-body">
        <span class="tag <?= h($featTagClass) ?>"><?= h($featTag) ?></span>
        <h3 class="featured-heading"><?= h($featSp['title'] ?? 'Featured Speech') ?></h3>
        <p class="featured-desc"><?= h((string) ($featSp['excerpt'] ?? '')) ?></p>
        <div class="card-meta">
          <span class="card-date">
            <svg viewBox="0 0 24 24" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
            <?= $featDate !== '' ? h($featDate) : '—' ?>
          </span>
          
          <div class="social-btn-container" data-share-url="<?= h($featShareUrl) ?>">
            <button type="button" class="btn-share-main">
              <svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"></path><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"></path></svg>
              Share
            </button>
          </div>

          <a class="btn-read" href="<?= h($featLink) ?>"<?= ($featSp && str_starts_with($featLink, 'http')) ? ' target="_blank" rel="noopener"' : '' ?>>
            Play Now
            <svg viewBox="0 0 24 24" stroke-width="2"><polygon points="5 3 19 12 5 21"></polygon></svg>
          </a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ALL SPEECHES -->
<section class="section" style="background: #ffffff;">
  <div class="section-inner">
    <h2 class="section-title fade-up" style="margin-bottom: 24px; font-family: var(--font-display); font-size: clamp(10px, 1vw, 12px); font-weight: 200; color: #0d1b2a; text-transform: uppercase; letter-spacing: 0px; text-align: center;">All Speeches</h2>
    <p class="section-sub fade-up" style="font-family: 'Instrument Sans', sans-serif; font-size: 15px; color: #9A9A9A; max-width: 600px; margin: 0 auto 40px;">Every word spoken in Parliament, a stand taken for Chennai Central</p>

    <div class="speech-slider-container">
      <div class="speech-grid" id="speechGrid">
        <?php
      $speechRows = cms_list('speeches', null, true);
      foreach ($speechRows as $sp):
          $sim = cms_media_img($sp);
          $sdate = cms_format_date($sp['published_on'] ?? null);
          $slink = (string) ($sp['link_url'] ?? '#');
          $tagClass = 'tag-parliament';
          $tg = strtolower((string) ($sp['tag'] ?? ''));
          if (str_contains($tg, 'sport')) {
              $tagClass = 'tag-sports';
          } elseif (str_contains($tg, 'health')) {
              $tagClass = 'tag-healthcare';
          } elseif (str_contains($tg, 'infra')) {
              $tagClass = 'tag-infra';
          }
      ?>
      <div class="speech-card fade-up">
        <div class="card-img-wrap">
            <a href="<?= h($slink) ?>"<?= str_starts_with($slink, 'http') ? ' target="_blank" rel="noopener"' : '' ?> class="speech-link">
            <?php if ($sim !== ''): ?>
            <img src="<?= h($sim) ?>" alt="">
            <?php else: ?>
            <img src="https://images.unsplash.com/photo-1549923746-c502d488b3ea?w=600&q=80" alt="">
            <?php endif; ?>
            <div class="play-icon">
              <svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="23 7 16 12 23 17 23 7"></polygon><rect x="1" y="5" width="15" height="14" rx="2" ry="2"></rect></svg>
            </div>
            </a>
        </div>
        <div class="card-body">
          <span class="tag <?= h($tagClass) ?>"><?= h((string) ($sp['tag'] ?? 'Parliament')) ?></span>
          <h4 class="card-title"><?= h($sp['title']) ?></h4>
          <p class="card-desc"><?= h((string) ($sp['excerpt'] ?? '')) ?></p>
          <div class="card-footer">
            <span class="card-date"><svg viewBox="0 0 24 24" stroke="#bbb" stroke-width="2" fill="none" width="14" height="14"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg> <?= $sdate !== '' ? h($sdate) : '—' ?></span>
            <a href="<?= h($slink) ?>" class="btn-read"<?= str_starts_with($slink, 'http') ? ' target="_blank" rel="noopener"' : '' ?>>Play Now <svg viewBox="0 0 24 24" stroke-width="2"><polygon points="5 3 19 12 5 21"></polygon></svg></a>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
      <?php if (!$speechRows): ?>
      <p style="grid-column:1/-1;padding:2rem;text-align:center;color:#888;">No speeches in database. <a href="<?= h(site_url('admin/manage_speeches.php')) ?>">Add in Admin</a>.</p>
      <?php endif; ?>
      </div>
    </div>
    <div class="speech-slider-arrows">
      <button class="speech-arrow prev" id="speechPrev" aria-label="Previous">
        <svg viewBox="0 0 24 24" width="16" height="16" stroke="currentColor" stroke-width="1.5" fill="none"><polyline points="15 18 9 12 15 6"></polyline></svg>
      </button>
      <button class="speech-arrow next" id="speechNext" aria-label="Next">
        <svg viewBox="0 0 24 24" width="16" height="16" stroke="currentColor" stroke-width="1.5" fill="none"><polyline points="9 18 15 12 9 6"></polyline></svg>
      </button>
    </div>
  </div>
</section>

<?php if(false): /* HIDDEN RECORD BAND */ ?>
<!-- RECORD BAND -->
<section class="record-band">
  <div class="record-inner">
    <div class="record-text fade-up">
      <span class="record-label">PARLIAMENTARY RECORD</span>
      <h2 class="record-title">Not just present.<br><span class="gold">Consistently vocal.</span></h2>
      <p class="record-desc">Across two Lok Sabha terms, Maran's participation record places him among the most active MPs nationally - not just for attendance, but for the quality and frequency of floor contributions.</p>
    </div>
    <div class="record-stats fade-up delay-1">
      <div class="record-stat">
        <div class="record-num">142+</div>
        <div class="record-slabel">Speeches on record</div>
      </div>
      <div class="record-stat">
        <div class="record-num">214</div>
        <div class="record-slabel">Questions Raised</div>
      </div>
      <div class="record-stat">
        <div class="record-num">38</div>
        <div class="record-slabel">Debates participated</div>
      </div>
      <div class="record-stat">
        <div class="record-num">38</div>
        <div class="record-slabel">Debates participated</div>
      </div>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- FOOTER -->
<?php require __DIR__ . '/includes/partials/footer.php'; ?>

<script>
  // Intersection Observer for fade-up
  const observer = new IntersectionObserver((entries) => {
    entries.forEach((e, i) => {
      if (e.isIntersecting) {
        setTimeout(() => e.target.classList.add('visible'), i * 60);
        observer.unobserve(e.target);
      }
    });
  }, { threshold: 0.1 });

  document.querySelectorAll('.fade-up').forEach(el => observer.observe(el));

  // Hamburger is handled globally by footer include (window.bossToggleMenu)

  window.addEventListener('scroll', () => {
    const nav = document.querySelector('nav');
    if (!nav) return;
    if (window.scrollY > 60) {
      nav.style.borderBottomColor = 'rgba(200,150,62,0.35)';
    } else {
      nav.style.borderBottomColor = 'rgba(200,150,62,0.2)';
    }
  });

  // Mobile Slider controls
  const sGrid = document.getElementById('speechGrid');
  const sPrev = document.getElementById('speechPrev');
  const sNext = document.getElementById('speechNext');
  if (sGrid && sPrev && sNext) {
    let sIdx = 0;
    
    function updateSpeechCarousel() {
      const cards = sGrid.children;
      if (!cards || cards.length === 0) return;
      
      const containerW = sGrid.parentElement.offsetWidth;
      const cardW = cards[0].offsetWidth;
      const gap = parseFloat(window.getComputedStyle(sGrid).gap) || 0;
      
      const visibleCount = Math.floor((containerW + gap) / (cardW + gap)) || 1;
      const total = cards.length;
      // In CSS grid fallback we might have non-card children, but assuming only cards
      let actualCards = 0;
      for (let i=0; i<cards.length; i++) { if (cards[i].classList.contains('speech-card')) actualCards++; }
      const maxIdx = Math.max(0, actualCards - visibleCount);
      
      sIdx = Math.max(0, Math.min(sIdx, maxIdx));
      
      const moveX = sIdx * (cardW + gap);
      sGrid.scrollTo({ left: moveX, behavior: 'smooth' });
    }

    sGrid.addEventListener('scroll', () => {
      const cards = sGrid.children;
      if (!cards || cards.length === 0) return;
      const cardW = cards[0].offsetWidth;
      const gap = parseFloat(window.getComputedStyle(sGrid).gap) || 0;
      sIdx = Math.round(sGrid.scrollLeft / (cardW + gap));
    }, { passive: true });

    sPrev.addEventListener('click', (e) => {
      e.preventDefault();
      if (sIdx > 0) {
        sIdx--;
        updateSpeechCarousel();
      }
    });
    sNext.addEventListener('click', (e) => {
      e.preventDefault();
      sIdx++;
      updateSpeechCarousel();
    });
    window.addEventListener('resize', updateSpeechCarousel);
  }

</script>

<script>
  // Card share buttons for speeches - use native browser share
  function setupSpeechShareButtons() {
    const shareButtons = document.querySelectorAll('.btn-share-main');
    shareButtons.forEach(btn => {
      const wrap = btn.closest('.social-btn-container');
      const shareUrl = wrap?.dataset.shareUrl || window.location.href;
      
      btn.addEventListener('click', async (e) => {
        e.preventDefault();
        e.stopPropagation();
        
        const title = document.title || 'Check this out!';
        
        const shareData = {
          title: title,
          url: shareUrl
        };
        
        const block = btn.closest('.featured-inner') || btn.closest('.featured-content') || btn.closest('.speech-hero') || document;
        const img = block ? block.querySelector('img') : null;
        
        if (img && img.src && !img.src.startsWith('data:')) {
          try {
            const res = await fetch(img.src);
            const blob = await res.blob();
            const ext = blob.type.split('/')[1] || 'jpg';
            const file = new File([blob], `share_thumbnail.${ext}`, { type: blob.type });
            if (navigator.canShare && navigator.canShare({ files: [file] })) {
              shareData.files = [file];
            }
          } catch (e) {
            console.warn('Failed to attach thumbnail for sharing:', e);
          }
        }
        
        if (navigator.share) {
          try {
            await navigator.share(shareData);
          } catch (err) {
            // User cancelled or error, do nothing
          }
        } else {
          // Fallback to copy to clipboard
          try {
            await navigator.clipboard.writeText(shareUrl);
            const originalHTML = btn.innerHTML;
            btn.innerHTML = `<svg viewBox="0 0 24 24" fill="none" stroke="#C9902B" stroke-width="2"><polyline points="20 6 9 17 4 12"></polyline></svg> Copied!`;
            setTimeout(() => {
              btn.innerHTML = originalHTML;
            }, 2000);
          } catch (err) {
            // Clipboard failed too, just ignore
          }
        }
      });
    });
  }
  
  // Initialize share buttons
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', setupSpeechShareButtons);
  } else {
    setupSpeechShareButtons();
  }
</script>
</body>
</html>
