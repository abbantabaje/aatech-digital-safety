<?php
/**
 * Persistence for analyses and their warning signals.
 *
 * PRIVACY: the raw message is only stored when the caller explicitly passes a
 * flag AND retention is enabled. Default behaviour stores metadata only.
 *
 * @package AATech\Repository
 * @license MIT
 */

declare(strict_types=1);

namespace AATech\Repository;

use AATech\AnalysisResult;
use AATech\Database;

final class AnalysisRepository
{
    public function __construct(private Database $db, private bool $allowRawStorage = false)
    {
    }

    /**
     * Persist an analysis and return its public reference code.
     *
     * @param array<string,mixed> $meta Extra metadata (ip_hash, reference, lang).
     */
    public function save(string $rawMessage, AnalysisResult $result, array $meta = []): string
    {
        $reference = (string) ($meta['reference'] ?? '');
        $storeRaw  = $this->allowRawStorage && !empty($meta['store_raw']);

        $this->db->execute(
            'INSERT INTO analyses
                (reference, lang, content_sha256, content_length, risk_level, risk_score,
                 is_scam, category, ai_used, ai_provider, ai_model, ai_latency_ms, ai_error,
                 summary, advice, raw_stored, raw_content, ip_hash)
             VALUES
                (:reference, :lang, :hash, :length, :risk_level, :risk_score,
                 :is_scam, :category, :ai_used, :ai_provider, :ai_model, :ai_latency_ms, :ai_error,
                 :summary, :advice, :raw_stored, :raw_content, :ip_hash)',
            [
                'reference'     => $reference,
                'lang'          => (string) ($meta['lang'] ?? 'en'),
                'hash'          => hash('sha256', $rawMessage),
                'length'        => mb_strlen($rawMessage),
                'risk_level'    => $result->riskLevel,
                'risk_score'    => $result->riskScore,
                'is_scam'       => $result->isScam ? 1 : 0,
                'category'      => $result->category,
                'ai_used'       => $result->aiAvailable ? 1 : 0,
                'ai_provider'   => $result->aiProvider,
                'ai_model'      => $result->aiModel,
                'ai_latency_ms' => $result->aiLatencyMs,
                'ai_error'      => $result->aiError !== null ? mb_substr($result->aiError, 0, 255) : null,
                'summary'       => $result->summary,
                'advice'        => $result->advice,
                'raw_stored'    => $storeRaw ? 1 : 0,
                'raw_content'   => $storeRaw ? $rawMessage : null,
                'ip_hash'       => $meta['ip_hash'] ?? null,
            ]
        );

        $analysisId = $this->db->lastInsertId();

        $signals = [];
        foreach ($result->signals as $signal) {
            $signals[] = [
                'analysis_id' => $analysisId,
                'source'      => $signal['source'],
                'code'        => $signal['code'],
                'severity'    => $signal['severity'],
                'weight'      => (int) $signal['weight'],
                'detail'      => mb_substr((string) $signal['label'], 0, 500),
            ];
        }
        $this->insertSignals($signals);

        return $reference;
    }

    /**
     * @param array<int,array<string,mixed>> $signals
     */
    private function insertSignals(array $signals): void
    {
        if ($signals === []) {
            return;
        }

        $stmt = $this->db->pdo()->prepare(
            'INSERT INTO analysis_signals (analysis_id, source, code, severity, weight, detail)
             VALUES (:analysis_id, :source, :code, :severity, :weight, :detail)'
        );

        foreach ($signals as $signal) {
            $stmt->execute($signal);
        }
    }

    /** @return array<string,mixed>|null */
    public function findByReference(string $reference): ?array
    {
        return $this->db->fetchOne('SELECT * FROM analyses WHERE reference = :r', ['r' => $reference]);
    }

    /** @return array<int,array<string,mixed>> */
    public function signalsFor(int $analysisId): array
    {
        return $this->db->fetchAll(
            'SELECT source, code, severity, weight, detail FROM analysis_signals WHERE analysis_id = :id ORDER BY source, id',
            ['id' => $analysisId]
        );
    }

    /** @return array<string,int|float> Aggregate counters for the dashboard. */
    public function stats(): array
    {
        $totals = $this->db->fetchOne(
            "SELECT
                COUNT(*) AS total,
                SUM(ai_used = 1) AS ai_used,
                SUM(risk_level = 'high') AS high,
                SUM(risk_level = 'medium') AS medium,
                SUM(risk_level = 'low') AS low,
                SUM(is_scam = 1) AS scams,
                ROUND(AVG(risk_score), 1) AS avg_score,
                SUM(created_at >= (UTC_TIMESTAMP() - INTERVAL 7 DAY)) AS last7
             FROM analyses"
        ) ?? [];

        return [
            'total'    => (int) ($totals['total'] ?? 0),
            'ai_used'  => (int) ($totals['ai_used'] ?? 0),
            'high'     => (int) ($totals['high'] ?? 0),
            'medium'   => (int) ($totals['medium'] ?? 0),
            'low'      => (int) ($totals['low'] ?? 0),
            'scams'    => (int) ($totals['scams'] ?? 0),
            'avg_score' => (float) ($totals['avg_score'] ?? 0),
            'last7'    => (int) ($totals['last7'] ?? 0),
        ];
    }

    /** @return array<int,array<string,mixed>> */
    public function recent(int $limit = 20, ?string $risk = null): array
    {
        $limit = max(1, min(200, $limit));
        if ($risk !== null && in_array($risk, ['low', 'medium', 'high', 'unknown'], true)) {
            return $this->db->fetchAll(
                "SELECT id, reference, lang, risk_level, risk_score, is_scam, category, ai_used, created_at
                   FROM analyses WHERE risk_level = :r ORDER BY created_at DESC LIMIT {$limit}",
                ['r' => $risk]
            );
        }

        return $this->db->fetchAll(
            "SELECT id, reference, lang, risk_level, risk_score, is_scam, category, ai_used, created_at
               FROM analyses ORDER BY created_at DESC LIMIT {$limit}"
        );
    }

    /** @return array<int,array{code:string,count:int}> Most common signals. */
    public function topSignals(int $limit = 8): array
    {
        $limit = max(1, min(50, $limit));

        return $this->db->fetchAll(
            "SELECT code, COUNT(*) AS count
               FROM analysis_signals
              GROUP BY code
              ORDER BY count DESC
              LIMIT {$limit}"
        );
    }

    /** @return array<int,array{day:string,total:int}> Daily volume for 14 days. */
    public function dailyVolume(int $days = 14): array
    {
        $days = max(1, min(60, $days));

        return $this->db->fetchAll(
            "SELECT DATE(created_at) AS day, COUNT(*) AS total
               FROM analyses
              WHERE created_at >= (UTC_TIMESTAMP() - INTERVAL {$days} DAY)
              GROUP BY DATE(created_at)
              ORDER BY day ASC"
        );
    }
}
