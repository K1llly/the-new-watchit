<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;

/**
 * Movie Repository
 *
 * Handles all database operations for movies.
 */
class MovieRepository
{
    private Database $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /**
     * Find movie by ID
     */
    public function find(int $id): ?array
    {
        return $this->db->queryOne(
            "SELECT m.*, GROUP_CONCAT(g.name SEPARATOR ', ') as genres,
                    GROUP_CONCAT(g.id) as genre_ids
             FROM movies m
             LEFT JOIN movie_genres mg ON m.id = mg.movie_id
             LEFT JOIN genres g ON mg.genre_id = g.id
             WHERE m.id = :id              GROUP BY m.id",
            ['id' => $id]
        );
    }

    /**
     * Find movie by slug
     */
    public function findBySlug(string $slug): ?array
    {
        return $this->db->queryOne(
            "SELECT m.*, GROUP_CONCAT(g.name SEPARATOR ', ') as genres,
                    GROUP_CONCAT(g.id) as genre_ids
             FROM movies m
             LEFT JOIN movie_genres mg ON m.id = mg.movie_id
             LEFT JOIN genres g ON mg.genre_id = g.id
             WHERE m.slug = :slug              GROUP BY m.id",
            ['slug' => $slug]
        );
    }

    /**
     * Get all movies (paginated)
     */
    public function getAll(int $limit = 20, int $offset = 0, string $orderBy = 'popularity_score DESC'): array
    {
        return $this->db->query(
            "SELECT m.*, GROUP_CONCAT(g.name SEPARATOR ', ') as genres
             FROM movies m
             LEFT JOIN movie_genres mg ON m.id = mg.movie_id
             LEFT JOIN genres g ON mg.genre_id = g.id
             WHERE 1=1
             GROUP BY m.id
             ORDER BY $orderBy
             LIMIT :limit OFFSET :offset",
            ['limit' => $limit, 'offset' => $offset]
        );
    }

    /**
     * Count all active movies
     */
    public function count(): int
    {
        return (int) $this->db->queryValue(
            "SELECT COUNT(*) FROM movies"
        );
    }

    /**
     * Get featured movies
     */
    public function getFeatured(int $limit = 5): array
    {
        return $this->db->query(
            "SELECT m.*, GROUP_CONCAT(g.name SEPARATOR ', ') as genres
             FROM movies m
             LEFT JOIN movie_genres mg ON m.id = mg.movie_id
             LEFT JOIN genres g ON mg.genre_id = g.id
             WHERE m.is_featured = 1
             GROUP BY m.id
             ORDER BY m.popularity_score DESC
             LIMIT :limit",
            ['limit' => $limit]
        );
    }

    /**
     * Get trending movies (most rated recently)
     */
    public function getTrending(int $days = 7, int $limit = 10): array
    {
        return $this->db->query(
            "SELECT m.*, GROUP_CONCAT(DISTINCT g.name SEPARATOR ', ') as genres,
                    COUNT(r.id) as recent_ratings
             FROM movies m
             LEFT JOIN movie_genres mg ON m.id = mg.movie_id
             LEFT JOIN genres g ON mg.genre_id = g.id
             LEFT JOIN ratings r ON m.id = r.movie_id
                    AND r.created_at >= DATE_SUB(NOW(), INTERVAL :days DAY)
             WHERE 1=1
             GROUP BY m.id
             ORDER BY recent_ratings DESC, m.popularity_score DESC
             LIMIT :limit",
            ['days' => $days, 'limit' => $limit]
        );
    }

    /**
     * Get top rated movies
     */
    public function getTopRated(int $limit = 10, int $minRatings = 10): array
    {
        return $this->db->query(
            "SELECT m.*, GROUP_CONCAT(g.name SEPARATOR ', ') as genres
             FROM movies m
             LEFT JOIN movie_genres mg ON m.id = mg.movie_id
             LEFT JOIN genres g ON mg.genre_id = g.id
             WHERE 1=1 AND m.total_ratings >= :min_ratings
             GROUP BY m.id
             ORDER BY m.average_rating DESC
             LIMIT :limit",
            ['min_ratings' => $minRatings, 'limit' => $limit]
        );
    }

