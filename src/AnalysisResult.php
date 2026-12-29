<?php
/**
 * Combined analysis result returned to the presentation layer.
 *
 * @package AATech
 * @license MIT
 */

declare(strict_types=1);

namespace AATech;

final class AnalysisResult
{
    public string $riskLevel = 'unknown';
    public int $riskScore = 0;
    public string $category = 'other';
    public bool $isScam = false;

    public string $summary = '';
    public string $advice = '';

    public bool $aiAvailable = false;
    public ?string $aiError = null;
    public ?string $aiProvider = null;
    public ?string $aiModel = null;
    public ?int $aiLatencyMs = null;

    public int $heuristicScore = 0;
    public ?int $aiScore = null;

    /**
     * @var array<int,array{source:string,code:string,label:string,explanation:string,severity:string,weight:int}>
     */
    public array $signals = [];

    /** @return array<int,array<string,mixed>> Only the genuine AI signals. */
    public function aiSignals(): array
    {
        return array_values(array_filter($this->signals, static fn (array $s): bool => $s['source'] === 'ai'));
    }

    /** @return array<int,array<string,mixed>> Only the rule-based signals. */
    public function heuristicSignals(): array
    {
        return array_values(array_filter($this->signals, static fn (array $s): bool => $s['source'] === 'heuristic'));
    }
}
