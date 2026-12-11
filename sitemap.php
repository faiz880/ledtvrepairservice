<?php
/** XML sitemap, served at /sitemap.xml. Generated from config so it never goes stale. */
require_once __DIR__ . '/includes/bootstrap.php';

header('Content-Type: application/xml; charset=utf-8');
header_remove('Content-Security-Policy');

$files = static function (string ...$f): string {
    $t = 0;
    foreach ($f as $x) $t = max($t, (int) @filemtime(ROOT . '/' . $x));
    return date('Y-m-d', $t ?: time());
};
$cfg = ['config/business.php', 'config/services.php', 'config/areas.php', 'includes/header.php', 'includes/footer.php'];

$urls = [
    ['/', $files('index.php', 'config/faqs.php', ...$cfg), '1.0'],
    ['/services', $files('services.php', ...$cfg), '0.9'],
];
foreach ($SERVICES as $slug => $s) $urls[] = ['/services/' . $slug, $files('service.php', ...$cfg), '0.9'];
$urls[] = ['/service-areas', $files('areas.php', ...$cfg), '0.7'];
foreach ($AREAS as $slug => $a) $urls[] = ['/led-tv-repair-' . $slug, $files('area.php', ...$cfg), '0.7'];
$urls[] = ['/about', $files('about.php', ...$cfg), '0.6'];
$urls[] = ['/gallery', $files('gallery.php', ...$cfg), '0.5'];
$urls[] = ['/contact', $files('contact.php', ...$cfg), '0.8'];
$urls[] = ['/privacy-policy', $files('privacy-policy.php'), '0.2'];
$urls[] = ['/terms', $files('terms.php'), '0.2'];

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
foreach ($urls as [$path, $mod, $prio]) {
    $loc = $path === '/' ? rtrim(site_url('/'), '/') . '/' : site_url($path);
    echo "  <url><loc>" . e($loc) . "</loc><lastmod>{$mod}</lastmod><priority>{$prio}</priority></url>\n";
}
echo '</urlset>' . "\n";
