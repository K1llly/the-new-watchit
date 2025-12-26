<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Core\Response;
use App\Core\Database;
use App\Services\RecommendationService;
use App\Repositories\MovieRepository;

/**
 * Recommendation Controller
 *
 * Handles personalized movie recommendations.
 */
class RecommendationController extends Controller
{
    private RecommendationService $recommendationService;
    private MovieRepository $movieRepo;
    private Database $db;

    public function __construct()
    {
        parent::__construct();
        $this->recommendationService = new RecommendationService();
        $this->movieRepo = new MovieRepository();
        $this->db = Database::getInstance();
    }

    public function index(Request $request): Response
    {
        $this->requireAuth();

        // Get user rating statistics
        $userRatingCount = $this->movieRepo->getUserRatingCount($this->currentUser['id']);
        $totalMovies = $this->db->queryValue('SELECT COUNT(*) FROM movies');
        $unratedCount = $totalMovies - $userRatingCount;

        $minRatings = 5; // Minimum ratings needed for personalized recommendations

        if ($userRatingCount < $minRatings) {
            // Not enough ratings - show popular unrated movies instead
            $popularMovies = $this->getUnratedMovies($this->currentUser['id'], 20);

            return $this->render('recommendations/index', [
                'title' => 'Recommendations For You',
                'recommendations' => $popularMovies,
                'needsMoreRatings' => true,
                'minRatings' => $minRatings,
                'ratingStats' => [
                    'rated' => $userRatingCount,
                    'total' => $totalMovies,
                    'unrated' => $unratedCount,
                ],
            ]);
        }

        // Try to get cached recommendations first
        $recommendations = $this->getCachedRecommendations($this->currentUser['id']);

        // If no cache or expired, generate new recommendations
        if (empty($recommendations)) {
            $recommendations = $this->recommendationService->generateRecommendations(
                $this->currentUser['id'],
                20
            );
        }

        // Filter out already rated movies
        $recommendations = $this->filterUnratedMovies($recommendations, $this->currentUser['id']);

        return $this->render('recommendations/index', [
            'title' => 'Recommendations For You',
            'recommendations' => $recommendations,
            'needsMoreRatings' => false,
            'ratingStats' => [
                'rated' => $userRatingCount,
                'total' => $totalMovies,
                'unrated' => $unratedCount,
            ],
        ]);
    }

    public function refresh(Request $request): Response
    {
        $this->requireAuth();

        // Generate fresh recommendations
        $recommendations = $this->recommendationService->generateRecommendations(
            $this->currentUser['id'],
            20
        );

        return $this->jsonSuccess([
            'recommendations' => $recommendations,
            'count' => count($recommendations),
        ], 'Recommendations refreshed successfully');
    }

    /**
     * Get cached recommendations (generated within last 24 hours)
     */
    private function getCachedRecommendations(int $userId): array
    {
        $cacheHours = 24; // Cache expires after 24 hours

        return $this->db->query(
            "SELECT m.*, mrc.predicted_rating, mrc.confidence_score,
                    GROUP_CONCAT(g.name SEPARATOR ', ') as genres
             FROM movie_recommendations_cache mrc
             JOIN movies m ON mrc.movie_id = m.id
             LEFT JOIN movie_genres mg ON m.id = mg.movie_id
             LEFT JOIN genres g ON mg.genre_id = g.id
             WHERE mrc.user_id = :user_id
               AND mrc.generated_at >= DATE_SUB(NOW(), INTERVAL :hours HOUR)
             GROUP BY m.id, mrc.id
             ORDER BY mrc.predicted_rating DESC
             LIMIT 20",
            [
                'user_id' => $userId,
                'hours' => $cacheHours,
            ]
        );
    }

    /**
     * Filter out movies the user has already rated
     */
    private function filterUnratedMovies(array $movies, int $userId): array
    {
        if (empty($movies)) {
            return [];
        }

        $movieIds = array_column($movies, 'id');
        $ratedMovieIds = $this->db->query(
            "SELECT movie_id FROM ratings WHERE user_id = :user_id AND movie_id IN (" . implode(',', $movieIds) . ")",
            ['user_id' => $userId]
        );
        $ratedIds = array_column($ratedMovieIds, 'movie_id');

        return array_filter($movies, function($movie) use ($ratedIds) {
            return !in_array($movie['id'], $ratedIds);
        });
    }

    /**
     * Get unrated popular movies for user
     */
    private function getUnratedMovies(int $userId, int $limit = 20): array
    {
        return $this->db->query(
            "SELECT m.*, m.release_year as release_year,
                    GROUP_CONCAT(g.name SEPARATOR ', ') as genres
             FROM movies m
             LEFT JOIN movie_genres mg ON m.id = mg.movie_id
             LEFT JOIN genres g ON mg.genre_id = g.id
             WHERE m.id NOT IN (SELECT movie_id FROM ratings WHERE user_id = :user_id)
             GROUP BY m.id
             ORDER BY m.average_rating DESC, m.total_ratings DESC
             LIMIT :limit",
            ['user_id' => $userId, 'limit' => $limit]
        );
    }
}
