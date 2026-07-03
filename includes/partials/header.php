<?php
declare(strict_types=1);

/**
 * Shared public header (nav + mobile menu).
 * Usage:
 *   $activePage = 'home'|'about'|'work'|'speeches'|'press'|'contact'|'portfolio';
 *   require __DIR__ . '/includes/partials/header.php';
 */

if (!isset($activePage)) {
    $activePage = '';
}

$isHome = ($activePage === 'home');

function nav_anchor(string $anchor): string
{
    global $isHome;
    $anchor = ltrim($anchor, '#');
    return $isHome ? ('#' . $anchor) : site_url('index.php#' . $anchor);
}

function nav_page(string $file): string
{
    return site_url($file);
}

function nav_active(string $key): string
{
    global $activePage;
    return $activePage === $key ? 'active' : '';
}
?>

<!-- NAV -->
<nav id="mainNav">
  <div class="nav-brand">
    <a href="<?= h(nav_page('index.php')) ?>" class="nav-brand-main-link">
      <div class="nav-brand-main">Thiru. Dayanidhi Maran</div>
    </a>
    <div class="nav-brand-sub">MP · Chennai Central</div>
  </div>
  <ul class="nav-links">
    <li><a class="<?= h(nav_active('home')) ?>" href="<?= h(nav_page('index.php')) ?>">Home</a></li>
    <li><a class="<?= h(nav_active('about')) ?>" href="<?= h(nav_page('about-us.php')) ?>">About</a></li>
    <li><a class="<?= h(nav_active('work')) ?>" href="<?= h(nav_page('work-as-MP.php')) ?>">Work as MP</a></li>
    <li><a class="<?= h(nav_active('speeches')) ?>" href="<?= h(nav_page('speeches.php')) ?>">Speeches</a></li>
    <li><a class="<?= h(nav_active('portfolio')) ?>" href="<?= h(nav_page('portfolio.php')) ?>">Portfolio</a></li>
  </ul>
  <div class="nav-actions">
    <?php if (false): /* ══ LANG TOGGLE HIDDEN ══ */ ?>
    <button type="button" class="nav-lang notranslate" id="langToggle" aria-label="Toggle language" translate="no">
      <svg class="nav-lang-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <circle cx="12" cy="12" r="10"></circle>
        <line x1="2" y1="12" x2="22" y2="12"></line>
        <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path>
      </svg>
      <span id="langToggleText">தமிழ்</span>
    </button>
    <?php endif; ?>
    <div class="nav-right">
      <a class="nav-cta" href="<?= h(nav_page('contact-us.php')) ?>">Stay Updated &rarr;</a>
    </div>
    <button class="nav-hamburger" id="hamburger" type="button" aria-label="Open menu" onclick="window.bossToggleMenu && window.bossToggleMenu()">
      <span></span><span></span><span></span>
    </button>
  </div>
</nav>

<!-- MOBILE MENU -->
<div class="mobile-menu" id="mobileMenu">
  <div class="mobile-menu-header">
    <div class="nav-brand">
      <a href="<?= h(nav_page('index.php')) ?>" class="nav-brand-main-link">
        <div class="nav-brand-main">Thiru. Dayanidhi Maran</div>
      </a>
      <div class="nav-brand-sub">MP · Chennai Central </div>
    </div>
    <button class="menu-close" onclick="window.bossToggleMenu()">×</button>
  </div>
  <div class="mobile-menu-links">
    <a class="<?= h(nav_active('home')) ?>" href="<?= h(nav_page('index.php')) ?>" onclick="return window.bossNavigateTo ? (window.bossNavigateTo(this.href), false) : true">Home</a>
    <a class="<?= h(nav_active('about')) ?>" href="<?= h(nav_page('about-us.php')) ?>" onclick="return window.bossNavigateTo ? (window.bossNavigateTo(this.href), false) : true">About</a>
    <a class="<?= h(nav_active('work')) ?>" href="<?= h(nav_page('work-as-MP.php')) ?>" onclick="return window.bossNavigateTo ? (window.bossNavigateTo(this.href), false) : true">Work as MP</a>
    <a class="<?= h(nav_active('speeches')) ?>" href="<?= h(nav_page('speeches.php')) ?>" onclick="return window.bossNavigateTo ? (window.bossNavigateTo(this.href), false) : true">Speeches</a>
    <a class="<?= h(nav_active('portfolio')) ?>" href="<?= h(nav_page('portfolio.php')) ?>" onclick="return window.bossNavigateTo ? (window.bossNavigateTo(this.href), false) : true">Portfolio</a>
  </div>
  <div class="mobile-menu-footer">
    <?php if (false): /* ══ MOBILE LANG TOGGLE HIDDEN ══ */ ?>
    <button type="button" class="nav-lang mobile-lang notranslate" id="langToggleMobile" aria-label="Toggle language" translate="no">
      <svg class="nav-lang-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <circle cx="12" cy="12" r="10"></circle>
        <line x1="2" y1="12" x2="22" y2="12"></line>
        <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path>
      </svg>
      <span class="mobile-lang-text" id="langToggleTextMobile">தமிழ்</span>
    </button>
    <?php endif; ?>
    <a class="nav-cta" href="<?= h(nav_page('contact-us.php')) ?>">Stay Updated &rarr;</a>
  </div>
</div>

