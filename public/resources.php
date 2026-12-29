<?php
/**
 * Educational resources list.
 *
 * @package AATech
 * @license MIT
 */

declare(strict_types=1);

$ctx = require __DIR__ . '/../src/web_init.php';
$t   = $ctx['t'];

$resources = new \AATech\Repository\ResourceRepository($ctx['db']);
$lessons   = $resources->published();

\AATech\View::render('resources', [
    't'         => $t,
    'config'    => $ctx['config'],
    'lessons'   => $lessons,
    'pageTitle' => $t->get('resources.title'),
    'active'    => 'resources',
]);
