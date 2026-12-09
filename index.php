<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/bootstrap.php';
$cmsInitiatives = cms_list('featured_initiatives', 24);
$cmsNews = cms_list('in_the_news', 24);
$cmsSpeeches = cms_list('speeches', 3);
$cmsSports = cms_list('sports_wing', 12);
$cmsTestimonials = cms_list('video_testimonials', 24);
$cmsHero = cms_list('hero_banners', 10);
$cmsMapProjects = cms_map_data();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<?php seo_render_meta_tags('index', 'Thiru. Dayanidhi Maran – Member of Parliament, Chennai Central ', 'Official website of Thiru. Dayanidhi Maran, Member of Parliament for Chennai Central  constituency.'); ?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fjalla+One&family=Instrument+Sans:wght@300;400;500;600;700&family=Public+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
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
    --font-display: 'Fjalla One', sans-serif;
    --font-body: 'Instrument Sans', sans-serif;
  }

  h1, h2, h3, h4, h5, h6, .hero-title, .section-title, .metric-num, .c-stat-num, .nav-brand-main, .about-sig, .fi-title, .news-title, .speech-title, .sports-title, .test-name {
    font-family: var(--font-display) !important;
  }

  body, p, a, span, button, input, textarea, .nav-links a, .nav-cta, .hero-slide-content p, .about-text, .fi-desc, .news-meta, .speech-meta, .sports-desc, .test-text {
    font-family: var(--font-body) !important;
  }

  /* ── NAV (Styles moved to shared footer) ── */

  /* ── HERO (single video / single banner) ── */

  #hero {
    height: calc(100vh - 78px);
    margin-top: 78px;
    position: relative;
    overflow: hidden;
    background: #f3f0ea;
  }

  .hero-single { position: relative; width: 100%; height: 100%; }

  /* Background image fallback */
  .hero-single .hero-bg img { width: 100%; height: 100%; object-fit: cover; display: block; }

  /* Video should fill and cover */
  #heroVideo, #heroVideoIframe {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    border: 0;
    z-index: 0;
    background: #000;
  }

  /* Overlay for contrast */
  .hero-overlay {
    display: none;
  }

  .hero-content {
    position: absolute;
    z-index: 2;
    inset: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.65); /* The dark shadow over the video */
    mix-blend-mode: multiply; /* This allows the white text to punch a hole */
    display: flex;
    flex-direction: column;
    justify-content: flex-end;
    align-items: center;
    padding-bottom: 20px;
    overflow: hidden;
  }

  .hero-title {
    font-family: 'Fjalla One', sans-serif;
    font-size: 12vw !important;
    white-space: nowrap;
    line-height: 1;
    font-weight: 400;
    color: #fff !important; /* Pure white acts as a transparent window in multiply mode */
    -webkit-text-stroke: 0;
    text-transform: uppercase;
    letter-spacing: 0;
    text-shadow: none;
    margin: 0;
    font-style: normal;
  }
  .hero-sub {
    font-size: clamp(0.85rem, 1.5vw, 1.1rem);
    color: rgba(255,255,255,0.85);
    max-width: 660px;
    margin-top: 1rem;
    font-weight: 500;
    line-height: 1.6;
  }

  /* Hide old slider controls if present */
  .hero-arrows, .hero-dots { display: none !important; }

  @media (max-width: 768px) {
    .hero-content { bottom: 16px; }
  }

  /* ── STATS BAR ── */
  #stats-bar {
    background: var(--navy);
    padding: 3.2rem 25%;
  }
  .stats-inner {
    display: flex; justify-content: space-around; align-items: center;
    max-width: 960px; margin: 0 auto;
    flex-wrap: wrap; gap: 1.5rem;
  }
  .stat-item { text-align: center; }
  #stats-bar .stat-num {
    font-family: 'Fjalla One';
    font-size: 2.2rem;
    font-weight: 400;
    background: var(--gold-gradient);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    color: transparent;
    line-height: 1;
  }
  #stats-bar .stat-label {
    font-family: 'Instrument Sans';
    font-weight: 400;
    font-size: 0.72rem;
    letter-spacing: 0.1em;
    color: rgba(255, 255, 255, 0.7);
    margin-top: 0.5rem;
  }
  .stat-divider { width: 1px; height: 75px; background: rgba(255,255,255,0.12); }

  /* ── ABOUT ── */
  /* ── ABOUT (Styles moved to shared footer) ── */

  /* ── TRACK RECORD ── */
  #track-record {
    padding: 4rem 5%;
    background: #fff;
    min-height: 80vh;
    display: flex;
    flex-direction: column;
    justify-content: center;
  }
  .track-inner {
    max-width: 1200px; margin: 0 auto; width: 100%;
  }
  .section-header {
    text-align: center;
    margin-bottom: 3.5rem;
  }
  .section-eyebrow {
    font-family: 'Public Sans', sans-serif;
    font-weight: 600;
    font-size: 0.9rem;
    text-transform: uppercase;
    letter-spacing: 0.1em;
    background: var(--gold-gradient);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    color: transparent;
    display: inline-block;
    margin-bottom: 1.2rem;
  }
  .section-title {
    font-family: 'Fjalla One', sans-serif;
    font-size: 1.5rem;
    font-weight: 400;
    color: #0D1B2A;
    text-transform: uppercase;
    margin-bottom: 1.2rem;
  }
  .section-sub {
    font-family: 'Instrument Sans', sans-serif;
    font-size: 1.1rem;
    font-weight: 400;
    color: rgba(109, 109, 109, 0.6);
    letter-spacing: 0;
  }
  .track-tabs {
    display: flex; justify-content: center; gap: 1rem;
    margin-bottom: 3.5rem;
    flex-wrap: wrap;
  }
  .track-tab {
    padding: 1.2rem 2rem;
    border: 1px solid #949494;
    border-radius: 30px;
    font-size: 1rem;
    cursor: pointer;
    background: #fff;
    color: #787575;
    font-weight: 500;
    transition: all 0.2s;
  }
  .track-tab.active, .track-tab:hover {
    background: var(--navy);
    border-color: #F1A929;
  }
  .track-tab .tab-text {
    transition: all 0.2s;
  }
  .track-tab.active .tab-text, .track-tab:hover .tab-text {
    background: var(--gold-gradient);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    color: transparent;
  }
  .track-metrics {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    max-width: 1100px; margin: 0 auto 2.5rem;
  }
  .metric-card {
    text-align: center;
    padding: 1.5rem 0;
    position: relative;
    overflow: hidden;
    background: transparent !important;
    box-shadow: none !important;
    border-radius: 0 !important;
    border: none !important;
    transform: none !important;
  }
  .metric-card:hover {
    transform: none !important;
    box-shadow: none !important;
  }
  .metric-card:not(:last-child)::before {
    content: '';
    position: absolute;
    right: 0;
    top: 15%;
    bottom: 15%;
    width: 2px;
    background: #EAEAEA;
  }
  .metric-card::after {
    content: '';
    position: absolute;
    bottom: 0; left: 0; right: 0;
    height: 3px;
    background: var(--gold-gradient);
    transform: scaleX(0);
    transition: transform 0.3s;
  }
  .metric-card:hover::after { transform: scaleX(1); }
  .metric-num {
    font-family: 'Fjalla One', sans-serif;
    font-size: 6.5rem;
    font-weight: 400;
    color: #181F68;
    line-height: 1;
    display: inline-block;
    margin-bottom: 0.8rem;
  }
  .metric-label {
    font-family: 'Instrument Sans', sans-serif;
    font-size: 0.95rem;
    font-weight: 600;
    color: #000;
    margin-bottom: 0.4rem;
    display: block;
  }
  .metric-note {
    font-family: 'Instrument Sans', sans-serif;
    font-size: 0.85rem;
    color: #747474;
    display: block;
  }
  .track-cta {
    text-align: center;
  }
  .btn-outline {
    display: inline-block;
    margin-top: 50px;
    padding: 0.75rem 2.2rem;
    border: 2px solid var(--gold);
    color: var(--gold-dark);
    text-decoration: none;
    font-size: 0.82rem;
    font-weight: 600;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    transition: all 0.2s;
    background: transparent;
    cursor: pointer;
    border-radius: 20px;
  }
  .btn-outline:hover {
    background: var(--gold);
    color: #fff;
  }
  .btn-solid {
    display: inline-block;
    padding: 0.9rem 2.5rem;
    background: var(--gold);
    color: #fff;
    text-decoration: none;
    font-size: 0.82rem;
    font-weight: 700;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    transition: background 0.2s;
    cursor: pointer;
    border: none;
  }
  .btn-solid:hover { background: var(--gold-dark); }

  /* ── CONSTITUENCY MAP ── */
  .map-tabs-nav {
    background: #0D1B2A;
    height: 58px;
    display: flex;
    align-items: center;
    padding: 0 80px;
    position: static;
    top: 70px; /* Adjusted for main nav height */
    z-index: 100;
  }
  .tabs-wrapper {
    display: flex;
    gap: 0;
    width: 100%;
    justify-content: space-between;
  }
  .period-tab {
    padding: 0;
    height: 58px;
    border: none;
    background: transparent;
    color: #868686;
    font-family: var(--font-body);
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    white-space: nowrap;
    transition: color 0.2s;
    position: relative;
    display: flex;
    align-items: center;
  }
  .period-tab::after {
    content: '';
    position: absolute;
    bottom: 0; left: 0; right: 0;
    height: 2px;
    background: linear-gradient(to right, #C69214 0%, #E6C200 35%, #C78207 75%, #D0A208 100%);
    opacity: 0;
    transition: opacity 0.2s;
  }
  .period-tab:hover {
    background: linear-gradient(to right, #C69214 0%, #E6C200 35%, #C78207 75%, #D0A208 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    color: transparent;
  }
  .period-tab.active {
    background: linear-gradient(to right, #C69214 0%, #E6C200 35%, #C78207 75%, #D0A208 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    color: transparent;
  }
  .period-tab.active::after {
    opacity: 1;
  }

  .map-tabs-mobile {
    display: none;
    width: 100%;
    padding: 0 20px;
  }
  .map-tabs-mobile select {
    width: 100%;
    height: 42px;
    background: #1A2D3F;
    border: 1px solid rgba(201,144,43,0.3);
    border-radius: 8px;
    color: #fff;
    padding: 0 12px;
    font-family: var(--font-body);
    font-size: 14px;
    outline: none;
    cursor: pointer;
    appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' fill='none' viewBox='0 0 12 8'%3E%3Cpath d='M1 1l5 5 5-5' stroke='%23C9902B' stroke-width='2' stroke-linecap='round'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 14px center;
  }

  .map-hero-section {
    text-align: center;
    padding: 48px 24px 20px;
  }
  .hero-label {
    font-family: 'Public Sans', sans-serif !important;
    font-size: 15px;
    font-weight: 600;
    letter-spacing: 1.1px;
    background: linear-gradient(to right, #C69214 0%, #E6C200 35%, #C78207 75%, #D0A208 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    color: transparent;
    text-transform: uppercase;
    margin-bottom: 12px;
    display: inline-block;
  }
  .map-hero-section h1 {
    font-family: 'Fjalla One', sans-serif !important;
    font-size: 25px;
    font-weight: 400 !important;
    line-height: 1.1;
    letter-spacing: -0.4px;
    margin-bottom: 12px;
    color: #0D1B2A;
    text-transform: uppercase;
  }
  .map-hero-section p {
    font-family: 'Instrument Sans', sans-serif !important;
    font-weight: 400 !important;
    font-size: 13px;
    color: rgba(109,109,109,0.6);
    line-height: 1.6;
    margin: 0 auto 12px;
  }
  .hero-rule {
    width: 32px;
    height: 1px;
    background: var(--gold-gradient);
    margin: 0 auto;
  }

  .map-main-wrap {
    max-width: 1280px;
    margin: 0 auto;
    padding: 0 5% 0;
    display: flex;
    gap: 32px;
    align-items: flex-start;
    position: relative;
  }

  .map-card {
    padding: 16px;
    flex: 1;
    min-width: 0;
    margin: 0 auto;
    display: flex;
    flex-direction: column;
  }

  .map-main-wrap:not(.panel-open) {
    justify-content: center;
  }
  .map-main-wrap:not(.panel-open) .map-card {
    max-width: 720px;
  }

  #map-container {
    width: 100%;
    flex: 1;
    display: flex;
    align-items: center;
    justify-content: center;
    min-height: 0;
  }

  #mainMap {
    width: 100%;
    height: auto;
    max-width: 680px;
    max-height: 420px;
    object-fit: contain;
    overflow: visible;
  }

  .cpath {
    fill: #FEFDF6;
    stroke: #424242;
    stroke-width: 1;
    stroke-miterlimit: 10;
    cursor: pointer;
    transition: fill 0.22s ease, stroke 0.22s ease;
  }
  .cpath:hover { fill: #F0E8D0; stroke: #C9902B; }
  .cpath.selected {
    fill: #EDD99A;
    stroke: #C9902B;
    stroke-width: 2;
  }

  .clabel { pointer-events: none; user-select: none; }
  .clabel-name {
    font-family: 'Times New Roman', serif;
    font-size: 12px;
    font-weight: 400;
    fill: #000;
  }
  .clabel-num {
    font-family: 'Times New Roman', serif;
    font-size: 12px;
    font-weight: 400;
    fill: #000;
  }


  .pin-group { transition: opacity 0.22s; }
  .pin-group.hidden { opacity: 0; pointer-events: none; }
  .pin-anchor { cursor: pointer; }
  .pin-shape { transition: filter 0.15s; }
  .pin-anchor:hover .pin-shape { filter: brightness(1.15); }

  .legend {
    display: flex;
    gap: 24px;
    flex-wrap: wrap;
    margin-top: 18px;
    padding-top: 14px;
    border-top: 1px solid rgba(45,74,99,0.08);
  }
  .leg-item {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 12.6px;
    color: #8D8A8A;
    font-weight: 500;
  }
  .leg-dot {
    width: 12px; height: 12px;
    background: inherit;
    border-radius: 50% 50% 50% 0;
    transform: rotate(-45deg);
    position: relative;
    display: inline-block;
    margin-right: 8px;
  }
  .leg-dot::after {
    content: "";
    position: absolute;
    width: 4px; height: 4px;
    background: #000;
    border-radius: 50%;
    top: 50%; left: 50%;
    transform: translate(-50%, -50%);
  }
  /* Remove previous dot styles */
  .leg-dot::before { display: none; }

  .right-panel {
    width: 0;
    min-width: 0;
    flex-shrink: 0;
    display: flex;
    flex-direction: column;
    gap: 24px;
    position: sticky;
    top: 128px;
    opacity: 0;
    pointer-events: none;
    overflow: hidden;
    transition: width 0.45s cubic-bezier(0.4, 0, 0.2, 1),
                opacity 0.3s cubic-bezier(0.4, 0, 0.2, 1) 0.08s,
                min-width 0.45s cubic-bezier(0.4, 0, 0.2, 1);
  }
  .right-panel.visible {
    width: 460px;
    min-width: 460px;
    opacity: 1;
    pointer-events: all;
    overflow: visible;
  }

  .filter-card {
    padding: 24px;
  }
  .filter-title {
    font-size: 12px;
    font-weight: 600;
    color: #6D6D6D;
    text-transform: uppercase;
    letter-spacing: 0.1em;
    margin-bottom: 16px;
  }
  .filter-chips { display: flex; flex-wrap: wrap; gap: 8px; }
  .chip {
    padding: 7px 16px;
    border-radius: 999px;
    border: 1.05px solid rgba(45,74,99,0.08);
    background: rgba(26,45,63,0.01);
    font-family: var(--font-body);
    font-size: 12.6px;
    color: #8D8A8A;
    cursor: pointer;
    transition: all 0.16s ease;
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 6px;
  }
  .chip .chip-dot {
    width: 12px; height: 12px;
    background: inherit;
    border-radius: 50% 50% 50% 0;
    transform: rotate(-45deg);
    position: relative;
    display: inline-block;
  }
  .chip .chip-dot::after {
    content: "";
    position: absolute;
    width: 4px; height: 4px;
    background: #000;
    border-radius: 50%;
    top: 50%; left: 50%;
    transform: translate(-50%, -50%);
  }
  .chip .chip-dot::before { display: none; }
  .chip:hover { border-color: #C9902B; color: #C9902B; }
  .chip.active {
    border-color: #C9902B;
    background: #FBF0D8;
    color: #C9902B;
    font-weight: 600;
  }

  .projects-card {
    padding: 24px;
  }

  .const-name {
    font-family: var(--font-display);
    font-size: 24px;
    font-weight: 700;
    margin-bottom: 6px;
    color: #0D1B2A;
  }
  .const-meta {
    font-size: 12px;
    color: #6D6D6D;
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 20px;
  }
  .meta-dot {
    width: 4px; height: 4px;
    border-radius: 50%;
    background: var(--gold-gradient);
    flex-shrink: 0;
  }

  .project-list { display: flex; flex-direction: column; gap: 8px; }
  .project-item {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 12px 14px;
    border-radius: 12px;
    border: 1px solid rgba(45,74,99,0.08);
    background: #FCFBF8;
    cursor: pointer;
    transition: all 0.18s ease;
    animation: fadeUpMap 0.3s ease both;
  }
  .project-item:hover {
    border-color: #C9902B;
    background: #FBF0D8;
    transform: translateX(3px);
  }
  .proj-icon {
    width: 40px; height: 40px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
  }
  .proj-info { flex: 1; min-width: 0; }
  .proj-name {
    font-size: 13px;
    font-weight: 600;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    color: #0D1B2A;
  }
  .proj-year { font-size: 11px; color: #6D6D6D; margin-top: 2px; }
  .proj-amt {
    font-family: var(--font-display);
    font-size: 14px;
    font-weight: 700;
    background: var(--gold-gradient);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    white-space: nowrap;
    flex-shrink: 0;
  }

  .modal-overlay {
    position: fixed;
    inset: 0;
    background: rgba(8,5,2,0.5);
    backdrop-filter: blur(6px);
    z-index: 999;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
    opacity: 0;
    pointer-events: none;
    transition: opacity 0.25s;
  }
  .modal-overlay.open { opacity: 1; pointer-events: all; }
  .modal {
    background: #FFFFFF;
    border-radius: 20px;
    max-width: 520px !important;
    width: 90% !important;
    max-height: 90vh;
    overflow-y: auto;
    transform: translateY(24px) scale(0.97);
    transition: transform 0.3s cubic-bezier(.34,1.4,.64,1);
    box-shadow: 0 32px 80px rgba(0,0,0,0.22);
    position: relative;
    margin: auto !important;
  }
  .modal-overlay.open .modal { transform: translateY(0) scale(1); }

  .modal-hero-emoji {
    width: 100%;
    height: 180px;
    border-radius: 20px 20px 0 0;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 64px;
    background: #FCFBF8;
  }
  .modal-img-wrap { position: relative; }
  .modal-close {
    position: absolute;
    top: 14px; right: 14px;
    width: 30px; height: 30px;
    border-radius: 50%;
    background: rgba(255,255,255,0.94);
    border: 1px solid rgba(45,74,99,0.08);
    cursor: pointer;
    font-size: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #0D1B2A;
    z-index: 2;
    box-shadow: 0 2px 12px rgba(0,0,0,0.1);
    transition: background 0.15s;
  }
  .modal-close:hover { background: #fff; }

  .modal-body { padding: 24px 28px 28px; }
  .modal-cat {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 10px;
    font-weight: 600;
    letter-spacing: 0.08em;
    margin-bottom: 10px;
    padding: 4px 12px;
    border-radius: 999px;
    text-transform: uppercase;
  }
  .modal-cat-dot { width: 5px; height: 5px; border-radius: 50%; }
  .modal-title {
    font-family: var(--font-display);
    font-size: 22px;
    font-weight: 700;
    line-height: 1.25;
    margin-bottom: 10px;
    color: #0D1B2A;
  }
  .modal-desc {
    font-size: 13.5px;
    color: #6D6D6D;
    line-height: 1.6;
    margin-bottom: 20px;
    font-weight: 400;
  }
  .modal-stats {
    display: grid;
    grid-template-columns: repeat(3,1fr);
    gap: 1px;
    background: rgba(45,74,99,0.08);
    border-radius: 12px;
    overflow: hidden;
    margin-bottom: 20px;
  }
  .modal-stat { background: #FCFBF8; padding: 14px 8px; text-align: center; }
  .stat-val {
    font-family: var(--font-display);
    font-size: 18px;
    font-weight: 700;
    background: var(--gold-gradient);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    display: block;
  }
  .stat-label { font-size: 10px; color: #6D6D6D; margin-top: 3px; letter-spacing: 0.05em; display: block; }
  .modal-actions { display: flex; gap: 8px; }
  .btn-share-map {
    padding: 10px 16px;
    border-radius: 999px;
    border: 1.5px solid rgba(45,74,99,0.08);
    background: transparent;
    font-family: var(--font-body);
    font-size: 12px;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 6px;
    color: #6D6D6D;
    transition: all 0.16s;
  }
  .btn-share-map:hover { border-color: #C9902B; color: #C9902B; }
  .btn-view-map {
    flex: 1; padding: 12px;
    border-radius: 10px;
    border: none;
    background: var(--gold-gradient);
    color: #fff;
    font-family: var(--font-body);
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    transition: opacity 0.16s;
    box-shadow: 0 4px 12px rgba(201,144,43,0.25);
  }
  .btn-view-map:hover { opacity: 0.9; }

  @keyframes fadeUpMap {
    from { opacity: 0; transform: translateY(12px); }
    to { opacity: 1; transform: translateY(0); }
  }

  @media (min-width: 1025px) {
    .map-hero-section { padding: 32px 24px 16px; }
    .map-main-wrap { 
      max-height: none;
      overflow: visible;
      padding-bottom: 0;
    }
    .map-card, .right-panel {
      height: auto;
      max-height: 600px;
    }
    .projects-card {
      flex: 1;
      overflow-y: auto;
      min-height: 0;
    }
    .right-panel {
      display: flex;
      flex-direction: column;
    }
  }

  @media (max-width: 1024px) {
    .map-tabs-nav { padding: 0; top: 0; }
    .tabs-wrapper { display: none; }
    .map-tabs-mobile { display: block; }
    .map-main-wrap { padding: 0 20px 0; flex-direction: column; }
    .right-panel { width: 100% !important; min-width: 0 !important; position: static; box-sizing: border-box; }
    .right-panel:not(.visible) { display: none !important; }
    .right-panel.visible { display: flex !important; width: 100% !important; min-width: 0 !important; }
    .impact-metrics-section { padding-top: 0; }
    .map-main-wrap:not(.panel-open) + .impact-metrics-section { margin-top: -4rem; }
  }

  /* ── INITIATIVES SLIDER ── */
  /* "?"? IMPACT METRICS SECTION "?"? */
  .impact-metrics-section {
    background: #FFFFFF;
    padding: 1.5rem 5% 3rem;
    position: relative;
    z-index: 10;
    display: flex;
    justify-content: center;
    transition: margin-top 0.3s ease;
  }
  .impact-metrics-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 1.5rem;
    max-width: 1280px;
    width: 100%;
  }
  .impact-card {
    background: #FCFBF8;
    border: 1px solid rgba(0,0,0,0.08);
    border-radius: 12px;
    padding: 2.5rem 1rem;
    text-align: center;
    box-shadow: 0 4px 14px rgba(0,0,0,0.02);
    transition: transform 0.2s, box-shadow 0.2s;
  }
  .impact-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.05);
  }
  .impact-icon {
    width: 32px;
    height: 32px;
    margin: 0 auto 1rem;
  }
  .impact-icon svg {
    width: 100%;
    height: 100%;
  }
  .impact-card h3 {
    font-family: 'Fjalla One', sans-serif !important;
    font-size: 2rem;
    color: #0D1B2A;
    margin-bottom: 0.5rem;
    font-weight: 400 !important;
  }
  .impact-card p {
    font-family: var(--font-body) !important;
    font-size: 0.9rem;
    color: #747474;
  }

  @media (max-width: 1024px) {
    .impact-metrics-grid { grid-template-columns: repeat(2, 1fr); gap: 1.5rem; }
  }
  @media (max-width: 600px) {
    .impact-metrics-grid { grid-template-columns: repeat(2, 1fr); gap: 1rem; }
    .impact-metrics-section { padding: 1rem 5% 3rem; }
  }

  #initiatives {
    padding: 4rem 5%;
    background: #FFFFFF;
    min-height: 80vh;
    display: flex;
    flex-direction: column;
    justify-content: center;
    overflow: hidden;
  }
  .initiatives-inner {
    max-width: 1200px; margin: 0 auto; width: 100%;
  }
  .initiatives-slider-container {
    max-width: 1200px;
    margin: 0 auto;
    position: relative;
    padding: 0 50px;
  }
  .initiatives-slider {
    overflow: hidden;
  }
  .initiatives-track {
    display: flex;
    gap: 2rem;
    transition: transform 0.5s cubic-bezier(0.16, 1, 0.3, 1);
  }
  .initiative-card {
    flex: 0 0 calc(33.333% - 1.34rem);
    background: #FCFBF8 !important;
    border-radius: 16px;
    border: 1px solid #f0f0f0;
    box-shadow: 0 4px 20px rgba(0,0,0,0.03);
    overflow: hidden;
    display: flex;
    flex-direction: column;
    text-decoration: none;
    color: inherit;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
  }
  .initiative-card:hover { 
    transform: translateY(-5px);
    box-shadow: 0 8px 30px rgba(0,0,0,0.08);
    border-color: transparent;
    background: linear-gradient(#FCFBF8, #FCFBF8) padding-box,
                linear-gradient(to right, #C69214 0%, #E6C200 35%, #C78207 75%, #D0A208 100%) border-box;
  }
  .card-img {
    width: 100%;
    aspect-ratio: 16/10;
    overflow: hidden;
    position: relative;
  }
  .card-img img { 
    width: 100%; 
    height: 100%; 
    object-fit: cover; 
  }
  
  .card-body { 
    padding: 1.5rem 1.75rem 1.85rem; 
    flex: 1;
    display: flex;
    flex-direction: column;
  }
  .card-tag {
    display: inline-block;
    font-family: var(--font-body);
    font-size: 0.75rem;
    font-weight: 600;
    padding: 0.35rem 0.85rem;
    border-radius: 6px;
    border: none;
    margin-bottom: 1rem;
    align-self: flex-start;
    letter-spacing: 0.02em;
    background: #EAF3FB;
    color: #1a5276;
  }
  .card-tag-education {
    background: #EEFBEA;
    color: #2d6a1e;
  }
  .card-title {
    font-family: 'Fjalla One', sans-serif;
    font-size: 1.15rem;
    font-weight: 400;
    color: #0D1B2A;
    margin-bottom: 0.6rem;
    line-height: 1.35;
  }
  .card-desc { 
    font-family: var(--font-body);
    font-size: 0.85rem; 
    color: #6D6D6D; 
    line-height: 1.65; 
    margin-bottom: 1.5rem;
    flex: 1;
  }
  .card-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding-top: 0;
    border-top: none;
  }
  .card-date-wrap {
    display: flex;
    align-items: center;
    gap: 0.65rem;
    font-size: 0.85rem;
    color: #868e96;
  }
  .card-footer-right {
    display: flex;
    align-items: center;
    gap: 1.5rem;
  }
  .card-share-btn {
    background: none;
    border: none;
    padding: 0;
    cursor: pointer;
    color: #495057;
    display: flex;
    align-items: center;
    transition: color 0.2s;
  }
  .card-share-btn:hover { color: var(--gold); }

  .card-more-wrap {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-family: var(--font-body);
    font-size: 0.82rem;
    font-weight: 700;
    color: #0D1B2A;
    transition: all 0.2s;
  }
  .card-more-wrap:hover { 
    background: var(--gold-gradient);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
  }

  .view-all-initiatives,
  .view-all-speeches {
    font-family: var(--font-body);
    font-weight: 600;
    color: #181F68;
    font-size: 0.9rem;
    text-decoration: none;
    transition: all 0.25s ease;
    border: 1.5px solid #181F68;
    border-radius: 8px;
    padding: 0.7rem 2rem;
    display: inline-block;
  }
  .view-all-initiatives:hover,
  .view-all-speeches:hover { 
    background: #181F68; 
    color: #fff; 
    border-color: #181F68; 
  }

  /* Slider Arrows */
  .initiatives-arrow {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    width: 44px;
    height: 44px;
    background: #fff;
    border: 1px solid var(--border);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    z-index: 10;
    transition: all 0.2s;
    font-size: 1.5rem;
    color: var(--navy);
    box-shadow: 0 4px 12px rgba(0,0,0,0.05);
  }
  .initiatives-arrow:hover {
    background: var(--navy);
    color: #fff;
    border-color: var(--navy);
  }
  .initiatives-arrow.prev { left: -10px; }
  .initiatives-arrow.next { right: -10px; }
  .initiatives-arrow.disabled {
    opacity: 0;
    pointer-events: none;
  }

  @media (max-width: 1024px) {
    .initiative-card { flex: 0 0 calc(50% - 1rem); }
  }
  @media (max-width: 768px) {
    .initiatives-slider-container { padding: 0; }
    .initiatives-track { gap: 1rem; }
    .initiative-card { flex: 0 0 100%; }
    .initiatives-arrow { display: none; }
    .initiatives-slider { overflow: visible; }
    #initiatives { overflow: visible; }
  }

  /* ── NEWS ── */
  #news {
    padding: 3rem 5%;
    background: #FFFFFF;
    min-height: 80vh;
    display: flex;
    flex-direction: column;
    justify-content: center;
  }
  .news-slider {
    max-width: 1200px; margin: 0 auto;
    position: relative;
    width: 100%;
  }
  .news-track {
    display: flex; gap: 20px;
    transition: transform 0.5s cubic-bezier(0.16, 1, 0.3, 1);
  }
  .news-card {
    flex: 0 0 calc(33.333% - 14px);
    padding: 2.5rem;
    min-width: 300px;
    min-height: 420px;
    display: flex;
    flex-direction: column;
    background: #FCFBF8 !important;
    border: none;
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.03);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    position: relative;
    /* overflow: hidden removed to allow perfect mask curving */
  }
  .news-card::after {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0; bottom: 0;
    border-radius: 12px;
    border-top: 4px solid transparent;
    background: linear-gradient(to right, #C69214 0%, #E6C200 35%, #C78207 75%, #D0A208 100%) border-box;
    -webkit-mask: linear-gradient(#fff 0 0) padding-box, linear-gradient(#fff 0 0);
    -webkit-mask-composite: xor;
    mask-composite: exclude;
    pointer-events: none;
  }
  .news-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(201,144,43,0.1);
  }
  .news-source {
    font-size: 0.95rem;
    font-weight: 600;
    color: #737373;
    margin-bottom: 1.2rem;
    display: block;
    padding-bottom: 1rem;
    border-bottom: 1px solid #737373;
  }
  .news-title {
    font-family: 'Fjalla One', sans-serif;
    font-size: 1.9rem;
    font-weight: 400;
    color: #0D1B2A;
    line-height: 1.35;
    margin-bottom: 1.5rem;
    flex: 1;
  }
  .news-date {
    font-size: 0.9rem;
    color: var(--text-light);
    display: block;
    margin-bottom: 1.5rem;
  }
  .news-link {
    font-size: 1rem;
    background: linear-gradient(to right, #C69214 0%, #E6C200 35%, #C78207 75%, #D0A208 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    text-decoration: none;
    font-weight: 700;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    transition: gap 0.2s;
  }
  .news-link:hover {
    gap: 10px;
  }
  .news-slider .slider-controls {
    display: flex; justify-content: center; gap: 10px; margin-top: 2rem;
  }
  .news-slider .slider-btn {
    width: 38px; height: 38px;
    border: 1px solid var(--border);
    border-radius: 50%;
    background: #fff;
    cursor: pointer;
    font-size: 1.1rem;
    color: var(--navy);
    transition: all 0.2s;
    display: flex; align-items: center; justify-content: center;
    box-shadow: 0 4px 10px rgba(0,0,0,0.05);
  }
  .news-slider .slider-btn:hover { background: var(--navy); color: #fff; border-color: var(--navy); }

  .news-footer-cta {
    text-align: center;
    margin-top: 2.5rem;
  }
  .btn-gold-solid {
    display: inline-block;
    padding: 0.7rem 2rem;
    background: transparent;
    color: #181F68;
    text-decoration: none;
    font-family: var(--font-body);
    font-size: 0.9rem;
    font-weight: 600;
    border-radius: 8px;
    transition: all 0.25s ease;
    border: 1.5px solid #181F68;
    cursor: pointer;
    box-shadow: none;
  }
  .btn-gold-solid:hover {
    background: #181F68;
    color: #fff;
    border-color: #181F68;
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(0,0,0,0.1);
  }

  /* ── SPEECHES ── */
  #speeches {
    padding: 4rem 5%;
    background: #FFFFFF;
    min-height: 80vh;
    display: flex;
    flex-direction: column;
    justify-content: center;
  }
  .speeches-inner {
    max-width: 1200px; margin: 0 auto; width: 100%;
  }
  .speech-cards {
    display: grid; grid-template-columns: repeat(3, 1fr); gap: 2rem;
    margin-top: 1.5rem;
  }
  .speeches-slider-controls { display: none; }
  .speech-card {
    background: #FCFBF8 !important;
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.03);
    overflow: hidden;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    display: flex;
    flex-direction: column;
  }
  .speech-card:hover { 
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.08); 
  }
  .speech-thumb {
    width: 100%; height: 220px;
    background: var(--navy);
    position: relative;
    overflow: hidden;
    cursor: pointer;
  }
  .speech-thumb img { width: 100%; height: 100%; object-fit: cover; opacity: 1; }
  .play-btn {
    position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%);
    width: 48px; height: 48px;
    border-radius: 50%;
    background: #fff;
    display: flex; align-items: center; justify-content: center;
    color: #0D1B2A;
    box-shadow: 0 4px 10px rgba(0,0,0,0.15);
    transition: transform 0.2s;
  }
  .speech-thumb:hover .play-btn { transform: translate(-50%, -50%) scale(1.1); }
  .speech-body { padding: 1.5rem 1.8rem; display: flex; flex-direction: column; flex: 1; }
  .speech-tag {
    display: inline-block;
    padding: 0.35rem 0.8rem;
    background: #EAF3FB;
    color: #000;
    border: none;
    border-radius: 6px;
    font-size: 0.75rem;
    font-weight: 600;
    margin-bottom: 1rem;
    align-self: flex-start;
  }
  .speech-title {
    font-family: 'Fjalla One', sans-serif;
    font-size: 1.25rem; font-weight: 400;
    color: #0D1B2A; margin-bottom: 0.6rem;
    line-height: 1.35;
  }
  .speech-desc { font-size: 0.85rem; color: #6D6D6D; line-height: 1.6; margin-bottom: 1.5rem; flex: 1; }
  .speech-card .card-footer {
    display: flex; align-items: center; justify-content: space-between;
    padding-top: 0; border-top: none;
  }
  .speech-date-wrap {
    display: flex; align-items: center; gap: 0.5rem;
    font-size: 0.8rem; color: #868e96; font-weight: 500;
  }
  .speech-footer-right {
    display: flex;
    align-items: center;
    gap: 1.2rem;
  }
  .speech-share-btn {
    background: none;
    border: none;
    padding: 0;
    cursor: pointer;
    color: #000;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: color 0.2s, transform 0.2s;
  }
  .speech-share-btn:hover {
    color: #D0A208;
    transform: scale(1.15);
  }
  .speech-share-btn svg {
    transition: stroke 0.2s;
  }
  .speech-share-btn:hover svg {
    stroke: #D0A208;
  }
  .speech-link {
    font-size: 0.85rem; color: #000; font-weight: 700; text-decoration: none;
    transition: color 0.2s;
    display: inline-block;
  }
  .speech-link:hover {
    background: var(--gold-gradient);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
  }

  /* ── SPORTS WING ── */
  #sports {
    background: var(--navy);
    padding: 6rem 5%;
    color: #fff;
    text-align: center;
  }
  .sports-inner {
    max-width: 1000px; margin: 0 auto;
  }
  .sports-text { margin-bottom: 3.5rem; }
  .sports-text .section-eyebrow { 
    background: var(--gold-gradient);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.1em;
    margin-bottom: 12px;
    display: block;
  }
  .sports-text .section-title { 
    font-family: 'Fjalla One', sans-serif; 
    font-size: clamp(32px, 4vw, 48px); 
    font-weight: 400; 
    color: var(--white); 
    margin-bottom: 16px;
    text-transform: none;
  }
  .sports-text .section-sub { 
    font-size: 15px; 
    color: rgba(255,255,255,0.6); 
    max-width: 600px; 
    margin: 0 auto; 
    line-height: 1.5; 
  }
  
  .sports-slider {
    position: relative;
    border-radius: 2rem;
    overflow: hidden;
    box-shadow: 0 20px 50px rgba(0,0,0,0.3);
  }
  .sports-slides { display: flex; transition: transform 0.6s cubic-bezier(0.16, 1, 0.3, 1); }
  .sports-slide {
    flex: 0 0 100%;
    position: relative;
  }
  .sports-slide img { width: 100%; aspect-ratio: 4/3; object-fit: cover; }
  
  .sports-slide-caption {
    position: absolute; bottom: 0; left: 0; right: 0;
    background: linear-gradient(to top, rgba(0,0,0,0.9) 0%, transparent 100%);
    padding: 3rem 2.5rem 2rem;
    color: #fff;
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
    text-align: left;
  }
  .sports-caption-left { max-width: 70%; }
  .sports-caption-left h4 { font-family: var(--font-display); font-size: 2.2rem; font-weight: 300; margin-bottom: 0.8rem; }
  .sports-caption-left p { font-family: var(--font-body); font-weight: 300; font-size: 1.1rem; color: #fff; line-height: 1.6; }
  .sports-caption-right a {
    color: #fff; text-decoration: none; font-size: 0.9rem; font-weight: 600;
    display: flex; align-items: center; gap: 8px; opacity: 0.8; transition: opacity 0.2s;
  }
  .sports-caption-right a:hover { opacity: 1; }

  .sports-slide-controls {
    position: absolute; top: 50%; transform: translateY(-50%);
    width: 100%; display: flex; justify-content: space-between; padding: 0 1.5rem;
    pointer-events: none;
  }
  .sports-ctrl {
    pointer-events: all;
    width: 44px; height: 44px;
    background: rgba(255,255,255,0.2);
    backdrop-filter: blur(4px);
    -webkit-backdrop-filter: blur(4px);
    border: none; border-radius: 50%; cursor: pointer; color: #fff;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.5rem;
    transition: all 0.3s ease;
  }
  .sports-ctrl:hover {
    background: #fff;
    color: var(--navy);
    transform: scale(1.1);
  }

  .sports-footer { margin-top: 4rem; }
  .btn-white-gold {
    display: inline-block;
    padding: 1rem 2.5rem;
    background: linear-gradient(to right, #C69214 0%, #E6C200 35%, #C78207 75%, #D0A208 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    text-decoration: none;
    font-size: 0.95rem;
    font-weight: 700;
    border: 1px solid var(--gold);
    border-radius: 8px;
    transition: all 0.2s;
  }
  .btn-white-gold:hover { transform: translateY(-3px); opacity: 0.8; }

  @media (max-width: 768px) {
    .sports-slide-caption { flex-direction: column; align-items: flex-start; gap: 1rem; padding: 2rem 1.5rem 1.5rem; }
    .sports-caption-left h4 { font-size: 1.4rem; }
    .sports-caption-right { align-self: flex-end; }
  }

  /* ── LEGACY ── */
  #legacy {
    position: relative;
    padding: 10rem 5%;
    background-image: url('<?= asset_public_url("Boss Website Assets/About us/Murasoli Maran art.png") ?>');
    background-size: cover;
    background-position: center;
    background-attachment: fixed;
    color: #fff;
    text-align: center;
    overflow: hidden;
  }
  #legacy::before {
    content: "";
    position: absolute;
    top: 0; left: 0; right: 0; bottom: 0;
    background: rgba(13, 27, 42, 0.85); /* Dark navy overlay */
    z-index: 1;
  }
  .legacy-inner {
    position: relative;
    z-index: 2;
    max-width: 800px;
    margin: 0 auto;
    display: flex;
    flex-direction: column;
    align-items: center;
  }
  #legacy .section-title { color: #fff; margin-bottom: 2rem; }
  #legacy .section-sub { color: rgba(255,255,255,0.8); }
  .legacy-text p { 
    font-size: 1.1rem; 
    line-height: 1.8; 
    color: rgba(255,255,255,0.9); 
    margin-bottom: 1.5rem; 
  }
  .legacy-text .link-arrow {
    background: linear-gradient(to right, #C69214 0%, #E6C200 35%, #C78207 75%, #D0A208 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    color: transparent;
    border-bottom: 1px solid var(--gold);
    padding-bottom: 4px;
    font-weight: 600;
    display: inline-block;
  }
  .legacy-text .link-arrow:hover {
    background: #fff;
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    color: transparent;
    border-color: #fff;
  }

  /* ── VIDEO TESTIMONIALS ── */
  #testimonials {
    padding: 6rem 5%;
    background: #FFFFFF;
    display: flex;
    flex-direction: column;
    align-items: center;
  }
  #testimonials .section-eyebrow {
    color: var(--gold);
    text-transform: uppercase;
    font-weight: 700;
    letter-spacing: 1px;
    margin-bottom: 0.5rem;
  }
  #testimonials .section-title {
    font-family: 'Fjalla One', sans-serif;
    color: #000;
    text-transform: uppercase;
    font-size: 3rem;
    margin-bottom: 0;
  }
  #testimonials .section-sub { display: none; } /* Hide as per image */
  
  .testimonials-slider {
    width: 100%;
    max-width: 1400px;
    margin-top: 0rem;
    padding-top: 0rem;
    padding-bottom: 1rem;
    position: relative;
    overflow: hidden;
  }
  .testimonials-track {
    display: flex;
    gap: 16px;
    padding: 10px 0;
    transition: transform 0.5s cubic-bezier(0.16, 1, 0.3, 1);
  }
  .testimonial-card {
    flex: 0 0 31%;
    min-width: 300px;
    display: flex;
    flex-direction: column;
    background: transparent;
    padding: 0;
    border: none !important;
    box-shadow: none !important;
    transition: transform 0.3s ease !important;
  }
  .testimonial-card::after { content: none !important; display: none !important; } 

  .test-thumb {
    width: 100%;
    aspect-ratio: 16/9;
    background: #0D1B2A;
    border-radius: 12px;
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    margin-bottom: 1.5rem;
    border: none !important;
    box-shadow: none !important;
  }
  .test-play {
    width: 54px;
    height: 54px;
    border-radius: 50%;
    border: 2.5px solid var(--gold);
    display: flex;
    align-items: center;
    justify-content: center;
    background: rgba(13,27,42,0.4);
    cursor: pointer;
    transition: all 0.3s;
    z-index: 2;
  }
  .test-play svg {
    width: 18px;
    height: 18px;
    fill: var(--white, #ffffff);
    margin-left: 3px;
  }
  .testimonial-card:hover {
    transform: translateY(-5px) !important;
    border: none !important;
    outline: none !important;
    box-shadow: none !important;
    background: transparent !important;
  }
  .testimonial-card:hover .test-play {
    background: var(--gold-gradient);
    border: none;
    transform: scale(1.1);
  }
  
  .test-body {
    padding: 0;
    text-align: left;
  }
  .test-name {
    font-family: var(--font-body) !important;
    font-size: 1.2rem;
    font-weight: 500;
    color: #000;
    margin-bottom: 0.2rem;
  }
  .test-location {
    font-family: var(--font-body) !important;
    font-size: 0.9rem;
    font-weight: 500;
    background: linear-gradient(to right, #C69214 0%, #E6C200 35%, #C78207 75%, #D0A208 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    display: inline-block;
    margin-bottom: 0.8rem;
    padding: 0;
    border: none;
  }
  .test-quote {
    font-family: 'Fjalla One', sans-serif !important;
    font-size: 1rem;
    color: #6B7280;
    font-style: normal;
    line-height: 1.5;
  }

  .testimonials-slider .slider-controls {
    display: flex;
    justify-content: center;
    gap: 15px;
    margin-top: 3rem;
  }
  .testimonials-slider .slider-btn {
    width: 38px;
    height: 38px;
    border: 1px solid var(--border);
    border-radius: 50%;
    background: #fff;
    cursor: pointer;
    font-size: 1.1rem;
    color: var(--navy);
    transition: all 0.2s;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 4px 10px rgba(0,0,0,0.05);
  }
  .testimonials-slider .slider-btn:hover {
    background: var(--navy);
    color: #fff;
    border-color: var(--navy);
  }

  .testimonials-footer-cta { display: none; } /* Hide as per image */

  /* ── CONTACT ── */
  #contact {
    padding: 4rem 5%;
    background: #FFFFFF;
    min-height: 80vh;
    display: flex;
    flex-direction: column;
    justify-content: center;
  }
  .contact-inner {
    max-width: 1200px; margin: 0 auto; width: 100%;
    display: grid; grid-template-columns: 1fr 1.4fr; gap: 5rem;
  }
  .contact-info h2 {
    font-family: var(--font-display);
    font-size: 2rem; font-weight: 400;
    color: var(--navy); margin-bottom: 0.5rem;
  }
  .contact-info p {
    font-size: 0.88rem; color: var(--text-mid); line-height: 1.7; margin-bottom: 2rem;
  }
  .contact-detail {
    display: flex; flex-direction: column; gap: 1rem; margin-bottom: 2rem;
  }
  .contact-row {
    display: flex; gap: 0.8rem; align-items: flex-start;
  }
  .contact-icon { font-size: 1rem; margin-top: 2px; flex-shrink: 0; }
  .contact-icon svg path, .contact-icon svg g { stroke: url(#goldGradient); }
  .contact-val-label {
    font-size: 0.75rem;
    text-transform: uppercase;
    letter-spacing: 0.08em;
    color: var(--text-light);
    display: block; margin-bottom: 0.1rem;
  }
  .contact-val {
    font-size: 0.88rem;
    color: var(--text-dark);
    font-weight: 500;
  }
  .socials-row {
    display: flex; gap: 1rem; margin-top: 1.5rem;
  }
  .social-icon {
    width: 36px; height: 36px;
    border: 1px solid var(--border);
    display: flex; align-items: center; justify-content: center;
    color: var(--text-mid);
    text-decoration: none;
    font-size: 0.85rem;
    transition: all 0.2s;
  }
  .social-icon:hover { background: var(--navy); color: #fff; border-color: var(--navy); }
  .contact-form { }
  .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1rem; }
  .form-group { display: flex; flex-direction: column; gap: 0.4rem; margin-bottom: 1rem; }
  .form-group label {
    font-size: 0.78rem;
    font-weight: 600;
    color: var(--text-dark);
    letter-spacing: 0.04em;
    text-transform: uppercase;
  }
  .form-group input,
  .form-group select,
  .form-group textarea {
    padding: 0.75rem 1rem;
    border: 1px solid var(--border);
    background: #FCFBF8;
    font-size: 0.88rem;
    color: var(--text-dark);
    font-family: var(--font-body);
    outline: none;
    transition: border-color 0.2s;
    width: 100%;
    appearance: none;
  }
  .form-group input:focus,
  .form-group select:focus,
  .form-group textarea:focus {
    border-color: transparent;
    background-image: linear-gradient(#FCFBF8, #FCFBF8), var(--gold-gradient);
    background-origin: border-box;
    background-clip: padding-box, border-box;
  }
  .form-group textarea { height: 120px; resize: vertical; }
  .form-submit {
    width: 100%;
    padding: 1rem;
    background: var(--navy);
    color: #fff;
    border: none;
    font-size: 0.88rem;
    font-weight: 700;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    cursor: pointer;
    transition: background 0.2s;
  }
  .form-submit:hover { background: var(--gold-gradient); }

  /* ── TIMELINE BAR ── */
  .timeline-bar {
    background: var(--navy);
    display: flex; justify-content: center;
    gap: 0; max-width: 900px; margin: 0 auto 2.5rem;
  }
  .timeline-item {
    flex: 1; text-align: center;
    padding: 0.6rem 0.5rem;
    font-size: 0.72rem;
    color: rgba(255,255,255,0.5);
    cursor: pointer;
    border-right: 1px solid rgba(255,255,255,0.1);
    transition: background 0.2s, color 0.2s;
    letter-spacing: 0.04em;
  }
  .timeline-item:last-child { border-right: none; }
  .timeline-item.active {
    background: var(--gold);
    color: #fff;
    font-weight: 600;
  }

  /* ── ANIMATIONS ── */
  .reveal {
    opacity: 0;
    transform: translateY(30px);
    transition: opacity 0.7s ease, transform 0.7s ease;
  }
  .reveal.visible {
    opacity: 1; transform: none;
  }
  .reveal-delay-1 { transition-delay: 0.1s; }
  .reveal-delay-2 { transition-delay: 0.2s; }
  .reveal-delay-3 { transition-delay: 0.3s; }

  /* ── SVG MAP (Chennai Central placeholder) ── */
  .map-svg-actual {
    width: 100%;
    height: 100%;
  }

  /* ── MOBILE ── */
  @media (max-width: 900px) {
    nav { height: 70px; }
    .nav-links, .nav-right { display: none; }
    .nav-hamburger { display: flex; }
    .mobile-menu {
      display: none;
      position: fixed; top: 70px; left: 0; right: 0; bottom: 0;
      background: var(--navy);
      z-index: 99;
      flex-direction: column; padding: 2rem 5%;
      gap: 1.5rem;
    }
    .mobile-menu.open { display: flex; }
    .mobile-menu a {
      color: rgba(255,255,255,0.8);
      text-decoration: none;
      font-size: 1.1rem;
      font-weight: 500;
      letter-spacing: 0.05em;
      border-bottom: 1px solid rgba(255,255,255,0.1);
      padding-bottom: 1rem;
    }
    .hero-slider { min-height: 560px; }
    .hero-slide::before { background: rgba(0,0,0,0.08); }
    .hero-arrows { padding: 0 0.9rem; }
    .hero-arrow { width: 38px; height: 38px; }
    #stats-bar { padding: 3.2rem 5%; }
    .stats-inner { 
      display: grid; 
      grid-template-columns: 1fr 1fr; 
      gap: 2.5rem 0; 
    }
    .stat-divider { display: none; }
    .stats-inner .stat-item {
      padding: 0.5rem;
    }
    .stats-inner .stat-num, .stats-inner .stat-label {
      white-space: nowrap;
    }
    .stats-inner .stat-num { font-size: clamp(1.6rem, 5vw, 2.2rem); }
    .stats-inner .stat-label { font-size: clamp(0.55rem, 2vw, 0.72rem); }
    
    .stats-inner > div:nth-child(1) { border-right: 1px solid rgba(255,255,255,0.12); }
    .stats-inner > div:nth-child(5) { border-right: 1px solid rgba(255,255,255,0.12); }
    .about-inner,
    .constituency-inner,
    .sports-inner,
    .legacy-inner,
    .contact-inner { grid-template-columns: 1fr; gap: 3rem; }
    .cards-grid { grid-template-columns: 1fr; }
    
    #speeches { overflow: hidden; }
    .speech-cards { 
      display: flex; 
      flex-wrap: nowrap; 
      overflow: visible; 
      gap: 1.5rem; 
      transition: transform 0.5s cubic-bezier(0.16, 1, 0.3, 1); 
    }
    .speech-card {
      flex: 0 0 85%;
      min-width: 0;
    }
    .speeches-slider-controls {
      display: flex; justify-content: center; gap: 10px; margin-top: 1.5rem;
    }
    .speeches-slider-controls .slider-btn {
      width: 38px; height: 38px;
      border: 1px solid var(--border);
      border-radius: 50%;
      background: #fff;
      cursor: pointer;
      font-size: 1.1rem;
      color: var(--navy);
      transition: all 0.2s;
      display: flex; align-items: center; justify-content: center;
      box-shadow: 0 4px 10px rgba(0,0,0,0.05);
    }
    .speeches-slider-controls .slider-btn:hover { background: var(--navy); color: #fff; border-color: var(--navy); }
    
    #track-record { padding: 4rem 2vw; }

    /* SPORTS WING MOBILE OVERRIDES */
    #sports {
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      padding: 3rem 5% 2rem;
    }
    .sports-inner {
      display: flex;
      flex-direction: column;
      flex: 1;
      gap: 1rem;
    }
    .sports-text {
      margin-bottom: 0 !important;
    }
    .sports-slider {
      flex: 1;
      display: flex;
      flex-direction: column;
    }
    .sports-slides {
      flex: 1;
      align-items: stretch;
    }
    .sports-slide {
      flex: 0 0 100%;
      height: auto;
      display: flex;
      flex-direction: column;
      border-radius: 1px !important;
    }
    .sports-slide > div:first-child {
      flex: 1;
      height: auto !important;
      min-height: 60vh;
      aspect-ratio: auto !important;
      position: relative;
      display: block !important;
    }
    .sports-slide img {
      position: absolute !important;
      top: 0; left: 0; right: 0; bottom: 0;
      width: 100% !important;
      height: 100% !important;
      object-fit: cover !important;
      aspect-ratio: auto !important;
      content: url('<?= h(site_url("Boss%20Website%20Assets/sports_wing/Sports%20Wing.png")) ?>') !important;
    }
    .sports-slide-caption {
      flex-direction: column;
      align-items: flex-start !important;
      padding: 4rem 1.5rem 1rem;
      gap: 1rem;
      background: linear-gradient(to top, rgba(13,27,46,0.95) 0%, rgba(13,27,46,0.6) 60%, transparent 100%);
    }
    .sports-slide-caption p {
      font-weight: 300 !important;
      font-size: 0.85rem !important;
      color: rgba(255, 255, 255, 0.7) !important;
      line-height: 1.4 !important;
    }
    /* Removed #sports .section-sub override to match desktop styling */
    .sports-caption-left {
      max-width: 100% !important;
    }
    .sports-caption-right {
      align-self: flex-start;
    }
    .sports-slide-controls {
      position: absolute;
      top: 50%;
      transform: translateY(-50%);
      left: 0;
      right: 0;
      padding: 0 10px;
      justify-content: space-between;
      margin-top: 0;
      z-index: 10;
      pointer-events: none;
    }
    .sports-ctrl {
      pointer-events: auto;
      background: #FFF;
      color: #0D1B2E;
      width: 44px; height: 44px;
      border-radius: 50%;
      box-shadow: 0 4px 10px rgba(0,0,0,0.2);
    }
    .sports-footer {
      width: 100%;
      margin-top: 1rem;
    }
    .sports-footer .btn-white-gold {
      display: block;
      width: 100%;
      text-align: center;
      border: 1px solid #D0A208;
    }
    
    .track-tabs {
      flex-wrap: nowrap;
      justify-content: flex-start;
      overflow-x: auto;
      scrollbar-width: none;
      -ms-overflow-style: none;
      margin-left: -2vw;
      margin-right: -2vw;
      padding: 0.5rem 2vw 1rem;
      scroll-snap-type: x mandatory;
      scroll-padding-left: 2vw;
    }
    .track-tabs::-webkit-scrollbar { display: none; }
    .track-tab {
      flex-shrink: 0;
      padding: 0.8rem 1.5rem;
      font-size: 0.95rem;
      scroll-snap-align: start;
    }
    .track-metrics { 
      grid-template-columns: repeat(2, 1fr); 
      gap: 2.5rem 0; 
      padding-top: 1rem;
    }
    .track-metrics .metric-card {
      padding: 0;
    }
    .track-metrics .metric-num { 
      font-size: clamp(2.2rem, 8vw, 3.5rem); 
      margin-bottom: 0.2rem;
    }
    .track-metrics .metric-label { 
      font-size: clamp(0.75rem, 3vw, 0.95rem); 
      white-space: nowrap; 
      margin-bottom: 0.2rem;
    }
    .track-metrics .metric-note { 
      font-size: clamp(0.6rem, 2.5vw, 0.85rem); 
      white-space: nowrap; 
    }
    /* Vertical divider matches stat grid */
    .metric-card::before { display: none !important; }
    
    .track-metrics > div:nth-child(odd) { 
      padding: 0 2vw;
      border-right: 1px solid #EAEAEA !important; 
    }
    .track-metrics > div:nth-child(even) { 
      padding: 0 2vw;
    }
    .footer-grid { grid-template-columns: 1fr 1fr; }
    .news-card { 
      flex: 0 0 82%; 
      min-width: 0; 
      padding: 1.5rem; 
    }
    #testimonials { 
      overflow: hidden; 
      padding-bottom: 2rem !important; 
    }
    #contact { 
      padding-top: 2rem !important; 
    }
    .testimonials-slider { overflow: visible; margin-top: 1rem; padding-top: 0; }
    .testimonials-track { gap: 0.75rem; }
    .testimonial-card { flex: 0 0 85%; min-width: 0; }
    #testimonials .section-title { font-size: 2rem; }
    .form-row { grid-template-columns: 1fr; }
    .timeline-bar { flex-wrap: wrap; }
    #legacy { padding: 6rem 5%; }
    .legacy-text p { font-size: 1rem; }
    .timeline-item { flex: 0 0 50%; font-size: 0.65rem; padding: 0.5rem; }
    .about-photo::before { display: none; }
  }

  @media (max-width: 600px) {
    .hero-slider { min-height: 500px; }
    .footer-grid { grid-template-columns: 1fr; }
  }

  /* ── REACH MP ── */
  #reach-mp {
    position: relative;
    background: #fff;
    padding: 2rem 5% 3rem;
  }
  .reach-image-container {
    width: 100%;
    margin: 0 auto;
    height: 750px;
    overflow: hidden;
  }
  .reach-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center;
  }
  .reach-card-container {
    max-width: 550px;
    width: 46%;
    margin: -240px auto 0;
    position: relative;
    z-index: 10;
  }
  .reach-card {
    background: #fff;
    padding: 4rem 3rem 2.5rem;
    text-align: left;
    border-radius: 8px;
    box-shadow: 0 15px 35px rgba(0,0,0,0.08);
  }
  .reach-title {
    font-family: 'Fjalla One';
    font-size: 1.7rem !important;
    font-weight: 500 !important;
    color: var(--navy);
    margin-bottom: 1rem;
    text-transform: uppercase;
    line-height: 1.1;
  }
  .reach-desc {
    font-family: 'Instrument Sans';
    font-size: 1.15rem;
    color: var(--text-light);
    line-height: 1.6;
    margin-bottom: 1.5rem;
  }
  .reach-btn {
    display: block;
    width: 100%;
    background: #19202c;
    color: #FFB800;
    font-family: 'Instrument Sans', sans-serif;
    font-weight: 600;
    font-size: 0.9rem;
    text-align: center;
    padding: 1rem;
    border-radius: 6px;
    text-decoration: none;
    transition: all 0.3s;
    margin-bottom: 1.5rem;
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 0.5rem;
    border: 1px solid transparent;
  }
  .reach-btn:hover {
    background: var(--navy);
    border-color: #F1A929;
  }
  .reach-btn-text {
    background: var(--gold-gradient);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    color: transparent;
    display: flex;
    align-items: center;
    gap: 0.5rem;
  }
  .reach-write-title {
    font-family: var(--font-body) !important;
    font-size: 1.1rem !important;
    font-weight: 600 !important;
    color: #000 !important;
    margin-bottom: 1.2rem;
    border-bottom: 1px solid #f0f0f0;
    padding-bottom: 1rem;
    line-height: 1.2;
  }
  .reach-contact-methods {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 2rem;
    flex-wrap: wrap;
  }
  .reach-contact-item {
    display: flex;
    align-items: center;
    gap: 0.8rem;
  }
  .reach-icon {
    width: 38px;
    height: 38px;
    background: #F8F5EE;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--text-mid);
  }
  .reach-icon svg {
    width: 18px;
    height: 18px;
  }
  .reach-contact-text {
    display: flex;
    flex-direction: column;
  }
  .reach-contact-label {
    font-family: 'Instrument Sans', sans-serif;
    font-size: 0.65rem;
    color: #888;
    letter-spacing: 0.05em;
    text-transform: uppercase;
    margin-bottom: 0.2rem;
  }
  .reach-contact-val {
    font-family: 'Instrument Sans', sans-serif;
    font-size: 0.85rem;
    font-weight: 700;
    color: var(--navy);
    text-decoration: none;
  }

  br.mobile-br { display: none; }
  @media (max-width: 768px) {
    .hero-title {
      text-align: center !important;
      font-size: 22vw !important;
    }
    .reach-contact-methods { flex-direction: column; align-items: flex-start; gap: 1.5rem; }
    #reach-mp { padding: 2rem 0 0 0; }
    .reach-image-container { height: 450px; }
    .reach-card-container { margin-top: 0; width: 100%; max-width: 100%; }
    .reach-card { padding: 3.5rem 1.5rem 2rem; border-radius: 0; box-shadow: none; }
    .reach-write-to { border-top: none; margin-top: 2.5rem; }
    .reach-write-title { border-bottom: 1px solid #EAEAEA !important; margin-bottom: 1.5rem; padding-bottom: 1rem; }
    .reach-icon { border-radius: 50%; width: 46px; height: 46px; background: #fdf5e6; }
    br.desktop-br { display: none; }
    br.mobile-br { display: block; }
  }
</style>
</head>
<body>
<?php seo_render_gtm_noscript(); ?>
<?php seo_render_fb_pixel_noscript(); ?>

<svg width="0" height="0" style="position:absolute">
  <defs>
    <linearGradient id="goldGradient" x1="0%" y1="0%" x2="100%" y2="0%">
      <stop offset="0%" stop-color="#C69214" />
      <stop offset="35%" stop-color="#E6C200" />
      <stop offset="75%" stop-color="#C78207" />
      <stop offset="100%" stop-color="#D0A208" />
    </linearGradient>
  </defs>
</svg>

<?php $activePage = 'home'; require __DIR__ . '/includes/partials/header.php'; ?>

<!-- HERO -->
<section id="hero">
  <?php
    // Hardcoded Hero override
    $mediaType = 'video';
    $deskImg = '';
    $mobImg = '';
    $videoUrl = 'Boss%20Website%20Assets/Home/Hero/Mobile/hero_vid.mp4';
    $mobVideoUrl = 'Boss%20Website%20Assets/Home/Hero/Mobile/hero_vid.mp4';
    $isLocalVideo = true;
    $titleText = 'dayanidhi<br class="mobile-br"> maran';
    $subtitleText = '';
  ?>

  <div class="hero-single">
    <?php if ($mediaType === 'video' && !empty($videoUrl)): ?>
      <?php if (str_contains($videoUrl, '.mp4') || str_ends_with($videoUrl, '.mp4')): ?>
        <video id="heroVideo" autoplay muted loop playsinline>
          <source src="<?= h($isLocalVideo ? asset_public_url($mobVideoUrl) : $mobVideoUrl) ?>" media="(max-width: 768px)" type="video/mp4">
          <source src="<?= h($isLocalVideo ? asset_public_url($videoUrl) : $videoUrl) ?>" type="video/mp4">
          Your browser does not support the video tag.
        </video>
      <?php elseif (str_contains($videoUrl, 'youtube.com') || str_contains($videoUrl, 'youtu.be')): ?>
        <?php
          // Try to extract YouTube ID for looping autoplay embed
          $yt = $videoUrl;
          $ytId = null;
          if (preg_match('/(?:v=|\/)([0-9A-Za-z_-]{11})/', $yt, $m)) { $ytId = $m[1]; }
        ?>
        <?php if ($ytId): ?>
          <iframe id="heroVideoIframe" src="https://www.youtube.com/embed/<?= h($ytId) ?>?autoplay=1&mute=1&loop=1&playlist=<?= h($ytId) ?>&controls=0&showinfo=0&rel=0" title="Hero video" frameborder="0" allow="autoplay; encrypted-media" allowfullscreen></iframe>
        <?php endif; ?>
      <?php endif; ?>
    <?php elseif ($mediaType === 'image'): ?>
      <?php if ($deskImg !== ''): ?>
        <picture class="hero-bg">
          <source media="(max-width:768px)" srcset="<?= h($mobImg) ?>">
          <img src="<?= h($deskImg) ?>" alt="Hero banner">
        </picture>
      <?php else: ?>
        <picture class="hero-bg">
          <source media="(max-width:768px)" srcset="<?= asset_public_url('Boss Website Assets/Home/Hero/Mobile/Mob Hero-1.png') ?>">
          <img src="<?= asset_public_url('Boss Website Assets/Home/Hero/Banner 1.png') ?>" alt="Banner 1">
        </picture>
      <?php endif; ?>
    <?php endif; ?>

    <div class="hero-overlay"></div>
    <div class="hero-content">
      <?php if ($titleText !== ''): ?><h1 class="hero-title"><?= $titleText ?></h1><?php endif; ?>
      <?php if ($subtitleText !== ''): ?><p class="hero-sub"><?= h($subtitleText) ?></p><?php endif; ?>
    </div>
  </div>
</section>


<section id="about" class="about-section">
  <!-- Back Signature Layer (Red Fill) -->
  <div class="about-signature-wrap-back">
    <div class="sig-anim-container">
      <img class="about-sig-img sig-back" src="<?= asset_public_url('Boss Website Assets/Home/About/signature_layer1.png') ?>" alt="Boss Signature Background">
    </div>
  </div>
  
  <div class="about-content-left reveal slide-up-overshoot reveal-delay-1">
    <blockquote class="about-quote-large">
      "PUBLIC SERVICE IS NOT A<br class="desktop-br">
      PROFESSION. IT IS A CALLING THAT<br class="desktop-br">
      DEMANDS EVERYTHING YOU HAVE,<br class="desktop-br">
      EVERY SINGLE DAY."
    </blockquote>
  </div>

  <div class="about-portrait-wrap reveal reveal-delay-2">
    <img class="about-portrait-large" src="<?= asset_public_url('Boss Website Assets/About us/boss 4 chill 1.png') ?>" alt="Thiru. Dayanidhi Maran">
  </div>

  <!-- Front Signature Layer -->
  <div class="about-signature-wrap-front">
    <div class="sig-anim-container">
      <img class="about-sig-img sig-front-outline" src="<?= asset_public_url('Boss Website Assets/Home/About/signature_layer1.png') ?>" alt="Boss Signature Overlay Outline">
    </div>
  </div>


  <div class="about-bottom-bar">
    <div class="about-bottom-content">
      <p>
        Dayanidhi Maran has represented Chennai Central in the Lok Sabha for 4 terms,<br class="desktop-br">
        championing infrastructure development, digital transformation, and grassroots welfare programs<br class="desktop-br">
        that have transformed the constituency.
      </p>
      <a href="<?= nav_page('about-us.php') ?>" class="about-link-gold">Learn more about his work &rarr;</a>
    </div>
  </div>
</section>
  
<!-- STATS BAR -->
<div id="stats-bar">
  <div class="stats-inner">
    <div class="stat-item reveal">
      <div class="stat-num">20+</div>
      <div class="stat-label">Years of Service</div>
    </div>
    <div class="stat-divider"></div>
    <div class="stat-item reveal reveal-delay-1">
      <div class="stat-num">₹2400 Cr+</div>
      <div class="stat-label">Infrastructure Investment</div>
    </div>
    <div class="stat-divider"></div>
    <div class="stat-item reveal reveal-delay-2">
      <div class="stat-num">300+</div>
      <div class="stat-label">Projects Delivered</div>
    </div>
    <div class="stat-divider"></div>
    <div class="stat-item reveal reveal-delay-3">
      <div class="stat-num">2×</div>
      <div class="stat-label">Union Minister</div>
    </div>
  </div>
</div>

<!-- REACH MP -->
<section id="reach-mp">
  <div class="reach-image-container">
    <img src="<?= asset_public_url('Boss Website Assets/Home/Reach MP/Reach MP.png') ?>" alt="Reach MP" class="reach-image">
  </div>
  <div class="reach-card-container">
    <div class="reach-card">
      <h2 class="reach-title">GET IN TOUCH WITH YOUR MP</h2>
      <p class="reach-desc">
        Whether it's a community concern, a policy suggestion, or a request for support - your message reaches the office directly. Every voice from Chennai Central helps shape the work being done in Parliament and on the ground.
      </p>
      <a href="<?= nav_page('contact-us.php') ?>" class="reach-btn">
        <span class="reach-btn-text">Reach the MP's Office <span>&rarr;</span></span>
      </a>
      
      <div class="reach-write-to">
        <h3 class="reach-write-title">Write to the MP</h3>
        <div class="reach-contact-methods">
          <div class="reach-contact-item">
            <div class="reach-icon">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
            </div>
            <div class="reach-contact-text">
              <span class="reach-contact-label">EMAIL</span>
              <a href="mailto:help@dmaran.in" class="reach-contact-val">help@dmaran.in</a>
            </div>
          </div>
          <div class="reach-contact-item">
            <div class="reach-icon">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
            </div>
            <div class="reach-contact-text">
              <span class="reach-contact-label">PHONE</span>
              <a href="tel:+914423456789" class="reach-contact-val">+91 44 2345 6789</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- TRACK RECORD 
<section id="track-record">
  <div class="section-header reveal">
    <span class="section-eyebrow">Parliament Record</span>
    <h2 class="section-title">Track Record</h2>
    <p class="section-sub">Transparent. Consistent. Impactful.</p>
  </div>
  <div class="track-tabs reveal">
    <button class="track-tab active" onclick="switchTab(this,'term1')"><span class="tab-text">2024 - Present</span></button>
    <button class="track-tab" onclick="switchTab(this,'term2')"><span class="tab-text">2019 - 2024</span></button>
    <button class="track-tab" onclick="switchTab(this,'term3')"><span class="tab-text">2009 - 2014</span></button>
    <button class="track-tab" onclick="switchTab(this,'term4')"><span class="tab-text">2004 - 2009</span></button>
  </div>
  <div class="track-metrics" id="track-metrics">
    <div class="metric-card reveal">
      <span class="metric-num" data-target="87">0</span><span class="metric-num">%</span>
      <span class="metric-label">Attendance Rate</span>
      <span class="metric-note">Top 15% nationally</span>
    </div>
    <div class="metric-card reveal reveal-delay-1">
      <span class="metric-num" data-target="214">0</span>
      <span class="metric-label">Questions raised</span>
      <span class="metric-note">Above session average</span>
    </div>
    <div class="metric-card reveal reveal-delay-2">
      <span class="metric-num" data-target="38">0</span>
      <span class="metric-label">Debates Participated</span>
      <span class="metric-note">17th + 18th Lok Sabha</span>
    </div>
    <div class="metric-card reveal reveal-delay-3">
      <span class="metric-num" data-target="12">0</span>
      <span class="metric-label">Bills Supported</span>
      <span class="metric-note">Across committees</span>
    </div>
  </div>
</section>
-->

<?php if (cms_setting_get('enable_map', '0') === '1'): /* ══ CONSTITUENCY MAP TOGGLEABLE ══ */ ?>
<!-- CONSTITUENCY MAP -->
<!-- PERIOD TABS NAV -->
<nav class="map-tabs-nav">
  <div class="tabs-wrapper">
    <button class="period-tab active" data-period="2024-present">2024 - Present</button>
    <button class="period-tab" data-period="2019-2024">2019 - 2024</button>
    <button class="period-tab" data-period="2014-2019">2009 - 2014</button>
    <button class="period-tab" data-period="1999-2014">2004 - 2009</button>
  </div>
  <!-- Mobile Period Dropdown -->
  <div class="map-tabs-mobile">
    <select id="periodSelectMobile">
      <option value="2024-present">2024 - Present</option>
      <option value="2019-2024">2019 - 2024</option>
      <option value="2014-2019">2009 - 2014</option>
      <option value="1999-2014">2004 - 2009</option>
    </select>
  </div>
</nav>

<!-- MAP HERO -->
<div class="map-hero-section">
  <div class="hero-label">Constituency Development</div>
  <h1>Work as a Public Servant</h1>
  <p>Explore the projects and initiatives transforming Chennai Central .<br>Click on any marker to learn more.</p>
  <div class="hero-rule"></div>
</div>

<!-- MAIN MAP AREA -->
<div class="map-main-wrap">

  <!-- MAP -->
  <div class="map-card">
    <div id="map-container">
      <svg id="mainMap" viewBox="0 0 739 566" xmlns="http://www.w3.org/2000/svg" style="overflow:visible">

        <!-- ANNA NAGAR -->
        <path class="cpath" data-id="annanagar"
          d="M210 153C214.2 156.2 219.9 156.7 224.7 158.8C243.9 167.2 255.7 188.6 275 195.5C278 196.6 290.5 198.5 291.5 200C293.8 203.4 287.3 225.5 286.9 231.5C286.2 241.1 288.3 251.5 290 261C305.2 259.8 320.5 254.9 335.5 253C350.5 251.1 348.5 252.6 354.5 252C367.9 250.7 380.6 247.6 394.4 249C395.2 253.8 400.1 266.9 397.1 270.7C394.1 274.5 393.2 272 392.5 273.1C391 275.4 393.7 279 390 281.6C386.3 284.2 374.9 280.7 376 289.2C375.7 289.6 373.3 288.3 372.4 288.3C365.9 288.4 343.7 303.7 340.1 301.1L338.5 296.2L296.5 294.2L291.5 292.2L287 310.2L278 308.7L272.9 327.1C261.8 327.3 250.9 325 240 324.2V319.2L228.1 318.2C226.3 331.7 226.3 341 211.5 345.1C206.6 346.5 202.4 345.4 198.1 347.2H176.1C174.4 345.6 172.1 346.2 170.1 344.7C168.1 343.2 166.2 338 164.4 337.4C162.6 336.8 160.6 337.6 158.8 337C155.2 335.8 150.6 332.4 146.2 332.1L145.1 299.8L152 272.3L129.1 267.2L130 251.3L121 252.3L120 246.3V199.3L145.5 201.4L146.1 198.4L153 198.1L153.2 195.4C157.2 195.2 157.6 195 158.6 191.3C160.8 183.3 159.8 174.4 160.1 166.3C165.7 166.6 172 168.1 177.7 167.4C179.6 167.2 179 165.5 179.8 165.3C183.1 164.5 188.2 166 191.4 165.3C194.6 164.6 191.7 163.5 193.5 163.2C196.2 162.9 198.9 163.6 201.5 164.1L206.1 153.3H210.1L210 153Z"/>
        <g class="clabel">
          <text class="clabel-name" x="210" y="240" text-anchor="middle">Anna Nagar</text>
          <text class="clabel-num" x="210" y="255" text-anchor="middle">21</text>
        </g>
        <g class="pin-group hidden" data-const="annanagar">
          <g class="pin-anchor" data-project="0" data-const="annanagar" transform="translate(160, 238)">
            <path d="M0 0 C-6 -7 -10 -11 -10 -16 A 10 10 0 1 1 10 -16 C 10 -11 6 -7 0 0 Z" fill="#3B82F6" class="pin-shape"/>
            <circle cx="0" cy="-16" r="3" fill="#000"/>
          </g>
          <g class="pin-anchor" data-project="1" data-const="annanagar" transform="translate(195, 252)">
            <path d="M0 0 C-6 -7 -10 -11 -10 -16 A 10 10 0 1 1 10 -16 C 10 -11 6 -7 0 0 Z" fill="#EF4444" class="pin-shape"/>
            <circle cx="0" cy="-16" r="3" fill="#000"/>
          </g>
        </g>

        <!-- VILLIVAKKAM -->
        <path class="cpath" data-id="villivakkam"
          d="M137.2 66.3V80.3L172.2 84.2C173.6 66.2 182 74.7 192.6 77.4C203.2 80.1 203.1 79.1 208.2 80.3L210.2 67.3C211.8 65.9 244.7 80.3 249.9 82C255.1 83.7 266.9 84.9 271.5 86.4C276.1 87.9 272.8 88.7 273.3 89C276.2 90.8 279 86.8 276.2 96.6C276.5 97.4 277 97.7 277.8 98C285.1 100.3 297.2 99 305.1 100.2C304.6 109.5 305.7 119.4 305.1 128.7C304.5 138 303.5 137.8 301.8 141.9C300.1 146 298.6 144.2 300.2 148.2L331.8 153.1C333 154.8 327.6 173.3 327.2 177.7C326.6 185.6 328 196.8 335.6 201.2C343.2 205.6 344 202.6 347.2 207.1V210.1C342.7 210.7 336.4 216.5 332.6 217.1C328.8 217.7 315.6 215.9 312.9 214.9C310.2 213.9 308 211.8 305.2 210.6C302.4 209.4 296 208.3 295.2 207.6C293.7 206.5 294.5 203.7 293.7 202.1C292.4 199.6 281.3 198.4 277.7 197.1C258.8 190.6 248.5 172.2 231.9 162.9C215.3 153.6 207.7 152.6 206.2 154.1C204.7 167.8 202 163 193.6 164C185.2 165 186.5 166.3 183.7 166.6C179.2 167.1 179.1 168 177.7 168.2C172.2 169 166.5 166.9 161.1 167.5C158.2 169.6 162.8 188.7 157.6 195.1C156.4 196.6 154.7 195.1 154.1 195.5L153 198.9C152.2 199.6 148.4 198.6 146.8 199C145.2 199.4 146.5 201.6 142.7 202.1C138.9 202.6 121.2 199 120.1 200L121.1 247H112.1L99.0996 243.5C97.9996 242.8 97.9996 241.7 98.0996 240.5C98.3996 236.7 107.2 222.8 109.1 217.5C112.8 207 114.3 194.6 118.1 184L88.0996 182V174C89.9996 173.3 90.0996 171.6 90.5996 170C99.3996 142.5 104.1 111.7 112.1 83.8C112.8 82 129.1 73.2 132 70.5C134.9 67.8 134.4 68.4 134 66H137L137.2 66.3Z"/>
        <g class="clabel">
          <text class="clabel-name" x="210" y="120" text-anchor="middle">Villivakkam</text>
          <text class="clabel-num" x="210" y="140" text-anchor="middle">14</text>
        </g>
        <g class="pin-group hidden" data-const="villivakkam">
          <g class="pin-anchor" data-project="0" data-const="villivakkam" transform="translate(165, 118)">
            <path d="M0 0 C-6 -7 -10 -11 -10 -16 A 10 10 0 1 1 10 -16 C 10 -11 6 -7 0 0 Z" fill="#3B82F6" class="pin-shape"/>
            <circle cx="0" cy="-16" r="3" fill="#000"/>
          </g>
          <g class="pin-anchor" data-project="1" data-const="villivakkam" transform="translate(200, 105)">
            <path d="M0 0 C-6 -7 -10 -11 -10 -16 A 10 10 0 1 1 10 -16 C 10 -11 6 -7 0 0 Z" fill="#22C55E" class="pin-shape"/>
            <circle cx="0" cy="-16" r="3" fill="#000"/>
          </g>
          <g class="pin-anchor" data-project="2" data-const="villivakkam" transform="translate(235, 120)">
            <path d="M0 0 C-6 -7 -10 -11 -10 -16 A 10 10 0 1 1 10 -16 C 10 -11 6 -7 0 0 Z" fill="#EF4444" class="pin-shape"/>
            <circle cx="0" cy="-16" r="3" fill="#000"/>
          </g>
          <g class="pin-anchor" data-project="3" data-const="villivakkam" transform="translate(262, 138)">
            <path d="M0 0 C-6 -7 -10 -11 -10 -16 A 10 10 0 1 1 10 -16 C 10 -11 6 -7 0 0 Z" fill="#AB44EF" class="pin-shape"/>
            <circle cx="0" cy="-16" r="3" fill="#000"/>
          </g>
        </g>

        <!-- EGMORE SC -->
        <path class="cpath" data-id="egmore"
          d="M441.9 174.1C443 176.1 444.1 175.4 445.7 175.4C455.3 175.7 468.6 178.2 478.5 180C481.1 180.5 482.4 182.1 485.4 182.2C493.4 182.4 496.9 173.6 504.8 175.3C504.8 177.8 508.4 180.4 508.7 181.8C509 183.2 507.1 188.2 507 190.7C506.3 203.5 509.6 219.8 513 232.2V237.2L491.9 239.6C484.2 253.4 500.7 250.4 505.8 259.8C510.9 269.2 510.3 273.1 510.7 275.9C511.1 278.7 512 283.2 508 283.1C507.2 279.6 508 275.9 504.7 273.9C501.4 271.9 475.9 264.9 471.2 264.4C457.4 262.8 473.7 279.6 473.7 282.5C473.7 285.4 473 284.3 472.8 285C465.1 283.9 467.1 286.3 463.5 289.2C459.9 292.1 460.5 289.9 460.2 290.3C458.6 292.2 459.2 306.8 459 310.1C450.8 310.6 433.3 315.3 436 326.4C438.7 337.5 438.1 327.1 438.1 327.6C438.3 331.5 427.7 339.5 424 341.1H419C413.6 338.1 409.3 331.8 409 325.5C408.9 323.1 410.1 321.2 409.8 318.9C409.2 315.2 396.8 300.9 393.5 298.1C390.2 295.3 376.6 288.7 376.1 287.5C375.6 286.3 375.6 285.1 376.6 285L390.8 281.8L392.2 273.2L397.9 270.9C399.8 267.8 394.9 252.8 394.1 248.5C381.1 246 368.9 249.8 356.5 251.1C344.1 252.4 343.1 251.3 336.5 252.1C321.5 253.9 306.6 258.5 291.5 260.1L289.5 259.1L287 249.1V224.1L292.5 206.3C299.6 206.3 305.8 212.2 311.8 213.8C317.8 215.4 329.7 216.4 332.8 215.3C335.9 214.2 342.8 208.5 345.8 208.2C348.8 207.9 348.8 211.5 351.6 212C359.2 213.4 373 211.6 381.6 212C390.2 212.4 391.3 214.1 395.6 214.1C402.2 214.1 408.8 210.4 415.1 209L412.1 199L417.1 197.4L415.1 187H423.1L424.1 174H442.1L441.9 174.1Z"/>
        <g class="clabel">
          <text class="clabel-name" x="445" y="240" text-anchor="middle">Egmore (SC)</text>
          <text class="clabel-num" x="445" y="255" text-anchor="middle">16</text>
        </g>
        <g class="pin-group hidden" data-const="egmore">
          <g class="pin-anchor" data-project="0" data-const="egmore" transform="translate(350, 220)">
            <path d="M0 0 C-6 -7 -10 -11 -10 -16 A 10 10 0 1 1 10 -16 C 10 -11 6 -7 0 0 Z" fill="#22C55E" class="pin-shape"/>
            <circle cx="0" cy="-16" r="3" fill="#000"/>
          </g>
          <g class="pin-anchor" data-project="1" data-const="egmore" transform="translate(390, 213)">
            <path d="M0 0 C-6 -7 -10 -11 -10 -16 A 10 10 0 1 1 10 -16 C 10 -11 6 -7 0 0 Z" fill="#3B82F6" class="pin-shape"/>
            <circle cx="0" cy="-16" r="3" fill="#000"/>
          </g>
        </g>

        <!-- THOUSAND LIGHTS -->
        <path class="cpath" data-id="thousandlights"
          d="M377.227 288C382.027 291 388.327 293.6 392.727 297C396.227 299.7 405.327 309.4 407.627 313C411.927 319.7 407.327 327.5 413.127 335.5C422.327 347.9 434.327 336 440.527 327.3C445.527 326.5 449.727 334.6 451.727 334.9C453.727 335.2 453.827 333.4 454.827 333.1C458.627 332 464.127 342.2 466.027 344.9V353.9L424.127 361C422.927 365.6 423.327 369.4 425.227 373.8L456.427 377.1L458.027 378.6C459.127 386 453.027 387.9 450.727 392.1C448.427 396.3 449.327 398.3 448.027 401.4C445.427 407.6 439.527 413.5 437.427 418.8C435.327 424.1 436.327 429 434.627 434C432.927 439 426.827 449.3 424.527 452.9C417.327 464 407.127 473.6 399.927 484.8L363.227 479.9L361.627 472C349.227 484.4 330.627 488.1 316.827 497.2C303.027 506.3 310.027 503.6 306.527 505.9C303.027 508.2 295.627 510.4 291.227 514.1H284.227L278.227 469.1C289.027 469.9 301.127 473.7 311.727 474.1C322.327 474.5 321.227 469.7 327.027 467.9L328.127 452C333.027 453.4 333.527 448.1 334.227 444.1L350.227 445.5C352.627 444.4 353.527 436.6 353.027 434.1L345.127 432.6L344.027 426.1C340.827 425.2 337.027 425.4 334.127 423.5C331.227 421.6 328.427 413.9 325.427 412.2C322.427 410.5 307.827 408.2 303.327 407.3C294.227 405.6 284.927 404.6 275.827 403.1L274.327 404.7L272.527 413.1L227.627 401.1L226.127 405C225.127 405.7 216.027 402.5 213.827 403C211.627 403.5 212.927 405.4 211.527 405.9C210.127 406.4 207.127 405.9 205.127 406C205.427 401 204.727 395.9 205.127 391C205.527 386.1 208.327 376.9 209.027 370.4C209.727 363.9 209.127 345.8 210.127 345C214.127 346.4 214.227 343.1 215.127 342.6C216.827 341.8 218.727 341.8 220.427 340.9C227.327 337 228.127 324.1 229.027 317L238.927 319.1V324L273.927 327L277.927 308L287.927 310L290.927 292L297.427 294L337.327 294.9L339.027 300.9C342.027 303.4 365.627 289.7 369.927 288H376.927H377.227Z"/>
        <g class="clabel">
          <text class="clabel-name" x="340" y="365" text-anchor="middle">Thousand Lights</text>
          <text class="clabel-num" x="340" y="380" text-anchor="middle">20</text>
        </g>
        <g class="pin-group hidden" data-const="thousandlights">
          <g class="pin-anchor" data-project="0" data-const="thousandlights" transform="translate(270, 378)">
            <path d="M0 0 C-6 -7 -10 -11 -10 -16 A 10 10 0 1 1 10 -16 C 10 -11 6 -7 0 0 Z" fill="#3B82F6" class="pin-shape"/>
            <circle cx="0" cy="-16" r="3" fill="#000"/>
          </g>
          <g class="pin-anchor" data-project="1" data-const="thousandlights" transform="translate(308, 366)">
            <path d="M0 0 C-6 -7 -10 -11 -10 -16 A 10 10 0 1 1 10 -16 C 10 -11 6 -7 0 0 Z" fill="#AB44EF" class="pin-shape"/>
            <circle cx="0" cy="-16" r="3" fill="#000"/>
          </g>
        </g>

        <!-- CHEPAUK-TRIPLICANE -->
        <path class="cpath" data-id="ct"
          d="M469.2 263.3C477.5 267.4 487.6 268.1 496.2 270.8C504.8 273.5 503.6 273.8 506.8 282.2C510 290.6 509.6 285.4 510 287C512.1 295.4 493.3 296.6 499.7 306.2C501.6 309 506 309.6 506.2 313.2H497.2C496.9 314.7 497.8 318.2 497 319.1C495.6 320.7 488.9 319.5 491.2 326.2L483.2 325.2V331.1C483.3 331.1 487.1 332.8 487.1 332.8V340.2C487.2 340.2 493.2 340.2 493.2 340.2V344.2L529.3 342.6C532.5 344.8 527 355.6 530.2 357.7L560.3 362.6L565.3 377.1V385.1C563.1 385.9 562.6 387.4 562.1 389.5C560.4 396.4 562.2 405.8 561.4 412.7C561.1 415.3 558.9 417.2 559.3 420.1L516.3 413.5V408.2C511.2 408.9 505.7 404.1 506.3 412.2L470.3 409.2C469.5 410 473.3 422.9 474.1 424.9C475.7 428.9 480 432.3 480.9 436.1C481.8 439.9 481.9 449 480.2 450C475.4 451.2 470.5 448.3 465.9 448.3C461.3 448.3 451.4 450.3 446.1 451.5C440.8 452.7 440.3 452.4 438.3 454.2H425.3C423.9 447.5 431.5 441.1 433.6 435C435.4 430 434.6 425.6 435.8 421.2C437 416.7 442.9 410.8 445.1 406.5C447.3 402.2 447.8 397.1 449.5 393.9C452.1 389 458.5 385.8 457.5 377.9C457.3 376.8 454.7 376.5 453.8 376.4C446.6 375 431.4 375.6 425.9 373.3C420.4 371 423.7 371.2 422.4 369.3V365.3C423.6 363.8 422.6 362.9 424.9 362.2C437.6 358.3 451.1 357 464.3 356.2C466.6 348.4 465.9 344.4 460.9 338.3C455.9 332.2 456.1 333.1 455.4 332.8C453.3 331.8 451.8 334.5 450.1 334.2C448.4 333.9 445.7 329.4 444 328.3C439.3 325.5 433.1 328.6 437.4 318.7C439.4 313.9 454.3 309.5 459.5 310.3L459.7 290.4C463.2 290.7 465.1 285.8 465.7 285.5C467.2 284.6 476.2 286.6 474 280.4C471.8 274.2 464 271.1 466.5 263.3H469.5H469.2Z"/>
        <g class="clabel">
          <text class="clabel-name" x="485" y="370" text-anchor="middle">C-T</text>
          <text class="clabel-num" x="485" y="385" text-anchor="middle">19</text>
        </g>
        <g class="pin-group hidden" data-const="ct">
          <g class="pin-anchor" data-project="0" data-const="ct" transform="translate(493, 344)">
            <path d="M0 0 C-6 -7 -10 -11 -10 -16 A 10 10 0 1 1 10 -16 C 10 -11 6 -7 0 0 Z" fill="#EF4444" class="pin-shape"/>
            <circle cx="0" cy="-16" r="3" fill="#000"/>
          </g>
          <g class="pin-anchor" data-project="1" data-const="ct" transform="translate(525, 354)">
            <path d="M0 0 C-6 -7 -10 -11 -10 -16 A 10 10 0 1 1 10 -16 C 10 -11 6 -7 0 0 Z" fill="#3B82F6" class="pin-shape"/>
            <circle cx="0" cy="-16" r="3" fill="#000"/>
          </g>
        </g>

        <!-- HARBOUR -->
        <path class="cpath" data-id="harbour"
          d="M535.2 114.3C539.6 115.4 545.2 115.9 549.8 116.4C566.9 118 592.6 128.4 610.2 135.9C619.9 140 628 150.8 640.2 149.4C640.4 151.4 639.8 153.9 640.2 155.7C640.6 157.5 642.1 156.3 642.2 157C642.7 160.6 629.8 178.5 629.2 183.9C622.7 191.8 619.7 200.6 616.2 209.9C612.7 219.2 612.9 213.5 612.3 216C611.7 218.5 612.8 222 611.2 223.9C609.6 225.8 608 224.8 606.9 225.4C605.8 226 606 227.3 605.5 227.4C601.5 227.8 589.4 217.3 586.1 223.9C588.4 226.6 591.6 227.3 594.1 228.9C600 232.9 598.3 241.2 599 247.7C595.8 252.6 588.4 248.7 585.1 249.7C580.3 251.1 581.9 255.6 581.1 258.6C580.3 261.6 579.5 259.4 579.2 260.1C577.3 264.7 580.1 269 578.6 274.4C577.5 278.3 572 282.4 571.3 285.1C570 289.7 570.8 297.2 570 301.8C567.6 317 563.7 328.3 563 344.8C562.3 361.3 564.3 350 563.9 352.6C563.5 355.2 560.3 357.8 559.9 358C559.3 358.3 554.4 356.4 555.1 360.3H546.1L528.5 356.3L530.1 342.3C526.9 342.7 523.7 340.9 520.6 341.2C513.6 341.8 508.1 342.1 500.6 342.3C493.1 342.5 495.3 343.7 493.8 343.4C492.3 343.1 492.9 341.3 492.1 340.9C487.4 337.9 484.9 343.2 487.1 331.4L482.1 330.4V329.4L484.6 326.3L490.2 327C490.7 319.6 498.7 322 497.2 314.4H507.2C506.5 308.7 497.3 308.1 498.2 302C499.1 296.1 517.1 292.3 507.3 283.9C507.3 283.2 509.7 282.8 510.1 282.2C512.1 278.9 505.6 258.5 502.5 255.4C496.3 249 485.3 251.8 490.4 239.5L512.3 237.4C509.7 221.2 505.6 205.5 506.3 188.9C507 172.3 508.1 182.8 507.8 180.9C507.5 179 504.6 177.2 504.4 175.7C504.2 174.2 506.1 173 506.3 170.9C507.4 158.3 504.5 144.8 503.2 132.3L515.2 131.3L513.2 119.4L529.2 114.3H535.2Z"/>
        <g class="clabel">
          <text class="clabel-name" x="550" y="200" text-anchor="middle">Harbour</text>
          <text class="clabel-num" x="550" y="215" text-anchor="middle">18</text>
        </g>
        <g class="pin-group hidden" data-const="harbour">
          <g class="pin-anchor" data-project="0" data-const="harbour" transform="translate(548, 182)">
            <path d="M0 0 C-6 -7 -10 -11 -10 -16 A 10 10 0 1 1 10 -16 C 10 -11 6 -7 0 0 Z" fill="#22C55E" class="pin-shape"/>
            <circle cx="0" cy="-16" r="3" fill="#000"/>
          </g>
          <g class="pin-anchor" data-project="1" data-const="harbour" transform="translate(580, 168)">
            <path d="M0 0 C-6 -7 -10 -11 -10 -16 A 10 10 0 1 1 10 -16 C 10 -11 6 -7 0 0 Z" fill="#EF4444" class="pin-shape"/>
            <circle cx="0" cy="-16" r="3" fill="#000"/>
          </g>
          <g class="pin-anchor" data-project="2" data-const="harbour" transform="translate(556, 152)">
            <path d="M0 0 C-6 -7 -10 -11 -10 -16 A 10 10 0 1 1 10 -16 C 10 -11 6 -7 0 0 Z" fill="#AB44EF" class="pin-shape"/>
            <circle cx="0" cy="-16" r="3" fill="#000"/>
          </g>
        </g>

        <g id="dynamicPins"></g>
      </svg>
    </div>

    <!-- Legend -->
    <div class="legend">
      <div class="leg-item"><span class="leg-dot" style="background:#3B82F6"></span>Infrastructure</div>
      <div class="leg-item"><span class="leg-dot" style="background:#22C55E"></span>Education</div>
      <div class="leg-item"><span class="leg-dot" style="background:#EF4444"></span>Health</div>
      <div class="leg-item"><span class="leg-dot" style="background:#AB44EF"></span>Digital</div>
    </div>
  </div>

  <!-- RIGHT PANEL — hidden by default -->
  <div class="right-panel" id="rightPanel">
    <div class="filter-card">
      <div class="filter-title">Filter by Category</div>
      <div class="filter-chips">
        <button class="chip active" data-filter="all">All Projects</button>
        <button class="chip" data-filter="Roads"><span class="chip-dot" style="background:#3B82F6"></span>Roads</button>
        <button class="chip" data-filter="Water &amp; Drainage"><span class="chip-dot" style="background:#0891B2"></span>Water &amp; Drainage</button>
        <button class="chip" data-filter="Health"><span class="chip-dot" style="background:#EF4444"></span>Health</button>
        <button class="chip" data-filter="Education"><span class="chip-dot" style="background:#22C55E"></span>Education</button>
        <button class="chip" data-filter="Parks &amp; Sports"><span class="chip-dot" style="background:#10B981"></span>Parks &amp; Sports</button>
        <button class="chip" data-filter="Digital"><span class="chip-dot" style="background:#AB44EF"></span>Digital</button>
      </div>
    </div>

    <div class="projects-card">
      <div class="const-name" id="constName">—</div>
      <div class="const-meta">
        <span id="constRegion">—</span>
        <span class="meta-dot"></span>
        <span id="constCount">0 Projects</span>
      </div>
      <div class="project-list" id="projectList"></div>
    </div>
  </div>
</div>

<!-- MODAL -->
<div class="modal-overlay" id="modalOverlay">
  <div class="modal">
    <div class="modal-img-wrap">
      <div class="modal-hero-emoji" id="modalHero">
        <img id="modalBanner" src="" alt="" style="width:100%;height:100%;object-fit:cover;display:none;">
        <span id="modalIcon">🏗️</span>
      </div>
      <button class="modal-close" id="modalClose">✕</button>
    </div>
    <div class="modal-body">
      <div class="modal-cat" id="modalCat">
        <span class="modal-cat-dot" id="modalCatDot"></span>
        <span id="modalCatText">Category</span>
      </div>
      <div class="modal-title" id="modalTitle"></div>
      <div class="modal-desc" id="modalDesc"></div>
      <div class="modal-stats">
        <div class="modal-stat"><span class="stat-val" id="modalYear"></span><span class="stat-label">Completed</span></div>
        <div class="modal-stat"><span class="stat-val" id="modalAmt"></span><span class="stat-label">Investment</span></div>
        <div class="modal-stat"><span class="stat-val" id="modalBen"></span><span class="stat-label">Beneficiaries</span></div>
      </div>
      <div class="modal-actions">
        <button class="btn-share-map" id="btnShareMap">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/>
            <line x1="8.59" y1="13.51" x2="15.42" y2="17.49"/><line x1="15.41" y1="6.51" x2="8.59" y2="10.49"/>
          </svg>
          Share this project
        </button>
        <button class="btn-view-map" id="btnViewDetails">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/>
            <polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/>
          </svg>
          View Full Details
        </button>
      </div>
    </div>
  </div>
</div>
<?php endif; /* ══ END CONSTITUENCY MAP TOGGLEABLE ══ */ ?>

  <?php if (false): /* ══ METRICS HIDDEN ══ */ ?>
  <!-- IMPACT METRICS SECTION -->
  <section id="impact-metrics" class="impact-metrics-section">
    <div class="impact-metrics-grid">
      
      <div class="impact-card">
        <div class="impact-icon" style="color: #3b82f6;">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <rect x="4" y="2" width="16" height="20" rx="2" ry="2"></rect>
            <path d="M9 22v-4h6v4"></path>
            <path d="M8 6h.01M16 6h.01M12 6h.01M12 10h.01M16 10h.01M8 10h.01M8 14h.01M12 14h.01M16 14h.01"></path>
          </svg>
        </div>
        <h3>10+</h3>
        <p>Active Projects</p>
      </div>

      <div class="impact-card">
        <div class="impact-icon" style="color: #10b981;">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
            <circle cx="12" cy="10" r="3"></circle>
          </svg>
        </div>
        <h3>6</h3>
        <p>Areas Covered</p>
      </div>

      <div class="impact-card">
        <div class="impact-icon" style="color: #ef4444;">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M6 3h12"></path>
            <path d="M6 8h12"></path>
            <path d="M6 13l8.5 8"></path>
            <path d="M6 13h3"></path>
            <path d="M9 13c6.667 0 6.667-10 0-10"></path>
          </svg>
        </div>
        <h3>₹2400 Cr+</h3>
        <p>Invested</p>
      </div>

      <div class="impact-card">
        <div class="impact-icon" style="color: #8b5cf6;">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
            <circle cx="9" cy="7" r="4"></circle>
            <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
            <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
          </svg>
        </div>
        <h3>150K+</h3>
        <p>People Impacted</p>
      </div>

    </div>
  </section>
  <?php endif; /* ══ END METRICS HIDDEN ══ */ ?>

  <!-- FEATURED INITIATIVES SLIDER -->
<section id="initiatives">
  <div class="section-header reveal">
    <span class="section-eyebrow">Constituency Development</span>
    <h2 class="section-title">Featured Initiatives</h2>
    <p class="section-sub">Every initiative tells a story of change. Explore the projects reshaping Chennai Central .</p>
  </div>
  
  <div class="initiatives-slider-container reveal">
    <button class="initiatives-arrow prev" id="initPrev" aria-label="Previous slide">‹</button>
    <div class="initiatives-slider" id="initSlider">
      <div class="initiatives-track" id="initTrack">
        <?php
        foreach ($cmsInitiatives as $it):
            $img = cms_media_img($it);
            $tag = (string) ($it['tag'] ?? 'Initiative');
            $pub = cms_format_date($it['published_on'] ?? null);
            $link = (string) ($it['link_url'] ?? '');
            if ($link === '' || !str_starts_with($link, 'http')) {
                $link = 'project-detail.php?id=' . $it['id'];
            }
        ?>
        <a href="<?= h($link) ?>" class="initiative-card"<?= str_starts_with($link, 'http') ? ' target="_blank" rel="noopener"' : '' ?>>
          <div class="card-img" style="<?= $img ? '' : 'background:linear-gradient(135deg,#1a3050,#2a4060)' ?>">
            <?php if ($img !== ''): ?><img src="<?= h($img) ?>" alt="" loading="lazy"><?php endif; ?>
          </div>
          <div class="card-body">
            <span class="card-tag<?= strtolower($tag) === 'education' ? ' card-tag-education' : '' ?>"><?= h($tag) ?></span>
            <h5 class="card-title"><?= h($it['title']) ?></h5>
            <p class="card-desc"><?= h((string) ($it['excerpt'] !== '' ? $it['excerpt'] : ($it['body'] ?? ''))) ?></p>
            <div class="card-footer">
              <div class="card-date-wrap">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                <span><?= $pub !== '' ? h($pub) : '—' ?></span>
              </div>
              <div class="card-footer-right">
                <div class="card-share-wrap" data-share-url="<?= h(str_starts_with($link, 'http') ? $link : site_url(ltrim($link, '/'))) ?>">
                  <button class="card-share-btn" type="button" aria-haspopup="true" aria-expanded="false">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="18" cy="5" r="3"></circle><circle cx="6" cy="12" r="3"></circle><circle cx="18" cy="19" r="3"></circle><line x1="8.59" y1="13.51" x2="15.42" y2="17.49"></line><line x1="15.41" y1="6.51" x2="8.59" y2="10.49"></line></svg>
                  </button>
                </div>
                <div class="card-more-wrap">
                  <span>Read More</span>
                </div>
              </div>
            </div>
          </div>
        </a>
        <?php endforeach; ?>
        <?php if (!$cmsInitiatives): ?>
        <p style="text-align:center;color:var(--text-light);padding:2rem;width:100%;">Add entries in <a href="<?= h(site_url('admin/manage_featured_initiatives.php')) ?>">Admin</a>.</p>
        <?php endif; ?>
      </div>
    </div>
    <button class="initiatives-arrow next" id="initNext" aria-label="Next slide">›</button>
  </div>
  
  <div style="text-align:center;margin-top:4rem;" class="reveal">
    <a href="work-as-MP.php" class="view-all-initiatives">View All Initiatives →</a>
  </div>
</section>

<!-- IN THE NEWS -->
<section id="news">
  <div class="section-header reveal">
    <span class="section-eyebrow">Media Coverage</span>
    <h2 class="section-title">In the News</h2>
    <p class="section-sub">How India's leading publications cover Chennai Central 's Member of Parliament.</p>
  </div>
  <div class="news-slider reveal">
    <div class="news-track" id="newsTrack">
      <?php foreach ($cmsNews as $n):
          $src = (string) ($n['subtitle'] ?? $n['tag'] ?? '');
          $ndate = cms_format_date($n['published_on'] ?? null);
          $nlink = (string) ($n['link_url'] ?? '#');
      ?>
      <div class="news-card">
        <span class="news-source"><?= h($src !== '' ? $src : 'Media') ?></span>
        <h5 class="news-title"><?= h($n['title']) ?></h5>
        <span class="news-date"><?= $ndate !== '' ? h($ndate) : '—' ?></span>
        <a href="<?= h($nlink) ?>" class="news-link"<?= str_starts_with($nlink, 'http') ? ' target="_blank" rel="noopener"' : '' ?>>Stay Updated →</a>
      </div>
      <?php endforeach; ?>
      <?php if (!$cmsNews): ?>
      <div class="news-card"><span class="news-source">Admin</span><h5 class="news-title">Add “In the News” items from the admin panel.</h5><span class="news-date">—</span><a class="news-link" href="<?= h(site_url('admin/manage_in_the_news.php')) ?>">Open admin →</a></div>
      <?php endif; ?>
    </div>
    <div class="slider-controls">
      <button class="slider-btn" onclick="slideNews(-1)">‹</button>
      <button class="slider-btn" onclick="slideNews(1)">›</button>
    </div>
  </div>
  <div class="news-footer-cta reveal">
    <a href="press_kit.php" class="btn-gold-solid">View All Coverage →</a>
  </div>
</section>

<!-- SPEECHES -->
<section id="speeches">
  <div class="section-header reveal">
    <span class="section-eyebrow">Parliament Contributions</span>
    <h2 class="section-title">Speeches</h2>
    <p class="section-sub">Every word spoken in Parliament, a stand taken for Chennai Central .</p>
  </div>
  <div class="speech-cards">
    <?php $sd = 0; foreach ($cmsSpeeches as $sp):
        $simg = cms_media_img($sp);
        $sdCls = $sd > 0 ? ' reveal-delay-' . min($sd, 3) : '';
        $sd++;
        $sdate = cms_format_date($sp['published_on'] ?? null);
        $slink = (string) ($sp['link_url'] ?? 'speeches.php');
        $showPlay = (($sp['media_type'] ?? '') === 'video' || $simg !== '');
    ?>
    <div class="speech-card reveal<?= $sdCls ?>">
      <div class="speech-thumb" style="<?= $simg ? '' : 'background:linear-gradient(135deg,#0d1b2e,#1a3050)' ?>">
          <a href="<?= h($slink) ?>"<?= str_starts_with($slink, 'http') ? ' target="_blank" rel="noopener"' : '' ?> class="speech-thumb-link">
            <?php if ($simg !== ''): ?><img src="<?= h($simg) ?>" alt=""><?php endif; ?>
            <?php if ($showPlay): ?>
              <div class="play-btn">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="23 7 16 12 23 17 23 7"></polygon><rect x="1" y="5" width="15" height="14" rx="2" ry="2"></rect></svg>
              </div>
            <?php endif; ?>
          </a>
        </div>
      <div class="speech-body">
        <span class="speech-tag"><?= h((string) ($sp['tag'] ?? 'Parliament')) ?></span>
        <h5 class="speech-title"><?= h($sp['title']) ?></h5>
        <p class="speech-desc"><?= h((string) ($sp['excerpt'] ?? '')) ?></p>
        <div class="card-footer">
          <div class="speech-date-wrap">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
            <span><?= $sdate !== '' ? h($sdate) : '—' ?></span>
          </div>
          <div class="speech-footer-right">
            <div class="card-share-wrap" data-share-url="<?= h(str_starts_with($slink, 'http') ? $slink : site_url(ltrim($slink, '/'))) ?>">
              <button class="card-share-btn" type="button" aria-haspopup="true" aria-expanded="false" aria-label="Share Speech">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="18" cy="5" r="3"></circle><circle cx="6" cy="12" r="3"></circle><circle cx="18" cy="19" r="3"></circle><line x1="8.59" y1="13.51" x2="15.42" y2="17.49"></line><line x1="15.41" y1="6.51" x2="8.59" y2="10.49"></line></svg>
              </button>
            </div>
            <a href="<?= h($slink) ?>" class="speech-link"<?= str_starts_with($slink, 'http') ? ' target="_blank" rel="noopener"' : '' ?>>
              Play Now
            </a>
          </div>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
    <?php if (!$cmsSpeeches): ?>
    <p style="grid-column:1/-1;text-align:center;color:var(--text-light);padding:2rem;">Manage speeches in <a href="<?= h(site_url('admin/manage_speeches.php')) ?>">Admin</a>.</p>
    <?php endif; ?>
  </div>
  <div class="speeches-slider-controls">
    <button class="slider-btn" onclick="slideSpeeches(-1)">‹</button>
    <button class="slider-btn" onclick="slideSpeeches(1)">›</button>
  </div>
  <div class="track-cta reveal" style="text-align:center;margin-top:4rem;">
    <a href="speeches.php" class="view-all-speeches">View All Speeches →</a>
  </div>
</section>

<!-- SPORTS WING -->
<section id="sports">
  <div class="sports-inner">
    <div class="sports-text reveal">
      <span class="section-eyebrow">DMK SPORTS DEVELOPMENT WING</span>
      <h2 class="section-title">Built to Win, Built for Everyone.</h2>
      <p class="section-sub">
        Sport builds discipline, ambition, and community.<br>
        Join the DMK Sports Development Wing in it's efforts to make sports &amp;<br class="desktop-br">
        infrastructure more accessible to all.
      </p>
    </div>

    <div class="sports-slider reveal reveal-delay-1">
      <div class="sports-slides" id="sportsSlides">
        <?php foreach ($cmsSports as $spw):
            $sim = cms_media_img($spw);
        ?>
        <div class="sports-slide">
          <div style="width:100%;aspect-ratio:4/3;overflow:hidden;background:linear-gradient(135deg,#1a2a3a,#2a4050);display:flex;align-items:center;justify-content:center;">
            <?php if ($sim !== ''): ?>
              <img src="<?= h($sim) ?>" alt="" style="width:100%;height:100%;object-fit:cover;">
            <?php else: ?>
              <span style="font-size:4rem;opacity:0.3">⚽</span>
            <?php endif; ?>
          </div>
          <div class="sports-slide-caption">
            <div class="sports-caption-left">
              <h4><?= h($spw['title']) ?></h4>
              <p><?= h((string) ($spw['excerpt'] ?? '')) ?></p>
            </div>
            <div class="sports-caption-right">
              <a href="about-us.php#sports">View details →</a>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
        <?php if (!$cmsSports): ?>
        <div class="sports-slide">
          <div style="background:linear-gradient(135deg,#1a2a3a,#2a4050);width:100%;aspect-ratio:16/10;display:flex;align-items:center;justify-content:center;">
            <span style="font-size:4rem;opacity:0.3">⚽</span>
          </div>
          <div class="sports-slide-caption">
            <div class="sports-caption-left">
              <h4>Sports Wing</h4>
              <p>Add slides in Admin → Sports Wing</p>
            </div>
            <div class="sports-caption-right">
              <a href="<?= h(site_url('admin/manage_sports_wing.php')) ?>">Open Admin →</a>
            </div>
          </div>
        </div>
        <?php endif; ?>
      </div>
      <div class="sports-slide-controls">
        <button class="sports-ctrl" onclick="slideSports(-1)">‹</button>
        <button class="sports-ctrl" onclick="slideSports(1)">›</button>
      </div>
    </div>

    <div class="sports-footer reveal reveal-delay-2">
      <a href="about-us.php#sports" class="btn-white-gold">Learn More About Sports Wing →</a>
    </div>
  </div>
</section>

<!-- LEGACY -->
<section id="legacy">
  <div class="legacy-inner">
    <div class="section-header reveal">
      <span class="section-eyebrow">Visionary Leadership</span>
      <h2 class="section-title">Murasoli Maran's Legacy</h2>
      <p class="section-sub">Honouring a leader whose vision continues to guide us.</p>
    </div>
    
    <div class="legacy-text reveal reveal-delay-1">
      <p>Murasoli Maran, revered as a towering figure in Tamil politics, literature, and public service, left an indelible mark on the Indian national fabric. His contributions as a cabinet minister, journalist, and cultural ambassador continue to inspire generations.</p>
      <p>Through the Murasoli Maran Foundation, his vision lives on — empowering communities, preserving cultural heritage, and advocating for the rights of the people of Tamil Nadu.</p>
      <div style="margin-top:2.5rem;">
        <a href="about-us.php#legacy" class="link-arrow">Explore the Legacy</a>
      </div>
    </div>
  </div>
</section>

<!-- VIDEO TESTIMONIALS -->
<section id="testimonials">
  <div class="section-header reveal">
    <span class="section-eyebrow">Voices of the People</span>
    <h2 class="section-title">Video Testimonials</h2>
  </div>
  <div class="testimonials-slider reveal">
    <div class="testimonials-track" id="testimonialTrack">
      <?php foreach ($cmsTestimonials as $tv):
          $timg = cms_media_img($tv);
      ?>
      <div class="testimonial-card">
        <div class="test-thumb" style="<?php
          if ($timg !== '') {
              echo 'background-image:url(\'' . htmlspecialchars($timg, ENT_QUOTES, 'UTF-8') . '\');background-size:cover;background-position:center;';
          } else {
              echo 'background:#08101e';
          }
        ?>">
          <div class="test-play"><svg viewBox="0 0 24 24"><polygon points="5,3 19,12 5,21"/></svg></div>
        </div>
        <div class="test-body">
          <div class="test-name"><?= h($tv['title']) ?></div>
          <div class="test-location"><?= h((string) ($tv['subtitle'] ?? '')) ?></div>
          <div class="test-quote">"<?= h((string) ($tv['excerpt'] ?? $tv['body'] ?? '')) ?>"</div>
        </div>
      </div>
      <?php endforeach; ?>
      <?php if (!$cmsTestimonials): ?>
      <div class="testimonial-card">
        <div class="test-thumb" style="background:#08101e"><div class="test-play"></div></div>
        <div class="test-body">
          <div class="test-name">Admin</div>
          <div class="test-location">Sample Location</div>
          <div class="test-quote">"Add video testimonials and short descriptions in Admin."</div>
        </div>
      </div>
      <?php endif; ?>
    </div>
    <div class="slider-controls">
      <button class="slider-btn" onclick="slideTestimonial(-1)">‹</button>
      <button class="slider-btn" onclick="slideTestimonial(1)">›</button>
    </div>
  </div>
</section>

<!-- CONTACT -->
<section id="contact">
  <div class="section-header reveal">
    <span class="section-eyebrow">Contact Centre</span>
    <h2 class="section-title">Get in Touch</h2>
  </div>
  <div class="contact-inner">
    <div class="contact-info reveal">
      <h2>Let's Talk</h2>
      <p>Have some big ideas or brand to develop and need help? Then reach out we'd love to hear about your project and provide help.</p>
      <div class="contact-detail">
        <div class="contact-row">
          <span class="contact-icon">
            <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M13.332 2.66699H2.66536C1.92898 2.66699 1.33203 3.26395 1.33203 4.00033V12.0003C1.33203 12.7367 1.92898 13.3337 2.66536 13.3337H13.332C14.0684 13.3337 14.6654 12.7367 14.6654 12.0003V4.00033C14.6654 3.26395 14.0684 2.66699 13.332 2.66699Z" stroke="currentColor" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M14.6654 4.66699L8.68536 8.46699C8.47955 8.59594 8.24158 8.66433 7.9987 8.66433C7.75582 8.66433 7.51785 8.59594 7.31203 8.46699L1.33203 4.66699" stroke="currentColor" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </span>
          <div>
            <span class="contact-val-label">Email</span>
            <span class="contact-val">beebo@gmail.com</span>
          </div>
        </div>
        <div class="contact-row">
          <span class="contact-icon">
            <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
              <g clip-path="url(#clip0_contact_phone)">
                <path d="M14.6669 11.2797V13.2797C14.6677 13.4654 14.6297 13.6492 14.5553 13.8193C14.4809 13.9894 14.3718 14.1421 14.235 14.2676C14.0982 14.3932 13.9367 14.4887 13.7608 14.5482C13.5849 14.6077 13.3985 14.6298 13.2136 14.6131C11.1622 14.3902 9.19161 13.6892 7.46028 12.5664C5.8495 11.5428 4.48384 10.1772 3.46028 8.56641C2.3336 6.82721 1.63244 4.84707 1.41361 2.78641C1.39695 2.60205 1.41886 2.41625 1.47795 2.24082C1.53703 2.0654 1.63199 1.9042 1.75679 1.76749C1.88159 1.63077 2.03348 1.52155 2.20281 1.44675C2.37213 1.37196 2.55517 1.33325 2.74028 1.33307H4.74028C5.06382 1.32989 5.37748 1.44446 5.62279 1.65543C5.8681 1.8664 6.02833 2.15937 6.07361 2.47974C6.15803 3.11978 6.31458 3.74822 6.54028 4.35307C6.62998 4.59169 6.64939 4.85102 6.59622 5.10033C6.54305 5.34964 6.41952 5.57848 6.24028 5.75974L5.39361 6.60641C6.34265 8.27544 7.72458 9.65737 9.39361 10.6064L10.2403 9.75974C10.4215 9.5805 10.6504 9.45697 10.8997 9.4038C11.149 9.35063 11.4083 9.37004 11.6469 9.45974C12.2518 9.68544 12.8802 9.84199 13.5203 9.92641C13.8441 9.97209 14.1399 10.1352 14.3513 10.3847C14.5627 10.6343 14.6751 10.9528 14.6669 11.2797Z" stroke="currentColor" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round"/>
              </g>
              <defs>
                <clipPath id="clip0_contact_phone">
                  <rect width="16" height="16" fill="white"/>
                </clipPath>
              </defs>
            </svg>
          </span>
          <div>
            <span class="contact-val-label">Phone</span>
            <span class="contact-val">+91 XXXXXXXXXX &nbsp; +91 XXXXXXXXXX</span>
          </div>
        </div>
        <div class="contact-row">
          <span class="contact-icon">
            <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M13.3346 6.66634C13.3346 9.99501 9.64197 13.4617 8.40197 14.5323C8.28645 14.6192 8.14583 14.6662 8.0013 14.6662C7.85677 14.6662 7.71615 14.6192 7.60064 14.5323C6.36064 13.4617 2.66797 9.99501 2.66797 6.66634C2.66797 5.25185 3.22987 3.8953 4.23007 2.89511C5.23026 1.89491 6.58681 1.33301 8.0013 1.33301C9.41579 1.33301 10.7723 1.89491 11.7725 2.89511C12.7727 3.8953 13.3346 5.25185 13.3346 6.66634Z" stroke="currentColor" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M8 8.66699C9.10457 8.66699 10 7.77156 10 6.66699C10 5.56242 9.10457 4.66699 8 4.66699C6.89543 4.66699 6 5.56242 6 6.66699C6 7.77156 6.89543 8.66699 8 8.66699Z" stroke="currentColor" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </span>
          <div>
            <span class="contact-val-label">Office</span>
            <span class="contact-val">Annaigana Community Centre, Anna Nagar, Chennai – 600040</span>
            <span style="font-size:0.78rem;background:var(--gold-gradient);-webkit-background-clip:text;-webkit-text-fill-color:transparent;color:transparent;display:block;margin-top:0.2rem;">Open Monday–Saturday, 9 AM – 5 PM</span>
          </div>
        </div>
        <div class="contact-row">
          <span class="contact-icon">
            <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M13.3346 6.66634C13.3346 9.99501 9.64197 13.4617 8.40197 14.5323C8.28645 14.6192 8.14583 14.6662 8.0013 14.6662C7.85677 14.6662 7.71615 14.6192 7.60064 14.5323C6.36064 13.4617 2.66797 9.99501 2.66797 6.66634C2.66797 5.25185 3.22987 3.8953 4.23007 2.89511C5.23026 1.89491 6.58681 1.33301 8.0013 1.33301C9.41579 1.33301 10.7723 1.89491 11.7725 2.89511C12.7727 3.8953 13.3346 5.25185 13.3346 6.66634Z" stroke="currentColor" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M8 8.66699C9.10457 8.66699 10 7.77156 10 6.66699C10 5.56242 9.10457 4.66699 8 4.66699C6.89543 4.66699 6 5.56242 6 6.66699C6 7.77156 6.89543 8.66699 8 8.66699Z" stroke="currentColor" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </span>
          <div>
            <span class="contact-val-label">Parliament Address</span>
            <span class="contact-val">104, North Avenue, Parliament House, New Delhi – 110001</span>
          </div>
        </div>
      </div>
      <div>
        <div class="contact-val-label" style="margin-bottom:0.8rem;">Socials</div>
        <div class="socials-row">
          <a href="https://www.instagram.com/dayanidhimaranmp/?hl=en" class="social-icon" title="Instagram" target="_blank" rel="noopener">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M17 2H7C4.23858 2 2 4.23858 2 7V17C2 19.7614 4.23858 22 7 22H17C19.7614 22 22 19.7614 22 17V7C22 4.23858 19.7614 2 17 2Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M15.9997 11.3703C16.1231 12.2025 15.981 13.0525 15.5935 13.7993C15.206 14.5461 14.5929 15.1517 13.8413 15.53C13.0898 15.9082 12.2382 16.0399 11.4075 15.9062C10.5768 15.7726 9.80947 15.3804 9.21455 14.7855C8.61962 14.1905 8.22744 13.4232 8.09377 12.5925C7.96011 11.7619 8.09177 10.9102 8.47003 10.1587C8.84829 9.40716 9.45389 8.79404 10.2007 8.40654C10.9475 8.01904 11.7975 7.87689 12.6297 8.0003C13.4786 8.12619 14.2646 8.52176 14.8714 9.12861C15.4782 9.73545 15.8738 10.5214 15.9997 11.3703Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M17.5 6.5H17.51" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </a>
          <a href="https://www.youtube.com/hashtag/dayanidhimaran" class="social-icon" title="YouTube" target="_blank" rel="noopener">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M2.5005 17C1.80192 13.7033 1.80192 10.2967 2.5005 7C2.59228 6.66521 2.76963 6.36007 3.0151 6.11461C3.26057 5.86914 3.5657 5.69179 3.9005 5.6C9.26394 4.71146 14.737 4.71146 20.1005 5.6C20.4353 5.69179 20.7404 5.86914 20.9859 6.11461C21.2314 6.36007 21.4087 6.66521 21.5005 7C22.1991 10.2967 22.1991 13.7033 21.5005 17C21.4087 17.3348 21.2314 17.6399 20.9859 17.8854C20.7404 18.1309 20.4353 18.3082 20.1005 18.4C14.7371 19.2887 9.26393 19.2887 3.9005 18.4C3.5657 18.3082 3.26057 18.1309 3.0151 17.8854C2.76963 17.6399 2.59228 17.3348 2.5005 17Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M10 15L15 12L10 9V15Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </a>
          <a href="https://x.com/Dayanidhi_Maran" class="social-icon" title="Twitter/X" target="_blank" rel="noopener">
            <svg width="18" height="18" viewBox="0 0 17 19" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M16.3889 16.8478L10.5201 7.62469L16.311 1.25438C16.442 1.10674 16.5095 0.913434 16.4989 0.716365C16.4883 0.519295 16.4005 0.334346 16.2544 0.201615C16.1084 0.0688843 15.9159 -0.00092985 15.7187 0.00730857C15.5215 0.015547 15.3355 0.101174 15.201 0.245625L9.6848 6.31312L5.88886 0.347813C5.82117 0.24127 5.72769 0.153535 5.61707 0.0927355C5.50645 0.0319361 5.38227 3.91221e-05 5.25605 8.87202e-08H0.756048C0.621574 -6.53095e-05 0.489556 0.0360256 0.373817 0.104494C0.258079 0.172962 0.162878 0.271288 0.0981828 0.389177C0.0334877 0.507066 0.00167865 0.64018 0.00608614 0.774582C0.0104936 0.908984 0.0509556 1.03973 0.123235 1.15313L5.99199 10.3753L0.201048 16.7503C0.133423 16.823 0.0808886 16.9083 0.0464895 17.0014C0.0120905 17.0945 -0.00348926 17.1935 0.000653776 17.2927C0.00479681 17.3918 0.0285803 17.4892 0.0706251 17.5791C0.11267 17.669 0.17214 17.7496 0.245589 17.8164C0.319038 17.8831 0.405005 17.9346 0.498507 17.9679C0.592008 18.0012 0.691186 18.0156 0.79029 18.0103C0.889395 18.0049 0.986456 17.98 1.07585 17.9369C1.16524 17.8937 1.24518 17.8333 1.31105 17.7591L6.8273 11.6916L10.6232 17.6569C10.6915 17.7625 10.7852 17.8494 10.8958 17.9093C11.0064 17.9693 11.1303 18.0005 11.256 18H15.756C15.8904 18 16.0222 17.9638 16.1378 17.8954C16.2534 17.827 16.3485 17.7288 16.4132 17.611C16.4779 17.4933 16.5097 17.3604 16.5054 17.2261C16.5012 17.0918 16.4609 16.9612 16.3889 16.8478ZM11.6676 16.5L2.12199 1.5H4.84074L14.3901 16.5H11.6676Z" fill="currentColor"/>
            </svg>
          </a>
          <a href="https://www.facebook.com/dayanidhi.maran.official/" class="social-icon" title="Facebook" target="_blank" rel="noopener">
            <svg width="18" height="18" viewBox="0 0 13 22" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M12 1H9C7.67392 1 6.40215 1.52678 5.46447 2.46447C4.52678 3.40215 4 4.67392 4 6V9H1V13H4V21H8V13H11L12 9H8V6C8 5.73478 8.10536 5.48043 8.29289 5.29289C8.48043 5.10536 8.73478 5 9 5H12V1Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </a>
        </div>
      </div>
    </div>
    <div class="contact-form reveal reveal-delay-1">
      <form id="homeContactForm" class="home-contact-form">
      <div class="form-row">
        <div class="form-group">
          <label>Name</label>
          <input type="text" name="name" required placeholder="Enter Full Name">
        </div>
        <div class="form-group">
          <label>Contact No</label>
          <input type="tel" name="contact" placeholder="Enter Contact No">
        </div>
      </div>
      <div class="form-group">
        <label>Query</label>
        <select name="query">
          <option value="">Select Query Type</option>
          <option>Infrastructure</option>
          <option>Healthcare</option>
          <option>Education</option>
          <option>Digital Services</option>
          <option>General Enquiry</option>
        </select>
      </div>
      <div class="form-group">
        <label>Ward</label>
        <select name="ward">
          <option value="">Select Your Ward</option>
          <option>Villivakkam</option>
          <option>Anna Nagar</option>
          <option>Egmore (SC)</option>
          <option>Harbour</option>
          <option>Thousand Lights</option>
          <option>Dr</option>
          <option>CIT</option>
        </select>
      </div>
      <div class="form-group">
        <label>Message</label>
        <textarea name="message" required placeholder="Enter Your Message"></textarea>
      </div>
      <button type="submit" class="form-submit" id="homeContactSubmit">Submit</button>
      </form>
    </div>
  </div>
</section>

<!-- FOOTER -->
<?php require __DIR__ . '/includes/partials/footer.php'; ?>

<script>
  // ── HERO SLIDER (auto + arrows + dots) ──
  const heroTrack = document.getElementById('heroTrack');
  const heroSlider = document.getElementById('heroSlider');
  const heroDotsWrap = document.getElementById('heroDots');
  const heroPrev = document.getElementById('heroPrev');
  const heroNext = document.getElementById('heroNext');
  let heroIndex = 0;
  let heroTimer = null;

  function renderHeroSlide(index) {
    if (!heroTrack) return;
    const total = heroTrack.children.length;
    heroIndex = (index + total) % total;
    heroTrack.style.transform = `translateX(-${heroIndex * 100}%)`;
    if (heroDotsWrap) {
      heroDotsWrap.querySelectorAll('.hero-dot').forEach((dot, i) => {
        dot.classList.toggle('active', i === heroIndex);
      });
    }
  }
  function startHeroAuto() {
    if (!heroTrack) return;
    stopHeroAuto();
    heroTimer = setInterval(() => renderHeroSlide(heroIndex + 1), 5200);
  }
  function stopHeroAuto() {
    if (heroTimer) clearInterval(heroTimer);
    heroTimer = null;
  }
  if (heroPrev) heroPrev.addEventListener('click', () => { renderHeroSlide(heroIndex - 1); startHeroAuto(); });
  if (heroNext) heroNext.addEventListener('click', () => { renderHeroSlide(heroIndex + 1); startHeroAuto(); });
  if (heroDotsWrap) {
    heroDotsWrap.querySelectorAll('.hero-dot').forEach(dot => {
      dot.addEventListener('click', () => {
        renderHeroSlide(parseInt(dot.dataset.slide || '0', 10));
        startHeroAuto();
      });
    });
  }
  if (heroSlider) {
    heroSlider.addEventListener('mouseenter', stopHeroAuto);
    heroSlider.addEventListener('mouseleave', startHeroAuto);
  }
  renderHeroSlide(0);
  startHeroAuto();

  // ── REVEAL ON SCROLL ──
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(e => { if (e.isIntersecting) e.target.classList.add('visible'); });
  }, { threshold: 0.12 });
  document.querySelectorAll('.reveal').forEach(el => observer.observe(el));

  // ── COUNTER ANIMATION ──
  function animateCounter(el, target) {
    let current = 0;
    const step = Math.max(1, Math.floor(target / 60));
    const timer = setInterval(() => {
      current = Math.min(current + step, target);
      el.textContent = current;
      if (current >= target) clearInterval(timer);
    }, 25);
  }
  const counterObserver = new IntersectionObserver((entries) => {
    entries.forEach(e => {
      if (e.isIntersecting) {
        e.target.querySelectorAll('[data-target]').forEach(el => {
          animateCounter(el, +el.dataset.target);
        });
        counterObserver.unobserve(e.target);
      }
    });
  }, { threshold: 0.3 });
  const metricsEl = document.getElementById('track-metrics');
  if (metricsEl) counterObserver.observe(metricsEl);

  // ── TRACK RECORD TABS ──
  const tabData = {
    'term1': [87, 214, 38, 12],
    'term2': [82, 189, 41, 9],
    'term3': [79, 165, 35, 8],
    'term4': [75, 150, 32, 6],
  };
  function switchTab(btn, key) {
    document.querySelectorAll('.track-tab').forEach(t => t.classList.remove('active'));
    btn.classList.add('active');
    const nums = tabData[key];
    const cards = document.querySelectorAll('.metric-card');
    cards.forEach((card, i) => {
      const el = card.querySelector('[data-target]');
      if (el && nums[i]) {
        el.dataset.target = nums[i];
        animateCounter(el, nums[i]);
      }
    });
  }

  // ── NEWS SLIDER ──
  let newsIndex = 0;
  function slideNews(dir) {
    const track = document.getElementById('newsTrack');
    const cards = track.querySelectorAll('.news-card');
    const visible = window.innerWidth < 768 ? 1 : window.innerWidth < 1024 ? 2 : 3;
    const max = Math.max(0, cards.length - visible);
    newsIndex = Math.max(0, Math.min(newsIndex + dir, max));
    const cardW = cards[0].offsetWidth + 24;
    track.style.transform = `translateX(-${newsIndex * cardW}px)`;
  }

  // Touch Support for News Slider
  let newsTouchStartX = 0;
  let newsTouchEndX = 0;
  const newsTrackEl = document.getElementById('newsTrack');

  if (newsTrackEl) {
    newsTrackEl.addEventListener('touchstart', e => {
      newsTouchStartX = e.changedTouches[0].screenX;
    }, { passive: true });

    newsTrackEl.addEventListener('touchend', e => {
      newsTouchEndX = e.changedTouches[0].screenX;
      handleNewsSwipe();
    }, { passive: true });
  }

  function handleNewsSwipe() {
    const swipeThreshold = 50;
    if (newsTouchStartX - newsTouchEndX > swipeThreshold) {
      slideNews(1); // Swipe Left (Next)
    } else if (newsTouchEndX - newsTouchStartX > swipeThreshold) {
      slideNews(-1); // Swipe Right (Prev)
    }
  }

  // ── SPEECHES SLIDER (Mobile Only) ──
  let speechesIndex = 0;
  function slideSpeeches(dir) {
    if (window.innerWidth > 1024) return;
    const track = document.querySelector('.speech-cards');
    if (!track) return;
    const cards = track.querySelectorAll('.speech-card');
    if (!cards.length) return;
    
    const max = Math.max(0, cards.length - 1);
    speechesIndex = Math.max(0, Math.min(speechesIndex + dir, max));
    const cardW = cards[0].offsetWidth + 24;
    track.style.transform = `translateX(-${speechesIndex * cardW}px)`;
  }

  let speechesTouchStartX = 0;
  let speechesTouchEndX = 0;
  const speechesTrackEl = document.querySelector('.speech-cards');

  if (speechesTrackEl) {
    speechesTrackEl.addEventListener('touchstart', e => {
      if (window.innerWidth > 1024) return;
      speechesTouchStartX = e.changedTouches[0].screenX;
    }, { passive: true });

    speechesTrackEl.addEventListener('touchend', e => {
      if (window.innerWidth > 1024) return;
      speechesTouchEndX = e.changedTouches[0].screenX;
      const swipeThreshold = 50;
      if (speechesTouchStartX - speechesTouchEndX > swipeThreshold) {
        slideSpeeches(1);
      } else if (speechesTouchEndX - speechesTouchStartX > swipeThreshold) {
        slideSpeeches(-1);
      }
    }, { passive: true });
  }

  window.addEventListener('resize', () => {
    if (window.innerWidth > 1024 && speechesTrackEl) {
      speechesTrackEl.style.transform = '';
      speechesIndex = 0;
    }
  });

  // ── SPORTS SLIDER ──
  let sportsIndex = 0;
  function slideSports(dir) {
    const slides = document.getElementById('sportsSlides');
    const count = slides.querySelectorAll('.sports-slide').length;
    sportsIndex = (sportsIndex + dir + count) % count;
    slides.style.transform = `translateX(-${sportsIndex * 100}%)`;
  }

  // ── TESTIMONIALS SLIDER ──
  let testimonialIndex = 0;
  function slideTestimonial(dir) {
    const track = document.getElementById('testimonialTrack');
    if (!track) return;
    const cards = track.querySelectorAll('.testimonial-card');
    const visible = window.innerWidth < 768 ? 1 : window.innerWidth < 1024 ? 2 : 3;
    const max = Math.max(0, cards.length - visible);
    testimonialIndex = Math.max(0, Math.min(testimonialIndex + dir, max));
    const gap = window.innerWidth <= 900 ? 12 : 16;
    const cardW = cards[0].offsetWidth + gap;
    track.style.transform = `translateX(-${testimonialIndex * cardW}px)`;
  }

  let testimonialTouchStartX = 0;
  let testimonialTouchEndX = 0;
  const testimonialTrackEl = document.getElementById('testimonialTrack');

  if (testimonialTrackEl) {
    testimonialTrackEl.addEventListener('touchstart', e => {
      if (window.innerWidth > 1024) return;
      testimonialTouchStartX = e.changedTouches[0].screenX;
    }, { passive: true });

    testimonialTrackEl.addEventListener('touchend', e => {
      if (window.innerWidth > 1024) return;
      testimonialTouchEndX = e.changedTouches[0].screenX;
      const swipeThreshold = 50;
      if (testimonialTouchStartX - testimonialTouchEndX > swipeThreshold) {
        slideTestimonial(1); // Swipe Left
      } else if (testimonialTouchEndX - testimonialTouchStartX > swipeThreshold) {
        slideTestimonial(-1); // Swipe Right
      }
    }, { passive: true });
  }

  // ── FEATURED INITIATIVES SLIDER ──
  let initIndex = 0;
  function updateInitSlider() {
    const track = document.getElementById('initTrack');
    const prevBtn = document.getElementById('initPrev');
    const nextBtn = document.getElementById('initNext');
    if (!track) return;

    const cards = track.querySelectorAll('.initiative-card');
    const container = document.getElementById('initSlider');
    if (!container || cards.length === 0) return;

    const gap = 32; // 2rem
    const cardWidth = cards[0].offsetWidth;
    const visibleCount = window.innerWidth > 1024 ? 3 : (window.innerWidth > 768 ? 2 : 1.15);
    
    const maxIndex = Math.max(0, cards.length - Math.floor(visibleCount));

    // Show/hide arrows based on count and position
    if (prevBtn && nextBtn) {
      if (cards.length <= 3 && window.innerWidth > 768) {
        prevBtn.classList.add('disabled');
        nextBtn.classList.add('disabled');
      } else {
        prevBtn.classList.toggle('disabled', initIndex <= 0);
        nextBtn.classList.toggle('disabled', initIndex >= maxIndex);
      }
    }

    const moveX = initIndex * (cardWidth + gap);
    track.style.transform = `translateX(-${moveX}px)`;
  }

  const initPrev = document.getElementById('initPrev');
  const initNext = document.getElementById('initNext');
  const initSlider = document.getElementById('initSlider');
  const initTrack = document.getElementById('initTrack');

  if (initPrev) initPrev.addEventListener('click', () => { if (initIndex > 0) { initIndex--; updateInitSlider(); } });
  if (initNext) initNext.addEventListener('click', () => { 
    const cards = initTrack ? initTrack.querySelectorAll('.initiative-card') : [];
    const visibleCount = window.innerWidth > 1024 ? 3 : (window.innerWidth > 768 ? 2 : 1.15);
    const maxIndex = Math.max(0, cards.length - Math.floor(visibleCount));
    if (initIndex < maxIndex) { initIndex++; updateInitSlider(); } 
  });

  // Touch Support for Initiatives Slider
  let touchStartX = 0;
  let touchEndX = 0;

  if (initSlider) {
    initSlider.addEventListener('touchstart', e => {
      touchStartX = e.changedTouches[0].screenX;
    }, { passive: true });

    initSlider.addEventListener('touchend', e => {
      touchEndX = e.changedTouches[0].screenX;
      handleSwipe();
    }, { passive: true });
  }

  function handleSwipe() {
    const swipeThreshold = 50;
    const cards = initTrack ? initTrack.querySelectorAll('.initiative-card') : [];
    const visibleCount = window.innerWidth > 1024 ? 3 : (window.innerWidth > 768 ? 2 : 1.15);
    const maxIndex = Math.max(0, cards.length - Math.floor(visibleCount));

    if (touchStartX - touchEndX > swipeThreshold) {
      // Swipe Left (Next)
      if (initIndex < maxIndex) {
        initIndex++;
        updateInitSlider();
      }
    } else if (touchEndX - touchStartX > swipeThreshold) {
      // Swipe Right (Prev)
      if (initIndex > 0) {
        initIndex--;
        updateInitSlider();
      }
    }
  }

  window.addEventListener('resize', updateInitSlider);
  document.addEventListener('DOMContentLoaded', updateInitSlider);
  // Initial call after a short delay to ensure layout is ready
  setTimeout(updateInitSlider, 100);

  // ── CONTACT FORM (saves to MySQL via contact_submit.php) ──
  const homeContactForm = document.getElementById('homeContactForm');
  if (homeContactForm) {
    homeContactForm.addEventListener('submit', function(e) {
      e.preventDefault();
      const btn = document.getElementById('homeContactSubmit');
      const fd = new FormData(homeContactForm);
      btn.textContent = 'Sending…';
      btn.disabled = true;
      fetch('<?= h(site_url('contact_submit.php')) ?>', { method: 'POST', body: fd })
        .then(r => r.json())
        .then(function(data) {
          if (data.ok) {
            btn.textContent = '✓ Message Sent!';
            btn.style.background = '#2a6040';
            homeContactForm.reset();
          } else {
            btn.textContent = data.error || 'Error';
            btn.style.background = '#8a3030';
          }
          setTimeout(function() {
            btn.textContent = 'Submit';
            btn.disabled = false;
            btn.style.background = '';
          }, 3200);
        })
        .catch(function() {
          btn.textContent = 'Network error';
          btn.disabled = false;
        });
    });
  }

  // ── NAV SCROLL EFFECT ──
  window.addEventListener('scroll', () => {
    const nav = document.querySelector('nav');
    if (window.scrollY > 60) {
      nav.style.borderBottomColor = 'rgba(200,150,62,0.35)';
    } else {
      nav.style.borderBottomColor = 'rgba(200,150,62,0.2)';
    }
  });

  // ── CONSTITUENCY MAP (Dynamic from DB) ──
  const DATA = <?= json_encode(cms_map_data()) ?>;

  // Fallback names so panel always shows correct constituency even with no project data
  const CONST_NAMES = {
    "annanagar": { name: "Anna Nagar", region: "North-Chennai Central " },
    "villivakkam": { name: "Villivakkam", region: "North-West Chennai" },
    "egmore": { name: "Egmore (SC)", region: "Chennai Central " },
    "thousandlights": { name: "Thousand Lights", region: "South-Chennai Central " },
    "ct": { name: "Chepauk-Triplicane", region: "East-Chennai Central " },
    "harbour": { name: "Harbour", region: "East Chennai" }
  };

  const CAT_COLORS = {
    "Parks & Sports":"#10B981","Education":"#22C55E","Health":"#EF4444",
    "Digital":"#AB44EF","Roads":"#3B82F6","Water & Drainage":"#0891B2"
  };

  let sel = null, filt = "all", curPeriod = "2024-present";

  function switchPeriod(period) {
    curPeriod = period;
    sel = null;
    document.querySelectorAll(".cpath").forEach(p => p.classList.remove("selected"));
    
    // Clear dynamic pins
    document.querySelectorAll(".dynamic-pin").forEach(p => p.remove());
    
    // Hide static pin groups (if any left)
    document.querySelectorAll(".pin-group").forEach(g => g.classList.add("hidden"));
    
    const rp = document.getElementById("rightPanel");
    if (rp) rp.classList.remove("visible");
    const mw = document.querySelector(".map-main-wrap");
    if (mw) mw.classList.remove("panel-open");
  }

  // Period tabs
  document.querySelectorAll(".period-tab").forEach(btn => {
    btn.addEventListener("click", () => {
      document.querySelectorAll(".period-tab").forEach(b => b.classList.remove("active"));
      btn.classList.add("active");
      const period = btn.dataset.period;
      const mobileSelect = document.getElementById("periodSelectMobile");
      if (mobileSelect) mobileSelect.value = period;
      switchPeriod(period);
    });
  });

  // Mobile period dropdown
  const periodSelectMobile = document.getElementById("periodSelectMobile");
  if (periodSelectMobile) {
    periodSelectMobile.addEventListener("change", (e) => {
      const period = e.target.value;
      document.querySelectorAll(".period-tab").forEach(b => {
        b.classList.toggle("active", b.dataset.period === period);
      });
      switchPeriod(period);
    });
  }

  function selectC(id) {
    const rightPanel = document.getElementById("rightPanel");
    const mainWrap = document.querySelector(".map-main-wrap");

    if (sel === id) {
      // Deselect
      sel = null;
      document.querySelectorAll(".cpath").forEach(p => p.classList.remove("selected"));
      document.querySelectorAll(".dynamic-pin").forEach(p => p.remove());
      rightPanel.classList.remove("visible");
      mainWrap.classList.remove("panel-open");
      return;
    }

    sel = id;
    document.querySelectorAll(".cpath").forEach(p => p.classList.remove("selected"));
    const pathEl = document.querySelector(`.cpath[data-id="${id}"]`);
    if (pathEl) pathEl.classList.add("selected");
    
    renderDynamicPins(id);
    renderProjects(id);
    rightPanel.classList.add("visible");
    mainWrap.classList.add("panel-open");
  }

  function renderDynamicPins(id) {
    // Remove existing dynamic pins
    document.querySelectorAll(".dynamic-pin").forEach(p => p.remove());
    
    const periodData = DATA[curPeriod];
    if (!periodData || !periodData[id]) return;
    
    const projects = periodData[id].projects;
    const svg = document.querySelector("#mainMap");
    if (!svg) return;

    projects.forEach((p, i) => {
      if (p.pinX === null || p.pinY === null) return;
      if (filt !== "all" && p.cat !== filt) return;

      const g = document.createElementNS("http://www.w3.org/2000/svg", "g");
      g.setAttribute("class", "pin-anchor dynamic-pin");
      g.setAttribute("transform", `translate(${p.pinX}, ${p.pinY})`);
      g.style.cursor = "pointer";
      
      // Simple pin SVG
      g.innerHTML = `
        <path d="M0 0C-4.4 -7.6 -8 -14 -8 -18C-8 -22.4 -4.4 -26 0 -26C4.4 -26 8 -22.4 8 -18C8 -14 4.4 -7.6 0 0Z" fill="${CAT_COLORS[p.cat] || '#C9902B'}" />
        <circle cx="0" cy="-18" r="3" fill="white" />
      `;
      
      g.addEventListener("click", (e) => {
        e.stopPropagation();
        openModal(p);
      });
      
      svg.appendChild(g);
    });
  }

  function renderProjects(id) {
    const periodData = DATA[curPeriod];
    const d = periodData && periodData[id] ? periodData[id] : null;

    // Always update the panel header — use fallback names if no project data exists
    const fallback = CONST_NAMES[id] || { name: id, region: "Chennai Central " };
    document.getElementById("constName").textContent = d ? d.name : fallback.name;
    document.getElementById("constRegion").textContent = d ? d.region : fallback.region;

    const list = document.getElementById("projectList");
    list.innerHTML = "";

    if (!d || !d.projects || d.projects.length === 0) {
      document.getElementById("constCount").textContent = "0 Projects";
      list.innerHTML = `<div style="text-align:center;padding:24px;color:#6D6D6D;font-size:13px;">No projects found for this constituency in the selected period</div>`;
      return;
    }

    const f = filt === "all" ? d.projects : d.projects.filter(p => p.cat === filt);
    document.getElementById("constCount").textContent = f.length + " Project" + (f.length !== 1 ? "s" : "");

    if (f.length === 0) {
      list.innerHTML = `<div style="text-align:center;padding:24px;color:#6D6D6D;font-size:13px;">No projects in this category</div>`;
      return;
    }

    f.forEach((p, i) => {
      const el = document.createElement("div");
      el.className = "project-item";
      el.style.animationDelay = (i * 0.06) + "s";
      el.innerHTML = `
        <div class="proj-icon" style="background:${p.iconBg}">${p.icon}</div>
        <div class="proj-info">
          <div class="proj-name">${p.name}</div>
          <div class="proj-year">${p.year} · ${p.cat}</div>
        </div>
        <div class="proj-amt">${p.amt}</div>`;
      el.addEventListener("click", () => openModal(p));
      list.appendChild(el);
    });
  }

  function openModal(p) {
    const col = CAT_COLORS[p.cat] || "#C9902B";
    const modalHero = document.getElementById("modalHero");
    const modalBanner = document.getElementById("modalBanner");
    const modalIcon = document.getElementById("modalIcon");

    if (modalHero) {
      if (p.img) {
        if (modalBanner) {
          modalBanner.src = p.img;
          modalBanner.style.display = "block";
        }
        if (modalIcon) modalIcon.style.display = "none";
        modalHero.style.background = "#000";
      } else {
        if (modalBanner) modalBanner.style.display = "none";
        if (modalIcon) {
          modalIcon.textContent = p.icon;
          modalIcon.style.display = "block";
        }
        modalHero.style.background = `linear-gradient(135deg, ${p.iconBg}, ${p.iconBg}99)`;
      }
    }

    const cat = document.getElementById("modalCat");
    if (cat) {
      cat.style.background = col + "18";
      cat.style.color = col;
    }
    const catDot = document.getElementById("modalCatDot");
    if (catDot) catDot.style.background = col;
    const catText = document.getElementById("modalCatText");
    if (catText) catText.textContent = p.cat;
    
    const title = document.getElementById("modalTitle");
    if (title) {
      title.textContent = p.name;
      title.style.cursor = "pointer";
      title.onclick = () => { window.location.href = `project-detail.php?id=${p.id}`; };
    }
    const banner = document.getElementById("modalBanner");
    if (banner) {
      banner.style.cursor = "pointer";
      banner.onclick = () => { window.location.href = `project-detail.php?id=${p.id}`; };
    }
    const desc = document.getElementById("modalDesc");
    if (desc) desc.textContent = p.desc;
    const year = document.getElementById("modalYear");
    if (year) year.textContent = p.year;
    const amt = document.getElementById("modalAmt");
    if (amt) amt.textContent = p.investment;
    const btnViewDetails = document.getElementById("btnViewDetails");
    if (btnViewDetails) {
      btnViewDetails.onclick = () => {
        window.location.href = `project-detail.php?id=${p.id}`;
      };
    }
    
    const overlay = document.getElementById("modalOverlay");
    if (overlay) overlay.classList.add("open");
  }

  // Map path clicks
  document.querySelectorAll(".cpath").forEach(p =>
    p.addEventListener("click", () => selectC(p.dataset.id))
  );

  // Filter chips
  document.querySelectorAll(".chip").forEach(c => {
    c.addEventListener("click", () => {
      document.querySelectorAll(".chip").forEach(x => x.classList.remove("active"));
      c.classList.add("active");
      filt = c.dataset.filter;
      if (sel) {
        renderDynamicPins(sel);
        renderProjects(sel);
      }
    });
  });

  // Modal close
  const modalClose = document.getElementById("modalClose");
  if (modalClose) {
    modalClose.addEventListener("click", () =>
      document.getElementById("modalOverlay").classList.remove("open")
    );
  }
  const modalOverlay = document.getElementById("modalOverlay");
  if (modalOverlay) {
    modalOverlay.addEventListener("click", e => {
      if (e.target === modalOverlay)
        modalOverlay.classList.remove("open");
    });
  }
  document.addEventListener("keydown", e => {
    if (e.key === "Escape") {
      const overlay = document.getElementById("modalOverlay");
      if (overlay) overlay.classList.remove("open");
    }
  });

  // Share btn
  const btnShareMap = document.getElementById("btnShareMap");
  if (btnShareMap) {
    btnShareMap.addEventListener("click", () => {
      const title = document.getElementById("modalTitle") ? document.getElementById("modalTitle").textContent : "Project";
      if (navigator.share) {
        navigator.share({ title: title, url: window.location.href });
      } else {
        navigator.clipboard.writeText(window.location.href).catch(()=>{});
        const orig = btnShareMap.innerHTML;
        btnShareMap.textContent = "✓ Copied!";
        setTimeout(() => btnShareMap.innerHTML = orig, 2000);
      }
    });
  }

  // Card share buttons - use native browser share
  function setupShareButtons() {
    const shareButtons = document.querySelectorAll('.card-share-btn');
    shareButtons.forEach(btn => {
      const wrap = btn.closest('.card-share-wrap');
      const shareUrl = wrap?.dataset.shareUrl || window.location.href;
      
      btn.addEventListener('click', async (e) => {
        e.preventDefault();
        e.stopPropagation();
        
        const title = document.title || 'Check this out!';
        
        const shareData = {
          title: title,
          url: shareUrl
        };
        
        const card = btn.closest('.speech-card') || btn.closest('.initiative-card') || btn.closest('.sports-slide') || btn.closest('.news-card') || btn.closest('.project-card') || btn.closest('.voice-card');
        const img = card ? card.querySelector('img') : null;
        
        if (img && img.src && !img.src.startsWith('data:')) {
          try {
            const res = await fetch(img.src);
            const blob = await res.blob();
            const ext = blob.type.split('/')[1] || 'jpg';
            const file = new File([blob], `share_thumbnail.${ext}`, { type: blob.type });
            if (navigator.canShare && navigator.canShare({ files: [file] })) {
              shareData.files = [file];
              shareData.text = title + '\n' + shareUrl;
              delete shareData.url;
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
            btn.innerHTML = `<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="${getComputedStyle(document.documentElement).getPropertyValue('--gold') || '#C9902B'}" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>`;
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
    document.addEventListener('DOMContentLoaded', setupShareButtons);
  } else {
    setupShareButtons();
  }
</script>
</body>
</html>

