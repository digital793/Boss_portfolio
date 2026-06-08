<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/bootstrap.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Speeches – Thiru. Dayanidhi Maran</title>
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
    background:
      radial-gradient(circle at top left, rgba(18, 58, 108, 0.35), transparent 42%),
      linear-gradient(135deg, #07111f 0%, #0a1c31 45%, #081726 100%);
    padding: 118px 48px 52px;
    position: relative;
    overflow: hidden;
  }
  .hero::before {
    content: '';
    position: absolute;
    inset: 0;
    background:
      linear-gradient(115deg, rgba(255,255,255,0.02) 0%, transparent 35%),
      repeating-linear-gradient(
        -28deg,
        rgba(255,255,255,0.02) 0,
        rgba(255,255,255,0.02) 1px,
        transparent 1px,
        transparent 18px
      );
    pointer-events: none;
  }
  .hero-inner {
    max-width: 1200px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: 1.2fr 1fr;
    align-items: center;
    gap: 100px;
    position: relative;
    z-index: 1;
  }
  .hero-text {
    max-width: 600px;
  }
  .hero-label {
    font-size: 11px;
    font-weight: 700;
    letter-spacing: .12em;
    text-transform: uppercase;
    background: var(--gold-gradient);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    margin-bottom: 24px;
    display: inline-block;
  }
  .hero-title {
    font-family: var(--font-display);
    font-size: clamp(2.5rem, 5vw, 3.5rem);
    font-weight: 700;
    line-height: 1.1;
    color: var(--white);
    margin-bottom: 24px;
  }
  .hero-title .gold {
    background: var(--gold-gradient);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    display: block;
    margin-top: 4px;
  }
  .hero-desc {
    color: rgba(255,255,255,0.5);
    font-size: 14px;
    line-height: 1.6;
    max-width: 520px;
    margin-top: 24px;
  }
  .hero-stats {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 40px 0;
    margin-left: auto;
    width: 100%;
    max-width: 440px;
  }
  .stat {
    padding: 0 30px;
    text-align: center;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
  }
  .stat:nth-child(even) {
    border-left: 1px solid rgba(255,255,255,0.1);
  }
  .stat-num {
    font-family: var(--font-display);
    font-size: 2.2rem;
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
    line-height: 1.3;
    font-weight: 600;
    margin-bottom: 4px;
  }
  .stat-sub {
    font-size: 12px;
    color: rgba(255,255,255,0.4);
    font-weight: 400;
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
    border-radius: 12px;
    overflow: hidden;
    border: 1px solid #e8e8e8;
    background: var(--white);
    box-shadow: 0 4px 24px rgba(0,0,0,.07);
    transition: box-shadow .3s;
  }
  .featured-card:hover { box-shadow: 0 8px 40px rgba(0,0,0,.13); }
  .featured-img {
    width: 380px;
    min-height: 260px;
    object-fit: cover;
    flex-shrink: 0;
    position: relative;
    overflow: hidden;
  }
  .featured-img img { width: 100%; height: 100%; object-fit: cover; display: block; transition: transform .5s; }
  .featured-card:hover .featured-img img { transform: scale(1.04); }
  .play-icon {
    position: absolute;
    bottom: 12px;
    left: 12px;
    width: 32px;
    height: 32px;
    background: rgba(0,0,0,.55);
    border-radius: 6px;
    display: flex; align-items: center; justify-content: center;
  }
  .play-icon svg { width: 14px; height: 14px; fill: white; }
  .featured-body { padding: 36px 40px; flex: 1; display: flex; flex-direction: column; justify-content: center; }
  .tag {
    display: inline-block;
    align-self: flex-start;
    padding: 3px 10px;
    border-radius: 4px;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: .04em;
    text-transform: uppercase;
    margin-bottom: 16px;
  }
  .tag-parliament { background: #e8f1fb; color: #1a5a9a; }
  .tag-sports { background: #e8f7ee; color: #1a7a40; }
  .tag-infra { background: #fdf5e8; color: #8a6010; }
  .tag-healthcare { background: #fde8e8; color: #8a2020; }
  .featured-heading {
    font-family: var(--font-display);
    font-size: 1.5rem;
    font-weight: 700;
    line-height: 1.3;
    color: var(--dark);
    margin-bottom: 14px;
  }
  .featured-desc {
    font-size: 14px;
    color: #666;
    line-height: 1.7;
    margin-bottom: 28px;
  }
  .card-meta { display: flex; align-items: center; gap: 20px; }
  .card-date { display: flex; align-items: center; gap: 6px; font-size: 12.5px; color: #999; }
  .card-date svg { width: 13px; height: 13px; stroke: #bbb; fill: none; }
  .btn-share {
    display: flex; align-items: center; gap: 6px;
    background: none; border: none; color: #777; font-size: 13px; cursor: pointer; font-family: inherit;
    padding: 0; transition: color .2s;
  }
  .btn-share:hover { color: var(--dark); }
  .btn-share svg { width: 14px; height: 14px; stroke: currentColor; fill: none; }
  .btn-read {
    display: flex; align-items: center; gap: 6px;
    background: none; border: none; color: var(--dark); font-size: 13.5px; font-weight: 600;
    cursor: pointer; font-family: inherit; padding: 0; margin-left: auto;
    transition: color .2s; text-decoration: none;
  }
  .btn-read:hover { color: var(--gold); }
  .btn-read svg { width: 16px; height: 16px; stroke: currentColor; fill: none; transition: transform .2s; }
  .btn-read:hover svg { transform: translateX(3px); }

  /* ── SPEECH GRID ── */
  .speech-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; margin-top: 8px; }
  .speech-card {
    border-radius: 10px;
    overflow: hidden;
    border: 1px solid #ebebeb;
    background: var(--white);
    transition: box-shadow .3s, transform .3s;
    cursor: pointer;
  }
  .speech-card:hover { box-shadow: 0 6px 30px rgba(0,0,0,.1); transform: translateY(-3px); }
  .card-img-wrap { position: relative; overflow: hidden; height: 180px; }
  .card-img-wrap img { width: 100%; height: 100%; object-fit: cover; display: block; transition: transform .5s; }
  .speech-card:hover .card-img-wrap img { transform: scale(1.06); }
  .card-body { padding: 18px 20px 20px; }
  .card-title { font-family: var(--font-display); font-size: 0.9rem; font-weight: 700; color: var(--dark); margin-bottom: 8px; line-height: 1.35; }
  .card-desc { font-size: 13px; color: #777; line-height: 1.6; margin-bottom: 16px; }
  .card-footer { display: flex; align-items: center; justify-content: space-between; }

  /* ── VIEW ALL ── */
  .view-all-wrap { text-align: center; margin-top: 48px; }
  .btn-view-all {
    display: inline-flex; align-items: center; gap: 8px;
    border: 1.5px solid var(--dark);
    background: none; color: var(--dark);
    padding: 12px 32px; border-radius: 6px;
    font-size: 14px; font-weight: 600; font-family: inherit;
    cursor: pointer; transition: all .25s;
    text-decoration: none;
  }
  .btn-view-all:hover { background: var(--dark); color: var(--white); }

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

    .hero { padding: 102px 20px 36px; }
    .hero-inner {
      grid-template-columns: 1fr;
      gap: 28px;
      align-items: start;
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
      max-width: 100%;
      gap: 0;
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

    .speech-grid { grid-template-columns: 1fr; }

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

<?php $activePage = 'speeches'; require __DIR__ . '/includes/partials/header.php'; ?>

<!-- HERO -->
<section class="hero" id="hero">
  <div class="hero-inner">
    <div class="hero-text">
      <p class="hero-label fade-up">Parliamentary Record</p>
      <h1 class="hero-title fade-up delay-1">Not just present.<span class="gold">Consistently vocal.</span></h1>
      <p class="hero-desc fade-up delay-2">Across two Lok Sabha terms, Maran’s participation record places him among the most active MPs nationally - not just for attendance, but for the quality and frequency of floor contributions.</p>
    </div>
    <div class="hero-stats fade-up delay-3">
      <div class="stat">
        <div class="stat-num">142+</div>
        <div class="stat-label">Speeches on record</div>
        <div class="stat-sub">Speeches on record</div>
      </div>
      <div class="stat">
        <div class="stat-num">214</div>
        <div class="stat-label">Questions Raised</div>
        <div class="stat-sub">Questions Raised</div>
      </div>
      <div class="stat">
        <div class="stat-num">38</div>
        <div class="stat-label">Debates participated</div>
        <div class="stat-sub">Debates participated</div>
      </div>
      <div class="stat">
        <div class="stat-num">38</div>
        <div class="stat-label">Debates participated</div>
        <div class="stat-sub">Debates participated</div>
      </div>
    </div>
  </div>
</section>

<!-- FEATURED SPEECH -->
<section class="section" style="background: #fafafa;">
  <div class="section-inner">
    <h2 class="section-title fade-up">Featured Speech</h2>

    <?php
    // Fetch latest active speech for the featured section
    $featSp = null;
    $allActiveSpeeches = cms_list('speeches', null, true);
    if (!empty($allActiveSpeeches)) {
        // Since cms_list sorts by sort_order and then ID, we can assume the latest or highest sort order
        // But for "latest update", we should probably sort by published_on or ID desc if possible.
        // For now, we take the first one from the list (which is sort_order asc) or use cms_list_featured_first
        $featFirst = cms_list_featured_first('speeches', 1);
        $featSp = $featFirst[0] ?? null;
    }
    
    $featImg = $featSp ? cms_media_img($featSp) : '';
    $featDate = $featSp ? cms_format_date($featSp['published_on'] ?? null) : '';
    $featLink = $featSp ? (string) ($featSp['link_url'] ?? '#') : '#';
    ?>
    <div class="featured-card fade-up">
      <div class="featured-img">
        <?php if ($featImg !== ''): ?>
        <img src="<?= h($featImg) ?>" alt="">
        <?php else: ?>
        <img src="https://images.unsplash.com/photo-1541872703-74c5e44368f9?w=800&q=80" alt="Featured speech">
        <?php endif; ?>
        <div class="play-icon">
          <svg viewBox="0 0 24 24"><polygon points="5,3 19,12 5,21"/></svg>
        </div>
      </div>
      <div class="featured-body">
        <span class="tag tag-parliament"><?= h($featSp ? (string) ($featSp['tag'] ?? 'Parliament') : 'Parliament') ?></span>
        <h3 class="featured-heading"><?= h($featSp ? $featSp['title'] : 'Add speeches in Admin') ?></h3>
        <p class="featured-desc"><?= h($featSp ? (string) ($featSp['excerpt'] ?? '') : 'Manage content under Admin → Speeches.') ?></p>
        <div class="card-meta">
          <span class="card-date">
            <svg viewBox="0 0 24 24" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
            <?= $featDate !== '' ? h($featDate) : '—' ?>
          </span>
          <button type="button" class="btn-share">
            <svg viewBox="0 0 24 24" stroke-width="2"><circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><line x1="8.59" y1="13.51" x2="15.42" y2="17.49"/><line x1="15.41" y1="6.51" x2="8.59" y2="10.49"/></svg>
            Share
          </button>
          <a class="btn-read" href="<?= h($featLink) ?>"<?= ($featSp && str_starts_with($featLink, 'http')) ? ' target="_blank" rel="noopener"' : '' ?>>
            Read More
            <svg viewBox="0 0 24 24" stroke-width="2"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12,5 19,12 12,19"/></svg>
          </a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ALL SPEECHES -->
<section class="section">
  <div class="section-inner">
    <h2 class="section-title fade-up">All Speeches</h2>
    <p class="section-sub fade-up">Every word spoken in Parliament, a stand taken for Central Chennai</p>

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
          <?php if ($sim !== ''): ?>
          <img src="<?= h($sim) ?>" alt="">
          <?php else: ?>
          <img src="https://images.unsplash.com/photo-1549923746-c502d488b3ea?w=600&q=80" alt="">
          <?php endif; ?>
          <div class="play-icon"><svg viewBox="0 0 24 24" fill="white"><polygon points="5,3 19,12 5,21"/></svg></div>
        </div>
        <div class="card-body">
          <span class="tag <?= h($tagClass) ?>"><?= h((string) ($sp['tag'] ?? 'Parliament')) ?></span>
          <h4 class="card-title"><?= h($sp['title']) ?></h4>
          <p class="card-desc"><?= h((string) ($sp['excerpt'] ?? '')) ?></p>
          <div class="card-footer">
            <span class="card-date"><svg viewBox="0 0 24 24" stroke="#bbb" stroke-width="2" fill="none" width="13" height="13"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="3" y1="10" x2="21" y2="10"/></svg> <?= $sdate !== '' ? h($sdate) : '—' ?></span>
            <button type="button" class="btn-share"><svg viewBox="0 0 24 24" stroke-width="2" fill="none" stroke="currentColor" width="13" height="13"><circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><line x1="8.59" y1="13.51" x2="15.42" y2="17.49"/><line x1="15.41" y1="6.51" x2="8.59" y2="10.49"/></svg></button>
            <a href="<?= h($slink) ?>" class="btn-read" style="font-size:12.5px;"<?= str_starts_with($slink, 'http') ? ' target="_blank" rel="noopener"' : '' ?>>Read More <svg viewBox="0 0 24 24" stroke-width="2" fill="none" stroke="currentColor" width="13" height="13"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12,5 19,12 12,19"/></svg></a>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
      <?php if (!$speechRows): ?>
      <p style="grid-column:1/-1;padding:2rem;text-align:center;color:#888;">No speeches in database. <a href="<?= h(site_url('admin/manage_speeches.php')) ?>">Add in Admin</a>.</p>
      <?php endif; ?>
    </div>

    <div class="view-all-wrap fade-up">
      <a href="<?= h(site_url('speeches.php')) ?>" class="btn-view-all">View All Speeches →</a>
    </div>
  </div>
</section>

<!-- PARLIAMENTARY RECORD BAND -->
<section class="record-band">
  <div class="record-inner">
    <div class="record-text fade-up">
      <p class="record-label">Parliamentary Record</p>
      <h2 class="record-title">Not just present.<br><span class="gold">Consistently vocal.</span></h2>
      <p class="record-desc">Across two Lok Sabha terms, Maran's participation record places him among the most active MPs nationally — not just for attendance, but for the quality and frequency of floor contributions.</p>
    </div>
    <div class="record-stats fade-up">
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
</script>
</body>
</html>
