<?php
/**
 * Cross-Site Request Forgery (CSRF) protection.
 *
 * @package AATech
 * @license MIT
 */

declare(strict_types=1);

namespace AATech;

final class Csrf
{
    private const KEY = '_csrf_token';

    public static function token(): string
    {
        if (empty($_SESSION[self::KEY])) {
            $_SESSION[self::KEY] = Security::randomToken(32);
        }

        return (string) $_SESSION[self::KEY];
    }

    public static function field(): string
    {
        return '<input type="hidden" name="_token" value="' . Security::e(self::token()) . '">';
    }

    public static function validate(?string $token): bool
    {
        if (empty($_SESSION[self::KEY]) || $token === null || $token === '') {
            return false;
        }

        return hash_equals((string) $_SESSION[self::KEY], $token);
    }

    /** Abort the request with HTTP 419 when the token is missing/invalid. */
    public static function assertValid(?string $token): void
    {
        if (!self::validate($token)) {
            http_response_code(419);
            header('Content-Type: text/plain; charset=utf-8');
            echo 'Security token expired or invalid. Please reload the page and try again.';
            exit;
        }
    }
}
