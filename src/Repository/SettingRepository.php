<?php
/**
 * Runtime settings key/value store (non-secret values only).
 *
 * @package AATech\Repository
 * @license MIT
 */

declare(strict_types=1);

namespace AATech\Repository;

use AATech\Database;

final class SettingRepository
{
    public function __construct(private Database $db)
    {
    }

    public function get(string $key, ?string $default = null): ?string
    {
        $row = $this->db->fetchOne('SELECT setting_value FROM settings WHERE setting_key = :k', ['k' => $key]);

        return $row === null ? $default : (string) $row['setting_value'];
    }

    public function set(string $key, string $value): void
    {
        $this->db->execute(
            'INSERT INTO settings (setting_key, setting_value) VALUES (:k, :v)
             ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)',
            ['k' => $key, 'v' => $value]
        );
    }

    public function bool(string $key, bool $default = false): bool
    {
        $value = $this->get($key);

        return $value === null ? $default : $value === '1';
    }
}
