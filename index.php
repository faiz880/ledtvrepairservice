<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_once INC . '/enquiry.php';

$FAQS = require ROOT . '/config/faqs.php';
$meta = page_meta('home');
$nav = 'home';
$preload = 'bench';
$schema = [
    business_schema(),
    ['@type' => 'WebSite', '@id' => site_url('/#website'), 'url' => site_url('/'), 'name' => $B['name'], 'inLanguage' => $B['language'], 'publisher' => ['@id' => site_url('/#business')]],
    faq_schema($FAQS),
];
$years = claim('experience_years');
$rating = claim('rating');
$reviews = (!empty($B['testimonials']['show']) && !empty($B['testimonials']['items'])) ? $B['testimonials']['items'] : [];

include INC . '/header.php';
?>

<!-- ================= HERO ================= -->
<section class="hero-dark relative isolate overflow-hidden pb-16 pt-[112px] lg:pb-24 lg:pt-[140px]" aria-labelledby="hero-title">
  <?php partial('hero-trails'); ?>
  <div class="wrap relative grid items-center gap-12 lg:grid-cols-[1.15fr_1fr] lg:gap-10">
    <div>
      <p class="rise inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/[.06] px-3.5 py-1.5 text-[11.5px] font-semibold uppercase tracking-[0.16em] text-ink-200"><span class="h-1.5 w-1.5 rounded-full bg-sun"></span>Doorstep TV repair · Greater Noida West</p>
      <h1 id="hero-title" class="h-xl rise mt-5" style="--d:.06s">
        LED TV repair <span class="hl">at your doorstep</span>
      </h1>
      <p class="rise mt-6 max-w-xl text-[1.0625rem] leading-relaxed text-ink-300" style="--d:.12s">
        No picture, lines on the screen, no power or a smart TV stuck on its logo? We diagnose <strong class="font-semibold text-white">LED, LCD and Smart TV</strong> faults at your home and start the repair only after you approve the cost.
      </p>

      <!-- quick booking bar -->
      <form action="/contact#enquiry" method="get" class="rise relative z-10 mt-9 grid gap-2 rounded-xl bg-white p-2.5 shadow-lift ring-1 ring-ink-100 sm:grid-cols-[1fr_1fr_auto] sm:rounded-full lg:max-w-[640px] lg:grid-cols-[1fr_1fr_1fr_auto]" style="--d:.18s" aria-label="Quick repair booking">
        <label class="flex items-center gap-3 rounded-full px-4 py-2 transition hover:bg-paper">
          <?= icon('tv', 'h-5 w-5 shrink-0 text-signal') ?>
          <span class="min-w-0 flex-1">
            <span class="block font-display text-[12.5px] font-semibold text-ink-950">TV brand</span>
            <select name="brand" class="w-full cursor-pointer appearance-none truncate bg-transparent text-[13px] text-ink-500 outline-none">
              <option value="">Any brand</option>
              <?php foreach (enquiry_brands() as $br): ?><option><?= e($br) ?></option><?php endforeach; ?>
            </select>
          </span>
        </label>
        <label class="flex items-center gap-3 rounded-full px-4 py-2 transition hover:bg-paper sm:border-l sm:border-ink-100">
          <?= icon('search', 'h-5 w-5 shrink-0 text-signal') ?>
          <span class="min-w-0 flex-1">
            <span class="block font-display text-[12.5px] font-semibold text-ink-950">Problem</span>
            <select name="problem" class="w-full cursor-pointer appearance-none truncate bg-transparent text-[13px] text-ink-500 outline-none">
              <option value="">Not sure</option>
              <?php foreach (ENQUIRY_PROBLEMS as $p): ?><option><?= e($p) ?></option><?php endforeach; ?>
            </select>
          </span>
        </label>
        <label class="hidden items-center gap-3 rounded-full px-4 py-2 transition hover:bg-paper lg:flex lg:border-l lg:border-ink-100">
          <?= icon('pin', 'h-5 w-5 shrink-0 text-signal') ?>
          <span class="min-w-0 flex-1">
            <span class="block font-display text-[12.5px] font-semibold text-ink-950">Your area</span>
            <select name="area" class="w-full cursor-pointer appearance-none truncate bg-transparent text-[13px] text-ink-500 outline-none">
              <option value="">Select area</option>
              <?php foreach ($AREAS as $a): ?><option><?= e($a['name']) ?></option><?php endforeach; ?>
            </select>
          </span>
        </label>
        <button type="submit" class="btn btn-sun !min-h-[52px] w-full sm:w-auto">Book repair <?= icon('arrow', 'arrow') ?></button>
      </form>

      <div class="rise mt-7 flex flex-wrap items-center gap-x-6 gap-y-3 text-sm text-ink-300" style="--d:.24s">
        <a href="<?= e(tel_link()) ?>" class="inline-flex items-center gap-2 font-semibold text-white hover:text-sun"><?= icon('phone', 'h-4 w-4 text-sun') ?><?= e($B['phone_display']) ?></a>
        <a href="<?= e(wa_link()) ?>" target="_blank" rel="noopener" class="inline-flex items-center gap-2 font-semibold text-white hover:text-[#5BE08F]"><?= icon('whatsapp', 'h-4 w-4 text-[#1FAF5A]') ?>WhatsApp enquiry</a>
        <span class="inline-flex items-center gap-2"><span class="led led-off" data-open-led aria-hidden="true"></span><span data-open-text data-open="Open now · " data-closed="Closed now · "></span><?= e($B['hours_display']) ?></span>
      </div>
    </div>

    <!-- capsule images -->
    <div class="relative mx-auto grid w-full max-w-[500px] grid-cols-2 gap-4 sm:gap-5" data-hero-art>
      <div class="wipe capsule overflow-hidden shadow-lift ring-4 ring-white/10" style="--d:.15s" data-float="-10">
        <?= img('bench', ['class' => 'aspect-[9/15] img-cover object-[40%_50%]', 'eager' => true, 'priority' => true, 'sizes' => '(min-width:1024px) 240px, 46vw']) ?>
      </div>
      <div class="wipe relative mt-16 sm:mt-24" style="--d:.3s" data-float="10">
        <span class="absolute -top-5 left-1/2 z-10 grid h-14 w-14 -translate-x-1/2 place-items-center rounded-full bg-sun text-ink-950 shadow-sun ring-4 ring-ink-950" aria-hidden="true"><?= icon('tool', 'h-6 w-6') ?></span>
        <div class="capsule overflow-hidden shadow-lift ring-4 ring-white/10">
          <?= img('boardtech', ['class' => 'aspect-[9/15] img-cover object-[30%_50%]', 'eager' => true, 'sizes' => '(min-width:1024px) 240px, 46vw']) ?>
        </div>
      </div>
      <div class="rise absolute -left-2 bottom-8 flex items-center gap-3 rounded-full bg-white py-2 pl-2 pr-5 shadow-lift ring-1 ring-ink-100 sm:-left-8" style="--d:.5s">
        <span class="grid h-10 w-10 place-items-center rounded-full bg-signal text-white"><?= icon('home', 'h-5 w-5') ?></span>
        <span class="leading-tight"><span class="block font-display text-sm font-bold text-ink-950">Repaired at home</span><span class="block text-[12px] text-ink-500">No need to carry your TV</span></span>
      </div>
    </div>
  </div>
