<?php
/*
 * BUILD ONLY (run by build/build.mjs from the command line, never served).
 * Prints JSON with the site's page shell and the ready-made pieces the Vercel blog function
 * (vercel/api/blog.js) fills in, so blog pages look exactly like the rest of the site.
 * Tokens: <!--BLOG_HEAD--> <!--BLOG_HERO--> <!--BLOG_MAIN--> %%CTABG%%
 *         hero: %%CRUMBS%% %%EYEBROW%% %%TITLE%% %%INTRO%% %%HEROIMG%%
 */
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
require_once __DIR__ . '/../bootstrap.php';
require_once __DIR__ . '/client.php';

$render = static function (callable $fn): string {
    ob_start();
    $fn();
    return trim((string) ob_get_clean());
};

// Full page shell: site header + hero slot + content slot + CTA + footer.
$shell = $render(static function () {
    global $B, $SERVICES, $AREAS, $IMAGES, $SEO;
    $meta = page_meta('blog');
    $nav = 'blog';
    $headOverride = '<!--BLOG_HEAD-->';
    include INC . '/header.php';
    echo "\n<!--BLOG_HERO-->\n<!--BLOG_MAIN-->\n";
    partial('cta', ['bg' => '%%CTABG%%']);
    include INC . '/footer.php';
});

$hero = static function (bool $actions) use ($render): string {
    return $render(static function () use ($actions) {
        partial('page-hero', [
            'crumbs' => [['%%CRUMBS%%', null]],
            'eyebrow' => '%%EYEBROW%%',
            'title' => '%%TITLE%%',
            'intro' => '%%INTRO%%',
            'image_html' => '%%HEROIMG%%',
            'actions' => $actions,
            'badge' => false,
        ]);
    });
};

$page404 = $render(static function () {
    global $B, $SERVICES, $AREAS, $IMAGES, $SEO;
    include ROOT . '/404.php';
});

$sidebarCall = $render(static function () {
    global $B; ?>
        <div class="relative overflow-hidden rounded-xl bg-ink-950 p-6 text-white">
          <span class="pointer-events-none absolute -right-14 -top-14 h-44 w-44 rounded-full bg-signal/40 blur-3xl" aria-hidden="true"></span>
          <p class="relative inline-flex items-center gap-2 text-[12px] font-semibold uppercase tracking-[0.12em] text-ink-300"><span class="led led-off" data-open-led aria-hidden="true"></span><span data-open-text data-open="Open now" data-closed="<?= e($B['days_short']) ?> 10 AM – 8 PM"><?= e($B['days_short']) ?> 10 AM – 8 PM</span></p>
          <p class="relative mt-3 font-display text-xl font-bold">TV not working?</p>
          <p class="relative mt-2 text-sm leading-relaxed text-ink-300">Doorstep LED, LCD and Smart TV repair in Gaur City and Greater Noida West. Cost approved before any work starts.</p>
          <div class="relative mt-5 grid gap-2.5">
            <a href="<?= e(tel_link()) ?>" class="btn btn-signal w-full"><?= icon('phone') ?>Call <?= e($B['phone_display']) ?></a>
            <a href="<?= e(wa_link()) ?>" target="_blank" rel="noopener" class="btn btn-wa w-full"><?= icon('whatsapp') ?>WhatsApp us</a>
          </div>
        </div>
<?php });

$sidebarServices = $render(static function () {
    global $SERVICES; ?>
        <nav class="rounded-xl border border-ink-100 bg-white p-5" aria-labelledby="svc-heading">
          <p id="svc-heading" class="label mb-2 !text-ink-950">Our repair services</p>
          <?php foreach (array_slice($SERVICES, 0, 6, true) as $sSlug => $s): ?>
          <a href="/services/<?= e($sSlug) ?>" class="flex items-center justify-between gap-3 border-b border-dashed border-ink-100 py-2.5 text-[0.9375rem] font-medium text-ink-900 last:border-0 hover:text-signal-600"><?= e(service_name($sSlug, true)) ?><?= icon('chevron-right', 'h-4 w-4 text-ink-300') ?></a>
          <?php endforeach; ?>
        </nav>
<?php });

$cfg = blog_config();
$secret = (string) ($cfg['webhook_secret'] ?? '');
echo json_encode([
    // Split out by the build into api/_blog/keys.json (private; not part of the page template).
    'keys' => [
        'api_key' => blog_configured() ? (string) $cfg['api_key'] : '',
        'webhook_secret' => ($secret !== '' && strpos($secret, 'PASTE_') !== 0) ? $secret : '',
    ],
    'site_url' => rtrim($B['site_url'], '/'),
    'site_name' => $B['name'],
    'locale' => $B['locale'],
    'api_url' => $cfg['api_url'],
    'per_page' => (int) $cfg['per_page'],
    'phone_href' => tel_link(),
    'phone_display' => $B['phone_display'],
    'seo' => page_meta('blog'),
    'og_default_alt' => 'LED TV opened for repair on a workbench at ' . $B['name'],
    'business_schema' => business_schema(),
    'shell' => $shell,
    'hero_list' => $hero(true),
    'hero_post' => $hero(false),
    'page404' => $page404,
    'sidebar_call' => $sidebarCall,
    'sidebar_services' => $sidebarServices,
    'img_hero' => img('testtech', ['class' => 'aspect-[4/3.2] img-cover', 'eager' => true, 'priority' => true, 'sizes' => '(min-width: 1024px) 480px, 100vw']),
    'img_card' => img('backpanel', ['class' => 'h-full w-full object-cover transition duration-500 group-hover:scale-105', 'alt' => '', 'sizes' => '(min-width:1024px) 380px, 100vw']),
    'icons' => [
        'crumb' => icon('chevron-right', 'h-3.5 w-3.5 text-ink-500'),
        'calendar' => icon('calendar', 'h-4 w-4 text-signal'),
        'chevron' => icon('chevron-right', 'h-4 w-4'),
        'user' => icon('user', 'h-4 w-4 text-signal'),
        'user_lg' => icon('user', 'h-6 w-6'),
        'clock' => icon('clock', 'h-4 w-4 text-signal'),
        'phone' => icon('phone'),
        'arrow' => icon('arrow', 'arrow'),
        'book' => icon('book', 'h-6 w-6'),
        'plus' => icon('plus', 'h-4 w-4'),
    ],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
