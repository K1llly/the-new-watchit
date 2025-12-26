<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;
use App\Core\Request;
use App\Core\Response;
use App\Repositories\AnalyticsRepository;

/**
 * Rating Controller
 *
 * Handles movie ratings (AJAX endpoints).
 */
class RatingController extends Controller
{
    private Database $db;
    private AnalyticsRepository $analyticsRepo;

    public function __construct()
    {
        parent::__construct();
        $this->db = Database::getInstance();
        $this->analyticsRepo = new AnalyticsRepository();
    }

    /**
     * Store a new rating
     */
    public function store(Request $request): Response
    {
        $this->requireAuth();

        $data = $request->json();
        $movieId = (int) ($data['movie_id'] ?? 0);
        $rating = (int) ($data['rating'] ?? 0);
        $review = trim($data['review'] ?? '');

        // Validate
        if ($movieId <= 0) {
            return $this->jsonError('Invalid movie ID');
        }

        if ($rating < 1 || $rating > 5) {
            return $this->jsonError('Rating must be between 1 and 5');
        }

        // Check if movie exists
        $movie = $this->db->queryOne(
            "SELECT id FROM movies WHERE id = :id",
            ['id' => $movieId]
        );

        if (!$movie) {
            return $this->jsonError('Movie not found', 404);
        }

        // Insert or update rating
        $this->db->execute(
            "INSERT INTO ratings (user_id, movie_id, rating, review)
             VALUES (:user_id, :movie_id, :rating, :review)
             ON DUPLICATE KEY UPDATE
                rating = VALUES(rating),
                review = VALUES(review),
                updated_at = NOW()",
            [
                'user_id' => $this->currentUser['id'],
                'movie_id' => $movieId,
                'rating' => $rating,
                'review' => $review ?: null,
            ]
        );

        // Log activity
        if (!empty($review)) {
            $this->analyticsRepo->logActivity($this->currentUser['id'], 'review', [
                'movie_id' => $movieId,
                'rating' => $rating,
            ]);
        } else {
            $this->analyticsRepo->logActivity($this->currentUser['id'], 'rating', [
                'movie_id' => $movieId,
                'rating' => $rating,
            ]);
        }

        return $this->jsonSuccess([
            'rating' => $rating,
            'movie_id' => $movieId,
        ], 'Rating saved successfully');
    }

    /**
     * Update an existing rating
     */
    public function update(Request $request, string $movieId): Response
    {
        $this->requireAuth();

        $data = $request->json();
        $rating = (int) ($data['rating'] ?? 0);
        $review = trim($data['review'] ?? '');

        if ($rating < 1 || $rating > 5) {
            return $this->jsonError('Rating must be between 1 and 5');
        }

        $affected = $this->db->execute(
            "UPDATE ratings
             SET rating = :rating, review = :review, updated_at = NOW()
             WHERE user_id = :user_id AND movie_id = :movie_id",
            [
                'rating' => $rating,
                'review' => $review ?: null,
                'user_id' => $this->currentUser['id'],
                'movie_id' => $movieId,
            ]
        );

        if ($affected === 0) {
            return $this->jsonError('Rating not found', 404);
        }

        return $this->jsonSuccess([
            'rating' => $rating,
            'movie_id' => (int) $movieId,
        ], 'Rating updated successfully');
    }

    /**
     * Delete a rating
     */
    public function destroy(Request $request, string $movieId): Response
    {
        $this->requireAuth();

        $affected = $this->db->execute(
            "DELETE FROM ratings WHERE user_id = :user_id AND movie_id = :movie_id",
            [
                'user_id' => $this->currentUser['id'],
                'movie_id' => $movieId,
            ]
        );

        if ($affected === 0) {
            return $this->jsonError('Rating not found', 404);
        }

        return $this->jsonSuccess([], 'Rating deleted successfully');
    }
}
