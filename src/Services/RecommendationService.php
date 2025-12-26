<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\Database;
use App\Repositories\FavoriteRepository;

/**
 * Recommendation Service
 *
 * Implements collaborative filtering algorithm for movie recommendations.
 * Combines rating similarity (Pearson correlation) and favorite similarity (Jaccard).
 */
class RecommendationService
{
    private Database $db;
    private FavoriteRepository $favoriteRepo;

    // Algorithm constants
    private const MIN_COMMON_MOVIES = 3;      // Minimum common rated movies for similarity
    private const MAX_SIMILAR_USERS = 50;     // Maximum similar users to consider
    private const SIMILARITY_THRESHOLD = 0.3; // Minimum similarity score
    private const RATING_WEIGHT = 0.7;        // Weight for rating similarity (70%)
    private const FAVORITE_WEIGHT = 0.3;      // Weight for favorite similarity (30%)

    public function __construct()
    {
        $this->db = Database::getInstance();
        $this->favoriteRepo = new FavoriteRepository();
    }

    /**
     * Calculate similarity between two users
     * Combines rating similarity (Pearson) and favorite similarity (Jaccard)
     */
    public function calculateUserSimilarity(int $userIdA, int $userIdB): float
    {
        // Get common rated movies
        $commonRatings = $this->getCommonRatings($userIdA, $userIdB);

        if (count($commonRatings) < self::MIN_COMMON_MOVIES) {
            return 0.0;
        }

        // Calculate Pearson correlation on ratings
        $ratingSimilarity = $this->calculatePearsonCorrelation($commonRatings);

        // Calculate Jaccard similarity on favorites
        $favoriteSimilarity = $this->calculateFavoritesSimilarity($userIdA, $userIdB);

        // Weighted combination: 70% ratings, 30% favorites
        $similarity = (self::RATING_WEIGHT * $ratingSimilarity) + (self::FAVORITE_WEIGHT * $favoriteSimilarity);

        // Cache the result
        $this->cacheSimilarity(
            $userIdA,
            $userIdB,
            $similarity,
            $ratingSimilarity,
            $favoriteSimilarity,
            count($commonRatings)
        );

        return $similarity;
    }

    /**
     * Get common ratings between two users
     */
    private function getCommonRatings(int $userIdA, int $userIdB): array
    {
        return $this->db->query(
            "SELECT r1.movie_id, r1.rating as rating_a, r2.rating as rating_b
             FROM ratings r1
             JOIN ratings r2 ON r1.movie_id = r2.movie_id
             WHERE r1.user_id = :user_a AND r2.user_id = :user_b",
            ['user_a' => $userIdA, 'user_b' => $userIdB]
        );
    }

    /**
     * Calculate Pearson correlation coefficient
     * Returns value normalized to 0-1 range
     */
    private function calculatePearsonCorrelation(array $commonRatings): float
    {
        $n = count($commonRatings);
        if ($n < 2) {
            return 0.0;
        }

        $sumA = $sumB = $sumAB = $sumA2 = $sumB2 = 0;

        foreach ($commonRatings as $rating) {
            $a = (float) $rating['rating_a'];
            $b = (float) $rating['rating_b'];

            $sumA += $a;
            $sumB += $b;
            $sumAB += $a * $b;
            $sumA2 += $a * $a;
            $sumB2 += $b * $b;
        }

        $numerator = ($n * $sumAB) - ($sumA * $sumB);
        $denominator = sqrt((($n * $sumA2) - ($sumA * $sumA)) * (($n * $sumB2) - ($sumB * $sumB)));

        if ($denominator == 0) {
            return 0.0;
        }

        $correlation = $numerator / $denominator;

        // Normalize to 0-1 range (Pearson ranges from -1 to +1)
        return ($correlation + 1) / 2;
    }

    /**
     * Calculate Jaccard similarity on favorites
     */
    private function calculateFavoritesSimilarity(int $userIdA, int $userIdB): float
    {
        $favoritesA = $this->db->query(
            "SELECT movie_id FROM user_favorites WHERE user_id = :user_id",
            ['user_id' => $userIdA]
        );

        $favoritesB = $this->db->query(
            "SELECT movie_id FROM user_favorites WHERE user_id = :user_id",
            ['user_id' => $userIdB]
        );

        // If both users have no favorites, return 0
        if (empty($favoritesA) && empty($favoritesB)) {
            return 0.0;
        }

        $setA = array_column($favoritesA, 'movie_id');
        $setB = array_column($favoritesB, 'movie_id');

        $intersection = count(array_intersect($setA, $setB));
        $union = count(array_unique(array_merge($setA, $setB)));

        return $union > 0 ? $intersection / $union : 0.0;
    }

