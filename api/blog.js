/*
 * Vercel function for the blog (Central Blog Panel), the JS version of blogs.php / blog.php /
 * blog-sitemap.php / blog-webhook.php. Pages are rendered on the server, so Google sees full HTML,
 * and the panel key stays secret (it is read from Vercel environment variables, never sent to browsers).
 *
 * Environment variables (Vercel → Project → Settings → Environment Variables):
 *   BLOG_API_KEY         sk_live_… key for this website from the blog panel (else taken from api/_blog/keys.json,
 *                        which the build fills from includes/blog/config.local.php)
 *   BLOG_WEBHOOK_SECRET  webhook secret for this website from the blog panel  (optional)
 *   BLOG_API_URL         only if the panel moves; default comes from includes/blog/config.php
 *
 * Routes (see vercel.json): /blog, /blog/{post}, /blog/category|tag|author/{slug},
 *                           /blog-sitemap.xml, /blog-webhook
 * The page shell (header, footer, hero, CTA) is exported from the PHP site at build time
 * into api/_blog/template.json, so blog pages always match the rest of the site.
 */
'use strict';
const crypto = require('crypto');
const T = require('./_blog/template.json');
let K = {};
try { K = require('./_blog/keys.json'); } catch (e) { K = {}; }

const CFG = {
  api: String(process.env.BLOG_API_URL || T.api_url).replace(/\/+$/, ''),
  key: String(process.env.BLOG_API_KEY || K.api_key || ''),
  secret: String(process.env.BLOG_WEBHOOK_SECRET || K.webhook_secret || ''),
  site: T.site_url,
  perPage: T.per_page || 9,
};
const SLUG = /^[a-z0-9]+(?:-[a-z0-9]+)*$/;
const configured = () => CFG.key !== '' && !CFG.key.startsWith('PASTE_');

/* ---------------- helpers ---------------- */
const esc = (s) => String(s == null ? '' : s)
  .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;').replace(/'/g, '&#039;');
const fill = (tpl, map) => Object.keys(map).reduce((out, k) => out.split(k).join(map[k]), tpl);
const sitePath = (p) => CFG.site + '/' + String(p || '/').replace(/^\/+/, '');
function blogPath(url) {
  try {
    const u = new URL(String(url || '/'), CFG.site);
    return u.pathname + u.search + u.hash;
  } catch (e) { return '/'; }
}
const dateFmt = new Intl.DateTimeFormat('en-GB', { day: 'numeric', month: 'short', year: 'numeric', timeZone: 'Asia/Kolkata' });
const blogDate = (iso) => { const d = iso ? new Date(iso) : null; return d && !isNaN(d) ? dateFmt.format(d) : ''; };
const jsonLd = (data) => '<script type="application/ld+json">' + JSON.stringify(data)
  .replace(/</g, '\\u003c').replace(/>/g, '\\u003e').replace(/&/g, '\\u0026') + '</script>';
function hostOf(u) {
  try { const h = new URL(String(u).trim()).hostname.toLowerCase(); return h.startsWith('www.') ? h.slice(4) : h; } catch (e) { return ''; }
}

