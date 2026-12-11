<?php
/*
 * POST /blog-webhook: called by the blog panel when a post is published, updated or deleted.
 * Verifies the HMAC signature, then clears the local blog cache so changes show immediately.
 * Set the panel's webhook URL for this website to: https://ledtvrepairservice.in/blog-webhook
 */
require_once __DIR__ . '/includes/bootstrap.php';
require_once INC . '/blog/client.php';

header('Content-Type: application/json');
header('X-Robots-Tag: noindex');

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    echo '{"ok":false}';
    exit;
}

$secret = (string) blog_config()['webhook_secret'];
$body = (string) file_get_contents('php://input');
$sent = (string) ($_SERVER['HTTP_X_BLOG_SIGNATURE'] ?? '');
$expected = 'sha256=' . hash_hmac('sha256', $body, $secret);

if ($secret === '' || strpos($secret, 'PASTE_') === 0 || !hash_equals($expected, $sent)) {
    http_response_code(401);
    echo '{"ok":false,"error":"bad signature"}';
    exit;
}

echo json_encode(['ok' => true, 'cleared' => blog_flush_cache() + (@unlink(blog_config()['cache_dir'] . '/sitemap.xml') ? 1 : 0)]);
