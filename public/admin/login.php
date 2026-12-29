<?php
/**
 * Admin sign-in.
 *
 * @package AATech
 * @license MIT
 */

declare(strict_types=1);

$ctx = require __DIR__ . '/../../src/web_init.php';
$t   = $ctx['t'];
$auth = $ctx['auth'];

if ($auth->check()) {
    header('Location: index.php');
    exit;
}

$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    \AATech\Csrf::assertValid($_POST['_token'] ?? null);

    $ipHash = \AATech\Security::hashIp(\AATech\Security::clientIp($_SERVER), $ctx['config']['security']['ip_salt']);
    $limit  = $ctx['rateLimiter']->hit('login', $ipHash, 10, 900);

    if (!$limit['allowed']) {
        $error = $t->get('admin.login.rate');
    } else {
        $username = (string) ($_POST['username'] ?? '');
        $password = (string) ($_POST['password'] ?? '');
        $result   = $auth->attempt($username, $password, $ipHash);

        if ($result['ok']) {
            (new \AATech\Repository\AuditRepository($ctx['db']))
                ->log((int) $_SESSION['admin_id'], 'login', 'admin', null, null, $ipHash);
            header('Location: index.php');
            exit;
        }
        $error = $t->get('admin.login.error');
    }
}

// Standalone page (not wrapped in the admin layout).
$csrfField = \AATech\Csrf::field();
require AATECH_ROOT . '/templates/admin/login.php';
