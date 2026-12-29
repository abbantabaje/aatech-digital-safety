<?php
/**
 * AI response mapping and JSON extraction tests.
 *
 * Verifies that only well-formed, genuinely returned model output is accepted,
 * and that malformed values are safely clamped rather than trusted.
 *
 * @package AATech\Tests
 * @license MIT
 */

declare(strict_types=1);

use AATech\AI\AiResponseMapper;
use AATech\AI\Prompt;

return [

    'a valid model payload maps onto an AiResult' => function (): void {
        $data = [
            'risk_level'   => 'high',
            'risk_score'   => 82,
            'category'     => 'phishing',
            'is_scam'      => true,
            'summary'      => 'Fake bank alert.',
            'advice'       => 'Do not click.',
            'warning_signs' => [[
                'code' => 'Fake Link', 'label' => 'Bad link',
                'explanation' => 'Link is not official.', 'severity' => 'high',
            ]],
        ];
        $r = AiResponseMapper::map($data, 'openai', 'gpt-4o-mini', 420, '{"risk_level":"high"}');

        Assert::true($r->available);
        Assert::same('high', $r->riskLevel);
        Assert::same(82, $r->riskScore);
        Assert::same('phishing', $r->category);
        Assert::true($r->isScam);
        Assert::count(1, $r->signals);
        Assert::same('fake_link', $r->signals[0]['code'], 'signal code must be slugified');
        Assert::same(420, $r->latencyMs);
    },

    'an invalid risk level becomes "unknown"' => function (): void {
        $r = AiResponseMapper::map(['risk_level' => 'catastrophic'], 'x', 'm', 1, '');
        Assert::same('unknown', $r->riskLevel);
    },

    'risk scores are clamped to 0-100' => function (): void {
        Assert::same(100, AiResponseMapper::map(['risk_score' => 999], 'x', 'm', 1, '')->riskScore);
        Assert::same(0, AiResponseMapper::map(['risk_score' => -50], 'x', 'm', 1, '')->riskScore);
    },

    'an unknown category becomes "other"' => function (): void {
        Assert::same('other', AiResponseMapper::map(['category' => 'witchcraft'], 'x', 'm', 1, '')->category);
    },

    'invalid severities are downgraded to low' => function (): void {
        $data = ['warning_signs' => [['code' => 'x', 'severity' => 'extreme']]];
        $r = AiResponseMapper::map($data, 'x', 'm', 1, '');
        Assert::same('low', $r->signals[0]['severity']);
    },

    'long summary text is capped defensively' => function (): void {
        $r = AiResponseMapper::map(['summary' => str_repeat('a', 5000)], 'x', 'm', 1, '');
        Assert::between(0, 600, strlen((string) $r->summary));
    },

    'extracts JSON from a plain object' => function (): void {
        $json = Prompt::extractJson('{"risk_level":"low","risk_score":5}');
        Assert::same('low', $json['risk_level'] ?? null);
    },

    'extracts JSON wrapped in markdown fences' => function (): void {
        $json = Prompt::extractJson("```json\n{\"risk_level\":\"high\"}\n```");
        Assert::same('high', $json['risk_level'] ?? null);
    },

    'extracts JSON surrounded by prose' => function (): void {
        $json = Prompt::extractJson('Here is my answer: {"ok":true} — hope that helps.');
        Assert::same(true, $json['ok'] ?? null);
    },

    'returns null for non-JSON output' => function (): void {
        Assert::same(null, Prompt::extractJson('I cannot help with that.'));
        Assert::same(null, Prompt::extractJson(''));
    },

    'the system prompt pins the language and asks only for JSON' => function (): void {
        $prompt = Prompt::system('ha');
        Assert::strContains('Hausa', $prompt);
        Assert::strContains('SINGLE JSON object', $prompt);
    },
];
