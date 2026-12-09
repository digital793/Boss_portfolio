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
  <?php seo_render_meta_tags('about-us', 'About Thiru. Dayanidhi Maran - Member of Parliament, Chennai Central ', 'Learn about Dayanidhi Maran\'s political journey, achievements, and initiatives for Chennai Central .'); ?>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Fjalla+One&family=Instrument+Sans:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    :root {
      --navy: #0d1b2a;
      --navy-light: #162233;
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
    .mobile-br { display: none; }
    .mobile-quote { display: none; }
    @media (max-width: 960px) {
      body { background-color: #ffffff !important; }
      .hide-on-mobile { display: none !important; }
      .mobile-quote { display: block; }
      .desktop-quote { display: none; }
    }

    /* ── NAV (Styles moved to shared footer) ── */

    /* ── HERO / INTRO ── */
    .about-hero {
      background: url('<?= asset_public_url("Boss Website Assets/About us/About_bg_pattern.png") ?>') center/cover no-repeat !important;
      padding: 120px 0 0;
      position: relative;
    }
    .about-hero-inner {
      max-width: 1200px;
      margin: 0 auto;
      text-align: center;
      padding: 0 24px;
    }
    .about-header-content {
      max-width: 800px;
      margin: 0 auto 60px;
    }
    .about-eyebrow {
      font-size: 16px;
      text-transform: uppercase;
      letter-spacing: 0.15em;
      background: var(--gold-gradient);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      font-weight: 700;
      margin-bottom: 16px;
      display: inline-block;
    }
    .about-name {
      font-family: 'Fjalla One', sans-serif;
      font-size: clamp(32px, 5vw, 56px);
      font-weight: 400;
      color: #000000;
      margin-bottom: 24px;
      line-height: 1.1;
      text-transform: uppercase;
    }
    .about-bio {
      font-size: 18px;
      line-height: 1.8;
      color: var(--text-mid);
      margin-bottom: 24px;
      max-width: 760px;
      margin-left: auto;
      margin-right: auto;
    }
    
    .about-visual-stats {
      display: grid;
      grid-template-columns: 1fr 450px 1fr;
      gap: 40px;
      position: relative;
      z-index: 2;
    }
    .about-header-content {
      grid-column: 1 / -1;
      grid-row: 1;
      max-width: 800px;
      margin: 0 auto 60px;
    }
    .about-stats-left {
      grid-column: 1;
      grid-row: 2;
      align-self: center;
      display: flex;
      flex-direction: column;
      gap: 60px;
      text-align: center;
    }
    .about-photo-col {
      grid-column: 2;
      grid-row: 2;
      align-self: end;
      display: flex;
    }
    .about-stats-right {
      grid-column: 3;
      grid-row: 2;
      align-self: center;
      display: flex;
      flex-direction: column;
      gap: 60px;
      text-align: center;
    }

    .about-stat .val {
      font-family: 'Fjalla One', sans-serif;
      font-size: 56px;
      font-weight: 600;
      background: linear-gradient(to right, #C69214 0%, #E6C200 35%, #C78207 75%, #D0A208 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      color: transparent !important;
      display: inline-block;
      margin-bottom: 4px;
      line-height: 1;
    }
    .about-stat .lbl {
      font-family: 'Public Sans', sans-serif;
      font-size: 14px;
      color: #000000;
      font-weight: 500;
    }

    .about-photo-wrap {
      width: 100%;
      position: relative;
      z-index: 2;
    }
    .about-photo-wrap img {
      width: 100%;
      height: auto;
      display: block;
    }
    .signature-overlay {
      position: absolute;
      bottom: 25%;
      left: 50%;
      transform: translateX(-50%) scale(1.5);
      width: 2800px;
      max-width: none;
      z-index: 3;
      pointer-events: none;
      transform-origin: center bottom;
    }

    @media (max-width: 960px) {
      .about-hero { 
        padding: 0 0 40px 0; 
        background: #ffffff !important; 
      }
      .about-hero-inner {
        display: block;
        padding: 0 24px;
      }
      .about-visual-stats {
        display: grid;
        grid-template-columns: 1fr 1fr;
        width: 100%;
        margin-bottom: 0;
      }
      .about-photo-col {
        grid-column: 1 / -1;
        grid-row: 1;
        width: 100%;
        background: url('<?= asset_public_url("Boss Website Assets/About us/About_bg_pattern.png") ?>') center/cover no-repeat;
        padding-top: 100px; /* Space for navbar */
        margin: 0;
        display: flex;
        justify-content: center;
        align-items: flex-end;
      }
      .about-photo-wrap {
        width: 100%;
        max-width: 340px;
      }
      .mobile-br { display: block; }
      .about-header-content {
        grid-column: 1 / -1;
        grid-row: 2;
        padding: 0;
        margin-bottom: 40px;
        text-align: center;
      }
      .about-name {
        font-family: 'Fjalla One', sans-serif;
        font-size: clamp(24px, 8vw, 36px);
        font-weight: 400;
        color: #000000;
        margin-bottom: 8px;
        text-transform: uppercase;
      }
      .about-bio {
        margin-left: auto;
        margin-right: auto;
        text-align: left;
      }
      .about-stats-left {
        grid-column: 1;
        grid-row: 3;
        display: flex;
        flex-direction: column;
        gap: 32px;
        text-align: center;
      }
      .about-stats-right {
        grid-column: 2;
        grid-row: 3;
        display: flex;
        flex-direction: column;
        gap: 32px;
        text-align: center;
      }
      .about-stat {
        text-align: center;
      }
      .signature-overlay {
        width: 250%;
        max-width: 1000px;
        bottom: 30%;
        left: 50%;
        transform: translateX(-50%);
        right: auto;
      }
    }

    /* ── OATH SECTION ── */
    .oath-section {
      background: var(--white);
      padding: 100px 5% 60px;
      text-align: center;
      overflow: hidden;
    }
    .oath-inner {
      max-width: 1000px;
      margin: 0 auto;
    }
    .oath-eyebrow { 
      font-size: 16px; 
      letter-spacing: 0.15em; 
      text-transform: uppercase; 
      background: var(--gold-gradient);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      font-weight: 700; 
      margin-bottom: 12px; 
      display: inline-block;
    }
    .oath-label { 
      font-family: var(--font-display); 
      font-size: 32px; 
      font-weight: 700; 
      color: #000; 
      margin-bottom: 48px;
      text-transform: uppercase;
    }
    .oath-container {
      margin-bottom: 60px;
    }
    .oath-text {
      font-family: var(--font-display);
      font-size: clamp(24px, 4vw, 44px);
      font-weight: 700;
      line-height: 1.6;
      color: rgba(24, 31, 104, 0.5);
      text-align: center;
      max-width: 900px;
      margin: 0 auto;
      text-transform: uppercase;
    }
    .oath-text span {
      display: inline;
      transition: color 0.4s cubic-bezier(0.25, 0.1, 0.25, 1);
      color: rgba(24, 31, 104, 0.5);
    }
    .oath-text span.active {
      color: #181F68;
    }
    .oath-footer {
      margin-top: 40px;
    }
    .oath-attr { 
      font-family: var(--font-body);
      font-size: 16px; 
      font-weight: 700;
      color: #000; 
      margin-bottom: 4px; 
    }
    .oath-sub { 
      font-size: 13px; 
      color: #666; 
      font-weight: 500;
    }
    .oath-divider { display: none; }

    /* ── JOURNEY / TIMELINE ── */
    .timeline-section {
      background: var(--white);
      height: 400vh; /* Extra scroll space for sequential years */
      position: relative;
    }
    .timeline-sticky-wrap {
      position: sticky;
      top: 0;
      height: 100vh;
      width: 100%;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: flex-start;
      padding-top: 100px;
      overflow: hidden;
    }
    .timeline-inner {
      width: 100%;
      max-width: 1200px;
      margin: 0 auto;
      padding: 0 24px;
      position: relative;
      z-index: 5;
    }
    .timeline-header {
      margin-bottom: 40px;
      text-align: center;
    }
    .timeline-header h2 {
      font-family: 'Fjalla One', sans-serif;
      font-size: clamp(10px, 1vw, 12px);
      font-weight: 200;
      color: #0d1b2a;
      text-transform: uppercase;
      letter-spacing: 0px;
    }

    /* Horizontal Timeline Nav */
    .timeline-nav-wrap {
      position: relative;
      margin-bottom: 60px;
      padding: 0 40px;
      width: 100%;
    }
    .timeline-nav-line {
      position: absolute;
      top: 50%;
      left: 40px;
      right: 40px;
      height: 2px;
      background: #e0e0e0;
      transform: translateY(-50%);
      z-index: 1;
    }
    .timeline-nav-items {
      position: relative;
      z-index: 2;
      display: flex;
      justify-content: space-between;
      align-items: center;
      width: 100%;
    }
    .timeline-nav-item {
      display: flex;
      flex-direction: column;
      align-items: center;
      cursor: pointer;
      transition: all 0.3s ease;
      background: var(--white); /* Cover the line */
      padding: 0 5px;
    }
    .timeline-nav-dot {
      width: 12px;
      height: 12px;
      background: #ccc;
      border-radius: 50%;
      margin-bottom: 12px;
      transition: all 0.3s ease;
    }
    .timeline-nav-year {
      font-size: 13px;
      font-weight: 600;
      color: #181F68;
      transition: all 0.3s ease;
    }
    .timeline-nav-item.active .timeline-nav-dot {
      background: #ffcc00;
      box-shadow: 0 0 0 4px rgba(255, 204, 0, 0.2);
      transform: scale(1.2);
    }
    .timeline-nav-item.active .timeline-nav-year {
      color: #181F68;
      font-weight: 700;
    }

    /* Mobile Timeline Nav */
    .timeline-mobile-nav {
      display: none;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 30px;
    }
    .tm-nav-btn {
      width: 36px;
      height: 36px;
      border-radius: 50%;
      background: var(--navy);
      color: #fff;
      display: flex;
      align-items: center;
      justify-content: center;
      border: none;
      cursor: pointer;
      font-size: 18px;
    }
    .tm-current-year {
      font-family: 'Fjalla One', sans-serif;
      font-size: 28px;
      font-weight: 400;
      color: #181F68;
    }

    /* Content Display */
    .timeline-track-wrap {
      width: 100%;
      overflow: hidden;
      position: relative;
    }
    .timeline-track {
      display: flex;
      width: 100%;
      transition: transform 0.6s cubic-bezier(0.25, 1, 0.5, 1);
      will-change: transform;
    }
    .timeline-slide {
      flex: 0 0 100%;
      min-width: 100%;
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 60px;
      align-items: start;
      text-align: left;
      min-height: 450px;
    }
    .tc-visual {
      background: #f5f5f5;
      aspect-ratio: 1/1;
      border-radius: 8px;
      overflow: hidden;
      background-image: radial-gradient(#d1d1d1 1px, transparent 1px);
      background-size: 24px 24px;
      max-width: 450px;
      width: 100%;
      margin: 0 0 0 40px;
    }
    .tc-visual img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: opacity 0.4s ease;
    }
    .tc-info {
      padding: 0 40px 0 0;
      position: relative;
    }
    .tc-title {
      font-family: 'Fjalla One', sans-serif;
      font-size: clamp(28px, 4vw, 36px);
      font-weight: 400;
      color: var(--navy);
      margin-bottom: 30px;
      text-transform: uppercase;
      line-height: 1.1;
    }
    .tc-desc {
      font-family: 'Instrument Sans', sans-serif;
      font-size: 15px;
      line-height: 1.8;
      color: var(--text-mid);
      margin-bottom: 190px;
    }
    .tc-year-outline {
      font-family: var(--font-display);
      font-size: clamp(40px, 5vw, 65px);
      font-weight: 200;
      color: transparent;
      -webkit-text-stroke: 1.5px #181F68;
      line-height: 1;
      opacity: 1.0;
    }

    @media (max-width: 850px) {
      .timeline-section { height: auto !important; }
      .timeline-sticky-wrap { position: relative !important; height: auto !important; padding-top: 40px; padding-bottom: 40px; }
      .timeline-nav-wrap { display: none; }
      .timeline-mobile-nav { display: flex; }
      .timeline-slide {
        grid-template-columns: 1fr;
        gap: 24px;
        text-align: left;
        min-height: auto;
        padding-bottom: 40px;
      }
      .tc-visual { order: -1; max-width: 320px; aspect-ratio: 4/3; }
      .tc-year-outline { display: none; }
      .tc-title { font-size: 24px; margin-bottom: 12px; }
      .tc-desc { font-size: 14px; margin-bottom: 20px; }
      .tc-info { padding: 0; }
    }

    /* ── EDUCATION ── */
    .education-section {
      background: var(--white);
      padding: 120px 200px 0 200px;
      text-align: center;
    }
    .edu-sub { font-size: 14px; color: var(--text-mid); max-width: 480px; margin: 0 auto 40px; }
    .edu-separator { width: 100%; height: 1px; background: #DDDDDD; margin-bottom: 48px; }
    .edu-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 48px 80px; max-width: 900px; margin: 0 auto; margin-bottom: 48px; padding-left: 160px; padding-right: 0px; }
    .edu-item { padding: 0; text-align: left; }
    .edu-num { 
      font-family: 'Fjalla One', sans-serif;
      font-size: 13px; 
      background: linear-gradient(to right, #C69214 0%, #E6C200 35%, #C78207 75%, #D0A208 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      font-weight: 700; 
      letter-spacing: 0.1em; 
      margin-bottom: 4px;
      display: inline-block;
      vertical-align: top;
      margin-right: 8px;
    }
    .edu-cat { 
      font-family: 'Fjalla One', sans-serif;
      font-size: 18px; 
      text-transform: uppercase; 
      letter-spacing: 0.05em; 
      color: #000000;
      -webkit-text-fill-color: #000000;
      font-weight: 400; 
      margin-bottom: 8px; 
      display: inline-block;
    }
    .edu-degree { font-family: 'Instrument Sans', sans-serif; font-size: 14px; font-weight: 510; color: #4C4C4C; margin-bottom: 4px; }
    .edu-inst { font-family: 'Instrument Sans', sans-serif; font-size: 13px; color: #9A9A9A; }

    .edu-quote-section {
      background-color: var(--white);
      background-image: url('<?= asset_public_url("Boss Website Assets/About us/quote_bg_pattern.png") ?>');
      background-size: cover;
      background-position: center;
      background-repeat: no-repeat;
      padding: 100px 24px;
    }
    .edu-quote-wrap { margin: 0 auto; width: fit-content; max-width: 100%; text-align: left; position: relative; padding-bottom: 40px; transform: translateX(-100px); }
    .edu-quote-line { display: flex; align-items: flex-start; gap: 16px; }
    .edu-quote-icon { font-size: 60px; color: #000000; line-height: 1; font-family: Georgia; flex-shrink: 0; }
    .edu-quote { font-family: 'Fjalla One', sans-serif; font-size: clamp(32px, 5.5vw, 52px); font-weight: 400; color: #181F68; line-height: 1.3; margin-bottom: 0; text-transform: uppercase; }
    .edu-quote-section.visible .stagger-line {
      opacity: 1;
      transform: translateY(0);
    }
    .edu-quote-section.visible .stagger-line:nth-child(1) { transition-delay: 0.2s; }
    .edu-quote-section.visible .stagger-line:nth-child(3) { transition-delay: 0.4s; }
    .edu-attr { font-size: 18px; color: #000000; text-align: right; position: absolute; right: -160px; bottom: 0; margin-bottom: 0; }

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
    @media (max-width: 992px) {
      .track-metrics { grid-template-columns: repeat(2, 1fr); gap: 2rem; }
      .metric-card:nth-child(2)::before { display: none; }
    }
    .btn-metrics { 
      background: var(--gold-gradient); 
      color: var(--white); border: none; border-radius: 4px; padding: 12px 28px; font-size: 13.5px; font-weight: 600; font-family: var(--font-body); cursor: pointer; letter-spacing: 0.04em; transition: opacity var(--transition); 
    }
    .btn-metrics:hover { opacity: 0.9; }

    /* ── ACKNOWLEDGEMENTS ── */
    .ack-section { background: var(--white); padding: 100px 48px 80px 48px; min-height: 80vh; display: flex; flex-direction: column; justify-content: center; }
    .ack-inner { max-width: 1200px; margin: 0 auto; }
    .ack-header { text-align: center; margin-bottom: 60px; }
    .ack-header .section-eyebrow { text-align: center; color: var(--gold); text-transform: uppercase; font-weight: 600; letter-spacing: 0.05em; margin-bottom: 1.2rem; display: block; }
    .ack-header h2 { font-family: 'Fjalla One', sans-serif; font-size: clamp(32px, 4vw, 48px); font-weight: 400; color: #000000; margin-bottom: 1.2rem; text-transform: uppercase; }
    .ack-header p { font-family: 'Instrument Sans', sans-serif; font-size: 15px; color: #9A9A9A; max-width: 600px; margin: 0 auto; }
    .ack-carousel-wrap { overflow: hidden; padding-bottom: 24px; padding-top: 16px; margin-top: -16px; }
    .ack-carousel { display: flex; gap: 24px; transition: transform 0.4s ease; }
    .ack-card {
      flex: 0 0 calc(28% - 18px); min-width: 0;
      background: #fff;
      border: none;
      box-shadow: 0 0 0 1px rgba(13,27,42,0.1); /* Use box-shadow for border to avoid inset issues with ::after */
      border-radius: 12px;
      padding: 24px;
      display: flex;
      flex-direction: column;
      position: relative;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .ack-card:hover {
      transform: translateY(-8px);
      box-shadow: 0 12px 30px rgba(0,0,0,0.08);
    }
    .ack-card::after {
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
    .ack-issuer { font-family: 'Fjalla One', sans-serif; text-transform: capitalize; font-size: 14px; color: #666; font-weight: 400; letter-spacing: 0.05em; margin-bottom: 12px; padding-bottom: 12px; border-bottom: 1px solid rgba(0,0,0,0.06); }
    .ack-award { font-family: 'Fjalla One', sans-serif; font-size: 20px; font-weight: 400; color: #000; margin-bottom: 6px; text-transform: uppercase; line-height: 1.15; }
    .ack-year { font-family: 'Instrument Sans', sans-serif; font-size: 13px; font-weight: 700; background: linear-gradient(to right, #C69214 0%, #E6C200 35%, #C78207 75%, #D0A208 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; margin-bottom: 16px; display: inline-block; }
    .ack-img { width: 100%; aspect-ratio: 4/3; border-radius: 8px; margin-bottom: 16px; background: repeating-conic-gradient(rgba(0,0,0,0.04) 0% 25%, transparent 0% 50%) 0 0/16px 16px; }
    .ack-desc { font-family: 'Instrument Sans', sans-serif; font-size: 13px; color: #777; line-height: 1.5; margin-top: auto; }
    .carousel-nav { display: flex; gap: 16px; justify-content: center; margin-top: 40px; }
    .carousel-btn { width: 40px; height: 40px; border-radius: 50%; border: 1px solid rgba(0,0,0,0.1); background: #fff; color: #000; display: flex; align-items: center; justify-content: center; font-size: 20px; cursor: pointer; transition: all 0.3s ease; }
    .carousel-btn:hover { background: #000; color: #fff; border-color: #000; }

    /* ── MARAN QUOTE ── */
    .quote-band {
      background-image: url('<?= asset_public_url("Boss Website Assets/About us/quote_bg_pattern.png") ?>');
      background-size: cover;
      background-position: center;
      background-repeat: no-repeat;
      padding: 60px 0;
      display: flex;
      justify-content: center;
      align-items: center;
    }
    .quote-band-inner {
      max-width: 960px; margin: 0 auto;
      padding: 40px 24px;
      display: flex; align-items: flex-start; gap: 16px;
    }
    .quote-mark { font-size: 60px; color: #000000; line-height: 1; font-family: Georgia; flex-shrink: 0; margin-top: -8px; }
    .quote-text-wrap { flex: 1; }
    .quote-main { font-family: 'Fjalla One', sans-serif; font-size: clamp(32px, 5.5vw, 52px); font-weight: 400; color: #181F68; line-height: 1.3; margin-bottom: 24px; text-transform: uppercase; }
    .stagger-line {
      display: inline-block;
      opacity: 0;
      transform: translateY(20px);
      transition: opacity 0.8s ease, transform 0.8s ease;
    }
    .quote-band.visible .stagger-line {
      opacity: 1;
      transform: translateY(0);
    }
    .quote-band.visible .stagger-line:nth-child(1) { transition-delay: 0.2s; }
    .quote-band.visible .stagger-line:nth-child(3) { transition-delay: 0.4s; }
    .quote-band.visible .stagger-line:nth-child(5) { transition-delay: 0.6s; }
    .quote-attribution { font-size: 16px; color: #000; font-family: 'Instrument Sans', sans-serif; font-weight: 500; text-align: right; }

    /* ── SPORTS WING ── */
    .sports-section { background: #111827; padding: 80px 48px; }
    .sports-inner { max-width: 1120px; margin: 0 auto; }
    .sports-header { text-align: center; margin-bottom: 48px; }
    .sports-header .section-eyebrow { 
      background: var(--gold-gradient);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.1em;
      margin-bottom: 12px;
    }
    .sports-header h2 { font-family: 'Fjalla One', sans-serif; font-size: clamp(32px, 4vw, 48px); font-weight: 400; color: var(--white); margin-bottom: 16px; }
    .sports-header p { font-size: 15px; color: rgba(255,255,255,0.6); max-width: 600px; margin: 0 auto; line-height: 1.5; }
    
    .sports-carousel-container { position: relative; margin-bottom: 36px; }
    .sports-carousel-wrap { overflow: hidden; border-radius: 16px; }
    .sports-cards { display: flex; gap: 0; transition: transform 0.4s ease; }
    .sports-card {
      flex: 0 0 100%; min-width: 0;
      position: relative;
      aspect-ratio: 16/8;
      background: #1d2e42;
    }
    .sports-carousel-btn {
      width: 44px; height: 44px;
      background: rgba(255,255,255,0.2);
      backdrop-filter: blur(4px);
      -webkit-backdrop-filter: blur(4px);
      border: none; border-radius: 50%; cursor: pointer; color: #fff;
      display: flex; align-items: center; justify-content: center;
      font-size: 1.5rem;
      transition: all 0.3s ease;
    }
    .sports-carousel-btn:hover {
      background: #fff;
      color: var(--navy);
      transform: scale(1.1);
    }
    .sports-card-overlay { position: absolute; inset: 0; background: linear-gradient(to top, rgba(17,24,39,0.95) 0%, transparent 60%); }
    .sports-card-content { position: absolute; bottom: 0; left: 0; right: 0; padding: 40px; display: flex; justify-content: space-between; align-items: flex-end; }
    .sports-card-text { max-width: 600px; }
    .sports-card-name { font-family: 'Fjalla One', sans-serif; font-size: 36px; font-weight: 400; color: var(--white); margin-bottom: 8px; }
    .sports-card-desc { font-size: 14px; color: rgba(255,255,255,0.7); line-height: 1.5; }
    .sports-view-details { color: var(--white); font-weight: 600; font-size: 14px; text-decoration: none; display: flex; align-items: center; gap: 8px; font-family: 'Instrument Sans', sans-serif; }
    .sports-view-details:hover { 
      background: linear-gradient(to right, #C69214 0%, #E6C200 35%, #C78207 75%, #D0A208 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }
    .sports-desc-mobile { display: none; }
    @media (max-width: 768px) {
      .sports-card { aspect-ratio: 4/6; }
      .sports-card-overlay { background: linear-gradient(to top, rgba(17,24,39,0.6) 0%, transparent 60%); }
      .sports-card-content { flex-direction: column; align-items: flex-start; padding: 24px 24px 16px 24px; gap: 10px; }
      .sports-card-name { font-family: 'Fjalla One', sans-serif; font-size: 18px; font-weight: 400; margin-bottom: 0; }
      .sports-card-desc { font-family: 'Instrument Sans', sans-serif; font-size: 13px; font-weight: 400; color: rgba(255,255,255,0.7); line-height: 1.5; margin-bottom: 0; }
      .sports-view-details { font-size: 14px; font-weight: 600; color: #fff; align-self: flex-start; opacity: 1; }
      .sports-carousel-btn { background: #fff !important; color: #000 !important; width: 44px; height: 44px; display: flex; align-items: center; justify-content: center; border-radius: 50%; box-shadow: 0 4px 12px rgba(0,0,0,0.15); backdrop-filter: none; -webkit-backdrop-filter: none; }
      .sports-desc-desktop { display: none; }
      .sports-desc-mobile { display: inline; }
    }
    
    .sports-mini-stats { display: flex; width: max-content; margin: 0 auto 40px auto; background: #1a2332; border: 1px solid #2A2A2A; border-radius: 12px; overflow: hidden; }
    .sports-mini-stat { text-align: center; padding: 20px 50px; border-right: none; }
    .sports-mini-stat:last-child { border-right: none; }
    .sports-mini-stat .val { 
      font-family: 'Fjalla One', sans-serif; 
      font-size: 20px; 
      font-weight: 400; 
      background: linear-gradient(to right, #C69214 0%, #E6C200 35%, #C78207 75%, #D0A208 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      margin-bottom: 2px; 
    }
    .sports-mini-stat .lbl { font-size: 10px; color: rgba(255,255,255,0.5); font-weight: 500; text-transform: capitalize; }
    
    .sports-divider { border: none; border-top: 1px solid #2A2A2A; margin: 0 auto 40px auto; width: 100%; }
    
    .facilities-header { text-align: center; margin-bottom: 40px; }
    .facilities-header h3 { font-family: 'Fjalla One', sans-serif; font-size: 32px; font-weight: 400; color: var(--white); margin-bottom: 8px; }
    .facilities-header p { font-size: 14px; color: rgba(255,255,255,0.5); }
    .facilities-grid { display: flex; width: max-content; margin: 0 auto; }
    .facility-stat { padding: 12px 40px; text-align: center; position: relative; }
    .facility-stat:not(:last-child)::after { content: ''; position: absolute; right: 0; top: 25%; bottom: 25%; width: 1px; background: rgba(255,255,255,0.05); }
    .facility-stat img { width: 32px; height: 32px; margin-bottom: 16px; object-fit: contain; }
    .facility-stat .val { 
      font-family: 'Fjalla One', sans-serif; 
      font-size: 36px; 
      font-weight: 400; 
      background: linear-gradient(to right, #C69214 0%, #E6C200 35%, #C78207 75%, #D0A208 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      line-height: 1; 
      margin-bottom: 8px; 
    }
    .facility-stat .lbl { font-size: 12px; color: rgba(255,255,255,0.5); font-weight: 500; }

    /* ── BEYOND PARLIAMENT ── */
    .beyond-section { background: var(--white); padding: 72px 48px; border-bottom: none; }
    .beyond-inner { max-width: 1120px; margin: 0 auto; }
    .beyond-header { text-align: center; margin-bottom: 36px; }
    .beyond-header h2 { font-family: 'Fjalla One', sans-serif; font-size: clamp(32px, 4vw, 48px); font-weight: 400; color: #000000; margin-bottom: 1.2rem; text-transform: uppercase; }
    .beyond-header p { font-family: 'Instrument Sans', sans-serif; font-size: 15px; color: #9A9A9A; max-width: 600px; margin: 0 auto; }
    .beyond-carousel-wrap { overflow: hidden; }
    .beyond-carousel { display: flex; gap: 20px; transition: transform 0.4s ease; }
    .beyond-card { flex: 0 0 calc(40% - 14px); min-width: 0; overflow: hidden; position: relative; cursor: pointer; padding: 0; background: transparent !important; border: none !important; box-shadow: none !important; border-radius: 16px; }
    .beyond-img { width: 100%; aspect-ratio: 4/3; background: repeating-conic-gradient(#e0dbd0 0% 25%, #d0cab8 0% 50%) 0 0/20px 20px; position: relative; }
    .beyond-badge { position: absolute; top: 16px; right: 16px; background: rgba(13,27,42,0.4); border: 1px solid rgba(255,255,255,0.2); backdrop-filter: blur(4px); color: var(--white); font-size: 11px; font-weight: 500; padding: 4px 12px; border-radius: 20px; }
    .beyond-card-body { position: absolute; bottom: 0; left: 0; right: 0; padding: 40px 24px 24px 24px; background: linear-gradient(to top, rgba(0,0,0,0.85) 0%, rgba(0,0,0,0.6) 40%, transparent 100%); pointer-events: none; }
    .beyond-card-title { font-family: var(--font-body); font-size: 20px; font-weight: 700; color: #ffffff; margin-bottom: 6px; letter-spacing: 0.02em; }
    .beyond-card-sub { font-size: 13px; color: rgba(255,255,255,0.7); }

    /* ── MURASOLI LEGACY ── */
    .legacy-section { background: #ffffff; padding: 72px 10vw; }
    .legacy-header { text-align: center; margin-bottom: 60px; max-width: 600px; margin-left: auto; margin-right: auto; }
    .legacy-header .section-eyebrow { margin-bottom: 8px; display: block; }
    .legacy-header h2 { font-family: 'Fjalla One', sans-serif; font-size: clamp(32px, 4vw, 48px); font-weight: 400; color: #000000; margin-bottom: 1.2rem; text-transform: uppercase; }
    .legacy-header .tagline { font-family: 'Instrument Sans', sans-serif; font-size: 15px; color: #9A9A9A; max-width: 600px; margin: 0 auto; }
    .legacy-inner { max-width: 1120px; margin: 0 auto; display: grid; grid-template-columns: 1fr 1fr; gap: 72px; align-items: flex-start; }
    .legacy-text p { font-size: 14px; color: var(--text-mid); line-height: 1.8; margin-bottom: 18px; }
    .legacy-photo-col { }
    .legacy-photo-wrap { border-radius: 12px; overflow: hidden; aspect-ratio: 1/1; background: repeating-conic-gradient(#e0dbd0 0% 25%, #d0cab8 0% 50%) 0 0/20px 20px; position: relative; margin-bottom: 24px; }
    .legacy-photo-overlay { position: absolute; bottom: 0; left: 0; right: 0; background: linear-gradient(to top, rgba(0,0,0,0.6) 0%, transparent 100%); padding: 40px 18px 24px 18px; text-align: center; }
    .legacy-years { font-family: 'Fjalla One', sans-serif; font-size: 36px; font-weight: 400; color: var(--white); }
    .legacy-meta-box { display: flex; justify-content: space-between; align-items: center; padding: 18px 24px; border: 1px solid rgba(0,0,0,0.08); border-radius: 4px; margin-bottom: 12px; background: #fff; }
    .legacy-meta-box .lbl { font-size: 13px; color: var(--text-mid); }
    .legacy-meta-box .val { font-size: 13px; color: #C69214; font-weight: 500; }

    /* ── VIDEO PLACEHOLDER ── */
    .video-placeholder-section {
      width: 100%;
      min-height: 100vh;
      padding: 60px 24px;
      display: flex;
      align-items: center;
      justify-content: center;
      background-color: #ffffff;
      background-image: 
        linear-gradient(45deg, #f4f4f4 25%, transparent 25%, transparent 75%, #f4f4f4 75%, #f4f4f4),
        linear-gradient(45deg, #f4f4f4 25%, transparent 25%, transparent 75%, #f4f4f4 75%, #f4f4f4);
      background-size: 80px 80px;
      background-position: 0 0, 40px 40px;
    }
    .video-quote-block {
      max-width: 800px;
      display: flex;
      gap: 24px;
      align-items: flex-start;
    }
    .video-quote-icon {
      flex: 0 0 32px;
      margin-top: 4px;
    }
    .video-quote-icon svg {
      width: 32px;
      height: 32px;
      fill: #000;
    }
    .video-quote-content h3 {
      font-family: 'Fjalla One', sans-serif;
      font-size: clamp(22px, 4vw, 32px);
      margin: 0 0 16px 0;
      line-height: 1.3;
      color: #000;
      letter-spacing: 0.5px;
    }
    .video-quote-author {
      text-align: right;
      font-family: 'Instrument Sans', sans-serif;
      font-weight: 700;
      font-size: 14px;
      color: #000;
    }
    @media (max-width: 600px) {
      .video-placeholder-section { min-height: 450px; }
      .video-quote-block { padding: 0; gap: 16px; }
      .video-quote-icon { flex: 0 0 24px; margin-top: 2px; }
      .video-quote-icon svg { width: 24px; height: 24px; }
    }

    /* ── VOICES / TESTIMONIALS ── */
    .voices-section {
      background: #ffffff;
      padding: 6rem 5%;
      border-top: none;
      min-height: 80vh;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }
    .voices-inner { max-width: 1200px; margin: 0 auto; width: 100%; }
    .voices-header { text-align: center; margin-bottom: 3rem; }
    .voices-header h2 { font-family: 'Fjalla One', sans-serif; font-size: clamp(32px, 4vw, 48px); font-weight: 400; color: #000000; margin-bottom: 1.2rem; text-transform: uppercase; }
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
      border-color: #C9902B;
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
    .voice-card:hover .voice-play { background: var(--gold-gradient); border: none; transform: scale(1.1); }
    .voice-play svg { width: 18px; height: 18px; fill: var(--white); margin-left: 3px; }
    .voice-name { font-family: 'Instrument Sans', sans-serif; font-size: 1.05rem; font-weight: 700; color: var(--navy); margin: 0 0 4px; }
    .voice-location { 
      font-family: 'Instrument Sans', sans-serif;
      font-size: 0.85rem; 
      background: var(--gold-gradient);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      font-weight: 700; 
      margin-bottom: 4px; 
      display: inline-block;
    }
    .voice-quote { font-family: 'Fjalla One', sans-serif; font-size: 18px; color: var(--text-mid); line-height: 1.6; font-style: normal; }

    /* ── CTA FINAL ── */
    .cta-final {
      background: #ffffff;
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
    .cta-final h2 { font-family: 'Fjalla One', sans-serif; font-size: clamp(32px, 4vw, 48px); font-weight: 400; color: #000000; margin-bottom: 1.2rem; text-transform: uppercase; }
    .cta-final p { font-family: 'Instrument Sans', sans-serif; font-size: 15px; color: #9A9A9A; max-width: 600px; margin: 0 auto 28px; }
    .cta-buttons { display: flex; gap: 14px; justify-content: center; flex-wrap: wrap; }
    .btn-primary { 
      background: var(--gold-gradient); 
      color: var(--white); border: none; border-radius: 4px; padding: 13px 28px; font-size: 14px; font-weight: 600; font-family: var(--font-body); cursor: pointer; transition: background var(--transition); 
      text-decoration: none; display: inline-block; text-align: center;
    }
    .btn-primary:hover { opacity: 0.9; }
    .btn-secondary { background: none; color: var(--navy); border: 1px solid #0D1B2A; border-radius: 4px; padding: 13px 28px; font-size: 14px; font-weight: 600; font-family: var(--font-body); cursor: pointer; transition: border-color var(--transition), color var(--transition); text-decoration: none; display: inline-block; text-align: center; }
    .btn-secondary:hover { background: #0D1B2A; color: #ffffff; }

    /* ── FOOTER ── */
    /* ── ANIMATIONS ── */
    @keyframes fadeUp { from { opacity: 0; transform: translateY(18px); } to { opacity: 1; transform: translateY(0); } }
    .fade-up { opacity: 0; }
    .fade-up.visible { animation: fadeUp 0.55s ease forwards; }
    .delay-1 { animation-delay: 0.1s; }
    .delay-2 { animation-delay: 0.22s; }
    .delay-3 { animation-delay: 0.34s; }

    /* ── HERO ENTRANCE CHOREOGRAPHY ── */
    @keyframes heroClipReveal {
      0%   { opacity: 1; clip-path: inset(0 100% 0 0); }
      100% { opacity: 1; clip-path: inset(0 0% 0 0); }
    }
    @keyframes heroPhotoRise {
      from { opacity: 0; transform: translateY(60px) scale(0.95); }
      to   { opacity: 1; transform: translateY(0) scale(1); }
    }
    @keyframes heroSlideFromLeft {
      from { opacity: 0; transform: translateX(-40px); }
      to   { opacity: 1; transform: translateX(0); }
    }
    @keyframes heroSlideFromRight {
      from { opacity: 0; transform: translateX(40px); }
      to   { opacity: 1; transform: translateX(0); }
    }

    /* Container override — no default fadeUp on hero wrapper */
    .hero-entrance.fade-up,
    .hero-entrance.fade-up:not(.visible) {
      opacity: 1;
      transform: none;
    }
    .hero-entrance.fade-up.visible {
      animation: none;
    }

    /* Children hidden until entrance triggers */
    .hero-entrance .about-eyebrow,
    .hero-entrance .about-name,
    .hero-entrance .about-bio,
    .hero-entrance .about-photo-col,
    .hero-entrance .about-stats-left,
    .hero-entrance .about-stats-right {
      opacity: 0;
      will-change: transform, opacity;
    }

    /* 1 · Eyebrow — fade up */
    .hero-entrance.visible .about-eyebrow {
      animation: fadeUp 0.5s ease forwards;
    }

    /* 2 · Name — clip reveal left → right */
    .hero-entrance.visible .about-name {
      animation: heroClipReveal 0.7s cubic-bezier(0.16, 1, 0.3, 1) forwards;
      animation-delay: 0.2s;
    }

    /* 3 · Bio paragraphs — staggered fade up */
    .hero-entrance.visible .about-bio {
      animation: fadeUp 0.55s ease forwards;
      animation-delay: 0.5s;
    }
    .hero-entrance.visible .about-bio + .about-bio {
      animation-delay: 0.65s;
    }

    /* 4 · Photo — rise up with subtle scale */
    .hero-entrance.visible .about-photo-col {
      animation: heroPhotoRise 0.9s cubic-bezier(0.16, 1, 0.3, 1) forwards;
      animation-delay: 0.4s;
    }

    /* 5 · Stats — slide in from sides */
    .hero-entrance.visible .about-stats-left {
      animation: heroSlideFromLeft 0.7s cubic-bezier(0.16, 1, 0.3, 1) forwards;
      animation-delay: 0.8s;
    }
    .hero-entrance.visible .about-stats-right {
      animation: heroSlideFromRight 0.7s cubic-bezier(0.16, 1, 0.3, 1) forwards;
      animation-delay: 0.9s;
    }

    /* Reduced motion — show everything immediately */
    @media (prefers-reduced-motion: reduce) {
      .hero-entrance .about-eyebrow,
      .hero-entrance .about-name,
      .hero-entrance .about-bio,
      .hero-entrance .about-photo-col,
      .hero-entrance .about-stats-left,
      .hero-entrance .about-stats-right {
        opacity: 1 !important;
        transform: none !important;
        clip-path: none !important;
        animation: none !important;
      }
    }

    /* ── RESPONSIVE ── */
    @media (max-width: 960px) {
      .sports-header h2 { font-size: clamp(18px, 6.8vw, 36px) !important; white-space: nowrap; letter-spacing: -1.5px; width: 100vw; margin: 0 0 12px 0; position: relative; left: 50%; transform: translateX(-50%); text-align: center; display: block; }
      .sports-header { margin-bottom: 24px; }
      nav { height: 70px; }
      .nav-links, .nav-right { display: none; }
      .nav-hamburger { display: flex; }
      .about-photo-wrap { max-width: 100%; aspect-ratio: 4/3; }
      .oath-section, .education-section, .ack-section, .beyond-section, .legacy-section, .voices-section, .cta-final, .sports-section { padding: 48px 24px; }
      .oath-section { padding-bottom: 24px; }
      .timeline-inner { padding: 0 24px; }
      .timeline { grid-template-columns: 20px 1fr; }
      .timeline-left { display: none; }
      .timeline-right { grid-column: 2; }
      .tl-item.right { padding-left: 20px; }
      .timeline-line { grid-column: 1; }
      .tc-visual { margin: 0 auto; }
      .edu-grid { grid-template-columns: 1fr; gap: 32px; padding-left: 0; }
      .edu-item { 
        border-bottom: none; 
        display: grid;
        grid-template-columns: auto 1fr;
        column-gap: 16px;
        row-gap: 4px;
        align-items: start;
      }
      .edu-num {
        grid-column: 1;
        grid-row: 1 / 4;
        font-size: 26px;
        background: none;
        -webkit-text-fill-color: initial;
        color: #b3b3b3;
        font-family: 'Fjalla One', sans-serif;
        line-height: 0.9;
        margin: 0;
      }
      .edu-cat { grid-column: 2; grid-row: 1; margin-bottom: 0; }
      .edu-degree { grid-column: 2; grid-row: 2; margin-bottom: 0; }
      .edu-inst { grid-column: 2; grid-row: 3; margin-bottom: 0; }
      .edu-quote-wrap { transform: translateX(0); width: 100%; padding-bottom: 24px; }
      .edu-quote-line { gap: 12px; }
      .edu-quote-icon { font-size: 44px; }
      .edu-quote { font-size: clamp(20px, 6vw, 26px); }
      .edu-attr { position: static; text-align: right; margin-top: 24px; }

      .track-metrics { 
        grid-template-columns: repeat(2, 1fr) !important; 
        gap: 2.5rem 0 !important; 
        padding-top: 1rem;
      }
      .track-metrics .metric-card {
        padding: 0;
      }
      .track-metrics .metric-num { 
        font-size: clamp(2.2rem, 8vw, 3.5rem) !important; 
        margin-bottom: 0.2rem;
      }
      .track-metrics .metric-label { 
        font-size: clamp(0.75rem, 3vw, 0.95rem) !important; 
        white-space: nowrap; 
        margin-bottom: 0.2rem;
      }
      .track-metrics .metric-note { 
        font-size: clamp(0.6rem, 2.5vw, 0.85rem) !important; 
        white-space: nowrap; 
      }
      .metric-card::before { display: none !important; }
      .track-metrics > div:nth-child(odd) { 
        padding: 0 2vw;
        border-right: 1px solid #EAEAEA !important; 
      }
      .track-metrics > div:nth-child(even) { 
        padding: 0 2vw;
      }

      .sports-cards { grid-template-columns: 1fr; }
      
      .sports-mini-stats { width: 100%; justify-content: space-evenly; padding: 24px 0; }
      .sports-mini-stat { padding: 0; flex: 1; }
      .sports-divider { display: none; }
      
      .facilities-header { padding: 0 16px; }
      .facilities-grid { display: grid; grid-template-columns: repeat(2, 1fr); width: 100%; row-gap: 16px; }
      .facility-stat { padding: 16px 8px; border: none !important; }
      .facility-stat::after { display: none !important; }
      .facility-stat:nth-child(odd)::after { display: block !important; content: ''; position: absolute; right: 0; top: 20%; bottom: 20%; width: 1px; background: rgba(255,255,255,0.1); }
      .ack-carousel-wrap, .beyond-carousel-wrap, .voices-carousel-wrap {
        overflow-x: auto;
        scroll-snap-type: x mandatory;
        padding-bottom: 24px;
        -ms-overflow-style: none;
        scrollbar-width: none;
        scroll-behavior: smooth;
        -webkit-overflow-scrolling: touch;
      }
      .ack-carousel-wrap::-webkit-scrollbar, .beyond-carousel-wrap::-webkit-scrollbar, .voices-carousel-wrap::-webkit-scrollbar { display: none; }
      .ack-carousel, .beyond-carousel, .voices-carousel {
        transform: none !important;
        transition: none !important;
      }
      
      .legacy-section { background: rgba(255, 255, 255, 1) !important; padding: 48px 24px !important; }
      .legacy-header { margin-bottom: 24px !important; }
      .legacy-header .section-eyebrow { color: #D0A208 !important; font-weight: 600 !important; text-transform: uppercase !important; font-size: 13px !important; margin-bottom: 8px !important; letter-spacing: 0.5px !important; }
      .legacy-header h2 { font-size: clamp(18px, 6.5vw, 24px) !important; white-space: nowrap !important; margin-bottom: 1.2rem !important; color: #000 !important; }
      .legacy-header .tagline { font-size: 15px !important; line-height: 1.4 !important; color: #888 !important; }
      .legacy-inner { display: flex !important; flex-direction: column-reverse !important; gap: 16px !important; }
      .legacy-meta-box { border: 1px solid #E2E2E2 !important; border-radius: 4px !important; margin-bottom: 12px !important; }
      .legacy-meta-box:last-child { margin-bottom: 0 !important; }
      .legacy-photo-wrap { border-radius: 8px !important; width: 100% !important; margin-bottom: 12px !important; }
      .legacy-photo-col { width: 100% !important; margin: 0 !important; }
      .ack-card, .beyond-card, .voice-card { flex: 0 0 85%; scroll-snap-align: center; }
      .footer-inner { grid-template-columns: 1fr 1fr; gap: 28px; padding: 0 24px 40px; }
      .footer-bottom { padding: 16px 24px; }
      .quote-band { padding: 48px 0; }
      .quote-band-inner { padding: 0 24px; flex-direction: row; gap: 16px; align-items: flex-start; }
      .quote-main { font-size: clamp(20px, 6vw, 26px); }
      .cta-final { padding: 56px 24px 80px 24px; display: flex; flex-wrap: wrap; justify-content: center; }
      .cta-faces { display: flex !important; position: static; transform: none; width: 50%; justify-content: center; margin-bottom: 24px; padding: 0; }
      .face-illustration { width: 100%; max-width: 220px; height: auto; object-fit: contain; opacity: 1; margin: 0 auto; transform: scale(1.2); transform-origin: bottom center; }
      .cta-final-inner { width: 100%; order: 3; }
      .cta-buttons { flex-direction: column; width: 100%; gap: 16px; }
      .cta-buttons button { width: 100%; padding: 16px; font-size: 16px; }
      .voices-section { border-top: none !important; }
      .voice-name { font-family: 'Instrument Sans', sans-serif !important; }
      .voice-location { font-family: 'Instrument Sans', sans-serif !important; }
      .voice-quote { font-family: 'Fjalla One', sans-serif !important; font-style: normal !important; font-size: 17px !important; }
      .about-bio { text-align: center; }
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
<?php seo_render_gtm_noscript(); ?>
<?php seo_render_fb_pixel_noscript(); ?>

<?php $activePage = 'about'; require __DIR__ . '/includes/partials/header.php'; ?>

<!-- ABOUT HERO -->
<section class="about-hero about-section" id="about-page-top">
  <div class="about-hero-inner">
    <div class="about-visual-stats fade-up hero-entrance">
      <div class="about-header-content">
        <p class="about-eyebrow">About</p>
        <h1 class="about-name">Thiru Dayanidhi<br class="mobile-br"> Maran</h1>
        <p class="about-bio">Dayanidhi Maran is one of India's most dynamic parliamentarians, having served as a two-time Union Minister and a five-time Member of Parliament from Chennai Central . His career spans over two decades of transformative public service.</p>
        <p class="about-bio">As the Union Minister of Communications and IT, he catalysed India's telecom revolution, bringing affordable mobile connectivity to millions. As Textiles Minister, he revitalised India's textile heritage while modernising the industry.</p>
      </div>

      <div class="about-stats-left">
        <div class="about-stat">
          <div class="val" data-count="4" data-suffix="×">4×</div>
          <div class="lbl">Elected MP</div>
        </div>
        <div class="about-stat">
          <div class="val" data-count="20" data-suffix="+">20+</div>
          <div class="lbl">Years of Service</div>
        </div>
      </div>

      <div class="about-photo-col">
        <div class="about-photo-wrap">

          <img src="<?= asset_public_url('Boss Website Assets/About us/boss_about.png') ?>" alt="Thiru Dayanidhi Maran" style="position:relative; z-index:2;">

        </div>
      </div>

      <div class="about-stats-right">
        <div class="about-stat">
          <div class="val" data-count="2" data-suffix="×">2×</div>
          <div class="lbl">Union Minister</div>
        </div>
        <div class="about-stat">
          <div class="val" data-count="15" data-suffix=" L">15 L</div>
          <div class="lbl">Citizens Served</div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- OATH -->
<section class="oath-section" id="oath-section">
  <div class="oath-inner">
    <p class="oath-eyebrow">For the Nation</p>
    <h2 class="oath-label">Oath</h2>
    
    <div class="oath-container">
      <p class="oath-text" id="oath-text">
        “I, Dayanidhi Maran, having been elected a member of the House of the People, solemnly affirm that I will bear true faith and allegiance to the Constitution of India as by law established, that I will uphold the sovereignty and integrity of India and that I will faithfully discharge the duty upon which I am about to enter”
      </p>
    </div>

    <div class="oath-footer">
      <p class="oath-attr">- Thiru Dayanidhi Maran</p>
      <p class="oath-sub">Member of Parliament (18th Lok Sabha)</p>
      <div class="oath-signature" style="margin-top: 30px; text-align: center;">
        <img src="<?= asset_public_url('Boss Website Assets/About us/signature.png') ?>" alt="Signature" style="max-width: 160px; width: 35%; height: auto;">
      </div>
    </div>
  </div>
</section>

<!-- JOURNEY / TIMELINE -->
<section class="timeline-section" id="journey">
  <div class="timeline-sticky-wrap">
    <div class="timeline-inner">
      <div class="timeline-header fade-up">
        <h2>A Life of Public Service</h2>
      </div>

      <!-- Desktop Nav -->
      <div class="timeline-nav-wrap fade-up delay-1">
        <div class="timeline-nav-line"></div>
        <div class="timeline-nav-items" id="timelineNav">
          <!-- Generated by JS -->
        </div>
      </div>

      <!-- Mobile Nav -->
      <div class="timeline-mobile-nav fade-up delay-1">
        <button class="tm-nav-btn" onclick="navTimeline(-1)">‹</button>
        <span class="tm-current-year" id="mobileYearDisplay">1980</span>
        <button class="tm-nav-btn" onclick="navTimeline(1)">›</button>
      </div>

      <!-- Content Display -->
      <div class="timeline-track-wrap fade-up delay-2">
        <div class="timeline-track" id="timelineTrack">
          <!-- Generated by JS -->
        </div>
      </div>
    </div>
  </div>
</section>

<!-- EDUCATION -->
<section class="education-section fade-up">
  <h2 style="font-family:'Fjalla One',sans-serif;font-size:clamp(10px,1vw,12px);font-weight:200;color:#0d1b2a;margin-bottom:8px;text-transform:uppercase;letter-spacing:0px">Education</h2>
  <p class="edu-sub">A well read and learned professional who believes education just doesn't stop with campuses.</p>
  <div class="edu-separator"></div>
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
  <div class="edu-separator" style="margin-bottom: 0;"></div>
  <div style="height: 40px;" class="hide-on-mobile"></div>
</section>

<!-- QUOTE SECTION WITH PATTERN -->
<section class="edu-quote-section fade-up">
  <div class="edu-quote-wrap">
    <div class="edu-quote-line">
      <div class="edu-quote-icon">❝</div>
      <p class="edu-quote desktop-quote">
        <span class="stagger-line">Education is Not Preparation for Life,</span><br>
        <span class="stagger-line">Education is Life Itself</span>
      </p>
      <p class="edu-quote mobile-quote">
        <span class="stagger-line">Education is Not Preparation</span><br>
        <span class="stagger-line">for Life, Education is Life</span><br>
        <span class="stagger-line">Itself</span>
      </p>
    </div>
    <p class="edu-attr">– Dayanidhi Maran</p>
  </div>
</section>

<!-- TRACK RECORD 
<section id="track-record" class="fade-up">
  <div class="section-header">
    <span class="section-eyebrow">Parliament Record</span>
    <h2 class="section-title">Track Record</h2>
    <p class="section-sub">Transparent. Consistent. Impactful.</p>
  </div>
  <div class="track-tabs">
    <button class="track-tab active" onclick="switchTab(this,'term1')"><span class="tab-text">2024 - Present</span></button>
    <button class="track-tab" onclick="switchTab(this,'term2')"><span class="tab-text">2019 - 2024</span></button>
    <button class="track-tab" onclick="switchTab(this,'term3')"><span class="tab-text">2009 - 2014</span></button>
    <button class="track-tab" onclick="switchTab(this,'term4')"><span class="tab-text">2004 - 2009</span></button>
  </div>
  <div class="track-metrics" id="track-metrics">
    <div class="metric-card">
      <span class="metric-num" data-target="87">87</span><span class="metric-num">%</span>
      <span class="metric-label">Attendance Rate</span>
      <span class="metric-note">Top 15% nationally</span>
    </div>
    <div class="metric-card">
      <span class="metric-num" data-target="214">214</span>
      <span class="metric-label">Questions raised</span>
      <span class="metric-note">Above session average</span>
    </div>
    <div class="metric-card">
      <span class="metric-num" data-target="38">38</span>
      <span class="metric-label">Debates Participated</span>
      <span class="metric-note">17th + 18th Lok Sabha</span>
    </div>
    <div class="metric-card">
      <span class="metric-num" data-target="12">12</span>
      <span class="metric-label">Bills Supported</span>
      <span class="metric-note">Across committees</span>
    </div>
  </div>
</section>
-->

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
            $imgStyle = $aimg !== '' ? 'background-image:url(\'' . htmlspecialchars($aimg, ENT_QUOTES, 'UTF-8') . '\');background-size:cover;background-position:center;' : '';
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
    <div class="quote-mark">❝</div>
    <div class="quote-text-wrap">
      <p class="quote-main desktop-quote">
        <span class="stagger-line">Development is not a promise you make before an</span><br>
        <span class="stagger-line">election. It is an account you must be ready to</span><br>
        <span class="stagger-line">render after it.</span>
      </p>
      <p class="quote-main mobile-quote">
        <span class="stagger-line">Development is not a promise you make before an election.</span><br>
        <span class="stagger-line">It is an account you must</span><br>
        <span class="stagger-line">be ready to render</span><br>
        <span class="stagger-line">after it.</span>
      </p>
      <p class="quote-attribution">- Dayanidhi Maran, Parliament Session, 2023</p>
    </div>
  </div>
</div>

<!-- SPORTS WING -->
<section id="sports" class="sports-section fade-up">
  <div class="sports-inner">
    <div class="sports-header">
      <p class="section-eyebrow">Dmk Sports Development Wing</p>
      <h2>Built to Win, Built for Everyone.</h2>
      <p>
        <span class="sports-desc-desktop">Sport builds discipline, ambition, and community.<br>Join the DMK Sports Development Wing in it's efforts to make sports &amp;<br>infrastructure more accessible to all.</span>
        <span class="sports-desc-mobile">Sport builds discipline, ambition, and community.<br>Join the DMK Sports Development Wing in it's efforts to make sports &amp; infrastructure more accessible to all.</span>
      </p>
    </div>
    <div class="sports-carousel-container">
      <button class="sports-carousel-btn" id="sportsPrev" style="position: absolute; left: 24px; top: 50%; transform: translateY(-50%); z-index: 10;">‹</button>
      <button class="sports-carousel-btn" id="sportsNext" style="position: absolute; right: 24px; top: 50%; transform: translateY(-50%); z-index: 10;">›</button>
      <div class="sports-carousel-wrap">
        <div class="sports-cards" id="sportsCarousel">
          <?php foreach ($abSports as $sc):
              $sim = cms_media_img($sc);
              $excerpt = (string) ($sc['excerpt'] ?? '');
              $excerpt = str_replace(
                  'Building a healthier, stronger Chennai Central  through sports development and youth empowerment programs', 
                  '<span class="sports-desc-desktop">Building a healthier, stronger Chennai Central  through sports<br>development and youth empowerment programs</span><span class="sports-desc-mobile">Building a healthier, stronger Chennai Central  through<br>sports development and youth empowerment programs</span>', 
                  $excerpt
              );
          ?>
          <div class="sports-card">
            <?php if ($sim !== ''): ?>
              <img src="<?= h($sim) ?>" alt="<?= h($sc['title']) ?>" style="width:100%;height:100%;object-fit:cover;position:absolute;inset:0;">
            <?php endif; ?>
            <div class="sports-card-overlay"></div>
            <div class="sports-card-content">
              <div class="sports-card-text">
                <p class="sports-card-name"><?= h($sc['title']) ?></p>
                <p class="sports-card-desc"><?= $excerpt ?></p>
              </div>
              <a href="contact-us.php" class="sports-view-details">View details →</a>
            </div>
          </div>
          <?php endforeach; ?>
          <?php if (!$abSports): ?>
          <div class="sports-card"><div class="sports-card-overlay"></div><div class="sports-card-content"><div class="sports-card-text"><p class="sports-card-name">Sports Wing</p><p class="sports-card-desc"><a href="<?= h(site_url('admin/manage_sports_wing.php')) ?>" style="color:rgba(255,255,255,0.9);">Add cards in Admin</a></p></div></div></div>
          <?php endif; ?>
        </div>
      </div>
    </div>
    <div class="sports-mini-stats">
      <div class="sports-mini-stat"><div class="val">180<span style="font-size: 0.6em; vertical-align: top; margin-left: 2px;">+</span></div><div class="lbl">Annual Intake</div></div>
      <div class="sports-mini-stat"><div class="val">6</div><div class="lbl">Tournaments</div></div>
      <div class="sports-mini-stat"><div class="val">Pro</div><div class="lbl">Coaching</div></div>
    </div>
    <hr class="sports-divider">
    <div class="facilities-header">
      <h3>Facilities built for the game</h3>
      <p>Infrastructure that outlasts any tenure.</p>
    </div>
    <div class="facilities-grid">
      <div class="facility-stat">
        <img src="<?= asset_public_url('Boss Website Assets/About us/stadium-icon.svg') ?>" alt="Stadium">
        <div class="val">4</div><div class="lbl">Stadiums Upgraded</div>
      </div>
      <div class="facility-stat">
        <img src="<?= asset_public_url('Boss Website Assets/About us/groups-icon.svg') ?>" alt="Grounds">
        <div class="val">11</div><div class="lbl">Grounds Developed</div>
      </div>
      <div class="facility-stat">
        <img src="<?= asset_public_url('Boss Website Assets/About us/floodlit-icon.svg') ?>" alt="Floodlit">
        <div class="val">8</div><div class="lbl">Floodlit Facilities</div>
      </div>
      <div class="facility-stat">
        <img src="<?= asset_public_url('Boss Website Assets/About us/individuals-icon.svg') ?>" alt="Individuals">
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
            $bimg = $bim !== '' ? 'background-image:url(\'' . htmlspecialchars($bim, ENT_QUOTES, 'UTF-8') . '\');background-size:cover;background-position:center;' : '';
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
<section id="legacy" class="legacy-section fade-up">
  <div class="legacy-header">
    <p class="section-eyebrow">The Foundation</p>
    <h2>The Murasoli Maran Legacy</h2>
    <p class="tagline">The man who built the foundation Dayanidhi Maran continues to raise.</p>
  </div>
  <div class="legacy-inner">
    <div class="legacy-text">
      <p>Murasoli Maran served as a Cabinet Minister under three Prime Ministers and was the voice of the DMK in Delhi for over 30 years. He was one of the most powerful voices in national politics, known for his intellectual rigour and uncompromising advocacy for his people. His fierce stand against the first-world countries and their one sided demands at WTO Doha, helped secure and safegaurd the rights of not just India, but all developing nations.</p>
      <p>As a journalist and editor, he shaped public opinion with the same force he brought to Parliament.  As a screenwriter and film-maker, he used the celluloid to pose questions to the conscience of the masses. A multi-talented individual who used all of his energies for progressing the Dravidian vision, his legacy in policy making helped lay the groundwork for modern India's technological revolution and manufacturing surge.</p>
    </div>
    <div class="legacy-photo-col">
      <div class="legacy-photo-wrap">
        <div class="legacy-photo-overlay">
          <div class="legacy-years">1934 – 2003</div>
        </div>
      </div>
      <div class="legacy-meta-box"><span class="lbl">Active Years</span><span class="val">1967 - 2003</span></div>
      <div class="legacy-meta-box"><span class="lbl">Cabinet Minister</span><span class="val">3 Prime Ministers</span></div>
    </div>
  </div>
</section>

<!-- VIDEO PLACEHOLDER -->
<section class="video-placeholder-section fade-up">
  <div class="video-quote-block">
    <div class="video-quote-icon">
      <svg viewBox="0 0 24 24"><path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z"/></svg>
    </div>
    <div class="video-quote-content">
      <h3>“Speak for the people. Not just when they ask - but before they know they need someone to.”</h3>
      <div class="video-quote-author">- Murasoli Maran</div>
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
            $vbg = $vim !== '' ? 'background-image:url(\'' . htmlspecialchars($vim, ENT_QUOTES, 'UTF-8') . '\');background-size:cover;background-position:center;' : '';
        ?>
        <div class="voice-card">
          <div class="voice-video" style="<?= $vbg ?>"><div class="voice-play"><svg viewBox="0 0 24 24"><polygon points="5,3 19,12 5,21"/></svg></div></div>
          <div class="voice-name"><?= h($v['title']) ?></div>
          <div class="voice-location"><?= h((string) ($v['subtitle'] ?? '')) ?></div>
          <div class="voice-quote"><?= h((string) ($v['excerpt'] ?? $v['body'] ?? '')) ?></div>
        </div>
        <?php endforeach; ?>
        <?php if (!$abVoices): ?>
        <div class="voice-card">
          <div class="voice-video"><div class="voice-play"><svg viewBox="0 0 24 24"><polygon points="5,3 19,12 5,21"/></svg></div></div>
          <div class="voice-name">Admin</div>
          <div class="voice-location">—</div>
          <div class="voice-quote">Add voices and short descriptions in <a href="<?= h(site_url('admin/manage_voices_trust.php')) ?>">Admin</a></div>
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
    <picture>
      <source media="(max-width: 960px)" srcset="<?= asset_public_url('Boss Website Assets/About us/murasoli maran art-mobile.svg') ?>">
      <img src="<?= asset_public_url('Boss Website Assets/About us/Murasoli Maran art.png') ?>" alt="Murasoli Maran art" class="face-illustration">
    </picture>
  </div>
  <div class="cta-final-inner">
    <h2>The Work<br>Continues.</h2>
    <p>Follow the constituency. Stay informed. Be part of Chennai Central 's Story.</p>
    <div class="cta-buttons">
      <a href="contact-us.php" class="btn-primary">Stay Updated →</a>
      <a href="work-as-MP.php" class="btn-secondary">View Work →</a>
    </div>
  </div>
</section>

<!-- FOOTER -->
<?php require __DIR__ . '/includes/partials/footer.php'; ?>

<script>
  // ── TIMELINE DATA ──
  const timelineEvents = [
    { year: '1980', title: 'Entry to Politics', desc: 'Dayanidhi Maran’s political journey began in the late 1990s through active involvement with the Dravida Munnetra Kazhagam.<br><br>Before entering electoral politics, he worked closely within the party organization, supporting youth outreach, campaign coordination, and media communication initiatives. Being part of the influential Maran family, he was exposed early to public service and political strategy by assisting his father, senior MP & Dravidian stalwart Thiru.Murasoli Maran.<br><br>His consistent involvement in party activities and grassroots engagement gradually established him as a young emerging face within the DMK before his successful electoral debut in 2004.', img: '<?= asset_public_url("Boss Website Assets/Home/About/BG Pattern.png") ?>' },
    { year: '1998', title: 'Political Foundation', desc: 'Dayanidhi Maran’s political journey began in the late 1990s through active involvement with the Dravida Munnetra Kazhagam.<br><br>Before entering electoral politics, he worked closely within the party organization, supporting youth outreach, campaign coordination, and media communication initiatives. Being part of the influential Maran family, he was exposed early to public service and political strategy by assisting his father, senior MP & Dravidian stalwart Thiru.Murasoli Maran.<br><br>His consistent involvement in party activities and grassroots engagement gradually established him as a young emerging face within the DMK before his successful electoral debut in 2004.', img: '<?= asset_public_url("Boss Website Assets/Home/About/BG Pattern.png") ?>' },
    { year: '2004', title: 'Elected to 14th Lok Sabha', desc: 'Dayanidhi Maran’s political journey began in the late 1990s through active involvement with the Dravida Munnetra Kazhagam.<br><br>Before entering electoral politics, he worked closely within the party organization, supporting youth outreach, campaign coordination, and media communication initiatives. Being part of the influential Maran family, he was exposed early to public service and political strategy by assisting his father, senior MP & Dravidian stalwart Thiru.Murasoli Maran.<br><br>His consistent involvement in party activities and grassroots engagement gradually established him as a young emerging face within the DMK before his successful electoral debut in 2004.', img: '<?= asset_public_url("Boss Website Assets/Home/About/BG Pattern.png") ?>' },
    { year: '2007', title: 'Telecom Revolution', desc: 'Dayanidhi Maran’s political journey began in the late 1990s through active involvement with the Dravida Munnetra Kazhagam.<br><br>Before entering electoral politics, he worked closely within the party organization, supporting youth outreach, campaign coordination, and media communication initiatives. Being part of the influential Maran family, he was exposed early to public service and political strategy by assisting his father, senior MP & Dravidian stalwart Thiru.Murasoli Maran.<br><br>His consistent involvement in party activities and grassroots engagement gradually established him as a young emerging face within the DMK before his successful electoral debut in 2004.', img: '<?= asset_public_url("Boss Website Assets/Home/About/BG Pattern.png") ?>' },
    { year: '2009', title: 'Union Minister of Textiles', desc: 'Dayanidhi Maran’s political journey began in the late 1990s through active involvement with the Dravida Munnetra Kazhagam.<br><br>Before entering electoral politics, he worked closely within the party organization, supporting youth outreach, campaign coordination, and media communication initiatives. Being part of the influential Maran family, he was exposed early to public service and political strategy by assisting his father, senior MP & Dravidian stalwart Thiru.Murasoli Maran.<br><br>His consistent involvement in party activities and grassroots engagement gradually established him as a young emerging face within the DMK before his successful electoral debut in 2004.', img: '<?= asset_public_url("Boss Website Assets/Home/About/BG Pattern.png") ?>' },
    { year: '2014', title: 'Championing Chennai', desc: 'Dayanidhi Maran’s political journey began in the late 1990s through active involvement with the Dravida Munnetra Kazhagam.<br><br>Before entering electoral politics, he worked closely within the party organization, supporting youth outreach, campaign coordination, and media communication initiatives. Being part of the influential Maran family, he was exposed early to public service and political strategy by assisting his father, senior MP & Dravidian stalwart Thiru.Murasoli Maran.<br><br>His consistent involvement in party activities and grassroots engagement gradually established him as a young emerging face within the DMK before his successful electoral debut in 2004.', img: '<?= asset_public_url("Boss Website Assets/Home/About/BG Pattern.png") ?>' },
    { year: '2019', title: 'Re-elected with Mandate', desc: 'Dayanidhi Maran’s political journey began in the late 1990s through active involvement with the Dravida Munnetra Kazhagam.<br><br>Before entering electoral politics, he worked closely within the party organization, supporting youth outreach, campaign coordination, and media communication initiatives. Being part of the influential Maran family, he was exposed early to public service and political strategy by assisting his father, senior MP & Dravidian stalwart Thiru.Murasoli Maran.<br><br>His consistent involvement in party activities and grassroots engagement gradually established him as a young emerging face within the DMK before his successful electoral debut in 2004.', img: '<?= asset_public_url("Boss Website Assets/Home/About/BG Pattern.png") ?>' },
    { year: '2024', title: '18th Lok Sabha', desc: 'Dayanidhi Maran’s political journey began in the late 1990s through active involvement with the Dravida Munnetra Kazhagam.<br><br>Before entering electoral politics, he worked closely within the party organization, supporting youth outreach, campaign coordination, and media communication initiatives. Being part of the influential Maran family, he was exposed early to public service and political strategy by assisting his father, senior MP & Dravidian stalwart Thiru.Murasoli Maran.<br><br>His consistent involvement in party activities and grassroots engagement gradually established him as a young emerging face within the DMK before his successful electoral debut in 2004.', img: '<?= asset_public_url("Boss Website Assets/Home/About/BG Pattern.png") ?>' },
  ];

  let currentTimelineIdx = 0;

  function initTimeline() {
    const nav = document.getElementById('timelineNav');
    const track = document.getElementById('timelineTrack');
    if (!nav || !track) return;
    nav.innerHTML = '';
    track.innerHTML = '';
    
    timelineEvents.forEach((ev, i) => {
      const item = document.createElement('div');
      item.className = `timeline-nav-item ${i === 0 ? 'active' : ''}`;
      item.onclick = () => scrollToTimelineIdx(i);
      item.innerHTML = `
        <div class="timeline-nav-dot"></div>
        <div class="timeline-nav-year">${ev.year}</div>
      `;
      nav.appendChild(item);

      const slide = document.createElement('div');
      slide.className = 'timeline-slide';
      slide.innerHTML = `
        <div class="tc-visual">
          <img src="${ev.img}" alt="${ev.title}" class="fade-in">
        </div>
        <div class="tc-info">
          <h3 class="tc-title">${ev.title}</h3>
          <p class="tc-desc">${ev.desc}</p>
          <div class="tc-year-outline">${ev.year}</div>
        </div>
      `;
      track.appendChild(slide);
    });
    
    updateTimelineUI(0);
  }

  function updateTimelineUI(idx) {
    currentTimelineIdx = idx;
    
    // Update Desktop Nav
    document.querySelectorAll('.timeline-nav-item').forEach((el, i) => {
      el.classList.toggle('active', i === idx);
    });

    // Update Mobile Nav
    const mobileYear = document.getElementById('mobileYearDisplay');
    if (mobileYear) {
        mobileYear.textContent = timelineEvents[idx].year;
    }

    // Slide track
    const track = document.getElementById('timelineTrack');
    if (track) {
      track.style.transform = `translateX(-${idx * 100}%)`;
    }
  }

  function scrollToTimelineIdx(idx) {
    const section = document.getElementById('journey');
    if (!section) return;
    
    const sectionHeight = section.offsetHeight;
    const viewportHeight = window.innerHeight;
    const scrollRange = sectionHeight - viewportHeight;
    
    // We want the scroll position to be exactly at the center of the 'idx' bucket
    const targetProgress = (idx + 0.5) / timelineEvents.length; 
    const targetScroll = window.scrollY + section.getBoundingClientRect().top + (targetProgress * scrollRange);
    
    window.scrollTo({ top: targetScroll, behavior: 'smooth' });
  }

  // ── SCROLL TRIGGERED TIMELINE ──
  function handleTimelineScroll() {
    if (window.innerWidth <= 850) return;
    const section = document.getElementById('journey');
    const track = document.getElementById('timelineTrack');
    if (!section || !track) return;
    
    const rect = section.getBoundingClientRect();
    const sectionHeight = section.offsetHeight;
    const viewportHeight = window.innerHeight;
    
    // Calculate progress (0 to 1) based on how much of the section's scroll height has passed the viewport
    const scrollRange = sectionHeight - viewportHeight;
    let progress = -rect.top / scrollRange;
    progress = Math.max(0, Math.min(1, progress));
    
    // Discrete snapping: never show halfway
    let idx = Math.floor(progress * timelineEvents.length);
    idx = Math.min(idx, timelineEvents.length - 1);
    
    if (idx !== currentTimelineIdx) {
      currentTimelineIdx = idx;
      
      // Snap exactly to the slide
      track.style.transform = `translateX(-${idx * 100}%)`;
      
      // Update Desktop Nav
      document.querySelectorAll('.timeline-nav-item').forEach((el, i) => {
        el.classList.toggle('active', i === idx);
      });

      // Update Mobile Nav
      const mobileYear = document.getElementById('mobileYearDisplay');
      if (mobileYear) {
          mobileYear.textContent = timelineEvents[idx].year;
      }
    }
  }

  function navTimeline(dir) {
    let next = currentTimelineIdx + dir;
    if (next < 0) next = timelineEvents.length - 1;
    if (next >= timelineEvents.length) next = 0;
    
    if (window.innerWidth <= 850) {
      currentTimelineIdx = next;
      const track = document.getElementById('timelineTrack');
      track.style.transform = `translateX(-${next * 100}%)`;
      const mobileYear = document.getElementById('mobileYearDisplay');
      if (mobileYear) mobileYear.textContent = timelineEvents[next].year;
    } else {
      scrollToTimelineIdx(next);
    }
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
      
      const visibleCount = Math.floor((containerW + gap) / (cardW + gap)) || 1;
      const total = cards.length;
      const maxIdx = Math.max(0, total - visibleCount);
      
      idx = Math.max(0, Math.min(idx, maxIdx));
      
      const moveX = idx * (cardW + gap);
      if (window.innerWidth <= 960) {
        carousel.parentElement.scrollTo({ left: moveX, behavior: 'smooth' });
      } else {
        carousel.style.transform = `translateX(-${moveX}px)`;
      }
    }

    if (carousel.parentElement) {
      carousel.parentElement.addEventListener('scroll', () => {
        if (window.innerWidth <= 960) {
          const cards = carousel.children;
          if (!cards || cards.length === 0) return;
          const cardW = cards[0].offsetWidth;
          const gap = parseFloat(window.getComputedStyle(carousel).gap) || 0;
          idx = Math.round(carousel.parentElement.scrollLeft / (cardW + gap));
        }
      }, { passive: true });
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
    setTimeout(update, 300);
  }

  window.addEventListener('DOMContentLoaded', () => {
    initTimeline();
    
    initCarousel('ackCarousel', 'ackPrev', 'ackNext');
    initCarousel('beyondCarousel', 'beyondPrev', 'beyondNext');
    initCarousel('voicesCarousel', 'voicesPrev', 'voicesNext');
    initCarousel('sportsCarousel', 'sportsPrev', 'sportsNext');
    
    window.addEventListener('scroll', () => {
      requestAnimationFrame(handleTimelineScroll);
    });
    
    // Swipe support for timeline
    let touchStartX = 0;
    let touchEndX = 0;
    const tlWrap = document.querySelector('.timeline-track-wrap');
    if (tlWrap) {
        tlWrap.addEventListener('touchstart', e => {
            touchStartX = e.changedTouches[0].screenX;
        }, {passive: true});
        tlWrap.addEventListener('touchend', e => {
            touchEndX = e.changedTouches[0].screenX;
            if (window.innerWidth <= 850) {
                if (touchEndX < touchStartX - 50) navTimeline(1);
                if (touchEndX > touchStartX + 50) navTimeline(-1);
            }
        }, {passive: true});
    }
    
    // Initialize position and UI state on load
    handleTimelineScroll();

    // ── HERO STAT COUNTER ──
    function animateHeroStat(el) {
      const target = parseInt(el.dataset.count);
      const suffix = el.dataset.suffix || '';
      const duration = 1500;
      const startTime = performance.now();
      function tick(now) {
        const elapsed = now - startTime;
        const progress = Math.min(elapsed / duration, 1);
        const ease = 1 - Math.pow(1 - progress, 4); // easeOutQuart
        el.textContent = Math.floor(ease * target) + suffix;
        if (progress < 1) requestAnimationFrame(tick);
      }
      requestAnimationFrame(tick);
    }

    const heroEl = document.querySelector('.hero-entrance');
    if (heroEl) {
      const heroObs = new IntersectionObserver((entries) => {
        entries.forEach(e => {
          if (e.isIntersecting) {
            // Sync with stats slide-in (0.8s delay + ~0.3s into anim)
            setTimeout(() => {
              document.querySelectorAll('.about-stat .val[data-count]').forEach(animateHeroStat);
            }, 1100);
            heroObs.unobserve(e.target);
          }
        });
      }, { threshold: 0.12 });
      heroObs.observe(heroEl);
    }

    // ── HERO BACKGROUND PARALLAX ──
    const heroSec = document.querySelector('.about-hero');
    if (heroSec && !(window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches)) {
      let pxTicking = false;
      window.addEventListener('scroll', () => {
        if (pxTicking) return;
        pxTicking = true;
        requestAnimationFrame(() => {
          const sy = window.scrollY || 0;
          if (sy <= heroSec.offsetHeight) {
            const offset = Math.round(sy * 0.03);
            heroSec.style.setProperty('background-position', 'center calc(50% + ' + offset + 'px)', 'important');
          }
          pxTicking = false;
        });
      }, { passive: true });
    }
  });

  // Remove old timeline builder if exists
  // Hamburger is handled globally by footer include (window.bossToggleMenu)

  // ── TRACK RECORD TABS ──
  const tabData = {
    'term1': [87, 214, 38, 12],
    'term2': [82, 189, 41, 9],
    'term3': [79, 165, 35, 8],
    'term4': [75, 150, 32, 6],
  };
  function animateCounter(el, target) {
    let start = 0;
    const duration = 2000;
    const startTime = performance.now();
    function update(time) {
      const elapsed = time - startTime;
      const progress = Math.min(elapsed / duration, 1);
      const easeOutQuart = 1 - Math.pow(1 - progress, 4);
      el.textContent = Math.floor(easeOutQuart * target);
      if (progress < 1) requestAnimationFrame(update);
    }
    requestAnimationFrame(update);
  }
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

  // ── SCROLL OBSERVER ──
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(e => { 
      if (e.isIntersecting) { 
        e.target.classList.add('visible'); 
        if (!e.target.classList.contains('quote-band') && !e.target.classList.contains('edu-quote-section')) {
          observer.unobserve(e.target); 
        }
      } else {
        if (e.target.classList.contains('quote-band') || e.target.classList.contains('edu-quote-section')) {
          e.target.classList.remove('visible');
        }
      }
    });
  }, { threshold: 0.12 });
  document.querySelectorAll('.fade-up').forEach(el => observer.observe(el));

  // ── OATH TEXT ANIMATION ──
  const oathTextEl = document.getElementById('oath-text');
  if (oathTextEl) {
    const content = oathTextEl.textContent.trim();
    oathTextEl.innerHTML = '';
    const chars = content.split('').map(char => {
      const span = document.createElement('span');
      span.textContent = char;
      oathTextEl.appendChild(span);
      return span;
    });

    function animateOath() {
      const section = document.getElementById('oath-section');
      if (!section) return;
      const rect = section.getBoundingClientRect();
      const viewportHeight = window.innerHeight;
      
      // Much wider range for super smooth progression
      // Starts when section is at 80% of viewport, ends when it's well past (-50%)
      const startTrigger = viewportHeight * 0.8;
      const endTrigger = viewportHeight * -0.5;
      
      let progress = (rect.top - startTrigger) / (endTrigger - startTrigger);
      progress = Math.max(0, Math.min(1, progress));
      
      // Use a slightly exponential curve to make the "reveal" feel more natural
      const curvedProgress = Math.pow(progress, 1.2);
      
      const count = Math.floor(chars.length * curvedProgress);
      chars.forEach((span, i) => {
        // Only update if state actually changes to save performance
        const isActive = i < count;
        if (span.classList.contains('active') !== isActive) {
          span.classList.toggle('active', isActive);
        }
      });
    }

    window.addEventListener('scroll', () => requestAnimationFrame(animateOath));
    window.addEventListener('resize', animateOath);
    animateOath();
  }

  // Hamburger is handled globally by footer include (window.bossToggleMenu)
</script>
</body>
</html>

