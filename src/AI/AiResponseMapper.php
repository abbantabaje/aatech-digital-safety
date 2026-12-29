<?php
/**
 * Maps a decoded model JSON payload onto an AiResult with strict validation.
 *
 * @package AATech\AI
 * @license MIT
 */

declare(strict_types=1);

namespace AATech\AI;

final class AiResponseMapper
{
    private const RISK_LEVELS = ['low', 'medium', 'high'];
    private const SEVERITIES  = ['low', 'medium', 'high'];
    private const CATEGORIES  = ['misinformation', 'scam', 'phishing', 'harassment', 'harmful_content', 'none', 'other'];

    /**
     * @param array<string,mixed> $data
     */
    public static function map(array $data, string $provider, string $model, int $latencyMs, string $raw): AiResult
    {
        $result            = new AiResult();
        $result->available = true;
        $result->provider  = $provider;
        $result->model     = $model;
        $result->latencyMs = $latencyMs;
        $result->rawResponse = $raw;

        $level = strtolower((string) ($data['risk_level'] ?? ''));
        $result->riskLevel = in_array($level, self::RISK_LEVELS, true) ? $level : 'unknown';

        $score = (int) ($data['risk_score'] ?? 0);
        $result->riskScore = max(0, min(100, $score));

        $category = strtolower((string) ($data['category'] ?? 'other'));
        $result->category = in_array($category, self::CATEGORIES, true) ? $category : 'other';

        $result->isScam = (bool) ($data['is_scam'] ?? false);

        $result->summary = self::clean((string) ($data['summary'] ?? ''));
        $result->advice  = self::clean((string) ($data['advice'] ?? ''));

        $signals = $data['warning_signs'] ?? [];
        if (is_array($signals)) {
            foreach ($signals as $signal) {
                if (!is_array($signal)) {
                    continue;
                }
                $severity = strtolower((string) ($signal['severity'] ?? 'low'));
                $result->signals[] = [
                    'code'        => self::slug((string) ($signal['code'] ?? 'ai_signal')),
                    'label'       => self::clean((string) ($signal['label'] ?? '')),
                    'explanation' => self::clean((string) ($signal['explanation'] ?? '')),
                    'severity'    => in_array($severity, self::SEVERITIES, true) ? $severity : 'low',
                ];
            }
        }

        return $result;
    }

    private static function clean(string $text): string
    {
        $text = trim($text);
        // Collapse whitespace and cap length defensively.
        $text = preg_replace('/\s+/u', ' ', $text) ?? $text;

        return mb_substr($text, 0, 600);
    }

    private static function slug(string $text): string
    {
        $text = strtolower(trim($text));
        $text = preg_replace('/[^a-z0-9]+/', '_', $text) ?? $text;
        $text = trim($text, '_');

        return $text === '' ? 'ai_signal' : mb_substr($text, 0, 64);
    }
}
