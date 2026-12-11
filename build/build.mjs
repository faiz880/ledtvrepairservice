/*
 * Static build for Vercel:  npm run build   →  dist/
 *
 * The PHP files stay the editable source. This script:
 *   1. starts PHP's built-in server on the project (router.php),
 *   2. saves every page as plain HTML (/about → dist/about.html, / → dist/index.html, …),
 *   3. copies assets, favicon, manifest, robots.txt and the generated sitemap.xml,
 *   4. exports the blog page shell for the Vercel blog function (dist/api/),
 *   5. writes dist/vercel.json (clean URLs, redirects, security headers, blog routes).
 * Deploy the dist folder (see README.md → "Deploying to Vercel").
 *
 * PHP: uses $PHP_BIN, else C:/xampp/php/php.exe if present, else "php" on PATH.
 */
import { spawn, execFileSync } from 'node:child_process';
import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const ROOT = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..');
const DIST = path.join(ROOT, 'dist');
const PORT = 8790 + Math.floor(Math.random() * 100);
const BASE = `http://127.0.0.1:${PORT}`;
const PHP = process.env.PHP_BIN || (fs.existsSync('C:/xampp/php/php.exe') ? 'C:/xampp/php/php.exe' : 'php');

const log = (...a) => console.log('[build]', ...a);
const fail = (msg) => { console.error('[build] ERROR:', msg); process.exitCode = 1; };

function emptyDir(dir) {
  // Only ever clears the project's own dist/ folder.
  if (path.resolve(dir) !== DIST) throw new Error('refusing to clear ' + dir);
  fs.rmSync(DIST, { recursive: true, force: true });
  fs.mkdirSync(DIST, { recursive: true });
}
function write(rel, data) {
  const f = path.join(DIST, rel);
  fs.mkdirSync(path.dirname(f), { recursive: true });
  fs.writeFileSync(f, data);
}
function copyDir(src, dest, skip = () => false) {
  for (const e of fs.readdirSync(src, { withFileTypes: true })) {
    const s = path.join(src, e.name), d = path.join(dest, e.name);
    if (skip(s, e)) continue;
    if (e.isDirectory()) { fs.mkdirSync(d, { recursive: true }); copyDir(s, d, skip); }
    else fs.copyFileSync(s, d);
  }
}

async function waitForServer() {
  for (let i = 0; i < 60; i++) {
    try { await fetch(BASE + '/robots.txt'); return; } catch { await new Promise((r) => setTimeout(r, 150)); }
  }
  throw new Error('PHP server did not start (is PHP installed? set PHP_BIN)');
}

const PHP_PROBLEM = /(<b>)?(Warning|Notice|Deprecated|Fatal error|Parse error)(<\/b>)?:\s/;

