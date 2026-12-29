<?php
/**
 * Rule-based heuristic engine tests (deterministic, NOT AI).
 *
 * @package AATech\Tests
 * @license MIT
 */

declare(strict_types=1);

use AATech\Heuristics;

return [

    'detects urgency language' => function (): void {
        $codes = Heuristics::codes(Heuristics::analyse('Act now! This offer expires today.'));
        Assert::contains('urgency', $codes);
    },

    'detects account threat' => function (): void {
        $codes = Heuristics::codes(Heuristics::analyse('Your account will be blocked within 24 hours.'));
        Assert::contains('account_threat', $codes);
    },

    'detects prize / lottery bait' => function (): void {
        $codes = Heuristics::codes(Heuristics::analyse('Congratulations! You have won a jackpot of N5,000,000.'));
        Assert::contains('money_prize', $codes);
    },

    'detects credential request (credential theft)' => function (): void {
        $codes = Heuristics::codes(Heuristics::analyse('Please confirm your OTP and PIN to reactivate.'));
        Assert::contains('credential_request', $codes);
    },

    'detects authority impersonation' => function (): void {
        $codes = Heuristics::codes(Heuristics::analyse('This is the EFCC. You are under investigation for fraud.'));
        Assert::contains('authority_impersonation', $codes);
    },

    'detects forward / chain request' => function (): void {
        $codes = Heuristics::codes(Heuristics::analyse('Forward this message to 10 people to receive blessing.'));
        Assert::contains('forward_request', $codes);
    },

    'detects secrecy pressure' => function (): void {
        $codes = Heuristics::codes(Heuristics::analyse('Do not tell anyone about this transaction.'));
        Assert::contains('secrecy', $codes);
    },

    'detects excessive capitalisation' => function (): void {
        $codes = Heuristics::codes(Heuristics::analyse('THIS IS A VERY SERIOUS MESSAGE AND IT IS ALL IN CAPITALS NOW'));
        Assert::contains('shouting', $codes);
    },

    'detects exclamation spam' => function (): void {
        $codes = Heuristics::codes(Heuristics::analyse('Win win win win!!!!'));
        Assert::contains('exclamation_spam', $codes);
    },

    'detects suspicious TLD in URL' => function (): void {
        $codes = Heuristics::codes(Heuristics::analyse('Claim at http://free-prize.xyz/claim'));
        Assert::contains('suspicious_tld', $codes);
    },

    'detects URL shortener' => function (): void {
        $codes = Heuristics::codes(Heuristics::analyse('See https://bit.ly/abcd1234 for your reward'));
        Assert::contains('url_shortener', $codes);
    },

    'detects IP-literal host' => function (): void {
        $codes = Heuristics::codes(Heuristics::analyse('Login at http://192.168.10.5/secure/login'));
        Assert::contains('ip_literal_host', $codes);
    },

    'detects user-info obfuscation (at-sign URL)' => function (): void {
        $codes = Heuristics::codes(Heuristics::analyse('Verify at http://gtbank.com@evil-phish.cc/login'));
        Assert::contains('at_sign_url', $codes);
    },

    'detects brand look-alike domain' => function (): void {
        $codes = Heuristics::codes(Heuristics::analyse('Your GTBank alert: confirm at http://gtbank-secure-login.com'));
        Assert::contains('brand_lookalike', $codes);
    },

    'accepts the genuine official domain' => function (): void {
        $codes = Heuristics::codes(Heuristics::analyse('Visit https://gtbank.com for details.'));
        Assert::notContains('brand_lookalike', $codes);
    },

    'detects insecure http link' => function (): void {
        $codes = Heuristics::codes(Heuristics::analyse('Go to http://example.org/page'));
        Assert::contains('insecure_link', $codes);
    },

    'deduplicates repeated signal codes' => function (): void {
        $codes = Heuristics::codes(Heuristics::analyse('urgent urgent urgent immediately act now'));
        Assert::count(1, $codes, 'urgency should appear once');
    },

    'a benign message produces no high-severity signals' => function (): void {
        $result = Heuristics::analyse('Hi, are we still meeting for dinner at 7pm tonight?');
        $high = array_filter($result, static fn (array $s): bool => $s['severity'] === 'high');
        Assert::count(0, $high, 'benign message should not trigger high-severity signals');
    },

    'score is capped at 100' => function (): void {
        $signals = Heuristics::analyse(
            'URGENT!!! You have won a lottery! Send your OTP, PIN and BVN now to claim. '
            . 'This is the EFCC, pay the processing fee via bitcoin at http://192.168.0.1/login '
            . 'http://gtbank-secure-login.xyz and forward to 10 people. Do not tell anyone!!!'
        );
        Assert::same(100, Heuristics::score($signals), 'score must be clamped to 100');
    },

    'score of empty signal list is zero' => function (): void {
        Assert::same(0, Heuristics::score([]));
    },

    'extracts http and www URLs' => function (): void {
        $urls = Heuristics::extractUrls('See https://a.example.com and www.b.example.net now');
        Assert::count(2, $urls);
    },
];
