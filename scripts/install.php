<?php
/**
 * Command-line installer.
 *
 * Creates the database, loads the schema and seed data, and creates the initial
 * administrator account from the environment configuration.
 *
 * Usage:  php scripts/install.php
 *
 * @package AATech
 * @license MIT
 */

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    fwrite(STDERR, "This script must be run from the command line.\n");
    exit(1);
}

/** @var array<string,mixed> $config */
$config = require dirname(__DIR__) . '/src/bootstrap.php';

$db   = $config['database'];
$root = $config['app']['root'];

function line(string $text): void
{
    fwrite(STDOUT, $text . PHP_EOL);
}

line('AATech Digital Safety and Literacy Platform - installer');
line('========================================================');

try {
    // 1. Connect to the server (without a database) and ensure the DB exists.
    $dsn = sprintf('mysql:host=%s;port=%d;charset=%s', $db['host'], (int) $db['port'], $db['charset']);
    $pdo = new PDO($dsn, (string) $db['user'], (string) $db['pass'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::MYSQL_ATTR_MULTI_STATEMENTS => true,
    ]);
    $pdo->exec(sprintf(
        'CREATE DATABASE IF NOT EXISTS `%s` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci',
        str_replace('`', '', (string) $db['name'])
    ));
    line('[ok] Database "' . $db['name'] . '" is ready.');

    // 2. Reconnect to the database and load schema + seed.
    $pdo->exec('USE `' . str_replace('`', '', (string) $db['name']) . '`');

    $schema = file_get_contents($root . '/database/schema.sql');
    if ($schema === false) {
        throw new RuntimeException('Unable to read database/schema.sql');
    }
    $pdo->exec($schema);
    line('[ok] Schema loaded (tables created).');

    $seed = file_get_contents($root . '/database/seed.sql');
    if ($seed === false) {
        throw new RuntimeException('Unable to read database/seed.sql');
    }
    $pdo->exec($seed);
    line('[ok] Seed data loaded (settings + bilingual resources).');

    // 3. Create the initial administrator.
    $username = (string) ($config['admin']['username'] ?? 'admin');
    $password = (string) ($config['admin']['password'] ?? '');
    $email    = (string) ($config['admin']['email'] ?? 'admin@example.com');

    if ($password === '' || strlen($password) < 10) {
        line('[warn] ADMIN_PASSWORD is missing or too short (min 10 chars). Admin account NOT created.');
    } else {
        $stmt = $pdo->prepare('SELECT id FROM admin_users WHERE username = :u');
        $stmt->execute(['u' => $username]);
        if ($stmt->fetch()) {
            line('[skip] Administrator "' . $username . '" already exists.');
        } else {
            $insert = $pdo->prepare(
                'INSERT INTO admin_users (username, email, password_hash, full_name, role)
                 VALUES (:u, :e, :h, :n, "admin")'
            );
            $insert->execute([
                'u' => $username,
                'e' => $email,
                'h' => password_hash($password, PASSWORD_DEFAULT),
                'n' => 'Administrator',
            ]);
            line('[ok] Administrator "' . $username . '" created.');
        }
    }

    line('========================================================');
    line('Installation complete.');

    if ((bool) $config['ai']['configured']) {
        line('[ok] AI provider configured: ' . $config['ai']['provider'] . ' / ' . $config['ai']['model']);
    } else {
        line('[warn] AI provider NOT configured. The app will run rule-based checks only until');
        line('       AI_ENABLED=true and AI_API_KEY are set in .env. This is by design - the');
        line('       platform never fabricates AI output.');
    }
} catch (Throwable $e) {
    fwrite(STDERR, '[error] ' . $e->getMessage() . PHP_EOL);
    exit(1);
}
