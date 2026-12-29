<?php
/**
 * Admin: single analysis detail.
 *
 * @package AATech
 * @license MIT
 */

declare(strict_types=1);

$ctx = require __DIR__ . '/../../src/web_init.php';
$t   = $ctx['t'];
$auth = $ctx['auth'];
$auth->requireLogin('login.php');

$analysisRepo = new \AATech\Repository\AnalysisRepository($ctx['db']);
$id = (int) ($_GET['id'] ?? 0);
$analysis = $id > 0 ? $ctx['db']->fetchOne('SELECT * FROM analyses WHERE id = :id', ['id' => $id]) : null;

if ($analysis === null) {
    http_response_code(404);
    \AATech\View::render('error', [
        'layout' => 'admin_layout', 't' => $t, 'config' => $ctx['config'], 'adminUser' => $auth->user(),
        'active' => 'submissions', 'code' => '404', 'message' => $t->get('error.404.body'),
        'pageTitle' => $t->get('error.404.title'),
    ]);
    exit;
}

\AATech\View::render('admin/submission', [
    'layout'    => 'admin_layout',
    't'         => $t,
    'config'    => $ctx['config'],
    'adminUser' => $auth->user(),
    'active'    => 'submissions',
    'pageTitle' => $t->get('admin.detail.title'),
    'analysis'  => $analysis,
    'signals'   => $analysisRepo->signalsFor($id),
]);
