<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;

/**
 * User Repository
 *
 * Handles all database operations for users.
 */
class UserRepository
{
    private Database $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /**
     * Find user by ID
     */
    public function find(int $id): ?array
    {
        return $this->db->queryOne(
            "SELECT id, username, email, bio, avatar_path, role, is_active, created_at
             FROM users WHERE id = :id",
            ['id' => $id]
        );
    }

    /**
     * Find user by ID with password (for authentication)
     */
    public function findWithPassword(int $id): ?array
    {
        return $this->db->queryOne(
            "SELECT * FROM users WHERE id = :id",
            ['id' => $id]
        );
    }

    /**
     * Find user by email
     */
    public function findByEmail(string $email): ?array
    {
        return $this->db->queryOne(
            "SELECT id, username, email, avatar_path, role, is_active
             FROM users WHERE email = :email",
            ['email' => $email]
        );
    }

    /**
     * Find user by email with password
     */
    public function findByEmailWithPassword(string $email): ?array
    {
        return $this->db->queryOne(
            "SELECT * FROM users WHERE email = :email",
            ['email' => $email]
        );
    }

    /**
     * Find user by username
     */
    public function findByUsername(string $username): ?array
    {
        return $this->db->queryOne(
            "SELECT id, username, email, bio, avatar_path, role, is_active, created_at
             FROM users WHERE username = :username",
            ['username' => $username]
        );
    }

    /**
     * Find user by username with password
     */
    public function findByUsernameWithPassword(string $username): ?array
    {
        return $this->db->queryOne(
            "SELECT * FROM users WHERE username = :username",
            ['username' => $username]
        );
    }

    /**
     * Find user by remember token
     */
    public function findByRememberToken(string $token): ?array
    {
        $hashedToken = hash('sha256', $token);
        return $this->db->queryOne(
            "SELECT id, username, email, avatar_path, role, is_active
             FROM users WHERE remember_token = :token AND is_active = 1",
            ['token' => $hashedToken]
        );
    }

    /**
     * Create a new user
     */
    public function create(array $data): int
    {
        $this->db->execute(
            "INSERT INTO users (username, email, password_hash)
             VALUES (:username, :email, :password_hash)",
            [
                'username' => $data['username'],
                'email' => $data['email'],
                'password_hash' => $data['password_hash'],
            ]
        );

        return (int) $this->db->lastInsertId();
    }

    /**
     * Update user data
     */
    public function update(int $id, array $data): bool
    {
        $fields = [];
        $params = ['id' => $id];

        foreach ($data as $key => $value) {
            $fields[] = "$key = :$key";
            $params[$key] = $value;
        }

        if (empty($fields)) {
            return false;
        }

        $sql = "UPDATE users SET " . implode(', ', $fields) . " WHERE id = :id";
        return $this->db->execute($sql, $params) > 0;
    }

    /**
     * Delete user
     */
    public function delete(int $id): bool
    {
        return $this->db->execute(
            "DELETE FROM users WHERE id = :id",
            ['id' => $id]
        ) > 0;
    }

    /**
     * Check if email exists
     */
    public function emailExists(string $email, ?int $excludeUserId = null): bool
    {
        $sql = "SELECT 1 FROM users WHERE email = :email";
        $params = ['email' => $email];

        if ($excludeUserId) {
            $sql .= " AND id != :exclude_id";
            $params['exclude_id'] = $excludeUserId;
        }

        return (bool) $this->db->queryValue($sql, $params);
    }

    /**
     * Check if username exists
     */
    public function usernameExists(string $username, ?int $excludeUserId = null): bool
    {
        $sql = "SELECT 1 FROM users WHERE username = :username";
        $params = ['username' => $username];

        if ($excludeUserId) {
            $sql .= " AND id != :exclude_id";
            $params['exclude_id'] = $excludeUserId;
        }

        return (bool) $this->db->queryValue($sql, $params);
    }

    /**
     * Get user statistics
     */
    public function getStats(int $userId): array
    {
        $stats = $this->db->queryOne(
            "SELECT
                (SELECT COUNT(*) FROM ratings WHERE user_id = :id1) as total_ratings,
                (SELECT COUNT(*) FROM watchlists WHERE user_id = :id2) as watchlists_count",
            [
                'id1' => $userId,
                'id2' => $userId,
            ]
        );

        return $stats ?: [
            'total_ratings' => 0,
            'watchlists_count' => 0,
        ];
    }

    /**
     * Get all users (paginated)
     */
    public function getAll(int $limit = 20, int $offset = 0): array
    {
        return $this->db->query(
            "SELECT id, username, email, avatar_path, role, is_active, created_at
             FROM users
             ORDER BY created_at DESC
             LIMIT :limit OFFSET :offset",
            ['limit' => $limit, 'offset' => $offset]
        );
    }

    /**
     * Count all users
     */
    public function count(): int
    {
        return (int) $this->db->queryValue("SELECT COUNT(*) FROM users");
    }

    /**
     * Search users
     */
    public function search(string $query, int $limit = 20): array
    {
        $searchTerm = '%' . $query . '%';
        return $this->db->query(
            "SELECT id, username, email, avatar_path, role
             FROM users
             WHERE username LIKE :query OR email LIKE :query2
             ORDER BY username
             LIMIT :limit",
            [
                'query' => $searchTerm,
                'query2' => $searchTerm,
                'limit' => $limit,
            ]
        );
    }
}
