<?php
/**
 * Value object describing the outcome of an AI (or rule-based) analysis.
 *
 * @package AATech\AI
 * @license MIT
 */

declare(strict_types=1);

namespace AATech\AI;

final class AiResult
{
    /** True only when a genuine AI API call succeeded and returned usable data. */
    public bool $available = false;

    /** Human-readable reason when the AI call could not be completed. */
    public ?string $error = null;

    public ?string $provider = null;
    public ?string $model = null;
    public ?int $latencyMs = null;

    /** @var 'low'|'medium'|'high'|'unknown' */
    public string $riskLevel = 'unknown';
    public int $riskScore = 0;
    public bool $isScam = false;
    public ?string $category = null;

    public ?string $summary = null;
    public ?string $advice = null;

    /** @var array<int,array{code:string,label:string,explanation:string,severity:string}> */
    public array $signals = [];

    public ?string $rawResponse = null;

    public static function unavailable(string $error, ?string $provider = null, ?string $model = null): self
    {
        $result           = new self();
        $result->available = false;
        $result->error     = $error;
        $result->provider  = $provider;
        $result->model     = $model;

        return $result;
    }

    /** @return array<string,mixed> */
    public function toArray(): array
    {
        return [
            'available'   => $this->available,
            'error'       => $this->error,
            'provider'    => $this->provider,
            'model'       => $this->model,
            'latency_ms'  => $this->latencyMs,
            'risk_level'  => $this->riskLevel,
            'risk_score'  => $this->riskScore,
            'is_scam'     => $this->isScam,
            'category'    => $this->category,
            'summary'     => $this->summary,
            'advice'      => $this->advice,
            'signals'     => $this->signals,
        ];
    }
}
