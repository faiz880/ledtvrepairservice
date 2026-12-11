<?php
require_once __DIR__ . '/includes/bootstrap.php';

$meta = page_meta('about');
$nav = 'about';
$preload = 'workbench';
$crumbs = [['Home', '/'], ['About us', null]];
$schema = [
    business_schema(),
    breadcrumb_schema($crumbs),
    ['@type' => 'AboutPage', 'url' => site_url('/about'), 'name' => $meta['title'], 'about' => ['@id' => site_url('/#business')]],
];
$years = claim('experience_years');
$customers = claim('customers_served');

include INC . '/header.php';
partial('page-hero', [
    'crumbs' => $crumbs,
    'eyebrow' => 'About us',
    'title' => 'Your neighbourhood <span class="hl">TV repair</span> team',
    'intro' => 'We are a local electronics repair shop in Gaur City Plaza, Gaur City 1, repairing LED, LCD and Smart TVs at customers\' homes.',
    'image' => 'workbench',
]);
?>

<section class="bg-white py-20 lg:py-28">
  <div class="wrap grid gap-14 lg:grid-cols-12 lg:gap-16">
    <div class="lg:col-span-7" data-reveal>
      <span class="chip">Our story</span>
      <h2 class="h-lg mt-4 text-balance">Built on word of mouth, one repair at a time</h2>
      <div class="mt-6 space-y-5 text-[1.0625rem] leading-[1.75] text-ink-700">
        <p>What started as a small repair counter has grown into a dedicated doorstep service covering Greater Noida West and the surrounding societies, built on recommendations from satisfied customers.</p>
        <p>We believe a repair business earns trust one honest diagnosis at a time. That is why every technician explains the fault in plain language before quoting a price, and why no work starts until you have agreed to it.</p>
        <p>Televisions have changed a lot. Panels are thinner, boards are more integrated, and smart TVs bring software problems that did not exist a few years ago. We keep learning so that we can repair what others might simply replace.</p>
      </div>
      <?php if ($years || $customers): ?>
      <dl class="mt-10 flex flex-wrap gap-x-12 gap-y-6 border-t border-ink-100 pt-8">
        <?php if ($years): ?><div><dt class="text-sm text-ink-500">Years of experience</dt><dd class="font-display text-4xl font-bold text-ink-950"><?= e($years['value']) ?></dd></div><?php endif; ?>
        <?php if ($customers): ?><div><dt class="text-sm text-ink-500">Customers served</dt><dd class="font-display text-4xl font-bold text-ink-950"><?= e($customers['value']) ?></dd></div><?php endif; ?>
      </dl>
      <?php endif; ?>
    </div>
    <div class="lg:col-span-5">
      <div class="grid grid-cols-2 gap-4">
        <div class="frame col-span-2 overflow-hidden rounded-xl" data-img-reveal><?= img('psu', ['class' => 'aspect-[16/11] img-cover object-top', 'sizes' => '(min-width:1024px) 460px, 100vw']) ?></div>
        <div class="overflow-hidden rounded-xl" data-img-reveal><?= img('testtech', ['class' => 'aspect-[3/4] img-cover', 'sizes' => '(min-width:1024px) 220px, 50vw']) ?></div>
        <div class="overflow-hidden rounded-xl" data-img-reveal><?= img('strips', ['class' => 'aspect-[3/4] img-cover', 'sizes' => '(min-width:1024px) 220px, 50vw']) ?></div>
      </div>
    </div>
  </div>
</section>

<section class="bg-ink-900 py-20 text-white lg:py-28" aria-labelledby="values-title">
  <div class="wrap">
    <div class="max-w-2xl" data-reveal>
      <p class="eyebrow">What guides us</p>
      <h2 id="values-title" class="h-lg mt-4 !text-white">Three things we will not compromise on</h2>
    </div>
    <div class="mt-14 grid gap-5 lg:grid-cols-3" data-stagger>
      <?php foreach ([
          ['receipt', 'Transparency', 'You always know what the fault is and what the repair costs before we begin. If a repair is not worth it, we say so.'],
          ['chip', 'Craftsmanship', 'Component-level diagnosis means we fix the actual fault, not just swap whole boards because it is quicker for us.'],
          ['home', 'Convenience', 'Doorstep visits at a time that suits you, so a heavy, fragile TV does not have to travel to a service centre.'],
      ] as $n => [$ic, $t, $d]): ?>
      <div class="card-dark p-8 sm:p-10">
        <div class="flex items-center justify-between"><span class="grid h-12 w-12 place-items-center rounded-full bg-sun text-ink-950"><?= icon($ic, 'h-6 w-6') ?></span><span class="font-display text-sm font-bold text-ink-500">0<?= $n + 1 ?></span></div>
        <h3 class="mt-8 font-display text-2xl font-bold !text-white"><?= e($t) ?></h3>
        <p class="mt-3 leading-relaxed text-ink-300"><?= e($d) ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="bg-paper py-20 lg:py-24">
  <div class="wrap grid gap-10 lg:grid-cols-2 lg:items-center lg:gap-16">
    <div class="overflow-hidden rounded-xl" data-img-reveal><?= img('service', ['class' => 'aspect-[16/9] img-cover', 'sizes' => '(min-width:1024px) 600px, 100vw']) ?></div>
    <div data-reveal>
      <p class="eyebrow">What we repair</p>
      <h2 class="h-md mt-4">LED, LCD and Smart TVs from every major brand</h2>
      <p class="mt-4 leading-relaxed text-ink-600">Backlight and display faults, power supply and motherboard repairs, smart TV software problems, screen replacement, plus installation and wall mounting.</p>
      <a href="/services" class="btn btn-signal mt-7">See all services <?= icon('arrow', 'arrow') ?></a>
    </div>
  </div>
  <div class="wrap mt-16">
    <?php partial('brands'); ?>
  </div>
</section>

<section class="bg-white py-16 lg:py-20" aria-labelledby="areas-title">
  <div class="wrap grid gap-8 lg:grid-cols-[1fr_1.6fr] lg:gap-16">
    <div>
      <p class="eyebrow">Areas we serve</p>
      <h2 id="areas-title" class="h-md mt-3">Greater Noida West &amp; nearby</h2>
    </div>
    <?php partial('areas'); ?>
  </div>
</section>

<?php partial('cta'); ?>
<?php include INC . '/footer.php'; ?>
