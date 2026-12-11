<?php /** Brand logo pills (static version of the homepage brand marquee). */ ?>
<ul class="flex flex-wrap justify-center gap-3 sm:gap-4" aria-label="TV brands we repair">
  <?php foreach ($B['brands'] as $key => $label): ?>
  <li class="flex h-14 w-[140px] items-center justify-center rounded-full border border-ink-100 bg-white px-5 shadow-card sm:h-16 sm:w-[165px]">
    <img src="/assets/images/brands/<?= e($key) ?>-tv-repair.webp" width="360" height="132" loading="lazy" decoding="async" alt="<?= e($label) ?> TV repair" class="max-h-7 w-auto object-contain sm:max-h-8">
  </li>
  <?php endforeach; ?>
</ul>
