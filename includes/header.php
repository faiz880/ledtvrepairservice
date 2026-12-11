<?php
/**
 * Shared document head + site header.
 * Expects: $meta (from page_meta()), optional $schema (array of JSON-LD nodes),
 *          optional $headOverride (replaces the title/meta/og/schema block; used by the static blog template),
 *          $nav (active nav key), $preload (image key to preload).
 */
$schema  = $schema ?? [];
$nav     = $nav ?? '';
$navItems = [
    'services' => ['Services', '/services'],
    'about'    => ['About', '/about'],
    'gallery'  => ['Our Work', '/gallery'],
    'areas'    => ['Service Areas', '/service-areas'],
    'blog'     => ['Blog', '/blog'],
    'contact'  => ['Contact', '/contact'],
];
?><!DOCTYPE html>
<html lang="<?= e($B['language']) ?>" data-hours="<?= e(json_encode(['tz' => $B['timezone'], 'days' => $B['hours']['days'], 'open' => $B['hours']['open'], 'close' => $B['hours']['close']])) ?>">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<?php if (isset($headOverride)): echo $headOverride; else: ?>
<title><?= e($meta['title']) ?></title>
<meta name="description" content="<?= e($meta['description']) ?>">
<meta name="robots" content="<?= e($meta['robots']) ?>">
<link rel="canonical" href="<?= e($meta['canonical']) ?>">
<meta name="theme-color" content="#ffffff">
<meta name="format-detection" content="telephone=no">

<meta property="og:type" content="<?= e($meta['type']) ?>">
<meta property="og:site_name" content="<?= e($B['name']) ?>">
<meta property="og:locale" content="<?= e($B['locale']) ?>">
<meta property="og:title" content="<?= e($meta['title']) ?>">
<meta property="og:description" content="<?= e($meta['description']) ?>">
<meta property="og:url" content="<?= e($meta['canonical']) ?>">
<?php $ogImg = preg_match('#^https?://#', $meta['image']) ? $meta['image'] : site_url($meta['image']); $ogDefault = !preg_match('#^https?://#', $meta['image']); ?>
<meta property="og:image" content="<?= e($ogImg) ?>">
<?php if ($ogDefault): ?>
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:image:alt" content="LED TV opened for repair on a workbench at <?= e($B['name']) ?>">
<?php endif; ?>
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?= e($meta['title']) ?>">
<meta name="twitter:description" content="<?= e($meta['description']) ?>">
<meta name="twitter:image" content="<?= e($ogImg) ?>">
<?php endif; ?>

<link rel="icon" href="/favicon.ico" sizes="48x48">
<link rel="icon" href="/assets/images/favicon.svg" type="image/svg+xml">
<link rel="apple-touch-icon" href="/assets/images/apple-touch-icon.png">
<link rel="manifest" href="/site.webmanifest">

<link rel="preload" href="/assets/fonts/outfit-latin-wght-normal.woff2" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="/assets/fonts/inter-latin-wght-normal.woff2" as="font" type="font/woff2" crossorigin>
<?php if (!empty($preload)): $pi = $IMAGES[$preload]; ?>
<link rel="preload" as="image" href="/assets/images/<?= e($pi['file']) ?>.webp" <?php if (is_file(ROOT . '/assets/images/' . $pi['file'] . '-sm.webp')): ?>imagesrcset="/assets/images/<?= e($pi['file']) ?>-sm.webp 720w, /assets/images/<?= e($pi['file']) ?>.webp <?= (int) $pi['w'] ?>w" imagesizes="(min-width: 1024px) 50vw, 100vw" <?php endif; ?>fetchpriority="high">
<?php endif; ?>
<link rel="stylesheet" href="<?= e(asset('css/app.css')) ?>">
<script src="<?= e(asset('js/main.js')) ?>" defer></script>
<script src="<?= e(asset('js/vendor/gsap.min.js')) ?>" defer></script>
<script src="<?= e(asset('js/vendor/ScrollTrigger.min.js')) ?>" defer></script>
<?php if ($schema && !isset($headOverride)): ?>
<?= json_ld($schema) ?>

<?php endif; ?>
<?= $extraHead ?? '' ?>
</head>
<body>
<a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:left-3 focus:top-3 focus:z-[100] focus:rounded focus:bg-signal focus:px-4 focus:py-2 focus:font-semibold focus:text-white">Skip to content</a>

