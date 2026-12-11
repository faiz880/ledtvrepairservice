<?php
/**
 * LOCAL DEVELOPMENT ONLY — mirrors the .htaccess rules for PHP's built-in server:
 *   php -S localhost:8080 router.php
 * Apache ignores this file (and .htaccess blocks it from the web).
 */
$uri  = rawurldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
$root = __DIR__;

if (preg_match('#^/(config|includes|storage|src|node_modules|vendor)(/|$)#', $uri) || preg_match('#/\.#', $uri)) {
    http_response_code(403); exit('Forbidden');
}
if ($uri !== '/' && is_file($root . $uri) && !str_ends_with($uri, '.php')) {
    return false; // static file
}
if (str_ends_with($uri, '.php') && $uri !== '/404.php') {
    header('Location: ' . (substr($uri, 0, -4) === '/index' ? '/' : substr($uri, 0, -4)), true, 301); exit;
}
if ($uri !== '/' && str_ends_with($uri, '/')) {
    header('Location: ' . rtrim($uri, '/'), true, 301); exit;
}

if ($uri === '/blogs') { header('Location: /blog', true, 301); exit; }
$routes = [
    '#^/$#' => 'index.php',
    '#^/sitemap\.xml$#' => 'sitemap.php',
    '#^/blog$#' => 'blogs.php',
    '#^/blog/(category|tag|author)/([a-z0-9-]+)$#' => 'blogs.php',
    '#^/blog/([a-z0-9-]+)$#' => 'blog.php',
    '#^/blog-sitemap\.xml$#' => 'blog-sitemap.php',
    '#^/blog-webhook$#' => 'blog-webhook.php',
    '#^/service-areas$#' => 'areas.php',
    '#^/services/([a-z0-9-]+)$#' => 'service.php',
    '#^/led-tv-repair-([a-z0-9-]+)$#' => 'area.php',
];
foreach ($routes as $re => $file) {
    if (preg_match($re, $uri, $m)) {
        if (isset($m[2])) { $_GET['type'] = $m[1]; $_GET['slug'] = $m[2]; } elseif (isset($m[1])) $_GET['slug'] = $m[1];
        chdir($root);
        require $root . '/' . $file;
        return true;
    }
}
if (preg_match('#^/([a-z0-9-]+)$#', $uri, $m) && is_file("$root/{$m[1]}.php") && !in_array($m[1], ['router', 'service', 'area', 'areas', 'sitemap', 'index', 'blog', 'blogs', 'blog-sitemap', 'blog-webhook'], true)) {
    require "$root/{$m[1]}.php";
    return true;
}
http_response_code(404);
require $root . '/404.php';
