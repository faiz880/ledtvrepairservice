<?php
require_once __DIR__ . '/includes/bootstrap.php';

$slug = (string) ($_GET['slug'] ?? '');
if (!preg_match('/^[a-z0-9-]+$/', $slug) || !isset($AREAS[$slug])) not_found();
$a = $AREAS[$slug];
$name = $a['name'];
$path = '/led-tv-repair-' . $slug;

$meta = page_meta('area', [
    'title' => "LED TV Repair in {$name} | Doorstep Service",
    'description' => "Doorstep LED, LCD and Smart TV repair in {$name}. Backlight, motherboard, power supply and screen faults diagnosed at home. Call or WhatsApp us.",
    'path' => $path,
]);
$nav = 'areas';
$crumbs = [['Home', '/'], ['Service areas', '/service-areas'], [$name, null]];

$faqs = [
    ['q' => "Do you repair TVs at home in {$name}?", 'a' => "Yes. {$name} is part of our regular service area. Our technician visits your home, diagnoses the fault and explains the repair and its cost before starting."],
    ['q' => "How do I book a TV repair in {$name}?", 'a' => "Call {phone} or send us a WhatsApp message with your TV brand, the problem and your address in {$name}. We will confirm a visit time with you."],
    ['q' => 'How much will the repair cost?', 'a' => '{pricing_note}'],
];

$schema = [
    business_schema(),
    breadcrumb_schema($crumbs),
    [
        '@type' => 'Service',
        'name' => "LED TV repair in {$name}",
        'serviceType' => 'TV repair',
        'url' => site_url($path),
        'provider' => ['@id' => site_url('/#business')],
        'areaServed' => ['@type' => 'Place', 'name' => "{$name}, Greater Noida West"],
    ],
    faq_schema($faqs),
];

include INC . '/header.php';
partial('page-hero', [
    'crumbs' => $crumbs,
    'eyebrow' => 'Serving ' . $name,
    'title' => 'LED TV repair in <span class="hl">' . e($name) . '</span>',
    'intro' => $a['intro'],
    'image' => 'boardtech',
]);
?>

<section class="bg-white py-16 lg:py-24" aria-labelledby="svc-title">
  <div class="wrap">
    <div class="grid gap-6 lg:grid-cols-[1.2fr_1fr] lg:items-end">
      <div>
        <span class="chip">Available in <?= e($name) ?></span>
        <h2 id="svc-title" class="h-lg mt-4">TV repair services in <?= e($name) ?></h2>
      </div>
      <p class="lede">Every service below is available at your home in <?= e($name) ?>. Choose one for details, or just call and describe the problem.</p>
    </div>
    <div class="mt-12"><?php partial('services-list'); ?></div>
  </div>
</section>

<section class="bg-paper py-16 lg:py-24">
  <div class="wrap grid gap-12 lg:grid-cols-[1fr_1.3fr] lg:gap-16">
    <div>
      <p class="eyebrow">Common questions</p>
      <h2 class="h-md mt-3">TV repair in <?= e($name) ?>: FAQs</h2>
      <?php if (!empty($a['nearby'])): ?>
      <h3 class="label mt-10">Nearby areas we also serve</h3>
      <div class="mt-4"><?php partial('areas', ['only' => $a['nearby']]); ?></div>
      <?php endif; ?>
      <a href="/service-areas" class="link-arrow mt-8">All service areas <?= icon('arrow', 'h-4 w-4') ?></a>
    </div>
    <div><?php partial('faq', ['faqs' => $faqs]); ?></div>
  </div>
</section>

<?php partial('cta', ['bg' => '#F3F5F9', 'heading' => 'TV problem in ' . e($name) . '? <span class="text-sun">We can help.</span>']); ?>
<?php include INC . '/footer.php'; ?>
