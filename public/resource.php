<?php
/**
 * Single educational resource.
 *
 * @package AATech
 * @license MIT
 */

declare(strict_types=1);

$ctx = require __DIR__ . '/../src/web_init.php';
$t   = $ctx['t'];

$resources = new \AATech\Repository\ResourceRepository($ctx['db']);
$slug      = (string) ($_GET['slug'] ?? '');
$resource  = $slug !== '' ? $resources->findBySlug($slug) : null;

if ($resource === null) {
    http_response_code(404);
    \AATech\View::render('error', [
        't' => $t, 'config' => $ctx['config'], 'code' => '404',
        'message' => $t->get('error.404.body'), 'pageTitle' => $t->get('error.404.title'), 'active' => 'resources',
    ]);
    exit;
}

$title = $t->locale() === 'ha' ? (string) $resource['title_ha'] : (string) $resource['title_en'];
$body  = $t->locale() === 'ha' ? (string) $resource['body_ha'] : (string) $resource['body_en'];

\AATech\View::render('resource', [
    't'         => $t,
    'config'    => $ctx['config'],
    'resource'  => $resource,
    'title'     => $title,
    'body'      => $body,
    'pageTitle' => $title,
    'active'    => 'resources',
]);
