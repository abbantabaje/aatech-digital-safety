<?php
/**
 * Router for the PHP built-in development server.
 *
 * Usage: php -S 127.0.0.1:8080 -t public public/router.php
 *
 * @package AATech
 * @license MIT
 */

declare(strict_types=1);

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$file = __DIR__ . $path;

// Serve real files (CSS, JS, images) directly.
if ($path !== '/' && is_file($file)) {
    return false;
}

// Directory requests -> index.php
if (is_dir($file) && is_file(rtrim($file, '/') . '/index.php')) {
    require rtrim($file, '/') . '/index.php';

    return true;
}

if ($path === '/' || $path === '') {
    require __DIR__ . '/index.php';

    return true;
}

// Unknown path -> 404.
http_response_code(404);
require __DIR__ . '/index.php';
