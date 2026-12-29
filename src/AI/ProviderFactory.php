<?php
/**
 * Creates the appropriate AI provider from configuration.
 *
 * @package AATech\AI
 * @license MIT
 */

declare(strict_types=1);

namespace AATech\AI;

final class ProviderFactory
{
    /**
     * @param array<string,mixed> $aiConfig The "ai" section of the config array.
     */
    public static function make(array $aiConfig): AiProviderInterface
    {
        if (empty($aiConfig['enabled']) || empty($aiConfig['api_key'])) {
            return new NullProvider();
        }

        return match (strtolower((string) ($aiConfig['provider'] ?? 'openai'))) {
            'gemini' => new GeminiProvider($aiConfig),
            default  => new OpenAICompatibleProvider($aiConfig),
        };
    }
}
