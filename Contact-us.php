<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/bootstrap.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <?php seo_render_meta_tags('Contact-us', 'Contact - Thiru. Dayanidhi Maran', 'Get in touch with Dayanidhi Maran\'s office for queries and assistance.'); ?>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Fjalla+One&family=Instrument+Sans:wght@300;400;500;600;700&family=Public+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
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

    .section-header { text-align: center; margin-bottom: 3.5rem; }
    .section-eyebrow { font-family: 'Public Sans', sans-serif; font-weight: 600; font-size: 0.9rem; text-transform: uppercase; letter-spacing: 0.1em; background: var(--gold-gradient); -webkit-background-clip: text; -webkit-text-fill-color: transparent; color: transparent; display: inline-block; margin-bottom: 0.5rem; }
    .section-title { font-family: var(--font-display); font-size: 3rem; font-weight: 400; color: var(--navy); text-transform: uppercase; margin-bottom: 1.2rem; }

    /* ── CONTACT ── */
    #contact {
      padding: 134px 5% 4rem;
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
      -webkit-appearance: none;
    }
    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus {
      border-color: transparent;
      background-image: linear-gradient(#FCFBF8, #FCFBF8), var(--gold-gradient);
      background-origin: border-box;
      background-clip: padding-box, border-box;
    }
    .form-group select { cursor: pointer; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' fill='none' viewBox='0 0 12 8'%3E%3Cpath d='M1 1l5 5 5-5' stroke='%23888' stroke-width='1.5' stroke-linecap='round'/%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right 14px center; padding-right: 36px; }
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
      
      .contact-inner { grid-template-columns: 1fr; gap: 3rem; }

      .footer-inner { grid-template-columns: 1fr 1fr; gap: 32px; padding: 0 20px 40px; }
      .footer-bottom { flex-direction: column; gap: 6px; text-align: center; padding: 16px 20px; }
    }
    @media (max-width: 520px) {
      .footer-inner { grid-template-columns: 1fr; }
      .form-row { grid-template-columns: 1fr; gap: 0; }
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

<?php $activePage = 'contact'; require __DIR__ . '/includes/partials/header.php'; ?>

<!-- CONTACT -->
<section id="contact">
  <div class="section-header fade-up">
    <span class="section-eyebrow">Contact Centre</span>
    <h2 class="section-title">Get in Touch</h2>
  </div>
  <div class="contact-inner">
    <div class="contact-info fade-up delay-1">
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
              <path d="M14.6669 11.2797V13.2797C14.6677 13.4654 14.6297 13.6492 14.5553 13.8193C14.4809 13.9894 14.3718 14.1421 14.235 14.2676C14.0982 14.3932 13.9367 14.4887 13.7608 14.5482C13.5849 14.6077 13.3985 14.6298 13.2136 14.6131C11.1622 14.3902 9.19161 13.6892 7.46028 12.5664C5.8495 11.5428 4.48384 10.1772 3.46028 8.56641C2.3336 6.82721 1.63244 4.84707 1.41361 2.78641C1.39695 2.60205 1.41886 2.41625 1.47795 2.24082C1.53703 2.0654 1.63199 1.9042 1.75679 1.76749C1.88159 1.63077 2.03348 1.52155 2.20281 1.44675C2.37213 1.37196 2.55517 1.33325 2.74028 1.33307H4.74028C5.06382 1.32989 5.37748 1.44446 5.62279 1.65543C5.8681 1.8664 6.02833 2.15937 6.07361 2.47974C6.15803 3.11978 6.31458 3.74822 6.54028 4.35307C6.62998 4.59169 6.64939 4.85102 6.59622 5.10033C6.54305 5.34964 6.41952 5.57848 6.24028 5.75974L5.39361 6.60641C6.34265 8.27544 7.72458 9.65737 9.39361 10.6064L10.2403 9.75974C10.4215 9.5805 10.6504 9.45697 10.8997 9.4038C11.149 9.35063 11.4083 9.37004 11.6469 9.45974C12.2518 9.68544 12.8802 9.84199 13.5203 9.92641C13.8441 9.97209 14.1399 10.1352 14.3513 10.3847C14.5627 10.6343 14.6751 10.9528 14.6669 11.2797Z" stroke="currentColor" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round"/>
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
    <div class="contact-form fade-up delay-2">
      <form id="contactForm" novalidate>
      <div class="form-row">
        <div class="form-group">
          <label>Name</label>
          <input type="text" id="name" name="name" required placeholder="Enter Full Name">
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
        <textarea id="message" name="message" required placeholder="Enter Your Message"></textarea>
      </div>
      <button type="submit" class="form-submit">Submit</button>
      <div class="success-msg" id="successMsg">✓ Your message has been sent! We'll get back to you soon.</div>
      </form>
    </div>
  </div>
</section>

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
    const btn = this.querySelector('.form-submit');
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