    /**
     * Cache similarity score
     */
    private function cacheSimilarity(
        int $userIdA,
        int $userIdB,
        float $similarity,
        float $ratingSimilarity,
        float $favoriteSimilarity,
        int $commonMoviesCount
    ): void {
        // Ensure userIdA < userIdB for consistency
        if ($userIdA > $userIdB) {
            [$userIdA, $userIdB] = [$userIdB, $userIdA];
        }

        // Count common favorites
        $commonFavorites = (int) $this->db->queryValue(
            "SELECT COUNT(*) FROM user_favorites uf1
             JOIN user_favorites uf2 ON uf1.movie_id = uf2.movie_id
             WHERE uf1.user_id = :user_a AND uf2.user_id = :user_b",
            ['user_a' => $userIdA, 'user_b' => $userIdB]
        );

        $this->db->execute(
            "INSERT INTO user_similarity_cache
             (user_id_1, user_id_2, similarity, rating_similarity, favorites_similarity,
              common_movies, common_favorites_count)
             VALUES (:user_a, :user_b, :similarity, :rating_sim, :fav_sim, :common_movies, :common_favs)
             ON DUPLICATE KEY UPDATE
                similarity = VALUES(similarity),
                rating_similarity = VALUES(rating_similarity),
                favorites_similarity = VALUES(favorites_similarity),
                common_movies = VALUES(common_movies),
                common_favorites_count = VALUES(common_favorites_count),
                last_recalculated = NOW()",
            [
                'user_a' => $userIdA,
                'user_b' => $userIdB,
                'similarity' => $similarity,
                'rating_sim' => $ratingSimilarity,
                'fav_sim' => $favoriteSimilarity,
                'common_movies' => $commonMoviesCount,
                'common_favs' => $commonFavorites,
            ]
        );
    }

    /**
     * Generate recommendations for a user
     */
    public function generateRecommendations(int $userId, int $limit = 20): array
    {
        // Find similar users
        $similarUsers = $this->findSimilarUsers($userId, self::MAX_SIMILAR_USERS);

        if (empty($similarUsers)) {
            // Fallback to popular movies
            return $this->getFallbackRecommendations($userId, $limit);
        }

        // Get movies rated highly by similar users but not rated by current user
        $recommendations = $this->getCollaborativeRecommendations($userId, $similarUsers, $limit);

        // Cache recommendations
        $this->cacheRecommendations($userId, $recommendations);

        return $recommendations;
    }

    /**
     * Find similar users from cache
     */
    private function findSimilarUsers(int $userId, int $limit): array
    {
        // Try to find from cache where this user is user_id_a
        $similarUsersA = $this->db->query(
            "SELECT user_id_b as user_id, similarity_score as similarity
             FROM user_similarity_cache
             WHERE user_id_a = :user_id AND similarity_score >= :threshold
             ORDER BY similarity_score DESC
             LIMIT :limit",
            [
                'user_id' => $userId,
                'threshold' => self::SIMILARITY_THRESHOLD,
                'limit' => $limit,
            ]
        );

        // Also find from cache where this user is user_id_b
        $similarUsersB = $this->db->query(
            "SELECT user_id_a as user_id, similarity_score as similarity
             FROM user_similarity_cache
             WHERE user_id_b = :user_id AND similarity_score >= :threshold
             ORDER BY similarity_score DESC
             LIMIT :limit",
            [
                'user_id' => $userId,
                'threshold' => self::SIMILARITY_THRESHOLD,
                'limit' => $limit,
            ]
        );

        // Merge and sort by similarity
        $allSimilar = array_merge($similarUsersA, $similarUsersB);
        usort($allSimilar, function ($a, $b) {
            return $b['similarity'] <=> $a['similarity'];
        });

        return array_slice($allSimilar, 0, $limit);
    }

