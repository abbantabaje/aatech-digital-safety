<?php
/**
 * Live-database integration tests (MySQL/MariaDB).
 *
 * These tests are skipped automatically when the database is not reachable so
 * the suite still gives useful signal on a machine without MySQL.
 *
 * @package AATech\Tests
 * @license MIT
 */

declare(strict_types=1);

use AATech\AI\NullProvider;
use AATech\Analyzer;
use AATech\Database;
use AATech\I18n;
use AATech\Repository\AnalysisRepository;
use AATech\Security;

/** @return Database */
$db = static function (): Database {
    static $connection = null;
    if ($connection instanceof Database) {
        return $connection;
    }

    $config = $GLOBALS['AATECH_TEST_CONFIG']['database'];
    try {
        Database::reset();
        $connection = Database::fromConfig($config);
        $connection->pdo();
    } catch (\Throwable $e) {
        Assert::skip('database not reachable: ' . $e->getMessage());
    }

    return $connection;
};

return [

    'all schema tables exist' => function () use ($db): void {
        $tables = array_column(
            $db()->fetchAll('SHOW TABLES'),
            'Tables_in_' . $GLOBALS['AATECH_TEST_CONFIG']['database']['name']
        );
        foreach (['admin_users', 'analyses', 'analysis_signals', 'resources', 'settings', 'rate_limits', 'audit_log'] as $t) {
            Assert::contains($t, $tables, "missing table {$t}");
        }
    },

    'seed loaded six bilingual resources' => function () use ($db): void {
        $row = $db()->fetchOne('SELECT COUNT(*) AS c FROM resources');
        Assert::same(6, (int) $row['c']);
        $both = $db()->fetchOne("SELECT COUNT(*) AS c FROM resources WHERE title_en <> '' AND title_ha <> ''");
        Assert::same(6, (int) $both['c'], 'every resource must have English and Hausa text');
    },

    'an administrator account exists' => function () use ($db): void {
        $row = $db()->fetchOne("SELECT COUNT(*) AS c FROM admin_users WHERE username = 'admin'");
        Assert::greaterThan(0, (int) $row['c']);
    },

    'the stored admin password is a bcrypt hash (never plaintext)' => function () use ($db): void {
        $row = $db()->fetchOne("SELECT password_hash FROM admin_users WHERE username = 'admin'");
        Assert::matches('/^\$2y\$/', (string) $row['password_hash']);
    },

    'saving an analysis does NOT store the raw message by default (privacy)' => function () use ($db): void {
        $t        = I18n::boot('en');
        $analyzer = new Analyzer(new NullProvider());
        $repo     = new AnalysisRepository($db(), false); // raw storage disabled

        $reference = Security::publicReference();
        $message   = 'PRIVACY TEST: send your OTP to gtbank-secure-login.com now, ' . $reference;
        $result    = $analyzer->analyze($message, 'en', $t);

        $repo->save($message, $result, [
            'reference' => $reference,
            'lang'      => 'en',
            'ip_hash'   => Security::hashIp('10.0.0.9', $GLOBALS['AATECH_TEST_CONFIG']['security']['ip_salt']),
            'store_raw' => false,
        ]);

        $row = $repo->findByReference($reference);
        Assert::same(0, (int) $row['raw_stored'], 'raw content must not be stored by default');
        Assert::same(null, $row['raw_content'], 'raw column must be NULL by default');
        Assert::same(hash('sha256', $message), $row['content_sha256'], 'only the hash is kept');
    },

    'saved signals preserve the heuristic vs ai distinction' => function () use ($db): void {
        $t        = I18n::boot('en');
        $analyzer = new Analyzer(new NullProvider());
        $repo     = new AnalysisRepository($db(), false);

        $reference = Security::publicReference();
        $result    = $analyzer->analyze('You have won! Send your PIN and OTP immediately.', 'en', $t);
        $repo->save('You have won! Send your PIN and OTP immediately.', $result, ['reference' => $reference]);

        $row = $repo->findByReference($reference);
        $signals = $repo->signalsFor((int) $row['id']);
        Assert::greaterThan(0, count($signals));
        foreach ($signals as $signal) {
            Assert::contains($signal['source'], ['heuristic', 'ai']);
        }
    },

    'dashboard statistics reflect stored analyses' => function () use ($db): void {
        $repo  = new AnalysisRepository($db(), false);
        $stats = $repo->stats();
        Assert::greaterThan(0, $stats['total'], 'at least the analyses written above should be counted');
        Assert::true(isset($stats['high']) && isset($stats['scams']));
    },

    'the raw message is stored ONLY when explicitly opted in' => function () use ($db): void {
        $t        = I18n::boot('en');
        $analyzer = new Analyzer(new NullProvider());
        $repo     = new AnalysisRepository($db(), true); // raw storage allowed

        $reference = Security::publicReference();
        $message   = 'OPT-IN STORAGE TEST ' . $reference;
        $result    = $analyzer->analyze($message, 'en', $t);
        $repo->save($message, $result, ['reference' => $reference, 'store_raw' => true]);

        $row = $repo->findByReference($reference);
        Assert::same(1, (int) $row['raw_stored']);
        Assert::same($message, $row['raw_content']);
    },

    'raw storage stays disabled for the repo unless the caller opts in' => function () use ($db): void {
        $t        = I18n::boot('en');
        $analyzer = new Analyzer(new NullProvider());
        $repo     = new AnalysisRepository($db(), true);

        $reference = Security::publicReference();
        $message   = 'NO OPT-IN ' . $reference;
        $result    = $analyzer->analyze($message, 'en', $t);
        $repo->save($message, $result, ['reference' => $reference]); // store_raw not set

        $row = $repo->findByReference($reference);
        Assert::same(0, (int) $row['raw_stored'], 'opt-in flag is required per request');
    },
];
