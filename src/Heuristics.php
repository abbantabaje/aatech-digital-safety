<?php
/**
 * Rule-based heuristic checks.
 *
 * IMPORTANT: these checks are deterministic pattern rules, NOT artificial
 * intelligence. The application always labels their output as "Automated
 * checks" and never presents them as an AI verdict.
 *
 * @package AATech
 * @license MIT
 */

declare(strict_types=1);

namespace AATech;

final class Heuristics
{
    /** Suspicious top-level domains frequently used for phishing. */
    private const SUSPICIOUS_TLDS = [
        'tk', 'ml', 'ga', 'cf', 'gq', 'xyz', 'top', 'zip', 'click',
        'country', 'work', 'gdn', 'bid', 'loan', 'men', 'review', 'kim', 'party',
    ];

    /** Well-known URL shorteners (abused to hide the real destination). */
    private const SHORTENERS = [
        'bit.ly', 'tinyurl.com', 't.co', 'goo.gl', 'ow.ly', 'is.gd',
        'buff.ly', 'rebrand.ly', 'cutt.ly', 'shorturl.at', 'rb.gy', 's.id',
        'bit.do', 't.ly', 'shorte.st', 'adf.ly',
    ];

    /** Brand keyword => official domain. Used to detect look-alike domains. */
    private const BRANDS = [
        'gtbank'     => 'gtbank.com',
        'gtworld'    => 'gtbank.com',
        'zenith'     => 'zenithbank.com',
        'accessbank' => 'accessbankplc.com',
        'access bank' => 'accessbankplc.com',
        'uba'        => 'ubagroup.com',
        'firstbank'  => 'firstbanknigeria.com',
        'first bank' => 'firstbanknigeria.com',
        'opay'       => 'opayweb.com',
        'palmpay'    => 'palmpay.com',
        'moniepoint' => 'moniepoint.com',
        'kuda'       => 'kudabank.com',
        'flutterwave' => 'flutterwave.com',
        'paystack'   => 'paystack.com',
        'jamb'       => 'jamb.gov.ng',
        'cbn'        => 'cbn.gov.ng',
        'efcc'       => 'efcc.gov.ng',
        'npower'     => 'npower.gov.ng',
        'whatsapp'   => 'whatsapp.com',
        'facebook'   => 'facebook.com',
        'instagram'  => 'instagram.com',
        'telegram'   => 'telegram.org',
    ];

    /**
     * Pattern rules matched against the message text.
     *
     * @var array<int,array{code:string,weight:int,pattern:string}>
     */
    private const TEXT_RULES = [
        ['code' => 'urgency', 'weight' => 12, 'pattern' => '/\b(urgent(ly)?|immediately|right now|act now|asap|within 24 hours?|within 48 hours?|final warning|last warning|expires? (today|soon)|deadline)\b/iu'],
        ['code' => 'account_threat', 'weight' => 16, 'pattern' => '/\b(your account|your (number|sim|line)) will be (closed|blocked|suspended|deactivated|banned)|account (will be|has been) (closed|blocked|suspended|restricted)\b/iu'],
        ['code' => 'money_prize', 'weight' => 20, 'pattern' => '/\b(congratulations?|you have won|you (have )?been selected|winner|lottery|jackpot|claim your (prize|reward)|free money|double your money|get rich|guaranteed (profit|returns?))\b/iu'],
        ['code' => 'credential_request', 'weight' => 30, 'pattern' => '/\b(send|share|provide|enter|confirm|verify)\b[^.\n]{0,40}\b(pin|otp|one[- ]?time password|cvv|card details|password|passcode|bvn|nin|bank (details|account)|atm pin)\b/iu'],
        ['code' => 'credential_mention', 'weight' => 14, 'pattern' => '/\b(otp|cvv|bvn|atm pin|your pin|card number|expiry date)\b/iu'],
        ['code' => 'payment_request', 'weight' => 20, 'pattern' => '/\b(processing fee|activation fee|registration fee|pay (a )?(small|token|registration)|transfer (the )?sum|send (us )?money|payment (of|required)|bitcoin|usdt|gift card|western union)\b/iu'],
        ['code' => 'authority_impersonation', 'weight' => 18, 'pattern' => '/\b(efcc|nigeria police|police force|cbn|central bank|court|legal action|arrest|federal government|fgn|immigration)\b/iu'],
        ['code' => 'forward_request', 'weight' => 10, 'pattern' => '/\b(forward (this )?(message|to)|share (this )?(to|with)|send (this )?to (10|ten|all|your contacts|everyone)|broadcast this)\b/iu'],
        ['code' => 'secrecy', 'weight' => 12, 'pattern' => '/\b(do not (tell|inform|share with) (anyone|your)|keep (this )?secret|between (you and me|us))\b/iu'],
        ['code' => 'too_good_offer', 'weight' => 14, 'pattern' => '/\b(free data|free airtime|free laptop|free naira|no cost|100% free|click to claim|limited slots?)\b/iu'],
        ['code' => 'personal_contact', 'weight' => 8, 'pattern' => '/\b(whatsapp me|call this number|contact me on|dm me|message me on)\b/iu'],
    ];