/* ---------------- panel API (small in-memory cache per warm instance; Vercel's CDN caches pages) ---------------- */
const mem = new Map();
async function api(path, query = {}) {
  if (!configured()) return { status: 503, body: null };
  const qs = new URLSearchParams(Object.keys(query).sort().map((k) => [k, String(query[k])])).toString();
  const url = CFG.api + '/' + path.replace(/^\/+/, '') + (qs ? '?' + qs : '');
  const hit = mem.get(url);
  if (hit && Date.now() - hit.t < 60 * 1000) return hit.v;

  let status = 0, body = null, apiSite = '';
  try {
    const r = await fetch(url, {
      headers: { 'X-Site-Key': CFG.key, Accept: 'application/json', 'User-Agent': 'Unique-TV-Repair-Blog-Client/1.1 (vercel)' },
      signal: AbortSignal.timeout(8000),
    });
    status = r.status;
    apiSite = r.headers.get('x-blog-site-url') || '';
    body = await r.json().catch(() => null);
  } catch (e) { status = 0; }

  // Never show another website's posts (e.g. a key from a different website).
  if (status === 200 && (!apiSite || hostOf(apiSite) !== hostOf(CFG.site))) {
    console.error('[blog] BLOG_API_KEY belongs to ' + (apiSite || 'an unknown website') + ', not ' + CFG.site);
    return { status: 503, body: null };
  }
  if ((status === 200 || status === 404) && body && typeof body === 'object') {
    const v = { status, body };
    mem.set(url, { t: Date.now(), v });
    return v;
  }
  if (hit && (status === 0 || status === 429 || status >= 500)) return hit.v; // panel down → last good copy
  return { status: status || 503, body: body && typeof body === 'object' ? body : null };
}

/* ---------------- page pieces ---------------- */
function headHtml(m, seo) {
  const ogImg = /^https?:\/\//.test(m.image) ? m.image : sitePath(m.image);
  const isDefault = !/^https?:\/\//.test(m.image);
  const out = [
    '<title>' + esc(m.title) + '</title>',
    '<meta name="description" content="' + esc(m.description) + '">',
    '<meta name="robots" content="' + esc(m.robots) + '">',
    '<link rel="canonical" href="' + esc(m.canonical) + '">',
    '<meta name="theme-color" content="#ffffff">',
    '<meta name="format-detection" content="telephone=no">',
    '',
    '<meta property="og:type" content="' + esc(m.type) + '">',
    '<meta property="og:site_name" content="' + esc(T.site_name) + '">',
    '<meta property="og:locale" content="' + esc(T.locale) + '">',
    '<meta property="og:title" content="' + esc(m.title) + '">',
    '<meta property="og:description" content="' + esc(m.description) + '">',
    '<meta property="og:url" content="' + esc(m.canonical) + '">',
    '<meta property="og:image" content="' + esc(ogImg) + '">',
  ];
  if (isDefault) {
    out.push('<meta property="og:image:width" content="1200">', '<meta property="og:image:height" content="630">',
      '<meta property="og:image:alt" content="' + esc(T.og_default_alt) + '">');
  }
  out.push('<meta name="twitter:card" content="summary_large_image">',
    '<meta name="twitter:title" content="' + esc(m.title) + '">',
    '<meta name="twitter:description" content="' + esc(m.description) + '">',
    '<meta name="twitter:image" content="' + esc(ogImg) + '">');

  // Extra tags from the panel's SEO object (the main ones are printed above).
  const skip = ['og:title', 'og:description', 'og:url', 'og:type', 'og:image', 'og:site_name', 'og:locale',
    'twitter:card', 'twitter:title', 'twitter:description', 'twitter:image', 'twitter:url'];
  const scalar = (v) => v !== null && v !== '' && ['string', 'number', 'boolean'].includes(typeof v);
  for (const [k, v] of Object.entries(seo.open_graph || {})) if (!skip.includes(k) && scalar(v)) out.push('<meta property="' + esc(k) + '" content="' + esc(v) + '">');
  for (const tag of seo.article_tags || []) out.push('<meta property="article:tag" content="' + esc(tag) + '">');
  for (const [k, v] of Object.entries(seo.twitter || {})) if (!skip.includes(k) && scalar(v)) out.push('<meta name="' + esc(k) + '" content="' + esc(v) + '">');
  for (const alt of seo.hreflang || []) out.push('<link rel="alternate" hreflang="' + esc(alt.hreflang) + '" href="' + esc(alt.href) + '">');
  if (seo.schema && (Array.isArray(seo.schema) ? seo.schema.length : Object.keys(seo.schema).length)) {
    out.push('<script type="application/ld+json">' + JSON.stringify(seo.schema).replace(/</g, '\\u003c').replace(/>/g, '\\u003e').replace(/&/g, '\\u0026') + '</script>');
  } else if (m.crumbs) {
    out.push(jsonLd({ '@context': 'https://schema.org', '@graph': [T.business_schema, breadcrumbSchema(m.crumbs)] }));
  }
  if (m.extra) out.push(m.extra);
  return out.join('\n');
}

