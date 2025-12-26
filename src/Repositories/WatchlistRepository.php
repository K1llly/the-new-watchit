<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;

class WatchlistRepository
{
    private Database $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function findByUser(int $userId): array
    {
        return $this->db->query(
            "SELECT * FROM watchlists WHERE user_id = :user_id ORDER BY created_at DESC",
            ['user_id' => $userId]
        );
    }

    public function find(int $id): ?array
    {
        return $this->db->queryOne(
            "SELECT * FROM watchlists WHERE id = :id",
            ['id' => $id]
        );
    }

    public function create(array $data): int
    {
        // Generate slug from name
        $slug = $this->generateUniqueSlug($data['name'], $data['user_id']);

        $this->db->execute(
            "INSERT INTO watchlists (user_id, name, slug, description, is_public)
             VALUES (:user_id, :name, :slug, :description, :is_public)",
            [
                'user_id' => $data['user_id'],
                'name' => $data['name'],
                'slug' => $slug,
                'description' => $data['description'] ?? null,
                'is_public' => $data['is_public'] ?? 0,
            ]
        );

        return (int) $this->db->lastInsertId();
    }

    private function generateUniqueSlug(string $name, int $userId): string
    {
        // Create base slug from name
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name), '-'));

        // Check if slug exists for this user
        $exists = $this->db->queryValue(
            "SELECT COUNT(*) FROM watchlists WHERE user_id = :user_id AND slug = :slug",
            ['user_id' => $userId, 'slug' => $slug]
        );

        // If exists, append a number
        if ($exists) {
            $counter = 1;
            do {
                $newSlug = $slug . '-' . $counter;
                $exists = $this->db->queryValue(
                    "SELECT COUNT(*) FROM watchlists WHERE user_id = :user_id AND slug = :slug",
                    ['user_id' => $userId, 'slug' => $newSlug]
                );
                $counter++;
            } while ($exists);
            $slug = $newSlug;
        }

        return $slug;
    }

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

        $sql = "UPDATE watchlists SET " . implode(', ', $fields) . " WHERE id = :id";
        return $this->db->execute($sql, $params) > 0;
    }

    public function delete(int $id): bool
    {
        return $this->db->execute(
            "DELETE FROM watchlists WHERE id = :id",
            ['id' => $id]
        ) > 0;
    }

    public function getPublicWatchlists(int $limit = 20): array
    {
        return $this->db->query(
            "SELECT w.*, u.username
             FROM watchlists w
             JOIN users u ON w.user_id = u.id
             WHERE w.is_public = 1
             ORDER BY w.created_at DESC
             LIMIT :limit",
            ['limit' => $limit]
        );
    }

    /**
     * Add a movie to a watchlist
     */
    public function addMovie(int $watchlistId, int $movieId, int $userId): bool
    {
        // Check if movie is already in watchlist
        $exists = $this->db->queryOne(
            "SELECT id FROM watchlist_items
             WHERE watchlist_id = :watchlist_id AND movie_id = :movie_id",
            ['watchlist_id' => $watchlistId, 'movie_id' => $movieId]
        );

        if ($exists) {
            return false; // Already in watchlist
        }

        // Get next position
        $maxPosition = $this->db->queryValue(
            "SELECT COALESCE(MAX(position), 0) FROM watchlist_items
             WHERE watchlist_id = :watchlist_id",
            ['watchlist_id' => $watchlistId]
        );

        return $this->db->execute(
            "INSERT INTO watchlist_items (watchlist_id, movie_id, added_by_user_id, position)
             VALUES (:watchlist_id, :movie_id, :added_by_user_id, :position)",
            [
                'watchlist_id' => $watchlistId,
                'movie_id' => $movieId,
                'added_by_user_id' => $userId,
                'position' => (int)$maxPosition + 1
            ]
        ) > 0;
    }

    /**
     * Remove a movie from a watchlist
     */
    public function removeMovie(int $watchlistId, int $movieId): bool
    {
        return $this->db->execute(
            "DELETE FROM watchlist_items
             WHERE watchlist_id = :watchlist_id AND movie_id = :movie_id",
            ['watchlist_id' => $watchlistId, 'movie_id' => $movieId]
        ) > 0;
    }

    /**
     * Check if a movie is in a watchlist
     */
    public function hasMovie(int $watchlistId, int $movieId): bool
    {
        $result = $this->db->queryOne(
            "SELECT id FROM watchlist_items
             WHERE watchlist_id = :watchlist_id AND movie_id = :movie_id",
            ['watchlist_id' => $watchlistId, 'movie_id' => $movieId]
        );

        return $result !== null;
    }

    /**
     * Get movies in a watchlist
     */
    public function getMovies(int $watchlistId): array
    {
        return $this->db->query(
            "SELECT m.*,
                    wi.added_at, wi.notes, wi.position
             FROM watchlist_items wi
             JOIN movies m ON wi.movie_id = m.id
             WHERE wi.watchlist_id = :watchlist_id
             ORDER BY wi.position ASC",
            ['watchlist_id' => $watchlistId]
        );
    }

    /**
     * Get count of movies in a watchlist
     */
    public function getMovieCount(int $watchlistId): int
    {
        return (int) $this->db->queryValue(
            "SELECT COUNT(*) FROM watchlist_items WHERE watchlist_id = :watchlist_id",
            ['watchlist_id' => $watchlistId]
        );
    }

    /**
     * Get or create default watchlist for user
     */
    public function getOrCreateDefaultWatchlist(int $userId): array
    {
        // Try to find existing "My Watchlist" or first watchlist
        $watchlist = $this->db->queryOne(
            "SELECT * FROM watchlists
             WHERE user_id = :user_id
             ORDER BY created_at ASC
             LIMIT 1",
            ['user_id' => $userId]
        );

        if ($watchlist) {
            return $watchlist;
        }

        // Create default watchlist
        $watchlistId = $this->create([
            'user_id' => $userId,
            'name' => 'My Watchlist',
            'description' => 'My default watchlist',
            'is_public' => 0
        ]);

        return $this->find($watchlistId);
    }
}
