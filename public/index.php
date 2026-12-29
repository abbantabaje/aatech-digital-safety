<?php
/**
 * Public home page.
 *
 * @package AATech
 * @license MIT
 */

declare(strict_types=1);

try {
    /** @var array<string,mixed> $ctx */
    $ctx = require __DIR__ . '/../src/web_init.php';
} catch (Throwable $e) {
    http_response_code(500);
    echo 'Service temporarily unavailable.';
    exit;
}

$t        = $ctx['t'];
$config   = $ctx['config'];
$db       = $ctx['db'];
$provider = $ctx['provider'];

try {
    $resources = new \AATech\Repository\ResourceRepository($db);
    $lessons   = $resources->published();
} catch (Throwable $e) {
    $lessons = [];
}

\AATech\View::render('home', [
    't'            => $t,
    'config'       => $config,
    'lessons'      => $lessons,
    'aiConfigured' => $provider->isConfigured(),
    'pageTitle'    => $t->get('nav.home'),
    'active'       => 'home',
]);