    /**
     * Get movies by genre
     */
    public function getByGenre(int $genreId, int $limit = 20, int $offset = 0): array
    {
        return $this->db->query(
            "SELECT m.*, GROUP_CONCAT(DISTINCT g2.name SEPARATOR ', ') as genres
             FROM movies m
             INNER JOIN movie_genres mg ON m.id = mg.movie_id AND mg.genre_id = :genre_id
             LEFT JOIN movie_genres mg2 ON m.id = mg2.movie_id
             LEFT JOIN genres g2 ON mg2.genre_id = g2.id
             WHERE 1=1
             GROUP BY m.id
             ORDER BY m.popularity_score DESC
             LIMIT :limit OFFSET :offset",
            ['genre_id' => $genreId, 'limit' => $limit, 'offset' => $offset]
        );
    }

    /**
     * Count movies by genre
     */
    public function countByGenre(int $genreId): int
    {
        return (int) $this->db->queryValue(
            "SELECT COUNT(DISTINCT m.id)
             FROM movies m
             INNER JOIN movie_genres mg ON m.id = mg.movie_id
             WHERE mg.genre_id = :genre_id",
            ['genre_id' => $genreId]
        );
    }

    /**
     * Search movies
     */
    public function search(string $query, int $limit = 20, int $offset = 0): array
    {
        $searchTerm = '%' . $query . '%';
        return $this->db->query(
            "SELECT m.*, GROUP_CONCAT(g.name SEPARATOR ', ') as genres
             FROM movies m
             LEFT JOIN movie_genres mg ON m.id = mg.movie_id
             LEFT JOIN genres g ON mg.genre_id = g.id
             WHERE 1=1
                AND (m.title LIKE :q1 OR m.description LIKE :q2 OR m.title LIKE :q3)
             GROUP BY m.id
             ORDER BY
                CASE WHEN m.title LIKE :q4 THEN 0 ELSE 1 END,
                m.popularity_score DESC
             LIMIT :limit OFFSET :offset",
            [
                'q1' => $searchTerm,
                'q2' => $searchTerm,
                'q3' => $searchTerm,
                'q4' => $query . '%',
                'limit' => $limit,
                'offset' => $offset
            ]
        );
    }

    /**
     * Count search results
     */
    public function countSearch(string $query): int
    {
        $searchTerm = '%' . $query . '%';
        return (int) $this->db->queryValue(
            "SELECT COUNT(*) FROM movies
             WHERE 1=1
                AND (title LIKE :q1 OR description LIKE :q2 OR title LIKE :q3)",
            ['q1' => $searchTerm, 'q2' => $searchTerm, 'q3' => $searchTerm]
        );
    }

    /**
     * Get movies not rated by user (for recommendations)
     */
    public function getUnratedByUser(int $userId, int $limit = 100): array
    {
        return $this->db->query(
            "SELECT m.*
             FROM movies m
             WHERE 1=1
                AND m.id NOT IN (SELECT movie_id FROM ratings WHERE user_id = :user_id)
             ORDER BY m.popularity_score DESC
             LIMIT :limit",
            ['user_id' => $userId, 'limit' => $limit]
        );
    }

    /**
     * Get similar movies (same genres)
     */
    public function getSimilar(int $movieId, int $limit = 10): array
    {
        return $this->db->query(
            "SELECT m.*, GROUP_CONCAT(DISTINCT g.name SEPARATOR ', ') as genres,
                    COUNT(DISTINCT shared_genres.genre_id) as shared_genre_count
             FROM movies m
             INNER JOIN movie_genres mg ON m.id = mg.movie_id
             INNER JOIN movie_genres shared_genres ON mg.genre_id = shared_genres.genre_id
                    AND shared_genres.movie_id = :movie_id
             LEFT JOIN genres g ON mg.genre_id = g.id
             WHERE m.id != :movie_id2              GROUP BY m.id
             ORDER BY shared_genre_count DESC, m.popularity_score DESC
             LIMIT :limit",
            ['movie_id' => $movieId, 'movie_id2' => $movieId, 'limit' => $limit]
        );
    }

    /**
     * Get all genres
     */
    public function getAllGenres(): array
    {
        return $this->db->query(
            "SELECT g.*, COUNT(mg.movie_id) as movie_count
             FROM genres g
             LEFT JOIN movie_genres mg ON g.id = mg.genre_id
             GROUP BY g.id
             ORDER BY g.name"
        );
    }

    /**
     * Find genre by slug
     */
    public function findGenreBySlug(string $slug): ?array
    {
        return $this->db->queryOne(
            "SELECT * FROM genres WHERE slug = :slug",
            ['slug' => $slug]
        );
    }