    /**
     * @return array<int,array{code:string,severity:string,weight:int,meta:array<string,string>}>
     */
    public static function analyse(string $message): array
    {
        $signals = [];
        $urls    = self::extractUrls($message);

        // ---- Text pattern rules -------------------------------------------
        foreach (self::TEXT_RULES as $rule) {
            if (preg_match($rule['pattern'], $message) === 1) {
                $signals[] = [
                    'code'     => $rule['code'],
                    'severity' => self::severity($rule['weight']),
                    'weight'   => $rule['weight'],
                    'meta'     => [],
                ];
            }
        }

        // ---- Excessive capitalisation -------------------------------------
        $letters = preg_replace('/[^A-Za-z]/', '', $message) ?? '';
        if (strlen($letters) >= 30) {
            $upper = preg_replace('/[^A-Z]/', '', $letters) ?? '';
            $ratio = strlen($upper) / max(1, strlen($letters));
            if ($ratio > 0.5) {
                $signals[] = [
                    'code'     => 'shouting',
                    'severity' => 'low',
                    'weight'   => 6,
                    'meta'     => [],
                ];
            }
        }

        // ---- Excessive exclamation / emoji spam ---------------------------
        $exclamations = substr_count($message, '!');
        if ($exclamations >= 4) {
            $signals[] = [
                'code'     => 'exclamation_spam',
                'severity' => 'low',
                'weight'   => 5,
                'meta'     => ['count' => (string) $exclamations],
            ];
        }

        // ---- URL analysis --------------------------------------------------
        foreach ($urls as $url) {
            foreach (self::analyseUrl($url, $message) as $signal) {
                $signals[] = $signal;
            }
        }

        return self::dedupe($signals);
    }

    /**
     * @return array<int,string>
     */
    public static function extractUrls(string $message): array
    {
        $urls = [];
        // Match http(s):// URLs and bare "www." / domain-like tokens.
        if (preg_match_all('#(?:https?://|www\.)[^\s<>"\)\]]+#i', $message, $m) === 1 || !empty($m[0])) {
            $urls = $m[0];
        }

        return array_values(array_unique($urls));
    }

    /**
     * @return array<int,array{code:string,severity:string,weight:int,meta:array<string,string>}>
     */
    private static function analyseUrl(string $url, string $message): array
    {
        $signals = [];
        $normalised = preg_match('#^www\.#i', $url) ? 'http://' . $url : $url;
        $parts  = parse_url($normalised);
        $host   = strtolower((string) ($parts['host'] ?? ''));
        $scheme = strtolower((string) ($parts['scheme'] ?? ''));

        if ($host === '') {
            return $signals;
        }

        $add = static function (string $code, int $weight, array $meta = []) use (&$signals): void {
            $signals[] = ['code' => $code, 'severity' => self::severity($weight), 'weight' => $weight, 'meta' => $meta];
        };

        // Insecure transport.
        if ($scheme === 'http') {
            $add('insecure_link', 8, ['host' => $host]);
        }

        // Bare IP address as host.
        if (filter_var($host, FILTER_VALIDATE_IP) !== false) {
            $add('ip_literal_host', 22, ['host' => $host]);
        }

        // Punycode / homoglyph domain.
        if (str_contains($host, 'xn--')) {
            $add('punycode_host', 24, ['host' => $host]);
        }

        // User-info obfuscation: http://real-bank.com@evil.com
        if (isset($parts['user']) || isset($parts['pass'])) {
            $add('at_sign_url', 20, ['host' => $host]);
        }

        // Known URL shorteners.
        foreach (self::SHORTENERS as $short) {
            if ($host === $short || str_ends_with($host, '.' . $short)) {
                $add('url_shortener', 14, ['host' => $host]);
                break;
            }
        }

        // Suspicious TLD.
        $tld = substr($host, (int) (strrpos($host, '.') ?: 0) + 1);
        if (in_array($tld, self::SUSPICIOUS_TLDS, true)) {
            $add('suspicious_tld', 15, ['host' => $host, 'tld' => $tld]);
        }

        // Excessive sub-domains / hyphens.
        if (substr_count($host, '.') >= 3) {
            $add('deep_subdomain', 8, ['host' => $host]);
        }
        if (substr_count($host, '-') >= 2) {
            $add('hyphenated_domain', 8, ['host' => $host]);
        }

        // Look-alike brand domain.
        foreach (self::BRANDS as $keyword => $official) {
            if (stripos($message, $keyword) === false) {
                continue;
            }
            $isOfficial = $host === $official || str_ends_with($host, '.' . $official);
            $containsKeyword = str_contains(str_replace('-', '', $host), str_replace(' ', '', $keyword));
            if ($containsKeyword && !$isOfficial) {
                $add('brand_lookalike', 25, ['host' => $host, 'brand' => $keyword, 'official' => $official]);
                break;
            }
        }

        // Sensitive-path link on a non-official host.
        if (preg_match('#/(login|verify|secure|update|account|wallet|confirm|reset)#i', $url) === 1) {
            $add('sensitive_path_link', 10, ['host' => $host]);
        }

        return $signals;
    }

    private static function severity(int $weight): string
    {
        return match (true) {
            $weight >= 22 => 'high',
            $weight >= 12 => 'medium',
            default       => 'low',
        };
    }

    /**
     * Remove duplicate codes, keeping the highest-weight occurrence.
     *
     * @param array<int,array{code:string,severity:string,weight:int,meta:array<string,string>}> $signals
     * @return array<int,array{code:string,severity:string,weight:int,meta:array<string,string>}>
     */
    private static function dedupe(array $signals): array
    {
        $best = [];
        foreach ($signals as $signal) {
            $code = $signal['code'];
            if (!isset($best[$code]) || $signal['weight'] > $best[$code]['weight']) {
                $best[$code] = $signal;
            }
        }

        return array_values($best);
    }

    /**
     * Turn heuristic signals into a 0-100 risk score.
     *
     * @param array<int,array{code:string,severity:string,weight:int,meta:array<string,string>}> $signals
     */
    public static function score(array $signals): int
    {
        $score = 0;
        foreach ($signals as $signal) {
            $score += (int) $signal['weight'];
        }

        return max(0, min(100, $score));
    }

    /** @return array<int,string> */
    public static function codes(array $signals): array
    {
        return array_map(static fn (array $s): string => $s['code'], $signals);
    }
}
