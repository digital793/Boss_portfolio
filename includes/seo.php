<?php
declare(strict_types=1);

function seo_global_settings(): array
{
    try {
        $st = db()->prepare('SELECT * FROM seo_global WHERE id = 1 LIMIT 1');
        $st->execute();
        $row = $st->fetch();
        return $row ?: [
            'site_title' => 'Thiru. Dayanidhi Maran - MP',
            'site_tagline' => 'Member of Parliament, Chennai Central ',
            'google_site_verification' => '',
            'bing_webmaster' => '',
            'yandex_webmaster' => '',
            'google_analytics_id' => '',
            'google_tag_manager' => '',
            'facebook_pixel' => '',
            'global_canonical_url' => '',
            'social_image' => '',
            'facebook_app_id' => '',
            'twitter_site' => '',
            'twitter_creator' => '',
            'site_keywords' => '',
            'robots_txt' => ''
        ];
    } catch (Throwable $e) {
        return [
            'site_title' => 'Thiru. Dayanidhi Maran - MP',
            'site_tagline' => 'Member of Parliament, Chennai Central ',
            'google_site_verification' => '',
            'bing_webmaster' => '',
            'yandex_webmaster' => '',
            'google_analytics_id' => '',
            'google_tag_manager' => '',
            'facebook_pixel' => '',
            'global_canonical_url' => '',
            'social_image' => '',
            'facebook_app_id' => '',
            'twitter_site' => '',
            'twitter_creator' => '',
            'site_keywords' => '',
            'robots_txt' => ''
        ];
    }
}

function seo_page_settings(string $slug): ?array
{
    try {
        $st = db()->prepare('SELECT * FROM seo_pages WHERE page_slug = :slug LIMIT 1');
        $st->execute(['slug' => $slug]);
        $row = $st->fetch();
        return $row ?: null;
    } catch (Throwable $e) {
        return null;
    }
}