</section>

<!-- ================= ABOUT US ================= -->
<section class="bg-white py-20 lg:py-28" aria-labelledby="about-title">
  <div class="wrap grid items-center gap-14 lg:grid-cols-2 lg:gap-20">
    <div class="relative pb-16 pr-10 sm:pb-20 sm:pr-16" data-reveal>
      <div class="overflow-hidden rounded-xl">
        <?= img('workbench', ['class' => 'aspect-[4/3] img-cover', 'sizes' => '(min-width:1024px) 520px, 90vw']) ?>
      </div>
      <div class="absolute bottom-0 right-0 w-[48%] overflow-hidden rounded-xl shadow-lift ring-[6px] ring-white">
        <?= img('psu', ['class' => 'aspect-[4/3] img-cover', 'sizes' => '260px']) ?>
      </div>
      <div class="absolute left-4 top-4 flex items-center gap-2.5 rounded-full bg-white py-1.5 pl-1.5 pr-4 shadow-card">
        <?php if ($years): ?>
        <span class="grid h-9 w-9 place-items-center rounded-full bg-signal font-display text-sm font-bold text-white"><?= e($years['value']) ?></span>
        <span class="text-[11px] font-semibold uppercase leading-tight tracking-[0.1em] text-ink-700">Years of<br>experience</span>
        <?php else: ?>
        <span class="grid h-9 w-9 place-items-center rounded-full bg-signal text-white"><?= icon('pin', 'h-[18px] w-[18px]') ?></span>
        <span class="text-[11px] font-semibold uppercase leading-tight tracking-[0.1em] text-ink-700">Shop in<br>Gaur City Plaza</span>
        <?php endif; ?>
      </div>
    </div>

    <div data-reveal>
      <p class="eyebrow">About <?= e($B['name']) ?></p>
      <h2 id="about-title" class="h-lg mt-4 text-balance">Your local TV repair partner in Greater Noida West</h2>
      <p class="mt-5 text-[1.0625rem] leading-relaxed text-ink-500">What started as a small repair counter in Gaur City Plaza has grown into a doorstep TV repair service for Greater Noida West and the surrounding societies. Our technicians explain the fault in plain language before quoting a price, and repair at <strong class="font-semibold text-ink-900">component level</strong> where it makes sense.</p>
      <ul class="mt-7 grid gap-x-6 gap-y-3.5 sm:grid-cols-2">
        <?php foreach (['led-tv-repair', 'smart-tv-repair', 'tv-backlight-repair', 'tv-motherboard-repair', 'tv-screen-repair', 'tv-wall-mounting'] as $sl): ?>
        <li><a href="/services/<?= e($sl) ?>" class="flex items-center gap-3 font-display text-[0.95rem] font-semibold text-ink-900 hover:text-signal-600"><span class="grid h-5 w-5 shrink-0 place-items-center rounded-full bg-signal text-white"><?= icon('check', 'h-3 w-3') ?></span><?= e(service_name($sl, true)) ?></a></li>
        <?php endforeach; ?>
      </ul>
      <p class="mt-7 flex items-center gap-2.5 border-y border-ink-100 py-4 text-sm text-ink-500"><span class="grid h-5 w-5 shrink-0 place-items-center rounded-full bg-phosphor text-white"><?= icon('check', 'h-3 w-3') ?></span><span><strong class="font-semibold text-[#15A06A]">No surprises:</strong> you approve the cost before any repair starts.</span></p>
      <div class="mt-7 flex flex-wrap items-center gap-6">
        <a href="/about" class="btn btn-signal">More about us <?= icon('arrow', 'arrow') ?></a>
        <a href="<?= e(tel_link()) ?>" class="flex items-center gap-3">
          <span class="grid h-11 w-11 place-items-center rounded-full bg-signal-50 text-signal"><?= icon('phone', 'h-5 w-5') ?></span>
          <span class="leading-tight"><span class="block text-[10.5px] font-semibold uppercase tracking-[0.14em] text-ink-400">Call now · <?= e($B['days_short']) ?></span><span class="block font-display text-lg font-bold text-ink-950"><?= e($B['phone_display']) ?></span></span>
        </a>
      </div>
    </div>
  </div>
