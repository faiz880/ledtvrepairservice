<?php
/** Shared site footer, floating CTAs, lightbox shell and closing markup. */
$year = date('Y');
$footTrust = [['home', 'Doorstep service'], ['layers', 'All major TV brands'], ['receipt', 'Cost approved first'], ['clock', 'Open ' . $B['days_short']]];
if ($fw = claim('warranty')) $footTrust[2] = ['shield', $fw['value'] . ' warranty'];
?>
</main>

<footer class="relative overflow-hidden bg-abyss text-ink-300">
  <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(60%_50%_at_0%_100%,rgba(34,201,131,.10),transparent),radial-gradient(50%_60%_at_100%_0%,rgba(26,115,232,.08),transparent)]" aria-hidden="true"></div>
  <div class="wrap relative">
    <!-- trust strip -->
    <ul class="flex flex-wrap items-center justify-center gap-x-10 gap-y-3 border-b border-white/10 py-6 font-display text-[11.5px] font-semibold uppercase tracking-[0.16em] text-ink-300">
      <?php foreach ($footTrust as [$ic, $label]): ?>
      <li class="inline-flex items-center gap-2"><?= icon($ic, 'h-4 w-4 text-sun') ?><?= e($label) ?></li>
      <?php endforeach; ?>
    </ul>

    <div class="grid gap-10 py-14 sm:grid-cols-2 lg:grid-cols-[1.35fr_0.9fr_1.4fr_1.2fr] lg:gap-12">
      <div>
        <a href="/" class="flex items-center gap-2.5 text-white" aria-label="<?= e($B['name']) ?> home">
          <img src="/assets/images/logo.svg" width="42" height="42" alt="" class="h-[42px] w-[42px]" loading="lazy">
          <span class="leading-none"><span class="block font-display text-lg font-bold"><?= e($B['name']) ?></span><span class="mt-1 block text-[10px] font-semibold uppercase tracking-[0.18em] text-ink-400">TV repair service</span></span>
        </a>
        <p class="mt-5 max-w-sm text-[0.9375rem] leading-relaxed text-ink-400"><strong class="font-semibold text-white">Doorstep LED, LCD &amp; Smart TV repair</strong> for Greater Noida West and nearby societies. Honest diagnosis, and no repair work until you approve the cost.</p>
        <div class="mt-6 flex flex-wrap gap-2.5">
          <a href="<?= e(tel_link()) ?>" class="btn btn-sun !min-h-[42px] !px-5 !text-sm"><?= icon('phone') ?>Call now</a>
          <a href="<?= e(wa_link()) ?>" target="_blank" rel="noopener" class="btn btn-wa !min-h-[42px] !px-5 !text-sm"><?= icon('whatsapp') ?>WhatsApp</a>
        </div>
      </div>

      <div>
        <p class="font-display text-[12px] font-bold uppercase tracking-[0.16em] text-white">Services</p>
        <ul class="mt-5 space-y-2.5 text-[0.9rem]">
          <?php foreach ($SERVICES as $navSlug => $navSvc): ?>
          <li><a href="/services/<?= e($navSlug) ?>" class="transition hover:text-white"><?= e(service_name($navSlug, true)) ?></a></li>
          <?php endforeach; ?>
        </ul>
      </div>

      <div>
        <p class="font-display text-[12px] font-bold uppercase tracking-[0.16em] text-white">Service areas</p>
        <ul class="mt-5 grid grid-cols-2 gap-x-6 gap-y-2.5 text-[0.9rem]">
          <?php foreach ($AREAS as $navSlug => $navArea): ?>
          <li><a href="/led-tv-repair-<?= e($navSlug) ?>" class="transition hover:text-white"><?= e($navArea['name']) ?></a></li>
          <?php endforeach; ?>
        </ul>
        <p class="mt-9 font-display text-[12px] font-bold uppercase tracking-[0.16em] text-white">Quick links</p>
        <ul class="mt-5 grid grid-cols-2 gap-x-6 gap-y-2.5 text-[0.9rem]">
          <li><a href="/" class="hover:text-white">Home</a></li>
          <li><a href="/about" class="hover:text-white">About us</a></li>
          <li><a href="/services" class="hover:text-white">All services</a></li>
          <li><a href="/gallery" class="hover:text-white">Our work</a></li>
          <li><a href="/service-areas" class="hover:text-white">Service areas</a></li>
          <li><a href="/blog" class="hover:text-white">Blog</a></li>
          <li><a href="/contact" class="hover:text-white">Contact</a></li>
        </ul>
      </div>

      <div>
        <p class="font-display text-[12px] font-bold uppercase tracking-[0.16em] text-white">Get in touch</p>
        <address class="mt-5 space-y-4 text-[0.9rem] not-italic">
          <p class="flex gap-3"><?= icon('pin', 'mt-0.5 h-[18px] w-[18px] shrink-0 text-sun') ?><span><?= e(full_address()) ?></span></p>
          <p class="flex gap-3"><?= icon('phone', 'mt-0.5 h-[18px] w-[18px] shrink-0 text-sun') ?><a href="<?= e(tel_link()) ?>" class="font-semibold text-white hover:text-sun"><?= e($B['phone_display']) ?></a></p>
          <p class="flex gap-3"><?= icon('whatsapp', 'mt-0.5 h-[18px] w-[18px] shrink-0 text-sun') ?><a href="<?= e(wa_link()) ?>" target="_blank" rel="noopener" class="hover:text-white">WhatsApp chat</a></p>
          <p class="flex gap-3"><?= icon('mail', 'mt-0.5 h-[18px] w-[18px] shrink-0 text-sun') ?><a href="mailto:<?= e($B['email']) ?>" class="break-all hover:text-white"><?= e($B['email']) ?></a></p>
          <p class="flex gap-3"><?= icon('clock', 'mt-0.5 h-[18px] w-[18px] shrink-0 text-sun') ?><span><?= e($B['hours_display']) ?></span></p>
        </address>
        <?php $social = array_filter($B['social']); if ($social): ?>
        <p class="mt-7 text-[11px] font-semibold uppercase tracking-[0.16em] text-ink-500">Follow us</p>
        <ul class="mt-3 flex gap-2" aria-label="Social media">
          <?php foreach ($social as $net => $socialUrl): ?>
          <li><a href="<?= e($socialUrl) ?>" target="_blank" rel="noopener" class="grid h-9 w-9 place-items-center rounded-full border border-white/15 text-ink-300 transition hover:border-sun hover:text-white" aria-label="<?= e($net === 'twitter' ? 'X (Twitter)' : ucfirst($net)) ?>"><?= icon($net, 'h-4 w-4') ?></a></li>
          <?php endforeach; ?>
        </ul>
        <?php endif; ?>
      </div>
    </div>

    <div class="border-t border-white/10 py-6">
      <p class="text-[12px] leading-relaxed text-ink-500">Brand names and logos shown on this website belong to their respective owners and are used only to indicate the TV brands we repair. <?= e($B['name']) ?> is an independent repair service, not an authorised service centre of these brands.</p>
      <div class="mt-4 flex flex-col gap-3 text-[12.5px] text-ink-500 sm:flex-row sm:items-center sm:justify-between">
        <p>&copy; <?= e($year) ?> <?= e($B['legal_name']) ?>. All rights reserved.</p>
        <p class="flex gap-6"><a href="/privacy-policy" class="hover:text-white">Privacy Policy</a><a href="/terms" class="hover:text-white">Terms &amp; Conditions</a><a href="/sitemap.xml" class="hover:text-white">Sitemap</a></p>
      </div>
    </div>
  </div>
  <div class="h-[72px] lg:hidden" aria-hidden="true"></div>