    /**
     * Check if user has watched a movie
     */
    public function isWatchedByUser(int $movieId, int $userId): bool
    {
        return (bool) $this->db->queryValue(
            "SELECT 1 FROM watched_movies WHERE movie_id = :movie_id AND user_id = :user_id",
            ['movie_id' => $movieId, 'user_id' => $userId]
        );
    }

    /**
     * Get user's rating for a movie
     */
    public function getUserRating(int $movieId, int $userId): ?array
    {
        return $this->db->queryOne(
            "SELECT * FROM ratings WHERE movie_id = :movie_id AND user_id = :user_id",
            ['movie_id' => $movieId, 'user_id' => $userId]
        );
    }

    /**
     * Get recent ratings for a movie
     */
    public function getRecentRatings(int $movieId, int $limit = 10): array
    {
        return $this->db->query(
            "SELECT r.*, u.username, u.avatar_path
             FROM ratings r
             JOIN users u ON r.user_id = u.id
             WHERE r.movie_id = :movie_id
             ORDER BY r.created_at DESC
             LIMIT :limit",
            ['movie_id' => $movieId, 'limit' => $limit]
        );
    }

    /**
     * Get all reviews for a movie (paginated)
     */
    public function getMovieReviews(int $movieId, int $limit = 20, int $offset = 0): array
    {
        return $this->db->query(
            "SELECT r.*, u.username,
                    (SELECT COUNT(*) FROM follows WHERE following_id = u.id) as follower_count
             FROM ratings r
             JOIN users u ON r.user_id = u.id
             WHERE r.movie_id = :movie_id
               AND r.review IS NOT NULL
               AND r.review != ''
             ORDER BY r.created_at DESC
             LIMIT :limit OFFSET :offset",
            ['movie_id' => $movieId, 'limit' => $limit, 'offset' => $offset]
        );
    }

    /**
     * Count reviews for a movie
     */
    public function countMovieReviews(int $movieId): int
    {
        return (int) $this->db->queryValue(
            "SELECT COUNT(*) FROM ratings
             WHERE movie_id = :movie_id
               AND review IS NOT NULL
               AND review != ''",
            ['movie_id' => $movieId]
        );
    }

    /**
     * Get review statistics for a movie (rating distribution)
     */
    public function getReviewStats(int $movieId): array
    {
        $stats = $this->db->queryOne(
            "SELECT
                COUNT(*) as total_reviews,
                SUM(CASE WHEN rating = 5 THEN 1 ELSE 0 END) as five_star,
                SUM(CASE WHEN rating = 4 THEN 1 ELSE 0 END) as four_star,
                SUM(CASE WHEN rating = 3 THEN 1 ELSE 0 END) as three_star,
                SUM(CASE WHEN rating = 2 THEN 1 ELSE 0 END) as two_star,
                SUM(CASE WHEN rating = 1 THEN 1 ELSE 0 END) as one_star
             FROM ratings
             WHERE movie_id = :movie_id",
            ['movie_id' => $movieId]
        );

        // Return default values if no stats found
        return $stats ?? [
            'total_reviews' => 0,
            'five_star' => 0,
            'four_star' => 0,
            'three_star' => 0,
            'two_star' => 0,
            'one_star' => 0
        ];
    }

    /**
     * Get user's rating count (for recommendation threshold)
     */
    public function getUserRatingCount(int $userId): int
    {
        return (int) $this->db->queryValue(
            "SELECT COUNT(*) FROM ratings WHERE user_id = :user_id",
            ['user_id' => $userId]
        );
    }

    /**
     * Get user's recent ratings with movie details
     */
    public function getUserRecentRatings(int $userId, int $limit = 10): array
    {
        return $this->db->query(
            "SELECT m.*, r.rating, r.review, r.created_at as rated_at,
                    GROUP_CONCAT(g.name SEPARATOR ', ') as genres
             FROM ratings r
             JOIN movies m ON r.movie_id = m.id
             LEFT JOIN movie_genres mg ON m.id = mg.movie_id
             LEFT JOIN genres g ON mg.genre_id = g.id
             WHERE r.user_id = :user_id
             GROUP BY m.id, r.id
             ORDER BY r.created_at DESC
             LIMIT :limit",
            ['user_id' => $userId, 'limit' => $limit]
        );
    }
}