function breadcrumbSchema(crumbs) {
  return {
    '@type': 'BreadcrumbList',
    itemListElement: crumbs.map(([name, path], i) => Object.assign({ '@type': 'ListItem', position: i + 1, name }, path !== null ? { item: sitePath(path) } : {})),
  };
}

function blogMeta(seo, fallbackDesc, path) {
  const d = T.seo || {};
  return {
    title: seo.title || d.title,
    description: seo.meta_description || fallbackDesc || d.description,
    robots: seo.robots || d.robots || 'index, follow, max-image-preview:large',
    type: (seo.open_graph && seo.open_graph['og:type']) || 'website',
    image: (seo.open_graph && seo.open_graph['og:image']) || d.image || '/assets/images/og-led-tv-repair-service.jpg',
    canonical: seo.canonical_url || sitePath(path),
  };
}

function crumbsFrom(list, fallback) {
  if (!Array.isArray(list) || !list.length) return fallback;
  return list.map((c, i) => [c.name, i < list.length - 1 ? blogPath(c.url) : null]);
}

function heroHtml(tpl, { crumbs, eyebrow, title, intro, image }) {
  const lis = crumbs.map(([name, path], i) => (i ? '<li aria-hidden="true">' + T.icons.crumb + '</li>' : '')
    + '<li>' + (path !== null
      ? '<a href="' + esc(path) + '" class="hover:text-sun">' + esc(name) + '</a>'
      : '<span aria-current="page" class="font-semibold text-white">' + esc(name) + '</span>') + '</li>').join('\n            ');
  const crumbSlot = '<li><span aria-current="page" class="font-semibold text-white">%%CRUMBS%%</span></li>';
  return fill(tpl, { [crumbSlot]: lis, '%%EYEBROW%%': esc(eyebrow), '%%TITLE%%': title, '%%INTRO%%': esc(intro), '%%HEROIMG%%': image });
}

function page({ meta, seo, hero, main, ctaBg }) {
  return fill(T.shell, {
    '<!--BLOG_HEAD-->': headHtml(meta, seo || {}),
    '<!--BLOG_HERO-->': hero,
    '<!--BLOG_MAIN-->': main,
    '%%CTABG%%': ctaBg,
  });
}

function card(p, tag = 'h2') {
  const img = p.featured_image;
  const url = esc(blogPath(p.url));
  let h = '<article class="group flex h-full flex-col overflow-hidden rounded-xl border border-ink-100 bg-white shadow-card transition duration-300 hover:-translate-y-1 hover:shadow-lift">';
  h += '<a class="relative block aspect-[16/10] overflow-hidden bg-ink-900" href="' + url + '" tabindex="-1" aria-hidden="true">';
  h += img
    ? '<img class="h-full w-full object-cover transition duration-500 group-hover:scale-105" src="' + esc(img.url) + '" alt="' + esc(img.alt || '') + '" loading="lazy" decoding="async"'
      + (img.width ? ' width="' + (img.width | 0) + '" height="' + (img.height | 0) + '"' : '') + '>'
    : T.img_card;
  h += '</a><div class="flex flex-1 flex-col p-6">';
  if (p.category) {
    h += '<a class="w-fit rounded-full bg-signal-50 px-3 py-1 font-display text-[11.5px] font-semibold uppercase tracking-[0.08em] text-signal-700 transition hover:bg-signal hover:text-white" href="' + esc(blogPath(p.category.url)) + '">' + esc(p.category.name) + '</a>';
  }
  h += '<' + tag + ' class="mt-3 font-display text-[1.15rem] font-bold leading-snug text-ink-950"><a class="hover:text-signal-600" href="' + url + '">' + esc(p.title) + '</a></' + tag + '>';
  if (p.excerpt) h += '<p class="mt-2 line-clamp-3 flex-1 text-[0.9375rem] leading-relaxed text-ink-500">' + esc(p.excerpt) + '</p>';
  h += '<div class="mt-5 flex items-center justify-between gap-3 border-t border-ink-100 pt-4 text-[13px] text-ink-500">'
    + '<span class="inline-flex items-center gap-1.5">' + T.icons.calendar + esc(blogDate(p.published_at))
    + (p.reading_time ? ' · ' + (p.reading_time | 0) + ' min read' : '') + '</span>'
    + '<a class="inline-flex items-center gap-1 font-display font-semibold text-ink-950 hover:text-signal-600" href="' + url + '" aria-label="Read: ' + esc(p.title) + '">Read' + T.icons.chevron + '</a>'
    + '</div></div></article>';
  return h;
}

