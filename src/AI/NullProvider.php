<?php
/**
 * Provider used when no genuine AI backend is configured. It never fabricates
 * a result: callers can see that a real configuration is required.
 *
 * @package AATech\AI
 * @license MIT
 */

declare(strict_types=1);

namespace AATech\AI;

final class NullProvider implements AiProviderInterface
{
    public function name(): string
    {
        return 'none';
    }

    public function model(): string
    {
        return '';
    }

    public function isConfigured(): bool
    {
        return false;
    }

    public function analyze(string $message, string $lang): AiResult
    {
        return AiResult::unavailable(
            'AI analysis is not configured for this deployment. Set AI_ENABLED=true and provide an AI_API_KEY in the environment to enable genuine AI analysis. Rule-based checks below are still active.',
            'none',
            ''
        );
    }
}
