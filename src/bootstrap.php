<?php
/**
 * AATech Digital Safety and Literacy Platform - application bootstrap.
 *
 * Loads configuration, registers the PSR-4 style autoloader, configures error
 * handling, and prepares the session and security headers for web requests.
 *
 * @package AATech
 * @license MIT
 */

declare(strict_types=1);

if (defined('AATECH_BOOTSTRAPPED')) {
    return $GLOBALS['AATECH_CONFIG'];
}
define('AATECH_BOOTSTRAPPED', true);

define('AATECH_ROOT', dirname(__DIR__));
define('AATECH_SRC', AATECH_ROOT . '/src');
define('AATECH_STORAGE', AATECH_ROOT . '/storage');

/** @var array<string,mixed> $config */
$config = require AATECH_ROOT . '/config/config.php';
$GLOBALS['AATECH_CONFIG'] = $config;

// ---------------------------------------------------------------------------
// PSR-4 autoloader for the AATech\ namespace.
// ---------------------------------------------------------------------------
spl_autoload_register(static function (string $class): void {
    $prefix = 'AATech\\';
    if (!str_starts_with($class, $prefix)) {
        return;
    }
    $relative = substr($class, strlen($prefix));
    $file     = AATECH_SRC . '/' . str_replace('\\', '/', $relative) . '.php';
    if (is_file($file)) {
        require $file;
    }
});

// Composer autoloader (optional - used when `composer install` has been run).
if (is_file(AATECH_ROOT . '/vendor/autoload.php')) {
    require AATECH_ROOT . '/vendor/autoload.php';
}

// ---------------------------------------------------------------------------
// Error handling.
// ---------------------------------------------------------------------------
error_reporting(E_ALL);
ini_set('display_errors', $config['app']['debug'] ? '1' : '0');
ini_set('log_errors', '1');
ini_set('error_log', AATECH_STORAGE . '/logs/php-error.log');

if (!is_dir(AATECH_STORAGE . '/logs')) {
    @mkdir(AATECH_STORAGE . '/logs', 0775, true);
}

return $config;
