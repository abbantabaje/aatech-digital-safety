<?php
/**
 * About page.
 *
 * @package AATech
 * @license MIT
 */

declare(strict_types=1);

$ctx = require __DIR__ . '/../src/web_init.php';
$t   = $ctx['t'];

\AATech\View::render('page', [
    't'            => $t,
    'config'       => $ctx['config'],
    'title'        => $t->get('about.title'),
    'body'         => $t->get('about.body'),
    'contactEmail' => 'aatechsolutionltd@gmail.com',
    'pageTitle'    => $t->get('about.title'),
    'active'       => 'about',
]);
