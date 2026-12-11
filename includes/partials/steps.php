<?php /** Doorstep repair steps as photo tiles + booking tile (same design as the homepage). */
$steps = [
    ['Contact us', 'Call or WhatsApp with your area and a good time to visit.', 'install'],
    ['Explain the problem', 'A photo or short video helps us bring the right parts.', 'diagnosis'],
    ['Diagnosis & estimate', 'We find the fault and tell you the cost first.', 'testtech'],
    ['Repair', 'With your OK, we repair at component level where possible.', 'motherboard'],
    ['Testing & handover', 'Picture, sound and inputs tested in front of you.', 'backpanel'],
];
?>
<ol class="grid grid-cols-2 gap-3 sm:gap-4 md:grid-cols-3" data-stagger>
  <?php foreach ($steps as $i => [$t, $d, $im]): ?>
  <li class="group relative isolate flex aspect-[4/5] flex-col justify-end overflow-hidden rounded-lg p-4 text-white sm:aspect-[4/4.4] sm:p-5">
    <?= img($im, ['class' => 'absolute inset-0 -z-10 img-cover transition duration-700 group-hover:scale-105', 'sizes' => '(min-width:768px) 280px, 50vw']) ?>
    <span class="absolute inset-0 -z-10 bg-gradient-to-t from-ink-950 via-ink-950/55 to-ink-950/0" aria-hidden="true"></span>
    <span class="absolute left-4 top-4 grid h-9 w-9 place-items-center rounded-full bg-white/95 font-display text-sm font-bold text-ink-950">0<?= $i + 1 ?></span>
    <h3 class="font-display text-base font-bold !text-white sm:text-lg"><?= e($t) ?></h3>
    <p class="mt-1 text-[12.5px] leading-snug text-ink-200"><?= e($d) ?></p>
  </li>
  <?php endforeach; ?>
  <li class="flex aspect-[4/5] flex-col justify-between rounded-lg bg-signal p-4 text-white sm:aspect-[4/4.4] sm:p-5">
    <?= icon('home', 'h-8 w-8') ?>
    <div>
      <p class="font-display text-lg font-bold leading-tight">Ready to book a visit?</p>
      <a href="<?= e(tel_link()) ?>" class="mt-3 inline-flex items-center gap-2 rounded-full bg-white px-4 py-2 text-sm font-semibold text-ink-950 hover:bg-sun"><?= icon('phone', 'h-4 w-4') ?>Call now</a>
    </div>
  </li>
</ol>
