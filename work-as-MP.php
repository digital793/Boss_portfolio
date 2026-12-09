<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/bootstrap.php';
$rawProjects = cms_list('featured_projects', null, true);
$projectsJs = array_map(function($r) {
    return [
        'id' => (int) $r['id'],
        'cat' => (string) ($r['tag'] ?? 'Project'),
        'name' => (string) ($r['title'] ?? ''),
        'desc' => (string) ($r['excerpt'] ?? ''),
        'cost' => (string) ($r['subtitle'] ?? ''),
        'year' => (string) ($r['year_label'] ?? ''),
        'img' => cms_media_img($r),
    ];
}, $rawProjects);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <?php seo_render_meta_tags('work-as-MP', 'Work as MP � Thiru. Dayanidhi Maran', 'Discover the work done by Dayanidhi Maran as Member of Parliament for Chennai Central .'); ?>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Fjalla+One&family=Instrument+Sans:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    :root {
      --navy: #0d1b2a;
      --navy-light: #162233;
      --navy-mid: #1d2e42;
      --gold: #C9902B;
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
    .hero {
      position: relative;
      min-height: 100vh;
      background-color: #cccccc;
      display: flex; align-items: center; justify-content: center;
      overflow: hidden;
    }
    .hero-checker {
      position: absolute; inset: 0;
      background-image:
        linear-gradient(45deg, #ffffff 25%, transparent 25%),
        linear-gradient(-45deg, #ffffff 25%, transparent 25%),
        linear-gradient(45deg, transparent 75%, #ffffff 75%),
        linear-gradient(-45deg, transparent 75%, #ffffff 75%);
      background-size: 80px 80px;
      background-position: 0 0, 0 40px, 40px -40px, -40px 0px;
      z-index: 0;
    }
    .hero-overlay {
      position: absolute; inset: 0;
      background: rgba(0, 0, 0, 0.4); /* Shadow effect over the background */
      z-index: 1;
    }
    .hero-content {
      position: relative; z-index: 2;
      padding: 0 20px;
      max-width: 1000px;
      width: 100%;
      display: flex;
      flex-direction: column;
      align-items: center;
      text-align: center;
    }
    .hero-eyebrow {
      display: flex; align-items: center; justify-content: center; gap: 12px;
      font-size: 12px; letter-spacing: 0.18em; text-transform: uppercase;
      color: var(--gold); font-weight: 600; margin-bottom: 24px;
    }
    .hero-eyebrow .dot { width: 6px; height: 6px; border-radius: 50%; background: var(--gold-gradient); flex-shrink: 0; }
    .hero-eyebrow .sep { width: 1px; height: 14px; background: rgba(255,255,255,0.2); }
    .hero h1 { font-family: var(--font-display); font-size: clamp(40px, 6vw, 68px); font-weight: 700; color: var(--white); line-height: 1.1; margin-bottom: 20px; letter-spacing: 1px; }
    .hero h1 span {
      background: var(--gold-gradient);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      font-style: normal; display: block;
      text-transform: uppercase;
    }
    .hero-sub { font-size: 15px; color: rgba(255,255,255,0.7); max-width: 580px; margin: 0 auto 40px; line-height: 1.7; }
    .hero-stats { 
      display: flex; 
      justify-content: center; 
      align-items: center; 
      gap: 36px; 
      flex-wrap: nowrap; 
      white-space: nowrap; 
      width: 100%;
    }
    .hero-stat { text-align: center; }
    .hero-stat .val {
      font-family: var(--font-display);
      font-size: 28px;
      font-weight: 700;
      background: var(--gold-gradient);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      line-height: 1;
      margin-bottom: 6px;
    }
    .hero-stat .lbl { font-size: 11px; color: rgba(255,255,255,0.6); letter-spacing: 0.06em; text-transform: uppercase; }
    .hero-stat-divider { width: 1px; height: 40px; background: rgba(255,255,255,0.15); align-self: center; margin: 0; }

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
    background: var(--gold-gradient);
    opacity: 0;
    transition: opacity 0.2s;
  }
  .period-tab:hover {
    background: var(--gold-gradient);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    color: transparent;
  }
  .period-tab.active {
    background: var(--gold-gradient);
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
  }
  .map-hero-section {
    text-align: center;
    padding: 48px 24px 32px;
  }
  .hero-label {
    font-size: 12px;
    font-weight: 600;
    letter-spacing: 1.32px;
    background: var(--gold-gradient);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    text-transform: uppercase;
    margin-bottom: 16px;
    display: inline-block;
  }
  .map-hero-section h1 {
    font-family: var(--font-display);
    font-size: 25px;
    font-weight: 400;
    line-height: 1.1;
    letter-spacing: -0.4px;
    margin-bottom: 12px;
    color: #000000;
    text-transform: uppercase;
  }
  .map-hero-section p {
    font-size: 14px;
    color: rgba(109,109,109,0.6);
    line-height: 1.7;
    margin: 0 auto 16px;
  }
  .hero-rule {
    width: 37px;
    height: 1px;
    background: #C9902B;
    margin: 0 auto;
  }

  .map-main-wrap {
    max-width: 1280px;
    margin: 0 auto;
    padding: 0 80px 80px;
    display: flex;
    gap: 40px;
    align-items: flex-start;
    position: relative;
  }

  .map-card {
    padding: 24px;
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
    max-width: 800px;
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
    height: 100%;
    max-width: 739px;
    max-height: 500px;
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
    background: #C9902B;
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
    color: #C9902B;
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
    align-items: flex-start;
    justify-content: center;
    padding: 100px 20px 40px;
    opacity: 0;
    pointer-events: none;
    transition: opacity 0.25s;
    overflow-y: auto;
  }
  .modal-overlay.open { opacity: 1; pointer-events: all; }
  .modal {
    background: #FFFFFF;
    border-radius: 16px;
    max-width: 520px !important;
    width: 90% !important;
    max-height: none;
    transform: translateY(24px) scale(0.97);
    transition: transform 0.3s cubic-bezier(.34,1.4,.64,1);
    box-shadow: 0 32px 80px rgba(0,0,0,0.22);
    position: relative;
    margin: 0 auto !important;
  }
  .modal-overlay.open .modal { transform: translateY(0) scale(1); }

  .modal-hero-emoji {
    width: 100%;
    height: 240px;
    border-radius: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 48px;
    background: #FCFBF8;
    overflow: hidden;
  }
  .modal-img-wrap { position: relative; }
  .modal-close {
    position: absolute;
    top: 16px; right: 16px;
    width: 32px; height: 32px;
    border-radius: 50%;
    background: #fff;
    border: none;
    cursor: pointer;
    font-size: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #000;
    z-index: 5;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    transition: transform 0.2s;
  }
  .modal-close:hover { transform: scale(1.1); }

  .modal-body { padding: 32px 40px 40px; }
  .modal-cat {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-size: 11px;
    font-weight: 600;
    letter-spacing: 0.05em;
    margin-bottom: 16px;
    padding: 6px 14px;
    border-radius: 999px;
    text-transform: uppercase;
  }
  .modal-cat-dot { width: 6px; height: 6px; border-radius: 50%; }
  .modal-title {
    font-family: var(--font-display);
    font-size: 28px;
    font-weight: 700;
    line-height: 1.2;
    margin-bottom: 12px;
    color: #0D1B2A;
  }
  .modal-desc {
    font-size: 15px;
    color: #6D6D6D;
    line-height: 1.6;
    margin-bottom: 32px;
    font-weight: 400;
  }
  .modal-stats {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 24px 0;
    border-top: 1px solid rgba(0,0,0,0.05);
    border-bottom: 1px solid rgba(0,0,0,0.05);
    margin-bottom: 32px;
  }
  .modal-stat { 
    flex: 1; 
    text-align: center;
    position: relative;
  }
  .modal-stat:not(:last-child)::after {
    content: '';
    position: absolute;
    right: 0;
    top: 10%;
    height: 80%;
    width: 1px;
    background: rgba(0,0,0,0.08);
  }
  .stat-val {
    font-family: var(--font-display);
    font-size: 20px;
    font-weight: 700;
    color: #C9902B;
    display: block;
    margin-bottom: 4px;
  }
  .stat-label { 
    font-size: 11px; 
    color: #999; 
    text-transform: uppercase;
    letter-spacing: 0.05em; 
    display: block; 
  }
  .modal-actions { 
    display: flex; 
    align-items: center;
    justify-content: space-between;
    gap: 20px; 
  }
  .btn-share-map {
    background: none;
    border: none;
    color: #666;
    font-size: 14px;
    display: flex;
    align-items: center;
    gap: 8px;
    cursor: pointer;
    padding: 0;
    font-weight: 500;
    transition: color 0.2s;
  }
  .btn-share-map:hover { color: #C9902B; }
  .btn-view-map {
    flex: 1;
    padding: 16px 32px;
    border-radius: 8px;
    border: none;
    background: #C9902B;
    color: #fff;
    font-family: var(--font-body);
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    transition: background 0.2s, transform 0.2s;
    box-shadow: 0 4px 14px rgba(201,144,43,0.3);
  }
  .btn-view-map:hover { 
    background: #b07e26;
    transform: translateY(-1px);
  }

  @keyframes fadeUpMap {
    from { opacity: 0; transform: translateY(12px); }
    to { opacity: 1; transform: translateY(0); }
  }

  @media (min-width: 1025px) {
    .map-hero-section { padding: 40px 24px 24px; }
    .map-main-wrap { 
      max-height: 85vh;
      overflow: hidden;
      padding-bottom: 40px;
    }
    .map-card, .right-panel {
      height: 100%;
      max-height: 700px;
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
    .map-tabs-nav { padding: 0 20px; top: 0; }
    .map-main-wrap { padding: 0 20px 60px; flex-direction: column; }
    .right-panel, .right-panel.visible { width: 100%; min-width: 0; position: static; box-sizing: border-box; }
    .right-panel:not(.visible) { display: none; }
    .right-panel.visible { display: flex; }
  }

  .btn-view-map:hover { opacity: 0.9; }

    /* ── DARK STATS BAND ── */
    .stats-band {
      background: #0D1B2A;
      padding: 100px 32px;
    }
    .stats-header { text-align: center; margin-bottom: 5rem; }
    .stats-header .section-eyebrow {
      background: var(--gold-gradient);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      font-size: 12px;
      letter-spacing: 1.32141px;
      margin-bottom: 1rem;
      text-transform: uppercase;
      font-weight: 600;
      display: inline-block;
    }
    .stats-header h2 { color: #FFFFFF; font-family: var(--font-display); font-size: 48px; font-weight: 700; line-height: 66px; letter-spacing: -0.542118px; }
    
    .stats-grid {
      max-width: 1200px; margin: 0 auto;
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      row-gap: 80px;
    }
    .stat-card { 
      text-align: center; 
      padding: 0 1.5rem;
      position: relative;
      background: transparent !important;
      border: none !important;
      box-shadow: none !important;
      border-radius: 0 !important;
    }
    .stat-card:not(:nth-child(4n))::after {
      content: '';
      position: absolute;
      right: 0;
      top: 10%;
      height: 80%;
      width: 1.39676px;
      background: rgba(201, 144, 43, 0.2);
    }
    .stat-card .val { 
      font-family: var(--font-display); 
      font-size: 48px; 
      font-weight: 700; 
      background: var(--gold-gradient);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      line-height: 1; 
      margin-bottom: 16px; 
    }
    .stat-card .label { 
      font-size: 18px; 
      color: #FFFFFF; 
      font-weight: 600; 
      margin-bottom: 12px; 
      letter-spacing: 0.01em;
      line-height: 1.2;
    }
    .stat-card .sub { 
      font-size: 13px; 
      color: rgba(255, 255, 255, 0.4); 
      font-weight: 400;
      letter-spacing: 0.02em;
      text-transform: capitalize;
    }

    @media (max-width: 1024px) {
      .stats-grid { grid-template-columns: repeat(2, 1fr); }
      .stat-card:nth-child(2n)::after { display: none; }
      .stats-header h2 { font-size: 36px; line-height: 48px; }
    }
    @media (max-width: 640px) {
      .stats-grid { grid-template-columns: repeat(2, 1fr); gap: 16px; }
      .stat-card:nth-child(odd)::after { display: block; }
      .stat-card:nth-child(even)::after { display: none; }
      .stat-card .val { font-size: clamp(20px, 6vw, 32px); margin-bottom: 8px; }
      .stat-card .label { font-size: clamp(9px, 2.7vw, 13px); margin-bottom: 6px; white-space: nowrap; letter-spacing: -0.2px; }
      .stat-card .sub { font-size: clamp(8px, 2vw, 10px); white-space: nowrap; letter-spacing: -0.1px; }
      .stats-header h2 { font-size: 22px !important; white-space: nowrap; letter-spacing: -0.5px; text-align: center; margin-left: auto; margin-right: auto; }
    }

    /* ── LOK SABHA CONTENT ── */
    .ls-content {
      background: var(--white);
      padding: 64px 32px;
    }
    .ls-content-inner { max-width: 1120px; margin: 0 auto; }


    /* ── PROJECT GRID ── */
    .projects-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; margin-bottom: 32px; }
    .project-card {
      overflow: hidden;
      cursor: pointer;
      background: #FCFBF8;
      border-radius: 12px;
      box-shadow: 0 4px 16px rgba(0,0,0,0.03);
      transition: transform var(--transition), box-shadow var(--transition);
      display: flex;
      flex-direction: column;
    }
    .project-card:hover { transform: translateY(-4px); box-shadow: 0 8px 24px rgba(0,0,0,0.06); }
    .project-img {
      width: 100%; aspect-ratio: 16/9;
      background: repeating-conic-gradient(#e0dbd0 0% 25%, #d0cab8 0% 50%) 0 0 / 20px 20px;
      position: relative;
    }
    .project-img-overlay { position: absolute; inset: 0; background: rgba(13,27,42,0.04); }
    .project-body { padding: 24px; display: flex; flex-direction: column; flex-grow: 1; }
    .project-cat {
      font-family: var(--font-body);
      font-size: 11px;
      letter-spacing: 0.1em;
      text-transform: uppercase;
      font-weight: 700;
      margin-bottom: 12px;
      background: var(--gold-gradient);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }
    .project-name { font-family: var(--font-display); font-size: 18px; font-weight: 400; color: #000; margin-bottom: 12px; line-height: 1.3; }
    .project-desc { font-size: 14px; color: #A0A0A0; line-height: 1.6; margin-bottom: 0; flex-grow: 1; }
    .project-footer { display: flex; justify-content: space-between; align-items: center; font-size: 13px; border-top: 1px solid #EEEEEE; padding-top: 16px; margin-top: 20px; }
    .project-cost {
      font-weight: 700;
      letter-spacing: 0.04em;
      background: var(--gold-gradient);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }
    .project-year { color: #A0A0A0; }

    .load-more-wrap { text-align: center; margin-top: 8px; }
    .btn-load {
      background: none; border: none; padding: 11px 32px; font-size: 13.5px; font-weight: 700;
      font-family: var(--font-body); cursor: pointer; letter-spacing: 0.04em;
      transition: transform 0.2s cubic-bezier(0.34, 1.56, 0.64, 1);
      background: var(--gold-gradient); -webkit-background-clip: text; -webkit-text-fill-color: transparent;
      display: inline-block;
    }
    .btn-load:hover { transform: translateY(-3px) scale(1.05); }

    /* ── INVESTMENT BY SECTOR ── */
    .investment-section {
      background: var(--white);
      padding: 64px 32px;
    }
    .investment-inner { max-width: 1120px; margin: 0 auto; }
    .investment-header { margin-bottom: 40px; }
    .investment-header .section-eyebrow {
      text-align: left;
      text-transform: uppercase;
      font-size: 11px;
      letter-spacing: 0.1em;
      font-weight: 700;
      background: var(--gold-gradient);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      display: inline-block;
      margin-bottom: 16px;
    }
    .investment-header h2 {
      font-family: var(--font-display);
      font-size: clamp(10px, 1vw, 12px);
      font-weight: 200;
      color: #0d1b2a;
      text-transform: uppercase;
      letter-spacing: 0px;
      margin-bottom: 12px;
    }
    .investment-header p {
      font-size: 14px;
      color: rgba(109,109,109,0.6);
      line-height: 1.7;
    }

    .sector-bars { display: flex; flex-direction: column; gap: 28px; }
    .sector-row { display: grid; grid-template-columns: 200px 1fr auto; align-items: center; gap: 24px; }
    .sector-info h4 { font-size: 14px; font-weight: 600; color: var(--navy); margin-bottom: 2px; }
    .sector-info p { font-size: 12px; color: var(--text-light); }
    .sector-bar-wrap { height: 8px; background: var(--cream-dark); border-radius: 4px; overflow: hidden; }
    .sector-bar { height: 100%; border-radius: 4px; width: 0; transition: width 1.2s cubic-bezier(0.4,0,0.2,1); }
    .sector-amount { font-family: var(--font-display); font-size: 16px; font-weight: 600; color: var(--text-dark); white-space: nowrap; min-width: 90px; text-align: right; }
    .sector-divider { height: 1px; background: #E5E3DE; }

    /* ── CTA BAND ── */
    .cta-band {
      background: var(--white);
      padding: 80px 32px;
      text-align: center;
      border-top: none;
    }
    .cta-band h2 {
      font-family: var(--font-display);
      font-size: clamp(10px, 1vw, 12px);
      font-weight: 200;
      color: #0d1b2a;
      text-transform: uppercase;
      letter-spacing: 0px;
      margin-bottom: 14px;
    }
    .cta-band p { font-size: 15px; color: var(--text-mid); margin-bottom: 28px; max-width: 500px; margin-left: auto; margin-right: auto; }
    .btn-report { background: var(--gold); color: var(--white); border: none; border-radius: 4px; padding: 14px 32px; font-size: 14px; font-weight: 600; font-family: var(--font-body); cursor: pointer; letter-spacing: 0.04em; transition: background var(--transition), transform 0.15s ease; }
    .btn-report:hover { transform: translateY(-1px); }

    /* ── FOOTER ── */
    /* ── ANIMATIONS ── */
    @keyframes fadeUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
    .fade-up { opacity: 0; }
    .fade-up.visible { animation: fadeUp 0.6s ease forwards; }
    .delay-1 { animation-delay: 0.1s; }
    .delay-2 { animation-delay: 0.22s; }
    .delay-3 { animation-delay: 0.34s; }
    .delay-4 { animation-delay: 0.46s; }

    /* ── RESPONSIVE ── */
    @media (max-width: 960px) {
      nav { height: 70px; }
      .nav-links, .nav-right { display: none; }
      .nav-hamburger { display: flex; }
      .hero-content { padding: 0 24px 48px; }
      .hero-stats { gap: 20px; }
      .stats-grid { grid-template-columns: repeat(2, 1fr); gap: 24px; }
      .stat-divider { display: none; }
      .ls-header { flex-direction: column; }
      .projects-grid { grid-template-columns: repeat(2, 1fr); }
      .sector-row { grid-template-columns: 1fr; gap: 8px; }
      .sector-amount { text-align: left; }
      .footer-inner { grid-template-columns: 1fr 1fr; gap: 28px; padding: 0 20px 40px; }
      .footer-bottom { padding: 16px 20px; }
      .tabs-wrapper { display: none; }
      .map-tabs-mobile { display: block; }
      .map-tabs-nav { padding: 0; }
      .investment-header { text-align: center; }
      .investment-header .section-eyebrow { text-align: center; }
    }
    @media (max-width: 600px) {
      .projects-grid { grid-template-columns: 1fr; }
      .footer-inner { grid-template-columns: 1fr; }
      .ls-header-right { min-width: unset; }
      .map-hero-section h1 { font-size: clamp(20px, 6vw, 26px) !important; letter-spacing: -0.2px; text-align: center; margin-left: auto; margin-right: auto; margin-bottom: 12px; }
    }
  </style>
</head>
<body>
<?php seo_render_gtm_noscript(); ?>
<?php seo_render_fb_pixel_noscript(); ?>

<?php $activePage = 'work'; require __DIR__ . '/includes/partials/header.php'; ?>

<!-- HERO -->
<section class="hero" id="hero-record">
  <div class="hero-checker"></div>
  <div class="hero-overlay"></div>
  <div class="hero-content fade-up">
    <div class="hero-eyebrow">
      <span class="dot"></span>
      Chennai Central  &nbsp;&nbsp; LIVE RECORD
    </div>
    <h1>Two Decades of Work.<span>ONE CONSTITUENCY.</span></h1>
    <p class="hero-sub">Every project, every rupee, every intervention - from the 14th Lok Sabha to the 18th.</p>
    <div class="hero-stats">
      <div class="hero-stat"><div class="val">20+</div><div class="lbl">Years of Service</div></div>
      <div class="hero-stat-divider"></div>
      <div class="hero-stat"><div class="val">₹2400 Cr+</div><div class="lbl">Infrastructure Investment</div></div>
      <div class="hero-stat-divider"></div>
      <div class="hero-stat"><div class="val">300+</div><div class="lbl">Projects Delivered</div></div>
      <div class="hero-stat-divider"></div>
      <div class="hero-stat"><div class="val">2x</div><div class="lbl">Union Minister</div></div>
    </div>
  </div>
</section>

<?php if (cms_setting_get('enable_map', '0') === '1'): /* ══ MAP SECTION TOGGLEABLE ══ */ ?>
<!-- PERIOD TABS NAV -->
<nav class="map-tabs-nav">
  <div class="tabs-wrapper">
    <button class="period-tab active" data-period="2024-present">2024 - Present</button>
    <button class="period-tab" data-period="2019-2024">2019 - 2024</button>
    <button class="period-tab" data-period="2014-2019">2014 - 2019</button>
    <button class="period-tab" data-period="1999-2014">1999 - 2014</button>
  </div>
  <!-- Mobile Period Dropdown -->
  <div class="map-tabs-mobile">
    <select id="periodSelectMobile">
      <option value="2024-present">2024 - Present</option>
      <option value="2019-2024">2019 - 2024</option>
      <option value="2014-2019">2014 - 2019</option>
      <option value="1999-2014">1999 - 2014</option>
    </select>
  </div>
</nav>

<div style="background-color: #ffffff;">
<!-- MAP HERO -->
<div class="map-hero-section">
  <div class="hero-label">CONSTITUENCY MAP</div>
  <h1 style="color: #000000; font-family: var(--font-display);">Chennai Central  - Ward by Ward</h1>
  <p>Click any ward to explore completed projects, ongoing works, and investment figures.<br>Use the filters to focus by category.</p>
  <div class="hero-rule"></div>
</div>

<!-- MAIN MAP AREA -->
<div class="map-main-wrap">

  <!-- MAP -->
  <div class="map-card">
    <div id="map-container">
      <svg id="mainMap" viewBox="-5 -5 749 576" xmlns="http://www.w3.org/2000/svg" style="overflow:visible">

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
<?php endif; /* ══ END MAP SECTION TOGGLEABLE ══ */ ?>

<!-- DARK STATS BAND -->
<section class="stats-band">
  <div class="stats-header">
    <p class="section-eyebrow">CONSTITUENCY MAP</p>
    <h2>Chennai Central  - Ward by Ward</h2>
  </div>
  <div class="stats-grid fade-up delay-2">

    <div class="stat-card">
      <div class="val">₹2400 Cr</div>
      <div class="label">Infrastructure Investment</div>
      <div class="sub">Infrastructure Investment</div>
    </div>
    <div class="stat-card">
      <div class="val">38+</div>
      <div class="label">Projects Delivered</div>
      <div class="sub">Projects Delivered</div>
    </div>

    <div class="stat-card">
      <div class="val">24+</div>
      <div class="label">Health Facilities</div>
      <div class="sub">Health Facilities</div>
    </div>
    <div class="stat-card">
      <div class="val">214</div>
      <div class="label">Parliament Questions</div>
      <div class="sub">Parliament Questions</div>
    </div>

  </div>
</section>

<!-- LOK SABHA CONTENT SECTION -->
<section class="ls-content">
  <div class="ls-content-inner">

    <?php if (!empty($projectsJs)): ?>
    <p class="section-eyebrow fade-up" style="margin-bottom:24px; text-transform:uppercase; font-size:11px; letter-spacing:0.1em; font-weight:700; background:var(--gold-gradient); -webkit-background-clip:text; -webkit-text-fill-color:transparent; display:inline-block;">Featured Projects</p>
    <div class="projects-grid" data-grid="projectsGrid">
      <!-- Projects rendered by JS -->
    </div>
    <div class="load-more-wrap fade-up"><button class="btn-load" data-btn="loadMoreBtn">Load More</button></div>
    <?php endif; ?>

  </div>
</section>

<!-- INVESTMENT BY SECTOR -->
<section class="investment-section">
  <div class="investment-inner">
    <div class="investment-header">
      <p class="section-eyebrow">Where the Work Went</p>
      <h2>Investment by Sector</h2>
      <p>Across all five terms, how Chennai Central 's development budget was deployed.</p>
    </div>
    <div class="sector-bars" id="sectorBars">
      <!-- Rendered by JS -->
    </div>
  </div>
</section>



<?php require __DIR__ . '/includes/partials/footer.php'; ?>

<script>
  // ── DATA ──
  const projects = <?= json_encode($projectsJs, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS) ?>;

  const sectors = [
    { name: "Roads & Connectivity", sub: "Widening, flyovers, footpaths", color: "#c9922b", pct: 62, amount: "₹ 780 Cr" },
    { name: "Water & Sanitation",   sub: "Stormwater, pipelines, flood work", color: "#3b82f6", pct: 43, amount: "₹ 540 Cr" },
    { name: "Health Infrastructure",sub: "Hospitals, PHCs, equipment",  color: "#c2620a", pct: 30, amount: "₹ 380 Cr" },
    { name: "Education",            sub: "Schools, Colleges, Labs",      color: "#8b5cf6", pct: 10, amount: "₹ 120 Cr" },
    { name: "Sports & Recreation",  sub: "Stadium, court, parks",        color: "#22c55e", pct: 27, amount: "₹ 345 Cr" },
    { name: "Digital & Connectivity",sub: "Wi-Fi, surveillance, smart infra", color: "#2563eb", pct: 5.5, amount: "₹ 70 Cr" },
  ];

  // ── RENDER PROJECTS ──
  let shown = 6;
  function renderGridProjects() {
    document.querySelectorAll('.projects-grid[data-grid="projectsGrid"]').forEach(grid => {
      grid.innerHTML = '';
      projects.slice(0, shown).forEach(p => {
        grid.innerHTML += `
          <a href="project-detail.php?id=${p.id}" class="project-card fade-up visible" style="text-decoration:none;color:inherit;">
            <div class="project-img" style="${p.img ? `background-image:url('${p.img}');background-size:cover;background-position:center;` : ''}"><div class="project-img-overlay"></div></div>
            <div class="project-body">
              <p class="project-cat">${p.cat}</p>
              <h5 class="project-name">${p.name}</h5>
              <p class="project-desc">${p.desc}</p>
              <div class="project-footer">
                <span class="project-cost">${p.cost}</span>
                <span class="project-year">${p.year}</span>
              </div>
            </div>
          </a>`;
      });
    });
    document.querySelectorAll('.btn-load[data-btn="loadMoreBtn"]').forEach(btn => {
      btn.style.display = shown >= projects.length ? 'none' : 'inline-block';
    });
  }
  renderGridProjects();

  document.querySelectorAll('.btn-load[data-btn="loadMoreBtn"]').forEach(btn => {
    btn.addEventListener('click', () => {
      shown += 3;
      renderGridProjects();
    });
  });



  // ── RENDER SECTORS ──
  function renderSectors() {
    const wrap = document.getElementById('sectorBars');
    wrap.innerHTML = '';
    sectors.forEach((s, i) => {
      if (i > 0) wrap.innerHTML += `<div class="sector-divider"></div>`;
      wrap.innerHTML += `
        <div class="sector-row fade-up" style="animation-delay:${i * 0.1}s">
          <div class="sector-info"><h4>${s.name}</h4><p>${s.sub}</p></div>
          <div class="sector-bar-wrap">
            <div class="sector-bar" data-pct="${s.pct}" style="background:${s.color}"></div>
          </div>
          <div class="sector-amount">${s.amount}</div>
        </div>`;
    });
  }
  renderSectors();

  // ── SCROLL OBSERVER (fade-up + bar animation) ──
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(e => {
      if (!e.isIntersecting) return;
      e.target.classList.add('visible');
      // Animate sector bars when they come into view
      e.target.querySelectorAll && e.target.querySelectorAll('.sector-bar').forEach(bar => {
        bar.style.width = bar.dataset.pct + '%';
      });
      observer.unobserve(e.target);
    });
  }, { threshold: 0.15 });

  document.querySelectorAll('.fade-up').forEach(el => observer.observe(el));

  // Also observe sector rows after render
  setTimeout(() => {
    document.querySelectorAll('.sector-row').forEach(el => observer.observe(el));
  }, 100);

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
    if (!periodData || !periodData[id]) return;
    const d = periodData[id];
    const f = filt === "all" ? d.projects : d.projects.filter(p => p.cat === filt);

    document.getElementById("constName").textContent = d.name;
    document.getElementById("constRegion").textContent = d.region;
    document.getElementById("constCount").textContent = f.length + " Project" + (f.length !== 1 ? "s" : "");

    const list = document.getElementById("projectList");
    list.innerHTML = "";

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
    const ben = document.getElementById("modalBen");
    if (ben) ben.textContent = p.ben;
    
    const btnViewDetails = document.getElementById("btnViewDetails");
    if (btnViewDetails) {
      btnViewDetails.onclick = () => {
        window.location.href = `project-detail.php?id=${p.id}`;
      };
    }

    const btnShareMap = document.getElementById("btnShareMap");
    if (btnShareMap) {
      btnShareMap.dataset.id = p.id;
    }
    
    const overlay = document.getElementById("modalOverlay");
    if (overlay) overlay.classList.add("open");
  }

  // Map path clicks & hover stroke fix
  document.querySelectorAll(".cpath").forEach(p => {
    p.addEventListener("click", () => selectC(p.dataset.id));
    p.addEventListener("mouseenter", function() {
      const clone = this.cloneNode(true);
      clone.classList.add("hover-clone");
      clone.style.pointerEvents = "none";
      clone.style.fill = "none";
      clone.style.stroke = "#C9902B";
      clone.style.strokeWidth = "1.5px";
      this.parentNode.appendChild(clone);
    });
    p.addEventListener("mouseleave", function() {
      const clones = this.parentNode.querySelectorAll(".hover-clone");
      clones.forEach(c => c.remove());
    });
  });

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
    btnShareMap.addEventListener("click", async () => {
      const projId = btnShareMap.dataset.id || '';
      const shareUrl = window.location.origin + '<?= h(site_url('project-detail.php')) ?>?id=' + projId;
      const title = document.getElementById("modalTitle") ? document.getElementById("modalTitle").textContent : "Project";
      const shareData = {
        title: title,
        url: shareUrl
      };
      
      const img = document.getElementById("modalBanner");
      if (img && img.src && img.style.display !== 'none' && !img.src.startsWith('data:')) {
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
          console.warn('Failed to attach project thumbnail for sharing:', e);
        }
      }

      if (navigator.share) {
        try {
          await navigator.share(shareData);
        } catch (err) {
          // User cancelled or error, do nothing
        }
      } else {
        navigator.clipboard.writeText(shareUrl).catch(()=>{});
        const orig = btnShareMap.innerHTML;
        btnShareMap.textContent = "✓ Copied!";
        setTimeout(() => btnShareMap.innerHTML = orig, 2000);
      }
    });
  }

</script>
</body>
</html>

