<?php
/**
 * Model: User
 * Mengelola data pengguna, autentikasi, dan sesi akun.
 */
require_once APP_PATH . '/core/Model.php';

class User extends Model
{
    public function getByUsername(string $username): array|false
    {
        return $this->query(
            'SELECT * FROM users WHERE username = ?',
            [strtolower(trim($username))]
        )->fetch();
    }

    public function getById(int $id): array|false
    {
        return $this->query(
            'SELECT id, username, nama_lengkap, role, created_at FROM users WHERE id = ?',
            [$id]
        )->fetch();
    }

    public function getAll(): array
    {
        return $this->query(
            'SELECT id, username, nama_lengkap, role, created_at FROM users ORDER BY id ASC'
        )->fetchAll();
    }

    public function verifyPassword(string $password, string $hash): bool
    {
        return password_verify($password, $hash);
    }
}
