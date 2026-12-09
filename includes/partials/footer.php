<?php
declare(strict_types=1);

if (!isset($activePage)) {
    $activePage = '';
}
?>

<!-- FOOTER -->
<footer class="notranslate" translate="no">
  <div class="footer-grid footer-inner">
    <div class="footer-col">
      <h4>Contact Us</h4>
      <div class="contact-row" style="margin-top:1rem;gap:0.75rem;display:flex;align-items:flex-start;">
        <span class="contact-icon" style="color:var(--gold);flex-shrink:0;margin-top:0.1rem;">
          <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M13.3346 6.66634C13.3346 9.99501 9.64197 13.4617 8.40197 14.5323C8.28645 14.6192 8.14583 14.6662 8.0013 14.6662C7.85677 14.6662 7.71615 14.6192 7.60064 14.5323C6.36064 13.4617 2.66797 9.99501 2.66797 6.66634C2.66797 5.25185 3.22987 3.8953 4.23007 2.89511C5.23026 1.89491 6.58681 1.33301 8.0013 1.33301C9.41579 1.33301 10.7723 1.89491 11.7725 2.89511C12.7727 3.8953 13.3346 5.25185 13.3346 6.66634Z" stroke="currentColor" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M8 8.66699C9.10457 8.66699 10 7.77156 10 6.66699C10 5.56242 9.10457 4.66699 8 4.66699C6.89543 4.66699 6 5.56242 6 6.66699C6 7.77156 6.89543 8.66699 8 8.66699Z" stroke="currentColor" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
        </span>
        <span class="contact-val" style="font-size:0.85rem;color:#fff;line-height:1.4;"><?= h(cms_setting_get('contact_address', '104, North Avenue, Parliament House, New Delhi - 110001')) ?></span>
      </div>
      <div class="contact-row" style="margin-top:1rem;gap:0.75rem;display:flex;align-items:center;">
        <span class="contact-icon" style="color:var(--gold);flex-shrink:0;">
          <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M13.332 2.66699H2.66536C1.92898 2.66699 1.33203 3.26395 1.33203 4.00033V12.0003C1.33203 12.7367 1.92898 13.3337 2.66536 13.3337H13.332C14.0684 13.3337 14.6654 12.7367 14.6654 12.0003V4.00033C14.6654 3.26395 14.0684 2.66699 13.332 2.66699Z" stroke="currentColor" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M14.6654 4.66699L8.68536 8.46699C8.47955 8.59594 8.24158 8.66433 7.9987 8.66433C7.75582 8.66433 7.51785 8.59594 7.31203 8.46699L1.33203 4.66699" stroke="currentColor" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
        </span>
        <span class="contact-val" style="font-size:0.85rem;color:#fff;"><?= h(cms_setting_get('contact_email', 'dm@sansad.nic.in')) ?></span>
      </div>
      <div class="contact-row" style="margin-top:1rem;gap:0.75rem;display:flex;align-items:center;">
        <span class="contact-icon" style="color:var(--gold);flex-shrink:0;">
          <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
            <g clip-path="url(#clip0_footer_phone)">
              <path d="M14.6669 11.2797V13.2797C14.6677 13.4654 14.6297 13.6492 14.5553 13.8193C14.4809 13.9894 14.3718 14.1421 14.235 14.2676C14.0982 14.3932 13.9367 14.4887 13.7608 14.5482C13.5849 14.6077 13.3985 14.6298 13.2136 14.6131C11.1622 14.3902 9.19161 13.6892 7.46028 12.5664C5.8495 11.5428 4.48384 10.1772 3.46028 8.56641C2.3336 6.82721 1.63244 4.84707 1.41361 2.78641C1.39695 2.60205 1.41886 2.41625 1.47795 2.24082C1.53703 2.0654 1.63199 1.9042 1.75679 1.76749C1.88159 1.63077 2.03348 1.52155 2.20281 1.44675C2.37213 1.37196 2.55517 1.33325 2.74028 1.33307H4.74028C5.06382 1.32989 5.37748 1.44446 5.62279 1.65543C5.8681 1.8664 6.02833 2.15937 6.07361 2.47974C6.15803 3.11978 6.31458 3.74822 6.54028 4.35307C6.62998 4.59169 6.64939 4.85102 6.59622 5.10033C6.54305 5.34964 6.41952 5.57848 6.24028 5.75974L5.39361 6.60641C6.34265 8.27544 7.72458 9.65737 9.39361 10.6064L10.2403 9.75974C10.4215 9.5805 10.6504 9.45697 10.8997 9.4038C11.149 9.35063 11.4083 9.37004 11.6469 9.45974C12.2518 9.68544 12.8802 9.84199 13.5203 9.92641C13.8441 9.97209 14.1399 10.1352 14.3513 10.3847C14.5627 10.6343 14.6751 10.9528 14.6669 11.2797Z" stroke="currentColor" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round"/>
            </g>
            <defs>
              <clipPath id="clip0_footer_phone">
                <rect width="16" height="16" fill="white"/>
              </clipPath>
            </defs>
          </svg>
        </span>
        <span class="contact-val" style="font-size:0.85rem;color:#fff;"><?= h(cms_setting_get('contact_phone', '+91-11-23034567')) ?></span>
      </div>
    </div>
    <div class="footer-col">
      <h4>Quick Links</h4>
      <ul>
        <li><a href="<?= h(site_url('about-us.php')) ?>">About</a></li>
        <li><a href="<?= h(site_url('work-as-MP.php')) ?>">Work as MP</a></li>
        <li><a href="<?= h(site_url('speeches.php')) ?>">Speeches</a></li>
        <li><a href="<?= h(site_url('index.php#sports')) ?>">DMK Sports Development Wing</a></li>
        <li><a href="<?= h(site_url('press_kit.php')) ?>">Press</a></li>
        <li><a href="<?= h(site_url('contact-us.php')) ?>">Contact</a></li>
      </ul>
    </div>
    <div class="footer-col">
      <h4>Legacy</h4>
      <ul>
        <li><a href="<?= h(site_url('about-us.php#legacy')) ?>">About Murasoli Maran</a></li>
        <li><a href="<?= h(site_url('portfolio.php')) ?>">Past Work</a></li>
        <li><a href="<?= h(site_url('about-us.php#voices')) ?>">Testimonials</a></li>
        <li><a href="<?= h(site_url('portfolio.php')) ?>">Collaborations</a></li>
      </ul>
    </div>
    <div class="footer-col">
      <h4>Stay in Loop</h4>
      <div class="footer-bottom-socials" style="margin-bottom:1.5rem;">
        <a href="<?= h(cms_setting_get('social_facebook', 'https://www.facebook.com/dayanidhi.maran.official/')) ?>" aria-label="Facebook" target="_blank" rel="noopener">
          <svg width="18" height="18" viewBox="0 0 13 22" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M12 1H9C7.67392 1 6.40215 1.52678 5.46447 2.46447C4.52678 3.40215 4 4.67392 4 6V9H1V13H4V21H8V13H11L12 9H8V6C8 5.73478 8.10536 5.48043 8.29289 5.29289C8.48043 5.10536 8.73478 5 9 5H12V1Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
        </a>
        <a href="<?= h(cms_setting_get('social_youtube', 'https://www.youtube.com/hashtag/dayanidhimaran')) ?>" aria-label="YouTube" target="_blank" rel="noopener">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M2.5005 17C1.80192 13.7033 1.80192 10.2967 2.5005 7C2.59228 6.66521 2.76963 6.36007 3.0151 6.11461C3.26057 5.86914 3.5657 5.69179 3.9005 5.6C9.26394 4.71146 14.737 4.71146 20.1005 5.6C20.4353 5.69179 20.7404 5.86914 20.9859 6.11461C21.2314 6.36007 21.4087 6.66521 21.5005 7C22.1991 10.2967 22.1991 13.7033 21.5005 17C21.4087 17.3348 21.2314 17.6399 20.9859 17.8854C20.7404 18.1309 20.4353 18.3082 20.1005 18.4C14.7371 19.2887 9.26393 19.2887 3.9005 18.4C3.5657 18.3082 3.26057 18.1309 3.0151 17.8854C2.76963 17.6399 2.59228 17.3348 2.5005 17Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M10 15L15 12L10 9V15Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
        </a>
        <a href="<?= h(cms_setting_get('social_instagram', 'https://www.instagram.com/dayanidhimaranmp/?hl=en')) ?>" aria-label="Instagram" target="_blank" rel="noopener">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M17 2H7C4.23858 2 2 4.23858 2 7V17C2 19.7614 4.23858 22 7 22H17C19.7614 22 22 19.7614 22 17V7C22 4.23858 19.7614 2 17 2Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M15.9997 11.3703C16.1231 12.2025 15.981 13.0525 15.5935 13.7993C15.206 14.5461 14.5929 15.1517 13.8413 15.53C13.0898 15.9082 12.2382 16.0399 11.4075 15.9062C10.5768 15.7726 9.80947 15.3804 9.21455 14.7855C8.61962 14.1905 8.22744 13.4232 8.09377 12.5925C7.96011 11.7619 8.09177 10.9102 8.47003 10.1587C8.84829 9.40716 9.45389 8.79404 10.2007 8.40654C10.9475 8.01904 11.7975 7.87689 12.6297 8.0003C13.4786 8.12619 14.2646 8.52176 14.8714 9.12861C15.4782 9.73545 15.8738 10.5214 15.9997 11.3703Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M17.5 6.5H17.51" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
        </a>
        <a href="<?= h(cms_setting_get('social_twitter', 'https://x.com/Dayanidhi_Maran')) ?>" aria-label="X" target="_blank" rel="noopener">
          <svg width="18" height="18" viewBox="0 0 17 19" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M16.3889 16.8478L10.5201 7.62469L16.311 1.25438C16.442 1.10674 16.5095 0.913434 16.4989 0.716365C16.4883 0.519295 16.4005 0.334346 16.2544 0.201615C16.1084 0.0688843 15.9159 -0.00092985 15.7187 0.00730857C15.5215 0.015547 15.3355 0.101174 15.201 0.245625L9.6848 6.31312L5.88886 0.347813C5.82117 0.24127 5.72769 0.153535 5.61707 0.0927355C5.50645 0.0319361 5.38227 3.91221e-05 5.25605 8.87202e-08H0.756048C0.621574 -6.53095e-05 0.489556 0.0360256 0.373817 0.104494C0.258079 0.172962 0.162878 0.271288 0.0981828 0.389177C0.0334877 0.507066 0.00167865 0.64018 0.00608614 0.774582C0.0104936 0.908984 0.0509556 1.03973 0.123235 1.15313L5.99199 10.3753L0.201048 16.7503C0.133423 16.823 0.0808886 16.9083 0.0464895 17.0014C0.0120905 17.0945 -0.00348926 17.1935 0.000653776 17.2927C0.00479681 17.3918 0.0285803 17.4892 0.0706251 17.5791C0.11267 17.669 0.17214 17.7496 0.245589 17.8164C0.319038 17.8831 0.405005 17.9346 0.498507 17.9679C0.592008 18.0012 0.691186 18.0156 0.79029 18.0103C0.889395 18.0049 0.986456 17.98 1.07585 17.9369C1.16524 17.8937 1.24518 17.8333 1.31105 17.7591L6.8273 11.6916L10.6232 17.6569C10.6915 17.7625 10.7852 17.8494 10.8958 17.9093C11.0064 17.9693 11.1303 18.0005 11.256 18H15.756C15.8904 18 16.0222 17.9638 16.1378 17.8954C16.2534 17.827 16.3485 17.7288 16.4132 17.611C16.4779 17.4933 16.5097 17.3604 16.5054 17.2261C16.5012 17.0918 16.4609 16.9612 16.3889 16.8478ZM11.6676 16.5L2.12199 1.5H4.84074L14.3901 16.5H11.6676Z" fill="currentColor"/>
          </svg>
        </a>
      </div>
    </div>
  </div>
  <div class="footer-bottom" style="margin-top: 4rem; text-align: center; display: flex; flex-direction: column; gap: 0.5rem; align-items: center;">
    <p style="color: rgba(255,255,255,0.7); font-size: 0.85rem; font-family: var(--font-body); font-weight: 300;">Official Website of Member of Parliament</p>
    <p class="footer-copyright" style="color: var(--gold); font-size: 0.85rem; font-family: var(--font-body); font-weight: 500;">© 2026 Thiru. Dayanidhi Maran. All rights reserved.</p>
  </div>
