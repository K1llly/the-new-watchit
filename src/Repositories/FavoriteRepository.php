<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;

/**
 * Favorite Repository
 *
 * Handles all database operations for user favorites (top 5 movies).
 */
class FavoriteRepository
{
    private Database $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /**
     * Get user's top 5 favorites (ordered by position)
     */
    public function getUserFavorites(int $userId): array
    {
        return $this->db->query(
            "SELECT f.*,
                    m.title, m.slug, m.poster_path,
                    m.release_year as release_year,
                    m.average_rating,
                    GROUP_CONCAT(g.name SEPARATOR ', ') as genres
             FROM user_favorites f
             JOIN movies m ON f.movie_id = m.id
             LEFT JOIN movie_genres mg ON m.id = mg.movie_id
             LEFT JOIN genres g ON mg.genre_id = g.id
             WHERE f.user_id = :user_id
             GROUP BY f.id
             ORDER BY f.position ASC",
            ['user_id' => $userId]
        );
    }

    /**
     * Add or update favorite at specific position
     */
    public function setFavorite(int $userId, int $movieId, int $position): bool
    {
        // Remove movie from any existing position for this user
        $this->db->execute(
            "DELETE FROM user_favorites
             WHERE user_id = :user_id AND movie_id = :movie_id",
            ['user_id' => $userId, 'movie_id' => $movieId]
        );

        // Shift existing favorites if needed (to make room at this position)
        $this->db->execute(
            "UPDATE user_favorites
             SET position = position + 1
             WHERE user_id = :user_id AND position >= :position
             ORDER BY position DESC",
            ['user_id' => $userId, 'position' => $position]
        );

        // Insert at specified position
        $result = $this->db->execute(
            "INSERT INTO user_favorites (user_id, movie_id, position)
             VALUES (:user_id, :movie_id, :position)
             ON DUPLICATE KEY UPDATE movie_id = VALUES(movie_id)",
            ['user_id' => $userId, 'movie_id' => $movieId, 'position' => $position]
        );

        return $result > 0;
    }

    /**
     * Remove favorite
     */
    public function removeFavorite(int $userId, int $movieId): bool
    {
        $result = $this->db->execute(
            "DELETE FROM user_favorites
             WHERE user_id = :user_id AND movie_id = :movie_id",
            ['user_id' => $userId, 'movie_id' => $movieId]
        );

        // Reorder remaining favorites to fill gaps
        if ($result > 0) {
            $this->reorderFavorites($userId);
        }

        return $result > 0;
    }

    /**
     * Reorder favorites to fill gaps in positions
     */
    private function reorderFavorites(int $userId): void
    {
        $favorites = $this->db->query(
            "SELECT id FROM user_favorites
             WHERE user_id = :user_id
             ORDER BY position ASC",
            ['user_id' => $userId]
        );

        foreach ($favorites as $index => $fav) {
            $this->db->execute(
                "UPDATE user_favorites SET position = :position WHERE id = :id",
                ['position' => $index + 1, 'id' => $fav['id']]
            );
        }
    }

    /**
     * Update positions of multiple favorites (for drag-drop reordering)
     */
    public function updatePositions(int $userId, array $movieIds): bool
    {
        $success = true;

        foreach ($movieIds as $position => $movieId) {
            $result = $this->db->execute(
                "UPDATE user_favorites
                 SET position = :position
                 WHERE user_id = :user_id AND movie_id = :movie_id",
                [
                    'position' => $position + 1,
                    'user_id' => $userId,
                    'movie_id' => $movieId
                ]
            );

            if ($result === 0) {
                $success = false;
            }
        }

        return $success;
    }

    /**
     * Get count of favorites for a user
     */
    public function getFavoriteCount(int $userId): int
    {
        return (int) $this->db->queryValue(
            "SELECT COUNT(*) FROM user_favorites WHERE user_id = :user_id",
            ['user_id' => $userId]
        );
    }

    /**
     * Check if movie is in user's favorites
     */
    public function isFavorite(int $userId, int $movieId): bool
    {
        $result = $this->db->queryValue(
            "SELECT 1 FROM user_favorites
             WHERE user_id = :user_id AND movie_id = :movie_id",
            ['user_id' => $userId, 'movie_id' => $movieId]
        );

        return $result !== null;
    }

    /**
     * Get favorite position for a specific movie
     */
    public function getFavoritePosition(int $userId, int $movieId): ?int
    {
        $position = $this->db->queryValue(
            "SELECT position FROM user_favorites
             WHERE user_id = :user_id AND movie_id = :movie_id",
            ['user_id' => $userId, 'movie_id' => $movieId]
        );

        return $position !== null ? (int) $position : null;
    }

    /**
     * Get users who have similar favorites (for recommendation algorithm)
     */
    public function getUsersWithCommonFavorites(int $userId, int $minCommon = 2): array
    {
        return $this->db->query(
            "SELECT uf2.user_id, COUNT(*) as common_count,
                    GROUP_CONCAT(uf2.movie_id) as common_movies
             FROM user_favorites uf1
             JOIN user_favorites uf2 ON uf1.movie_id = uf2.movie_id
             WHERE uf1.user_id = :user_id
               AND uf2.user_id != :user_id2
             GROUP BY uf2.user_id
             HAVING common_count >= :min_common
             ORDER BY common_count DESC",
            ['user_id' => $userId, 'user_id2' => $userId, 'min_common' => $minCommon]
        );
    }

    /**
     * Get all user IDs who have selected a specific movie as favorite
     */
    public function getUsersByFavoriteMovie(int $movieId): array
    {
        return $this->db->query(
            "SELECT user_id, position FROM user_favorites
             WHERE movie_id = :movie_id
             ORDER BY position ASC",
            ['movie_id' => $movieId]
        );
    }

    /**
     * Clear all favorites for a user
     */
    public function clearUserFavorites(int $userId): bool
    {
        $result = $this->db->execute(
            "DELETE FROM user_favorites WHERE user_id = :user_id",
            ['user_id' => $userId]
        );

        return $result > 0;
    }
}
