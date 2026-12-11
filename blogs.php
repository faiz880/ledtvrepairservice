<?php
/*
 * Blog listing: /blog  (+ ?page=2)
 * Archives:     /blog/category/{slug}, /blog/tag/{slug}, /blog/author/{slug}
 * Routed here by .htaccess / router.php. Content comes from the Central Blog Panel API.
 */
require_once __DIR__ . '/includes/bootstrap.php';
require_once INC . '/blog/client.php';

$type   = strtolower((string) ($_GET['type'] ?? ''));
$slug   = strtolower(trim((string) ($_GET['slug'] ?? ''), '/'));
$pageNo = max(1, (int) ($_GET['page'] ?? 1));
$query  = ['page' => $pageNo, 'per_page' => (int) blog_config()['per_page']];
$nav    = 'blog';
$ready  = blog_configured();

$defaultIntro = 'Practical advice on LED, LCD and Smart TV faults from our technicians in Gaur City: what common problems mean, what a repair involves and how to look after your TV.';

if ($type !== '') {
    if (!$ready || !in_array($type, ['category', 'tag', 'author'], true) || !preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $slug)) {
        blog_not_found();
    }
    $endpoint = ['category' => 'categories', 'tag' => 'tags', 'author' => 'authors'][$type] . '/' . $slug;
    $res = blog_api($endpoint, $query);
    if ($res['status'] !== 200 || empty($res['body'][$type])) {
        blog_not_found($res['status']);
    }
    $item    = $res['body'][$type];
    $seo     = $res['body']['seo'] ?? [];
    $posts   = $res['body']['data'] ?? [];
    $pmeta   = $res['body']['meta'] ?? [];
    $heading = e($item['name']);
    $intro   = $type === 'author' ? ($item['bio'] ?? '') : ($item['description'] ?? '');
    $intro   = $intro ?: ['category' => 'Articles in this category', 'tag' => 'Articles on this topic', 'author' => 'Articles by this author'][$type] . ' from the ' . $B['name'] . ' team.';
    $eyebrow = ['category' => 'Category', 'tag' => 'Topic', 'author' => 'Author'][$type];
    $baseUrl = blog_path($item['url']);
} elseif ($ready) {
    $res = blog_api('posts', $query);
    if ($res['status'] !== 200 || !isset($res['body']['data'])) {
        blog_not_found($res['status']);
    }
    $site    = blog_api('site', $pageNo > 1 ? ['page' => $pageNo] : []);
    $seo     = $site['body']['data']['blog_home_seo'] ?? [];
    $posts   = $res['body']['data'];
    $pmeta   = $res['body']['meta'] ?? [];
    $heading = 'TV repair <span class="hl">tips &amp; guides</span>';
    $intro   = $defaultIntro;
    $eyebrow = 'Our blog';
    $baseUrl = '/blog';
} else {
    // Not connected to the blog panel yet: friendly page, kept out of search results.
    $seo     = ['robots' => 'noindex, follow'];
    $posts   = [];
    $pmeta   = [];
    $heading = 'TV repair <span class="hl">tips &amp; guides</span>';
    $intro   = $defaultIntro;
    $eyebrow = 'Our blog';
    $baseUrl = '/blog';
}

if ($pageNo > 1 && empty($posts)) {
    blog_not_found();
}

$blogCategories = $ready ? (blog_api('categories')['body']['data'] ?? []) : [];
$lastPage = (int) ($pmeta['last_page'] ?? 1);

$meta = blog_meta($seo, $intro, $baseUrl . ($pageNo > 1 ? '?page=' . $pageNo : ''));
if ($pageNo > 1 && empty($seo['title'])) {
    $meta['title'] .= ' – Page ' . $pageNo;
}
$extraHead = blog_head_extra($seo);
if ($pageNo > 1) {
    $extraHead .= '<link rel="prev" href="' . e(site_url($baseUrl . ($pageNo > 2 ? '?page=' . ($pageNo - 1) : ''))) . '">' . "\n";
}
if ($pageNo < $lastPage) {
    $extraHead .= '<link rel="next" href="' . e(site_url($baseUrl . '?page=' . ($pageNo + 1))) . '">' . "\n";
}
$crumbs = blog_crumbs($seo['breadcrumbs'] ?? [], $type === ''
    ? [['Home', '/'], ['Blog', null]]
    : [['Home', '/'], ['Blog', '/blog'], [$item['name'], null]]);
