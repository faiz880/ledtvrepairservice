<?php
declare(strict_types=1);

/* ------------------------------------------------------------------
 * Bootstrap: loads configuration and shared helpers for every page.
 * ------------------------------------------------------------------ */

define('ROOT', dirname(__DIR__));
define('INC', ROOT . '/includes');

// Never leak errors to visitors in production. Set APP_DEBUG=1 in the server env to see them.
$debug = getenv('APP_DEBUG') === '1';
ini_set('display_errors', $debug ? '1' : '0');
error_reporting(E_ALL);

$B        = require ROOT . '/config/business.php';
$SERVICES = require ROOT . '/config/services.php';
$AREAS    = require ROOT . '/config/areas.php';
$IMAGES   = require ROOT . '/config/images.php';
$SEO      = require ROOT . '/config/seo.php';

date_default_timezone_set($B['timezone']);

if (!headers_sent()) {
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Permissions-Policy: camera=(), microphone=(), geolocation=()');
    csp_header();
}

/** Send the Content-Security-Policy. Blog pages add the blog panel (images) and video hosts (embeds). */
function csp_header(array $img = [], array $frame = []): void
{
    if (headers_sent()) return;
    $img = implode(' ', array_unique(array_filter($img)));
    $frame = implode(' ', array_unique(array_merge(['https://www.google.com'], $frame)));
    header("Content-Security-Policy: default-src 'self'; img-src 'self' data:" . ($img ? " $img" : '') . "; script-src 'self'; style-src 'self' 'unsafe-inline'; font-src 'self'; frame-src $frame; connect-src 'self'; form-action 'self' https://wa.me; base-uri 'self'; frame-ancestors 'self'");
}

/* ---------- output helpers ---------- */

