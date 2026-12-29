<?php
/**
 * Database-backed rate limiter tests.
 *
 * @package AATech\Tests
 * @license MIT
 */

declare(strict_types=1);

use AATech\Database;
use AATech\RateLimiter;

$db = static function (): Database {
    static $connection = null;
    if ($connection instanceof Database) {
        return $connection;
    }
    try {
        Database::reset();
        $connection = Database::fromConfig($GLOBALS['AATECH_TEST_CONFIG']['database']);
        $connection->pdo();
    } catch (\Throwable $e) {
        Assert::skip('database not reachable: ' . $e->getMessage());
    }

    return $connection;
};

return [

    'allows requests up to the limit' => function () use ($db): void {
        $limiter = new RateLimiter($db());
        $bucket  = 'test_' . bin2hex(random_bytes(6));
        $key     = hash('sha256', 'tester');

        for ($i = 1; $i <= 3; $i++) {
            $r = $limiter->hit($bucket, $key, 3, 60);
            Assert::true($r['allowed'], "request {$i} should be allowed");
            Assert::same($i, $r['hits']);
        }

        $db()->execute('DELETE FROM rate_limits WHERE bucket = :b', ['b' => $bucket]);
    },

    'blocks requests beyond the limit' => function () use ($db): void {
        $limiter = new RateLimiter($db());
        $bucket  = 'test_' . bin2hex(random_bytes(6));
        $key     = hash('sha256', 'tester');

        for ($i = 0; $i < 2; $i++) {
            $limiter->hit($bucket, $key, 2, 60);
        }
        $r = $limiter->hit($bucket, $key, 2, 60);

        Assert::false($r['allowed'], 'third request must be blocked');
        Assert::greaterThan(0, $r['retry_after'], 'a retry hint should be provided');

        $db()->execute('DELETE FROM rate_limits WHERE bucket = :b', ['b' => $bucket]);
    },

    'separate keys are limited independently' => function () use ($db): void {
        $limiter = new RateLimiter($db());
        $bucket  = 'test_' . bin2hex(random_bytes(6));

        for ($i = 0; $i < 2; $i++) {
            $limiter->hit($bucket, hash('sha256', 'user-a'), 2, 60);
        }
        $blocked = $limiter->hit($bucket, hash('sha256', 'user-a'), 2, 60);
        $fresh   = $limiter->hit($bucket, hash('sha256', 'user-b'), 2, 60);

        Assert::false($blocked['allowed'], 'user-a is over its limit');
        Assert::true($fresh['allowed'], 'user-b is unaffected');

        $db()->execute('DELETE FROM rate_limits WHERE bucket = :b', ['b' => $bucket]);
    },
];