function seo_render_meta_tags(string $pageSlug, string $defaultTitle = '', string $defaultDescription = ''): void
{
    $global = seo_global_settings();
    $page = seo_page_settings($pageSlug);

    // Dynamic Favicon and Webclip Settings
    $favicon = cms_setting_get('site_favicon', '');
    if ($favicon !== '') {
        $faviconUrl = asset_public_url($favicon);
        echo '  <link rel="shortcut icon" href="' . h($faviconUrl) . '" type="image/x-icon">' . PHP_EOL;
    } else {
        echo '  <link rel="shortcut icon" href="' . h(site_url('favicon.ico')) . '" type="image/x-icon">' . PHP_EOL;
    }

    $webclip = cms_setting_get('site_webclip', '');
    if ($webclip !== '') {
        $webclipUrl = asset_public_url($webclip);
        echo '  <link rel="apple-touch-icon" href="' . h($webclipUrl) . '">' . PHP_EOL;
    }

    $title = $defaultTitle ?: ($global['site_title'] ?? 'Thiru. Dayanidhi Maran - MP');
    if ($page && !empty($page['title_tag'])) {
        $title = $page['title_tag'];
    }
    echo '<title>' . h($title) . '</title>' . PHP_EOL;

    $description = $defaultDescription ?: ($global['site_tagline'] ?? '');
    if ($page && !empty($page['meta_description'])) {
        $description = $page['meta_description'];
    }
    if ($description) {
        echo '<meta name="description" content="' . h($description) . '">' . PHP_EOL;
    }

    if ($page && !empty($page['meta_keywords'])) {
        echo '<meta name="keywords" content="' . h($page['meta_keywords']) . '">' . PHP_EOL;
    } elseif (!empty($global['site_keywords'])) {
        echo '<meta name="keywords" content="' . h($global['site_keywords']) . '">' . PHP_EOL;
    }

    if ($page && !empty($page['robots'])) {
        echo '<meta name="robots" content="' . h($page['robots']) . '">' . PHP_EOL;
    }

    if (!empty($global['google_site_verification'])) {
        echo '<meta name="google-site-verification" content="' . h($global['google_site_verification']) . '">' . PHP_EOL;
    }
    if (!empty($global['bing_webmaster'])) {
        echo '<meta name="msvalidate.01" content="' . h($global['bing_webmaster']) . '">' . PHP_EOL;
    }
    if (!empty($global['yandex_webmaster'])) {
        echo '<meta name="yandex-verification" content="' . h($global['yandex_webmaster']) . '">' . PHP_EOL;
    }

    $canonical = $global['global_canonical_url'];
    if ($page && !empty($page['page_canonical_url'])) {
        $canonical = $page['page_canonical_url'];
    }
    if ($canonical) {
        $pageUrl = rtrim($canonical, '/') . ($pageSlug !== 'index' ? '/' . $pageSlug : '');
        echo '<link rel="canonical" href="' . h($pageUrl) . '">' . PHP_EOL;
    }

    $ogTitle = $title;
    if ($page && !empty($page['og_title'])) {
        $ogTitle = $page['og_title'];
    }
    echo '<meta property="og:title" content="' . h($ogTitle) . '">' . PHP_EOL;

    $ogDescription = $description;
    if ($page && !empty($page['og_description'])) {
        $ogDescription = $page['og_description'];
    }
    if ($ogDescription) {
        echo '<meta property="og:description" content="' . h($ogDescription) . '">' . PHP_EOL;
    }

    $ogImage = $global['social_image'] ?? '';
    if ($page && !empty($page['og_image_url'])) {
        $ogImage = $page['og_image_url'];
    }
    if ($ogImage) {
        echo '<meta property="og:image" content="' . h($ogImage) . '">' . PHP_EOL;
    }

    $ogType = 'website';
    if ($page && !empty($page['og_type'])) {
        $ogType = $page['og_type'];
    }
    echo '<meta property="og:type" content="' . h($ogType) . '">' . PHP_EOL;

    if (!empty($global['facebook_app_id'])) {
        echo '<meta property="fb:app_id" content="' . h($global['facebook_app_id']) . '">' . PHP_EOL;
    }

    $twitterCard = 'summary_large_image';
    if ($page && !empty($page['twitter_card'])) {
        $twitterCard = $page['twitter_card'];
    }
    echo '<meta name="twitter:card" content="' . h($twitterCard) . '">' . PHP_EOL;

    if (!empty($global['twitter_site'])) {
        echo '<meta name="twitter:site" content="' . h($global['twitter_site']) . '">' . PHP_EOL;
    }
    if (!empty($global['twitter_creator'])) {
        echo '<meta name="twitter:creator" content="' . h($global['twitter_creator']) . '">' . PHP_EOL;
    }

    $twitterTitle = $ogTitle;
    if ($page && !empty($page['twitter_title'])) {
        $twitterTitle = $page['twitter_title'];
    }
    echo '<meta name="twitter:title" content="' . h($twitterTitle) . '">' . PHP_EOL;

    $twitterDesc = $ogDescription;
    if ($page && !empty($page['twitter_description'])) {
        $twitterDesc = $page['twitter_description'];
    }
    if ($twitterDesc) {
        echo '<meta name="twitter:description" content="' . h($twitterDesc) . '">' . PHP_EOL;
    }

    $twitterImg = $ogImage;
    if ($page && !empty($page['twitter_image'])) {
        $twitterImg = $page['twitter_image'];
    }
    if ($twitterImg) {
        echo '<meta name="twitter:image" content="' . h($twitterImg) . '">' . PHP_EOL;
    }

    if ($page && !empty($page['jsonld_schema'])) {
        echo '<script type="application/ld+json">' . $page['jsonld_schema'] . '</script>' . PHP_EOL;
    }

    if (!empty($global['google_tag_manager'])) {
        echo "<!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','" . $global['google_tag_manager'] . "');</script>
<!-- End Google Tag Manager -->" . PHP_EOL;
    }

    if (!empty($global['facebook_pixel'])) {
        echo "<!-- Facebook Pixel Code -->
<script>
!function(f,b,e,v,n,t,s)
{if(f.fbq)return;n=f.fbq=function(){n.callMethod?
n.callMethod.apply(n,arguments):n.queue.push(arguments)};
if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
n.queue=[];t=b.createElement(e);t.async=!0;
t.src=v;s=b.getElementsByTagName(e)[0];
s.parentNode.insertBefore(t,s)}(window, document,'script',
'https://connect.facebook.net/en_US/fbevents.js');
fbq('init', '" . $global['facebook_pixel'] . "');
fbq('track', 'PageView');
</script>
<!-- End Facebook Pixel Code -->" . PHP_EOL;
    }
}

function seo_render_gtm_noscript(): void
{
    $global = seo_global_settings();
    if (!empty($global['google_tag_manager'])) {
        echo "<!-- Google Tag Manager (noscript) -->
<noscript><iframe src='https://www.googletagmanager.com/ns.html?id=" . $global['google_tag_manager'] . "'
height='0' width='0' style='display:none;visibility:hidden'></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->" . PHP_EOL;
    }
}

function seo_render_fb_pixel_noscript(): void
{
    $global = seo_global_settings();
    if (!empty($global['facebook_pixel'])) {
        echo "<!-- Facebook Pixel Code (noscript) -->
<noscript><img height='1' width='1' style='display:none'
src='https://www.facebook.com/tr?id=" . $global['facebook_pixel'] . "&ev=PageView&noscript=1'
/></noscript>
<!-- End Facebook Pixel Code (noscript) -->" . PHP_EOL;
    }
}