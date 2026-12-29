<?php
/**
 * AATech Digital Safety and Literacy Platform - lightweight test runner.
 *
 * Runs every case file in tests/cases/*.php. Each case file must `return` an
 * associative array of  "description" => callable.  Each callable asserts its
 * behaviour with the Assert helpers below and throws on failure.
 *
 * Usage:  php tests/run.php
 *
 * @package AATech\Tests
 * @license MIT
 */

declare(strict_types=1);

$GLOBALS['AATECH_TEST_CONFIG'] = require __DIR__ . '/../src/bootstrap.php';

/** Thrown to mark a test as skipped (e.g. database not reachable). */
final class SkippedTest extends \RuntimeException
{
}

/**
 * Minimal assertion helpers. Each throws \RuntimeException with a message on
 * failure so the runner can report it.
 */
final class Assert
{
    /** Mark the current test as skipped with a reason. */
    public static function skip(string $reason): never
    {
        throw new SkippedTest($reason);
    }

    public static function true(mixed $cond, string $msg = 'expected value to be truthy'): void
    {
        if ($cond !== true && $cond !== 1 && $cond !== '1') {
            throw new RuntimeException($msg . ' (got ' . self::describe($cond) . ')');
        }
    }

    public static function false(mixed $cond, string $msg = 'expected value to be falsy'): void
    {
        if ($cond !== false && $cond !== 0 && $cond !== null) {
            throw new RuntimeException($msg . ' (got ' . self::describe($cond) . ')');
        }
    }

    public static function same(mixed $expected, mixed $actual, string $msg = ''): void
    {
        if ($expected !== $actual) {
            throw new RuntimeException(
                ($msg !== '' ? $msg . ': ' : '')
                . 'expected ' . self::describe($expected) . ' but got ' . self::describe($actual)
            );
        }
    }

    /** @param array<int|string,mixed> $haystack */
    public static function contains(mixed $needle, array $haystack, string $msg = ''): void
    {
        if (!in_array($needle, $haystack, true)) {
            throw new RuntimeException(
                ($msg !== '' ? $msg . ': ' : '')
                . 'expected collection to contain ' . self::describe($needle)
            );
        }
    }

    /** @param array<int|string,mixed> $haystack */
    public static function notContains(mixed $needle, array $haystack, string $msg = ''): void
    {
        if (in_array($needle, $haystack, true)) {
            throw new RuntimeException(
                ($msg !== '' ? $msg . ': ' : '')
                . 'expected collection NOT to contain ' . self::describe($needle)
            );
        }
    }

    public static function strContains(string $needle, string $haystack, string $msg = ''): void
    {
        if (!str_contains($haystack, $needle)) {
            throw new RuntimeException(
                ($msg !== '' ? $msg . ': ' : '')
                . 'expected string to contain "' . $needle . '"'
            );
        }
    }

    public static function matches(string $pattern, string $subject, string $msg = ''): void
    {
        if (preg_match($pattern, $subject) !== 1) {
            throw new RuntimeException(
                ($msg !== '' ? $msg . ': ' : '')
                . 'string "' . $subject . '" did not match ' . $pattern
            );
        }
    }

    public static function greaterThan(int|float $limit, int|float $actual, string $msg = ''): void
    {
        if (!($actual > $limit)) {
            throw new RuntimeException(
                ($msg !== '' ? $msg . ': ' : '')
                . 'expected value greater than ' . $limit . ' but got ' . $actual
            );
        }
    }

    public static function between(int|float $min, int|float $max, int|float $actual, string $msg = ''): void
    {
        if ($actual < $min || $actual > $max) {
            throw new RuntimeException(
                ($msg !== '' ? $msg . ': ' : '')
                . 'expected value between ' . $min . ' and ' . $max . ' but got ' . $actual
            );
        }
    }

    public static function count(int $expected, array $list, string $msg = ''): void
    {
        if (count($list) !== $expected) {
            throw new RuntimeException(
                ($msg !== '' ? $msg . ': ' : '')
                . 'expected ' . $expected . ' item(s) but got ' . count($list)
            );
        }
    }

    private static function describe(mixed $v): string
    {
        if (is_bool($v)) {
            return $v ? 'true' : 'false';
        }
        if ($v === null) {
            return 'null';
        }
        if (is_string($v)) {
            return '"' . (strlen($v) > 80 ? substr($v, 0, 77) . '...' : $v) . '"';
        }
        if (is_array($v)) {
            return 'array(' . count($v) . ')';
        }

        return (string) $v;
    }
}

// ---------------------------------------------------------------------------
// Runner
// ---------------------------------------------------------------------------
$cases = glob(__DIR__ . '/cases/*.php') ?: [];
sort($cases);

$only = $argv[1] ?? null;

$totalPass = 0;
$totalFail = 0;
$totalSkip = 0;
$failures  = [];
$started   = microtime(true);

echo "AATech Digital Safety and Literacy Platform - test suite\n";
echo str_repeat('=', 60) . "\n";

foreach ($cases as $file) {
    $group = basename($file, '.php');
    if ($only !== null && stripos($group, $only) === false) {
        continue;
    }

    /** @var array<string,callable> $tests */
    $tests = require $file;
    if (!is_array($tests)) {
        continue;
    }

    echo "\n" . $group . "\n";
    $groupPass = 0;
    $groupFail = 0;
    $groupSkip = 0;

    foreach ($tests as $label => $fn) {
        try {
            $fn();
            $groupPass++;
            $totalPass++;
            echo "  [PASS] " . $label . "\n";
        } catch (SkippedTest $e) {
            $groupSkip++;
            $totalSkip++;
            echo "  [SKIP] " . $label . "  (" . $e->getMessage() . ")\n";
        } catch (\Throwable $e) {
            $groupFail++;
            $totalFail++;
            $failures[] = $group . ' :: ' . $label . ' :: ' . $e->getMessage();
            echo "  [FAIL] " . $label . "\n";
            echo "         -> " . $e->getMessage() . "\n";
        }
    }

    echo sprintf("  %d passed, %d failed, %d skipped\n", $groupPass, $groupFail, $groupSkip);
}

$elapsed = round((microtime(true) - $started) * 1000);

echo "\n" . str_repeat('=', 60) . "\n";
echo sprintf("TOTAL: %d passed, %d failed, %d skipped  (%d ms)\n", $totalPass, $totalFail, $totalSkip, $elapsed);

if ($failures !== []) {
    echo "\nFailures:\n";
    foreach ($failures as $f) {
        echo '  - ' . $f . "\n";
    }
    exit(1);
}

echo "\nAll tests passed.\n";
exit(0);
