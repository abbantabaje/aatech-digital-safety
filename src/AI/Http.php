<?php
/**
 * Small cURL helper used by the AI providers.
 *
 * @package AATech\AI
 * @license MIT
 */

declare(strict_types=1);

namespace AATech\AI;

final class Http
{
    /**
     * Perform a JSON POST request.
     *
     * @param array<int,string> $headers
     * @param array<string,mixed> $payload
     * @return array{status:int,body:string,error:?string,latency_ms:int}
     */
    public static function postJson(string $url, array $headers, array $payload, int $timeout): array
    {
        $ch = curl_init($url);
        if ($ch === false) {
            return ['status' => 0, 'body' => '', 'error' => 'Unable to initialise cURL.', 'latency_ms' => 0];
        }

        $body = json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        if ($body === false) {
            return ['status' => 0, 'body' => '', 'error' => 'Failed to encode request payload.', 'latency_ms' => 0];
        }

        $headers[] = 'Content-Type: application/json';
        $headers[] = 'Accept: application/json';

        curl_setopt_array($ch, [
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => $body,
            CURLOPT_HTTPHEADER     => $headers,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => min(10, $timeout),
            CURLOPT_TIMEOUT        => $timeout,
            CURLOPT_FOLLOWLOCATION => false,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2,
            CURLOPT_USERAGENT      => 'AATech-Digital-Safety/1.0 (+https://github.com/)',
        ]);

        $start   = microtime(true);
        $raw     = curl_exec($ch);
        $latency = (int) round((microtime(true) - $start) * 1000);
        $status  = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
        $error   = curl_error($ch) ?: null;
        curl_close($ch);

        if ($raw === false) {
            return ['status' => $status, 'body' => '', 'error' => $error ?? 'Unknown network error.', 'latency_ms' => $latency];
        }

        return ['status' => $status, 'body' => (string) $raw, 'error' => null, 'latency_ms' => $latency];
    }

    /** Short, safe snippet of a response body for error messages. */
    public static function snippet(string $body, int $max = 180): string
    {
        $body = preg_replace('/\s+/u', ' ', trim($body)) ?? $body;

        return mb_substr($body, 0, $max);
    }
}