    /**
     * Get collaborative filtering recommendations
     */
    private function getCollaborativeRecommendations(int $userId, array $similarUsers, int $limit): array
    {
        $userIds = array_column($similarUsers, 'user_id');

        if (empty($userIds)) {
            return [];
        }

        $placeholders = implode(',', array_fill(0, count($userIds), '?'));

        $sql = "SELECT m.*,
                       SUM(r.rating * COALESCE(usc1.similarity, usc2.similarity)) / SUM(COALESCE(usc1.similarity, usc2.similarity)) as predicted_rating,
                       COUNT(r.id) as supporter_count,
                       GROUP_CONCAT(DISTINCT g.name SEPARATOR ', ') as genres
                FROM movies m
                JOIN ratings r ON m.id = r.movie_id
                LEFT JOIN user_similarity_cache usc1 ON (usc1.user_id_1 = ? AND usc1.user_id_2 = r.user_id)
                LEFT JOIN user_similarity_cache usc2 ON (usc2.user_id_2 = ? AND usc2.user_id_1 = r.user_id)
                LEFT JOIN movie_genres mg ON m.id = mg.movie_id
                LEFT JOIN genres g ON mg.genre_id = g.id
                WHERE r.user_id IN ($placeholders)
                  AND m.id NOT IN (SELECT movie_id FROM ratings WHERE user_id = ?)
                  AND r.rating >= 4
                GROUP BY m.id
                ORDER BY predicted_rating DESC, supporter_count DESC
                LIMIT ?";

        $params = array_merge(
            [$userId, $userId],
            $userIds,
            [$userId, $limit]
        );

        return $this->db->query($sql, $params);
    }

    /**
     * Fallback recommendations (popular movies)
     */
    private function getFallbackRecommendations(int $userId, int $limit): array
    {
        return $this->db->query(
            "SELECT m.*, m.average_rating as predicted_rating,
                    GROUP_CONCAT(g.name SEPARATOR ', ') as genres
             FROM movies m
             LEFT JOIN movie_genres mg ON m.id = mg.movie_id
             LEFT JOIN genres g ON mg.genre_id = g.id
             WHERE m.id NOT IN (SELECT movie_id FROM ratings WHERE user_id = :user_id)
               AND m.total_ratings >= 10
             GROUP BY m.id
             ORDER BY m.popularity_score DESC, m.average_rating DESC
             LIMIT :limit",
            ['user_id' => $userId, 'limit' => $limit]
        );
    }

    /**
     * Cache recommendations
     */
    private function cacheRecommendations(int $userId, array $recommendations): void
    {
        // Clear old cache
        $this->db->execute(
            "DELETE FROM movie_recommendations_cache WHERE user_id = :user_id",
            ['user_id' => $userId]
        );

        // Insert new recommendations
        foreach ($recommendations as $rec) {
            $this->db->execute(
                "INSERT INTO movie_recommendations_cache
                 (user_id, movie_id, predicted_rating, confidence)
                 VALUES (:user_id, :movie_id, :predicted_rating, :confidence)",
                [
                    'user_id' => $userId,
                    'movie_id' => $rec['id'],
                    'predicted_rating' => $rec['predicted_rating'] ?? 0,
                    'confidence' => $rec['supporter_count'] ?? 1,
                ]
            );
        }
    }

    /**
     * Recalculate similarities for a specific user
     * Useful after user adds ratings or favorites
     */
    public function recalculateSimilaritiesForUser(int $userId): int
    {
        // Get all users who have common ratings
        $usersWithCommonRatings = $this->db->query(
            "SELECT DISTINCT r2.user_id
             FROM ratings r1
             JOIN ratings r2 ON r1.movie_id = r2.movie_id
             WHERE r1.user_id = :user_id AND r2.user_id != :user_id2",
            ['user_id' => $userId, 'user_id2' => $userId]
        );

        $count = 0;
        foreach ($usersWithCommonRatings as $row) {
            $this->calculateUserSimilarity($userId, (int) $row['user_id']);
            $count++;
        }

        return $count;
    }

    /**
     * Invalidate user's recommendation cache
     */
    public function invalidateRecommendationCache(int $userId): void
    {
        $this->db->execute(
            "DELETE FROM movie_recommendations_cache WHERE user_id = :user_id",
            ['user_id' => $userId]
        );
    }
}
