<?php
/**
 * Contract for AI analysis providers.
 *
 * @package AATech\AI
 * @license MIT
 */

declare(strict_types=1);

namespace AATech\AI;

interface AiProviderInterface
{
    /** Provider identifier, e.g. "openai" or "gemini". */
    public function name(): string;

    /** Configured model name. */
    public function model(): string;

    /** True when the provider has everything it needs to make a real call. */
    public function isConfigured(): bool;

    /**
     * Analyse a suspicious message with a GENUINE API call.
     *
     * @param string $message The (already sanitised) message text.
     * @param string $lang    Target language for the human-readable output.
     */
    public function analyze(string $message, string $lang): AiResult;
}
