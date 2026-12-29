<?php
/**
 * Admin: resources list + actions.
 *
 * @package AATech
 * @license MIT
 */

declare(strict_types=1);

$ctx = require __DIR__ . '/../../src/web_init.php';
$t   = $ctx['t'];
$auth = $ctx['auth'];
$auth->requireLogin('login.php');

$repo  = new \AATech\Repository\ResourceRepository($ctx['db']);
$audit = new \AATech\Repository\AuditRepository($ctx['db']);
$ipHash = \AATech\Security::hashIp(\AATech\Security::clientIp($_SERVER), $ctx['config']['security']['ip_salt']);

$flash = \AATech\Session::flash('admin_flash');
$flashType = \AATech\Session::flash('admin_flash_type') ?? 'success';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    \AATech\Csrf::assertValid($_POST['_token'] ?? null);
    $action = (string) ($_POST['action'] ?? '');
    $id     = (int) ($_POST['id'] ?? 0);
    $userId = (int) $auth->user()['id'];

    if ($action === 'delete' && $id > 0) {
        $repo->delete($id);
        $audit->log($userId, 'resource.delete', 'resource', (string) $id, null, $ipHash);
        \AATech\Session::flash('admin_flash', $t->get('admin.resources.deleted'));
        \AATech\Session::flash('admin_flash_type', 'success');
    } elseif ($action === 'toggle' && $id > 0) {
        $current = $repo->find($id);
        if ($current !== null) {
            $repo->setPublished($id, !((int) $current['is_published'] === 1));
            $audit->log($userId, 'resource.toggle', 'resource', (string) $id, null, $ipHash);
        }
        \AATech\Session::flash('admin_flash', $t->get('admin.resources.saved'));
        \AATech\Session::flash('admin_flash_type', 'success');
    }

    header('Location: resources.php');
    exit;
}

\AATech\View::render('admin/resources', [
    'layout'    => 'admin_layout',
    't'         => $t,
    'config'    => $ctx['config'],
    'adminUser' => $auth->user(),
    'active'    => 'resources',
    'pageTitle' => $t->get('admin.resources.title'),
    'rows'      => $repo->all(),
    'flash'     => $flash,
    'flashType' => $flashType,
]);
