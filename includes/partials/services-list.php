<?php
/**
 * Bordered two-column service list (same design as the homepage).
 * Vars: $items (array of service slugs, default all), $heading_tag ('h3')
 */
$items = $items ?? array_keys($SERVICES);
$ht = $heading_tag ?? 'h3';
?>
<ul class="grid overflow-hidden rounded-xl border border-ink-100 bg-white shadow-card md:grid-cols-2" data-stagger>
  <?php foreach (array_values($items) as $i => $sl): $sv = $SERVICES[$sl]; $n = $i + 1; ?>
  <li class="border-ink-100 <?= $n > 1 ? 'border-t' : '' ?> <?= $n === 2 ? 'md:border-t-0' : '' ?> <?= $n % 2 === 0 ? 'md:border-l' : '' ?>">
    <a href="/services/<?= e($sl) ?>" class="group flex h-full items-center gap-4 p-5 transition hover:bg-paper sm:gap-5 sm:p-6">
      <span class="grid h-12 w-12 shrink-0 place-items-center rounded-full bg-paper text-ink-900 ring-1 ring-ink-100 transition group-hover:bg-signal group-hover:text-white group-hover:ring-signal"><?= icon($sv['icon'], 'h-5 w-5') ?></span>
      <span class="min-w-0 flex-1">
        <<?= $ht ?> class="font-display text-[1.0625rem] font-bold text-ink-950"><?= e($sv['name']) ?></<?= $ht ?>>
        <span class="mt-1 block text-[13.5px] leading-snug text-ink-500"><?= e(strtok($sv['short'], '.') . '.') ?></span>
      </span>
      <?= icon('arrow', 'h-4 w-4 shrink-0 text-ink-400 transition group-hover:translate-x-1 group-hover:text-signal') ?>
    </a>
  </li>
  <?php endforeach; ?>
</ul>