</footer>

<div id="google_translate_element" style="display:none"></div>

<style>
  /* Hide all Google Translate UI (no design compromise) */
  iframe.goog-te-banner-frame { display: none !important; }
  .goog-te-banner-frame { display: none !important; }
  .goog-te-banner-frame.skiptranslate { display: none !important; }
  .goog-te-banner-frame { visibility: hidden !important; height: 0 !important; width: 0 !important; }
  .goog-te-gadget { display: none !important; }
  .goog-te-menu-value { display: none !important; }
  #goog-gt-tt, .goog-te-balloon-frame { display: none !important; }
  html, body { top: 0 !important; margin-top: 0 !important; }
  body { position: static !important; }

  /* Navbar — Figma: black @ 70% opacity + 12px background blur (all pages) */
  #mainNav {
    background: rgba(0, 0, 0, 0.7);
    -webkit-backdrop-filter: blur(12px);
    backdrop-filter: blur(12px);
    display: flex; align-items: center; justify-content: space-between;
    padding: 0 5%;
    height: 78px;
    position: fixed; top: 0; left: 0; right: 0; z-index: 1000;
    border-bottom: 1px solid rgba(255,255,255,0.08);
    transition: background 0.3s ease, height 0.3s ease;
  }

  .nav-brand {
    display: flex;
    flex-direction: column;
    gap: 0.2rem;
    min-width: 210px;
  }
  .nav-brand-main-link {
    text-decoration: none;
  }
  .nav-brand-main {
    font-family: var(--font-display);
    color: #fff;
    font-size: 1rem;
    font-weight: 400;
    line-height: 1.2;
  }
  .nav-brand-sub {
    font-size: 0.65rem;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    color: rgba(255,255,255,0.48);
  }

  .nav-links {
    display: flex; gap: clamp(1rem, 2vw, 1.5rem); list-style: none;
    align-items: center;
    justify-content: center;
    flex: 1;
    margin: 0 1.5rem;
  }
  .nav-links a {
    color: rgba(255,255,255,0.82);
    text-decoration: none;
    font-size: 1rem;
    letter-spacing: 0;
    font-weight: 500;
    transition: color 0.2s, opacity 0.2s;
  }
  .nav-links a.active,
  .nav-links a:hover { color: var(--gold); }

  .nav-right {
    display: flex;
    align-items: center;
    gap: 0.9rem;
    min-width: 140px;
    justify-content: flex-end;
  }

  .nav-actions {
    display: flex;
    align-items: center;
    gap: 1.2rem;
    justify-content: flex-end;
  }

  .nav-lang {
    display: inline-flex;
    align-items: center;
    gap: 0.45rem;
    background: rgba(255,255,255,0.08);
    color: #fff;
    border: 1px solid rgba(255,255,255,0.1);
    border-radius: 10px;
    padding: 0.62rem 0.9rem;
    font-size: 1rem;
    font-weight: 500;
    line-height: 1;
    cursor: pointer;
    transition: all 0.2s;
  }
  .nav-lang:hover { background: rgba(255,255,255,0.15); border-color: rgba(255,255,255,0.25); }

  /* Shared Footer Styles */
  footer {
    background-color: var(--navy);
    background-image: 
      linear-gradient(rgba(13, 27, 42, 0.55), rgba(13, 27, 42, 0.55)),
      url('<?= h(site_url("Boss%20Website%20Assets/hero_banners/footer.png")) ?>');
    background-size: 100% auto;
    background-position: center top;
    background-repeat: no-repeat;
    padding: 6rem 5% 14rem;
    color: rgba(255,255,255,0.65);
    position: relative;
  }
  .footer-grid {
    display: grid; grid-template-columns: 1.3fr 1fr 1fr 1fr;
    gap: 3rem; max-width: 1100px; margin: 0 auto 3rem;
  }
  .footer-col h4 {
    font-family: var(--font-display);
    font-size: 1.4rem;
    text-transform: none;
    letter-spacing: 0;
    color: #fff;
    margin-bottom: 1.5rem;
    font-weight: 400;
  }
  .footer-col ul { list-style: none; display: flex; flex-direction: column; gap: 0.8rem; }
  .footer-col a {
    color: #fff;
    text-decoration: none;
    font-size: 0.85rem;
    font-weight: 300;
    transition: color 0.2s;
  }
  .footer-col a:hover { color: var(--gold); }
  .footer-bottom {
    padding-top: 2rem;
    max-width: 1100px; margin: 0 auto;
  }
  .footer-bottom-socials { display: flex; gap: 1.2rem; align-items: center; }
  .footer-bottom-socials a {
    color: #fff;
    text-decoration: none;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
  }
  .footer-bottom-socials a:hover { 
    color: var(--gold);
    transform: translateY(-3px);
  }

  .nav-lang-icon {
    width: 18px;
    height: 18px;
    stroke: currentColor;
    stroke-width: 1.5;
  }

  .nav-cta {
    background: var(--gold);
    color: var(--navy) !important;
    border: none;
    padding: 0.72rem 1.2rem;
    border-radius: 10px;
    font-size: 1rem;
    font-weight: 600;
    letter-spacing: 0;
    cursor: pointer;
    transition: background 0.2s, transform 0.2s;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    justify-content: center;
  }
  .nav-cta:hover { background: var(--gold-light); transform: translateY(-1px); }

  /* MOBILE MENU — Fullscreen Premium Experience */
  .mobile-menu {
    position: fixed;
    inset: 0;
    background: rgba(13, 27, 46, 0.98);
    -webkit-backdrop-filter: blur(20px);
    backdrop-filter: blur(20px);
    z-index: 2000;
    display: flex;
    flex-direction: column;
    padding: 1.5rem;
    opacity: 0;
    visibility: hidden;
    transform: translateY(20px);
    transition: all 0.5s cubic-bezier(0.16, 1, 0.3, 1);
  }

  .mobile-menu.open {
    opacity: 1;
    visibility: visible;
    transform: translateY(0);
  }

  .mobile-menu-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 2rem;
  }

  .menu-close {
    background: none;
    border: none;
    color: #fff;
    font-size: 2rem;
    line-height: 1;
    cursor: pointer;
    padding: 0.5rem;
    transition: transform 0.3s ease;
  }
  .menu-close:hover { transform: rotate(90deg); }

  .mobile-menu-links {
    display: flex;
    flex-direction: column;
    gap: 0.8rem;
    margin-bottom: 2rem;
  }

  .mobile-menu-links a {
    color: #fff;
    text-decoration: none;
    font-family: var(--font-display);
    font-size: 1.5rem;
    font-weight: 600;
    opacity: 0;
    transform: translateX(-20px);
    transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
  }

  .mobile-menu.open .mobile-menu-links a {
    opacity: 1;
    transform: translateX(0);
  }

  /* Staggered animation for links */
  .mobile-menu.open .mobile-menu-links a:nth-child(1) { transition-delay: 0.1s; }
  .mobile-menu.open .mobile-menu-links a:nth-child(2) { transition-delay: 0.15s; }
  .mobile-menu.open .mobile-menu-links a:nth-child(3) { transition-delay: 0.2s; }
  .mobile-menu.open .mobile-menu-links a:nth-child(4) { transition-delay: 0.25s; }
  .mobile-menu.open .mobile-menu-links a:nth-child(5) { transition-delay: 0.3s; }
  .mobile-menu.open .mobile-menu-links a:nth-child(6) { transition-delay: 0.35s; }
  .mobile-menu.open .mobile-menu-links a:nth-child(7) { transition-delay: 0.4s; }

  .mobile-menu-links a.active { color: var(--gold); }

  .mobile-menu-footer {
    display: flex;
    flex-direction: column;
    gap: 1rem;
    padding-top: 1.5rem;
    border-top: 1px solid rgba(255,255,255,0.1);
  }

  .mobile-lang {
    width: fit-content;
    padding: 0.6rem 1.2rem !important;
    background: rgba(255,255,255,0.05) !important;
    border-radius: 10px !important;
    font-size: 1rem !important;
  }

  .mobile-menu .nav-cta {
    width: 100%;
    padding: 0.9rem !important;
    font-size: 1rem !important;
    text-align: center;
    border-radius: 10px !important;
  }

  /* Hamburger refinement */
  .nav-hamburger {
    width: 30px;
    height: 20px;
    position: relative;
    display: none; /* Shown via media query */
    flex-direction: column;
    justify-content: space-between;
    background: none;
    border: none;
    cursor: pointer;
    padding: 0;
  }

  .nav-hamburger span {
    width: 100%;
    height: 2px;
    background: #fff;
    border-radius: 2px;
    transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
  }

  @media (max-width: 1024px) {
    .nav-links, .nav-right { display: none; }
    .nav-hamburger { display: flex; }
    .nav-actions { gap: 0.8rem; }
    .nav-lang { padding: 0.5rem; border-radius: 8px; }
    #langToggleText { display: none; }
  }

  /* Global Overflow and Typography Optimization for Translations */
  html, body {
    max-width: 100vw;
    overflow-x: clip !important;
    position: relative;
    width: 100%;
    margin: 0;
    padding: 0;
  }

  /* Prevent Google Translate from pushing content down or adding extra space */
  body { 
    top: 0 !important; 
    position: static !important; 
  }
  .goog-te-banner-frame, 
  .goog-te-gadget,
  .goog-te-gadget-simple,
  .goog-te-gadget-icon,
  .goog-te-menu-value,
  .goog-te-spinner-pos { 
    display: none !important; 
  }
  .skiptranslate { display: none !important; }
  .goog-tooltip { display: none !important; }
  .goog-tooltip:hover { display: none !important; }
  .goog-text-highlight { background-color: transparent !important; border: none !important; box-shadow: none !important; }
  #goog-gt-tt { display: none !important; visibility: hidden !important; }
  
  /* Optimize all text elements for longer translations (like Tamil) */
  * {
    word-wrap: break-word !important;
    overflow-wrap: break-word !important;
    word-break: normal !important;
    max-width: 100% !important;
  }

  /* Robust Typography Scaling */
  h1 { font-size: clamp(2.2rem, 10vw, 4.5rem) !important; line-height: 1.1 !important; }
  h2, .section-title { font-size: clamp(1.8rem, 8vw, 3rem) !important; line-height: 1.2 !important; }
  h3 { font-size: clamp(1.4rem, 6vw, 2.2rem) !important; }
  
  /* Specific Fix for Home Metrics and Press Page Sections */
  .press-kit-grid, .press-guidelines-grid, .constituency-stats {
    display: grid !important;
    grid-template-columns: 1fr !important;
    width: 100% !important;
    gap: 1.5rem !important;
  }
  
  @media (min-width: 601px) {
    .constituency-stats { grid-template-columns: repeat(2, 1fr) !important; }
  }
  
  @media (min-width: 901px) {
    .track-metrics {
      display: grid !important;
      grid-template-columns: repeat(4, 1fr) !important;
      width: 100% !important;
      gap: 1.5rem !important;
    }
  }
  
  @media (min-width: 1025px) {
    .constituency-stats { grid-template-columns: repeat(2, 1fr) !important; }
    .press-kit-grid, .press-guidelines-grid { grid-template-columns: 1fr 1fr !important; }
  }

  /* Constituency Section Optimization */
  .constituency-inner {
    display: grid !important;
    grid-template-columns: 1fr !important;
    gap: 3rem !important;
  }

  @media (min-width: 1025px) {
    .constituency-inner {
      grid-template-columns: 1.2fr 1fr !important;
    }
  }

  .map-container {
    width: 100% !important;
    max-width: 100% !important;
    padding: 1rem !important;
    box-sizing: border-box !important;
  }

  .map-legend {
    display: flex !important;
    flex-wrap: wrap !important;
    gap: 1rem !important;
    justify-content: center !important;
    margin-top: 1.5rem !important;
  }

  .c-stat {
    padding: 1.5rem !important;
    min-height: 160px !important;
    display: flex !important;
    flex-direction: column !important;
    justify-content: center !important;
    align-items: center !important;
  }

  .c-stat-num {
    font-size: clamp(1.5rem, 6vw, 2.2rem) !important;
    line-height: 1.2 !important;
    margin: 0.5rem 0 !important;
  }

  /* Metric Number Scaling for Tamil */
  .metric-num {
    font-size: clamp(2rem, 12vw, 3.5rem) !important;
    word-break: break-all !important;
    line-height: 1 !important;
  }

  /* Press Page Content Boxes */
  .press-download-box, .press-guideline-item {
    padding: 1.5rem !important;
    width: 100% !important;
    box-sizing: border-box !important;
  }

  .press-download-box h2, .press-download-box h3 {
    font-size: clamp(1.3rem, 5vw, 2rem) !important;
  }

  /* Specific Fix for Section Headers */
  .section-header {
    width: 100%;
    padding: 0 5%;
    margin-left: auto;
    margin-right: auto;
    box-sizing: border-box;
  }

  /* Ensure Nav stays within viewport and doesn't clip */
  #mainNav {
    width: 100vw !important;
    max-width: 100vw !important;
    box-sizing: border-box !important;
    left: 0 !important;
    right: 0 !important;
    margin: 0 !important;
    padding: 0 5% !important;
  }

  /* Specific adjustments for Tamil translation */
  html[lang="ta"] body {
    font-size: 16px !important; /* Standardize base font to 16px for Tamil readability */
  }
  
  /* Ensure small text (labels, buttons, metadata) is at least 14px in Tamil */
  html[lang="ta"] span,
  html[lang="ta"] p,
  html[lang="ta"] a,
  html[lang="ta"] label,
  html[lang="ta"] small,
  html[lang="ta"] li,
  html[lang="ta"] div:not(:has(*)),
  html[lang="ta"] .proj-year,
  html[lang="ta"] .stat-label,
  html[lang="ta"] .nav-brand-sub,
  html[lang="ta"] .metric-label,
  html[lang="ta"] .section-eyebrow,
  html[lang="ta"] .ls-badge,
  html[lang="ta"] .ls-term,
  html[lang="ta"] .ls-mini-stat .l,
  html[lang="ta"] .project-cat,
  html[lang="ta"] .project-desc,
  html[lang="ta"] .project-footer,
  html[lang="ta"] .sector-info p,
  html[lang="ta"] .footer-col h5,
  html[lang="ta"] .footer-bottom,
  html[lang="ta"] .oath-eyebrow,
  html[lang="ta"] .oath-sub,
  html[lang="ta"] .tl-year,
  html[lang="ta"] .edu-num,
  html[lang="ta"] .edu-cat,
  html[lang="ta"] .edu-inst,
  html[lang="ta"] .track-tab,
  html[lang="ta"] .track-stat .lbl,
  html[lang="ta"] .track-stat .sub,
  html[lang="ta"] .ack-issuer,
  html[lang="ta"] .ack-year,
  html[lang="ta"] .sports-card-badge,
  html[lang="ta"] .sports-card-desc,
  html[lang="ta"] .sports-mini-stat .lbl,
  html[lang="ta"] .facilities-header p,
  html[lang="ta"] .facility-stat .lbl,
  html[lang="ta"] .beyond-badge,
  html[lang="ta"] .beyond-card-sub,
  html[lang="ta"] .legacy-meta-item .label,
  html[lang="ta"] .legacy-meta-item .val,
  html[lang="ta"] .legacy-quote-attr,
  html[lang="ta"] .info-block h4,
  html[lang="ta"] .form-group label,
  html[lang="ta"] .hero-eyebrow,
  html[lang="ta"] .download-card .kit-eyebrow,
  html[lang="ta"] .file-name,
  html[lang="ta"] .file-size {
    font-size: 14px !important;
    line-height: 1.4 !important;
  }

  /* Specific overrides for elements that might be smaller than 14px */
  html[lang="ta"] .nav-links a,
  html[lang="ta"] .footer-links a {
    font-size: 14px !important;
    line-height: 1.4 !important;
  }

  html[lang="ta"] .section-title {
    font-size: clamp(1.6rem, 7vw, 2.8rem) !important;
  }

  /* Shared motion system — page transitions use overlay only (no harsh whole-page blink) */
  body.motion-ready { opacity: 1; }

  .page-transition-overlay {
    position: fixed;
    inset: 0;
    z-index: 9999;
    pointer-events: none;
    opacity: 0;
    background: linear-gradient(
      155deg,
      rgba(13, 27, 46, 0.96) 0%,
      rgba(13, 27, 46, 0.9) 40%,
      rgba(21, 34, 54, 0.94) 100%
    );
    -webkit-backdrop-filter: blur(8px);
    backdrop-filter: blur(8px);
    transition: opacity 0.45s cubic-bezier(0.22, 1, 0.36, 1);
  }

  body.is-leaving .page-transition-overlay {
    opacity: 1;
    pointer-events: auto;
  }

  /* Next page: start covered, then ease overlay away */
  .page-transition-overlay.pt-cover {
    opacity: 1;
    transition: none;
  }
  .page-transition-overlay.pt-reveal {
    opacity: 0;
    transition: opacity 0.55s cubic-bezier(0.16, 1, 0.3, 1);
  }

  .reveal, .fade-up {
    will-change: transform, opacity;
  }
  .reveal:not(.visible),
  .fade-up:not(.visible) {
    opacity: 0;
    transform: translateY(20px);
  }

  .slide-up-overshoot {
    transition: opacity 0.8s ease, transform 0.8s cubic-bezier(0.22,1,0.36,1);
  }
  .slide-up-overshoot:not(.visible) {
    opacity: 0;
    transform: translateY(30px);
  }
  .slide-up-overshoot.visible {
    opacity: 1;
    transform: translateY(0);
  }

  .initiative-card, .speech-card, .news-card, .project-card, .voice-card, .beyond-card, .ack-card, .testimonial-card, .map-card, .filter-card, .projects-card, .stat-card, .press-item {
    background: #fff;
    border: 1.5px solid rgba(201,144,43,0.1);
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.03);
    transition: transform 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease;
    will-change: transform;
  }
  .initiative-card:hover, .speech-card:hover, .news-card:hover, .project-card:hover, .voice-card:hover, .beyond-card:hover, .ack-card:hover, .testimonial-card:hover, .map-card:hover, .filter-card:hover, .projects-card:hover, .stat-card:hover, .press-item:hover {
    transform: translateY(-5px);
    border-color: #C9902B;
    box-shadow: 0 10px 25px rgba(201,144,43,0.1);
  }

  @media (prefers-reduced-motion: reduce) {
    *, *::before, *::after {
      animation-duration: 0.01ms !important;
      animation-iteration-count: 1 !important;
      transition-duration: 0.01ms !important;
      scroll-behavior: auto !important;
    }
  }

  /* ── NAV OVERRIDES ── */
  #mainNav {
    background: #0a0a0a !important; /* solid dark tone */
  }
  .nav-brand-main {
    font-family: 'Source Serif 4', serif !important;
  }
  .nav-brand-sub {
    font-family: 'Public Sans', sans-serif !important;
    text-transform: none !important;
  }
  .nav-links a, .mobile-menu-links a {
    font-family: 'Public Sans', sans-serif !important;
    font-weight: 500 !important;
    color: #ffffff !important;
    position: relative;
    transition: all 0.3s ease;
  }
  .nav-cta {
    font-family: 'Public Sans', sans-serif !important;
    background: linear-gradient(to right, #C69214 0%, #E6C200 35%, #C78207 75%, #D0A208 100%) !important;
  }
  .nav-links a.active, .nav-links a:hover,
  .mobile-menu-links a.active, .mobile-menu-links a:hover {
    background: linear-gradient(to right, #C69214 0%, #E6C200 35%, #C78207 75%, #D0A208 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    color: transparent !important;
  }
  .nav-links a.active::after, .nav-links a:hover::after,
  .mobile-menu-links a.active::after, .mobile-menu-links a:hover::after {
    content: '';
    position: absolute;
    bottom: -6px;
    left: 0;
    width: 100%;
    height: 2px;
    background: linear-gradient(to right, #C69214 0%, #E6C200 35%, #C78207 75%, #D0A208 100%);
  }

  /* ── ABOUT SECTION OVERHAUL (FULL SCREEN) ── */
  .about-section {
    position: relative;
    width: 100%;
    min-height: 95vh;
    background-color: #FCFBF8;
    background-image: url('<?= asset_public_url("Boss Website Assets/Home/About/BG Pattern.png") ?>');
    background-repeat: repeat;
    background-position: center center;
    background-size: auto;
    display: flex;
    flex-direction: column;
    justify-content: flex-end;
  }
  
  .about-signature-wrap-back {
    position: absolute;
    inset: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 1;
    pointer-events: none;
  }
  
  .about-signature-wrap-front {
    position: absolute;
    inset: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 3;
    pointer-events: none;
    mix-blend-mode: multiply;
  }

  .sig-anim-container {
    position: relative;
    width: 80%;
    max-width: 1000px;
    clip-path: polygon(0 0, 0 100%, 0 100%, 0 0);
    transition: clip-path 2.5s cubic-bezier(0.2, 0.8, 0.2, 1);
  }
  
  .about-section.animate-sig .sig-anim-container {
    clip-path: polygon(0 0, 0 100%, 100% 100%, 100% 0);
  }

  .about-sig-img {
    width: 100%;
    height: auto;
    display: block;
  }

  .sig-back {
    /* Solid red image, no additional stroke needed since the image has its own edges */
  }

  .sig-front-outline {
    /* Always visible transparent outline on top of the portrait */
    filter: url('#black-outline');
  }



  .about-content-left {
    position: absolute;
    top: 25%;
    left: 8%;
    width: 32%;
    min-width: 320px;
    z-index: 3; /* above portrait and sig */
  }
  .about-quote-large {
    font-family: 'Fjalla One', sans-serif;
    font-size: clamp(1.5rem, 2vw, 2.5rem);
    color: #1A2332;
    line-height: 1.15;
    text-transform: uppercase;
    margin: 0;
  }

  .about-portrait-wrap {
    position: relative;
    z-index: 2;
    display: flex;
    justify-content: center;
    align-items: flex-end;
    height: 100%;
    width: 100%;
  }
  .about-portrait-large {
    max-height: 85vh;
    width: auto;
    object-fit: contain;
    object-position: bottom;
  }

  .about-bottom-bar {
    position: absolute;
    bottom: 0;
    left: 0;
    width: 100%;
    z-index: 4;
    background: rgba(30, 30, 30, 0.6);
    backdrop-filter: blur(4px);
    -webkit-backdrop-filter: blur(6px);
    padding: 24px 20px;
    text-align: center;
  }
  .about-bottom-content {
    max-width: 800px;
    margin: 0 auto;
  }
  .about-bottom-content p {
    font-family: 'Instrument Sans', sans-serif;
    font-weight: 500;
    font-size: clamp(0.9rem, 1vw, 1.1rem);
    color: #ffffff;
    line-height: 1.6;
    margin-bottom: 20px;
  }
  .about-link-gold {
    font-family: 'Public Sans', sans-serif;
    font-weight: 600;
    font-size: 1rem;
    background: linear-gradient(to right, #C69214 0%, #E6C200 35%, #C78207 75%, #D0A208 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    color: transparent;
    text-decoration: none;
    transition: opacity 0.3s ease;
    display: inline-block;
    margin-top: 0;
  }
  .about-link-gold:hover {
    opacity: 0.8;
  }

  @media (max-width: 992px) {
    .desktop-br {
      display: none;
    }
    .about-section {
      min-height: auto;
      display: flex;
      flex-direction: column;
    }
    .about-content-left {
      position: relative;
      top: auto;
      left: auto;
      transform: none;
      width: 100%;
      padding: 60px 30px 20px;
      text-align: center;
      order: 1;
    }
    .about-quote-large {
      font-size: 2.2rem;
    }
    .about-portrait-wrap {
      order: 2;
    }
    .about-portrait-large {
      max-height: 60vh;
      margin-top: 20px;
    }
    .about-bottom-bar {
      position: relative;
      bottom: auto;
      left: auto;
      width: 100%;
      padding: 24px 20px;
      order: 3;
      background: rgba(30, 30, 30, 0.85);
    }
    .about-bottom-content p {
      font-size: 1.1rem;
    }
    .about-link-gold {
      font-size: 1.2rem;
    }
    /* Adjust signature position on mobile */
    .about-signature-wrap-back, 
    .about-signature-wrap-front {
      align-items: flex-start;
      padding-top: 250px; /* Adjust this value to position between top text and portrait bottom */
    }
  }

  @media (max-width: 768px) {
    footer {
      background-size: cover !important;
      background-position: 15% 16% !important;
      padding: 3rem 5% 4rem !important;
    }
    .footer-grid {
      grid-template-columns: 1.4fr 1fr !important;
      gap: 2rem !important;
    }
    .footer-col:nth-child(1),
    .footer-col:nth-child(4) {
      grid-column: 1 / -1 !important;
    }
    .footer-col ul {
      gap: 0.5rem !important;
    }
  }
</style>

<script>
  // MOBILE MENU TOGGLE
  window.bossToggleMenu = function () {
    const menu = document.getElementById('mobileMenu');
    if (!menu) return;
    const burger = document.getElementById('hamburger');
    const isOpen = menu.classList.toggle('open');
    document.body.style.overflow = isOpen ? 'hidden' : '';
    
    // Animate hamburger to X
    if (burger) {
      const spans = burger.querySelectorAll('span');
      if (isOpen) {
        spans[0].style.transform = 'translateY(9px) rotate(45deg)';
        spans[1].style.opacity = '0';
        spans[2].style.transform = 'translateY(-9px) rotate(-45deg)';
      } else {
        spans[0].style.transform = '';
        spans[1].style.opacity = '1';
        spans[2].style.transform = '';
      }
    }
  };
</script>

<script>
  // Shared animation system (Option D: scroll + hover + page transitions + parallax)
  (function () {
    var prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    function bootRevealObserver() {
      var nodes = document.querySelectorAll('.reveal, .fade-up');
      if (!nodes.length) return;

      // Mark already in viewport quickly for first paint.
      var inView = function (el) {
        var r = el.getBoundingClientRect();
        return r.top < window.innerHeight * 0.92;
      };

      if (prefersReduced || !('IntersectionObserver' in window)) {
        nodes.forEach(function (el) { el.classList.add('visible'); });
        return;
      }

      var io = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            entry.target.classList.add('visible');
            io.unobserve(entry.target);
          }
        });
      }, { threshold: 0.12 });

      nodes.forEach(function (el) {
        if (inView(el)) {
          el.classList.add('visible');
        } else {
          io.observe(el);
        }
      });
    }

    function bootParallax() {
      if (prefersReduced) return;
      var layers = document.querySelectorAll('.hero-bg-texture, .hero-photo-collage, .hero-checker');
      if (!layers.length) return;

      var ticking = false;
      function update() {
        var y = window.scrollY || window.pageYOffset || 0;
        layers.forEach(function (el, i) {
          var speed = (i + 1) * 0.04;
          el.style.transform = 'translate3d(0,' + Math.round(y * speed) + 'px,0)';
        });
        ticking = false;
      }
      window.addEventListener('scroll', function () {
        if (ticking) return;
        ticking = true;
        window.requestAnimationFrame(update);
      }, { passive: true });
      update();
    }

    function bootButtonMicroMotion() {
      if (prefersReduced) return;
      var btns = document.querySelectorAll('.btn-solid, .btn-outline, .btn-primary, .btn-secondary, .nav-cta');
      btns.forEach(function (btn) {
        btn.addEventListener('pointermove', function (e) {
          var r = btn.getBoundingClientRect();
          var x = ((e.clientX - r.left) / r.width - 0.5) * 8;
          var y = ((e.clientY - r.top) / r.height - 0.5) * 8;
          btn.style.transform = 'translate3d(0,0,0) rotateX(' + (-y) + 'deg) rotateY(' + x + 'deg)';
        });
        btn.addEventListener('pointerleave', function () {
          btn.style.transform = '';
        });
      });
    }

    function bootPageTransitions() {
      var PT_KEY = 'boss_pt_nav';
      var LEAVE_MS = 520;
      var needsEnter = false;
      try {
        if (sessionStorage.getItem(PT_KEY) === '1') {
          if (prefersReduced) {
            sessionStorage.removeItem(PT_KEY);
          } else {
            needsEnter = true;
            sessionStorage.removeItem(PT_KEY);
          }
        }
      } catch (err) {}

      var overlay = document.createElement('div');
      overlay.className = 'page-transition-overlay' + (needsEnter ? ' pt-cover' : '');
      overlay.setAttribute('aria-hidden', 'true');
      document.body.appendChild(overlay);

      function navigateNow(dest) {
        window.location.href = dest;
      }

      function runEnterOverlayIfNeeded() {
        if (!needsEnter || prefersReduced) return;
        void overlay.offsetWidth;
        requestAnimationFrame(function () {
          requestAnimationFrame(function () {
            overlay.classList.add('pt-reveal');
            function cleanup() {
              overlay.classList.remove('pt-cover', 'pt-reveal');
              overlay.removeEventListener('transitionend', onEnd);
            }
            function onEnd(ev) {
              if (ev.propertyName !== 'opacity') return;
              cleanup();
            }
            overlay.addEventListener('transitionend', onEnd);
            window.setTimeout(cleanup, 900);
          });
        });
      }

      function beginNavigateTo(urlObj) {
        var dest = urlObj.href;
        if (prefersReduced) {
          navigateNow(dest);
          return;
        }
        try {
          sessionStorage.setItem(PT_KEY, '1');
        } catch (err) {}
        document.body.classList.add('is-leaving');
        var finished = false;
        function go() {
          if (finished) return;
          finished = true;
          navigateNow(dest);
        }
        function onEnd(ev) {
          if (ev.propertyName !== 'opacity') return;
          overlay.removeEventListener('transitionend', onEnd);
          go();
        }
        overlay.addEventListener('transitionend', onEnd);
        window.setTimeout(go, LEAVE_MS);
      }

      window.bossNavigateTo = function (href) {
        if (!href) return;
        var url;
        try {
          url = new URL(href, window.location.href);
        } catch (err) {
          navigateNow(href);
          return;
        }
        if (url.origin !== window.location.origin) {
          navigateNow(url.href);
          return;
        }
        if (url.pathname === window.location.pathname && url.search === window.location.search) {
          if (url.hash) window.location.hash = url.hash;
          return;
        }
        beginNavigateTo(url);
      };

      document.body.classList.add('motion-ready');
      runEnterOverlayIfNeeded();

      if (prefersReduced) return;

      document.addEventListener('click', function (e) {
        if (e.defaultPrevented) return;
        if (e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
        var a = e.target && e.target.closest ? e.target.closest('a[href]') : null;
        if (!a) return;
        var href = a.getAttribute('href') || '';
        if (!href || href.startsWith('mailto:') || href.startsWith('tel:')) return;
        if (a.target === '_blank' || a.hasAttribute('download')) return;

        var url;
        try {
          url = new URL(href, window.location.href);
        } catch (err) {
          return;
        }
        if (url.origin !== window.location.origin) return;
        if (url.pathname === window.location.pathname && url.search === window.location.search) return;

        e.preventDefault();
        beginNavigateTo(url);
      }, false);
    }

    function initAllMotion() {
      bootRevealObserver();
      bootParallax();
      bootButtonMicroMotion();
      bootPageTransitions();
    }

    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', initAllMotion);
    } else {
      initAllMotion();
    }
  })();