<header class="site-header fixed inset-x-0 top-0 z-50 text-ink-950" data-header>
  <nav class="wrap flex h-[72px] items-center justify-between gap-6 lg:h-[78px]" aria-label="Main">
    <a href="/" class="group flex shrink-0 items-center gap-2.5" aria-label="<?= e($B['name']) ?> home">
      <img src="/assets/images/logo.svg" width="42" height="42" alt="" class="h-[42px] w-[42px]">
      <span class="leading-none">
        <span class="block font-display text-[1.05rem] font-bold tracking-tight text-ink-950">Unique TV Repair</span>
        <span class="mt-1 block font-display text-[0.8rem] font-semibold text-sun-600">LED &amp; Smart TV Service</span>
      </span>
    </a>

    <ul class="hidden items-center gap-7 font-display text-[0.9375rem] font-medium text-ink-700 lg:flex">
      <li><a href="/" class="nav-link py-2 hover:text-ink-950" <?= $nav === 'home' ? 'aria-current="page"' : '' ?>>Home</a></li>
      <li class="has-mega relative" data-mega>
        <a href="/services" class="nav-link inline-flex items-center gap-1 py-2 hover:text-ink-950" <?= $nav === 'services' ? 'aria-current="page"' : '' ?> aria-haspopup="true">Services <?= icon('chevron-down', 'h-3.5 w-3.5 opacity-60') ?></a>
        <div class="mega absolute left-1/2 top-full w-[640px] -translate-x-1/2 pt-5">
          <div class="grid grid-cols-[1fr_210px] overflow-hidden rounded-xl bg-white text-ink-900 shadow-lift ring-1 ring-ink-950/5">
            <ul class="grid grid-cols-2 gap-x-1 p-3">
              <?php foreach ($SERVICES as $navSlug => $navSvc): ?>
              <li>
                <a href="/services/<?= e($navSlug) ?>" class="group/m flex items-center gap-3 rounded-md p-2.5 transition hover:bg-paper">
                  <span class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-signal-50 text-signal transition group-hover/m:bg-signal group-hover/m:text-white"><?= icon($navSvc['icon'], 'h-[18px] w-[18px]') ?></span>
                  <span class="text-[0.875rem] font-semibold leading-tight"><?= e(service_name($navSlug, true)) ?></span>
                </a>
              </li>
              <?php endforeach; ?>
            </ul>
            <div class="flex flex-col justify-between bg-ink-950 p-5 text-white">
              <div>
                <p class="text-[11px] font-semibold uppercase tracking-[0.16em] text-sun">Not sure what's wrong?</p>
                <p class="mt-2 font-sans text-sm leading-snug text-ink-200">Describe the symptom on WhatsApp. We'll tell you what it is likely to be.</p>
              </div>
              <a href="<?= e(wa_link()) ?>" target="_blank" rel="noopener" class="mt-4 inline-flex items-center gap-2 text-sm font-semibold text-white hover:text-sun"><?= icon('whatsapp', 'h-4 w-4') ?>Ask on WhatsApp</a>
            </div>
          </div>
        </div>
      </li>
      <?php foreach (array_slice($navItems, 1, null, true) as $navKey => [$navLabel, $navHref]): ?>
      <li><a href="<?= e($navHref) ?>" class="nav-link py-2 hover:text-ink-950" <?= $nav === $navKey ? 'aria-current="page"' : '' ?>><?= e($navLabel) ?></a></li>
      <?php endforeach; ?>
    </ul>

    <div class="flex items-center gap-3">
      <a href="<?= e(tel_link()) ?>" class="hidden items-center gap-2.5 xl:flex" data-track="call-header">
        <span class="grid h-10 w-10 place-items-center rounded-full bg-signal-50 text-signal"><?= icon('phone', 'h-[18px] w-[18px]') ?></span>
        <span class="leading-tight"><span class="block text-[10px] font-semibold uppercase tracking-[0.14em] text-ink-400">Need help?</span><span class="block font-display text-[0.95rem] font-bold text-ink-950"><?= e($B['phone_display']) ?></span></span>
      </a>
      <a href="/contact" class="btn btn-signal hidden !min-h-[44px] sm:inline-flex">Book a repair</a>
      <button type="button" class="grid h-11 w-11 place-items-center rounded-full border border-ink-200 text-ink-950 lg:hidden" aria-label="Open menu" aria-expanded="false" aria-controls="mobile-menu" data-menu-open>
        <?= icon('menu', 'h-5 w-5') ?>
      </button>
    </div>
  </nav>
</header>
<!-- mobile menu -->
<div id="mobile-menu" class="mobile-panel fixed inset-0 z-[60] flex flex-col overflow-y-auto bg-white text-ink-950 lg:hidden" role="dialog" aria-modal="true" aria-label="Menu" data-menu hidden>
  <div class="wrap flex h-[72px] shrink-0 items-center justify-between border-b border-ink-100">
    <span class="label">Menu</span>
    <button type="button" class="grid h-11 w-11 place-items-center rounded-full border border-ink-200" aria-label="Close menu" data-menu-close><?= icon('close') ?></button>
  </div>
  <div class="wrap flex flex-1 flex-col pb-10">
    <ul>
      <li class="border-b border-ink-100"><a href="/" class="flex items-center justify-between py-4 font-display text-2xl font-semibold hover:text-signal-600 aria-[current=page]:text-signal">Home <?= icon('arrow', 'h-5 w-5 text-ink-300') ?></a></li>
      <?php foreach ($navItems as $navKey => [$navLabel, $navHref]): ?>
      <li class="border-b border-ink-100"><a href="<?= e($navHref) ?>" class="flex items-center justify-between py-4 font-display text-2xl font-semibold hover:text-signal-600 aria-[current=page]:text-signal" <?= $nav === $navKey ? 'aria-current="page"' : '' ?>><?= e($navLabel) ?> <?= icon('arrow', 'h-5 w-5 text-ink-300') ?></a></li>
      <?php endforeach; ?>
    </ul>
    <p class="eyebrow mt-8">Repair services</p>
    <ul class="mt-3 grid grid-cols-2 gap-2">
      <?php foreach ($SERVICES as $navSlug => $navSvc): ?>
      <li><a href="/services/<?= e($navSlug) ?>" class="block rounded-full border border-ink-100 bg-paper px-3.5 py-2.5 text-[13px] font-medium text-ink-800"><?= e(service_name($navSlug, true)) ?></a></li>
      <?php endforeach; ?>
    </ul>
    <div class="mt-auto grid gap-3 pt-10">
      <a href="<?= e(tel_link()) ?>" class="btn btn-signal w-full"><?= icon('phone') ?>Call <?= e($B['phone_display']) ?></a>
      <a href="<?= e(wa_link()) ?>" target="_blank" rel="noopener" class="btn btn-wa w-full"><?= icon('whatsapp') ?>WhatsApp enquiry</a>
      <p class="mt-2 flex items-center justify-center gap-2 text-sm text-ink-500"><span class="led led-off" data-open-led aria-hidden="true"></span><?= e($B['hours_display']) ?></p>
    </div>
  </div>
</div>

<main id="main">
