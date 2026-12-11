<?php
/*
 * Client for the Central Blog Panel API (same client as the other panel websites,
 * adapted to this site's helpers: e(), icon(), site_url(), page header/footer).
 * - Sends the secret key server-side (never exposed to visitors)
 * - Caches responses on disk; serves stale cache if the panel is unreachable
 * Load includes/bootstrap.php first.
 */
if (defined('BLOG_CLIENT_LOADED')) {
    return;
}
define('BLOG_CLIENT_LOADED', true);

function blog_config(): array
{
    static $config = null;
    if ($config === null) {
        $config = require __DIR__ . '/config.php';
        // Optional local-development override (do not upload config.local.php to the live server).
        if (is_file(__DIR__ . '/config.local.php')) {
            $config = array_merge($config, require __DIR__ . '/config.local.php');
        }
    }
    return $config;
}

/** True once this website's API key has been pasted into config.php. */
function blog_configured(): bool
{
    $k = (string) (blog_config()['api_key'] ?? '');
    return $k !== '' && strpos($k, 'PASTE_') !== 0;
}

/** Origin of the blog panel (for the Content-Security-Policy img-src). */
function blog_panel_origin(): string
{
    $p = parse_url((string) blog_config()['api_url']);
    return isset($p['scheme'], $p['host']) ? $p['scheme'] . '://' . $p['host'] . (isset($p['port']) ? ':' . $p['port'] : '') : '';
}

/** @return array{status:int, body:?array} */
function blog_api(string $path, array $query = []): array
{
    $cfg = blog_config();
    if (!blog_configured()) {
        return ['status' => 503, 'body' => null];
    }
    ksort($query);
    $url = rtrim($cfg['api_url'], '/') . '/' . ltrim($path, '/') . ($query ? '?' . http_build_query($query) : '');
    $dir = $cfg['cache_dir'];
    if (!is_dir($dir)) {
        @mkdir($dir, 0755, true);
    }
    // The cache file is tied to the API key too: changing the key never reuses responses fetched with an old key.
    $file = $dir . '/' . md5($url . '|' . hash('sha256', (string) $cfg['api_key'])) . '.json';

    if (is_file($file) && filemtime($file) > time() - (int) $cfg['cache_ttl']) {
        $cached = json_decode((string) file_get_contents($file), true);
        if (is_array($cached)) {
            return $cached;
        }
    }

    $status = 0;
    $json = null;
    $apiSite = '';
    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 4,
            CURLOPT_TIMEOUT        => 8,
            CURLOPT_HTTPHEADER     => ['X-Site-Key: ' . $cfg['api_key'], 'Accept: application/json', 'Cache-Control: no-cache'],
            CURLOPT_USERAGENT      => 'Unique-TV-Repair-Blog-Client/1.1',
            CURLOPT_HEADERFUNCTION => function ($ch, $line) use (&$apiSite) {
                if (stripos($line, 'X-Blog-Site-Url:') === 0) {
                    $apiSite = trim(substr($line, 16));
                }
                return strlen($line);
            },
        ]);
        $body = curl_exec($ch);
        $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        $json = is_string($body) ? json_decode($body, true) : null;
    }

    // Never show or cache another website's posts (e.g. a key from a different website pasted into config.php).
    if ($status === 200 && !blog_same_site($apiSite, (string) ($cfg['site_url'] ?? ''))) {
        error_log('[blog] API key in includes/blog/config.php belongs to ' . ($apiSite ?: 'an unknown website')
            . ', not ' . ($cfg['site_url'] ?? '?') . '. Paste this website\'s own key from the blog panel.');
        return ['status' => 503, 'body' => null];
    }

    if (($status === 200 || $status === 404) && is_array($json)) {
        $result = ['status' => $status, 'body' => $json];
        @file_put_contents($file, json_encode($result), LOCK_EX);
        return $result;
    }

    // Panel down / timeout → serve the last good copy (fetched with this same key) rather than an error page.
    if (($status === 0 || $status === 429 || $status >= 500) && is_file($file)) {
        $cached = json_decode((string) file_get_contents($file), true);
        if (is_array($cached)) {
            return $cached;
        }
    }

    return ['status' => $status ?: 503, 'body' => is_array($json) ? $json : null];
}

/** True when the website the API says the key belongs to is this website (www. and http/https ignored). */
function blog_same_site(string $apiSiteUrl, string $siteUrl): bool
{
    $host = function (string $u): string {
        $h = strtolower((string) parse_url(trim($u), PHP_URL_HOST));
        return strpos($h, 'www.') === 0 ? substr($h, 4) : $h;
    };
    return $siteUrl !== '' && $apiSiteUrl !== '' && $host($apiSiteUrl) === $host($siteUrl);
}

function blog_flush_cache(): int
{
    $n = 0;
    foreach (glob(blog_config()['cache_dir'] . '/*.json') ?: [] as $f) {
        $n += @unlink($f) ? 1 : 0;
    }
    return $n;
}

function blog_date(?string $iso): string
{
    return $iso ? date('j M Y', strtotime($iso)) : '';
}

/** Show the site's own 404 page (503 if the panel can't be reached) and stop. */
function blog_not_found(int $status = 404): never
{
    if ($status === 404) {
        not_found();
    }
    global $B, $SERVICES, $AREAS, $IMAGES, $SEO;
    ob_start();
    include ROOT . '/404.php';
    $html = ob_get_clean();
    http_response_code(503);
    header('Retry-After: 600');
    echo $html;
    exit;
}

/** Path part of an absolute URL from the API, so links stay on whatever host serves the site. */
function blog_path(?string $url): string
{
    $p = parse_url((string) $url);
    return ($p['path'] ?? '/') . (isset($p['query']) ? '?' . $p['query'] : '') . (isset($p['fragment']) ? '#' . $p['fragment'] : '');
}