</script>

<script>
  // Persistent EN <-> TA toggle (uses hidden Google Translate engine)
  (function () {
    const KEY = 'site_lang';
    const DEFAULT_LANG = 'en';

    function getLang() {
      try { return localStorage.getItem(KEY) || DEFAULT_LANG; } catch (e) { return DEFAULT_LANG; }
    }

    // IMMEDIATE CLEAR if we are in English (prevents flash of translation if cookie persisted)
    if (getLang() === 'en') {
      try {
        var expires = 'expires=Thu, 01 Jan 1970 00:00:00 GMT';
        document.cookie = 'googtrans=; ' + expires + '; path=/';
        document.cookie = 'googtrans=; ' + expires + '; path=' + (window.location.pathname || '/');
      } catch (e) {}
    }

    function setLang(lang) {
      try { localStorage.setItem(KEY, lang); } catch (e) {}
    }

    function updateButton() {
      var lang = getLang();
      var textEl = document.getElementById('langToggleText');
      var textMobEl = document.getElementById('langToggleTextMobile');
      var label = (lang === 'ta') ? 'English' : 'தமிழ்';
      if (textEl) textEl.textContent = label;
      if (textMobEl) textMobEl.textContent = label;
    }

    function applyLang(lang) {
      // Wait until Google combo exists, then switch language.
      var combo = document.querySelector('.goog-te-combo');
      if (!combo) {
        window.setTimeout(function () { applyLang(lang); }, 250);
        return;
      }
      combo.value = lang;
      combo.dispatchEvent(new Event('change'));
      setLang(lang);
      updateButton();
    }

    function clearGoogleTranslateCookie() {
      // Google uses 'googtrans' cookie to persist translation state.
      // We clear it aggressively across all possible domain levels and paths.
      try {
        var expires = 'expires=Thu, 01 Jan 1970 00:00:00 GMT';
        var pathname = window.location.pathname || '/';
        var hostname = window.location.hostname;
        var hostParts = hostname.split('.');
        
        // Basic clear for current path and root
        document.cookie = 'googtrans=; ' + expires + '; path=/';
        document.cookie = 'googtrans=; ' + expires + '; path=' + pathname;
        
        // Clear across all subdomain levels (e.g., .example.com, example.com)
        for (var i = 0; i < hostParts.length - 1; i++) {
          var domain = hostParts.slice(i).join('.');
          if (domain) {
            document.cookie = 'googtrans=; ' + expires + '; path=/; domain=' + domain;
            document.cookie = 'googtrans=; ' + expires + '; path=/; domain=.' + domain;
            document.cookie = 'googtrans=; ' + expires + '; path=' + pathname + '; domain=' + domain;
            document.cookie = 'googtrans=; ' + expires + '; path=' + pathname + '; domain=.' + domain;
          }
        }
      } catch (e) {}
    }

    function resetToOriginalEnglish() {
      setLang('en');
      updateButton();
      clearGoogleTranslateCookie();
      
      // Try to tell Google Translate to restore original if possible
      try {
        var combo = document.querySelector('.goog-te-combo');
        if (combo) {
          combo.value = 'en'; 
          combo.dispatchEvent(new Event('change'));
        }
      } catch(e) {}

      killGoogleBanner();
      // Hard reset by reloading the page to remove translated DOM.
      window.setTimeout(function () { window.location.reload(); }, 150);
    }

    function killGoogleBanner() {
      try {
        var selectors = [
          'iframe.goog-te-banner-frame', 
          'iframe.goog-te-menu-frame', 
          '.goog-te-gadget-icon',
          '.goog-te-gadget-simple',
          '.goog-te-spinner-pos',
          '.goog-te-gadget',
          '#google_translate_element',
          '.skiptranslate'
        ];
        
        selectors.forEach(function(sel) {
          var el = document.querySelectorAll(sel);
          el.forEach(function(e) {
            e.style.display = 'none';
            e.style.visibility = 'hidden';
            e.style.opacity = '0';
            e.style.height = '0';
            e.style.width = '0';
            e.style.pointerEvents = 'none';
          });
        });
        
        var body = document.body;
        var html = document.documentElement;
        if (body) {
          body.style.top = '0px';
          body.style.marginTop = '0px';
          body.style.position = 'static';
        }
        if (html) {
          html.style.top = '0px';
          html.style.marginTop = '0px';
        }
      } catch (e) {}
    }

    // ── TRANSLATION OVERRIDES ──
    const TAMIL_OVERRIDES = <?= json_encode(cms_translation_overrides()) ?>;

    function applyTamilOverrides(node = document.body) {
      if (getLang() !== 'ta') return;
      
      const walker = document.createTreeWalker(node, NodeFilter.SHOW_TEXT, null, false);
      let textNode;
      while (walker.nextNode()) {
        textNode = walker.currentNode;
        const text = textNode.nodeValue.trim();
        if (!text) continue;

        for (const [english, override] of Object.entries(TAMIL_OVERRIDES)) {
          // If the text contains the English word (or its Google translation), replace it.
          // Note: This is a simple exact match or contains match.
          if (text === english || text.includes(english)) {
            textNode.nodeValue = textNode.nodeValue.replace(new RegExp(english, 'g'), override);
          }
        }
      }
    }

    // Use MutationObserver to catch changes made by Google Translate
    const observer = new MutationObserver((mutations) => {
      if (getLang() !== 'ta') return;
      
      mutations.forEach((mutation) => {
        mutation.addedNodes.forEach((node) => {
          if (node.nodeType === 1 || node.nodeType === 3) {
            applyTamilOverrides(node);
          }
        });
        if (mutation.type === 'characterData') {
          // Prevent infinite loop: temporarily disconnect observer
          observer.disconnect();
          applyTamilOverrides(mutation.target.parentNode);
          observer.observe(document.body, { childList: true, subtree: true, characterData: true });
        }
      });
    });

    window.bossInitLangToggle = function () {
      if (getLang() === 'ta') {
        applyLang('ta');
        applyTamilOverrides();
        observer.observe(document.body, { childList: true, subtree: true, characterData: true });
      }
      
      // Continuously suppress the Google top bar (it can re-appear after language switch)
      killGoogleBanner();
      window.setTimeout(killGoogleBanner, 300);
      window.setTimeout(killGoogleBanner, 1200);
      window.setInterval(killGoogleBanner, 2500);

      updateButton();

      var handleToggle = function () {
        var current = getLang();
        if (current === 'ta') {
          // Return to original English (no translation)
          resetToOriginalEnglish();
          return;
        }
        applyLang('ta');
        applyTamilOverrides();
        observer.observe(document.body, { childList: true, subtree: true, characterData: true });
        // extra kill after toggle
        window.setTimeout(killGoogleBanner, 300);
        window.setTimeout(killGoogleBanner, 1200);
      };

      var btn = document.getElementById('langToggle');
      if (btn) btn.addEventListener('click', handleToggle);

      var btnMob = document.getElementById('langToggleMobile');
      if (btnMob) btnMob.addEventListener('click', handleToggle);

      var saved = getLang();
      if (saved !== DEFAULT_LANG) {
        applyLang(saved);
      } else {
        // Ensure default English has no translate state.
        clearGoogleTranslateCookie();
        killGoogleBanner();
      }
    };

    // Expose in case you ever need programmatic switching.
    window.bossSetLanguage = function (lang) {
      applyLang(lang);
    };

    // Initial button state
    updateButton();
  })();
