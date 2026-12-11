<?php
/*
 * Single blog post: /blog/{slug}  (routed here by .htaccess / router.php)
 * Content + SEO come from the Central Blog Panel API.
 */
require_once __DIR__ . '/includes/bootstrap.php';
require_once INC . '/blog/client.php';

$slug = strtolower(trim((string) ($_GET['slug'] ?? ''), '/'));
if (!blog_configured() || !preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $slug)) {
    blog_not_found();
}

$res = blog_api('posts/' . $slug);

// Slug was changed in the panel → permanent redirect to the new URL.
if ($res['status'] === 200 && !empty($res['body']['redirect'])) {
    $r = $res['body']['redirect'];
    header('Location: ' . blog_path($r['url']), true, in_array((int) ($r['status_code'] ?? 301), [301, 302], true) ? (int) $r['status_code'] : 301);
    exit;
}
if ($res['status'] !== 200 || empty($res['body']['data'])) {
    blog_not_found($res['status']);
}

$post    = $res['body']['data'];
$seo     = $post['seo'] ?? [];
$related = $res['body']['related'] ?? [];
$prev    = $res['body']['previous'] ?? null;
$next    = $res['body']['next'] ?? null;
$path    = blog_path($post['url']);
$content = (string) ($post['content'] ?? ''); // sanitised HTML from the blog panel

$nav       = 'blog';
$meta      = blog_meta($seo, (string) ($post['excerpt'] ?? ''), $path);
$extraHead = blog_head_extra($seo);
$crumbs    = blog_crumbs($seo['breadcrumbs'] ?? [], [['Home', '/'], ['Blog', '/blog'], [$post['title'], null]]);
$schema    = empty($seo['schema']) ? [business_schema(), breadcrumb_schema($crumbs)] : [];

$heroImg = '';
if (!empty($post['featured_image'])) {
    $fi = $post['featured_image'];
    $heroImg = '<img class="aspect-[4/3.2] w-full object-cover" src="' . e($fi['url']) . '" alt="' . e($fi['alt'] ?? '') . '" fetchpriority="high" decoding="async"'
        . (!empty($fi['width']) ? ' width="' . (int) $fi['width'] . '" height="' . (int) $fi['height'] . '"' : '') . '>';
}

csp_header([blog_panel_origin()], ['https://www.youtube.com', 'https://www.youtube-nocookie.com', 'https://player.vimeo.com']);
include INC . '/header.php';
partial('page-hero', [
    'crumbs'     => $crumbs,
    'eyebrow'    => $post['category']['name'] ?? 'Blog',
    'title'      => e($post['title']),
    'intro'      => $post['excerpt'] ?? '',
    'image'      => $heroImg ? null : 'testtech',
    'image_html' => $heroImg,
    'actions'    => false,
    'badge'      => false,
]);
?>

