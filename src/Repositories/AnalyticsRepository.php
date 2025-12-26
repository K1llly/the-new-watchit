<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;

/**
 * Analytics Repository
 *
 * Handles all database operations for platform analytics and statistics.
 */
class AnalyticsRepository
{
    private Database $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /**
     * Get overall platform statistics
     */
    public function getOverallStats(): array
    {
        $totalUsers = $this->db->queryValue("SELECT COUNT(*) FROM users");
        $totalMovies = $this->db->queryValue("SELECT COUNT(*) FROM movies");
        $totalRatings = $this->db->queryValue("SELECT COUNT(*) FROM ratings");
        $totalReviews = $this->db->queryValue(
            "SELECT COUNT(*) FROM ratings WHERE review IS NOT NULL AND review != ''"
        );
        $totalWatchlists = $this->db->queryValue("SELECT COUNT(*) FROM watchlists");

        return [
            'total_users' => (int) $totalUsers,
            'total_movies' => (int) $totalMovies,
            'total_ratings' => (int) $totalRatings,
            'total_reviews' => (int) $totalReviews,
            'total_watchlists' => (int) $totalWatchlists,
        ];
    }

    /**
     * Get user statistics (with date filters)
     */
    public function getUserStats(int $days = 30): array
    {
        $activeUsers = $this->db->queryValue(
            "SELECT COUNT(DISTINCT user_id) FROM ratings
             WHERE created_at >= DATE_SUB(NOW(), INTERVAL :days DAY)",
            ['days' => $days]
        );

        $newUsers = $this->db->queryValue(
            "SELECT COUNT(*) FROM users
             WHERE created_at >= DATE_SUB(NOW(), INTERVAL :days DAY)",
            ['days' => $days]
        );

        return [
            'active_users_last_30_days' => (int) $activeUsers,
            'new_users_last_30_days' => (int) $newUsers,
        ];
    }

    /**
     * Get activity statistics
     */
    public function getActivityStats(int $days = 30): array
    {
        $newRatings = $this->db->queryValue(
            "SELECT COUNT(*) FROM ratings
             WHERE created_at >= DATE_SUB(NOW(), INTERVAL :days DAY)",
            ['days' => $days]
        );

        $newReviews = $this->db->queryValue(
            "SELECT COUNT(*) FROM ratings
             WHERE created_at >= DATE_SUB(NOW(), INTERVAL :days DAY)
               AND review IS NOT NULL AND review != ''",
            ['days' => $days]
        );

        return [
            'new_ratings_last_30_days' => (int) $newRatings,
            'new_reviews_last_30_days' => (int) $newReviews,
        ];
    }

    /**
     * Get engagement metrics
     */
    public function getEngagementMetrics(): array
    {
        $avgRatingsPerUser = $this->db->queryValue(
            "SELECT AVG(rating_count) FROM (
                SELECT COUNT(*) as rating_count
                FROM ratings
                GROUP BY user_id
            ) as subquery"
        );

        $usersWithReviews = $this->db->queryValue(
            "SELECT COUNT(DISTINCT user_id) FROM ratings
             WHERE review IS NOT NULL AND review != ''"
        );

        $totalUsers = $this->db->queryValue("SELECT COUNT(*) FROM users");

