<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/bootstrap.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Portfolio – Thiru. Dayanidhi Maran</title>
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

  /* ══════════════════════════════
     NAV  (shared partial)
  ══════════════════════════════ */
  nav {
    position: fixed; top: 0; left: 0; right: 0; z-index: 100;
    background: linear-gradient(90deg, rgba(49,45,42,0.96), rgba(34,34,34,0.96));
    backdrop-filter: blur(12px);
    display: flex; align-items: center; justify-content: space-between;
    padding: 0 5%; height: 78px;
    border-bottom: 1px solid rgba(200,150,62,0.2);
    transition: border-bottom-color 0.3s;
  }
  /* ── NAV (Styles moved to shared footer) ── */

  /* ══════════════════════════════
     SHARED UTILITIES
  ══════════════════════════════ */

  /* ══════════════════════════════
     SHARED UTILITIES
  ══════════════════════════════ */
  .section-eyebrow {
    font-size: 0.72rem;
    letter-spacing: 0.2em;
    text-transform: uppercase;
    background: var(--gold-gradient);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    font-weight: 600;
    margin-bottom: 0.8rem;
    display: inline-block;
  }
  .section-title   { font-family: var(--font-display); font-size: 2.2rem; font-weight: 700; color: var(--navy); margin-bottom: 0.5rem; }
  .section-sub     { font-size: 0.85rem; color: var(--text-light); letter-spacing: 0.04em; }
  .section-header  { text-align: center; margin-bottom: 3rem; }
  .btn-outline {
    display: inline-block; padding: 0.75rem 2.2rem;
    border: 2px solid var(--gold); color: var(--gold-dark);
    text-decoration: none; font-size: 0.82rem; font-weight: 600;
    letter-spacing: 0.08em; text-transform: uppercase;
    transition: all 0.2s; background: transparent; cursor: pointer; font-family: inherit;
  }
  .btn-outline:hover { background: var(--gold); color: #fff; }
  .btn-solid {
    display: inline-block; padding: 0.75rem 2rem;
    background: var(--gold); color: #fff; border: none;
    font-size: 0.82rem; font-weight: 600; letter-spacing: 0.06em;
    cursor: pointer; font-family: inherit; text-decoration: none; transition: background 0.2s;
  }
  .btn-solid:hover { background: var(--gold-dark); }

  /* ══════════════════════════════
     PAGE HERO BANNER
  ══════════════════════════════ */
  .page-hero {
    padding-top: 78px;
    background: var(--cream);
    position: relative; overflow: hidden;
  }
  .page-hero::before {
    content: '';
    position: absolute; inset: 0;
    background: radial-gradient(circle at 80% 40%, rgba(200,150,62,0.09) 0%, transparent 60%);
    pointer-events: none;
  }
  .page-hero-inner {
    max-width: 1100px; margin: 0 auto;
    padding: 4.5rem 5% 4rem;
    display: flex; align-items: flex-end; justify-content: space-between; gap: 2rem;
  }
  .page-hero-text .page-eyebrow { font-size: 0.72rem; letter-spacing: 0.2em; text-transform: uppercase; color: var(--gold); font-weight: 600; margin-bottom: 0.9rem; display: block; }
  .page-hero-text h1 { font-family: var(--font-display); font-size: clamp(2.4rem, 4vw, 3.4rem); font-weight: 700; line-height: 1.1; color: var(--navy); }
  .page-hero-text p  { font-size: 0.9rem; color: var(--text-mid); line-height: 1.75; max-width: 480px; margin-top: 1.2rem; }
  .page-hero-nav { display: flex; gap: 0.5rem; flex-shrink: 0; }
  .page-nav-link {
    padding: 0.5rem 1.1rem;
    border: 1px solid var(--border);
    background: #fff; color: var(--text-mid);
    font-size: 0.78rem; font-weight: 500;
    text-decoration: none; cursor: pointer;
    transition: all 0.2s; white-space: nowrap;
  }
  .page-nav-link:hover, .page-nav-link.active { background: var(--navy); color: #fff; border-color: var(--navy); }

  /* ══════════════════════════════
     LAYOUT: TWO-COLUMN (desktop)
  ══════════════════════════════ */
  .portfolio-layout {
    max-width: 1100px; margin: 0 auto;
    padding: 0 5%;
    display: grid;
    grid-template-columns: 1fr 320px;
    gap: 4rem;
    align-items: start;
  }
  .portfolio-main  { min-width: 0; }
  .portfolio-aside { position: sticky; top: 98px; }

  /* ══════════════════════════════
     POSITIONS HELD  (timeline)
  ══════════════════════════════ */
  #positions { padding: 5rem 0 4rem; background: var(--off-white); }
  .positions-wrap { max-width: 1100px; margin: 0 auto; padding: 0 5%; }

  .positions-header { margin-bottom: 3.5rem; }
  .positions-header .section-title { text-align: center; }

  /* vertical timeline */
  .timeline { position: relative; padding-left: 0; }
  .timeline::before {
    content: '';
    position: absolute; left: 0; top: 12px; bottom: 0;
    width: 2px; background: var(--border);
  }
  .timeline-entry {
    position: relative;
    padding-left: 2.5rem;
    padding-bottom: 3.5rem;
  }
  .timeline-entry:last-child { padding-bottom: 0; }

  /* dot */
  .timeline-dot {
    position: absolute; left: -6px; top: 10px;
    width: 14px; height: 14px; border-radius: 50%;
    background: var(--off-white);
    border: 2px solid var(--border);
    transition: border-color 0.3s, background 0.3s;
    z-index: 1;
  }
  .timeline-entry:hover .timeline-dot { border-color: var(--gold); background: var(--gold); }

  /* year badge */
  .timeline-badge {
    display: inline-block;
    background: var(--navy);
    color: #fff;
    font-size: 0.72rem;
    font-weight: 600;
    letter-spacing: 0.08em;
    padding: 0.3rem 1rem;
    margin-bottom: 1rem;
  }
  .timeline-badge.present { background: var(--gold); color: var(--navy); }
  .timeline-badge.beyond  { background: var(--text-light); color: #fff; }

  .timeline-role {
    font-family: var(--font-display);
    font-size: 1.1rem; font-weight: 700;
    color: var(--navy); margin-bottom: 0.25rem;
  }
  .timeline-org {
    font-size: 0.85rem; color: var(--text-mid);
    margin-bottom: 0.9rem;
  }
  .timeline-tags { display: flex; flex-wrap: wrap; gap: 0.5rem; margin-bottom: 1rem; }
  .timeline-tag {
    display: inline-block; padding: 0.22rem 0.8rem;
    border: 1px solid var(--border);
    font-size: 0.68rem; text-transform: uppercase;
    letter-spacing: 0.06em; color: var(--text-light);
    background: #fff;
  }
  .timeline-desc {
    font-size: 0.88rem; color: var(--text-mid); line-height: 1.75;
    max-width: 580px;
  }

  /* ══════════════════════════════
     ACHIEVEMENTS
  ══════════════════════════════ */
  #achievements { padding: 5rem 0; background: var(--cream); }
  .achievements-wrap { max-width: 1100px; margin: 0 auto; padding: 0 5%; }

  .milestones-list {
    list-style: none; margin-bottom: 3.5rem;
    display: flex; flex-direction: column; gap: 1rem;
  }
  .milestones-list li {
    display: flex; gap: 1rem; align-items: flex-start;
    font-size: 0.9rem; color: var(--text-mid); line-height: 1.7;
  }
  .milestones-list li::before {
    content: '·';
    font-size: 1.4rem; color: var(--gold); line-height: 1.2; flex-shrink: 0;
  }

  /* "By Positions held" sub-header */
  .by-position-label {
    font-size: 0.75rem; font-weight: 600;
    letter-spacing: 0.1em; text-transform: uppercase;
    color: var(--text-light); margin-bottom: 0.5rem;
  }
  .by-position-title {
    font-family: var(--font-display);
    font-size: 1.35rem; font-weight: 700;
    color: var(--navy); margin-bottom: 2rem;
    padding-bottom: 1rem; border-bottom: 1px solid var(--border);
  }

  /* Achievement cards grid */
  .achievement-grid {
    display: grid; grid-template-columns: repeat(3, 1fr);
    gap: 1.5rem; margin-bottom: 3.5rem;
  }
  .achievement-card {
    background: #fff; border: 1px solid var(--border);
    padding: 1.6rem 1.4rem;
    transition: box-shadow 0.25s, transform 0.25s;
  }
  .achievement-card:hover { box-shadow: 0 8px 32px rgba(0,0,0,0.08); transform: translateY(-2px); }
  .achievement-icon {
    width: 36px; height: 36px;
    display: flex; align-items: center; justify-content: center;
    margin-bottom: 1rem;
    color: var(--gold);
  }
  .achievement-icon svg { width: 28px; height: 28px; stroke: currentColor; fill: none; stroke-width: 1.5; }
  .achievement-heading {
    font-size: 0.72rem; font-weight: 700;
    letter-spacing: 0.1em; text-transform: uppercase;
    color: var(--text-dark); margin-bottom: 0.7rem;
  }
  .achievement-desc { font-size: 0.8rem; color: var(--text-mid); line-height: 1.65; }

  /* position group separator */
  .position-group {
    margin-bottom: 3rem;
  }

  /* ══════════════════════════════
     TRACK RECORD
  ══════════════════════════════ */
  #track-record {
    padding: 6rem 5%;
    min-height: 80vh;
    display: flex;
    flex-direction: column;
    justify-content: center;
    background: var(--off-white);
  }
  .track-inner {
    max-width: 1200px; margin: 0 auto; width: 100%;
  }
  .track-tabs {
    display: flex; justify-content: center; gap: 0.5rem;
    margin-bottom: 3rem;
  }
  .track-tab {
    padding: 0.45rem 1.4rem;
    border: 1px solid var(--border);
    border-radius: 20px;
    font-size: 0.8rem;
    cursor: pointer;
    background: #fff;
    color: var(--text-mid);
    font-weight: 500;
    transition: all 0.2s;
  }
  .track-tab.active {
    background: var(--navy);
    color: #fff;
    border-color: var(--navy);
  }
  .track-metrics {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 2rem;
    max-width: 900px; margin: 0 auto 2.5rem;
  }
  .metric-card {
    text-align: center;
    padding: 2rem 1rem;
    position: relative;
    overflow: hidden;
  }
  .metric-card::after {
    content: '';
    position: absolute;
    bottom: 0; left: 0; right: 0;
    height: 3px;
    background: var(--gold);
    transform: scaleX(0);
    transition: transform 0.3s;
  }
  .metric-card:hover::after { transform: scaleX(1); }
  .metric-num {
    font-family: var(--font-display);
    font-size: 3rem;
    font-weight: 700;
    color: var(--navy);
    line-height: 1;
    display: inline-block;
    margin-bottom: 0.4rem;
  }
  .metric-label {
    font-size: 0.78rem;
    font-weight: 600;
    color: var(--text-dark);
    text-transform: uppercase;
    letter-spacing: 0.06em;
    margin-bottom: 0.2rem;
    display: block;
  }
  .metric-note {
    font-size: 0.72rem;
    color: var(--text-light);
    display: block;
  }
  .track-cta {
    text-align: center;
  }

  /* ── ANIMATIONS ── */
  .reveal { opacity: 0; transform: translateY(26px); transition: opacity 0.7s ease, transform 0.7s ease; }
  .reveal.visible { opacity: 1; transform: none; }
  .reveal-delay-1 { transition-delay: 0.1s; }
  .reveal-delay-2 { transition-delay: 0.2s; }
  .reveal-delay-3 { transition-delay: 0.3s; }

  /* ══════════════════════════════
     MOBILE
  ══════════════════════════════ */
  @media (max-width: 900px) {
    nav { height: 70px; }
    .nav-links, .nav-right { display: none; }
    .nav-hamburger { display: flex; }
    .mobile-menu { top: 70px; }
    .page-hero-inner { flex-direction: column; align-items: flex-start; gap: 1.5rem; padding: 3rem 5% 2.5rem; }
    .achievement-grid { grid-template-columns: 1fr 1fr; }
    .track-metrics { grid-template-columns: 1fr 1fr; }
    .footer-grid { grid-template-columns: 1fr 1fr; }
  }
  @media (max-width: 600px) {
    .achievement-grid { grid-template-columns: 1fr; }
    .track-metrics { grid-template-columns: 1fr 1fr; }
    .footer-grid { grid-template-columns: 1fr; }
    .footer-bottom { flex-direction: column; text-align: center; }
  }
</style>
</head>
<body>

<?php $activePage = 'portfolio'; require __DIR__ . '/includes/partials/header.php'; ?>

<!-- ══ PAGE HERO ══ -->
<section class="page-hero">
  <div class="page-hero-inner">
    <div class="page-hero-text reveal">
      <span class="page-eyebrow">Political Career</span>
      <h1>Portfolio</h1>
      <p>A four-term Member of Parliament, twice a Union Cabinet Minister — a record of sustained public service, legislative impact, and constituency transformation.</p>
    </div>
    <div class="page-hero-nav reveal reveal-delay-1">
      <a href="#positions" class="page-nav-link active">Positions</a>
      <a href="#achievements" class="page-nav-link">Achievements</a>
      <a href="#track-record" class="page-nav-link">Track Record</a>
    </div>
  </div>
</section>

<!-- ══ POSITIONS HELD ══ -->
<section id="positions">
  <div class="positions-wrap">
    <div class="positions-header section-header reveal">
      <span class="section-eyebrow">Career Milestones</span>
      <h2 class="section-title">Positions Held</h2>
    </div>

    <div class="timeline">

      <!-- 1 ── 2004–2009 MP -->
      <div class="timeline-entry reveal">
        <div class="timeline-dot"></div>
        <span class="timeline-badge">2004 · 2009</span>
        <h3 class="timeline-role">Member of Parliament</h3>
        <p class="timeline-org">14th Lok Sabha · Central Chennai</p>
        <div class="timeline-tags">
          <span class="timeline-tag">Won with 62% vote share</span>
          <span class="timeline-tag">Margin: 1,34,000+ Votes</span>
        </div>
        <p class="timeline-desc">First elected to Lok Sabha at age 37, defeating opponents with one of the largest margins in Tamil Nadu. Immediately appointed to a key cabinet post.</p>
      </div>

      <!-- 2 ── 2004–2009 Cabinet -->
      <div class="timeline-entry reveal reveal-delay-1">
        <div class="timeline-dot"></div>
        <span class="timeline-badge">2004 · 2009</span>
        <h3 class="timeline-role">Union Cabinet Minister</h3>
        <p class="timeline-org">Ministry of Communications &amp; IT, Govt of India</p>
        <div class="timeline-tags">
          <span class="timeline-tag">Youngest Cabinet Minister</span>
          <span class="timeline-tag">UPA Government</span>
        </div>
        <p class="timeline-desc">As the youngest cabinet minister, Maran spearheaded India's telecom revolution — slashing call rates, attracting global MNCs, and setting a landmark 250 million connections target.</p>
      </div>

      <!-- 3 ── 2009–2014 MP -->
      <div class="timeline-entry reveal">
        <div class="timeline-dot"></div>
        <span class="timeline-badge">2009 · 2014</span>
        <h3 class="timeline-role">Member of Parliament</h3>
        <p class="timeline-org">15th Lok Sabha · Central Chennai</p>
        <div class="timeline-tags">
          <span class="timeline-tag">Won with 46.62% vote share</span>
          <span class="timeline-tag">Margin: 33,454 votes</span>
        </div>
        <p class="timeline-desc">Re-elected to Lok Sabha for the second term, continuing to represent Chennai Central with consistent electoral support across diverse voter segments.</p>
      </div>

      <!-- 4 ── 2009–2011 Cabinet -->
      <div class="timeline-entry reveal reveal-delay-1">
        <div class="timeline-dot"></div>
        <span class="timeline-badge">2009 · 2011</span>
        <h3 class="timeline-role">Union Cabinet Minister</h3>
        <p class="timeline-org">Ministry of Textiles, Govt of India</p>
        <div class="timeline-tags">
          <span class="timeline-tag">UPA-II Government</span>
        </div>
        <p class="timeline-desc">Managed one of India's largest employment-generating industries with a focus on export promotion, powerloom modernisation, and cluster development for artisans.</p>
      </div>

      <!-- 5 ── 2019–2024 MP -->
      <div class="timeline-entry reveal">
        <div class="timeline-dot"></div>
        <span class="timeline-badge">2019 · 2024</span>
        <h3 class="timeline-role">Member of Parliament</h3>
        <p class="timeline-org">17th Lok Sabha · Central Chennai</p>
        <div class="timeline-tags">
          <span class="timeline-tag">Record margin: 3,01,520 votes</span>
          <span class="timeline-tag">4,48,911 votes polled</span>
        </div>
        <p class="timeline-desc">Returned to Parliament after a five-year gap with a record-breaking victory margin of 3,01,520 votes — one of the largest in Chennai's electoral history.</p>
      </div>

      <!-- 6 ── 2024–Present MP -->
      <div class="timeline-entry reveal reveal-delay-1">
        <div class="timeline-dot"></div>
        <span class="timeline-badge present">2024 · Present</span>
        <h3 class="timeline-role">Member of Parliament</h3>
        <p class="timeline-org">18th Lok Sabha · Central Chennai</p>
        <div class="timeline-tags">
          <span class="timeline-tag">Fourth consecutive election win</span>
          <span class="timeline-tag">Active Parliamentarian</span>
        </div>
        <p class="timeline-desc">Elected for a fourth term to the 18th Lok Sabha, continuing to champion the interests of Chennai Central and contributing to key parliamentary debates and legislative discussions.</p>
      </div>

      <!-- 7 ── Beyond -->
      <div class="timeline-entry reveal">
        <div class="timeline-dot"></div>
        <span class="timeline-badge beyond">Beyond</span>
        <h3 class="timeline-role">Service as a Public Servant for the Nation Continues</h3>
      </div>

    </div><!-- /timeline -->
  </div>
</section>

<!-- ══ ACHIEVEMENTS ══ -->
<section id="achievements">
  <div class="achievements-wrap">
    <div class="section-header reveal">
      <span class="section-eyebrow">Impact &amp; Legacy</span>
      <h2 class="section-title">Achievements</h2>
    </div>

    <!-- Major Milestones -->
    <div class="reveal" style="margin-bottom:3rem;">
      <p style="font-size:0.85rem;font-weight:700;letter-spacing:0.08em;text-transform:uppercase;color:var(--text-dark);margin-bottom:1.2rem;">Major Milestones:</p>
      <ul class="milestones-list">
        <li>Brought electronic giants Dell Computers, Flextronics, Foxconn, Sanmina-SCI, Motorola, Nokia and Samsung to India, and established industry in Chennai, generating employment for thousands of youth.</li>
        <li>Instrumental in bringing down prices of cellphones and personal computers.</li>
        <li>Obtained Rs 16,000 crore Metro Rail Project to Chennai.</li>
        <li>Helped Chennai get a 1000 crore water desalination plant.</li>
        <li>Created Integrated Skill Development Scheme for Textile and Apparel Sector and Jute &amp; Handicrafts centre at Egmore, to provide training and employment for the downtrodden.</li>
      </ul>
    </div>

    <!-- ── Member of Parliament (2004 – 2009) ── -->
    <div class="position-group reveal">
      <p class="by-position-label">By Positions held</p>
      <h3 class="by-position-title">Member of Parliament (2004 – 2009)</h3>
      <div class="achievement-grid">
        <div class="achievement-card">
          <div class="achievement-icon">
            <svg viewBox="0 0 24 24"><polyline points="22,7 13.5,15.5 8.5,10.5 2,17"/><polyline points="16,7 22,7 22,13"/></svg>
          </div>
          <div class="achievement-heading">Tackling Global Recession</div>
          <p class="achievement-desc">Played a key role in alleviating the slowdown of the global recession on the textile industries. Drafted the 100 days agenda to maximise the productivity and welfare of common stakeholders in textile industry. Deepened the coverage of Technology Upgradation Fund Scheme (TUFS). Expanded Scheme of Integrated Textile Parks (SITP) and constituted work groups for national fiber policy.</p>
        </div>
        <div class="achievement-card">
          <div class="achievement-icon">
            <svg viewBox="0 0 24 24"><polyline points="22,7 13.5,15.5 8.5,10.5 2,17"/><polyline points="16,7 22,7 22,13"/></svg>
          </div>
          <div class="achievement-heading">Modernizing the Industry</div>
          <p class="achievement-desc">Created a platform for E-Marketing of handloom and handicrafts. Accelerated the revival and modernisation of National Textile Corporation (NTC) Mills. Upgraded Sardar Vallabh Bhai Patel Institute of textile management into an Indian School of textile management and business. This provided for more quality human resource in the form of research, industrial engineers, product development managers and trainers.</p>
        </div>
        <div class="achievement-card">
          <div class="achievement-icon">
            <svg viewBox="0 0 24 24"><polyline points="22,7 13.5,15.5 8.5,10.5 2,17"/><polyline points="16,7 22,7 22,13"/></svg>
          </div>
          <div class="achievement-heading">Securing the Industry</div>
          <p class="achievement-desc">Expanded the coverage of health insurance scheme for weavers and artisans. Imparted momentum to artisans credit card scheme. The ministry promoted research and development in all segments of the industry including handlooms and handicrafts and created a common technology platform on commercial basis to support adaptation of newer technology for value addition and product diversification.</p>
        </div>
      </div>
    </div>

    <!-- ── Union IT & Telecom Minister (2004 – 2009) ── -->
    <div class="position-group reveal">
      <p class="by-position-label">By Positions held</p>
      <h3 class="by-position-title">Union IT &amp; Telecom Minister (2004 – 2009)</h3>
      <div class="achievement-grid">
        <div class="achievement-card">
          <div class="achievement-icon">
            <svg viewBox="0 0 24 24"><polyline points="22,7 13.5,15.5 8.5,10.5 2,17"/><polyline points="16,7 22,7 22,13"/></svg>
          </div>
          <div class="achievement-heading">Tackling Global Recession</div>
          <p class="achievement-desc">Played a key role in alleviating the slowdown of the global recession on the textile industries. Drafted the 100 days agenda to maximise the productivity and welfare of common stakeholders in textile industry. Deepened the coverage of Technology Upgradation Fund Scheme (TUFS).</p>
        </div>
        <div class="achievement-card">
          <div class="achievement-icon">
            <svg viewBox="0 0 24 24"><polyline points="22,7 13.5,15.5 8.5,10.5 2,17"/><polyline points="16,7 22,7 22,13"/></svg>
          </div>
          <div class="achievement-heading">Modernizing the Industry</div>
          <p class="achievement-desc">Created a platform for E-Marketing of handloom and handicrafts. Accelerated the revival and modernisation of National Textile Corporation (NTC) Mills. Upgraded Sardar Vallabh Bhai Patel Institute of textile management into an Indian School of textile management and business.</p>
        </div>
        <div class="achievement-card">
          <div class="achievement-icon">
            <svg viewBox="0 0 24 24"><polyline points="22,7 13.5,15.5 8.5,10.5 2,17"/><polyline points="16,7 22,7 22,13"/></svg>
          </div>
          <div class="achievement-heading">Securing the Industry</div>
          <p class="achievement-desc">Expanded the coverage of health insurance scheme for weavers and artisans. Imparted momentum to artisans credit card scheme. The ministry promoted research and development in all segments of the industry including handlooms and handicrafts.</p>
        </div>
      </div>
    </div>

    <!-- ── Member of Parliament (2009 – 2014) ── -->
    <div class="position-group reveal">
      <p class="by-position-label">By Positions held</p>
      <h3 class="by-position-title">Member of Parliament (2009 – 2014)</h3>
      <div class="achievement-grid">
        <div class="achievement-card">
          <div class="achievement-icon">
            <svg viewBox="0 0 24 24"><polyline points="22,7 13.5,15.5 8.5,10.5 2,17"/><polyline points="16,7 22,7 22,13"/></svg>
          </div>
          <div class="achievement-heading">Tackling Global Recession</div>
          <p class="achievement-desc">Played a key role in alleviating the slowdown of the global recession on the textile industries. Drafted the 100 days agenda to maximise the productivity and welfare of common stakeholders in textile industry.</p>
        </div>
        <div class="achievement-card">
          <div class="achievement-icon">
            <svg viewBox="0 0 24 24"><polyline points="22,7 13.5,15.5 8.5,10.5 2,17"/><polyline points="16,7 22,7 22,13"/></svg>
          </div>
          <div class="achievement-heading">Modernizing the Industry</div>
          <p class="achievement-desc">Created a platform for E-Marketing of handloom and handicrafts. Accelerated the revival and modernisation of National Textile Corporation (NTC) Mills. Upgraded Sardar Vallabh Bhai Patel Institute of textile management into an Indian School.</p>
        </div>
        <div class="achievement-card">
          <div class="achievement-icon">
            <svg viewBox="0 0 24 24"><polyline points="22,7 13.5,15.5 8.5,10.5 2,17"/><polyline points="16,7 22,7 22,13"/></svg>
          </div>
          <div class="achievement-heading">Securing the Industry</div>
          <p class="achievement-desc">Expanded the coverage of health insurance scheme for weavers and artisans. Imparted momentum to artisans credit card scheme and promoted research and development in all segments of the industry.</p>
        </div>
      </div>
    </div>

    <!-- ── Union Textile Minister (2009 – 2011) ── -->
    <div class="position-group reveal">
      <p class="by-position-label">By Positions held</p>
      <h3 class="by-position-title">Union Textile Minister (2009 – 2011)</h3>
      <div class="achievement-grid">
        <div class="achievement-card">
          <div class="achievement-icon">
            <svg viewBox="0 0 24 24"><polyline points="22,7 13.5,15.5 8.5,10.5 2,17"/><polyline points="16,7 22,7 22,13"/></svg>
          </div>
          <div class="achievement-heading">Tackling Global Recession</div>
          <p class="achievement-desc">Played a key role in alleviating the slowdown of the global recession on the textile industries. Drafted the 100 days agenda to maximise the productivity and welfare of common stakeholders in textile industry.</p>
        </div>
        <div class="achievement-card">
          <div class="achievement-icon">
            <svg viewBox="0 0 24 24"><polyline points="22,7 13.5,15.5 8.5,10.5 2,17"/><polyline points="16,7 22,7 22,13"/></svg>
          </div>
          <div class="achievement-heading">Modernizing the Industry</div>
          <p class="achievement-desc">Created a platform for E-Marketing of handloom and handicrafts. Accelerated the revival and modernisation of National Textile Corporation (NTC) Mills. Expanded national textile training infrastructure.</p>
        </div>
        <div class="achievement-card">
          <div class="achievement-icon">
            <svg viewBox="0 0 24 24"><polyline points="22,7 13.5,15.5 8.5,10.5 2,17"/><polyline points="16,7 22,7 22,13"/></svg>
          </div>
          <div class="achievement-heading">Securing the Industry</div>
          <p class="achievement-desc">Expanded the coverage of health insurance scheme for weavers and artisans. Created a common technology platform on commercial basis to support adaptation of newer technology for value addition and product diversification.</p>
        </div>
      </div>
    </div>

    <!-- ── Member of Parliament (2019 – 2024) ── -->
    <div class="position-group reveal">
      <p class="by-position-label">By Positions held</p>
      <h3 class="by-position-title">Member of Parliament (2019 – 2024)</h3>
      <div class="achievement-grid">
        <div class="achievement-card">
          <div class="achievement-icon">
            <svg viewBox="0 0 24 24"><polyline points="22,7 13.5,15.5 8.5,10.5 2,17"/><polyline points="16,7 22,7 22,13"/></svg>
          </div>
          <div class="achievement-heading">Tackling Global Recession</div>
          <p class="achievement-desc">Played a priority in alleviating the slowdown of the global recession on the textile industries. Deepened the coverage of Technology Upgradation Fund Scheme and expanded the scope of integrated textile parks.</p>
        </div>
        <div class="achievement-card">
          <div class="achievement-icon">
            <svg viewBox="0 0 24 24"><polyline points="22,7 13.5,15.5 8.5,10.5 2,17"/><polyline points="16,7 22,7 22,13"/></svg>
          </div>
          <div class="achievement-heading">Modernizing the Industry</div>
          <p class="achievement-desc">Created a platform for E-Marketing of handloom and handicrafts. Accelerated the revival and modernisation of National Textile Corporation (NTC) Mills and championed national textile training reforms.</p>
        </div>
        <div class="achievement-card">
          <div class="achievement-icon">
            <svg viewBox="0 0 24 24"><polyline points="22,7 13.5,15.5 8.5,10.5 2,17"/><polyline points="16,7 22,7 22,13"/></svg>
          </div>
          <div class="achievement-heading">Securing the Industry</div>
          <p class="achievement-desc">Expanded the coverage of health insurance scheme for weavers and artisans. Imparted momentum to artisans credit card scheme and created newer technology platforms for value addition.</p>
        </div>
      </div>
    </div>

    <!-- ── Member of Parliament (2024 – Present) ── -->
    <div class="position-group reveal">
      <p class="by-position-label">By Positions held</p>
      <h3 class="by-position-title">Member of Parliament (2024 – Present)</h3>
      <div class="achievement-grid">
        <div class="achievement-card">
          <div class="achievement-icon">
            <svg viewBox="0 0 24 24"><polyline points="22,7 13.5,15.5 8.5,10.5 2,17"/><polyline points="16,7 22,7 22,13"/></svg>
          </div>
          <div class="achievement-heading">Tackling Global Recession</div>
          <p class="achievement-desc">Played a priority in alleviating the slowdown of the global recession on the textile industries. Drafted the 100 days agenda to maximise the productivity and welfare of common stakeholders in textile industry. Deepened the coverage of Technology Upgradation Fund Scheme (TUFS).</p>
        </div>
        <div class="achievement-card">
          <div class="achievement-icon">
            <svg viewBox="0 0 24 24"><polyline points="22,7 13.5,15.5 8.5,10.5 2,17"/><polyline points="16,7 22,7 22,13"/></svg>
          </div>
          <div class="achievement-heading">Modernizing the Industry</div>
          <p class="achievement-desc">Created a platform for E-Marketing of handloom and handicrafts. Accelerated the revival and modernisation of National Textile Corporation (NTC) Mills. Upgraded Sardar Vallabh Bhai Patel Institute of textile management into an Indian School.</p>
        </div>
        <div class="achievement-card">
          <div class="achievement-icon">
            <svg viewBox="0 0 24 24"><polyline points="22,7 13.5,15.5 8.5,10.5 2,17"/><polyline points="16,7 22,7 22,13"/></svg>
          </div>
          <div class="achievement-heading">Securing the Industry</div>
          <p class="achievement-desc">Expanded the coverage of health insurance scheme for weavers and artisans. Imparted momentum to artisans credit card scheme. Created a common technology platform on commercial basis to support adaptation of newer technology for value addition and product diversification.</p>
        </div>
      </div>
    </div>

  </div>
</section>

<!-- ══ TRACK RECORD ══ -->
<section id="track-record">
  <div class="section-header reveal">
    <span class="section-eyebrow">Parliament Record</span>
    <h2 class="section-title">Track Record</h2>
    <p class="section-sub">Transparent. Consistent. Impactful.</p>
  </div>
  <div class="track-tabs reveal">
    <button class="track-tab active" onclick="switchTab(this,'18th')">18th Lok Sabha</button>
    <button class="track-tab" onclick="switchTab(this,'17th')">17th Lok Sabha</button>
    <button class="track-tab" onclick="switchTab(this,'16th')">16th Lok Sabha</button>
  </div>
  <div class="track-metrics" id="track-metrics">
    <div class="metric-card reveal">
      <span class="metric-num" data-target="87">0</span><span class="metric-num" style="font-size:2rem">%</span>
      <span class="metric-label">Attendance Rate</span>
      <span class="metric-note">Top 5% nationally</span>
    </div>
    <div class="metric-card reveal reveal-delay-1">
      <span class="metric-num" data-target="214">0</span>
      <span class="metric-label">Questions Raised</span>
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
  <!-- <div class="track-cta reveal">
    <button class="btn-outline">View All Metrics →</button>
  </div> -->
</section>

<?php require __DIR__ . '/includes/partials/footer.php'; ?>

<script>
  // Hamburger is handled globally by footer include (window.bossToggleMenu)

  /* ── Reveal on scroll ── */
  const observer = new IntersectionObserver(entries => {
    entries.forEach(e => { if (e.isIntersecting) e.target.classList.add('visible'); });
  }, { threshold: 0.1 });
  document.querySelectorAll('.reveal').forEach(el => observer.observe(el));

  /* ── Counter animation ── */
  function animateCounter(el, target) {
    let cur = 0;
    const duration = 1200;
    const stepTime = 20;
    const steps = duration / stepTime;
    const increment = target / steps;
    
    const t = setInterval(() => {
      cur += increment;
      if (cur >= target) {
        el.textContent = target;
        clearInterval(t);
      } else {
        el.textContent = Math.floor(cur);
      }
    }, stepTime);
  }
  const counterObserver = new IntersectionObserver(entries => {
    entries.forEach(e => {
      if (e.isIntersecting) {
        e.target.querySelectorAll('[data-target]').forEach(el => animateCounter(el, +el.dataset.target));
        counterObserver.unobserve(e.target);
      }
    });
  }, { threshold: 0.3 });
  const metricsEl = document.getElementById('track-metrics');
  if (metricsEl) counterObserver.observe(metricsEl);

  /* ── Track record tabs ── */
  const tabData = {
    '18th': [87, 214, 38, 12],
    '17th': [82, 189, 41, 9],
    '16th': [79, 165, 35, 8],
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
  // trigger counters on first tab switch if already visible
  const activeTab = document.querySelector('.track-tab.active');
  if(activeTab) switchTab(activeTab, '18th');

  /* ── Page-nav smooth scroll ── */
  document.querySelectorAll('.page-nav-link').forEach(link => {
    link.addEventListener('click', function(e) {
      const href = this.getAttribute('href');
      if (href.startsWith('#')) {
        e.preventDefault();
        document.querySelector(href)?.scrollIntoView({ behavior: 'smooth' });
        document.querySelectorAll('.page-nav-link').forEach(l => l.classList.remove('active'));
        this.classList.add('active');
      }
    });
  });

  /* ── Nav scroll effect ── */
  window.addEventListener('scroll', () => {
    document.getElementById('mainNav').style.borderBottomColor =
      window.scrollY > 60 ? 'rgba(200,150,62,0.35)' : 'rgba(200,150,62,0.2)';
  });
</script>
</body>
</html>