</section>

<!-- ================= COMMON TV PROBLEMS ================= -->
<section class="relative isolate overflow-hidden bg-ink-950 py-20 text-white lg:py-24" aria-labelledby="problems-title">
  <div class="absolute inset-0 -z-10 opacity-[.18]" aria-hidden="true"><?= img('motherboard', ['class' => 'img-cover', 'alt' => '', 'sizes' => '100vw']) ?></div>
  <div class="absolute inset-0 -z-10 bg-gradient-to-r from-ink-950 via-ink-950/90 to-ink-950/60" aria-hidden="true"></div>
  <div class="wrap grid items-center gap-12 lg:grid-cols-[1fr_1.15fr] lg:gap-16">
    <div data-reveal>
      <span class="chip chip-dark">Faults we fix every day</span>
      <h2 id="problems-title" class="h-lg mt-5 !text-white">Common LED TV problems</h2>
      <p class="mt-4 max-w-md leading-relaxed text-ink-300">Most TV faults have a likely cause. Find the symptom that matches yours to see what usually goes wrong and how we fix it.</p>
      <div class="mt-8 grid max-w-md grid-cols-2 gap-3">
        <div class="rounded-md border border-white/10 bg-white/[.05] p-4"><p class="text-[11px] text-ink-400">TV brands we repair</p><p class="mt-1 font-display text-2xl font-bold"><?= count($B['brands']) ?>+</p></div>
        <div class="rounded-md border border-white/10 bg-white/[.05] p-4"><p class="text-[11px] text-ink-400">Repair cost</p><p class="mt-1 font-display text-2xl font-bold">Approved first</p></div>
      </div>
      <div class="mt-8 flex flex-wrap gap-3">
        <a href="/services" class="btn btn-sun">All repair services <?= icon('arrow', 'arrow') ?></a>
        <a href="<?= e(wa_link('Hi, my TV has this problem: ')) ?>" target="_blank" rel="noopener" class="btn btn-line-dark"><?= icon('whatsapp') ?>Describe your problem</a>
      </div>
    </div>

    <ul class="space-y-3.5" data-stagger>
      <?php
      $problems = [
          ['Sound but no picture', 'Most common', 'strips', 'LED backlight strips or backlight driver', 'tv-backlight-repair', 'Backlight repair'],
          ['Lines or patches on the screen', 'Display', 'backpanel', 'Loose ribbon cable, T-con board or panel', 'tv-screen-repair', 'Screen repair'],
          ['TV not turning on / blinking light', 'Power', 'psu', 'Power supply board or main board fault', 'tv-motherboard-repair', 'Board repair'],
          ['Stuck on logo or Wi-Fi not working', 'Smart TV', 'smarttv', 'Software, memory chip or Wi-Fi module', 'smart-tv-repair', 'Smart TV repair'],
      ];
      foreach ($problems as [$t, $tag, $im, $cause, $sl, $fix]): ?>
      <li>
        <a href="/services/<?= e($sl) ?>" class="group grid grid-cols-[104px_1fr] gap-4 rounded-lg bg-white p-2.5 text-ink-950 shadow-lift transition hover:-translate-y-0.5 sm:grid-cols-[150px_1fr]">
          <span class="relative min-h-[104px] overflow-hidden rounded-md">
            <?= img($im, ['class' => 'absolute inset-0 img-cover transition duration-500 group-hover:scale-105', 'sizes' => '150px']) ?>
            <span class="absolute left-1.5 top-1.5 rounded bg-sun px-1.5 py-0.5 text-[9.5px] font-bold uppercase tracking-wide text-ink-950"><?= e($tag) ?></span>
          </span>
          <span class="flex min-w-0 flex-col py-1.5 pr-2">
            <span class="flex items-start justify-between gap-3"><span class="font-display text-[1rem] font-bold leading-snug sm:text-[1.0625rem]"><?= e($t) ?></span><?= icon('arrow', 'mt-1 h-4 w-4 shrink-0 text-ink-400 transition group-hover:translate-x-1 group-hover:text-signal') ?></span>
            <span class="mt-1 text-[12.5px] leading-snug text-ink-500">Likely cause: <?= e($cause) ?></span>
            <span class="mt-auto flex items-center justify-between gap-3 pt-3 text-[12px]"><span class="text-ink-400">Fix</span><span class="font-display text-[0.95rem] font-bold text-signal-600"><?= e($fix) ?></span></span>
          </span>
        </a>
      </li>
      <?php endforeach; ?>
      <li class="pt-1 text-right"><a href="/services" class="inline-flex items-center gap-1.5 text-sm font-semibold text-ink-200 hover:text-white">See all services <?= icon('chevron-right', 'h-4 w-4') ?></a></li>
    </ul>
  </div>