        return [
            'avg_ratings_per_user' => round((float) ($avgRatingsPerUser ?? 0), 2),
            'review_participation_rate' => $totalUsers > 0
                ? round(((int) $usersWithReviews / (int) $totalUsers) * 100, 2)
                : 0,
        ];
    }

    /**
     * Get top rated movies (based on actual user ratings)
     */
    public function getTopRatedMovies(int $limit = 10): array
    {
        return $this->db->query(
            "SELECT m.id, m.title, m.slug,
                    AVG(r.rating) as average_rating,
                    COUNT(r.id) as total_ratings
             FROM movies m
             JOIN ratings r ON m.id = r.movie_id
             GROUP BY m.id
             HAVING COUNT(r.id) >= 5
             ORDER BY average_rating DESC, total_ratings DESC
             LIMIT :limit",
            ['limit' => $limit]
        );
    }

    /**
     * Get most active users
     */
    public function getMostActiveUsers(int $limit = 10): array
    {
        return $this->db->query(
            "SELECT u.id, u.username,
                    COUNT(r.id) as rating_count,
                    SUM(CASE WHEN r.review IS NOT NULL AND r.review != '' THEN 1 ELSE 0 END) as review_count
             FROM users u
             LEFT JOIN ratings r ON u.id = r.user_id
             GROUP BY u.id
             ORDER BY rating_count DESC
             LIMIT :limit",
            ['limit' => $limit]
        );
    }

    /**
     * Get recent activity feed (for admin dashboard)
     */
    public function getRecentActivity(int $limit = 20): array
    {
        return $this->db->query(
            "SELECT 'rating' as type, r.id, r.created_at, u.username,
                    m.title as movie_title, r.rating,
                    CASE WHEN r.review IS NOT NULL AND r.review != '' THEN 1 ELSE 0 END as has_review
             FROM ratings r
             JOIN users u ON r.user_id = u.id
             JOIN movies m ON r.movie_id = m.id
             ORDER BY r.created_at DESC
             LIMIT :limit",
            ['limit' => $limit]
        );
    }

    /**
     * Log user activity
     */
    public function logActivity(int $userId, string $activityType, ?array $metadata = null): void
    {
        $ip = $_SERVER['REMOTE_ADDR'] ?? null;

        $this->db->execute(
            "INSERT INTO user_activity_log (user_id, activity_type, metadata, ip_address)
             VALUES (:user_id, :activity_type, :metadata, :ip_address)",
            [
                'user_id' => $userId,
                'activity_type' => $activityType,
                'metadata' => $metadata ? json_encode($metadata) : null,
                'ip_address' => $ip,
            ]
        );
    }

    /**
     * Get activity log for a specific user
     */
    public function getUserActivityLog(int $userId, int $limit = 50): array
    {
        return $this->db->query(
            "SELECT * FROM user_activity_log
             WHERE user_id = :user_id
             ORDER BY created_at DESC
             LIMIT :limit",
            ['user_id' => $userId, 'limit' => $limit]
        );
    }

    /**
     * Get activity counts by type
     */
    public function getActivityCountsByType(int $days = 30): array
    {
        return $this->db->query(
            "SELECT activity_type, COUNT(*) as count
             FROM user_activity_log
             WHERE created_at >= DATE_SUB(NOW(), INTERVAL :days DAY)
             GROUP BY activity_type
             ORDER BY count DESC",
            ['days' => $days]
        );
    }

    /**
     * Get daily user registration trend
     */
    public function getDailyUserRegistrations(int $days = 30): array
    {
        return $this->db->query(
            "SELECT DATE(created_at) as date, COUNT(*) as count
             FROM users
             WHERE created_at >= DATE_SUB(NOW(), INTERVAL :days DAY)
             GROUP BY DATE(created_at)
             ORDER BY date ASC",
            ['days' => $days]
        );
    }

    /**
     * Get daily rating trend
     */
    public function getDailyRatings(int $days = 30): array
    {
        return $this->db->query(
            "SELECT DATE(created_at) as date, COUNT(*) as count
             FROM ratings
             WHERE created_at >= DATE_SUB(NOW(), INTERVAL :days DAY)
             GROUP BY DATE(created_at)
             ORDER BY date ASC",
            ['days' => $days]
        );
    }

    /**
     * Get genre popularity statistics
     */
    public function getGenrePopularity(): array
    {
        return $this->db->query(
            "SELECT g.name, COUNT(DISTINCT mg.movie_id) as movie_count,
                    COUNT(r.id) as rating_count,
                    AVG(r.rating) as avg_rating
             FROM genres g
             LEFT JOIN movie_genres mg ON g.id = mg.genre_id
             LEFT JOIN ratings r ON mg.movie_id = r.movie_id
             GROUP BY g.id
             ORDER BY rating_count DESC"
        );
    }

    /**
     * Get most reviewed movies (by review count, not just ratings)
     */
    public function getMostReviewedMovies(int $limit = 10): array
    {
        return $this->db->query(
            "SELECT m.id, m.title, m.slug, COUNT(r.id) as review_count
             FROM movies m
             JOIN ratings r ON m.id = r.movie_id
             WHERE r.review IS NOT NULL AND r.review != ''
             GROUP BY m.id
             ORDER BY review_count DESC
             LIMIT :limit",
            ['limit' => $limit]
        );
    }

    /**
     * Get user retention rate
     */
    public function getUserRetentionRate(int $days = 30): array
    {
        // Users who joined in the period
        $newUsersInPeriod = (int) $this->db->queryValue(
            "SELECT COUNT(*) FROM users
             WHERE created_at >= DATE_SUB(NOW(), INTERVAL :days DAY)",
            ['days' => $days]
        );

        // Of those new users, how many have activity (ratings) after joining
        $activeNewUsers = (int) $this->db->queryValue(
            "SELECT COUNT(DISTINCT u.id)
             FROM users u
             JOIN ratings r ON u.id = r.user_id
             WHERE u.created_at >= DATE_SUB(NOW(), INTERVAL :days DAY)
               AND r.created_at > u.created_at",
            ['days' => $days]
        );

        $retentionRate = $newUsersInPeriod > 0
            ? round(($activeNewUsers / $newUsersInPeriod) * 100, 2)
            : 0;

        return [
            'new_users' => $newUsersInPeriod,
            'retained_users' => $activeNewUsers,
            'retention_rate' => $retentionRate
        ];
    }

    /**
     * Get platform health summary
     */
    public function getPlatformHealth(): array
    {
        $lastHourActivity = (int) $this->db->queryValue(
            "SELECT COUNT(*) FROM ratings
             WHERE created_at >= DATE_SUB(NOW(), INTERVAL 1 HOUR)"
        );

        $last24HourActivity = (int) $this->db->queryValue(
            "SELECT COUNT(*) FROM ratings
             WHERE created_at >= DATE_SUB(NOW(), INTERVAL 24 HOUR)"
        );

        $activeUsersToday = (int) $this->db->queryValue(
            "SELECT COUNT(DISTINCT user_id) FROM ratings
             WHERE created_at >= CURDATE()"
        );

        return [
            'activity_last_hour' => $lastHourActivity,
            'activity_last_24h' => $last24HourActivity,
            'active_users_today' => $activeUsersToday,
        ];
    }
}
