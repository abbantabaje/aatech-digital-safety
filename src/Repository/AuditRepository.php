<?php
/**
 * Administrator audit trail.
 *
 * @package AATech\Repository
 * @license MIT
 */

declare(strict_types=1);

namespace AATech\Repository;

use AATech\Database;

final class AuditRepository
{
    public function __construct(private Database $db)
    {
    }

    public function log(?int $adminId, string $action, ?string $entity = null, ?string $entityId = null, ?string $detail = null, ?string $ipHash = null): void
    {
        $this->db->execute(
            'INSERT INTO audit_log (admin_id, action, entity, entity_id, detail, ip_hash)
             VALUES (:admin_id, :action, :entity, :entity_id, :detail, :ip_hash)',
            [
                'admin_id'  => $adminId,
                'action'    => $action,
                'entity'    => $entity,
                'entity_id' => $entityId,
                'detail'    => $detail !== null ? mb_substr($detail, 0, 255) : null,
                'ip_hash'   => $ipHash,
            ]
        );
    }

    /** @return array<int,array<string,mixed>> */
    public function recent(int $limit = 30): array
    {
        $limit = max(1, min(200, $limit));

        return $this->db->fetchAll(
            "SELECT a.action, a.entity, a.entity_id, a.detail, a.created_at, u.username
               FROM audit_log a
          LEFT JOIN admin_users u ON u.id = a.admin_id
           ORDER BY a.created_at DESC
              LIMIT {$limit}"
        );
    }
}
