<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Request;
use App\Core\Response;

/**
 * Admin Movie Management Controller
 */
class MovieManagementController extends Controller
{
    public function index(Request $request): Response
    {
        $this->requireAdmin();

        $db = \App\Core\Database::getInstance();

        // Get all movies with basic info
        $movies = $db->query("
            SELECT
                id,
                title,
                slug,
                release_year,
                average_rating,
                created_at
            FROM movies
            ORDER BY created_at DESC
        ");

        return $this->render('admin/movies/index', [
            'title' => 'Manage Movies',
            'movies' => $movies
        ], 'admin');
    }

    public function create(Request $request): Response
    {
        $this->requireAdmin();
        return $this->render('admin/movies/create', ['title' => 'Add Movie'], 'admin');
    }

    public function store(Request $request): Response
    {
        $this->requireAdmin();

        $title = trim($request->post('title', ''));
        $description = trim($request->post('description', ''));
        $releaseYear = trim($request->post('release_year', ''));

        if (empty($title)) {
            return $this->back(['error' => 'Title is required']);
        }

        $db = \App\Core\Database::getInstance();

        // Generate slug
        $slug = strtolower(preg_replace('/[^a-z0-9]+/', '-', $title));
        $slug = trim($slug, '-') . '-' . time();

        // Insert movie with all necessary fields
        $db->execute(
            "INSERT INTO movies (
                title, slug, description, release_year, duration_minutes,
                popularity_score, average_rating, total_ratings,
                created_at, updated_at
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())",
            [
                $title,
                $slug,
                $description ?: 'No overview available.',
                $releaseYear ?: null,
                120,
                100.0,  // Default popularity score (higher than average to rank well in search)
                0.0,    // Default average rating
                0       // Default total ratings
            ]
        );

        return $this->redirect('/admin/movies', ['success' => 'Movie created successfully']);
    }

    public function edit(Request $request, string $id): Response
    {
        $this->requireAdmin();

        $db = \App\Core\Database::getInstance();

        // Get movie details
        $movie = $db->queryOne(
            "SELECT id, title, slug, description, release_year, duration_minutes,
                    poster_path, backdrop_path, director, popularity_score
             FROM movies
             WHERE id = ?",
            [$id]
        );

        if (!$movie) {
            return $this->redirect('/admin/movies', ['error' => 'Movie not found']);
        }

        // Get movie genres
        $movieGenres = $db->query(
            "SELECT g.id, g.name
             FROM genres g
             JOIN movie_genres mg ON g.id = mg.genre_id
             WHERE mg.movie_id = ?",
            [$id]
        );

        // Get all available genres
        $allGenres = $db->query("SELECT id, name FROM genres ORDER BY name");

        return $this->render('admin/movies/edit', [
            'title' => 'Edit Movie',
            'movie' => $movie,
            'movieGenres' => $movieGenres,
            'allGenres' => $allGenres
        ], 'admin');
    }

    public function update(Request $request, string $id): Response
    {
        $this->requireAdmin();

        $db = \App\Core\Database::getInstance();

        // Verify movie exists
        $movie = $db->queryOne("SELECT id FROM movies WHERE id = ?", [$id]);
        if (!$movie) {
            return $this->redirect('/admin/movies', ['error' => 'Movie not found']);
        }

        $title = trim($request->post('title', ''));
        $description = trim($request->post('description', ''));
        $releaseYear = trim($request->post('release_year', ''));
        $director = trim($request->post('director', ''));
        $durationMinutes = trim($request->post('duration_minutes', ''));
        $genres = $request->post('genres', []);

        if (empty($title)) {
            return $this->back(['error' => 'Title is required']);
        }

        // Update movie
        $db->execute(
            "UPDATE movies
             SET title = ?, description = ?, release_year = ?, director = ?,
                 duration_minutes = ?, updated_at = NOW()
             WHERE id = ?",
            [
                $title,
                $description ?: null,
                $releaseYear ?: null,
                $director ?: null,
                $durationMinutes ?: null,
                $id
            ]
        );

        // Update genres
        // First, remove all existing genre associations
        $db->execute("DELETE FROM movie_genres WHERE movie_id = ?", [$id]);

        // Then add new genre associations
        if (!empty($genres) && is_array($genres)) {
            foreach ($genres as $genreId) {
                $db->execute(
                    "INSERT IGNORE INTO movie_genres (movie_id, genre_id) VALUES (?, ?)",
                    [$id, $genreId]
                );
            }
        }

        return $this->redirect('/admin/movies', ['success' => 'Movie updated successfully']);
    }

    public function destroy(Request $request, string $id): Response
    {
        $this->requireAdmin();

        $db = \App\Core\Database::getInstance();

        // Verify movie exists
        $movie = $db->queryOne("SELECT id, title FROM movies WHERE id = ?", [$id]);
        if (!$movie) {
            return $this->jsonError('Movie not found', 404);
        }

        try {
            // Delete in correct order to respect foreign key constraints
            // 1. Delete from watchlist_items
            $db->execute("DELETE FROM watchlist_items WHERE movie_id = ?", [$id]);

            // 2. Delete from ratings (which also has reviews)
            $db->execute("DELETE FROM ratings WHERE movie_id = ?", [$id]);

            // 3. Delete from movie_genres
            $db->execute("DELETE FROM movie_genres WHERE movie_id = ?", [$id]);

            // 4. Delete from watched_movies
            $db->execute("DELETE FROM watched_movies WHERE movie_id = ?", [$id]);

            // 5. Delete from user_favorites
            $db->execute("DELETE FROM user_favorites WHERE movie_id = ?", [$id]);

            // 6. Delete from movie_recommendations_cache
            $db->execute("DELETE FROM movie_recommendations_cache WHERE movie_id = ?", [$id]);

            // 7. Finally, delete the movie itself
            $db->execute("DELETE FROM movies WHERE id = ?", [$id]);

            return $this->jsonSuccess(['message' => 'Movie deleted successfully']);
        } catch (\Exception $e) {
            return $this->jsonError('Failed to delete movie: ' . $e->getMessage(), 500);
        }
    }

    public function toggleFeatured(Request $request, string $id): Response
    {
        $this->requireAdmin();
        return $this->jsonSuccess([], 'Featured status toggled');
    }
}
