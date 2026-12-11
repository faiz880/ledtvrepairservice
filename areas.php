<?php
require_once __DIR__ . '/includes/bootstrap.php';

$meta = page_meta('areas');
$nav = 'areas';
$crumbs = [['Home', '/'], ['Service areas', null]];
$schema = [business_schema(), breadcrumb_schema($crumbs)];

include INC . '/header.php';
partial('page-hero', [
    'crumbs' => $crumbs,
    'eyebrow' => 'Service areas',
    'title' => 'Doorstep TV repair across <span class="hl">Greater Noida West</span>',
    'intro' => 'Our shop is in Gaur City Plaza. From here our technicians visit homes in the societies and sectors listed below. Choose your area for local details.',
]);
?>

<section class="bg-white py-16 lg:py-24">
  <div class="wrap">
    <ul class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3" data-stagger>
      <?php foreach ($AREAS as $slug => $a): ?>
      <li class="card overflow-hidden transition hover:-translate-y-0.5 hover:shadow-lift">
        <a href="/led-tv-repair-<?= e($slug) ?>" class="group flex h-full flex-col p-7 transition hover:bg-paper">
          <span class="flex items-center justify-between">
            <span class="grid h-10 w-10 place-items-center rounded-full bg-signal-50 text-signal"><?= icon('pin', 'h-5 w-5') ?></span>
            <?= icon('arrow', 'h-4 w-4 text-ink-300 transition group-hover:translate-x-1 group-hover:text-signal') ?>
          </span>
          <h2 class="mt-5 font-display text-xl font-bold">LED TV repair in <?= e($a['name']) ?></h2>
          <p class="mt-3 line-clamp-3 text-[0.9375rem] leading-relaxed text-ink-600"><?= e($a['intro']) ?></p>
        </a>
      </li>
      <?php endforeach; ?>
    </ul>

    <div class="mt-16 grid gap-8 rounded-xl bg-ink-900 p-8 text-white sm:p-10 lg:grid-cols-[1.2fr_1fr] lg:items-center">
      <div>
        <h2 class="h-md !text-white">Not sure if we cover your address?</h2>
        <p class="mt-3 text-ink-300">Call or WhatsApp us with your society or locality name and we will let you know straight away.</p>
      </div>
      <div class="flex flex-wrap gap-3 lg:justify-end">
        <a href="<?= e(tel_link()) ?>" class="btn btn-signal"><?= icon('phone') ?>Call us</a>
        <a href="<?= e(wa_link('Hi, do you cover my area? I am in ')) ?>" target="_blank" rel="noopener" class="btn btn-wa"><?= icon('whatsapp') ?>WhatsApp</a>
      </div>
    </div>
  </div>
</section>

<?php if ($B['map_embed']): ?>
<section class="bg-paper py-16 lg:py-20" aria-labelledby="map-title">
  <div class="wrap">
    <span class="chip">Visit us</span>
    <h2 id="map-title" class="h-md mt-4">Our shop location</h2>
    <p class="mt-2 text-ink-600"><?= e(full_address()) ?></p>
    <div class="mt-6 overflow-hidden rounded-xl bg-ink-100 shadow-card">
      <iframe src="<?= e($B['map_embed']) ?>" title="Map showing <?= e($B['name']) ?> in Gaur City Plaza" class="block h-[380px] w-full" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
    </div>
  </div>
</section>
<?php endif; ?>

<?php partial('cta', ['bg' => $B['map_embed'] ? '#F3F5F9' : '#ffffff']); ?>
<?php include INC . '/footer.php'; ?>