</section>


<!-- ================= SERVICES ================= -->
<section class="bg-white py-20 lg:py-28" aria-labelledby="services-title">
  <div class="wrap">
    <div class="flex flex-col gap-5 md:flex-row md:items-end md:justify-between" data-reveal>
      <div>
        <span class="chip">What we do</span>
        <h2 id="services-title" class="h-lg mt-4">Our TV repair services</h2>
        <p class="mt-3 max-w-xl text-ink-500">LED, LCD and Smart TV repairs at your home, plus installation and wall mounting.</p>
      </div>
      <a href="/services" class="inline-flex shrink-0 items-center gap-1.5 font-display font-semibold text-ink-950 hover:text-signal-600">All TV services <?= icon('arrow', 'h-4 w-4') ?></a>
    </div>
    <div class="mt-10"><?php partial('services-list'); ?></div>
  </div>
</section>



<!-- ================= TRUST INDICATORS ================= -->
<section class="bg-ink-900 py-20 text-white lg:py-24" aria-labelledby="trust-title">
  <div class="wrap">
    <div class="grid gap-6 lg:grid-cols-2 lg:items-end" data-reveal>
      <div>
        <p class="eyebrow">Why customers choose us</p>
        <h2 id="trust-title" class="h-lg mt-4 max-w-lg !text-white">Your trusted TV repair partner nearby</h2>
      </div>
      <p class="max-w-md leading-relaxed text-ink-300 lg:justify-self-end">A local shop in Gaur City Plaza with technicians who come to you, explain the fault honestly and fix it properly.</p>
    </div>

    <div class="mt-12 grid gap-5 lg:grid-cols-[1fr_1.35fr]" data-stagger>
      <div class="relative isolate flex min-h-[380px] flex-col justify-end overflow-hidden rounded-xl p-7 lg:row-span-2">
        <?= img('bench', ['class' => 'absolute inset-0 -z-10 img-cover', 'sizes' => '(min-width:1024px) 500px, 100vw']) ?>
        <span class="absolute inset-0 -z-10 bg-gradient-to-t from-ink-950 via-ink-950/50 to-transparent" aria-hidden="true"></span>
        <span class="w-fit rounded bg-signal px-2.5 py-1 text-[10.5px] font-bold uppercase tracking-[0.12em]">Doorstep service</span>
        <h3 class="mt-3 font-display text-2xl font-bold !text-white">Careful, honest &amp; local</h3>
        <p class="mt-2 max-w-sm text-sm leading-relaxed text-ink-200">Component-level repairs, plain-language advice, and no work until you agree to the cost.</p>
      </div>

      <div class="rounded-xl border border-white/10 bg-ink-800 p-7">
        <h3 class="font-display text-lg font-bold !text-white">Our service at a glance</h3>
        <p class="mt-2 text-sm leading-relaxed text-ink-300">What we offer across Greater Noida West, at a glance.</p>
        <dl class="mt-6 grid grid-cols-2 gap-6 border-t border-white/10 pt-6 sm:grid-cols-4">
          <?php foreach ([[count($SERVICES), 'Repair services'], [count($AREAS), 'Areas covered'], [count($B['brands']) . '+', 'TV brands repaired'], ($years ? [$years['value'], 'Years experience'] : ['6', 'Days a week'])] as [$num, $lab]): ?>
          <div><dt class="sr-only"><?= e($lab) ?></dt><dd><span class="block font-display text-[2.1rem] font-bold leading-none"><?= e((string) $num) ?></span><span class="mt-2 block text-[12px] text-ink-400"><?= e($lab) ?></span></dd></div>
          <?php endforeach; ?>
        </dl>
      </div>

      <div class="grid gap-5 sm:grid-cols-2">
        <div class="rounded-xl border border-white/10 bg-ink-800 p-7">
          <?php if ($rating): ?>
          <p class="font-display text-5xl font-bold"><?= e($rating['value']) ?></p>
          <p class="mt-2 font-display font-semibold">Rated by our customers</p>
          <p class="mt-2 text-sm text-ink-400">From <?= e($rating['count']) ?> reviews.</p>
          <?php else: ?>
          <span class="grid h-12 w-12 place-items-center rounded-full bg-sun text-ink-950"><?= icon('receipt', 'h-6 w-6') ?></span>
          <p class="mt-5 font-display text-xl font-bold">Cost approved first</p>
          <p class="mt-2 text-sm leading-relaxed text-ink-400">We explain the fault and the price. Work begins only after you say yes.</p>
          <?php endif; ?>
        </div>
        <div class="rounded-xl bg-signal p-7 text-white">
          <p class="font-display text-xl font-bold">Open <?= e($B['days_short']) ?></p>
          <p class="mt-2 text-sm leading-relaxed text-white/85"><?= e($B['hours_display']) ?>. Visits at a time that suits you.</p>
          <a href="<?= e(tel_link()) ?>" class="mt-5 flex items-center gap-3">
            <span class="grid h-10 w-10 place-items-center rounded-full bg-white/20"><?= icon('phone', 'h-[18px] w-[18px]') ?></span>
            <span class="leading-tight"><span class="block text-[10px] font-semibold uppercase tracking-[0.14em] text-white/75">Call now</span><span class="block font-display font-bold"><?= e($B['phone_display']) ?></span></span>
          </a>
          <a href="/contact" class="btn btn-dark mt-5 !min-h-[44px] !text-sm">Book your repair <?= icon('arrow', 'arrow') ?></a>
        </div>
      </div>
    </div>
  </div>
