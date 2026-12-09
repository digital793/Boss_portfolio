<?php
declare(strict_types=1);

/** @return array<string, string> */
function cms_modules(): array
{
    return [
        'hero_banners' => 'Hero Section Banners (Home)',
        'featured_initiatives' => 'Featured Initiatives (Home)',
        'in_the_news' => 'In the News (Home & About)',
        'speeches' => 'Speeches (Home & Speeches page)',
        'press_release' => 'Press Release (Home)',
        'sports_wing' => 'Sports Wing (Home & About)',
        'video_testimonials' => 'Video Testimonials (Home)',
        'recognized_work' => 'Recognized for the Work (About)',
        'beyond_parliament' => 'Beyond the Parliament (About)',
        'voices_trust' => 'Voices That Trust Him (About)',
        'featured_projects' => 'Featured Projects (Work as MP)',
        'map_projects' => 'Map Projects (Interactive Map)',
    ];
}

function site_url(string $path = ''): string
{
    $path = ltrim($path, '/');
    return rtrim(SITE_BASE, '/') . ($path !== '' ? '/' . $path : '');
}

function asset_public_url(?string $relativePath): string
{
    if ($relativePath === null || $relativePath === '') {
        return '';
    }
    $relativePath = ltrim(str_replace('\\', '/', $relativePath), '/');
    return site_url($relativePath);
}

/**
 * @return list<array<string, mixed>>
 */
function cms_list(string $module, ?int $limit = null, bool $activeOnly = true): array
{
    try {
        $sql = 'SELECT * FROM cms_content WHERE module = :m';
        if ($activeOnly) {
            $sql .= ' AND is_active = 1';
        }
        $sql .= ' ORDER BY sort_order ASC, id ASC';
        if ($limit !== null && $limit > 0) {
            $sql .= ' LIMIT ' . (int) $limit;
        }
        $st = db()->prepare($sql);
        $st->execute(['m' => $module]);
        return $st->fetchAll();
    } catch (Throwable $e) {
        return [];
    }
}

/**
 * @return list<array<string, mixed>>
 */
function cms_list_featured_first(string $module, ?int $limit = null): array
{
    try {
        $sql = 'SELECT * FROM cms_content WHERE module = :m AND is_active = 1
            ORDER BY is_featured DESC, sort_order ASC, id ASC';
        if ($limit !== null && $limit > 0) {
            $sql .= ' LIMIT ' . (int) $limit;
        }
        $st = db()->prepare($sql);
        $st->execute(['m' => $module]);
        return $st->fetchAll();
    } catch (Throwable $e) {
        return [];
    }
}

/** @return ?array<string, mixed> */
function cms_latest(string $module): ?array
{
    try {
        $sql = 'SELECT * FROM cms_content WHERE module = :m AND is_active = 1
            ORDER BY published_on DESC, id DESC LIMIT 1';
        $st = db()->prepare($sql);
        $st->execute(['m' => $module]);
        $row = $st->fetch();
        return $row ?: null;
    } catch (Throwable $e) {
        return null;
    }
}

/** @return ?array<string, mixed> */
function cms_one(string $module, int $id): ?array
{
    try {
        $st = db()->prepare('SELECT * FROM cms_content WHERE module = :m AND id = :id LIMIT 1');
        $st->execute(['m' => $module, 'id' => $id]);
        $row = $st->fetch();
        return $row ?: null;
    } catch (Throwable $e) {
        return null;
    }
}

function cms_media_img(array $row): string
{
    if (!empty($row['image_path'])) {
        return asset_public_url($row['image_path']);
    }
    return '';
}

