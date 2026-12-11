<?php
/**
 * Final call-to-action: rounded photo banner that overlaps the footer.
 * Vars: $heading (optional, trusted HTML), $text (optional), $bg (section colour above the banner)
 */
$heading = $heading ?? 'Having trouble with your <span class="text-sun">LED TV?</span>';
$text = $text ?? 'Tell us the brand and what the screen is doing. We will explain the likely fault and arrange a technician visit at a time that suits you.';
$bg = $bg ?? '#ffffff';
?>
<section class="relative" style="background:linear-gradient(to bottom, <?= e($bg) ?> 0 55%, #061127 55% 100%)" aria-labelledby="cta-heading">
  <div class="wrap">
    <div class="relative isolate overflow-hidden rounded-xl bg-ink-950 text-white shadow-lift" data-reveal>
      <div class="absolute inset-0 -z-10" data-parallax>
        <?= img('service', ['class' => 'img-cover scale-110', 'alt' => '', 'sizes' => '(min-width:1280px) 1200px, 100vw']) ?>
      </div>
      <div class="absolute inset-0 -z-10 bg-gradient-to-r from-ink-950/95 via-ink-950/80 to-ink-950/20" aria-hidden="true"></div>
      <div class="grid gap-8 px-6 py-14 sm:px-12 sm:py-16 lg:grid-cols-[1.4fr_1fr] lg:items-end lg:px-16 lg:py-20">
        <div>
          <p class="eyebrow"><?= e($B['hours_display']) ?></p>
          <h2 id="cta-heading" class="h-lg mt-4 max-w-xl !text-white"><?= $heading ?></h2>
          <p class="mt-5 max-w-lg text-[1.0625rem] leading-relaxed text-ink-200"><?= e($text) ?></p>
          <div class="mt-8 flex flex-wrap gap-3">
            <a href="<?= e(tel_link()) ?>" class="btn btn-signal !min-h-[52px]"><?= icon('phone') ?>Book your repair</a>
            <a href="<?= e(wa_link()) ?>" target="_blank" rel="noopener" class="btn btn-line-dark !min-h-[52px]"><?= icon('whatsapp') ?>WhatsApp us</a>
          </div>
        </div>
        <a href="<?= e(tel_link()) ?>" class="group hidden items-center gap-4 justify-self-end rounded-full border border-white/15 bg-white/[.06] py-2.5 pl-2.5 pr-6 backdrop-blur lg:flex">
          <span class="grid h-12 w-12 place-items-center rounded-full bg-sun text-ink-950"><?= icon('phone', 'h-5 w-5') ?></span>
          <span><span class="block text-[11px] font-semibold uppercase tracking-[0.14em] text-ink-300">Call us now</span><span class="block font-display text-xl font-bold group-hover:text-sun"><?= e($B['phone_display']) ?></span></span>
        </a>
      </div>
    </div>
  </div>
</section>
