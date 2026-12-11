<?php
require_once __DIR__ . '/includes/bootstrap.php';

$slug = (string) ($_GET['slug'] ?? '');
if (!preg_match('/^[a-z0-9-]+$/', $slug) || !isset($SERVICES[$slug])) not_found();
$s = $SERVICES[$slug];

$path = '/services/' . $slug;
$meta = page_meta('service', ['title' => $s['seo_title'], 'description' => $s['meta'], 'path' => $path]);
$nav = 'services';
$preload = $s['image'];
$crumbs = [['Home', '/'], ['Services', '/services'], [$s['name'], null]];
$isRepair = !in_array($slug, ['tv-installation', 'tv-wall-mounting'], true);

$schema = [
    business_schema(),
    breadcrumb_schema($crumbs),
    [
        '@type' => 'Service',
        '@id' => site_url($path . '#service'),
        'name' => $s['name'],
        'serviceType' => $s['name'],
        'description' => $s['meta'],
        'url' => site_url($path),
        'image' => site_url(img_url($s['image'])),
        'provider' => ['@id' => site_url('/#business')],
        'areaServed' => array_values(array_map(fn($a) => ['@type' => 'Place', 'name' => $a['name']], $AREAS)),
    ],
    faq_schema($s['faqs']),
];

$related = array_slice(array_values(array_filter(array_keys($SERVICES), fn($k) => $k !== $slug)), 0, 4);

include INC . '/header.php';
partial('page-hero', [
    'crumbs' => $crumbs,
    'eyebrow' => $isRepair ? 'Doorstep repair service' : 'At-home service',
    'title' => e($s['name']) . ' <span class="hl">in Greater Noida West</span>',
    'intro' => $s['short'],
    'image' => $s['image'],
]);
?>

<section class="bg-white py-16 lg:py-24">
  <div class="wrap grid gap-12 lg:grid-cols-[1fr_360px] lg:gap-16">
    <div>
      <div class="max-w-[68ch] space-y-5 text-[1.0625rem] leading-[1.75] text-ink-700" data-reveal>
        <h2 class="h-md"><?= $isRepair ? 'What is usually behind the fault' : 'What the service covers' ?></h2>
        <?php foreach ($s['intro'] as $p): ?><p><?= e($p) ?></p><?php endforeach; ?>
      </div>

      <div class="mt-12 rounded-xl bg-paper p-6 sm:p-8" data-reveal>
        <h2 class="font-display text-xl font-bold sm:text-2xl"><?= $isRepair ? 'Problems we fix under ' . e(lc($s['name'])) : "What's included" ?></h2>
        <ul class="mt-5 grid gap-3 sm:grid-cols-2">
          <?php foreach ($s['faults'] as $f): ?>
          <li class="flex items-center gap-3 rounded-full bg-white py-2.5 pl-2.5 pr-4 text-[0.9375rem] font-medium text-ink-900 shadow-card ring-1 ring-ink-100"><span class="grid h-6 w-6 shrink-0 place-items-center rounded-full bg-signal text-white"><?= icon('check', 'h-3.5 w-3.5') ?></span><?= e($f) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>

      <div class="mt-12 grid gap-6 sm:grid-cols-[auto_1fr] sm:items-start" data-reveal>
        <span class="grid h-12 w-12 place-items-center rounded-full bg-sun text-ink-950"><?= icon('receipt', 'h-6 w-6') ?></span>
        <div>
          <h2 class="font-display text-xl font-bold sm:text-2xl">Repair charges</h2>
          <p class="mt-2 leading-relaxed text-ink-700"><?= e($B['pricing_note']) ?></p>
          <?php if ($w = claim('warranty')): ?><p class="mt-2 leading-relaxed text-ink-700">Repairs come with a <?= e($w['value'] . ' ' . $w['text']) ?>.</p><?php endif; ?>
        </div>
      </div>

      <div class="mt-16" data-reveal>
        <span class="chip">FAQs</span>
        <h2 class="h-md mb-6 mt-4">Questions about <?= e(lc($s['name'])) ?></h2>
        <?php partial('faq', ['faqs' => $s['faqs']]); ?>
      </div>
    </div>

    <!-- sticky booking card -->
    <aside class="lg:sticky lg:top-32 lg:self-start" aria-label="Book this service">
      <div class="overflow-hidden rounded-xl bg-ink-950 text-white shadow-lift">
        <div class="border-b border-white/10 p-6">
          <p class="flex items-center gap-2 label text-ink-400"><span class="led led-off" data-open-led aria-hidden="true"></span>Book <?= e(lc(service_name($slug, true))) ?></p>
          <p class="mt-3 text-[0.9375rem] leading-relaxed text-ink-300">Tell us your TV brand, the problem and your area. We'll arrange a visit.</p>
        </div>
        <div class="grid gap-3 p-6">
          <a href="<?= e(tel_link()) ?>" class="btn btn-signal w-full"><?= icon('phone') ?><?= e($B['phone_display']) ?></a>
          <a href="<?= e(wa_link('Hi, I need ' . $s['name'] . '. My TV brand is ')) ?>" target="_blank" rel="noopener" class="btn btn-wa w-full"><?= icon('whatsapp') ?>WhatsApp enquiry</a>
          <a href="/contact" class="btn btn-line-dark w-full">Send an enquiry form</a>
        </div>
        <p class="flex items-center gap-2 border-t border-white/10 px-6 py-4 text-sm text-ink-400"><?= icon('clock', 'h-4 w-4 text-signal') ?><?= e($B['hours_display']) ?></p>
      </div>
      <div class="mt-5 overflow-hidden rounded-xl" data-img-reveal>
        <?= img('testtech', ['class' => 'aspect-[16/10] img-cover', 'sizes' => '360px']) ?>
      </div>
    </aside>
  </div>
</section>

<section class="border-t border-ink-100 bg-paper py-16 lg:py-20" aria-labelledby="areas-title">
  <div class="wrap grid gap-8 lg:grid-cols-[1fr_1.6fr] lg:gap-16">
    <div>
      <p class="eyebrow">Where we work</p>
      <h2 id="areas-title" class="h-md mt-3"><?= e($s['name']) ?> near you</h2>
      <p class="mt-3 text-ink-600">Available at home across Greater Noida West and nearby societies.</p>
    </div>
    <?php partial('areas'); ?>
  </div>
</section>

<section class="bg-white py-16 lg:py-20" aria-labelledby="related-title">
  <div class="wrap">
    <span class="chip">More services</span>
    <h2 id="related-title" class="h-md mt-4">Other TV services</h2>
    <div class="mt-8"><?php partial('services-list', ['items' => $related]); ?></div>
  </div>
</section>

<?php partial('cta', ['heading' => 'Need ' . e(lc($s['name'])) . '? <span class="text-sun">Call us.</span>']); ?>
<?php include INC . '/footer.php'; ?>