/* ---------------- listing + archives ---------------- */
const DEFAULT_INTRO = 'Practical advice on LED, LCD and Smart TV faults from our technicians in Gaur City: what common problems mean, what a repair involves and how to look after your TV.';
const BLOG_TITLE = 'TV repair <span class="hl">tips &amp; guides</span>';

async function listing(type, slug, pageNo) {
  const ready = configured();
  const query = { page: pageNo, per_page: CFG.perPage };
  let seo, posts, pmeta, heading, intro, eyebrow, baseUrl, item = null;

  if (type) {
    if (!ready || !['category', 'tag', 'author'].includes(type) || !SLUG.test(slug)) return notFound();
    const endpoint = { category: 'categories', tag: 'tags', author: 'authors' }[type] + '/' + slug;
    const res = await api(endpoint, query);
    if (res.status !== 200 || !res.body || !res.body[type]) return notFound(res.status);
    item = res.body[type];
    seo = res.body.seo || {};
    posts = res.body.data || [];
    pmeta = res.body.meta || {};
    heading = esc(item.name);
    intro = (type === 'author' ? item.bio : item.description)
      || ({ category: 'Articles in this category', tag: 'Articles on this topic', author: 'Articles by this author' }[type] + ' from the ' + T.site_name + ' team.');
    eyebrow = { category: 'Category', tag: 'Topic', author: 'Author' }[type];
    baseUrl = blogPath(item.url);
  } else if (ready) {
    const res = await api('posts', query);
    if (res.status !== 200 || !res.body || !Array.isArray(res.body.data)) return notFound(res.status);
    const site = await api('site', pageNo > 1 ? { page: pageNo } : {});
    seo = (site.body && site.body.data && site.body.data.blog_home_seo) || {};
    posts = res.body.data;
    pmeta = res.body.meta || {};
    heading = BLOG_TITLE; intro = DEFAULT_INTRO; eyebrow = 'Our blog'; baseUrl = '/blog';
  } else {
    // Not connected to the blog panel yet: friendly page, kept out of search results.
    seo = { robots: 'noindex, follow' };
    posts = []; pmeta = {};
    heading = BLOG_TITLE; intro = DEFAULT_INTRO; eyebrow = 'Our blog'; baseUrl = '/blog';
  }
  if (pageNo > 1 && !posts.length) return notFound();

  const cats = ready ? (((await api('categories')).body || {}).data || []) : [];
  const lastPage = parseInt(pmeta.last_page, 10) || 1;

  const meta = blogMeta(seo, intro, baseUrl + (pageNo > 1 ? '?page=' + pageNo : ''));
  if (pageNo > 1 && !seo.title) meta.title += ' – Page ' + pageNo;
  meta.crumbs = crumbsFrom(seo.breadcrumbs, type ? [['Home', '/'], ['Blog', '/blog'], [item.name, null]] : [['Home', '/'], ['Blog', null]]);
  const extra = [];
  if (pageNo > 1) extra.push('<link rel="prev" href="' + esc(sitePath(baseUrl + (pageNo > 2 ? '?page=' + (pageNo - 1) : ''))) + '">');
  if (pageNo < lastPage) extra.push('<link rel="next" href="' + esc(sitePath(baseUrl + '?page=' + (pageNo + 1))) + '">');
  meta.extra = extra.join('\n');

  const pill = (on) => 'rounded-full border px-4 py-2 font-display text-sm font-semibold transition '
    + (on ? 'border-ink-950 bg-ink-950 text-white' : 'border-ink-100 bg-white text-ink-900 shadow-card hover:border-signal hover:text-signal-600');
  let main = '<section class="bg-paper py-16 lg:py-24" aria-label="Articles">\n  <div class="wrap">\n';
  if (cats.length) {
    main += '<nav class="mb-10 flex flex-wrap gap-2.5" aria-label="Blog categories">'
      + '<a href="/blog" class="' + pill(!type) + '">All articles</a>';
    for (const c of cats) {
      if (!c.posts_count) continue;
      const on = type === 'category' && slug === c.slug;
      main += '<a href="' + esc(blogPath(c.url)) + '" class="' + pill(on) + '"' + (on ? ' aria-current="page"' : '') + '>' + esc(c.name) + '</a>';
    }
    main += '</nav>\n';
  }
  if (!posts.length) {
    main += '<div class="mx-auto max-w-2xl rounded-xl border border-dashed border-ink-200 bg-white px-6 py-14 text-center">'
      + '<span class="mx-auto grid h-14 w-14 place-items-center rounded-full bg-sun text-ink-950">' + T.icons.book + '</span>'
      + '<h2 class="h-md mt-5">Articles coming soon</h2>'
      + '<p class="mx-auto mt-3 max-w-md leading-relaxed text-ink-500">We\'re writing our first guides on TV faults and repairs. Got a problem with your TV right now? Our technicians can help today.</p>'
      + '<div class="mt-7 flex flex-wrap justify-center gap-3">'
      + '<a href="' + esc(T.phone_href) + '" class="btn btn-signal">' + T.icons.phone + 'Call ' + esc(T.phone_display) + '</a>'
      + '<a href="/services" class="btn btn-line">Our repair services ' + T.icons.arrow + '</a>'
      + '</div></div>\n';
  } else {
    main += '<div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3 lg:gap-7" data-stagger>' + posts.map((p) => card(p)).join('\n') + '</div>\n';
  }
  if (lastPage > 1) {
    main += '<nav class="mt-12 flex flex-wrap justify-center gap-2" aria-label="Blog pages">';
    for (let i = 1; i <= lastPage; i++) {
      main += '<a href="' + esc(baseUrl + (i > 1 ? '?page=' + i : '')) + '" class="grid h-11 min-w-[44px] place-items-center rounded-full border px-4 font-display font-semibold transition '
        + (i === pageNo ? 'border-ink-950 bg-ink-950 text-white' : 'border-ink-100 bg-white text-ink-900 hover:border-signal hover:text-signal-600') + '"'
        + (i === pageNo ? ' aria-current="page"' : '') + '>' + i + '</a>';
    }
    main += '</nav>\n';
  }
  main += '  </div>\n</section>';

  const hero = heroHtml(T.hero_list, {
    crumbs: meta.crumbs, eyebrow,
    title: heading + (pageNo > 1 ? ' <span class="text-ink-300">· Page ' + pageNo + '</span>' : ''),
    intro, image: T.img_hero,
  });
  return { status: 200, html: page({ meta, seo, hero, main, ctaBg: '#F3F5F9' }), ttl: ready ? 300 : 60 };
}

