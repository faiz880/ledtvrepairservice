<?php
require_once __DIR__ . '/includes/bootstrap.php';

$meta = page_meta('services');
$nav = 'services';
$preload = 'motherboard';
$crumbs = [['Home', '/'], ['Services', null]];
$schema = [
    business_schema(),
    breadcrumb_schema($crumbs),
    [
        '@type' => 'ItemList',
        'name' => 'TV repair services',
        'itemListElement' => array_values(array_map(fn($slug, $s, $i) => [
            '@type' => 'ListItem', 'position' => $i + 1, 'name' => $s['name'], 'url' => site_url('/services/' . $slug),
        ], array_keys($SERVICES), $SERVICES, array_keys(array_values($SERVICES)))),
    ],
];

include INC . '/header.php';
partial('page-hero', [
    'crumbs' => $crumbs,
    'eyebrow' => 'TV repair services',
    'title' => 'TV repair services in <span class="hl">Greater Noida West</span>',
    'intro' => 'LED, LCD and Smart TV repair, backlight and board-level repairs, screen replacement, installation and wall mounting. Every job starts with a diagnosis and a cost you approve.',
    'image' => 'motherboard',
]);
?>

<!-- quick index -->
<nav aria-label="Jump to a service" class="sticky top-[72px] z-30 border-b border-ink-100 bg-white/95 backdrop-blur lg:top-[78px]">
  <ul class="wrap no-scrollbar flex gap-2 overflow-x-auto py-3">
    <?php foreach ($SERVICES as $slug => $s): ?>
    <li class="shrink-0"><a href="#<?= e($slug) ?>" class="inline-flex items-center gap-2 rounded-full border border-ink-100 bg-white px-3.5 py-2 font-display text-[13.5px] font-semibold text-ink-800 shadow-card transition hover:border-signal hover:text-signal-600"><?= icon($s['icon'], 'h-4 w-4 text-signal') ?><?= e(service_name($slug, true)) ?></a></li>
    <?php endforeach; ?>
  </ul>
</nav>

<section class="bg-white py-16 lg:py-24" aria-label="All services">
  <div class="wrap space-y-20 lg:space-y-28">
    <?php $i = 0; foreach ($SERVICES as $slug => $s): $flip = $i % 2 === 1; $i++; ?>
    <article id="<?= e($slug) ?>" class="grid scroll-mt-40 gap-8 lg:grid-cols-12 lg:items-center lg:gap-14">
      <div class="<?= $flip ? 'lg:order-2' : '' ?> lg:col-span-6" data-img-reveal>
        <div class="relative overflow-hidden rounded-xl">
          <?= img($s['image'], ['class' => 'aspect-[4/3] img-cover', 'sizes' => '(min-width:1024px) 600px, 100vw']) ?>
          <span class="absolute left-4 top-4 rounded-full bg-sun px-3 py-1 font-display text-[11px] font-bold text-ink-950">0<?= $i ?> / 0<?= count($SERVICES) ?></span>
        </div>
      </div>
      <div class="<?= $flip ? 'lg:order-1' : '' ?> lg:col-span-6" data-reveal>
        <span class="icon-circle"><?= icon($s['icon'], 'h-5 w-5') ?></span>
        <h2 class="h-md mt-5"><?= e($s['name']) ?></h2>
        <p class="mt-4 text-[1.0625rem] leading-relaxed text-ink-600"><?= e($s['intro'][0]) ?></p>
        <ul class="mt-6 grid gap-2.5 sm:grid-cols-2">
          <?php foreach (array_slice($s['faults'], 0, 4) as $f): ?>
          <li class="flex items-center gap-2.5 font-display text-[0.9375rem] font-semibold text-ink-900"><span class="grid h-5 w-5 shrink-0 place-items-center rounded-full bg-signal text-white"><?= icon('check', 'h-3 w-3') ?></span><?= e($f) ?></li>
          <?php endforeach; ?>
        </ul>
        <div class="mt-8 flex flex-wrap items-center gap-x-6 gap-y-3">
          <a href="/services/<?= e($slug) ?>" class="btn btn-signal">More about <?= e(lc(service_name($slug, true))) ?> <?= icon('arrow', 'arrow') ?></a>
          <a href="<?= e(wa_link('Hi, I need ' . $s['name'] . '.')) ?>" target="_blank" rel="noopener" class="link-arrow"><?= icon('whatsapp', 'h-4 w-4 text-[#1FAF5A]') ?>Ask on WhatsApp</a>
        </div>
      </div>
    </article>
    <?php endforeach; ?>
  </div>
</section>

<section class="border-t border-ink-100 bg-white py-16 lg:py-20">
  <div class="wrap">
    <div class="mb-10 text-center"><span class="chip">Brands we repair</span><h2 class="h-md mx-auto mt-4 max-w-xl">Repairs for <span class="hl">every major</span> TV brand</h2></div>
    <?php partial('brands'); ?>
  </div>
</section>

<section class="bg-paper py-20 lg:py-28" aria-labelledby="process-title">
  <div class="wrap">
    <div class="mb-12 max-w-2xl" data-reveal>
      <span class="chip">How it works</span>
      <h2 id="process-title" class="h-lg mt-4">The same honest process for every repair</h2>
    </div>
    <?php partial('process'); ?>
  </div>
</section>

<?php partial('cta', ['bg' => '#F3F5F9']); ?>
<?php include INC . '/footer.php'; ?>
