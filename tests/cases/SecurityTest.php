<?php
/**
 * Security helper tests: IP pseudonymisation, token generation, escaping.
 *
 * @package AATech\Tests
 * @license MIT
 */

declare(strict_types=1);

use AATech\Security;

return [

    'IP hashing is deterministic for the same salt and IP' => function (): void {
        $a = Security::hashIp('102.89.34.7', 'salt-1');
        $b = Security::hashIp('102.89.34.7', 'salt-1');
        Assert::same($a, $b, 'same input must produce same hash');
    },

    'IP hashing differs with a different salt (pseudonymisation)' => function (): void {
        $a = Security::hashIp('102.89.34.7', 'salt-1');
        $b = Security::hashIp('102.89.34.7', 'salt-2');
        Assert::false($a === $b, 'different salts must not collide');
    },

    'the raw IP never appears in the stored value' => function (): void {
        $hash = Security::hashIp('102.89.34.7', 'salt-1');
        Assert::false(str_contains($hash, '102.89.34.7'), 'raw IP must not be stored');
    },

    'public reference matches the documented format' => function (): void {
        Assert::matches('/^AAT-[A-Z2-9]{8}$/', Security::publicReference());
    },

    'public references are unique enough' => function (): void {
        $set = [];
        for ($i = 0; $i < 50; $i++) {
            $set[Security::publicReference()] = true;
        }
        Assert::greaterThan(45, count($set), 'generated references should be effectively unique');
    },

    'HTML escaping neutralises script tags' => function (): void {
        $escaped = Security::e('<script>alert("x")</script>');
        Assert::false(str_contains($escaped, '<script>'), 'raw script tag must be escaped');
        Assert::strContains('&lt;script&gt;', $escaped);
    },

    'random tokens have the expected entropy size' => function (): void {
        Assert::same(64, strlen(Security::randomToken(32)), '32 bytes -> 64 hex chars');
        Assert::false(Security::randomToken() === Security::randomToken(), 'tokens must differ');
    },

    'invalid client IP falls back to a safe default' => function (): void {
        Assert::same('0.0.0.0', Security::clientIp(['REMOTE_ADDR' => 'not-an-ip']));
        Assert::same('0.0.0.0', Security::clientIp([]));
        Assert::same('8.8.8.8', Security::clientIp(['REMOTE_ADDR' => '8.8.8.8']));
    },
];
