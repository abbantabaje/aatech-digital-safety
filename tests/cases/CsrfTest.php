<?php
/**
 * CSRF protection tests.
 *
 * @package AATech\Tests
 * @license MIT
 */

declare(strict_types=1);

use AATech\Csrf;

return [

    'a token is generated and reused within the session' => function (): void {
        $_SESSION = [];
        $a = Csrf::token();
        $b = Csrf::token();
        Assert::greaterThan(0, strlen($a));
        Assert::same($a, $b, 'token must be stable for the session');
    },

    'the hidden field embeds the current token' => function (): void {
        $_SESSION = [];
        $field = Csrf::field();
        Assert::strContains('name="_token"', $field);
        Assert::strContains(Csrf::token(), $field);
    },

    'a matching token validates' => function (): void {
        $_SESSION = [];
        $token = Csrf::token();
        Assert::true(Csrf::validate($token));
    },

    'a wrong or empty token is rejected' => function (): void {
        $_SESSION = [];
        Csrf::token();
        Assert::false(Csrf::validate('deadbeef'));
        Assert::false(Csrf::validate(''));
        Assert::false(Csrf::validate(null));
    },

    'validation fails when no session token exists' => function (): void {
        $_SESSION = [];
        Assert::false(Csrf::validate('anything'));
    },
];
