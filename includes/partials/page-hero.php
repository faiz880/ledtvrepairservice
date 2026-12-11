<?php
/**
 * Inner page hero (light, matches the homepage hero).
 * Vars: $title (H1, trusted HTML; wrap a phrase in <span class="hl"> to highlight),
 *       $intro, $crumbs [[name, path|null]], $eyebrow, $image (key, optional), $actions (bool),
 *       $image_html (ready <img> markup, e.g. a blog featured image; used instead of $image), $badge (bool)
 */
$actions = $actions ?? true;
?>
<section class="hero-dark relative isolate overflow-hidden pb-16 pt-[112px] lg:pb-24 lg:pt-[140px]">
  <?php partial('hero-trails'); ?>
  <div class="wrap relative grid items-center gap-10 <?= (!empty($image) || !empty($image_html)) ? 'lg:grid-cols-[1.25fr_1fr] lg:gap-14' : '' ?>">
    <div>
      <nav aria-label="Breadcrumb" class="rise">
        <ol class="flex flex-wrap items-center gap-1.5 font-display text-[13px] font-medium text-ink-300">
          <?php foreach ($crumbs as $i => [$name, $path]): ?>
            <?php if ($i): ?><li aria-hidden="true"><?= icon('chevron-right', 'h-3.5 w-3.5 text-ink-500') ?></li><?php endif; ?>
            <li><?php if ($path !== null): ?><a href="<?= e($path) ?>" class="hover:text-sun"><?= e($name) ?></a><?php else: ?><span aria-current="page" class="font-semibold text-white"><?= e($name) ?></span><?php endif; ?></li>
          <?php endforeach; ?>
        </ol>
      </nav>
      <?php if (!empty($eyebrow)): ?><p class="rise mt-6 inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/[.06] px-3.5 py-1.5 text-[11.5px] font-semibold uppercase tracking-[0.16em] text-ink-200" style="--d:.04s"><span class="h-1.5 w-1.5 rounded-full bg-sun"></span><?= e($eyebrow) ?></p><?php endif; ?>
      <h1 class="h-xl rise mt-5 max-w-3xl text-balance" style="--d:.08s"><?= $title ?></h1>
      <?php if (!empty($intro)): ?><p class="rise mt-6 max-w-2xl text-[1.0625rem] leading-relaxed text-ink-300 sm:text-lg" style="--d:.14s"><?= e($intro) ?></p><?php endif; ?>
      <?php if ($actions): ?>
      <div class="rise mt-8 flex flex-wrap items-center gap-3" style="--d:.2s">
        <a href="<?= e(tel_link()) ?>" class="btn btn-signal"><?= icon('phone') ?>Call <?= e($B['phone_display']) ?></a>
        <a href="<?= e(wa_link()) ?>" target="_blank" rel="noopener" class="btn btn-line-dark"><?= icon('whatsapp', 'h-[18px] w-[18px] text-[#1FAF5A]') ?>WhatsApp enquiry</a>
      </div>
      <p class="rise mt-5 inline-flex items-center gap-2 text-sm text-ink-300" style="--d:.24s"><span class="led led-off" data-open-led aria-hidden="true"></span><span data-open-text data-open="Open now · " data-closed="Closed now · "></span><?= e($B['hours_display']) ?></p>
      <?php endif; ?>
    </div>
    <?php if (!empty($image) || !empty($image_html)): ?>
    <div class="wipe relative hidden lg:block" style="--d:.2s">
      <div class="overflow-hidden rounded-xl shadow-lift ring-1 ring-white/15">
        <?= !empty($image_html) ? $image_html : img($image, ['class' => 'aspect-[4/3.2] img-cover', 'eager' => true, 'priority' => true, 'sizes' => '(min-width: 1024px) 480px, 100vw']) ?>
      </div>
      <?php if ($badge ?? true): ?>
      <div class="absolute -bottom-5 -left-6 flex items-center gap-3 rounded-full bg-white py-2 pl-2 pr-5 shadow-lift ring-1 ring-ink-100">
        <span class="grid h-10 w-10 place-items-center rounded-full bg-signal text-white"><?= icon('home', 'h-5 w-5') ?></span>
        <span class="leading-tight"><span class="block font-display text-sm font-bold text-ink-950">Repaired at home</span><span class="block text-[12px] text-ink-500">Cost approved first</span></span>
      </div>
      <?php endif; ?>
    </div>
    <?php endif; ?>
  </div>
</section>
