<?php
/**
 * Language switch: stores the choice and returns to the referring page.
 *
 * @package AATech
 * @license MIT
 */

declare(strict_types=1);

$ctx   = require __DIR__ . '/../src/web_init.php';
$lang  = \AATech\I18n::normalise((string) ($_GET['lang'] ?? 'en'));
$_SESSION['lang'] = $lang;

$referer = $_SERVER['HTTP_REFERER'] ?? 'index.php';
// Only allow same-site redirects.
$host = parse_url($referer, PHP_URL_HOST);
if ($host !== null && $host !== ($_SERVER['HTTP_HOST'] ?? '')) {
    $referer = 'index.php';
}
// Strip a previous lang parameter to avoid loops.
$referer = preg_replace('/([?&])lang=[^&]*&?/', '$1', $referer) ?? $referer;
$referer = rtrim($referer, '?&');

header('Location: ' . ($referer !== '' ? $referer : 'index.php'));
exit;
