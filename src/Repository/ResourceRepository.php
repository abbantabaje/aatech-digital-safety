<?php
/**
 * Educational resource persistence.
 *
 * @package AATech\Repository
 * @license MIT
 */

declare(strict_types=1);

namespace AATech\Repository;

use AATech\Database;

final class ResourceRepository
{
    public function __construct(private Database $db)
    {
    }

    /** @return array<int,array<string,mixed>> */
    public function published(): array
    {
        return $this->db->fetchAll(
            'SELECT * FROM resources WHERE is_published = 1 ORDER BY sort_order ASC, id ASC'
        );
    }

    /** @return array<int,array<string,mixed>> */
    public function all(): array
    {
        return $this->db->fetchAll('SELECT * FROM resources ORDER BY sort_order ASC, id ASC');
    }

    /** @return array<string,mixed>|null */
    public function findBySlug(string $slug, bool $onlyPublished = true): ?array
    {
        $sql = 'SELECT * FROM resources WHERE slug = :s';
        if ($onlyPublished) {
            $sql .= ' AND is_published = 1';
        }
        $sql .= ' LIMIT 1';

        return $this->db->fetchOne($sql, ['s' => $slug]);
    }

    /** @return array<string,mixed>|null */
    public function find(int $id): ?array
    {
        return $this->db->fetchOne('SELECT * FROM resources WHERE id = :id', ['id' => $id]);
    }

    /** @return array<int,string> */
    public function categories(): array
    {
        $rows = $this->db->fetchAll('SELECT DISTINCT category FROM resources WHERE is_published = 1 ORDER BY category');

        return array_map(static fn (array $r): string => (string) $r['category'], $rows);
    }

    /**
     * @param array<string,mixed> $data
     */
    public function create(array $data): int
    {
        $this->db->execute(
            'INSERT INTO resources
                (slug, category, icon, title_en, title_ha, summary_en, summary_ha, body_en, body_ha,
                 reading_minutes, sort_order, is_published)
             VALUES
                (:slug, :category, :icon, :title_en, :title_ha, :summary_en, :summary_ha, :body_en, :body_ha,
                 :reading_minutes, :sort_order, :is_published)',
            $data
        );

        return $this->db->lastInsertId();
    }

    /**
     * @param array<string,mixed> $data
     */
    public function update(int $id, array $data): void
    {
        $data['id'] = $id;
        $this->db->execute(
            'UPDATE resources SET
                slug = :slug, category = :category, icon = :icon,
                title_en = :title_en, title_ha = :title_ha,
                summary_en = :summary_en, summary_ha = :summary_ha,
                body_en = :body_en, body_ha = :body_ha,
                reading_minutes = :reading_minutes, sort_order = :sort_order, is_published = :is_published
             WHERE id = :id',
            $data
        );
    }

    public function setPublished(int $id, bool $published): void
    {
        $this->db->execute('UPDATE resources SET is_published = :p WHERE id = :id', ['p' => $published ? 1 : 0, 'id' => $id]);
    }

    public function delete(int $id): void
    {
        $this->db->execute('DELETE FROM resources WHERE id = :id', ['id' => $id]);
    }

    public function countPublished(): int
    {
        $row = $this->db->fetchOne('SELECT COUNT(*) AS c FROM resources WHERE is_published = 1');

        return (int) ($row['c'] ?? 0);
    }
}