function h(?string $s): string
{
    return htmlspecialchars((string) $s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function cms_format_date(?string $d): string
{
    if ($d === null || $d === '' || $d === '0000-00-00') {
        return '';
    }
    $t = strtotime($d);
    return $t ? date('M j, Y', $t) : $d;
}

/** @return ?array<string, mixed> */
function cms_featured_by_flag(string $module): ?array
{
    try {
        $st = db()->prepare(
            'SELECT * FROM cms_content WHERE module = :m AND is_active = 1 AND is_featured = 1
             ORDER BY sort_order ASC, id ASC LIMIT 1'
        );
        $st->execute(['m' => $module]);
        $r = $st->fetch();
        return $r ?: null;
    } catch (Throwable $e) {
        return null;
    }
}

/**
 * Get all translation overrides.
 * @return array<string, string>
 */
function cms_translation_overrides(): array
{
    try {
        $st = db()->prepare("SELECT original_text, translated_text FROM cms_translations WHERE is_active = 1");
        $st->execute();
        $rows = $st->fetchAll();
        $out = [];
        foreach ($rows as $r) {
            $out[(string)$r['original_text']] = (string)$r['translated_text'];
        }
        return $out;
    } catch (Exception $e) {
        return [];
    }
}

function cms_map_data(): array
{
    $rows = cms_list('map_projects', null, true);
    
    // Default constituency names/regions
    $constNames = [
        'annanagar' => ['name' => 'Anna Nagar', 'region' => 'North-Central Chennai', 'ward' => 'Ward 21'],
        'villivakkam' => ['name' => 'Villivakkam', 'region' => 'North-West Chennai', 'ward' => 'Ward 14'],
        'egmore' => ['name' => 'Egmore (SC)', 'region' => 'Central Chennai', 'ward' => 'Ward 16'],
        'thousandlights' => ['name' => 'Thousand Lights', 'region' => 'South-Central Chennai', 'ward' => 'Ward 20'],
        'ct' => ['name' => 'Chepauk-Triplicane', 'region' => 'East-Central Chennai', 'ward' => 'Ward 19'],
        'harbour' => ['name' => 'Harbour', 'region' => 'East Chennai', 'ward' => 'Ward 18'],
    ];

    $catColors = [
        'Parks & Sports' => '#10B981', 'Education' => '#22C55E', 'Health' => '#EF4444',
        'Digital' => '#AB44EF', 'Roads' => '#3B82F6', 'Water & Drainage' => '#0891B2'
    ];
    $catIconBgs = [
        'Parks & Sports' => '#E8F5E9', 'Education' => '#E8F5E9', 'Health' => '#FFEBEE',
        'Digital' => '#F3E8FF', 'Roads' => '#EEF2FF', 'Water & Drainage' => '#E0F7FA'
    ];

    $data = [];
    foreach ($rows as $r) {
        $period = $r['map_period'] ?? '2024-present';
        $const = $r['map_constituency'] ?? '';
        if (!$const) continue;

        if (!isset($data[$period])) $data[$period] = [];
        if (!isset($data[$period][$const])) {
            $info = $constNames[$const] ?? ['name' => ucfirst($const), 'region' => 'Central Chennai', 'ward' => ''];
            $data[$period][$const] = [
                'name' => $info['name'],
                'region' => $info['region'],
                'ward' => $info['ward'],
                'projects' => []
            ];
        }

        $cat = (string) ($r['tag'] ?? 'Project');
        $img = cms_media_img($r);
        
        $data[$period][$const]['projects'][] = [
            'id' => (int) $r['id'],
            'name' => (string) ($r['title'] ?? ''),
            'year' => (string) ($r['year_label'] ?? ''),
            'amt' => (string) ($r['subtitle'] ?? ''),
            'cat' => $cat,
            'icon' => '🏗️', // Default icon if none provided
            'iconBg' => $catIconBgs[$cat] ?? '#F3F4F6',
            'desc' => (string) ($r['excerpt'] ?? ''),
            'investment' => (string) ($r['investment_label'] ?? $r['subtitle'] ?? ''),
            'ben' => (string) ($r['beneficiaries_label'] ?? ''),
            'pinX' => $r['map_pin_x'],
            'pinY' => $r['map_pin_y'],
            'img' => $img
        ];
    }
    return $data;
}

function cms_setting_get(string $key, string $default = ''): string
{
    try {
        $st = db()->prepare('SELECT setting_value FROM site_settings WHERE setting_key = :k LIMIT 1');
        $st->execute(['k' => $key]);
        $val = $st->fetchColumn();
        return $val !== false ? (string) $val : $default;
    } catch (Throwable $e) {
        return $default;
    }
}

function cms_setting_set(string $key, string $val): bool
{
    try {
        $st = db()->prepare('SELECT id FROM site_settings WHERE setting_key = :k LIMIT 1');
        $st->execute(['k' => $key]);
        $id = $st->fetchColumn();
        if ($id !== false) {
            $st = db()->prepare('UPDATE site_settings SET setting_value = :v WHERE id = :id');
            return $st->execute(['v' => $val, 'id' => $id]);
        } else {
            $st = db()->prepare('INSERT INTO site_settings (setting_key, setting_value) VALUES (:k, :v)');
            return $st->execute(['k' => $key, 'v' => $val]);
        }
    } catch (Throwable $e) {
        return false;
    }
}