<?php
/**
 * The analysis engine.
 *
 * Combines two clearly separated layers:
 *   1. Deterministic rule-based checks (Heuristics) - always available.
 *   2. A genuine AI provider call (when configured) - never simulated.
 *
 * The final score is a transparent blend of both, and the UI always reports
 * which layer contributed each warning sign.
 *
 * @package AATech
 * @license MIT
 */

declare(strict_types=1);

namespace AATech;

use AATech\AI\AiProviderInterface;

final class Analyzer
{
    /** Category buckets used when deriving a category from heuristic codes. */
    private const CATEGORY_MAP = [
        'credential_request'      => 'phishing',
        'credential_mention'      => 'phishing',
        'sensitive_path_link'     => 'phishing',
        'brand_lookalike'         => 'phishing',
        'ip_literal_host'         => 'phishing',
        'punycode_host'           => 'phishing',
        'at_sign_url'             => 'phishing',
        'authority_impersonation' => 'phishing',
        'payment_request'         => 'scam',
        'money_prize'             => 'scam',
        'too_good_offer'          => 'scam',
        'urgency'                 => 'scam',
        'account_threat'          => 'scam',
        'secrecy'                 => 'scam',
        'forward_request'         => 'misinformation',
        'shouting'                => 'misinformation',
        'exclamation_spam'        => 'misinformation',
        'insecure_link'           => 'phishing',
    ];

    public function __construct(private AiProviderInterface $provider)
    {
    }

    public function analyze(string $message, string $lang, I18n $t): AnalysisResult
    {
        $result = new AnalysisResult();

        // ---- Layer 1: rule-based checks -----------------------------------
        $heuristics     = Heuristics::analyse($message);
        $heuristicScore = Heuristics::score($heuristics);
        $result->heuristicScore = $heuristicScore;

        foreach ($heuristics as $signal) {
            $result->signals[] = [
                'source'      => 'heuristic',
                'code'        => $signal['code'],
                'label'       => $t->has('signal.' . $signal['code'] . '.label')
                    ? $t->get('signal.' . $signal['code'] . '.label', $signal['meta'])
                    : $signal['code'],
                'explanation' => $t->has('signal.' . $signal['code'] . '.explanation')
                    ? $t->get('signal.' . $signal['code'] . '.explanation', $signal['meta'])
                    : '',
                'severity'    => $signal['severity'],
                'weight'      => $signal['weight'],
            ];
        }

        // ---- Layer 2: genuine AI call (never simulated) -------------------
        $ai = $this->provider->analyze($message, $lang);
        $result->aiAvailable  = $ai->available;
        $result->aiError      = $ai->error;
        $result->aiProvider   = $ai->provider;
        $result->aiModel      = $ai->model;
        $result->aiLatencyMs  = $ai->latencyMs;

        if ($ai->available) {
            $result->aiScore = $ai->riskScore;
            foreach ($ai->signals as $signal) {
                $result->signals[] = [
                    'source'      => 'ai',
                    'code'        => $signal['code'],
                    'label'       => $signal['label'] !== '' ? $signal['label'] : $signal['code'],
                    'explanation' => $signal['explanation'],
                    'severity'    => $signal['severity'],
                    'weight'      => 0,
                ];
            }
        }

        // ---- Merge into a transparent final score -------------------------
        if ($ai->available) {
            // AI carries most of the weight; rules add deterministic evidence.
            $result->riskScore = (int) round(0.6 * $ai->riskScore + 0.4 * $heuristicScore);
        } else {
            $result->riskScore = $heuristicScore;
        }
        $result->riskScore = max(0, min(100, $result->riskScore));
        $result->riskLevel = self::level($result->riskScore);

        // ---- Category ------------------------------------------------------
        if ($ai->available && $ai->category !== null && $ai->category !== 'other' && $ai->category !== 'none') {
            $result->category = $ai->category;
        } else {
            $result->category = self::deriveCategory($heuristics);
        }

        // ---- Scam flag -----------------------------------------------------
        $result->isScam = $ai->available
            ? $ai->isScam
            : self::heuristicScam($heuristics);

        // ---- Summary & advice ---------------------------------------------
        if ($ai->available && $ai->summary !== null && $ai->summary !== '') {
            $result->summary = (string) $ai->summary;
            $result->advice  = (string) ($ai->advice ?? '');
        } else {
            $count = count($result->signals);
            $result->summary = $t->get('result.summary.' . $result->riskLevel, ['count' => $count]);
            $result->advice  = $t->get('result.advice.' . $result->riskLevel);
        }

        return $result;
    }

    public static function level(int $score): string
    {
        return match (true) {
            $score >= 60 => 'high',
            $score >= 28 => 'medium',
            default      => 'low',
        };
    }

    /**
     * @param array<int,array{code:string,severity:string,weight:int,meta:array<string,string>}> $signals
     */
    private static function deriveCategory(array $signals): string
    {
        $buckets = [];
        foreach ($signals as $signal) {
            $category = self::CATEGORY_MAP[$signal['code']] ?? null;
            if ($category === null) {
                continue;
            }
            $buckets[$category] = ($buckets[$category] ?? 0) + $signal['weight'];
        }

        if ($buckets === []) {
            return 'other';
        }
        arsort($buckets);

        return (string) array_key_first($buckets);
    }

    /**
     * @param array<int,array{code:string,severity:string,weight:int,meta:array<string,string>}> $signals
     */
    private static function heuristicScam(array $signals): bool
    {
        $codes = Heuristics::codes($signals);
        $scamish = ['credential_request', 'payment_request', 'brand_lookalike', 'money_prize', 'sensitive_path_link', 'at_sign_url', 'punycode_host'];

        return count(array_intersect($codes, $scamish)) >= 2
            || in_array('credential_request', $codes, true);
    }
}