/* ---------------- single post ---------------- */
async function single(slug) {
  if (!configured() || !SLUG.test(slug)) return notFound();
  const res = await api('posts/' + slug);
  if (res.status === 200 && res.body && res.body.redirect) {
    const r = res.body.redirect;
    return { redirect: blogPath(r.url), code: [301, 302].includes(r.status_code | 0) ? r.status_code | 0 : 301 };
  }
  if (res.status !== 200 || !res.body || !res.body.data) return notFound(res.status);

  const post = res.body.data;
  const seo = post.seo || {};
  const related = res.body.related || [];
  const prev = res.body.previous || null;
  const next = res.body.next || null;
  const path = blogPath(post.url);
  const content = String(post.content || ''); // sanitised HTML from the blog panel

  const meta = blogMeta(seo, post.excerpt || '', path);
  meta.crumbs = crumbsFrom(seo.breadcrumbs, [['Home', '/'], ['Blog', '/blog'], [post.title, null]]);

  const fi = post.featured_image;
  const heroImg = fi
    ? '<img class="aspect-[4/3.2] w-full object-cover" src="' + esc(fi.url) + '" alt="' + esc(fi.alt || '') + '" fetchpriority="high" decoding="async"'
      + (fi.width ? ' width="' + (fi.width | 0) + '" height="' + (fi.height | 0) + '"' : '') + '>'
    : T.img_hero;

  let m = '<section class="bg-paper py-14 lg:py-20">\n  <div class="wrap">\n'
    + '<div class="mb-8 flex flex-wrap items-center gap-x-6 gap-y-2 text-sm text-ink-500">';
  if (post.author) {
    m += '<span class="inline-flex items-center gap-2">' + T.icons.user + 'By <a href="' + esc(blogPath(post.author.url)) + '" rel="author" class="font-semibold text-ink-950 underline decoration-sun decoration-2 underline-offset-4">' + esc(post.author.name) + '</a></span>';
  }
  m += '<span class="inline-flex items-center gap-2">' + T.icons.calendar + '<time datetime="' + esc(post.published_at || '') + '">' + esc(blogDate(post.published_at)) + '</time></span>';
  if (String(post.updated_at || '').slice(0, 10) > String(post.published_at || '').slice(0, 10)) {
    m += '<span>Updated <time datetime="' + esc(post.updated_at) + '">' + esc(blogDate(post.updated_at)) + '</time></span>';
  }
  if (post.reading_time) m += '<span class="inline-flex items-center gap-2">' + T.icons.clock + (post.reading_time | 0) + ' min read</span>';
  m += '</div>\n<div class="grid gap-10 lg:grid-cols-[minmax(0,1fr)_340px] lg:gap-12">\n'
    + '<article class="rounded-xl border border-ink-100 bg-white p-6 shadow-card sm:p-10 lg:p-12">';
  if (fi && fi.caption) m += '<p class="mb-6 text-sm text-ink-500">' + esc(fi.caption) + '</p>';
  m += '<div class="prose-blog">\n' + content + '\n</div>';

  if (Array.isArray(post.faq) && post.faq.length) {
    m += '<section class="mt-12" aria-labelledby="post-faq"><h2 id="post-faq" class="h-md mb-5">Frequently asked questions</h2>'
      + '<div class="border-t border-ink-200" data-accordion>'
      + post.faq.map((f, i) => '<details class="acc"' + (i === 0 ? ' open' : '') + '><summary><span>' + esc(f.question) + '</span><span class="acc-icon">' + T.icons.plus + '</span></summary>'
        + '<div class="acc-body"><div>' + esc(f.answer) + '</div></div></details>').join('')
      + '</div></section>';
  }
  if (Array.isArray(post.tags) && post.tags.length) {
    m += '<div class="mt-10 flex flex-wrap gap-2 border-t border-ink-100 pt-6">'
      + post.tags.map((t) => '<a href="' + esc(blogPath(t.url)) + '" class="rounded-full bg-paper px-3.5 py-1.5 text-sm font-medium text-ink-800 transition hover:bg-signal hover:text-white">#' + esc(t.name) + '</a>').join('')
      + '</div>';
  }
  if (post.author) {
    const a = post.author;
    m += '<div class="mt-8 flex gap-4 rounded-xl bg-paper p-5">'
      + (a.avatar
        ? '<img src="' + esc(a.avatar) + '" alt="' + esc(a.name) + '" width="60" height="60" loading="lazy" class="h-[60px] w-[60px] shrink-0 rounded-full object-cover">'
        : '<span class="grid h-[60px] w-[60px] shrink-0 place-items-center rounded-full bg-ink-950 text-white">' + T.icons.user_lg + '</span>')
      + '<div><p class="text-sm text-ink-500">Written by</p>'
      + '<a class="font-display font-bold text-ink-950 hover:text-signal-600" href="' + esc(blogPath(a.url)) + '">' + esc(a.name) + '</a>'
      + (a.job_title ? '<p class="text-sm text-ink-500">' + esc(a.job_title) + '</p>' : '')
      + (a.bio ? '<p class="mt-2 text-sm leading-relaxed text-ink-600">' + esc(a.bio) + '</p>' : '')
      + '</div></div>';
  }
  if (prev || next) {
    m += '<nav class="mt-8 grid gap-3 md:grid-cols-2" aria-label="More articles"><div>'
      + (prev ? '<a href="' + esc(blogPath(prev.url)) + '" rel="prev" class="block h-full rounded-xl border border-ink-100 p-4 font-display font-semibold text-ink-950 transition hover:border-signal"><small class="mb-1 block font-sans font-medium text-ink-500">&larr; Previous article</small>' + esc(prev.title) + '</a>' : '')
      + '</div><div>'
      + (next ? '<a href="' + esc(blogPath(next.url)) + '" rel="next" class="block h-full rounded-xl border border-ink-100 p-4 text-right font-display font-semibold text-ink-950 transition hover:border-signal"><small class="mb-1 block font-sans font-medium text-ink-500">Next article &rarr;</small>' + esc(next.title) + '</a>' : '')
      + '</div></nav>';
  }
  m += '</article>\n<aside class="flex flex-col gap-5 lg:sticky lg:top-28 lg:self-start">\n' + T.sidebar_call;
  const toc = (post.toc || []).filter((h) => (h.level | 0) <= 3);
  if ((post.toc || []).length > 1) {
    m += '<nav class="rounded-xl border border-ink-100 bg-white p-5" aria-labelledby="toc-heading"><p id="toc-heading" class="label mb-3 !text-ink-950">In this article</p>'
      + toc.map((h) => '<a class="block border-l-2 border-ink-100 py-1.5 text-sm leading-snug text-ink-600 transition hover:border-signal hover:text-signal-600 '
        + ((h.level | 0) === 3 ? 'pl-7 text-[13px]' : 'pl-3.5') + '" href="' + esc(path + '#' + h.id) + '">' + esc(h.text) + '</a>').join('')
      + '</nav>';
  }
  m += T.sidebar_services + '\n</aside>\n</div>\n  </div>\n</section>';

  if (related.length) {
    m += '\n<section class="bg-white py-16 lg:py-20" aria-labelledby="related-title"><div class="wrap">'
      + '<span class="chip">Keep reading</span><h2 id="related-title" class="h-md mt-4">Related articles</h2>'
      + '<div class="mt-8 grid gap-6 md:grid-cols-2 lg:grid-cols-3" data-stagger>' + related.map((p) => card(p, 'h3')).join('\n') + '</div>'
      + '</div></section>';
  }

  const hero = heroHtml(T.hero_post, {
    crumbs: meta.crumbs,
    eyebrow: (post.category && post.category.name) || 'Blog',
    title: esc(post.title),
    intro: post.excerpt || '',
    image: heroImg,
  });
  return { status: 200, html: page({ meta, seo, hero, main: m, ctaBg: related.length ? '#ffffff' : '#F3F5F9' }), ttl: 300 };
}

