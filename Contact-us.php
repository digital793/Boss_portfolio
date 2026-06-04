<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/bootstrap.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Contact – Thiru. Dayanidhi Maran</title>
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
      --text-dark: #1a1a1a;
      --text-mid: #4a4a4a;
      --text-light: #888;
      --border: #d8d2c8;
      --white: #ffffff;
      --font-display: 'Fjalla One', sans-serif;
      --font-body: 'Instrument Sans', sans-serif;
      --radius: 4px;
      --transition: 0.25s ease;
    }

    html { scroll-behavior: smooth; }

    body {
      font-family: var(--font-body);
      background: var(--cream);
      color: var(--text-dark);
      line-height: 1.6;
      -webkit-font-smoothing: antialiased;
    }

    /* ── NAV (Styles moved to shared footer) ── */

    /* ── HERO BAND ── */
    .page-hero {
      background: var(--white);
      text-align: center;
      padding: 134px 24px 48px;
      border-bottom: 1px solid var(--border);
    }
    .page-hero .eyebrow { font-size: 11px; letter-spacing: 0.18em; text-transform: uppercase; color: var(--gold); font-weight: 600; margin-bottom: 10px; }
    .page-hero h1 { font-family: var(--font-display); font-size: clamp(32px, 5vw, 48px); font-weight: 700; color: var(--navy); letter-spacing: -0.01em; }

    /* ── CONTACT BODY ── */
    .contact-wrapper {
      max-width: 1120px;
      margin: 0 auto;
      padding: 64px 32px 80px;
      display: grid;
      grid-template-columns: 1fr 1.8fr;
      gap: 64px;
      align-items: start;
    }

    /* ── LEFT INFO ── */
    .contact-info { position: sticky; top: 90px; }
    .contact-info h2 { font-family: var(--font-display); font-size: 30px; font-weight: 700; color: var(--navy); margin-bottom: 14px; }
    .contact-info .intro { font-size: 14.5px; color: var(--text-mid); line-height: 1.7; margin-bottom: 36px; max-width: 320px; }

    .info-block { margin-bottom: 26px; }
    .info-block h4 { font-size: 11px; text-transform: uppercase; letter-spacing: 0.15em; font-weight: 600; color: var(--gold); margin-bottom: 6px; }
    .info-block p, .info-block a { font-size: 14px; color: var(--text-dark); text-decoration: none; display: block; line-height: 1.6; transition: color var(--transition); }
    .info-block a:hover { color: var(--gold); }
    .info-block .highlight { color: var(--gold); font-weight: 500; }
    .info-block .phones { display: flex; gap: 16px; flex-wrap: wrap; }

    .socials { display: flex; flex-direction: column; gap: 8px; }
    .socials a { display: flex; align-items: center; gap: 10px; font-size: 14px; color: var(--text-dark); text-decoration: none; transition: color var(--transition); }
    .socials a:hover { color: var(--gold); }
    .socials a svg { width: 16px; height: 16px; flex-shrink: 0; fill: currentColor; }

    .divider { height: 1px; background: var(--border); margin: 28px 0; }

    /* ── FORM CARD ── */
    .form-card {
      background: var(--white);
      border: 1px solid var(--border);
      border-radius: 8px;
      padding: 44px 40px;
      box-shadow: 0 2px 24px rgba(13,27,42,0.06);
    }

    .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
    .form-group { display: flex; flex-direction: column; margin-bottom: 22px; }
    .form-group.full { grid-column: 1 / -1; }
    .form-group label { font-size: 12px; font-weight: 600; letter-spacing: 0.08em; text-transform: uppercase; color: var(--text-mid); margin-bottom: 7px; }
    .form-group input,
    .form-group select,
    .form-group textarea {
      font-family: var(--font-body);
      font-size: 14px;
      color: var(--text-dark);
      background: var(--cream);
      border: 1.5px solid var(--border);
      border-radius: var(--radius);
      padding: 11px 14px;
      outline: none;
      transition: border-color var(--transition), box-shadow var(--transition), background var(--transition);
      width: 100%;
      -webkit-appearance: none;
    }
    .form-group input::placeholder,
    .form-group textarea::placeholder { color: var(--text-light); }
    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus {
      border-color: var(--gold);
      background: var(--white);
      box-shadow: 0 0 0 3px rgba(201,146,43,0.12);
    }
    .form-group select { cursor: pointer; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' fill='none' viewBox='0 0 12 8'%3E%3Cpath d='M1 1l5 5 5-5' stroke='%23888' stroke-width='1.5' stroke-linecap='round'/%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right 14px center; padding-right: 36px; }
    .form-group textarea { resize: vertical; min-height: 130px; }

    .btn-submit {
      width: 100%;
      padding: 14px;
      background: var(--navy);
      color: var(--white);
      font-family: var(--font-body);
      font-size: 15px;
      font-weight: 600;
      letter-spacing: 0.04em;
      border: none;
      border-radius: var(--radius);
      cursor: pointer;
      transition: background var(--transition), transform 0.15s ease;
      margin-top: 4px;
    }
    .btn-submit:hover { background: #1d3350; transform: translateY(-1px); }
    .btn-submit:active { transform: translateY(0); }

    .success-msg {
      display: none;
      background: #eaf5ea;
      border: 1.5px solid #8bc88b;
      border-radius: var(--radius);
      padding: 14px 18px;
      font-size: 14px;
      color: #2a6b2a;
      margin-top: 16px;
      text-align: center;
    }

    /* ── ANIMATIONS ── */
    @keyframes fadeUp {
      from { opacity: 0; transform: translateY(18px); }
      to   { opacity: 1; transform: translateY(0); }
    }
    .fade-up { animation: fadeUp 0.55s ease both; }
    .delay-1 { animation-delay: 0.1s; }
    .delay-2 { animation-delay: 0.22s; }
    .delay-3 { animation-delay: 0.34s; }

    /* ── MOBILE ── */
    @media (max-width: 900px) {
      nav { height: 70px; }
      .nav-links, .nav-right { display: none; }
      .nav-hamburger { display: flex; }

      .contact-wrapper { grid-template-columns: 1fr; gap: 40px; padding: 40px 20px 60px; }
      .contact-info { position: static; }
      .form-card { padding: 28px 20px; }
      .form-row { grid-template-columns: 1fr; gap: 0; }

      .footer-inner { grid-template-columns: 1fr 1fr; gap: 32px; padding: 0 20px 40px; }
      .footer-bottom { flex-direction: column; gap: 6px; text-align: center; padding: 16px 20px; }
    }
    @media (max-width: 520px) {
      .footer-inner { grid-template-columns: 1fr; }
    }
  </style>
</head>
<body>

<?php $activePage = 'contact'; require __DIR__ . '/includes/partials/header.php'; ?>

<!-- PAGE HERO -->
<div class="page-hero fade-up">
  <p class="eyebrow">Contact Center</p>
  <h1>Get in Touch</h1>
</div>

<!-- MAIN CONTENT -->
<div class="contact-wrapper" id="contact-form-section">

  <!-- LEFT: INFO -->
  <aside class="contact-info fade-up delay-1">
    <h2>Let's Talk</h2>
    <p class="intro">Have some big idea or brand to develop and need help? Then reach out — we'd love to hear about your project and provide help.</p>

    <div class="info-block">
      <h4>Email</h4>
      <a href="mailto:beebs@gmail.com">beebs@gmail.com</a>
    </div>

    <div class="divider"></div>

    <div class="info-block">
      <h4>Phone</h4>
      <div class="phones">
        <a href="tel:+91xxxxxxxxxx">+91 xxxxxxxxxx</a>
        <a href="tel:+91xxxxxxxxxx">+91 xxxxxxxxxx</a>
      </div>
    </div>

    <div class="divider"></div>

    <div class="info-block">
      <h4>Address</h4>
      <p>Aminjikarai Community Centre, Anna Nagar, Chennai – 600040</p>
      <p>Open Monday–Saturday, <span class="highlight">9 AM – 5 PM</span></p>
    </div>

    <div class="divider"></div>

    <div class="info-block">
      <h4>Socials</h4>
      <div class="socials">
        <a href="#">
          <!-- Instagram -->
          <svg viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>
          Instagram
        </a>
        <a href="#">
          <!-- YouTube -->
          <svg viewBox="0 0 24 24"><path d="M23.495 6.205a3.007 3.007 0 00-2.088-2.088c-1.87-.501-9.396-.501-9.396-.501s-7.507-.01-9.396.501A3.007 3.007 0 00.527 6.205a31.247 31.247 0 00-.522 5.805 31.247 31.247 0 00.522 5.783 3.007 3.007 0 002.088 2.088c1.868.502 9.396.502 9.396.502s7.506 0 9.396-.502a3.007 3.007 0 002.088-2.088 31.247 31.247 0 00.5-5.783 31.247 31.247 0 00-.5-5.805zM9.609 15.601V8.408l6.264 3.602z"/></svg>
          Youtube
        </a>
        <a href="#">
          <!-- Twitter/X -->
          <svg viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
          Twitter/X
        </a>
        <a href="#">
          <!-- Facebook -->
          <svg viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
          Facebook
        </a>
      </div>
    </div>
  </aside>

  <!-- RIGHT: FORM -->
  <div class="form-card fade-up delay-2">
    <form id="contactForm" novalidate>
      <div class="form-row">
        <div class="form-group">
          <label for="name">Name</label>
          <input type="text" id="name" name="name" placeholder="Enter Full Name" required />
        </div>
        <div class="form-group">
          <label for="contact">Contact No</label>
          <input type="tel" id="contact" name="contact" placeholder="Enter Contact No" />
        </div>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label for="query">Query</label>
          <select id="query" name="query">
            <option value="" disabled selected>Select Query type</option>
            <option>General Inquiry</option>
            <option>Constituency Issue</option>
            <option>Media Request</option>
            <option>Event / Meeting</option>
            <option>Other</option>
          </select>
        </div>
        <div class="form-group">
          <label for="ward">Ward</label>
          <select id="ward" name="ward">
            <option value="" disabled selected>Select Your Ward</option>
            <option>Ward 1</option>
            <option>Ward 2</option>
            <option>Ward 3</option>
            <option>Ward 4</option>
            <option>Ward 5</option>
          </select>
        </div>
      </div>

      <div class="form-group">
        <label for="message">Message</label>
        <textarea id="message" name="message" placeholder="Enter Your Message" required></textarea>
      </div>

      <button type="submit" class="btn-submit">Submit</button>
      <div class="success-msg" id="successMsg">✓ Your message has been sent! We'll get back to you soon.</div>
    </form>
  </div>

</div>

<?php require __DIR__ . '/includes/partials/footer.php'; ?>

<script>
  // Hamburger is handled globally by footer include (window.bossToggleMenu)

  // Form submit → MySQL via contact_submit.php
  document.getElementById('contactForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const name = document.getElementById('name').value.trim();
    const msg  = document.getElementById('message').value.trim();
    if (!name || !msg) {
      alert('Please fill in your name and message.');
      return;
    }
    const btn = this.querySelector('.btn-submit');
    const fd = new FormData(this);
    btn.textContent = 'Sending…';
    btn.disabled = true;
    fetch('<?= htmlspecialchars(site_url('contact_submit.php'), ENT_QUOTES, 'UTF-8') ?>', { method: 'POST', body: fd })
      .then(function(r) { return r.json(); })
      .then(function(data) {
        btn.textContent = 'Submit';
        btn.disabled = false;
        if (data.ok) {
          document.getElementById('successMsg').style.display = 'block';
          document.getElementById('contactForm').reset();
          setTimeout(function() { document.getElementById('successMsg').style.display = 'none'; }, 6000);
        } else {
          alert(data.error || 'Could not send.');
        }
      })
      .catch(function() {
        btn.textContent = 'Submit';
        btn.disabled = false;
        alert('Network error.');
      });
  });

  // Intersection observer for fade-up
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(e => { if (e.isIntersecting) { e.target.style.opacity = 1; } });
  }, { threshold: 0.1 });
  document.querySelectorAll('.fade-up').forEach(el => observer.observe(el));
</script>
</body>
</html>
