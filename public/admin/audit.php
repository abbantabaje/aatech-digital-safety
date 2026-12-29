<?php
/**
 * Admin: activity log.
 *
 * @package AATech
 * @license MIT
 */

declare(strict_types=1);

$ctx = require __DIR__ . '/../../src/web_init.php';
$t   = $ctx['t'];
$auth = $ctx['auth'];
$auth->requireLogin('login.php');

$audit = new \AATech\Repository\AuditRepository($ctx['db']);

\AATech\View::render('admin/audit', [
    'layout'    => 'admin_layout',
    't'         => $t,
    'config'    => $ctx['config'],
    'adminUser' => $auth->user(),
    'active'    => 'audit',
    'pageTitle' => $t->get('admin.audit.title'),
    'rows'      => $audit->recent(50),
]);
