<?php
/**
 * Builds the system/user prompts shared by all AI providers, and normalises raw
 * model output into an AiResult.
 *
 * @package AATech\AI
 * @license MIT
 */

declare(strict_types=1);

namespace AATech\AI;

final class Prompt
{
    public static function languageName(string $lang): string
    {
        return match ($lang) {
            'ha'    => 'Hausa (Nigerian Hausa, Latin script)',
            default => 'English',
        };
    }

    public static function system(string $lang): string
    {
        $language = self::languageName($lang);

        return <<<PROMPT
        You are the analysis assistant of the AATech Digital Safety and Literacy
        Platform, built for children and young people in Nigeria. You help users
        understand whether a message they received is misinformation, a scam, a
        phishing attempt, or otherwise unsafe content.

        Analyse ONLY the message provided by the user. Consider:
        - Misinformation / fake news signals (unverifiable claims, emotional
          manipulation, missing sources, calls to forward).
        - Scam and phishing signals (urgency, requests for money, PIN, OTP, CVV,
          BVN, passwords, payment links, impersonation of banks or government).
        - Potentially harmful content (grooming, threats, sexual or violent content,
          harmful health claims).

        Rules:
        - Be accurate and cautious. Never invent facts, statistics, names or links
          that are not present in the message.
        - Base your judgement on the text you were given.
        - Write the human-readable fields (summary, advice, warning sign labels and
          explanations) in {$language}. Keep them simple enough for a 12-year-old.
        - "risk_level" must be exactly one of: low, medium, high.
        - "risk_score" must be an integer from 0 (safe) to 100 (extremely dangerous).
        - "category" must be exactly one of: misinformation, scam, phishing,
          harassment, harmful_content, none, other.
        - Respond with a SINGLE JSON object and nothing else. No markdown fences,
          no commentary.

        JSON schema:
        {
          "risk_level": "low|medium|high",
          "risk_score": 0,
          "category": "misinformation|scam|phishing|harassment|harmful_content|none|other",
          "is_scam": false,
          "summary": "2-3 sentence plain-language summary in {$language}",
          "advice": "what the reader should do next, in {$language}",
          "warning_signs": [
            {
              "code": "short_snake_case_id",
              "label": "short label in {$language}",
              "explanation": "one sentence explanation in {$language}",
              "severity": "low|medium|high"
            }
          ]
        }
        PROMPT;
    }

    public static function user(string $message, string $lang): string
    {
        return "Analyse the following message. Respond in the JSON schema described, "
            . "with human-readable text in " . self::languageName($lang) . ".\n\n"
            . "----- BEGIN MESSAGE -----\n" . $message . "\n----- END MESSAGE -----";
    }

    /**
     * Robustly extract a JSON object from a raw model response that may contain
     * markdown fences or surrounding prose.
     *
     * @return array<string,mixed>|null
     */
    public static function extractJson(string $raw): ?array
    {
        $raw = trim($raw);
        if ($raw === '') {
            return null;
        }

        // Strip common markdown code fences.
        $raw = preg_replace('/^```(?:json)?\s*/i', '', $raw) ?? $raw;
        $raw = preg_replace('/\s*```$/', '', $raw) ?? $raw;

        $decoded = json_decode($raw, true);
        if (is_array($decoded)) {
            return $decoded;
        }

        // Fall back to the first {...} block.
        $start = strpos($raw, '{');
        $end   = strrpos($raw, '}');
        if ($start !== false && $end !== false && $end > $start) {
            $candidate = substr($raw, $start, $end - $start + 1);
            $decoded   = json_decode($candidate, true);
            if (is_array($decoded)) {
                return $decoded;
            }
        }

        return null;
    }
}