</footer>
<!-- Floating WhatsApp (tablet/desktop) -->
<a href="<?= e(wa_link()) ?>" target="_blank" rel="noopener" class="fab-wa fixed bottom-6 right-6 z-40 hidden h-14 w-14 place-items-center rounded-full bg-[#1FAF5A] text-white transition hover:scale-105 lg:grid" aria-label="Chat with us on WhatsApp">
  <?= icon('whatsapp', 'relative h-7 w-7') ?>
</a>

<!-- Sticky call bar (mobile/tablet) -->
<div class="callbar fixed inset-x-0 bottom-0 z-40 border-t border-ink-100 bg-white/95 px-3 pt-2.5 shadow-[0_-8px_24px_-12px_rgba(7,22,49,.25)] backdrop-blur lg:hidden" data-callbar>
  <div class="mx-auto grid max-w-lg grid-cols-[1fr_1fr] gap-2.5">
    <a href="<?= e(tel_link()) ?>" class="btn btn-signal !min-h-[50px]"><?= icon('phone') ?>Call now</a>
    <a href="<?= e(wa_link()) ?>" target="_blank" rel="noopener" class="btn btn-wa !min-h-[50px]"><?= icon('whatsapp') ?>WhatsApp</a>
  </div>
</div>

<!-- Lightbox shell (populated by main.js) -->
<div class="lb" role="dialog" aria-modal="true" aria-label="Image viewer" data-lightbox hidden>
  <div class="flex items-center justify-between px-4 py-3 sm:px-6">
    <p class="font-display text-xs text-ink-400" data-lb-count></p>
    <button type="button" class="grid h-11 w-11 place-items-center rounded-full border border-white/15 hover:bg-white/10" aria-label="Close image viewer" data-lb-close><?= icon('close') ?></button>
  </div>
  <div class="lb-stage relative">
    <img src="data:image/gif;base64,R0lGODlhAQABAAAAACw=" alt="" data-lb-img>
    <button type="button" class="absolute left-2 top-1/2 grid h-12 w-12 -translate-y-1/2 place-items-center rounded-full bg-white/10 hover:bg-white/20 sm:left-6" aria-label="Previous image" data-lb-prev><?= icon('chevron-left') ?></button>
    <button type="button" class="absolute right-2 top-1/2 grid h-12 w-12 -translate-y-1/2 place-items-center rounded-full bg-white/10 hover:bg-white/20 sm:right-6" aria-label="Next image" data-lb-next><?= icon('chevron-right') ?></button>
  </div>
  <p class="px-6 pb-6 pt-4 text-center text-sm text-ink-300" data-lb-cap></p>
</div>
</body>
</html>