function e(?string $s): string
{
    return htmlspecialchars((string) $s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function site_url(string $path = '/'): string
{
    global $B;
    return rtrim($B['site_url'], '/') . '/' . ltrim($path, '/');
}

/** Versioned asset URL (cache-busting by file modification time). */
function asset(string $path): string
{
    $file = ROOT . '/assets/' . ltrim($path, '/');
    $v = is_file($file) ? (string) filemtime($file) : '1';
    return '/assets/' . ltrim($path, '/') . '?v=' . $v;
}

function tel_link(): string
{
    global $B;
    return 'tel:' . $B['phone'];
}

function wa_link(?string $text = null): string
{
    global $B;
    return 'https://wa.me/' . $B['whatsapp'] . '?text=' . rawurlencode($text ?? $B['whatsapp_text']);
}

function full_address(): string
{
    global $B;
    $a = $B['address'];
    return "{$a['street']}, {$a['locality']}, {$a['region']} {$a['postal']}";
}

function claim(string $key): ?array
{
    global $B;
    $c = $B['claims'][$key] ?? null;
    return ($c && !empty($c['show'])) ? $c : null;
}

/** Replace {placeholders} in content strings with business values. */
function fill(string $text): string
{
    global $B;
    return strtr($text, [
        '{phone}' => $B['phone_display'],
        '{hours}' => $B['hours_display'],
        '{pricing_note}' => $B['pricing_note'],
        '{name}' => $B['name'],
    ]);
}

function service_name(string $slug, bool $nav = false): string
{
    global $SERVICES;
    $s = $SERVICES[$slug];
    return $nav && !empty($s['nav_name']) ? $s['nav_name'] : $s['name'];
}

/**
 * Responsive <img>. Options: class, sizes, eager (bool), priority (bool), alt.
 */
function img(string $key, array $o = []): string
{
    global $IMAGES;
    $i = $IMAGES[$key];
    $base = '/assets/images/' . $i['file'];
    $srcset = '';
    if (is_file(ROOT . $base . '-sm.webp')) {
        $srcset = $base . '-sm.webp 720w, ' . $base . '.webp ' . $i['w'] . 'w';
    }
    $attrs = [
        'src' => $base . '.webp',
        'width' => (string) $i['w'],
        'height' => (string) $i['h'],
        'alt' => $o['alt'] ?? $i['alt'],
        'class' => $o['class'] ?? '',
        'decoding' => 'async',
    ];
    if ($srcset) {
        $attrs['srcset'] = $srcset;
        $attrs['sizes'] = $o['sizes'] ?? '(min-width: 1024px) 50vw, 100vw';
    }
    if (empty($o['eager'])) {
        $attrs['loading'] = 'lazy';
    }
    if (!empty($o['priority'])) {
        $attrs['fetchpriority'] = 'high';
    }
    $html = '<img';
    foreach ($attrs as $k => $v) {
        if ($v === '' && $k !== 'alt') continue;
        $html .= ' ' . $k . '="' . e($v) . '"';
    }
    return $html . '>';
}

function img_url(string $key, bool $large = true): string
{
    global $IMAGES;
    return '/assets/images/' . $IMAGES[$key]['file'] . '.webp';
}

/* ---------- business hours ---------- */

function is_open_now(): bool
{
    global $B;
    $now = new DateTime('now', new DateTimeZone($B['timezone']));
    if (!in_array($now->format('l'), $B['hours']['days'], true)) return false;
    $t = $now->format('H:i');
    return $t >= $B['hours']['open'] && $t < $B['hours']['close'];
}

/* ---------- SEO ---------- */

/**
 * Build page meta. $over may override title, description, path, robots, image, type.
 */
function page_meta(string $id, array $over = []): array
{
    global $SEO;
    $m = array_merge(['robots' => 'index, follow, max-image-preview:large', 'image' => '/assets/images/og-led-tv-repair-service.jpg', 'type' => 'website'], $SEO[$id] ?? [], $over);
    $m['canonical'] = $over['canonical'] ?? site_url($m['path'] ?? '/');
    if (!isset($over['canonical']) && ($m['path'] ?? '/') === '/') $m['canonical'] = rtrim(site_url('/'), '/') . '/';
    return $m;
}

/** Breadcrumb trail: [['Home','/'], ['Services','/services'], ['LED TV Repair', null]] */
function breadcrumb_schema(array $trail): array
{
    $items = [];
    foreach ($trail as $n => [$name, $path]) {
        $item = ['@type' => 'ListItem', 'position' => $n + 1, 'name' => $name];
        if ($path !== null) $item['item'] = site_url($path);
        $items[] = $item;
    }
    return ['@type' => 'BreadcrumbList', 'itemListElement' => $items];
}

function business_schema(): array
{
    global $B, $AREAS, $SERVICES;
    $a = $B['address'];
    $s = [
        '@type' => 'LocalBusiness',
        '@id' => site_url('/#business'),
        'name' => $B['name'],
        'description' => $B['description'],
        'url' => site_url('/'),
        'telephone' => $B['phone'],
        'email' => $B['email'],
        'image' => site_url('/assets/images/og-led-tv-repair-service.jpg'),
        'logo' => site_url('/assets/images/logo.svg'),
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => $a['street'],
            'addressLocality' => $a['locality'],
            'addressRegion' => $a['region'],
            'postalCode' => $a['postal'],
            'addressCountry' => $a['country'],
        ],
        'openingHoursSpecification' => [[
            '@type' => 'OpeningHoursSpecification',
            'dayOfWeek' => $B['hours']['days'],
            'opens' => $B['hours']['open'],
            'closes' => $B['hours']['close'],
        ]],
        'areaServed' => array_values(array_map(fn($ar) => ['@type' => 'Place', 'name' => $ar['name']], $AREAS)),
        'hasOfferCatalog' => [
            '@type' => 'OfferCatalog',
            'name' => 'TV repair services',
            'itemListElement' => array_values(array_map(fn($slug, $sv) => [
                '@type' => 'Offer',
                'itemOffered' => ['@type' => 'Service', 'name' => $sv['name'], 'url' => site_url('/services/' . $slug)],
            ], array_keys($SERVICES), $SERVICES)),
        ],
    ];
    if ($B['map_link']) $s['hasMap'] = $B['map_link'];
    if ($B['geo']['lat'] !== '' && $B['geo']['lng'] !== '') {
        $s['geo'] = ['@type' => 'GeoCoordinates', 'latitude' => $B['geo']['lat'], 'longitude' => $B['geo']['lng']];
    }
    $same = array_values(array_filter($B['social']));
    if ($same) $s['sameAs'] = $same;
    return $s;
}

function faq_schema(array $faqs): array
{
    return [
        '@type' => 'FAQPage',
        'mainEntity' => array_map(fn($f) => [
            '@type' => 'Question',
            'name' => $f['q'],
            'acceptedAnswer' => ['@type' => 'Answer', 'text' => fill($f['a'])],
        ], $faqs),
    ];
}

function json_ld(array $graph): string
{
    $data = ['@context' => 'https://schema.org', '@graph' => $graph];
    return '<script type="application/ld+json">' . json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) . '</script>';
}

/* ---------- sessions / CSRF ---------- */

function start_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) return;
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_name('ptr_sid');
    session_start();
}

function csrf_token(): string
{
    start_session();
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}

function csrf_valid(?string $token): bool
{
    start_session();
    return is_string($token) && !empty($_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $token);
}

/* ---------- rendering ---------- */

function partial(string $name, array $vars = []): void
{
    global $B, $SERVICES, $AREAS, $IMAGES;
    extract($vars, EXTR_SKIP);
    include INC . '/partials/' . $name . '.php';
}

function not_found(): never
{
    // 404.php and the shared header/footer expect the config globals in scope.
    global $B, $SERVICES, $AREAS, $IMAGES, $SEO;
    http_response_code(404);
    include ROOT . '/404.php';
    exit;
}

require INC . '/icons.php';

/** Lower-case a service name for use mid-sentence, keeping acronyms intact. */
function lc(string $s): string
{
    return preg_replace_callback('/\b(tv|led|lcd)\b/', fn($m) => strtoupper($m[1]), mb_strtolower($s));
}
