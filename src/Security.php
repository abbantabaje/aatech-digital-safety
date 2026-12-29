<?php
/**
 * Security helpers: response headers, IP pseudonymisation, safe tokens,
 * escaping and generic helpers shared across the application.
 *
 * @package AATech
 * @license MIT
 */

declare(strict_types=1);

namespace AATech;

final class Security
{
    /**
     * Send hardened HTTP security headers. Safe to call on every web request.
     */
    public static function sendHeaders(): void
    {
        if (headers_sent()) {
            return;
        }

        header('X-Content-Type-Options: nosniff');
        header('X-Frame-Options: DENY');
        header('Referrer-Policy: strict-origin-when-cross-origin');
        header('Permissions-Policy: geolocation=(), microphone=(), camera=(), payment=()');
        header('Cross-Origin-Opener-Policy: same-origin');
        header('X-Permitted-Cross-Domain-Policies: none');
        // Content Security Policy: only self-hosted assets, no inline scripts.
        header(
            "Content-Security-Policy: default-src 'self'; " .
            "script-src 'self'; style-src 'self'; img-src 'self' data:; " .
            "font-src 'self'; connect-src 'self'; form-action 'self'; " .
            "base-uri 'self'; frame-ancestors 'none'; object-src 'none'"
        );
    }

    /**
     * Pseudonymise an IP address so raw IPs are never stored (privacy).
     * Returns a hex HMAC-like digest using the configured salt.
     */
    public static function hashIp(?string $ip, string $salt): string
    {
        $ip = $ip ?? '0.0.0.0';

        return hash_hmac('sha256', $ip, $salt);
    }

    /** Cryptographically strong URL-safe token. */
    public static function randomToken(int $bytes = 32): string
    {
        return bin2hex(random_bytes($bytes));
    }

    /** Short public reference code, e.g. "AAT-7F3K9Q2X". */
    public static function publicReference(): string
    {
        $alphabet = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        $code     = '';
        for ($i = 0; $i < 8; $i++) {
            $code .= $alphabet[random_int(0, strlen($alphabet) - 1)];
        }

        return 'AAT-' . $code;
    }

    /** HTML-escape output. */
    public static function e(?string $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    /** Normalise and validate an incoming IP address. */
    public static function clientIp(array $server): string
    {
        $ip = $server['REMOTE_ADDR'] ?? '';
        if (filter_var($ip, FILTER_VALIDATE_IP) === false) {
            return '0.0.0.0';
        }

        return $ip;
    }
}
