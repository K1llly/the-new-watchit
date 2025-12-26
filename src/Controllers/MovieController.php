<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Core\Response;
use App\Repositories\MovieRepository;
use App\Repositories\FavoriteRepository;

/**
 * Movie Controller
 *
 * Handles movie browsing and details.
 */
class MovieController extends Controller
{
    private MovieRepository $movieRepo;
    private FavoriteRepository $favoriteRepo;

    public function __construct()
    {
        parent::__construct();
        $this->movieRepo = new MovieRepository();
        $this->favoriteRepo = new FavoriteRepository();
    }

    /**
     * Browse all movies
     */
    public function index(Request $request): Response
    {
        $page = max(1, (int) $request->query('page', 1));
        $sort = $request->query('sort', 'popular');
        $limit = MOVIES_PER_PAGE;
        $offset = ($page - 1) * $limit;

        // Determine sort order
        $orderBy = match ($sort) {
            'rating' => 'm.average_rating DESC',
            'year' => 'm.release_year DESC',
            'title' => 'm.title ASC',
            'trending' => 'recent_ratings DESC, m.popularity_score DESC',
            default => 'm.popularity_score DESC',
        };

        // For trending, use special query
        if ($sort === 'trending') {
            $movies = $this->movieRepo->getTrending(30, $limit);
            $totalMovies = count($movies);
        } else {
            $movies = $this->movieRepo->getAll($limit, $offset, $orderBy);
            $totalMovies = $this->movieRepo->count();
        }

        $totalPages = ceil($totalMovies / $limit);
        $genres = $this->movieRepo->getAllGenres();

        // Attach user ratings to movies
        $movies = $this->attachUserRatings($movies);

        return $this->render('movies/index', [
            'title' => 'Browse Movies',
            'movies' => $movies,
            'genres' => $genres,
            'currentSort' => $sort,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'totalMovies' => $totalMovies,
        ]);
    }

    /**
     * Show movie details
     */
    public function show(Request $request, string $slug): Response
    {
        $movie = $this->movieRepo->findBySlug($slug);

        if (!$movie) {
            return Response::notFound('Movie not found');
        }

        // Get user-specific data
        $userRating = null;
        $isWatched = false;
        $isFavorite = false;
        if ($this->currentUser) {
            $userRating = $this->movieRepo->getUserRating($movie['id'], $this->currentUser['id']);
            $isWatched = $this->movieRepo->isWatchedByUser($movie['id'], $this->currentUser['id']);
            $isFavorite = $this->favoriteRepo->isFavorite($this->currentUser['id'], $movie['id']);
        }

        // Get similar movies
        $similarMovies = $this->movieRepo->getSimilar($movie['id'], 10);

        // Get reviews with pagination
        $reviews = $this->movieRepo->getMovieReviews($movie['id'], 10, 0);
        $totalReviews = $this->movieRepo->countMovieReviews($movie['id']);
        $reviewStats = $this->movieRepo->getReviewStats($movie['id']);

        return $this->render('movies/show', [
            'title' => $movie['title'],
            'movie' => $movie,
            'userRating' => $userRating,
            'isWatched' => $isWatched,
            'isFavorite' => $isFavorite,
            'similarMovies' => $similarMovies,
            'reviews' => $reviews,
            'totalReviews' => $totalReviews,
            'reviewStats' => $reviewStats,
        ]);
    }

    /**
     * Browse movies by genre
     */
    public function byGenre(Request $request, string $slug): Response
    {
        $genre = $this->movieRepo->findGenreBySlug($slug);

        if (!$genre) {
            return Response::notFound('Genre not found');
        }

        $page = max(1, (int) $request->query('page', 1));
        $limit = MOVIES_PER_PAGE;
        $offset = ($page - 1) * $limit;

        $movies = $this->movieRepo->getByGenre($genre['id'], $limit, $offset);
        $totalMovies = $this->movieRepo->countByGenre($genre['id']);
        $totalPages = ceil($totalMovies / $limit);

        $genres = $this->movieRepo->getAllGenres();

        // Attach user ratings to movies
        $movies = $this->attachUserRatings($movies);

        return $this->render('movies/genre', [
            'title' => $genre['name'] . ' Movies',
            'genre' => $genre,
            'movies' => $movies,
            'genres' => $genres,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'totalMovies' => $totalMovies,
        ]);
    }

    /**
     * Search movies
     */
    public function search(Request $request): Response
    {
        $query = trim($request->query('q', ''));

        if (empty($query)) {
            return $this->redirect('/movies');
        }

        $page = max(1, (int) $request->query('page', 1));
        $limit = MOVIES_PER_PAGE;
        $offset = ($page - 1) * $limit;

        $movies = $this->movieRepo->search($query, $limit, $offset);
        $totalMovies = $this->movieRepo->countSearch($query);
        $totalPages = ceil($totalMovies / $limit);

        $genres = $this->movieRepo->getAllGenres();

        // Attach user ratings to movies
        $movies = $this->attachUserRatings($movies);

        return $this->render('movies/search', [
            'title' => 'Search: ' . $query,
            'query' => $query,
            'movies' => $movies,
            'genres' => $genres,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'totalMovies' => $totalMovies,
        ]);
    }

    /**
     * Mark movie as watched (AJAX)
     */
    public function markWatched(Request $request, string $movieId): Response
    {
        $this->requireAuth();

        $db = \App\Core\Database::getInstance();

        $db->execute(
            "INSERT INTO watched_movies (user_id, movie_id) VALUES (:user_id, :movie_id)
             ON DUPLICATE KEY UPDATE watch_count = watch_count + 1, watched_at = NOW()",
            ['user_id' => $this->currentUser['id'], 'movie_id' => $movieId]
        );

        return $this->jsonSuccess(['watched' => true], 'Movie marked as watched');
    }

    /**
     * Remove movie from watched (AJAX)
     */
    public function unmarkWatched(Request $request, string $movieId): Response
    {
        $this->requireAuth();

        $db = \App\Core\Database::getInstance();

        $db->execute(
            "DELETE FROM watched_movies WHERE user_id = :user_id AND movie_id = :movie_id",
            ['user_id' => $this->currentUser['id'], 'movie_id' => $movieId]
        );

        return $this->jsonSuccess(['watched' => false], 'Movie removed from watched');
    }

    /**
     * Get movie reviews (AJAX - for pagination)
     */
    public function reviews(Request $request, string $movieId): Response
    {
        $page = max(1, (int) $request->query('page', 1));
        $limit = 10;
        $offset = ($page - 1) * $limit;

        $reviews = $this->movieRepo->getMovieReviews((int) $movieId, $limit, $offset);
        $totalReviews = $this->movieRepo->countMovieReviews((int) $movieId);
        $totalPages = ceil($totalReviews / $limit);

        return $this->jsonSuccess([
            'reviews' => $reviews,
            'pagination' => [
                'current_page' => $page,
                'total_pages' => $totalPages,
                'total_reviews' => $totalReviews,
            ],
        ]);
    }
}