</section>


<!-- ================= DOORSTEP REPAIR ================= -->
<section class="bg-paper py-20 lg:py-28" aria-labelledby="doorstep-title">
  <div class="wrap grid gap-12 lg:grid-cols-[0.8fr_2fr] lg:items-center lg:gap-14">
    <div data-reveal>
      <span class="chip">At your home</span>
      <h2 id="doorstep-title" class="h-lg mt-5 border-l-4 border-sun pl-5">Doorstep repair, step by step</h2>
      <p class="mt-5 leading-relaxed text-ink-500">Big, thin TVs crack easily in a car. Our technician comes to you with testing tools and common parts, and most faults are handled without the TV leaving your home.</p>
      <a href="/contact" class="mt-7 inline-flex items-center gap-3 font-display font-semibold text-ink-950 hover:text-signal-600">Book a home visit <span class="grid h-9 w-9 place-items-center rounded-full bg-white shadow-card"><?= icon('arrow', 'h-4 w-4') ?></span></a>
    </div>
    <?php partial('steps'); ?>
  </div>
</section>

<!-- ================= TV BRANDS ================= -->
<section class="overflow-hidden bg-white py-20 lg:py-24" aria-labelledby="brands-title">
  <div class="wrap text-center" data-reveal>
    <span class="chip">Brands we repair</span>
    <h2 id="brands-title" class="h-lg mx-auto mt-5 max-w-2xl">Repairs for <span class="hl">every major</span> TV brand</h2>
    <p class="mx-auto mt-4 max-w-xl text-ink-500">From budget LED sets to large smart TVs, our technicians repair all the popular brands sold in India.</p>
  </div>
  <div class="mt-12 space-y-4">
    <div class="marquee overflow-hidden py-2">
      <ul class="marquee-track flex w-max gap-4 px-2">
        <?php for ($r = 0; $r < 2; $r++): foreach ($B['brands'] as $key => $label): ?>
        <li class="flex h-16 w-[170px] items-center justify-center rounded-full border border-ink-100 bg-white px-6 shadow-card" <?= $r ? 'aria-hidden="true"' : '' ?>>
          <img src="/assets/images/brands/<?= e($key) ?>-tv-repair.webp" width="360" height="132" loading="lazy" decoding="async" alt="<?= $r ? '' : e($label) . ' TV repair' ?>" class="max-h-8 w-auto object-contain">
        </li>
        <?php endforeach; endfor; ?>
      </ul>
    </div>
    <div class="marquee overflow-hidden py-2" aria-hidden="true">
      <ul class="marquee-track marquee-rev flex w-max gap-4 px-2">
        <?php
        $chips = [['bulb', 'Backlight faults'], ['screen', 'Screen lines'], ['chip', 'Board repair'], ['wifi', 'Smart TV issues'], ['tool', 'Installation'], ['mount', 'Wall mounting'], ['tv', 'No picture'], ['monitor', 'LCD repair']];
        $tones = ['bg-ink-950 text-white', 'bg-sun text-ink-950', 'bg-signal text-white', 'bg-signal-50 text-signal'];
        for ($r = 0; $r < 2; $r++): foreach ($chips as $ci => [$ic, $label]): ?>
        <li class="flex items-center gap-3 rounded-full border border-ink-100 bg-white py-2 pl-2 pr-6 shadow-card">
          <span class="grid h-10 w-10 place-items-center rounded-full <?= $tones[$ci % 4] ?>"><?= icon($ic, 'h-[18px] w-[18px]') ?></span>
          <span class="whitespace-nowrap font-display font-semibold text-ink-900"><?= e($label) ?></span>
        </li>
        <?php endforeach; endfor; ?>
      </ul>
    </div>
  </div>
