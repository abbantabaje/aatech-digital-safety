<?php
/**
 * Database-backed fixed-window rate limiter used to protect the public
 * analyzer and the admin login from abuse.
 *
 * @package AATech
 * @license MIT
 */

declare(strict_types=1);

namespace AATech;

final class RateLimiter
{
    public function __construct(private Database $db)
    {
    }

    /**
     * Register a hit and report whether the caller has exceeded the limit.
     *
     * @return array{allowed:bool,hits:int,limit:int,retry_after:int}
     */
    public function hit(string $bucket, string $keyHash, int $limit, int $window): array
    {
        $window = max(1, $window);
        $now     = time();
        $start   = $now - ($now % $window);

        $this->db->execute(
            'INSERT INTO rate_limits (bucket, key_hash, window_start, hits)
             VALUES (:b, :k, :w, 1)
             ON DUPLICATE KEY UPDATE hits = hits + 1',
            ['b' => $bucket, 'k' => $keyHash, 'w' => $start]
        );

        $row   = $this->db->fetchOne(
            'SELECT hits FROM rate_limits WHERE bucket = :b AND key_hash = :k AND window_start = :w',
            ['b' => $bucket, 'k' => $keyHash, 'w' => $start]
        );
        $hits  = (int) ($row['hits'] ?? 1);
        $retry = max(0, ($start + $window) - $now);

        return [
            'allowed'      => $hits <= $limit,
            'hits'         => $hits,
            'limit'        => $limit,
            'retry_after'  => $retry,
        ];
    }

    /** House-keeping: remove expired windows (called opportunistically). */
    public function prune(int $keepSeconds = 86400): void
    {
        $this->db->execute('DELETE FROM rate_limits WHERE window_start < :t', ['t' => time() - $keepSeconds]);
    }
}