<section class="bg-paper py-14 lg:py-20">
  <div class="wrap">
    <div class="mb-8 flex flex-wrap items-center gap-x-6 gap-y-2 text-sm text-ink-500">
      <?php if (!empty($post['author'])): ?>
      <span class="inline-flex items-center gap-2"><?= icon('user', 'h-4 w-4 text-signal') ?>By <a href="<?= e(blog_path($post['author']['url'])) ?>" rel="author" class="font-semibold text-ink-950 underline decoration-sun decoration-2 underline-offset-4"><?= e($post['author']['name']) ?></a></span>
      <?php endif; ?>
      <span class="inline-flex items-center gap-2"><?= icon('calendar', 'h-4 w-4 text-signal') ?><time datetime="<?= e($post['published_at'] ?? '') ?>"><?= e(blog_date($post['published_at'] ?? null)) ?></time></span>
      <?php if (substr((string) ($post['updated_at'] ?? ''), 0, 10) > substr((string) ($post['published_at'] ?? ''), 0, 10)): ?>
      <span>Updated <time datetime="<?= e($post['updated_at']) ?>"><?= e(blog_date($post['updated_at'])) ?></time></span>
      <?php endif; ?>
      <?php if (!empty($post['reading_time'])): ?><span class="inline-flex items-center gap-2"><?= icon('clock', 'h-4 w-4 text-signal') ?><?= (int) $post['reading_time'] ?> min read</span><?php endif; ?>
    </div>

    <div class="grid gap-10 lg:grid-cols-[minmax(0,1fr)_340px] lg:gap-12">
      <article class="rounded-xl border border-ink-100 bg-white p-6 shadow-card sm:p-10 lg:p-12">
        <?php if (!empty($post['featured_image']['caption'])): ?>
        <p class="mb-6 text-sm text-ink-500"><?= e($post['featured_image']['caption']) ?></p>
        <?php endif; ?>

        <div class="prose-blog">
          <?= $content ?>
        </div>

        <?php if (!empty($post['faq'])): ?>
        <section class="mt-12" aria-labelledby="post-faq">
          <h2 id="post-faq" class="h-md mb-5">Frequently asked questions</h2>
          <?php partial('faq', ['faqs' => array_map(fn($f) => ['q' => $f['question'], 'a' => $f['answer']], $post['faq'])]); ?>
        </section>
        <?php endif; ?>

        <?php if (!empty($post['tags'])): ?>
        <div class="mt-10 flex flex-wrap gap-2 border-t border-ink-100 pt-6">
          <?php foreach ($post['tags'] as $t): ?>
          <a href="<?= e(blog_path($t['url'])) ?>" class="rounded-full bg-paper px-3.5 py-1.5 text-sm font-medium text-ink-800 transition hover:bg-signal hover:text-white">#<?= e($t['name']) ?></a>
          <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <?php if (!empty($post['author'])): $a = $post['author']; ?>
        <div class="mt-8 flex gap-4 rounded-xl bg-paper p-5">
          <?php if (!empty($a['avatar'])): ?><img src="<?= e($a['avatar']) ?>" alt="<?= e($a['name']) ?>" width="60" height="60" loading="lazy" class="h-[60px] w-[60px] shrink-0 rounded-full object-cover"><?php else: ?><span class="grid h-[60px] w-[60px] shrink-0 place-items-center rounded-full bg-ink-950 text-white"><?= icon('user', 'h-6 w-6') ?></span><?php endif; ?>
          <div>
            <p class="text-sm text-ink-500">Written by</p>
            <a class="font-display font-bold text-ink-950 hover:text-signal-600" href="<?= e(blog_path($a['url'])) ?>"><?= e($a['name']) ?></a>
            <?php if (!empty($a['job_title'])): ?><p class="text-sm text-ink-500"><?= e($a['job_title']) ?></p><?php endif; ?>
            <?php if (!empty($a['bio'])): ?><p class="mt-2 text-sm leading-relaxed text-ink-600"><?= e($a['bio']) ?></p><?php endif; ?>
          </div>
        </div>
        <?php endif; ?>

        <?php if ($prev || $next): ?>
        <nav class="mt-8 grid gap-3 md:grid-cols-2" aria-label="More articles">
          <div><?php if ($prev): ?><a href="<?= e(blog_path($prev['url'])) ?>" rel="prev" class="block h-full rounded-xl border border-ink-100 p-4 font-display font-semibold text-ink-950 transition hover:border-signal"><small class="mb-1 block font-sans font-medium text-ink-500">&larr; Previous article</small><?= e($prev['title']) ?></a><?php endif; ?></div>
          <div><?php if ($next): ?><a href="<?= e(blog_path($next['url'])) ?>" rel="next" class="block h-full rounded-xl border border-ink-100 p-4 text-right font-display font-semibold text-ink-950 transition hover:border-signal"><small class="mb-1 block font-sans font-medium text-ink-500">Next article &rarr;</small><?= e($next['title']) ?></a><?php endif; ?></div>
        </nav>
        <?php endif; ?>
      </article>

      <aside class="flex flex-col gap-5 lg:sticky lg:top-28 lg:self-start">
        <div class="relative overflow-hidden rounded-xl bg-ink-950 p-6 text-white">
          <span class="pointer-events-none absolute -right-14 -top-14 h-44 w-44 rounded-full bg-signal/40 blur-3xl" aria-hidden="true"></span>
          <p class="relative inline-flex items-center gap-2 text-[12px] font-semibold uppercase tracking-[0.12em] text-ink-300"><span class="led led-off" data-open-led aria-hidden="true"></span><span data-open-text data-open="Open now" data-closed="<?= e($B['days_short']) ?> 10 AM – 8 PM"><?= e($B['days_short']) ?> 10 AM – 8 PM</span></p>
          <p class="relative mt-3 font-display text-xl font-bold">TV not working?</p>
          <p class="relative mt-2 text-sm leading-relaxed text-ink-300">Doorstep LED, LCD and Smart TV repair in Gaur City and Greater Noida West. Cost approved before any work starts.</p>
          <div class="relative mt-5 grid gap-2.5">
            <a href="<?= e(tel_link()) ?>" class="btn btn-signal w-full"><?= icon('phone') ?>Call <?= e($B['phone_display']) ?></a>
            <a href="<?= e(wa_link()) ?>" target="_blank" rel="noopener" class="btn btn-wa w-full"><?= icon('whatsapp') ?>WhatsApp us</a>
          </div>
        </div>

        <?php if (count($post['toc'] ?? []) > 1): ?>
        <nav class="rounded-xl border border-ink-100 bg-white p-5" aria-labelledby="toc-heading">
          <p id="toc-heading" class="label mb-3 !text-ink-950">In this article</p>
          <?php foreach ($post['toc'] as $h): if ((int) $h['level'] > 3) continue; ?>
          <a class="block border-l-2 border-ink-100 py-1.5 text-sm leading-snug text-ink-600 transition hover:border-signal hover:text-signal-600 <?= (int) $h['level'] === 3 ? 'pl-7 text-[13px]' : 'pl-3.5' ?>" href="<?= e($path . '#' . $h['id']) ?>"><?= e($h['text']) ?></a>
          <?php endforeach; ?>
        </nav>
        <?php endif; ?>

        <nav class="rounded-xl border border-ink-100 bg-white p-5" aria-labelledby="svc-heading">
          <p id="svc-heading" class="label mb-2 !text-ink-950">Our repair services</p>
          <?php foreach (array_slice($SERVICES, 0, 6, true) as $sSlug => $s): ?>
          <a href="/services/<?= e($sSlug) ?>" class="flex items-center justify-between gap-3 border-b border-dashed border-ink-100 py-2.5 text-[0.9375rem] font-medium text-ink-900 last:border-0 hover:text-signal-600"><?= e(service_name($sSlug, true)) ?><?= icon('chevron-right', 'h-4 w-4 text-ink-300') ?></a>
          <?php endforeach; ?>
        </nav>
      </aside>
    </div>
  </div>
</section>

<?php if ($related): ?>
<section class="bg-white py-16 lg:py-20" aria-labelledby="related-title">
  <div class="wrap">
    <span class="chip">Keep reading</span>
    <h2 id="related-title" class="h-md mt-4">Related articles</h2>
    <div class="mt-8 grid gap-6 md:grid-cols-2 lg:grid-cols-3" data-stagger>
      <?php foreach ($related as $p): ?>
        <?= blog_card($p, 'h3') ?>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php partial('cta', ['bg' => $related ? '#ffffff' : '#F3F5F9']); ?>
<?php include INC . '/footer.php'; ?>
