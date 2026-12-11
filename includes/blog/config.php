<?php
/*
 * Central Blog Panel connection for ledtvrepairservice.in (Unique TV Repair).
 * Keep this file private: it holds the secret API key (server-side only, never printed).
 * includes/ is blocked from the web by .htaccess, so this file and the cache are never served.
 *
 * To go live:
 *   1. Blog panel → /admin → Websites → add "Unique TV Repair", domain https://ledtvrepairservice.in
 *   2. Create an API key for it and paste the sk_live_… key below.
 *   3. Set the website's webhook URL to https://ledtvrepairservice.in/blog-webhook
 *      and paste the same webhook secret below.
 * Until a key is pasted, /blog shows a "coming soon" page that search engines are told not to index.
 */
return [
    // This website's own address. Posts are only shown if the API key belongs to this website.
    'site_url'       => 'https://ledtvrepairservice.in',

    // Blog panel API (no trailing slash)
    'api_url'        => 'https://subtle-papayawhip-hornet-83.hostingersite.com/api/v1',

    // Secret key from: Blog panel → /admin → Websites → Unique TV Repair → API keys
    'api_key'        => 'PASTE_SK_LIVE_KEY_HERE',

    // Same value as "Webhook secret" on the website in the blog panel (lets the panel clear this cache on publish)
    'webhook_secret' => 'PASTE_WEBHOOK_SECRET_HERE',

    // Cache API responses on this server (seconds). Pages stay up from cache even if the panel is down.
    'cache_ttl'      => 600,
    'cache_dir'      => __DIR__ . '/cache',

    'per_page'       => 9,
];
