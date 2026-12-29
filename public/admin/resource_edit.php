<?php
/**
 * Admin: create / edit a resource.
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
$userId = (int) $auth->user()['id'];

$id = (int) ($_GET['id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    \AATech\Csrf::assertValid($_POST['_token'] ?? null);

    $id = (int) ($_POST['id'] ?? 0);
    $slug = strtolower(trim((string) ($_POST['slug'] ?? '')));
    $slug = preg_replace('/[^a-z0-9]+/', '-', $slug) ?? '';
    $slug = trim($slug, '-');

    $data = [
        'slug'            => $slug,
        'category'        => trim((string) ($_POST['category'] ?? 'general')) ?: 'general',
        'icon'            => trim((string) ($_POST['icon'] ?? 'book')) ?: 'book',
        'title_en'        => trim((string) ($_POST['title_en'] ?? '')),
        'title_ha'        => trim((string) ($_POST['title_ha'] ?? '')),
        'summary_en'      => trim((string) ($_POST['summary_en'] ?? '')),
        'summary_ha'      => trim((string) ($_POST['summary_ha'] ?? '')),
        'body_en'         => trim((string) ($_POST['body_en'] ?? '')),
        'body_ha'         => trim((string) ($_POST['body_ha'] ?? '')),
        'reading_minutes' => max(1, min(60, (int) ($_POST['reading_minutes'] ?? 3))),
        'sort_order'      => (int) ($_POST['sort_order'] ?? 0),
        'is_published'    => !empty($_POST['is_published']) ? 1 : 0,
    ];

    $ok = $slug !== '' && $data['title_en'] !== '' && $data['title_ha'] !== ''
        && $data['body_en'] !== '' && $data['body_ha'] !== '';

    if ($ok) {
        if ($id > 0) {
            $repo->update($id, $data);
            $audit->log($userId, 'resource.update', 'resource', (string) $id, $data['slug'], $ipHash);
        } else {
            $id = $repo->create($data);
            $audit->log($userId, 'resource.create', 'resource', (string) $id, $data['slug'], $ipHash);
        }
        \AATech\Session::flash('admin_flash', $t->get('admin.resources.saved'));
        \AATech\Session::flash('admin_flash_type', 'success');
        header('Location: resources.php');
        exit;
    }

    // Fall through to re-render the form with submitted values.
    $item = ['id' => $id] + $data;
    $isNew = $id === 0;
} else {
    if ($id > 0) {
        $existing = $repo->find($id);
        $item = $existing ?? ['id' => 0];
        $isNew = $existing === null;
    } else {
        $item = [
            'id' => 0, 'slug' => '', 'category' => 'general', 'icon' => 'book',
            'title_en' => '', 'title_ha' => '', 'summary_en' => '', 'summary_ha' => '',
            'body_en' => '', 'body_ha' => '', 'reading_minutes' => 3, 'sort_order' => 0, 'is_published' => 1,
        ];
        $isNew = true;
    }
}

\AATech\View::render('admin/resource_form', [
    'layout'    => 'admin_layout',
    't'         => $t,
    'config'    => $ctx['config'],
    'adminUser' => $auth->user(),
    'active'    => 'resources',
    'pageTitle' => $isNew ? $t->get('admin.resources.new') : $t->get('admin.resources.edit'),
    'item'      => $item,
    'isNew'     => $isNew,
    'csrfField' => \AATech\Csrf::field(),
]);