function notFound(status = 404) {
  return { status: status === 404 ? 404 : 503, html: T.page404, ttl: 60 };
}

/* ---------------- sitemap + webhook ---------------- */
async function sitemap(res) {
  const empty = '<?xml version="1.0" encoding="UTF-8"?>\n<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"></urlset>\n';
  res.setHeader('Content-Type', 'application/xml; charset=UTF-8');
  res.setHeader('X-Robots-Tag', 'noindex');
  if (!configured()) { res.setHeader('Cache-Control', 'public, s-maxage=300'); return res.end(empty); }
  try {
    const r = await fetch(CFG.api + '/sitemap.xml', { headers: { 'X-Site-Key': CFG.key }, signal: AbortSignal.timeout(10000) });
    const xml = await r.text();
    if (r.status === 200 && xml.includes('<urlset')) {
      res.setHeader('Cache-Control', 'public, s-maxage=600, stale-while-revalidate=86400');
      return res.end(xml);
    }
  } catch (e) { /* fall through */ }
  res.statusCode = 503;
  res.setHeader('Retry-After', '600');
  res.setHeader('Cache-Control', 'no-store');
  return res.end();
}

async function webhook(req, res) {
  res.setHeader('Content-Type', 'application/json');
  res.setHeader('X-Robots-Tag', 'noindex');
  res.setHeader('Cache-Control', 'no-store');
  if (req.method !== 'POST') { res.statusCode = 405; res.setHeader('Allow', 'POST'); return res.end('{"ok":false}'); }
  const chunks = [];
  for await (const c of req) chunks.push(Buffer.from(c));
  const body = Buffer.concat(chunks);
  const sent = String(req.headers['x-blog-signature'] || '');
  const expected = 'sha256=' + crypto.createHmac('sha256', CFG.secret).update(body).digest('hex');
  const ok = CFG.secret !== '' && !CFG.secret.startsWith('PASTE_') && sent.length === expected.length
    && crypto.timingSafeEqual(Buffer.from(sent), Buffer.from(expected));
  if (!ok) { res.statusCode = 401; return res.end('{"ok":false,"error":"bad signature"}'); }
  const cleared = mem.size;
  mem.clear();
  return res.end(JSON.stringify({ ok: true, cleared }));
}