$schema = empty($seo['schema']) ? [business_schema(), breadcrumb_schema($crumbs)] : [];

csp_header([blog_panel_origin()]);
include INC . '/header.php';
partial('page-hero', [
    'crumbs'  => $crumbs,
    'eyebrow' => $eyebrow,
    'title'   => $heading . ($pageNo > 1 ? ' <span class="text-ink-300">· Page ' . $pageNo . '</span>' : ''),
    'intro'   => $intro,
    'image'   => $type === '' ? 'testtech' : null,
    'badge'   => false,
]);
?>

<section class="bg-paper py-16 lg:py-24" aria-label="Articles">
  <div class="wrap">
    <?php if ($blogCategories): ?>
    <nav class="mb-10 flex flex-wrap gap-2.5" aria-label="Blog categories">
      <a href="/blog" class="rounded-full border px-4 py-2 font-display text-sm font-semibold transition <?= $type === '' ? 'border-ink-950 bg-ink-950 text-white' : 'border-ink-100 bg-white text-ink-900 shadow-card hover:border-signal hover:text-signal-600' ?>">All articles</a>
      <?php foreach ($blogCategories as $c): if (empty($c['posts_count'])) continue; $on = $type === 'category' && $slug === $c['slug']; ?>
      <a href="<?= e(blog_path($c['url'])) ?>" class="rounded-full border px-4 py-2 font-display text-sm font-semibold transition <?= $on ? 'border-ink-950 bg-ink-950 text-white' : 'border-ink-100 bg-white text-ink-900 shadow-card hover:border-signal hover:text-signal-600' ?>"<?= $on ? ' aria-current="page"' : '' ?>><?= e($c['name']) ?></a>
      <?php endforeach; ?>
    </nav>
    <?php endif; ?>

    <?php if (empty($posts)): ?>
    <div class="mx-auto max-w-2xl rounded-xl border border-dashed border-ink-200 bg-white px-6 py-14 text-center">
      <span class="mx-auto grid h-14 w-14 place-items-center rounded-full bg-sun text-ink-950"><?= icon('book', 'h-6 w-6') ?></span>
      <h2 class="h-md mt-5">Articles coming soon</h2>
      <p class="mx-auto mt-3 max-w-md leading-relaxed text-ink-500">We're writing our first guides on TV faults and repairs. Got a problem with your TV right now? Our technicians can help today.</p>
      <div class="mt-7 flex flex-wrap justify-center gap-3">
        <a href="<?= e(tel_link()) ?>" class="btn btn-signal"><?= icon('phone') ?>Call <?= e($B['phone_display']) ?></a>
        <a href="/services" class="btn btn-line">Our repair services <?= icon('arrow', 'arrow') ?></a>
      </div>
    </div>
    <?php else: ?>
    <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3 lg:gap-7" data-stagger>
      <?php foreach ($posts as $p): ?>
        <?= blog_card($p) ?>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <?php if ($lastPage > 1): ?>
    <nav class="mt-12 flex flex-wrap justify-center gap-2" aria-label="Blog pages">
      <?php for ($i = 1; $i <= $lastPage; $i++): ?>
      <a href="<?= e($baseUrl . ($i > 1 ? '?page=' . $i : '')) ?>" class="grid h-11 min-w-[44px] place-items-center rounded-full border px-4 font-display font-semibold transition <?= $i === $pageNo ? 'border-ink-950 bg-ink-950 text-white' : 'border-ink-100 bg-white text-ink-900 hover:border-signal hover:text-signal-600' ?>"<?= $i === $pageNo ? ' aria-current="page"' : '' ?>><?= $i ?></a>
      <?php endfor; ?>
    </nav>
    <?php endif; ?>
  </div>
</section>

<?php partial('cta', ['bg' => '#F3F5F9']); ?>
<?php include INC . '/footer.php'; ?>