</script>

<script>
  function googleTranslateElementInit() {
    new google.translate.TranslateElement(
      { pageLanguage: 'en', includedLanguages: 'en,ta', autoDisplay: false },
      'google_translate_element'
    );
    if (window.bossInitLangToggle) window.bossInitLangToggle();
  }
</script>
<script src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>

<script>
  // Signature animation re-trigger logic
  if ('IntersectionObserver' in window) {
    const sigObserver = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('animate-sig');
        } else {
          entry.target.classList.remove('animate-sig');
        }
      });
    }, { threshold: 0.1 });
    
    const aboutSec = document.querySelector('.about-section');
    if (aboutSec) sigObserver.observe(aboutSec);
  }
</script>

<!-- SVG Filters for Signature Coloring (Global) -->
<svg style="position: absolute; width: 0; height: 0; overflow: hidden;" aria-hidden="true">
  <defs>
    <!-- Force pixels to #D11515 -->
    <filter id="filter-red">
      <feColorMatrix type="matrix" values="
        0 0 0 0 0.8196
        0 0 0 0 0.0823
        0 0 0 0 0.0823
        0 0 0 1 0" />
    </filter>
    <!-- Force pixels to #FFFFFF -->
    <filter id="filter-white">
      <feColorMatrix type="matrix" values="
        0 0 0 0 1
        0 0 0 0 1
        0 0 0 0 1
        0 0 0 1 0" />
    </filter>
    <!-- Creates a perfect 1px black outline around the signature -->
    <filter id="black-outline">
      <feMorphology in="SourceAlpha" operator="dilate" radius="0.5" result="dilated" />
      <feComposite in="dilated" in2="SourceAlpha" operator="out" result="outline" />
      <feFlood flood-color="#000000" result="blackColor" />
      <feComposite in="blackColor" in2="outline" operator="in" />
    </filter>
  </defs>
</svg>