/**
 * Extra <head> tags for blog pages. includes/header.php already prints title, description, robots,
 * canonical and the main og:/twitter: tags from $meta.
 */
function blog_head_extra(array $seo): string
{
    $skip = ['og:title', 'og:description', 'og:url', 'og:type', 'og:image', 'og:site_name', 'og:locale',
        'twitter:card', 'twitter:title', 'twitter:description', 'twitter:image', 'twitter:url'];
    $out = [];
    foreach (($seo['open_graph'] ?? []) as $prop => $content) {
        if (!in_array($prop, $skip, true) && $content !== null && $content !== '' && is_scalar($content)) {
            $out[] = '<meta property="' . e($prop) . '" content="' . e((string) $content) . '">';
        }
    }
    foreach (($seo['article_tags'] ?? []) as $tag) {
        $out[] = '<meta property="article:tag" content="' . e($tag) . '">';
    }
    foreach (($seo['twitter'] ?? []) as $name => $content) {
        if (!in_array($name, $skip, true) && $content !== null && $content !== '' && is_scalar($content)) {
            $out[] = '<meta name="' . e($name) . '" content="' . e((string) $content) . '">';
        }
    }
    foreach (($seo['hreflang'] ?? []) as $alt) {
        $out[] = '<link rel="alternate" hreflang="' . e($alt['hreflang']) . '" href="' . e($alt['href']) . '">';
    }
    if (!empty($seo['schema'])) {
        $out[] = '<script type="application/ld+json">'
            . json_encode($seo['schema'], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP)
            . '</script>';
    }
    return $out ? implode("\n", $out) . "\n" : '';
}

/** $meta array for includes/header.php built from the panel's SEO object. */
function blog_meta(array $seo, string $fallbackDesc, string $path): array
{
    $img = $seo['open_graph']['og:image'] ?? '';
    return page_meta('blog', array_filter([
        'title'       => $seo['title'] ?? null,
        'description' => (($seo['meta_description'] ?? '') ?: $fallbackDesc) ?: null,
        'robots'      => $seo['robots'] ?? null,
        'type'        => $seo['open_graph']['og:type'] ?? null,
        'image'       => $img ?: null,
        'path'        => $path,
        'canonical'   => $seo['canonical_url'] ?? null,
    ]));
}

/** Breadcrumbs for includes/partials/page-hero.php ([[name, path|null], ...]). */
function blog_crumbs(array $crumbs, array $fallback): array
{
    if (!$crumbs) {
        return $fallback;
    }
    $out = [];
    $last = count($crumbs) - 1;
    foreach ($crumbs as $i => $c) {
        $out[] = [$c['name'], $i < $last ? blog_path($c['url']) : null];
    }
    return $out;
}

/** Listing card markup used by /blog, archives and related posts (same look as the site's cards). */
function blog_card(array $p, string $headingTag = 'h2'): string
{
    $img = $p['featured_image'] ?? null;
    $url = e(blog_path($p['url']));
    $html = '<article class="group flex h-full flex-col overflow-hidden rounded-xl border border-ink-100 bg-white shadow-card transition duration-300 hover:-translate-y-1 hover:shadow-lift">';
    $html .= '<a class="relative block aspect-[16/10] overflow-hidden bg-ink-900" href="' . $url . '" tabindex="-1" aria-hidden="true">';
    if ($img) {
        $html .= '<img class="h-full w-full object-cover transition duration-500 group-hover:scale-105" src="' . e($img['url']) . '" alt="' . e($img['alt'] ?? '') . '" loading="lazy" decoding="async"'
            . (!empty($img['width']) ? ' width="' . (int) $img['width'] . '" height="' . (int) $img['height'] . '"' : '') . '>';
    } else {
        $html .= img('backpanel', ['class' => 'h-full w-full object-cover transition duration-500 group-hover:scale-105', 'alt' => '', 'sizes' => '(min-width:1024px) 380px, 100vw']);
    }
    $html .= '</a><div class="flex flex-1 flex-col p-6">';
    if (!empty($p['category'])) {
        $html .= '<a class="w-fit rounded-full bg-signal-50 px-3 py-1 font-display text-[11.5px] font-semibold uppercase tracking-[0.08em] text-signal-700 transition hover:bg-signal hover:text-white" href="' . e(blog_path($p['category']['url'])) . '">' . e($p['category']['name']) . '</a>';
    }
    $html .= '<' . $headingTag . ' class="mt-3 font-display text-[1.15rem] font-bold leading-snug text-ink-950"><a class="hover:text-signal-600" href="' . $url . '">' . e($p['title']) . '</a></' . $headingTag . '>';
    if (!empty($p['excerpt'])) {
        $html .= '<p class="mt-2 line-clamp-3 flex-1 text-[0.9375rem] leading-relaxed text-ink-500">' . e($p['excerpt']) . '</p>';
    }
    $html .= '<div class="mt-5 flex items-center justify-between gap-3 border-t border-ink-100 pt-4 text-[13px] text-ink-500">'
        . '<span class="inline-flex items-center gap-1.5">' . icon('calendar', 'h-4 w-4 text-signal') . e(blog_date($p['published_at'] ?? null))
        . (!empty($p['reading_time']) ? ' · ' . (int) $p['reading_time'] . ' min read' : '') . '</span>'
        . '<a class="inline-flex items-center gap-1 font-display font-semibold text-ink-950 hover:text-signal-600" href="' . $url . '" aria-label="Read: ' . e($p['title']) . '">Read' . icon('chevron-right', 'h-4 w-4') . '</a>'
        . '</div></div></article>';
    return $html;
}
