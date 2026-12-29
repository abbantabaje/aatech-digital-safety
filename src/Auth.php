<?php
/**
 * Administrator authentication with password hashing and lockout.
 *
 * @package AATech
 * @license MIT
 */

declare(strict_types=1);

namespace AATech;

final class Auth
{
    private const MAX_ATTEMPTS = 5;
    private const LOCK_MINUTES = 15;

    public function __construct(private Database $db)
    {
    }

    /**
     * Attempt to authenticate an administrator.
     *
     * @return array{ok:bool,message:string}
     */
    public function attempt(string $username, string $password, string $ipHash): array
    {
        $user = $this->db->fetchOne(
            'SELECT * FROM admin_users WHERE username = :u LIMIT 1',
            ['u' => $username]
        );

        if ($user === null) {
            // Constant-ish time: still run a dummy verify.
            password_verify($password, '$2y$12$........................................');

            return ['ok' => false, 'message' => 'Invalid credentials.'];
        }

        if ($user['locked_until'] !== null && strtotime((string) $user['locked_until']) > time()) {
            return ['ok' => false, 'message' => 'Account temporarily locked. Try again later.'];
        }

        if (!password_verify($password, (string) $user['password_hash'])) {
            $this->registerFailure((int) $user['id'], (int) $user['failed_attempts']);

            return ['ok' => false, 'message' => 'Invalid credentials.'];
        }

        // Success: upgrade hash if needed, reset counters, rotate session.
        if (password_needs_rehash((string) $user['password_hash'], PASSWORD_DEFAULT)) {
            $this->db->execute(
                'UPDATE admin_users SET password_hash = :h WHERE id = :id',
                ['h' => password_hash($password, PASSWORD_DEFAULT), 'id' => $user['id']]
            );
        }

        $this->db->execute(
            'UPDATE admin_users
                SET failed_attempts = 0, locked_until = NULL, last_login_at = UTC_TIMESTAMP(), last_login_ip_hash = :ip
              WHERE id = :id',
            ['ip' => $ipHash, 'id' => $user['id']]
        );

        Session::regenerate();
        $_SESSION['admin_id']   = (int) $user['id'];
        $_SESSION['admin_name'] = (string) $user['username'];
        $_SESSION['admin_role'] = (string) $user['role'];

        return ['ok' => true, 'message' => 'Welcome back.'];
    }

    private function registerFailure(int $userId, int $current): void
    {
        $attempts = $current + 1;
        if ($attempts >= self::MAX_ATTEMPTS) {
            $this->db->execute(
                'UPDATE admin_users
                    SET failed_attempts = :a, locked_until = DATE_ADD(UTC_TIMESTAMP(), INTERVAL :m MINUTE)
                  WHERE id = :id',
                ['a' => $attempts, 'm' => self::LOCK_MINUTES, 'id' => $userId]
            );

            return;
        }

        $this->db->execute(
            'UPDATE admin_users SET failed_attempts = :a WHERE id = :id',
            ['a' => $attempts, 'id' => $userId]
        );
    }

    public function check(): bool
    {
        return isset($_SESSION['admin_id']);
    }

    public function user(): ?array
    {
        if (!$this->check()) {
            return null;
        }

        return [
            'id'   => (int) $_SESSION['admin_id'],
            'name' => (string) ($_SESSION['admin_name'] ?? ''),
            'role' => (string) ($_SESSION['admin_role'] ?? 'admin'),
        ];
    }

    public function logout(): void
    {
        $_SESSION = [];
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_destroy();
        }
    }

    public function requireLogin(string $loginUrl = 'login.php'): void
    {
        if (!$this->check()) {
            header('Location: ' . $loginUrl);
            exit;
        }
    }
}
