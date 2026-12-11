<?php
require_once __DIR__ . '/includes/bootstrap.php';

$meta = page_meta('gallery');
$nav = 'gallery';
$crumbs = [['Home', '/'], ['Our work', null]];

$groups = [
    'In the workshop' => [
        ['backlight', 'row-span-2'], ['panel', 'col-span-2'], ['testing', 'row-span-2'],
        ['workshop', 'row-span-2'], ['unpacking', 'row-span-2'], ['mainboard', 'row-span-2'],
    ],
    'On the bench' => [
        ['bench', 'col-span-2 row-span-2'], ['soldering', 'col-span-2'], ['internals', 'col-span-2'],
        ['diagnosis', 'col-span-2'], ['multimeter', 'col-span-2'],
    ],
];

$schema = [
    business_schema(),
    breadcrumb_schema($crumbs),
    [
        '@type' => 'ImageGallery',
        'name' => 'TV repair workshop photos',
        'url' => site_url('/gallery'),
        'image' => array_values(array_map(fn($k) => [
            '@type' => 'ImageObject', 'contentUrl' => site_url(img_url($k)), 'caption' => $IMAGES[$k]['alt'],
        ], array_merge(...array_map(fn($g) => array_column($g, 0), array_values($groups))))),
    ],
];

include INC . '/header.php';
partial('page-hero', [
    'crumbs' => $crumbs,
    'eyebrow' => 'Gallery',
    'title' => 'Our <span class="hl">repair work</span>',
    'intro' => 'Photos from our workshop and repair bench. Select any photo to view it larger.',
    'actions' => false,
]);
?>

<section class="bg-white py-16 lg:py-24">
  <div class="wrap space-y-16" data-gallery>
    <?php foreach ($groups as $title => $tiles): ?>
    <div>
      <div class="mb-6 flex items-baseline justify-between border-b border-ink-100 pb-4">
        <h2 class="font-display text-2xl font-bold"><?= e($title) ?></h2>
        <span class="rounded-full bg-paper px-3 py-1 font-display text-xs font-semibold text-ink-500"><?= count($tiles) ?> photos</span>
      </div>
      <div class="grid auto-rows-[160px] grid-cols-2 gap-3 sm:auto-rows-[200px] md:grid-cols-4 md:gap-4" data-stagger>
        <?php foreach ($tiles as [$k, $span]): ?>
        <a href="<?= e(img_url($k)) ?>" class="tile group <?= e($span) ?>" data-lightbox-item data-caption="<?= e($IMAGES[$k]['alt']) ?>">
          <?= img($k, ['class' => 'absolute inset-0 img-cover', 'sizes' => '(min-width:768px) 50vw, 100vw']) ?>
          <span class="tile-cap"><span class="line-clamp-2"><?= e($IMAGES[$k]['alt']) ?></span><?= icon('expand', 'h-4 w-4 shrink-0') ?></span>
        </a>
        <?php endforeach; ?>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</section>

<?php partial('cta', ['heading' => 'Want your TV <span class="text-sun">on our bench?</span>']); ?>
<?php include INC . '/footer.php'; ?>
