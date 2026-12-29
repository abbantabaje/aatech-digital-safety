<?php
/**
 * AATech Digital Safety and Literacy Platform
 * Application configuration.
 *
 * Loads variables from the project ".env" file (if present) and exposes them
 * as a single configuration array. No third-party dependency is required.
 *
 * @package AATech
 * @license MIT
 */

declare(strict_types=1);

/**
 * Very small .env parser.
 *
 * Supports KEY=value, quoted values, # comments and blank lines. Existing
 * environment variables always take precedence over file values.
 */
function aatech_load_env(string $path): void
{
    if (!is_readable($path)) {
        return;
    }

    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if ($lines === false) {
        return;
    }

    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#')) {
            continue;
        }
        if (!str_contains($line, '=')) {
            continue;
        }
        [$key, $value] = explode('=', $line, 2);
        $key   = trim($key);
        $value = trim($value);

        // Strip surrounding quotes.
        if (strlen($value) >= 2) {
            $first = $value[0];
            $last  = $value[strlen($value) - 1];
            if (($first === '"' && $last === '"') || ($first === "'" && $last === "'")) {
                $value = substr($value, 1, -1);
            }
        }

        if ($key !== '' && getenv($key) === false) {
            putenv("$key=$value");
            $_ENV[$key] = $value;
        }
    }
}

/**
 * Read a configuration value from the environment with a default fallback.
 */
function aatech_env(string $key, mixed $default = null): mixed
{
    $value = getenv($key);
    if ($value === false || $value === '') {
        return $default;
    }

    return match (strtolower((string) $value)) {
        'true', '(true)'   => true,
        'false', '(false)' => false,
        'null', '(null)'   => null,
        default            => $value,
    };
}

$rootDir = dirname(__DIR__);

// Load .env from outside the web root if available, else inside the project.
aatech_load_env($rootDir . '/.env');

$aiProvider = strtolower((string) aatech_env('AI_PROVIDER', 'openai'));
$aiApiKey   = (string) aatech_env('AI_API_KEY', '');
$aiEnabled  = (bool) aatech_env('AI_ENABLED', false);

// Determine whether a *genuine* AI provider is usable. We never pretend an
// unconfigured provider is working.
$aiConfigured = $aiEnabled && $aiApiKey !== '';

date_default_timezone_set((string) aatech_env('APP_TIMEZONE', 'Africa/Lagos'));

return [
    'app' => [
        'name'     => (string) aatech_env('APP_NAME', 'AATech Digital Safety and Literacy Platform'),
        'env'      => (string) aatech_env('APP_ENV', 'production'),
        'debug'    => (bool) aatech_env('APP_DEBUG', false),
        'url'      => rtrim((string) aatech_env('APP_URL', 'http://localhost:8080'), '/'),
        'timezone' => (string) aatech_env('APP_TIMEZONE', 'Africa/Lagos'),
        'root'     => $rootDir,
        'key'      => (string) aatech_env('APP_KEY', 'insecure-dev-key-change-me'),
    ],
    'database' => [
        'host'    => (string) aatech_env('DB_HOST', '127.0.0.1'),
        'port'    => (int) aatech_env('DB_PORT', 3306),
        'name'    => (string) aatech_env('DB_NAME', 'aatech_safety'),
        'user'    => (string) aatech_env('DB_USER', 'root'),
        'pass'    => (string) aatech_env('DB_PASS', ''),
        'charset' => (string) aatech_env('DB_CHARSET', 'utf8mb4'),
    ],
    'ai' => [
        'enabled'     => $aiEnabled,
        'configured'  => $aiConfigured,
        'provider'    => $aiProvider,
        'api_key'     => $aiApiKey,
        'model'       => (string) aatech_env('AI_MODEL', 'gpt-4o-mini'),
        'base_url'    => rtrim((string) aatech_env('AI_BASE_URL', 'https://api.openai.com/v1'), '/'),
        'timeout'     => (int) aatech_env('AI_TIMEOUT', 25),
        'max_tokens'  => (int) aatech_env('AI_MAX_TOKENS', 900),
        'temperature' => (float) aatech_env('AI_TEMPERATURE', 0.2),
    ],
    'security' => [
        'session_name'     => (string) aatech_env('SESSION_NAME', 'aat_ds_sid'),
        'session_lifetime' => (int) aatech_env('SESSION_LIFETIME', 7200),
        'ip_salt'          => (string) aatech_env('IP_SALT', 'insecure-dev-ip-salt'),
        'rate_limit_window' => (int) aatech_env('RATE_LIMIT_WINDOW', 600),
        'rate_limit_max'    => (int) aatech_env('RATE_LIMIT_MAX', 20),
        'max_message_length' => (int) aatech_env('MAX_MESSAGE_LENGTH', 6000),
    ],
    'admin' => [
        'username' => (string) aatech_env('ADMIN_USERNAME', 'admin'),
        'password' => (string) aatech_env('ADMIN_PASSWORD', ''),
        'email'    => (string) aatech_env('ADMIN_EMAIL', 'aatechsolutionltd@gmail.com'),
    ],
];