async function main() {
  if (process.env.VERCEL) {
    // Vercel has no PHP. The site is built on your computer and committed in dist/.
    console.error('\n[build] This project is deployed from the prebuilt "dist" folder.\n'
      + '[build] vercel.json in the project folder already tells Vercel to skip this step; if you see this,\n'
      + '[build] clear any Build Command override in Vercel → Settings → Build and Deployment, and leave Root Directory empty.\n');
    process.exit(1);
  }
  try {
    execFileSync(PHP, ['-v'], { stdio: 'ignore' });
  } catch {
    throw new Error(`PHP not found ("${PHP}"). Install PHP or set PHP_BIN to php.exe, e.g. C:/xampp/php/php.exe`);
  }
  emptyDir(DIST);
  const server = spawn(PHP, ['-S', `127.0.0.1:${PORT}`, 'router.php'], { cwd: ROOT, stdio: ['ignore', 'ignore', 'pipe'] });
  let serverErr = '';
  server.stderr.on('data', (d) => { serverErr += d; });
  try {
    await waitForServer();

    // ---- 1. pages: everything in the sitemap + every internal link found on those pages ----
    const sitemap = await (await fetch(BASE + '/sitemap.xml')).text();
    const queue = [...sitemap.matchAll(/<loc>([^<]+)<\/loc>/g)].map((m) => new URL(m[1]).pathname.replace(/\/$/, '') || '/');
    const seen = new Set();
    const skipPath = (p) => p.startsWith('/blog') || p.startsWith('/assets/') || /\.[a-z0-9]+$/i.test(p);
    let pages = 0;
    while (queue.length) {
      const p = queue.shift();
      if (seen.has(p) || skipPath(p)) continue;
      seen.add(p);
      const r = await fetch(BASE + p, { redirect: 'manual' });
      if (r.status !== 200) { fail(`${p} returned ${r.status}`); continue; }
      const html = await r.text();
      if (PHP_PROBLEM.test(html)) fail(`${p} contains a PHP warning/error`);
      write(p === '/' ? 'index.html' : p.slice(1) + '.html', html);
      pages++;
      for (const m of html.matchAll(/href="(\/[^"#?]*)/g)) {
        const link = m[1].replace(/\/$/, '') || '/';
        if (!seen.has(link) && !skipPath(link)) queue.push(link);
      }
    }
    log(`${pages} pages saved as HTML`);

    // ---- 2. 404 page ----
    const nf = await fetch(BASE + '/this-page-does-not-exist-404');
    write('404.html', await nf.text());

    // ---- 3. static files ----
    copyDir(path.join(ROOT, 'assets'), path.join(DIST, 'assets'));
    for (const f of ['favicon.ico', 'site.webmanifest', 'robots.txt']) fs.copyFileSync(path.join(ROOT, f), path.join(DIST, f));
    write('sitemap.xml', sitemap);
  } finally {
    server.kill();
  }

  // ---- 4. blog function + its page shell ----
  const tpl = execFileSync(PHP, [path.join(ROOT, 'includes/blog/template.php')], { cwd: ROOT, encoding: 'utf8', maxBuffer: 32 * 1024 * 1024 });
  const T = JSON.parse(tpl);
  if (PHP_PROBLEM.test(tpl)) fail('blog template contains a PHP warning/error');
  const keys = T.keys || {};
  delete T.keys;
  // The function lives in the project's top-level api/ folder (Vercel serves only dist/ as public files,
  // so nothing private may go inside dist/). keys.json is git-ignored: on Vercel set BLOG_API_KEY instead.
  const API = path.join(ROOT, 'api');
  fs.rmSync(path.join(API, '_blog'), { recursive: true, force: true });
  fs.mkdirSync(path.join(API, '_blog'), { recursive: true });
  fs.copyFileSync(path.join(ROOT, 'vercel', 'api', 'blog.js'), path.join(API, 'blog.js'));
  fs.writeFileSync(path.join(API, '_blog', 'template.json'), JSON.stringify(T));
  fs.writeFileSync(path.join(API, '_blog', 'keys.json'), JSON.stringify(keys));
  log('blog function exported to api/ (key ' + (keys.api_key ? 'in api/_blog/keys.json, not committed' : 'NOT set') + '; on Vercel set BLOG_API_KEY)');

  // ---- 5. vercel.json ----
  const csp = [
    "default-src 'self'",
    "img-src 'self' data: https:", // blog posts can include images from the panel or elsewhere
    "script-src 'self'",
    "style-src 'self' 'unsafe-inline'",
    "font-src 'self'",
    'frame-src https://www.google.com https://www.youtube.com https://www.youtube-nocookie.com https://player.vimeo.com',
    "connect-src 'self'",
    "form-action 'self' https://wa.me",
    "base-uri 'self'",
    "frame-ancestors 'self'",
  ].join('; ');
  const vercel = {
    $schema: 'https://openapi.vercel.sh/vercel.json',
    cleanUrls: true,
    trailingSlash: false,
    functions: { 'api/blog.js': { maxDuration: 15 } },
    redirects: [
      { source: '/index\\.php', destination: '/', permanent: true },
      { source: '/index\\.html', destination: '/', permanent: true },
      { source: '/services/backlight-repair(\\.html)?', destination: '/services/tv-backlight-repair', permanent: true },
      { source: '/services/motherboard-repair(\\.html)?', destination: '/services/tv-motherboard-repair', permanent: true },
      { source: '/services/screen-repair(\\.html)?', destination: '/services/tv-screen-repair', permanent: true },
      { source: '/testimonials(\\.html)?', destination: '/about', permanent: true },
      { source: '/blogs', destination: '/blog', permanent: true },
      { source: '/blog\\.php', destination: '/blog', permanent: true },
      { source: '/blogs\\.php', destination: '/blog', permanent: true },
      { source: '/areas', destination: '/service-areas', permanent: true },
      { source: '/:file([a-z0-9-]+)\\.php', destination: '/:file', permanent: true },
      { source: '/services/:file([a-z0-9-]+)\\.php', destination: '/services/:file', permanent: true },
    ],
    rewrites: [
      { source: '/blog', destination: '/api/blog' },
      { source: '/blog/:type(category|tag|author)/:slug', destination: '/api/blog?type=:type&slug=:slug' },
      { source: '/blog/:slug', destination: '/api/blog?slug=:slug' },
      { source: '/blog-sitemap.xml', destination: '/api/blog?route=sitemap' },
      { source: '/blog-webhook', destination: '/api/blog?route=webhook' },
    ],
    headers: [
      {
        source: '/(.*)',
        headers: [
          { key: 'Content-Security-Policy', value: csp },
          { key: 'X-Content-Type-Options', value: 'nosniff' },
          { key: 'X-Frame-Options', value: 'SAMEORIGIN' },
          { key: 'Referrer-Policy', value: 'strict-origin-when-cross-origin' },
          { key: 'Permissions-Policy', value: 'camera=(), microphone=(), geolocation=()' },
          { key: 'Strict-Transport-Security', value: 'max-age=31536000; includeSubDomains' },
        ],
      },
      { source: '/assets/(.*)', headers: [{ key: 'Cache-Control', value: 'public, max-age=31536000, immutable' }] },
      { source: '/sitemap.xml', headers: [{ key: 'Cache-Control', value: 'public, max-age=3600' }] },
    ],
  };
  // Top-level vercel.json: Vercel skips install/build (it has no PHP) and serves the prebuilt dist/ folder.
  const top = Object.assign({
    $schema: vercel.$schema,
    framework: null,
    installCommand: 'echo "Prebuilt site: nothing to install"',
    buildCommand: 'echo "Prebuilt site in dist/ (run npm run build on your computer before pushing)"',
    outputDirectory: 'dist',
  }, vercel);
  fs.writeFileSync(path.join(ROOT, 'vercel.json'), JSON.stringify(top, null, 2) + '\n');
  write('README.txt', 'Unique TV Repair: generated by "npm run build" from the PHP source. Do not edit these files by hand.\n');

  const files = [];
  (function walk(d) { for (const e of fs.readdirSync(d, { withFileTypes: true })) { const f = path.join(d, e.name); e.isDirectory() ? walk(f) : files.push(f); } })(DIST);
  const size = files.reduce((t, f) => t + fs.statSync(f).size, 0);
  log(`dist/ ready: ${files.length} files, ${(size / 1048576).toFixed(1)} MB`);
  if (serverErr && /Fatal|Parse error/.test(serverErr)) fail('PHP server reported errors:\n' + serverErr);
}

main().catch((e) => { fail(e.stack || e.message); });
