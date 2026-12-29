<?php
/**
 * Admin: analyses list.
 *
 * @package AATech
 * @license MIT
 */

declare(strict_types=1);

$ctx = require __DIR__ . '/../../src/web_init.php';
$t   = $ctx['t'];
$auth = $ctx['auth'];
$auth->requireLogin('login.php');

$filter = null;
if (isset($_GET['risk']) && in_array($_GET['risk'], ['high', 'medium', 'low'], true)) {
    $filter = (string) $_GET['risk'];
}

$analysisRepo = new \AATech\Repository\AnalysisRepository($ctx['db']);

\AATech\View::render('admin/submissions', [
    'layout'    => 'admin_layout',
    't'         => $t,
    'config'    => $ctx['config'],
    'adminUser' => $auth->user(),
    'active'    => 'submissions',
    'pageTitle' => $t->get('admin.submissions.title'),
    'rows'      => $analysisRepo->recent(100, $filter),
    'filter'    => $filter,
]);
