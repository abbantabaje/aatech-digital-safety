<?php
/**
 * Analysis engine tests: verifies the transparent blend of rule-based checks
 * and genuine AI output, and that AI is never faked.
 *
 * @package AATech\Tests
 * @license MIT
 */

declare(strict_types=1);

use AATech\AI\AiProviderInterface;
use AATech\AI\AiResult;
use AATech\AI\NullProvider;
use AATech\Analyzer;
use AATech\I18n;

/** Stub provider that simulates a SUCCESSFUL genuine AI response. */
final class StubAiProvider implements AiProviderInterface
{
    public function name(): string
    {
        return 'stub';
    }

    public function model(): string
    {
        return 'stub-model';
    }

    public function isConfigured(): bool
    {
        return true;
    }

    public function analyze(string $message, string $lang): AiResult
    {
        $r = new AiResult();
        $r->available = true;
        $r->provider = 'stub';
        $r->model = 'stub-model';
        $r->latencyMs = 123;
        $r->riskLevel = 'high';
        $r->riskScore = 90;
        $r->isScam = true;
        $r->category = 'phishing';
        $r->summary = 'This looks like a phishing attempt.';
        $r->advice = 'Do not click.';
        $r->signals = [[
            'code' => 'urgent_language',
            'label' => 'Urgent language',
            'explanation' => 'The message pressures you to act.',
            'severity' => 'high',
        ]];

        return $r;
    }
}

return [

    'with no AI configured, score equals the rule-based score' => function (): void {
        $t = I18n::boot('en');
        $analyzer = new Analyzer(new NullProvider());

        $result = $analyzer->analyze('URGENT: verify your OTP now at gtbank-secure-login.com', 'en', $t);

        Assert::false($result->aiAvailable, 'AI must be reported unavailable when unconfigured');
        Assert::same($result->heuristicScore, $result->riskScore, 'rules-only score must equal heuristic score');
        Assert::count(0, $result->aiSignals(), 'no AI signals may be fabricated');
        Assert::greaterThan(0, count($result->heuristicSignals()), 'rule signals should still be produced');
    },

    'unconfigured AI exposes a clear, honest message' => function (): void {
        $t = I18n::boot('en');
        $analyzer = new Analyzer(new NullProvider());
        $result = $analyzer->analyze('hello', 'en', $t);
        Assert::strContains('not configured', (string) $result->aiError);
    },

    'every signal is explicitly labelled heuristic or ai' => function (): void {
        $t = I18n::boot('en');
        $analyzer = new Analyzer(new NullProvider());
        $result = $analyzer->analyze('You have won! Send your PIN and OTP immediately.', 'en', $t);
        foreach ($result->signals as $signal) {
            Assert::contains($signal['source'], ['heuristic', 'ai'], 'source must be labelled');
        }
    },

    'with AI configured, score is a 60/40 blend of AI and rules' => function (): void {
        $t = I18n::boot('en');
        $analyzer = new Analyzer(new StubAiProvider());

        $message  = 'URGENT: verify your OTP now at gtbank-secure-login.com';
        $expected = (int) round(0.6 * 90 + 0.4 * \AATech\Heuristics::score(\AATech\Heuristics::analyse($message)));

        $result = $analyzer->analyze($message, 'en', $t);
        Assert::true($result->aiAvailable, 'AI should be available');
        Assert::same($expected, $result->riskScore, 'blended score must match the documented formula');
    },

    'AI category, scam flag and signals are surfaced' => function (): void {
        $t = I18n::boot('en');
        $analyzer = new Analyzer(new StubAiProvider());
        $result = $analyzer->analyze('anything', 'en', $t);

        Assert::same('phishing', $result->category, 'AI category should be used');
        Assert::true($result->isScam, 'AI scam flag should be used');
        Assert::count(1, $result->aiSignals(), 'AI signal should carry source=ai');
        Assert::same('ai', $result->aiSignals()[0]['source']);
    },

    'risk level thresholds are consistent' => function (): void {
        Assert::same('high', Analyzer::level(60));
        Assert::same('high', Analyzer::level(100));
        Assert::same('medium', Analyzer::level(28));
        Assert::same('medium', Analyzer::level(59));
        Assert::same('low', Analyzer::level(27));
        Assert::same('low', Analyzer::level(0));
    },

    'summary and advice are always populated in English' => function (): void {
        $t = I18n::boot('en');
        $analyzer = new Analyzer(new NullProvider());
        $result = $analyzer->analyze('You have won a prize, send your PIN', 'en', $t);
        Assert::greaterThan(0, strlen($result->summary), 'summary must not be empty');
        Assert::greaterThan(0, strlen($result->advice), 'advice must not be empty');
    },

    'output is available in Hausa when requested' => function (): void {
        $t = I18n::boot('ha');
        $analyzer = new Analyzer(new NullProvider());
        $result = $analyzer->analyze('An ce ka aika OTP da PIN cikin gaggawa', 'ha', $t);
        Assert::same('ha', $t->locale());
        Assert::greaterThan(0, strlen($result->summary));
    },
];