</section>

<!-- ================= REVIEWS ================= -->
<section class="border-t border-ink-100 bg-white py-20 lg:py-24" aria-labelledby="reviews-title">
  <div class="wrap grid gap-12 lg:grid-cols-[0.85fr_2fr] lg:gap-16">
    <div class="lg:sticky lg:top-28 lg:self-start" data-reveal>
      <p class="eyebrow">Customer reviews</p>
      <h2 id="reviews-title" class="h-lg mt-4">Hear it from our customers</h2>
      <p class="mt-4 leading-relaxed text-ink-500">We would rather you hear about our work from the people we have helped.</p>
      <?php if ($rating): ?>
      <div class="mt-7 flex items-center gap-4 border-t border-ink-100 pt-6">
        <span class="font-display text-4xl font-bold text-ink-950"><?= e($rating['value']) ?></span>
        <span class="text-[12.5px] leading-snug text-ink-500">Average rating from <?= e($rating['count']) ?> customer reviews</span>
      </div>
      <?php endif; ?>
    </div>

    <?php if ($reviews): ?>
    <ul class="grid gap-x-12 sm:grid-cols-2" data-stagger>
      <?php foreach ($reviews as $rv):
        $initials = implode('', array_map(fn($w) => mb_substr($w, 0, 1), array_slice(explode(' ', $rv['name']), 0, 2))); ?>
      <li class="border-b border-ink-100 py-7">
        <?php if (!empty($rv['title'])): ?><p class="font-display font-bold text-ink-950"><?= e($rv['title']) ?></p><?php endif; ?>
        <blockquote class="mt-2 text-[0.9375rem] leading-relaxed text-ink-600">“<?= e($rv['quote']) ?>”</blockquote>
        <p class="mt-5 flex items-center gap-3">
          <span class="grid h-10 w-10 place-items-center rounded-full bg-ink-950 font-display text-xs font-bold text-white"><?= e(mb_strtoupper($initials)) ?></span>
          <span class="leading-tight"><span class="block font-display text-sm font-bold text-ink-950"><?= e($rv['name']) ?></span><?php if (!empty($rv['area'])): ?><span class="block text-[12px] text-ink-500"><?= e($rv['area']) ?></span><?php endif; ?></span>
        </p>
      </li>
      <?php endforeach; ?>
    </ul>
    <?php else: ?>
    <div class="grid gap-5 sm:grid-cols-2" data-stagger>
      <a href="<?= e($B['map_link']) ?>" target="_blank" rel="noopener" class="group flex flex-col rounded-xl border border-ink-100 bg-paper p-8 transition hover:border-ink-950">
        <span class="grid h-12 w-12 place-items-center rounded-full bg-white text-signal shadow-card"><?= icon('pin', 'h-6 w-6') ?></span>
        <h3 class="mt-6 font-display text-xl font-bold">Read our reviews on Google</h3>
        <p class="mt-2 text-[0.9375rem] leading-relaxed text-ink-500">See what customers say about <?= e($B['name']) ?> on our Google Maps listing.</p>
        <span class="mt-auto inline-flex items-center gap-2 pt-6 font-display font-semibold text-ink-950 group-hover:text-signal-600">Open Google Maps <?= icon('arrow-up-right', 'h-4 w-4') ?></span>
      </a>
      <a href="<?= e(wa_link('Hi, I would like to share feedback about my TV repair: ')) ?>" target="_blank" rel="noopener" class="group flex flex-col rounded-xl bg-ink-950 p-8 text-white">
        <span class="grid h-12 w-12 place-items-center rounded-full bg-sun text-ink-950"><?= icon('chat', 'h-6 w-6') ?></span>
        <h3 class="mt-6 font-display text-xl font-bold !text-white">Had a repair with us?</h3>
        <p class="mt-2 text-[0.9375rem] leading-relaxed text-ink-300">Tell us how it went. Your feedback helps neighbours choose with confidence and helps us improve.</p>
        <span class="mt-auto inline-flex items-center gap-2 pt-6 font-display font-semibold group-hover:text-sun">Share feedback on WhatsApp <?= icon('arrow', 'h-4 w-4') ?></span>
      </a>
    </div>
    <?php endif; ?>
  </div>
