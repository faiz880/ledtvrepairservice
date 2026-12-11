# Unique TV Repair — ledtvrepairservice.in

Core PHP + Tailwind CSS website for a doorstep LED / LCD / Smart TV repair service in Greater Noida West.

## Structure

```
index.php            Homepage
services.php         All services          -> /services
service.php          One service           -> /services/{slug}
areas.php            Service areas list    -> /service-areas
area.php             Area landing page     -> /led-tv-repair-{slug}
about.php, gallery.php, contact.php, privacy-policy.php, terms.php, 404.php
sitemap.php          Dynamic XML sitemap   -> /sitemap.xml
robots.txt, site.webmanifest, favicon.ico, .htaccess

config/business.php  Name, phone, WhatsApp, email, address, hours, socials, brands,
                     optional claims, testimonials, mail settings   <- edit this first
config/services.php  Services and their content
config/areas.php     Service areas
config/faqs.php      Homepage FAQs
config/seo.php       Titles / descriptions for fixed pages
config/images.php    Image library (file, size, alt text)

includes/            bootstrap (helpers, SEO, schema, CSRF), header, footer, icons,
                     enquiry (form validation + delivery), partials/
assets/              css/app.css (built), js/main.js, js/vendor (GSAP), fonts, images
src/input.css        Tailwind source
storage/             Enquiry CSV backup (blocked from the web)
router.php           Local dev router only (php -S). Blocked on Apache.
```

## Local development

```
npm install
npm run build:css            # or: npm run watch:css
php -S localhost:8080 router.php
```

Rebuild CSS after changing classes in any PHP file.

## Deploying to Vercel (static HTML/CSS/JS)

The PHP files are the editable source. `npm run build` turns them into a plain HTML/CSS/JS site in `dist/`:

```
npm install
npm run build
```

Then commit and push. Vercel (project imported from GitHub, default settings, Root Directory empty)
redeploys on every push. The top-level `vercel.json` tells Vercel to skip installing and building
(Vercel has no PHP) and to serve the prebuilt `dist/` folder, with the blog function in `api/`.
Always run `npm run build` before pushing, or the live site will not change.

What `dist/` contains:
- one `.html` file per page (clean URLs like `/about` and `/services/tv-screen-repair` are set up in `vercel.json`), `404.html`, `sitemap.xml`, `robots.txt` and `assets/`
- redirects for old `.html` / `.php` addresses and security headers are in the top-level `vercel.json`
- the blog function lives in the top-level `api/blog.js` (not in `dist/`, so nothing private is ever public); it renders the blog (`/blog`, posts, categories, `/blog-sitemap.xml`, `/blog-webhook`)

Differences from the PHP version:
- **Contact form:** no server or email account. It checks the form and opens WhatsApp (to the number in `config/business.php`) with the enquiry filled in; the customer presses send.
- **"Open now" badges** are worked out in the visitor's browser using the shop hours and time zone in `config/business.php`.

### Blog on Vercel
In Vercel → Project → Settings → Environment Variables add:
- `BLOG_API_KEY`: this website's `sk_live_…` key from the blog panel (until it is set, `/blog` shows "Articles coming soon" and is hidden from Google)
- `BLOG_WEBHOOK_SECRET`: the webhook secret from the blog panel
- `BLOG_API_URL`: only if the panel moves to a different address

Redeploy after adding them. In the blog panel set this website's webhook URL to `https://ledtvrepairservice.in/blog-webhook`.
Blog pages are cached by Vercel for up to 5 minutes, so a new or edited post can take up to 5 minutes to appear.

### Domain
In Vercel → Project → Settings → Domains add `ledtvrepairservice.in` and `www.ledtvrepairservice.in` (set www to redirect to the main domain), then update the DNS records at your domain registrar as Vercel shows.

## Deploying (Apache / shared hosting)

Upload everything **except** `node_modules/`, `src/`, `package*.json`, `tailwind.config.js`
and `router.php` (they are blocked by `.htaccess` anyway). Requirements: PHP 8.1+,
`mod_rewrite`. The `.htaccess` forces HTTPS + non-www, removes `.php` from URLs and
301-redirects the old `.html` URLs to the new clean URLs.

### Enquiry form

The contact form now opens WhatsApp with the enquiry filled in (on both the PHP and the Vercel version),
so it needs no mail setup. `includes/enquiry.php` still holds the brand and problem lists the form uses.

## Information that is hidden until you confirm it

The previous website showed these figures, but they could not be verified, so they are
switched off in `config/business.php` (`claims` and `testimonials`). Set `show => true` only
if they are accurate:

- 8+ years of experience, 10,000+ customers, 90-day warranty (now shown; from the live site)
- 90-day warranty on parts and labour
- 4.8 rating / 620+ reviews (never added to schema markup)
- Customer testimonials (add real reviews, with permission, to `testimonials.items`)

Also check: `geo` coordinates (left empty) and the social media URLs.
