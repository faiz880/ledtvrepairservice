<?php /** Service-area pill links. Vars: $current (slug to mark), $only (slugs to limit to) */
$current = $current ?? '';
$list = isset($only) ? array_intersect_key($AREAS, array_flip($only)) : $AREAS;
?>
<ul class="flex flex-wrap gap-2.5">
  <?php foreach ($list as $slug => $a): ?>
  <li>
    <a href="/led-tv-repair-<?= e($slug) ?>" <?= $slug === $current ? 'aria-current="page"' : '' ?>
       class="group inline-flex items-center gap-2 rounded-full border border-ink-100 bg-white py-2 pl-2 pr-4 font-display text-[0.9rem] font-semibold text-ink-900 shadow-card transition hover:border-signal hover:text-signal-600 aria-[current=page]:border-signal aria-[current=page]:bg-signal aria-[current=page]:text-white">
      <span class="grid h-7 w-7 place-items-center rounded-full bg-signal-50 text-signal group-aria-[current=page]:bg-white/20 group-aria-[current=page]:text-white"><?= icon('pin', 'h-3.5 w-3.5') ?></span><?= e($a['name']) ?>
    </a>
  </li>
  <?php endforeach; ?>
</ul>
