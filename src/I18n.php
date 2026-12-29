<?php
/**
 * Minimal internationalisation (English / Hausa).
 *
 * @package AATech
 * @license MIT
 */

declare(strict_types=1);

namespace AATech;

final class I18n
{
    public const SUPPORTED = ['en', 'ha'];
    public const LOCALE_NAMES = ['en' => 'English', 'ha' => 'Hausa'];

    /** @var array<string,string> */
    private array $strings = [];

    private function __construct(private string $locale)
    {
        $this->load($locale);
    }

    public static function boot(?string $locale): self
    {
        $locale = self::normalise($locale);
        $instance = new self($locale);
        $instance->persist($locale);

        return $instance;
    }

    public static function normalise(?string $locale): string
    {
        $locale = strtolower(substr((string) $locale, 0, 2));

        return in_array($locale, self::SUPPORTED, true) ? $locale : 'en';
    }

    private function persist(string $locale): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            $_SESSION['lang'] = $locale;
        }
    }

    private function load(string $locale): void
    {
        $file = AATECH_ROOT . '/lang/' . $locale . '.php';
        $fallback = AATECH_ROOT . '/lang/en.php';

        $primary = is_file($file) ? require $file : [];
        $base    = is_file($fallback) ? require $fallback : [];

        // Fallback to English for any missing key.
        $this->strings = array_merge($base, $primary);
        if ($locale === 'en') {
            $this->strings = $base;
        }
    }

    public function locale(): string
    {
        return $this->locale;
    }

    public function isRtl(): bool
    {
        return false; // Hausa (Latin script) is left-to-right.
    }

    /** @param array<string,string|int> $replace */
    public function get(string $key, array $replace = []): string
    {
        $text = $this->strings[$key] ?? $key;
        foreach ($replace as $k => $v) {
            $text = str_replace(':' . $k, (string) $v, $text);
        }

        return $text;
    }

    public function has(string $key): bool
    {
        return array_key_exists($key, $this->strings);
    }

    /** Build a language switch URL preserving the current path and query. */
    public static function switchUrl(string $locale): string
    {
        $path  = $_SERVER['SCRIPT_NAME'] ?? '/';
        $query = $_GET;
        $query['lang'] = $locale;

        return $path . '?' . http_build_query($query);
    }
}