</section>

<!-- ================= FAQ ================= -->
<section class="bg-paper pb-28 pt-20 lg:pb-32 lg:pt-28" aria-labelledby="faq-title">
  <div class="wrap grid gap-12 lg:grid-cols-[0.85fr_1.6fr] lg:gap-20">
    <div class="lg:sticky lg:top-28 lg:self-start" data-reveal>
      <p class="eyebrow">Questions</p>
      <h2 id="faq-title" class="h-lg mt-4">Frequently asked questions</h2>
      <p class="mt-4 leading-relaxed text-ink-500">Answers to what people ask us most about TV faults, repair charges and booking a visit. Still have a question? <a href="/contact" class="font-semibold text-ink-950 underline decoration-sun decoration-2 underline-offset-4">Contact us</a> anytime.</p>
      <a href="<?= e(wa_link()) ?>" target="_blank" rel="noopener" class="mt-7 flex w-fit items-center gap-3">
        <span class="grid h-11 w-11 place-items-center rounded-full bg-white text-[#1FAF5A] shadow-card"><?= icon('whatsapp', 'h-5 w-5') ?></span>
        <span class="leading-tight"><span class="block text-[10.5px] font-semibold uppercase tracking-[0.14em] text-ink-400">WhatsApp us</span><span class="block font-display text-lg font-bold text-ink-950"><?= e($B['phone_display']) ?></span></span>
      </a>
    </div>
    <div data-reveal>
      <?php partial('faq', ['faqs' => $FAQS]); ?>
    </div>
  </div>
</section>

<!-- ================= CTA ================= -->
<?php partial('cta', ['bg' => '#F3F5F9']); ?>

<?php include INC . '/footer.php'; ?>
