<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Request;
use App\Core\Response;
use App\Repositories\AnalyticsRepository;

/**
 * Admin Dashboard Controller
 */
class DashboardController extends Controller
{
    private AnalyticsRepository $analyticsRepo;

    public function __construct()
    {
        parent::__construct();
        $this->analyticsRepo = new AnalyticsRepository();
    }

    public function index(Request $request): Response
    {
        $this->requireAdmin();

        // Get overall statistics
        $overallStats = $this->analyticsRepo->getOverallStats();
        $userStats = $this->analyticsRepo->getUserStats(30);
        $activityStats = $this->analyticsRepo->getActivityStats(30);
        $engagementMetrics = $this->analyticsRepo->getEngagementMetrics();

        // Get top content
        $topMovies = $this->analyticsRepo->getTopRatedMovies(10);
        $activeUsers = $this->analyticsRepo->getMostActiveUsers(10);

        // Get recent activity
        $recentActivity = $this->analyticsRepo->getRecentActivity(20);

        return $this->render('admin/dashboard', [
            'title' => 'Admin Dashboard',
            'overallStats' => $overallStats,
            'userStats' => $userStats,
            'activityStats' => $activityStats,
            'engagementMetrics' => $engagementMetrics,
            'topMovies' => $topMovies,
            'activeUsers' => $activeUsers,
            'recentActivity' => $recentActivity,
        ], 'admin');
    }

    public function statistics(Request $request): Response
    {
        $this->requireAdmin();

        $days = (int) $request->query('days', 30);

        // Get comprehensive statistics
        $overallStats = $this->analyticsRepo->getOverallStats();
        $userStats = $this->analyticsRepo->getUserStats($days);
        $activityStats = $this->analyticsRepo->getActivityStats($days);
        $engagementMetrics = $this->analyticsRepo->getEngagementMetrics();

        // Get top content
        $topMovies = $this->analyticsRepo->getTopRatedMovies(20);
        $activeUsers = $this->analyticsRepo->getMostActiveUsers(20);

        // Get genre statistics
        $db = \App\Core\Database::getInstance();
        $genreStats = $db->query("
            SELECT
                g.name,
                COUNT(DISTINCT mg.movie_id) as movie_count,
                COUNT(DISTINCT r.id) as rating_count,
                COALESCE(AVG(r.rating), 0) as avg_rating
            FROM genres g
            LEFT JOIN movie_genres mg ON g.id = mg.genre_id
            LEFT JOIN ratings r ON mg.movie_id = r.movie_id
            GROUP BY g.id
            ORDER BY rating_count DESC
            LIMIT 15
        ");

        return $this->render('admin/statistics', [
            'title' => 'Detailed Statistics',
            'days' => $days,
            'overallStats' => $overallStats,
            'userStats' => $userStats,
            'activityStats' => $activityStats,
            'engagementMetrics' => $engagementMetrics,
            'topMovies' => $topMovies,
            'activeUsers' => $activeUsers,
            'genreStats' => $genreStats,
        ], 'admin');
    }

    /**
     * Get statistics data (AJAX for charts)
     */
    public function statisticsData(Request $request): Response
    {
        $this->requireAdmin();

        $type = $request->query('type', 'overview');
        $days = (int) $request->query('days', 30);

        $data = match ($type) {
            'users' => $this->analyticsRepo->getUserStats($days),
            'activity' => $this->analyticsRepo->getActivityStats($days),
            'engagement' => $this->analyticsRepo->getEngagementMetrics(),
            'rating_distribution' => $this->getRatingDistribution(),
            'genre_popularity' => $this->getGenrePopularity(),
            default => $this->analyticsRepo->getOverallStats(),
        };

        return $this->jsonSuccess($data);
    }

    /**
     * Get rating distribution data
     */
    private function getRatingDistribution(): array
    {
        $db = \App\Core\Database::getInstance();

        $distribution = $db->query("
            SELECT
                rating,
                COUNT(*) as count
            FROM ratings
            GROUP BY rating
            ORDER BY rating ASC
        ");

        // Ensure all ratings 1-5 are present
        $result = [];
        for ($i = 1; $i <= 5; $i++) {
            $result[$i] = 0;
        }

        foreach ($distribution as $item) {
            $result[(int)$item['rating']] = (int)$item['count'];
        }

        return [
            'labels' => ['1 Star', '2 Stars', '3 Stars', '4 Stars', '5 Stars'],
            'data' => array_values($result),
        ];
    }

    /**
     * Get genre popularity data
     */
    private function getGenrePopularity(): array
    {
        $db = \App\Core\Database::getInstance();

        $genres = $db->query("
            SELECT
                g.name,
                COUNT(DISTINCT r.id) as rating_count
            FROM genres g
            LEFT JOIN movie_genres mg ON g.id = mg.genre_id
            LEFT JOIN ratings r ON mg.movie_id = r.movie_id
            GROUP BY g.id
            HAVING rating_count > 0
            ORDER BY rating_count DESC
            LIMIT 10
        ");

        $labels = [];
        $data = [];

        foreach ($genres as $genre) {
            $labels[] = $genre['name'];
            $data[] = (int)$genre['rating_count'];
        }

        return [
            'labels' => $labels,
            'data' => $data,
        ];
    }
}
