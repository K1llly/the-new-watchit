<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Core\Response;
use App\Repositories\MovieRepository;

/**
 * Home Controller
 *
 * Handles the home page with featured content.
 */
class HomeController extends Controller
{
    private MovieRepository $movieRepo;

    public function __construct()
    {
        parent::__construct();
        $this->movieRepo = new MovieRepository();
    }

    /**
     * Show home page
     */
    public function index(Request $request): Response
    {
        // Get featured movie for hero section
        $featuredMovies = $this->movieRepo->getFeatured(1);
        $heroMovie = $featuredMovies[0] ?? null;

        // Get trending movies
        $trendingMovies = $this->movieRepo->getTrending(7, 10);
        $trendingMovies = $this->attachUserRatings($trendingMovies);

        // Get top rated movies
        $topRatedMovies = $this->movieRepo->getTopRated(10, 5);
        $topRatedMovies = $this->attachUserRatings($topRatedMovies);

        // Get movies by popular genres
        $genres = $this->movieRepo->getAllGenres();
        $genreMovies = [];

        // Get movies for first 4 genres
        $popularGenres = array_slice($genres, 0, 4);
        foreach ($popularGenres as $genre) {
            $movies = $this->movieRepo->getByGenre($genre['id'], 10, 0);
            $genreMovies[$genre['slug']] = [
                'genre' => $genre,
                'movies' => $this->attachUserRatings($movies),
            ];
        }

        return $this->render('home/index', [
            'heroMovie' => $heroMovie,
            'trendingMovies' => $trendingMovies,
            'topRatedMovies' => $topRatedMovies,
            'genreMovies' => $genreMovies,
            'genres' => $genres,
        ]);
    }
}
