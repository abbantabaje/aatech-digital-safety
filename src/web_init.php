<?php
/**
 * Shared web request initialisation.
 *
 * Returns a context array used by the public and admin entry scripts. This file
 * lives outside the web root so it can never be requested directly.
 *
 * @package AATech
 * @license MIT
 */

declare(strict_types=1);

/** @var array<string,mixed> $config */
$config = require __DIR__ . '/bootstrap.php';

\AATech\Security::sendHeaders();
\AATech\Session::start($config);

// Resolve the requested language (?lang=) with session memory and a default.
if (isset($_GET['lang'])) {
    $requested = \AATech\I18n::normalise((string) $_GET['lang']);
    $_SESSION['lang'] = $requested;
}
$locale = \AATech\I18n::normalise((string) ($_SESSION['lang'] ?? 'en'));

$t        = \AATech\I18n::boot($locale);
$db       = \AATech\Database::fromConfig($config['database']);
$provider = \AATech\AI\ProviderFactory::make($config['ai']);
$analyzer = new \AATech\Analyzer($provider);
$auth     = new \AATech\Auth($db);

return [
    'config'   => $config,
    't'        => $t,
    'db'       => $db,
    'provider' => $provider,
    'analyzer' => $analyzer,
    'auth'     => $auth,
    'rateLimiter' => new \AATech\RateLimiter($db),
];
