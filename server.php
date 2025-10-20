<?php

/**
 * Laravel - A PHP Framework For Web Artisans
 *
 * @package  Laravel
 * @author   Taylor Otwell <taylor@laravel.com>
 */

$uri = urldecode(
    parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH)
);

// This file allows us to emulate Apache's "mod_rewrite" functionality from the
// built-in PHP web server. This provides a convenient way to test a Laravel
// application without having installed a "real" web server software here.
//
// The original check looked for files under __DIR__.'/public'.$uri. In some
// environments (Windows + WAMP) the router may accidentally treat application
// routes as static files if a matching path exists under `public/` (for
// example when a directory like public/orders exists). To avoid this and
// always let Laravel handle non-file requests, ensure we only return false for
// existing files. Use realpath to normalize paths.
$publicPath = realpath(__DIR__ . '/public');
$requested = $publicPath . $uri;
// Only treat the request as a static file when it's a regular file.
// Directories (e.g., public/orders) should NOT be treated as static because
// they would cause the built-in server to return a 404 for clean routes.
if ($uri !== '/' && is_file($requested) && strpos(realpath($requested), $publicPath) === 0) {
    return false;
}

require_once __DIR__.'/public/index.php';