/* ---------------- entry ---------------- */
module.exports = async function handler(req, res) {
  const u = new URL(req.url || '/', 'http://localhost');
  const q = u.searchParams;
  let route = q.get('route') || '';
  let type = (q.get('type') || '').toLowerCase();
  let slug = (q.get('slug') || '').toLowerCase().replace(/^\/+|\/+$/g, '');
  // Also understand the original path, in case the platform passes it through unchanged.
  if (!route && !slug && u.pathname !== '/api/blog') {
    let mm;
    if (u.pathname === '/blog-sitemap.xml') route = 'sitemap';
    else if (u.pathname === '/blog-webhook') route = 'webhook';
    else if ((mm = u.pathname.match(/^\/blog\/(category|tag|author)\/([^/]+)\/?$/))) { type = mm[1]; slug = mm[2]; }
    else if ((mm = u.pathname.match(/^\/blog\/([^/]+)\/?$/))) slug = mm[1];
  }
  if (route === 'sitemap') return sitemap(res);
  if (route === 'webhook') return webhook(req, res);

  const pageNo = Math.max(1, parseInt(q.get('page') || '1', 10) || 1);
  let out;
  try {
    out = (slug && !type) ? await single(slug) : await listing(type, slug, pageNo);
  } catch (e) {
    console.error('[blog]', e);
    out = notFound(503);
  }
  if (out.redirect) {
    res.statusCode = out.code;
    res.setHeader('Location', out.redirect);
    res.setHeader('Cache-Control', 'public, s-maxage=300');
    return res.end();
  }
  res.statusCode = out.status;
  res.setHeader('Content-Type', 'text/html; charset=utf-8');
  if (out.status === 503) {
    res.setHeader('Retry-After', '600');
    res.setHeader('Cache-Control', 'no-store');
  } else {
    res.setHeader('Cache-Control', 'public, max-age=0, s-maxage=' + out.ttl + ', stale-while-revalidate=86400');
  }
  return res.end(out.html);
};
