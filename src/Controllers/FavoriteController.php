<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Core\Response;
use App\Repositories\FavoriteRepository;
use App\Repositories\MovieRepository;
use App\Repositories\AnalyticsRepository;

/**
 * Favorite Controller
 *
 * Handles user favorite movies (top 5) - AJAX endpoints.
 */
class FavoriteController extends Controller
{
    private FavoriteRepository $favoriteRepo;
    private MovieRepository $movieRepo;
    private AnalyticsRepository $analyticsRepo;

    public function __construct()
    {
        parent::__construct();
        $this->favoriteRepo = new FavoriteRepository();
        $this->movieRepo = new MovieRepository();
        $this->analyticsRepo = new AnalyticsRepository();
    }

    /**
     * Get user's favorites (AJAX)
     */
    public function index(Request $request): Response
    {
        $this->requireAuth();

        $favorites = $this->favoriteRepo->getUserFavorites($this->currentUser['id']);

        return $this->jsonSuccess(['favorites' => $favorites]);
    }

    /**
     * Add/Update favorite (AJAX)
     */
    public function store(Request $request): Response
    {
        $this->requireAuth();

        $data = $request->json();
        $movieId = (int) ($data['movie_id'] ?? 0);
        $position = (int) ($data['position'] ?? 0);

        // Validate
        if ($movieId <= 0) {
            return $this->jsonError('Invalid movie ID');
        }

        if ($position < 1 || $position > 5) {
            return $this->jsonError('Position must be between 1 and 5');
        }

        // Check if movie exists
        $movie = $this->movieRepo->find($movieId);
        if (!$movie) {
            return $this->jsonError('Movie not found', 404);
        }

        // Check current count
        $currentCount = $this->favoriteRepo->getFavoriteCount($this->currentUser['id']);

        // If adding new favorite and already have 5, don't allow
        if ($currentCount >= 5 && !$this->favoriteRepo->isFavorite($this->currentUser['id'], $movieId)) {
            return $this->jsonError('You can only have 5 favorites. Remove one first.');
        }

        // Add/update favorite
        $success = $this->favoriteRepo->setFavorite(
            $this->currentUser['id'],
            $movieId,
            $position
        );

        if (!$success) {
            return $this->jsonError('Failed to add favorite');
        }

        // Log activity
        $this->analyticsRepo->logActivity($this->currentUser['id'], 'favorite_add', [
            'movie_id' => $movieId,
            'position' => $position,
            'movie_title' => $movie['title']
        ]);

        // Get updated list
        $favorites = $this->favoriteRepo->getUserFavorites($this->currentUser['id']);

        return $this->jsonSuccess([
            'favorites' => $favorites,
            'message' => 'Favorite added successfully'
        ]);
    }

    /**
     * Remove favorite (AJAX)
     */
    public function destroy(Request $request, string $movieId): Response
    {
        $this->requireAuth();

        $success = $this->favoriteRepo->removeFavorite(
            $this->currentUser['id'],
            (int) $movieId
        );

        if (!$success) {
            return $this->jsonError('Favorite not found', 404);
        }

        // Get updated list
        $favorites = $this->favoriteRepo->getUserFavorites($this->currentUser['id']);

        return $this->jsonSuccess([
            'favorites' => $favorites,
            'message' => 'Favorite removed successfully'
        ]);
    }

    /**
     * Reorder favorites (AJAX)
     */
    public function reorder(Request $request): Response
    {
        $this->requireAuth();

        $data = $request->json();
        $order = $data['order'] ?? [];

        if (!is_array($order) || count($order) > 5) {
            return $this->jsonError('Invalid order data');
        }

        // Update positions
        $success = $this->favoriteRepo->updatePositions($this->currentUser['id'], $order);

        if (!$success) {
            return $this->jsonError('Failed to reorder favorites');
        }

        $favorites = $this->favoriteRepo->getUserFavorites($this->currentUser['id']);

        return $this->jsonSuccess([
            'favorites' => $favorites,
            'message' => 'Favorites reordered successfully'
        ]);
    }
}
