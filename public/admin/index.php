<?php
/**
 * Admin dashboard.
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
$resourceRepo = new \AATech\Repository\ResourceRepository($ctx['db']);
$stats        = $analysisRepo->stats();

\AATech\View::render('admin/dashboard', [
    'layout'        => 'admin_layout',
    't'             => $t,
    'config'        => $ctx['config'],
    'adminUser'     => $auth->user(),
    'active'        => 'dashboard',
    'pageTitle'     => $t->get('admin.dashboard.title'),
    'stats'         => $stats,
    'recent'        => $analysisRepo->recent(12),
    'topSignals'    => $analysisRepo->topSignals(8),
    'volume'        => $analysisRepo->dailyVolume(14),
    'aiConfigured'  => $ctx['provider']->isConfigured(),
    'aiProvider'    => $ctx['provider']->name(),
    'aiModel'       => $ctx['provider']->model(),
    'resourceCount' => $resourceRepo->countPublished(),
]);
