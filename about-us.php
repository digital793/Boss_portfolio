<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/bootstrap.php';
$abNews = cms_list('in_the_news', 24);
$abRecognized = cms_list('recognized_work', 24);
$abSports = cms_list('sports_wing', 12);
$abBeyond = cms_list('beyond_parliament', 24);
$abVoices = cms_list('voices_trust', 24);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>About – Thiru. Dayanidhi Maran</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Fjalla+One&family=Instrument+Sans:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    :root {
      --navy: #0d1b2a;
      --navy-light: #162233;
      --gold: #c9922b;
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

    /* ── HERO / INTRO ── */
    .about-hero {
      background: var(--cream);
      padding: 142px 0 0;
      border-bottom: 1px solid var(--border);
    }
    /* ── ABOUT HERO ── */
    .about-hero {
      background: var(--white);
      padding: 78px 0 0; /* Space for fixed nav */
      overflow: hidden;
    }
    .about-hero-inner {
      display: flex;
      flex-direction: column;
      align-items: center;
      width: 100%;
    }
    .about-photo-col {
      width: 100%;
      background: radial-gradient(circle at center, #f5f5f5 0%, #ffffff 100%);
      position: relative;
      padding: 40px 0;
      display: flex;
      justify-content: center;
      background-image: radial-gradient(#d1d1d1 1px, transparent 1px);
      background-size: 24px 24px;
    }
    .about-photo-wrap {
      width: 85%;
      max-width: 400px;
      position: relative;
      z-index: 2;
    }
    .about-photo-wrap img {
      width: 100%;
      height: auto;
      display: block;
    }
    .signature-wrap {
      position: absolute;
      bottom: 60px;
      right: 15%;
      width: 160px;
      z-index: 3;
      pointer-events: none;
    }
    .signature-svg { width: 100%; height: auto; }

    .about-info-col {
      width: 100%;
      padding: 48px 24px;
      background: var(--white);
      text-align: left;
    }
    .about-eyebrow {
      font-size: 11px;
      text-transform: uppercase;
      letter-spacing: 0.15em;
      color: var(--gold);
      font-weight: 600;
      margin-bottom: 16px;
    }
    .about-name {
      font-family: var(--font-display);
      font-size: 32px;
      font-weight: 700;
      color: var(--navy);
      margin-bottom: 24px;
      line-height: 1.2;
    }
    .about-bio {
      font-size: 15px;
      line-height: 1.7;
      color: var(--text-mid);
      margin-bottom: 20px;
    }
    .about-stats {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 12px;
      margin-top: 40px;
      padding-top: 32px;
      border-top: 1px solid var(--border);
    }
    .about-stat { text-align: center; }
    .about-stat .val {
      font-family: var(--font-display);
      font-size: 24px;
      font-weight: 700;
      color: var(--gold);
      margin-bottom: 4px;
    }
    .about-stat .lbl {
      font-size: 11px;
      color: var(--text-light);
      text-transform: capitalize;
    }

    @media (min-width: 961px) {
      .about-hero-inner {
        flex-direction: row;
        max-width: 1120px;
        margin: 0 auto;
        padding: 80px 0;
        gap: 80px;
        align-items: center;
      }
      .about-photo-col {
        width: 45%;
        background: none;
        padding: 0;
      }
      .about-info-col {
        width: 55%;
        padding: 0;
      }
      .about-photo-wrap { width: 100%; max-width: 420px; }
      .signature-wrap { bottom: 20px; right: 0; }
    }

    /* ── OATH SECTION ── */
    .oath-section {
      background: var(--white);
      padding: 72px 48px;
      text-align: center;
    }
    .oath-eyebrow { font-size: 11px; letter-spacing: 0.15em; text-transform: uppercase; color: var(--gold); font-weight: 600; margin-bottom: 6px; }
    .oath-label { font-family: var(--font-display); font-size: 18px; font-weight: 600; color: var(--navy); margin-bottom: 28px; }
    .oath-quote {
      font-family: var(--font-display); font-style: italic;
      font-size: clamp(22px, 3vw, 32px); font-weight: 600;
      color: var(--gold); line-height: 1.35;
      max-width: 680px; margin: 0 auto 16px;
    }
    .oath-attr { font-size: 14px; color: var(--text-mid); margin-bottom: 6px; }
    .oath-sub { font-size: 13px; color: var(--text-light); }
    .oath-divider { width: 40px; height: 3px; background: var(--gold); border-radius: 2px; margin: 24px auto; }

    /* ── TIMELINE ── */
    .timeline-section {
      background: var(--cream);
      padding: 72px 0;
    }
    .timeline-inner { max-width: 1120px; margin: 0 auto; padding: 0 48px; }
    .section-eyebrow { font-size: 11px; letter-spacing: 0.15em; text-transform: uppercase; color: var(--gold); font-weight: 600; margin-bottom: 10px; }
    .section-title { font-family: var(--font-display); font-size: clamp(24px, 3vw, 34px); font-weight: 700; color: var(--navy); margin-bottom: 48px; }

    .timeline { display: grid; grid-template-columns: 1fr 40px 1fr; gap: 0; position: relative; }
    .timeline-line { grid-column: 2; display: flex; flex-direction: column; align-items: center; }
    .timeline-line::before { content: ''; display: block; width: 2px; flex: 1; background: linear-gradient(to bottom, transparent, var(--border) 10%, var(--border) 90%, transparent); }
    .timeline-left { display: flex; flex-direction: column; gap: 0; }
    .timeline-right { display: flex; flex-direction: column; gap: 0; }

    .tl-item {
      padding: 0 32px 48px;
      position: relative;
    }
    .tl-item.right { padding-left: 32px; padding-right: 0; }
    .tl-year { font-size: 12px; font-weight: 600; color: var(--gold); letter-spacing: 0.1em; margin-bottom: 6px; }
    .tl-title { font-family: var(--font-display); font-size: 17px; font-weight: 600; color: var(--navy); margin-bottom: 6px; }
    .tl-desc { font-size: 13.5px; color: var(--text-mid); line-height: 1.7; }
    .tl-dot {
      width: 12px; height: 12px; border-radius: 50%;
      background: var(--gold); border: 3px solid var(--cream);
      box-shadow: 0 0 0 2px var(--gold);
      flex-shrink: 0; margin-top: 4px;
    }
    .timeline-center-col { display: flex; flex-direction: column; align-items: center; }
    .tl-node { display: flex; align-items: flex-start; padding-top: 4px; }

    .timeline-wrapper { position: relative; }
    .timeline-line {
      position: absolute; left: 50%; top: 0; bottom: 0; width: 2px;
      background: linear-gradient(to bottom, transparent, var(--border) 8%, var(--border) 92%, transparent);
      transform: translateX(-50%); z-index: 0;
    }

    .timeline-row { display: grid; grid-template-columns: 1fr 40px 1fr; gap: 0; }
    .tl-col { min-width: 0; }
    .tl-left { padding: 0 32px 48px; text-align: right; }
    .tl-right { padding: 0 0 48px 32px; text-align: left; }
    .tl-center { display: flex; flex-direction: column; align-items: center; padding-top: 4px; }
    .tl-dot { width: 12px; height: 12px; border-radius: 50%; background: var(--gold); border: 3px solid var(--cream); box-shadow: 0 0 0 2px var(--gold); flex-shrink: 0; }
    .tl-year { font-size: 12px; font-weight: 600; color: var(--gold); letter-spacing: 0.1em; margin-bottom: 4px; }
    .tl-title { font-family: var(--font-display); font-size: 16px; font-weight: 600; color: var(--navy); margin-bottom: 5px; }
    .tl-desc { font-size: 13.5px; color: var(--text-mid); line-height: 1.65; }

    @media (max-width: 960px) {
      .timeline-line { left: 20px; transform: none; }
      .timeline-section { padding: 48px 24px; }
      .timeline-row { grid-template-columns: 40px 1fr; }
      .tl-left { display: none; }
      .tl-right { padding: 0 0 40px 12px; }
      .tl-center { align-items: flex-start; padding-left: 14px; }
    }

    /* ── EDUCATION ── */
    .education-section {
      background: var(--white);
      padding: 72px 48px;
      text-align: center;
      border-top: 1px solid var(--border);
    }
    .edu-sub { font-size: 14px; color: var(--text-mid); max-width: 480px; margin: 0 auto 40px; }
    .edu-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 0; max-width: 860px; margin: 0 auto; border: 1px solid var(--border); border-radius: 6px; overflow: hidden; }
    .edu-item { padding: 28px 32px; text-align: left; border-right: 1px solid var(--border); }
    .edu-item:last-child { border-right: none; }
    .edu-num { font-size: 11px; color: var(--text-light); font-weight: 600; letter-spacing: 0.1em; margin-bottom: 8px; }
    .edu-cat { font-size: 10px; text-transform: uppercase; letter-spacing: 0.14em; color: var(--gold); font-weight: 600; margin-bottom: 6px; }
    .edu-degree { font-family: var(--font-display); font-size: 15px; font-weight: 600; color: var(--navy); margin-bottom: 4px; }
    .edu-inst { font-size: 13px; color: var(--text-mid); }

    .edu-quote-wrap { margin: 48px auto 0; max-width: 640px; text-align: center; }
    .edu-quote-icon { font-size: 36px; color: var(--navy); line-height: 1; margin-bottom: 12px; font-family: Georgia; }
    .edu-quote { font-family: var(--font-display); font-size: clamp(16px, 2.5vw, 22px); font-weight: 600; color: var(--text-dark); line-height: 1.45; margin-bottom: 14px; }
    .edu-attr { font-size: 14px; color: var(--text-mid); }

    /* ── TRACK RECORD ── */
    .track-section {
      background: var(--cream);
      padding: 72px 48px;
    }
    .track-inner { max-width: 1120px; margin: 0 auto; }
    .track-header { text-align: center; margin-bottom: 32px; }
    .track-header .section-eyebrow { text-align: center; }
    .track-header h2 { font-family: var(--font-display); font-size: clamp(24px, 3vw, 34px); font-weight: 700; color: var(--navy); margin-bottom: 6px; }
    .track-header p { font-size: 14px; color: var(--text-mid); }
    .track-tabs { display: flex; gap: 10px; justify-content: center; margin-bottom: 40px; }
    .track-tabs-mobile { display: none; width: 100%; max-width: 300px; margin: 0 auto 32px; }
    .track-tabs-mobile select {
      width: 100%; height: 42px; background: #fff; border: 1px solid rgba(13,27,42,0.1); border-radius: 8px;
      color: var(--navy); padding: 0 12px; font-family: var(--font-body); font-size: 14px;
      outline: none; cursor: pointer; appearance: none;
      background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' fill='none' viewBox='0 0 12 8'%3E%3Cpath d='M1 1l5 5 5-5' stroke='%230D1B2A' stroke-width='2' stroke-linecap='round'/%3E%3C/svg%3E");
      background-repeat: no-repeat; background-position: right 14px center;
    }
    .track-tab { background: none; border: 1.5px solid var(--border); border-radius: 20px; padding: 8px 22px; font-size: 13px; font-family: var(--font-body); font-weight: 500; color: var(--text-mid); cursor: pointer; transition: all var(--transition); }
    .track-tab.active { background: var(--gold); border-color: var(--gold); color: var(--white); font-weight: 600; }
    .track-stats { display: grid; grid-template-columns: repeat(4, 1fr); gap: 0; border: 1px solid var(--border); border-radius: 8px; overflow: hidden; background: var(--white); margin-bottom: 28px; }
    .track-stat { padding: 32px 24px; text-align: center; border-right: 1px solid var(--border); }
    .track-stat:last-child { border-right: none; }
    .track-stat .val { font-family: var(--font-display); font-size: 40px; font-weight: 700; color: var(--navy); line-height: 1; margin-bottom: 6px; }
    .track-stat .lbl { font-size: 13px; color: var(--text-dark); font-weight: 500; margin-bottom: 3px; }
    .track-stat .sub { font-size: 11px; color: var(--text-light); }
    .track-cta { text-align: center; }
    .btn-metrics { background: var(--gold); color: var(--white); border: none; border-radius: 4px; padding: 12px 28px; font-size: 13.5px; font-weight: 600; font-family: var(--font-body); cursor: pointer; letter-spacing: 0.04em; transition: background var(--transition); }
    .btn-metrics:hover { background: var(--gold-light); }

    /* ── IN THE NEWS ── */
    .news-section {
      background: #FCFBF8;
      padding: 3rem 5%;
      border-top: 1px solid var(--border);
      min-height: 80vh;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }
    .news-inner { max-width: 1200px; margin: 0 auto; width: 100%; }
    .news-header { text-align: center; margin-bottom: 32px; }
    .news-header h2 { font-family: var(--font-display); font-size: clamp(24px, 3vw, 34px); font-weight: 700; color: var(--navy); margin-bottom: 6px; }
    .news-header p { font-size: 14px; color: var(--text-mid); }
    .news-carousel-wrap { position: relative; overflow: hidden; width: 100%; }
    .news-carousel { display: flex; gap: 20px; transition: transform 0.5s cubic-bezier(0.16, 1, 0.3, 1); }
    .news-card {
      flex: 0 0 calc(33.333% - 14px); min-width: 300px;
      padding: 1.5rem;
      display: flex; flex-direction: column;
    }
    .news-card:hover {
      transform: translateY(-5px);
      border-color: var(--gold);
      box-shadow: 0 10px 25px rgba(201,144,43,0.1);
    }
    .news-source {
      font-size: 0.8rem;
      font-weight: 600;
      color: var(--text-mid);
      margin-bottom: 1rem;
      display: block;
      padding-bottom: 0.75rem;
      border-bottom: 1px solid rgba(0,0,0,0.05);
    }
    .news-headline {
      font-family: var(--font-display);
      font-size: 1.25rem;
      font-weight: 700;
      color: var(--navy);
      line-height: 1.3;
      margin-bottom: 1rem;
      flex: 1;
    }
    .news-date {
      font-size: 0.75rem;
      color: var(--text-light);
      display: block;
      margin-bottom: 1.2rem;
    }
    .news-link {
      font-size: 0.85rem;
      color: var(--gold);
      text-decoration: none;
      font-weight: 700;
      display: inline-flex;
      align-items: center;
      gap: 6px;
      transition: gap 0.2s;
    }
    .news-link:hover { gap: 10px; text-decoration: none; }
    .carousel-nav { display: flex; justify-content: center; gap: 10px; margin-top: 2rem; position: relative; z-index: 10; }
    .carousel-btn {
      background: #fff;
      border: 1px solid var(--border);
      border-radius: 50%;
      width: 44px; height: 44px;
      display: flex; align-items: center; justify-content: center;
      cursor: pointer; font-size: 1.2rem;
      color: var(--navy);
      transition: all 0.2s;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      pointer-events: all;
    }
    .carousel-btn:hover { background: var(--navy); color: #fff; border-color: var(--navy); }
    .news-cta { text-align: center; margin-top: 2.5rem; }
    .news-cta .btn-metrics {
      display: inline-block;
      padding: 0.85rem 2rem;
      background: var(--gold);
      color: #fff;
      text-decoration: none;
      font-size: 0.9rem;
      font-weight: 700;
      border-radius: 6px;
      transition: all 0.2s;
      border: none;
      cursor: pointer;
      box-shadow: 0 4px 12px rgba(201,144,43,0.25);
    }
    .news-cta .btn-metrics:hover {
      background: var(--gold-dark);
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(201,144,43,0.4);
    }

    /* ── ACKNOWLEDGEMENTS ── */
    .ack-section { background: var(--cream); padding: 72px 48px; }
    .ack-inner { max-width: 1120px; margin: 0 auto; }
    .ack-header { text-align: center; margin-bottom: 36px; }
    .ack-header h2 { font-family: var(--font-display); font-size: clamp(24px, 3vw, 34px); font-weight: 700; color: var(--navy); margin-bottom: 6px; }
    .ack-header p { font-size: 14px; color: var(--text-mid); max-width: 480px; margin: 0 auto; }
    .ack-carousel-wrap { overflow: hidden; }
    .ack-carousel { display: flex; gap: 20px; transition: transform 0.4s ease; }
    .ack-card {
      flex: 0 0 calc(25% - 15px); min-width: 0;
      overflow: hidden;
      padding: 1.5rem;
    }
    .ack-issuer { font-size: 12px; color: var(--text-mid); font-weight: 500; margin-bottom: 6px; }
    .ack-award { font-family: var(--font-display); font-size: 15px; font-weight: 600; color: var(--navy); margin-bottom: 6px; }
    .ack-year { font-size: 11px; color: var(--gold); font-weight: 600; margin-bottom: 10px; letter-spacing: 0.08em; }
    .ack-img { width: 100%; aspect-ratio: 4/3; background: repeating-conic-gradient(#e0dbd0 0% 25%, #d0cab8 0% 50%) 0 0/20px 20px; }
    .ack-desc { font-size: 12.5px; color: var(--text-mid); padding: 12px 0 0; line-height: 1.6; }
    .ack-cta { text-align: center; margin-top: 28px; }

    /* ── MARAN QUOTE ── */
    .quote-band {
      background: var(--cream);
      padding: 0;
      position: relative; overflow: hidden;
    }
    .quote-band-inner {
      max-width: 1120px; margin: 0 auto;
      padding: 72px 48px;
      display: flex; align-items: center; gap: 24px;
    }
    .quote-mark { font-family: var(--font-display); font-size: 80px; color: var(--navy); line-height: 0.8; flex-shrink: 0; margin-top: -10px; opacity: 0.15; }
    .quote-text-wrap { }
    .quote-main { font-family: var(--font-display); font-size: clamp(18px, 2.5vw, 28px); font-weight: 600; color: var(--text-dark); line-height: 1.45; margin-bottom: 14px; }
    .quote-main em { font-style: italic; }
    .quote-attribution { font-size: 14px; color: var(--text-mid); }

    /* ── SPORTS WING ── */
    .sports-section { background: var(--navy); padding: 72px 48px; }
    .sports-inner { max-width: 1120px; margin: 0 auto; }
    .sports-header { text-align: center; margin-bottom: 36px; }
    .sports-header .section-eyebrow { color: rgba(201,146,43,0.9); }
    .sports-header h2 { font-family: var(--font-display); font-size: clamp(24px, 3vw, 32px); font-weight: 700; color: var(--white); margin-bottom: 8px; }
    .sports-header p { font-size: 14px; color: rgba(255,255,255,0.6); max-width: 480px; margin: 0 auto; }
    .sports-cards { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; margin-bottom: 28px; }
    .sports-card {
      border-radius: 12px; overflow: hidden; position: relative;
      aspect-ratio: 4/3;
      background: repeating-conic-gradient(#1d2e42 0% 25%, #162233 0% 50%) 0 0/20px 20px;
      cursor: pointer;
    }
    .sports-card-overlay { position: absolute; inset: 0; background: linear-gradient(to top, rgba(13,27,42,0.95) 0%, transparent 55%); }
    .sports-card-badge { position: absolute; top: 12px; left: 12px; background: rgba(201,146,43,0.9); color: var(--white); font-size: 10px; font-weight: 600; letter-spacing: 0.1em; padding: 3px 10px; border-radius: 12px; }
    .sports-card-content { position: absolute; bottom: 0; left: 0; right: 0; padding: 16px; }
    .sports-card-name { font-family: var(--font-display); font-size: 16px; font-weight: 600; color: var(--white); margin-bottom: 4px; }
    .sports-card-desc { font-size: 12px; color: rgba(255,255,255,0.65); line-height: 1.5; }
    .sports-mini-stats { display: flex; gap: 0; background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-radius: 6px; overflow: hidden; margin-bottom: 36px; }
    .sports-mini-stat { flex: 1; text-align: center; padding: 18px 12px; border-right: 1px solid rgba(255,255,255,0.1); }
    .sports-mini-stat:last-child { border-right: none; }
    .sports-mini-stat .val { font-family: var(--font-display); font-size: 22px; font-weight: 700; color: var(--gold); margin-bottom: 2px; }
    .sports-mini-stat .lbl { font-size: 11px; color: rgba(255,255,255,0.5); text-transform: uppercase; letter-spacing: 0.08em; }
    .facilities-header { text-align: center; margin-bottom: 24px; }
    .facilities-header h3 { font-family: var(--font-display); font-size: 22px; font-weight: 600; color: var(--white); margin-bottom: 4px; }
    .facilities-header p { font-size: 13px; color: rgba(255,255,255,0.5); }
    .facilities-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 0; border: 1px solid rgba(255,255,255,0.1); border-radius: 6px; overflow: hidden; }
    .facility-stat { padding: 24px; text-align: center; border-right: 1px solid rgba(255,255,255,0.1); }
    .facility-stat:last-child { border-right: none; }
    .facility-stat svg { width: 24px; height: 24px; fill: rgba(255,255,255,0.35); margin-bottom: 10px; }
    .facility-stat .val { font-family: var(--font-display); font-size: 28px; font-weight: 700; color: var(--white); line-height: 1; margin-bottom: 4px; }
    .facility-stat .lbl { font-size: 12px; color: rgba(255,255,255,0.5); }

    /* ── BEYOND PARLIAMENT ── */
    .beyond-section { background: var(--white); padding: 72px 48px; border-bottom: 1px solid var(--border); }
    .beyond-inner { max-width: 1120px; margin: 0 auto; }
    .beyond-header { text-align: center; margin-bottom: 36px; }
    .beyond-header h2 { font-family: var(--font-display); font-size: clamp(24px, 3vw, 34px); font-weight: 700; color: var(--navy); margin-bottom: 6px; }
    .beyond-header p { font-size: 14px; color: var(--text-mid); }
    .beyond-carousel-wrap { overflow: hidden; }
    .beyond-carousel { display: flex; gap: 20px; transition: transform 0.4s ease; }
    .beyond-card { flex: 0 0 calc(33.333% - 14px); min-width: 0; overflow: hidden; position: relative; cursor: pointer; padding: 1.5rem; }
    .beyond-img { width: 100%; aspect-ratio: 4/3; background: repeating-conic-gradient(#e0dbd0 0% 25%, #d0cab8 0% 50%) 0 0/20px 20px; position: relative; }
    .beyond-badge { position: absolute; top: 12px; right: 12px; background: rgba(13,27,42,0.75); color: var(--white); font-size: 10px; font-weight: 600; padding: 3px 10px; border-radius: 12px; }
    .beyond-card-body { padding: 14px 0 0; }
    .beyond-card-title { font-family: var(--font-display); font-size: 14.5px; font-weight: 600; color: var(--navy); margin-bottom: 4px; }
    .beyond-card-sub { font-size: 13px; color: var(--text-mid); }

    /* ── MURASOLI LEGACY ── */
    .legacy-section { background: var(--cream); padding: 72px 48px; }
    .legacy-inner { max-width: 1120px; margin: 0 auto; display: grid; grid-template-columns: 1fr 1fr; gap: 72px; align-items: flex-start; }
    .legacy-text .section-eyebrow { margin-bottom: 8px; }
    .legacy-text h2 { font-family: var(--font-display); font-size: clamp(24px, 3vw, 34px); font-weight: 700; color: var(--navy); margin-bottom: 8px; }
    .legacy-text .tagline { font-size: 14px; color: var(--text-mid); margin-bottom: 28px; }
    .legacy-text p { font-size: 14px; color: var(--text-mid); line-height: 1.8; margin-bottom: 14px; }
    .legacy-photo-col { }
    .legacy-photo-wrap { border-radius: 6px; overflow: hidden; aspect-ratio: 3/4; background: repeating-conic-gradient(#e0dbd0 0% 25%, #d0cab8 0% 50%) 0 0/20px 20px; position: relative; }
    .legacy-photo-overlay { position: absolute; bottom: 0; left: 0; right: 0; background: var(--navy); padding: 14px 18px; }
    .legacy-years { font-family: var(--font-display); font-size: 16px; font-weight: 600; color: var(--white); }
    .legacy-meta { display: flex; justify-content: space-between; margin-top: 12px; padding-top: 12px; border-top: 1px solid rgba(255,255,255,0.15); }
    .legacy-meta-item .label { font-size: 11px; color: rgba(255,255,255,0.45); text-transform: uppercase; letter-spacing: 0.08em; margin-bottom: 2px; }
    .legacy-meta-item .val { font-size: 13px; color: var(--gold); font-weight: 600; }
    .legacy-quote-wrap { margin-top: 28px; padding: 24px; background: var(--navy); border-radius: 6px; }
    .legacy-quote { font-family: var(--font-display); font-size: 16px; font-style: italic; color: var(--white); line-height: 1.55; margin-bottom: 10px; }
    .legacy-quote-attr { font-size: 12px; color: var(--gold); font-weight: 600; }

    /* ── VOICES / TESTIMONIALS ── */
    .voices-section {
      background: #FCFBF8;
      padding: 6rem 5%;
      border-top: 1px solid var(--border);
      min-height: 80vh;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }
    .voices-inner { max-width: 1200px; margin: 0 auto; width: 100%; }
    .voices-header { text-align: center; margin-bottom: 3rem; }
    .voices-header h2 { font-family: var(--font-display); font-size: clamp(24px, 3vw, 34px); font-weight: 700; color: var(--navy); }
    .voices-carousel-wrap { overflow: hidden; width: 100%; }
    .voices-carousel { display: flex; gap: 24px; transition: transform 0.5s cubic-bezier(0.16, 1, 0.3, 1); }
    .voice-card {
      flex: 0 0 calc(33.333% - 16px);
      min-width: 320px;
      background: transparent !important;
      border: none !important;
      box-shadow: none !important;
      padding: 0;
    }
    .voice-card:hover { transform: none !important; }
    .voice-video {
      width: 100%; aspect-ratio: 16/10;
      background: var(--navy);
      border-radius: 12px; position: relative;
      display: flex; align-items: center; justify-content: center;
      cursor: pointer; overflow: hidden;
      margin-bottom: 1.5rem;
      border: 1.5px solid rgba(201,144,43,0.1);
      transition: all 0.3s ease;
    }
    .voice-card:hover .voice-video {
      border-color: var(--gold);
      transform: translateY(-5px);
      box-shadow: 0 10px 25px rgba(201,144,43,0.1);
    }
    .voice-play {
      width: 54px; height: 54px;
      background: rgba(13,27,42,0.4);
      border-radius: 50%;
      border: 2.5px solid var(--gold);
      display: flex; align-items: center; justify-content: center;
      transition: all 0.2s;
      z-index: 2;
    }
    .voice-card:hover .voice-play { background: var(--gold); transform: scale(1.1); }
    .voice-play svg { width: 18px; height: 18px; fill: var(--white); margin-left: 3px; }
    .voice-name { font-family: var(--font-display); font-size: 1.05rem; font-weight: 700; color: var(--navy); margin: 0 0 4px; }
    .voice-location { font-size: 0.85rem; color: var(--gold); font-weight: 600; margin-bottom: 12px; }
    .voice-quote { font-size: 0.9rem; color: var(--text-mid); line-height: 1.6; font-style: italic; }

    /* ── CTA FINAL ── */
    .cta-final {
      background: var(--cream);
      padding: 80px 48px;
      text-align: center;
      position: relative; overflow: hidden;
    }
    .cta-final-inner { max-width: 600px; margin: 0 auto; position: relative; z-index: 2; }
    /* Illustrated faces bg */
    .cta-faces { position: absolute; top: 50%; transform: translateY(-50%); display: flex; align-items: center; gap: 0; }
    .cta-faces-left { left: 40px; }
    .cta-faces-right { right: 40px; }
    .face-illustration { width: 280px; height: 280px; opacity: 5.55; object-fit: contain; }
    .cta-final h2 { font-family: var(--font-display); font-size: clamp(32px, 5vw, 52px); font-weight: 700; color: var(--navy); line-height: 1.15; margin-bottom: 16px; }
    .cta-final p { font-size: 14.5px; color: var(--text-mid); margin-bottom: 28px; }
    .cta-buttons { display: flex; gap: 14px; justify-content: center; flex-wrap: wrap; }
    .btn-primary { background: var(--gold); color: var(--white); border: none; border-radius: 4px; padding: 13px 28px; font-size: 14px; font-weight: 600; font-family: var(--font-body); cursor: pointer; transition: background var(--transition); }
    .btn-primary:hover { background: var(--gold-light); }
    .btn-secondary { background: none; color: var(--navy); border: 1.5px solid var(--border); border-radius: 4px; padding: 13px 28px; font-size: 14px; font-weight: 600; font-family: var(--font-body); cursor: pointer; transition: border-color var(--transition), color var(--transition); }
    .btn-secondary:hover { border-color: var(--navy); }

    /* ── FOOTER ── */
    /* ── ANIMATIONS ── */
    @keyframes fadeUp { from { opacity: 0; transform: translateY(18px); } to { opacity: 1; transform: translateY(0); } }
    .fade-up { opacity: 0; }
    .fade-up.visible { animation: fadeUp 0.55s ease forwards; }
    .delay-1 { animation-delay: 0.1s; }
    .delay-2 { animation-delay: 0.22s; }
    .delay-3 { animation-delay: 0.34s; }

    /* ── RESPONSIVE ── */
    @media (max-width: 960px) {
      nav { height: 70px; }
      .nav-links, .nav-right { display: none; }
      .nav-hamburger { display: flex; }
      .about-hero-inner { grid-template-columns: 1fr; gap: 40px; padding: 0 24px; }
      .about-photo-wrap { max-width: 100%; aspect-ratio: 4/3; }
      .oath-section, .education-section, .track-section, .news-section, .ack-section, .beyond-section, .legacy-section, .voices-section, .cta-final, .sports-section { padding: 48px 24px; }
      .timeline-inner { padding: 0 24px; }
      .timeline { grid-template-columns: 20px 1fr; }
      .timeline-left { display: none; }
      .timeline-right { grid-column: 2; }
      .tl-item.right { padding-left: 20px; }
      .timeline-line { grid-column: 1; }
      .edu-grid { grid-template-columns: 1fr; }
      .edu-item { border-right: none; border-bottom: 1px solid var(--border); }
      .edu-item:last-child { border-bottom: none; }
      .track-stats { grid-template-columns: repeat(2, 1fr); }
      .track-tabs { display: none; }
      .track-tabs-mobile { display: block; }
      .track-stat:nth-child(2) { border-right: none; }
      .track-stat:nth-child(3), .track-stat:nth-child(4) { border-top: 1px solid var(--border); }
      .sports-cards { grid-template-columns: 1fr; }
      .facilities-grid { grid-template-columns: repeat(2, 1fr); }
      .facility-stat:nth-child(2) { border-right: none; }
      .facility-stat:nth-child(3), .facility-stat:nth-child(4) { border-top: 1px solid rgba(255,255,255,0.1); }
      .legacy-inner { grid-template-columns: 1fr; gap: 36px; }
      .news-card, .ack-card, .beyond-card, .voice-card { flex: 0 0 100%; }
      .footer-inner { grid-template-columns: 1fr 1fr; gap: 28px; padding: 0 24px 40px; }
      .footer-bottom { padding: 16px 24px; }
      .quote-band-inner { padding: 48px 24px; flex-direction: column; gap: 12px; }
      .cta-faces { display: none; }
      .cta-final { padding: 56px 24px; }
      .about-hero { padding: 110px 0 0; }
    }
    @media (max-width: 600px) {
      .about-stats { gap: 20px; }
      .track-stats { grid-template-columns: 1fr 1fr; }
      .sports-mini-stats { flex-wrap: wrap; }
      .footer-inner { grid-template-columns: 1fr; }
    }
  </style>
</head>
<body>

<?php $activePage = 'about'; require __DIR__ . '/includes/partials/header.php'; ?>

<!-- ABOUT HERO -->
<section class="about-hero" id="about-page-top">
  <div class="about-hero-inner">
    <div class="about-photo-col fade-up">
      <div class="about-photo-wrap">
        <img src="<?= asset_public_url('Boss Website Assets/About us/Boss Portrait main page.png') ?>" alt="Thiru Dayanidhi Maran" style="width:100%; height:auto; display:block;">
      </div>
      <div class="signature-wrap">
        <svg class="signature-svg" viewBox="0 0 200 60" xmlns="http://www.w3.org/2000/svg">
          <path d="M10,40 C20,10 30,50 50,30 C70,10 80,45 100,35 C120,25 130,50 150,38 C165,28 175,42 190,36" stroke="#c9302c" stroke-width="2.5" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
          <path d="M15,50 C35,48 60,52 85,49 C110,46 135,51 165,48" stroke="#c9302c" stroke-width="1.5" fill="none" stroke-linecap="round" opacity="0.6"/>
        </svg>
      </div>
    </div>

    <div class="about-info-col fade-up delay-1">
      <p class="about-eyebrow">About</p>
      <h1 class="about-name">Thiru Dayanidhi Maran</h1>
      <p class="about-bio">Dayanidhi Maran is one of India's most dynamic parliamentarians, having served as a two-time Union Minister and a five-time Member of Parliament from Central Chennai. His career spans over two decades of transformative public service.</p>
      <p class="about-bio">As the Union Minister of Communications and IT, he catalysed India's telecom revolution, bringing affordable mobile connectivity to millions. As Textiles Minister, he revitalised India's textile heritage while modernising the industry.</p>
      <div class="about-stats">
        <div class="about-stat"><div class="val">5×</div><div class="lbl">Elected MP</div></div>
        <div class="about-stat"><div class="val">2×</div><div class="lbl">Union Minister</div></div>
        <div class="about-stat"><div class="val">20+</div><div class="lbl">Years of Service</div></div>
      </div>
    </div>
  </div>
</section>

<!-- OATH -->
<section class="oath-section fade-up">
  <p class="oath-eyebrow">For the Nation</p>
  <p class="oath-label">Oath</p>
  <div class="oath-divider"></div>
  <p class="oath-quote">"Full oath taken in Tamil font"</p>
  <p class="oath-attr">– Thiru Dayanidhi Maran</p>
  <p class="oath-sub">Member of Parliament (18th Lok Sabha)</p>
</section>

<!-- TIMELINE -->
<section class="timeline-section">
  <div class="timeline-inner">
    <p class="section-eyebrow">A Life of Public Service</p>
    <h2 class="section-title" style="margin-bottom:48px">A Life of Public Service</h2>

    <div class="timeline-wrapper">
      <div class="timeline-line"></div>
      <div id="timelineContainer" style="position:relative;z-index:1"></div>
    </div>
  </div>
</section>

<!-- EDUCATION -->
<section class="education-section fade-up">
  <p class="section-eyebrow" style="text-align:center">Education</p>
  <h2 style="font-family:var(--font-display);font-size:clamp(22px,3vw,30px);font-weight:700;color:var(--navy);margin-bottom:8px">Education</h2>
  <p class="edu-sub">A well read and learned professional who believes education just doesn't stop with campuses.</p>
  <div class="edu-grid">
    <div class="edu-item">
      <div class="edu-num">01</div>
      <div class="edu-cat">Schooling</div>
      <div class="edu-degree">HSC</div>
      <div class="edu-inst">Don Bosco Higher Secondary School, Chennai</div>
    </div>
    <div class="edu-item">
      <div class="edu-num">02</div>
      <div class="edu-cat">Under Graduation</div>
      <div class="edu-degree">Bachelor of Economics</div>
      <div class="edu-inst">Loyola College, Chennai</div>
    </div>
    <div class="edu-item">
      <div class="edu-num">03</div>
      <div class="edu-cat">Special Courses</div>
      <div class="edu-degree">Owner/President Management Program</div>
      <div class="edu-inst">Harvard Business School, Boston</div>
    </div>
  </div>
  <div class="edu-quote-wrap">
    <div class="edu-quote-icon">❝</div>
    <p class="edu-quote">Education is Not Preparation for Life, Education is Life Itself</p>
    <p class="edu-attr">– Dayanidhi Maran</p>
  </div>
</section>

<!-- TRACK RECORD -->
<section class="track-section fade-up">
  <div class="track-inner">
    <div class="track-header">
      <p class="section-eyebrow" style="text-align:center">Parliament Record</p>
      <h2>Track Record</h2>
      <p>Transparent. Consistent. Impactful.</p>
    </div>
    <div class="track-tabs">
      <button class="track-tab" data-term="17">17th Lok Sabha</button>
      <button class="track-tab active" data-term="18">18th Lok Sabha</button>
    </div>
    <div class="track-tabs-mobile">
      <select id="trackSelectMobile">
        <option value="17">17th Lok Sabha</option>
        <option value="18" selected>18th Lok Sabha</option>
      </select>
    </div>
    <div class="track-stats">
      <div class="track-stat"><div class="val">87%</div><div class="lbl">Attendance Rate</div><div class="sub">Top 10% nationally</div></div>
      <div class="track-stat"><div class="val">214</div><div class="lbl">Questions raised</div><div class="sub">Above session average</div></div>
      <div class="track-stat"><div class="val">38</div><div class="lbl">Debates Participated</div><div class="sub">17th + 18th Lok Sabha</div></div>
      <div class="track-stat"><div class="val">12</div><div class="lbl">Bills Supported</div><div class="sub">Across committees</div></div>
    </div>
    <!-- <div class="track-cta"><button class="btn-metrics">View All Metrics →</button></div> -->
  </div>
</section>

<!-- IN THE NEWS -->
<section class="news-section fade-up">
  <div class="news-inner">
    <div class="news-header">
      <p class="section-eyebrow" style="text-align:center">Media Coverage</p>
      <h2>In the News</h2>
      <p>How India's leading publications cover Central Chennai's Member of Parliament.</p>
    </div>
    <div class="news-carousel-wrap">
      <div class="news-carousel" id="newsCarousel">
        <?php foreach ($abNews as $n):
            $src = (string) ($n['subtitle'] ?? $n['tag'] ?? 'Media');
            $nd = cms_format_date($n['published_on'] ?? null);
            $nl = (string) ($n['link_url'] ?? '#');
        ?>
        <div class="news-card">
          <span class="news-source"><?= h($src) ?></span>
          <h5 class="news-headline"><?= h($n['title']) ?></h5>
          <span class="news-date"><?= $nd !== '' ? h($nd) : '—' ?></span>
          <a href="<?= h($nl) ?>" class="news-link"<?= str_starts_with($nl, 'http') ? ' target="_blank" rel="noopener"' : '' ?>>Stay Updated →</a>
        </div>
        <?php endforeach; ?>
        <?php if (!$abNews): ?>
        <div class="news-card"><span class="news-source">Admin</span><h3 class="news-headline">Add news items in Admin → In the News</h3><span class="news-date">—</span><a class="news-link" href="<?= h(site_url('admin/manage_in_the_news.php')) ?>">Open →</a></div>
        <?php endif; ?>
      </div>
    </div>
    <div class="carousel-nav"><button class="carousel-btn" id="newsPrev">‹</button><button class="carousel-btn" id="newsNext">›</button></div>
    <div class="news-cta"><button class="btn-metrics">View All Coverage →</button></div>
  </div>
</section>

<!-- ACKNOWLEDGEMENTS -->
<section class="ack-section fade-up">
  <div class="ack-inner">
    <div class="ack-header">
      <p class="section-eyebrow" style="text-align:center">Acknowledgements</p>
      <h2>Recognized for the Work.</h2>
      <p>Commendations from government bodies, industry institutions, and civic organizations across India.</p>
    </div>
    <div class="ack-carousel-wrap">
      <div class="ack-carousel" id="ackCarousel">
        <?php foreach ($abRecognized as $rw):
            $issuer = (string) ($rw['subtitle'] ?? '');
            $yr = (string) ($rw['year_label'] ?? '');
            $aimg = cms_media_img($rw);
            $imgStyle = $aimg !== '' ? 'background-image:url(' . htmlspecialchars($aimg, ENT_QUOTES, 'UTF-8') . ');background-size:cover;background-position:center;' : '';
        ?>
        <div class="ack-card">
          <p class="ack-issuer"><?= h($issuer !== '' ? $issuer : '—') ?></p>
          <p class="ack-award"><?= h($rw['title']) ?></p>
          <p class="ack-year"><?= h($yr !== '' ? $yr : '—') ?></p>
          <div class="ack-img" style="<?= $imgStyle ?>"></div>
          <p class="ack-desc"><?= h((string) ($rw['excerpt'] ?? '')) ?></p>
        </div>
        <?php endforeach; ?>
        <?php if (!$abRecognized): ?>
        <div class="ack-card"><p class="ack-issuer">Admin</p><p class="ack-award">Recognized for the Work</p><p class="ack-year">—</p><div class="ack-img"></div><p class="ack-desc"><a href="<?= h(site_url('admin/manage_recognized_work.php')) ?>">Add entries in Admin</a>.</p></div>
        <?php endif; ?>
      </div>
    </div>
    <div class="carousel-nav"><button class="carousel-btn" id="ackPrev">‹</button><button class="carousel-btn" id="ackNext">›</button></div>
    <!-- <div class="ack-cta"><button class="btn-metrics">View All Metrics →</button></div> -->
  </div>
</section>

<!-- MARAN QUOTE BAND -->
<div class="quote-band fade-up">
  <div class="quote-band-inner">
    <div class="quote-mark">"</div>
    <div class="quote-text-wrap">
      <p class="quote-main">Development is not a promise you make before an election. <em>It is an account you must be ready to render after it.</em></p>
      <p class="quote-attribution">– Dayanidhi Maran, Parliament Session, 2023</p>
    </div>
  </div>
</div>

<!-- SPORTS WING -->
<section class="sports-section fade-up">
  <div class="sports-inner">
    <div class="sports-header">
      <p class="section-eyebrow">Sports Wing</p>
      <h2>Built to Win, Built for Everyone.</h2>
      <p>Sport builds discipline, ambition, and community. Central Chennai's Sports Wing puts that belief into infrastructure, coaching, and careers.</p>
    </div>
    <div class="sports-cards">
      <?php foreach ($abSports as $sc):
          $sim = cms_media_img($sc);
      ?>
      <div class="sports-card">
        <?php if ($sim !== ''): ?>
          <img src="<?= h($sim) ?>" alt="<?= h($sc['title']) ?>" style="width:100%;height:100%;object-fit:cover;position:absolute;inset:0;">
        <?php endif; ?>
        <div class="sports-card-overlay"></div>
        <span class="sports-card-badge"><?= h((string) ($sc['tag'] ?? 'Sports')) ?></span>
        <div class="sports-card-content">
          <p class="sports-card-name"><?= h($sc['title']) ?></p>
          <p class="sports-card-desc"><?= h((string) ($sc['excerpt'] ?? '')) ?></p>
        </div>
      </div>
      <?php endforeach; ?>
      <?php if (!$abSports): ?>
      <div class="sports-card"><div class="sports-card-overlay"></div><span class="sports-card-badge">Admin</span><div class="sports-card-content"><p class="sports-card-name">Sports Wing</p><p class="sports-card-desc"><a href="<?= h(site_url('admin/manage_sports_wing.php')) ?>" style="color:rgba(255,255,255,0.9);">Add cards in Admin</a></p></div></div>
      <?php endif; ?>
    </div>
    <div class="sports-mini-stats">
      <div class="sports-mini-stat"><div class="val">180+</div><div class="lbl">Annual Intake</div></div>
      <div class="sports-mini-stat"><div class="val">6</div><div class="lbl">Tournaments</div></div>
      <div class="sports-mini-stat"><div class="val">Pro</div><div class="lbl">Coaching</div></div>
    </div>
    <div class="facilities-header">
      <h3>Facilities built for the game</h3>
      <p>Infrastructure that outlasts any tenure.</p>
    </div>
    <div class="facilities-grid">
      <div class="facility-stat">
        <svg viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 14H9V8h2v8zm4 0h-2V8h2v8z"/></svg>
        <div class="val">4</div><div class="lbl">Stadiums Upgraded</div>
      </div>
      <div class="facility-stat">
        <svg viewBox="0 0 24 24"><path d="M17 12h-5v5h5v-5zM16 1v2H8V1H6v2H5c-1.11 0-1.99.9-1.99 2L3 19c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2h-1V1h-2zm3 18H5V8h14v11z"/></svg>
        <div class="val">11</div><div class="lbl">Grounds Developed</div>
      </div>
      <div class="facility-stat">
        <svg viewBox="0 0 24 24"><path d="M12 7V3H2v18h20V7H12zM6 19H4v-2h2v2zm0-4H4v-2h2v2zm0-4H4V9h2v2zm0-4H4V5h2v2zm4 12H8v-2h2v2zm0-4H8v-2h2v2zm0-4H8V9h2v2zm0-4H8V5h2v2zm10 12h-8v-2h2v-2h-2v-2h2v-2h-2V9h8v10z"/></svg>
        <div class="val">8</div><div class="lbl">Floodlit Facilities</div>
      </div>
      <div class="facility-stat">
        <svg viewBox="0 0 24 24"><path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5c-1.66 0-3 1.34-3 3s1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5C6.34 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z"/></svg>
        <div class="val">4954</div><div class="lbl">Individuals Aided</div>
      </div>
    </div>
  </div>
</section>

<!-- BEYOND PARLIAMENT -->
<section class="beyond-section fade-up">
  <div class="beyond-inner">
    <div class="beyond-header">
      <p class="section-eyebrow" style="text-align:center">Off Duty</p>
      <h2>Beyond the Parliament</h2>
      <p>The man the constituency knows. The side Tamil Nadu rarely sees on the news.</p>
    </div>
    <div class="beyond-carousel-wrap">
      <div class="beyond-carousel" id="beyondCarousel">
        <?php foreach ($abBeyond as $b):
            $bim = cms_media_img($b);
            $bimg = $bim !== '' ? 'background-image:url(' . htmlspecialchars($bim, ENT_QUOTES, 'UTF-8') . ');background-size:cover;background-position:center;' : '';
        ?>
        <div class="beyond-card">
          <div class="beyond-img" style="<?= $bimg ?>"><span class="beyond-badge"><?= h((string) ($b['tag'] ?? '—')) ?></span></div>
          <div class="beyond-card-body"><p class="beyond-card-title"><?= h($b['title']) ?></p><p class="beyond-card-sub"><?= h((string) ($b['excerpt'] ?? '')) ?></p></div>
        </div>
        <?php endforeach; ?>
        <?php if (!$abBeyond): ?>
        <div class="beyond-card"><div class="beyond-img"><span class="beyond-badge">Admin</span></div><div class="beyond-card-body"><p class="beyond-card-title">Beyond the Parliament</p><p class="beyond-card-sub"><a href="<?= h(site_url('admin/manage_beyond_parliament.php')) ?>">Add items in Admin</a></p></div></div>
        <?php endif; ?>
      </div>
    </div>
    <div class="carousel-nav"><button class="carousel-btn" id="beyondPrev">‹</button><button class="carousel-btn" id="beyondNext">›</button></div>
  </div>
</section>

<!-- MURASOLI MARAN LEGACY -->
<section class="legacy-section fade-up">
  <div class="legacy-inner">
    <div class="legacy-text">
      <p class="section-eyebrow">The Foundation</p>
      <h2>The Murasoli Maran Legacy</h2>
      <p class="tagline">The man who built the foundation Dayanidhi Maran continues to raise.</p>
      <p>Murasoli Maran served as a Cabinet Minister under three Prime Ministers – Indira Gandhi, Rajiv Gandhi, and Atal Bihari Vajpayee. He was one of the most consequential Tamil voices in national politics, known for his intellectual rigour and uncompromising advocacy for his people.</p>
      <p>He was the driving force behind the Murasoli newspaper, a publication that gave voice to the voiceless in Tamil Nadu for decades.</p>
      <p>As a journalist and editor, he shaped public opinion with the same force he brought to Parliament.</p>
      <p>His legacy in industrial and economic policy helped lay the groundwork for modern India's manufacturing base.</p>
      <p>He did not just hold office — he used every moment of it. It is that standard Dayanidhi Maran measures himself against every day.</p>
      <div class="legacy-quote-wrap">
        <p class="legacy-quote">"Speak for the people. Not just when they ask — but before they know they need someone to."</p>
        <p class="legacy-quote-attr">– Murasoli Maran</p>
      </div>
    </div>
    <div class="legacy-photo-col">
      <div class="legacy-photo-wrap">
        <div class="legacy-photo-overlay">
          <div class="legacy-years">1934 – 2003</div>
          <div class="legacy-meta">
            <div class="legacy-meta-item"><div class="label">Active Years</div><div class="val">1967 – 2003</div></div>
            <div class="legacy-meta-item"><div class="label">Cabinet Minister</div><div class="val">3 Prime Ministers</div></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- VOICES FROM CONSTITUENCY -->
<section class="voices-section fade-up">
  <div class="voices-inner">
    <div class="voices-header">
      <p class="section-eyebrow" style="text-align:center">From the Constituency</p>
      <h2>Voices That Trust Him</h2>
    </div>
    <div class="voices-carousel-wrap">
      <div class="voices-carousel" id="voicesCarousel">
        <?php foreach ($abVoices as $v):
            $vim = cms_media_img($v);
            $vbg = $vim !== '' ? 'background-image:url(' . htmlspecialchars($vim, ENT_QUOTES, 'UTF-8') . ');background-size:cover;background-position:center;' : '';
        ?>
        <div class="voice-card">
          <div class="voice-video" style="<?= $vbg ?>"><div class="voice-play"><svg viewBox="0 0 24 24"><polygon points="5,3 19,12 5,21"/></svg></div></div>
          <div class="voice-name"><?= h($v['title']) ?></div>
          <div class="voice-location"><?= h((string) ($v['subtitle'] ?? '')) ?></div>
          <div class="voice-quote">"<?= h((string) ($v['excerpt'] ?? $v['body'] ?? '')) ?>"</div>
        </div>
        <?php endforeach; ?>
        <?php if (!$abVoices): ?>
        <div class="voice-card">
          <div class="voice-video"><div class="voice-play"><svg viewBox="0 0 24 24"><polygon points="5,3 19,12 5,21"/></svg></div></div>
          <div class="voice-name">Admin</div>
          <div class="voice-location">—</div>
          <div class="voice-quote">"Add voices and short descriptions in <a href="<?= h(site_url('admin/manage_voices_trust.php')) ?>">Admin</a>"</div>
        </div>
        <?php endif; ?>
      </div>
    </div>
    <div class="carousel-nav"><button class="carousel-btn" id="voicesPrev">‹</button><button class="carousel-btn" id="voicesNext">›</button></div>
  </div>
</section>

<!-- CTA FINAL -->
<section class="cta-final fade-up">
  <!-- Illustrated face silhouettes -->
  <div class="cta-faces cta-faces-left">
    <img src="<?= asset_public_url('Boss Website Assets/About us/Boss Art.png') ?>" alt="Boss Art" class="face-illustration">
  </div>
  <div class="cta-faces cta-faces-right">
    <img src="<?= asset_public_url('Boss Website Assets/About us/Murasoli Maran art.png') ?>" alt="Murasoli Maran art" class="face-illustration">
  </div>
  <div class="cta-final-inner">
    <h2>The Work Continues.</h2>
    <p>Follow the constituency. Stay informed. Be part of Central Chennai's Story.</p>
    <div class="cta-buttons">
      <button class="btn-primary">Stay Updated →</button>
      <button class="btn-secondary">View Work →</button>
    </div>
  </div>
</section>

<!-- FOOTER -->
<?php require __DIR__ . '/includes/partials/footer.php'; ?>

<script>
  // ── TIMELINE DATA ──
  const timelineEvents = [
    { year: '1966', title: 'Born in Chennai', desc: 'Born into a family deeply rooted in public service and political activism in Tamil Nadu.', side: 'right' },
    { year: '1999', title: 'Elected to Lok Sabha', desc: 'First elected as Member of Parliament from Central Chennai, beginning a journey of dedicated public service.', side: 'left' },
    { year: '2004', title: 'Union Minister of IT', desc: 'Appointed as Union Minister of Communications and Information Technology, spearheading India\'s digital revolution.', side: 'right' },
    { year: '2007', title: 'Telecom Revolution', desc: 'Under his leadership, India witnessed unprecedented growth in telecom sector with mobile connections reaching 200 million.', side: 'left' },
    { year: '2009', title: 'Minister of Textiles', desc: 'Took charge as Union Minister of Textiles, revitalizing the handloom and textile industry across India.', side: 'right' },
    { year: '2014', title: 'Re-elected to 16th Lok Sabha', desc: 'Won from Central Chennai with a commanding majority, continuing his commitment to constituency development.', side: 'left' },
    { year: '2019', title: '17th Lok Sabha', desc: 'Re-elected once again, focusing on infrastructure development and digital transformation of Central Chennai.', side: 'right' },
    { year: '2024', title: '18th Lok Sabha', desc: 'Returned to Parliament with an even stronger mandate, launching the most ambitious development plan for the constituency.', side: 'left' },
  ];

  function buildTimeline() {
    const container = document.getElementById('timelineContainer');
    if (!container) return;
    container.innerHTML = '';
    
    timelineEvents.forEach((ev, i) => {
      const row = document.createElement('div');
      row.className = 'timeline-row';
      
      const isMobile = window.innerWidth <= 960;
      
      const left = document.createElement('div');
      left.className = 'tl-col tl-left';
      
      const center = document.createElement('div');
      center.className = 'tl-col tl-center';
      center.innerHTML = `<div class="tl-dot"></div>`;
      
      const right = document.createElement('div');
      right.className = 'tl-col tl-right';

      const itemHTML = `
        <div class="tl-content">
          <p class="tl-year">${ev.year}</p>
          <p class="tl-title">${ev.title}</p>
          <p class="tl-desc">${ev.desc}</p>
        </div>`;

      if (ev.side === 'left' && !isMobile) {
        left.innerHTML = itemHTML;
      } else {
        right.innerHTML = itemHTML;
      }

      row.appendChild(left);
      row.appendChild(center);
      row.appendChild(right);
      container.appendChild(row);
    });
  }
  
  // ── CAROUSEL HELPER ──
  function initCarousel(carouselId, prevId, nextId) {
    const carousel = document.getElementById(carouselId);
    if (!carousel) return;
    
    let idx = 0;
    
    function update() {
      const cards = carousel.children;
      if (!cards || cards.length === 0) return;
      
      const containerW = carousel.parentElement.offsetWidth;
      const cardW = cards[0].offsetWidth;
      const gap = parseFloat(window.getComputedStyle(carousel).gap) || 0;
      
      // Calculate visible count based on actual layout
      const visibleCount = Math.floor((containerW + gap) / (cardW + gap)) || 1;
      const total = cards.length;
      const maxIdx = Math.max(0, total - visibleCount);
      
      idx = Math.max(0, Math.min(idx, maxIdx));
      
      const moveX = idx * (cardW + gap);
      carousel.style.transform = `translateX(-${moveX}px)`;
    }
    
    document.getElementById(prevId)?.addEventListener('click', (e) => { 
      e.preventDefault();
      if (idx > 0) {
        idx--; 
        update(); 
      }
    });
    
    document.getElementById(nextId)?.addEventListener('click', (e) => { 
      e.preventDefault();
      idx++; 
      update(); 
    });
    
    window.addEventListener('resize', update);
    // Initial call after a short delay
    setTimeout(update, 300);
  }

  // Add CSS for these classes in the head style block
  window.addEventListener('DOMContentLoaded', () => {
    buildTimeline();
    
    initCarousel('newsCarousel', 'newsPrev', 'newsNext');
    initCarousel('ackCarousel', 'ackPrev', 'ackNext');
    initCarousel('beyondCarousel', 'beyondPrev', 'beyondNext');
    initCarousel('voicesCarousel', 'voicesPrev', 'voicesNext');
  });

  window.addEventListener('resize', () => {
    if (typeof buildTimeline === 'function') buildTimeline();
  });

  // ── TRACK RECORD TABS ──
  const trackData = {
    '17': { attendance: '82%', questions: '178', debates: '29', bills: '9' },
    '18': { attendance: '87%', questions: '214', debates: '38', bills: '12' }
  };

  function switchTrackTerm(term) {
    const d = trackData[term];
    const vals = document.querySelectorAll('.track-stat .val');
    if (vals[0]) vals[0].textContent = d.attendance;
    if (vals[1]) vals[1].textContent = d.questions;
    if (vals[2]) vals[2].textContent = d.debates;
    if (vals[3]) vals[3].textContent = d.bills;
  }

  document.querySelectorAll('.track-tab').forEach(btn => {
    btn.addEventListener('click', function() {
      document.querySelectorAll('.track-tab').forEach(b => b.classList.remove('active'));
      this.classList.add('active');
      const term = this.dataset.term;
      const mobileSelect = document.getElementById('trackSelectMobile');
      if (mobileSelect) mobileSelect.value = term;
      switchTrackTerm(term);
    });
  });

  const trackSelectMobile = document.getElementById('trackSelectMobile');
  if (trackSelectMobile) {
    trackSelectMobile.addEventListener('change', (e) => {
      const term = e.target.value;
      document.querySelectorAll('.track-tab').forEach(b => {
        b.classList.toggle('active', b.dataset.term === term);
      });
      switchTrackTerm(term);
    });
  }

  // ── SCROLL OBSERVER ──
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(e => { if (e.isIntersecting) { e.target.classList.add('visible'); observer.unobserve(e.target); } });
  }, { threshold: 0.12 });
  document.querySelectorAll('.fade-up').forEach(el => observer.observe(el));

  // Hamburger is handled globally by footer include (window.bossToggleMenu)
</script>
</body>
</html>

