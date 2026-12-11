<?php
require_once __DIR__ . '/includes/bootstrap.php';
http_response_code(404);

$meta = page_meta('404');
$nav = '';
include INC . '/header.php';
?>
<section class="hero-dark relative isolate flex min-h-[86vh] items-center overflow-hidden pb-16 pt-[112px] md:pt-[140px]">
  <?php partial('hero-trails'); ?>
  <div class="wrap relative grid items-center gap-14 lg:grid-cols-[1.1fr_1fr]">
    <div>
      <p class="eyebrow rise">Error 404 · No signal</p>
      <h1 class="h-xl rise mt-4" style="--d:.08s">This page has <span class="hl">lost its signal</span></h1>
      <p class="rise mt-6 max-w-xl text-[1.0625rem] leading-relaxed text-ink-300" style="--d:.16s">The page you were looking for does not exist or has moved. Our repair services, contact details and everything else are still just a click away.</p>
      <div class="rise mt-8 flex flex-wrap gap-3" style="--d:.24s">
        <a href="/" class="btn btn-signal"><?= icon('home') ?>Back to home</a>
        <a href="/services" class="btn btn-line-dark">View services <?= icon('arrow', 'arrow') ?></a>
      </div>
      <ul class="rise mt-10 flex flex-wrap gap-2.5" style="--d:.32s">
        <?php foreach (['/services/led-tv-repair' => 'LED TV repair', '/services/tv-backlight-repair' => 'Backlight repair', '/service-areas' => 'Service areas', '/contact' => 'Contact'] as $u => $l): ?>
        <li><a class="inline-flex rounded-full border border-white/15 bg-white/[.06] px-4 py-2 font-display text-sm font-semibold text-ink-100 hover:border-sun hover:text-sun" href="<?= $u ?>"><?= $l ?></a></li>
        <?php endforeach; ?>
      </ul>
    </div>
    <div class="rise relative mx-auto w-full max-w-md" style="--d:.2s" aria-hidden="true">
      <div class="rounded-xl bg-[#030a1a] p-2.5 shadow-lift ring-1 ring-white/10">
        <div class="scan relative grid aspect-[16/10] place-items-center overflow-hidden rounded-md bg-[repeating-linear-gradient(90deg,#f5f5f5_0_14.28%,#f2d23a_14.28%_28.56%,#35c9d6_28.56%_42.84%,#2fc35a_42.84%_57.12%,#d43fd0_57.12%_71.4%,#d9372e_71.4%_85.68%,#2443c9_85.68%_100%)]">
          <span class="rounded-full bg-ink-950/90 px-5 py-2 font-display text-sm font-bold tracking-[0.2em] text-white">NO SIGNAL</span>
        </div>
      </div>
      <div class="mx-auto h-6 w-24 bg-[#030a1a]"></div>
      <div class="mx-auto h-2 w-44 rounded-full bg-ink-700"></div>
    </div>
  </div>
</section>
<?php include INC . '/footer.php'; ?>
