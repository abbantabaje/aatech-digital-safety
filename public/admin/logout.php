<?php
/**
 * Admin: logout.
 *
 * @package AATech
 * @license MIT
 */

declare(strict_types=1);

$ctx = require __DIR__ . '/../../src/web_init.php';

$ipHash = \AATech\Security::hashIp(\AATech\Security::clientIp($_SERVER), $ctx['config']['security']['ip_salt']);
$user = $ctx['auth']->user();
if ($user !== null) {
    (new \AATech\Repository\AuditRepository($ctx['db']))
        ->log((int) $user['id'], 'logout', 'admin', null, null, $ipHash);
}
$ctx['auth']->logout();

header('Location: login.php');
exit;
