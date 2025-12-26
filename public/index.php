<?php

/**
 * Movie Recommendation System
 * CENG 361 Web Programming Project
 *
 * Front Controller - All requests are routed through this file.
 */

declare(strict_types=1);

// Error reporting (disable in production)
error_reporting(E_ALL);
ini_set('display_errors', '1');

// Define base path
define('BASE_PATH', dirname(__DIR__));

// Load Composer autoloader
require BASE_PATH . '/vendor/autoload.php';

// Load configuration
require BASE_PATH . '/config/constants.php';

// Load helper functions
require BASE_PATH . '/src/Helpers/helpers.php';

// Import classes
use App\Core\Router;
use App\Core\Request;
use App\Core\Session;

// Import Controllers
use App\Controllers\HomeController;
use App\Controllers\AuthController;
use App\Controllers\MovieController;
use App\Controllers\RatingController;
use App\Controllers\FavoriteController;
use App\Controllers\WatchlistController;
use App\Controllers\ProfileController;
use App\Controllers\SocialController;
use App\Controllers\RecommendationController;
use App\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Controllers\Admin\MovieManagementController;
use App\Controllers\Admin\UserManagementController;

// Import Middleware
use App\Middleware\AuthMiddleware;
use App\Middleware\AdminMiddleware;
use App\Middleware\CsrfMiddleware;

// Start session
Session::getInstance();

// Create router and request
$router = new Router();
$request = new Request();

// ===========================================
// ROUTES
// ===========================================

// Home
$router->get('/', [HomeController::class, 'index'], [], 'home');

// Authentication
$router->get('/login', [AuthController::class, 'loginForm'], [], 'login');
$router->post('/login', [AuthController::class, 'login']);
$router->get('/register', [AuthController::class, 'registerForm'], [], 'register');
$router->post('/register', [AuthController::class, 'register']);
$router->post('/logout', [AuthController::class, 'logout'], [AuthMiddleware::class], 'logout');
$router->get('/forgot-password', [AuthController::class, 'forgotPasswordForm'], [], 'forgot-password');
$router->post('/forgot-password', [AuthController::class, 'forgotPassword']);

// Movies
$router->get('/movies', [MovieController::class, 'index'], [], 'movies.index');
$router->get('/movies/search', [MovieController::class, 'search'], [], 'movies.search');
$router->get('/movies/genre/{slug}', [MovieController::class, 'byGenre'], [], 'movies.genre');
$router->get('/movies/{slug}', [MovieController::class, 'show'], [], 'movies.show');

// Ratings (AJAX)
$router->post('/api/ratings', [RatingController::class, 'store'], [AuthMiddleware::class], 'ratings.store');
$router->put('/api/ratings/{movieId}', [RatingController::class, 'update'], [AuthMiddleware::class], 'ratings.update');
$router->delete('/api/ratings/{movieId}', [RatingController::class, 'destroy'], [AuthMiddleware::class], 'ratings.destroy');

// Favorites (AJAX)
$router->get('/api/favorites', [FavoriteController::class, 'index'], [AuthMiddleware::class]);
$router->post('/api/favorites', [FavoriteController::class, 'store'], [AuthMiddleware::class]);
$router->delete('/api/favorites/{movieId}', [FavoriteController::class, 'destroy'], [AuthMiddleware::class]);
$router->post('/api/favorites/reorder', [FavoriteController::class, 'reorder'], [AuthMiddleware::class]);

// Watchlists
$router->get('/watchlists', [WatchlistController::class, 'index'], [AuthMiddleware::class], 'watchlists.index');
$router->get('/watchlists/create', [WatchlistController::class, 'create'], [AuthMiddleware::class], 'watchlists.create');
$router->post('/watchlists', [WatchlistController::class, 'store'], [AuthMiddleware::class], 'watchlists.store');
$router->get('/watchlists/{id}', [WatchlistController::class, 'show'], [], 'watchlists.show');
$router->get('/watchlists/{id}/edit', [WatchlistController::class, 'edit'], [AuthMiddleware::class], 'watchlists.edit');
$router->put('/watchlists/{id}', [WatchlistController::class, 'update'], [AuthMiddleware::class], 'watchlists.update');
$router->delete('/watchlists/{id}', [WatchlistController::class, 'destroy'], [AuthMiddleware::class], 'watchlists.destroy');

// Watchlist items (AJAX)
$router->get('/api/watchlists/user', [WatchlistController::class, 'getUserWatchlists'], [AuthMiddleware::class]);
$router->get('/api/watchlists/{id}/has-movie/{movieId}', [WatchlistController::class, 'hasMovie'], [AuthMiddleware::class]);
$router->post('/api/watchlists/quick-add', [WatchlistController::class, 'quickAdd'], [AuthMiddleware::class]);
$router->post('/api/watchlists/{id}/movies', [WatchlistController::class, 'addMovie'], [AuthMiddleware::class]);
$router->delete('/api/watchlists/{id}/movies/{movieId}', [WatchlistController::class, 'removeMovie'], [AuthMiddleware::class]);
$router->post('/api/watchlists/{id}/reorder', [WatchlistController::class, 'reorder'], [AuthMiddleware::class]);

// Watchlist collaboration (AJAX)
$router->post('/api/watchlists/{id}/lock', [WatchlistController::class, 'acquireLock'], [AuthMiddleware::class]);
$router->delete('/api/watchlists/{id}/lock', [WatchlistController::class, 'releaseLock'], [AuthMiddleware::class]);
$router->get('/api/watchlists/{id}/status', [WatchlistController::class, 'getStatus'], [AuthMiddleware::class]);
$router->post('/api/watchlists/{id}/collaborators', [WatchlistController::class, 'addCollaborator'], [AuthMiddleware::class]);
$router->delete('/api/watchlists/{id}/collaborators/{userId}', [WatchlistController::class, 'removeCollaborator'], [AuthMiddleware::class]);

// User Profiles
$router->get('/profile', [ProfileController::class, 'myProfile'], [AuthMiddleware::class], 'profile.me');
$router->get('/profile/edit', [ProfileController::class, 'edit'], [AuthMiddleware::class], 'profile.edit');
$router->put('/profile', [ProfileController::class, 'update'], [AuthMiddleware::class], 'profile.update');
$router->get('/profile/watched', [ProfileController::class, 'watched'], [AuthMiddleware::class], 'profile.watched');
$router->get('/profile/ratings', [ProfileController::class, 'ratings'], [AuthMiddleware::class], 'profile.ratings');
$router->get('/users/{username}', [ProfileController::class, 'show'], [], 'profile.show');

// Social
$router->post('/api/users/{userId}/follow', [SocialController::class, 'follow'], [AuthMiddleware::class]);
$router->delete('/api/users/{userId}/follow', [SocialController::class, 'unfollow'], [AuthMiddleware::class]);
$router->get('/users/{username}/followers', [SocialController::class, 'followers'], [], 'social.followers');
$router->get('/users/{username}/following', [SocialController::class, 'following'], [], 'social.following');
$router->get('/compare/{username}', [SocialController::class, 'compare'], [AuthMiddleware::class], 'social.compare');

// Recommendations
$router->get('/recommendations', [RecommendationController::class, 'index'], [AuthMiddleware::class], 'recommendations');
$router->post('/api/recommendations/refresh', [RecommendationController::class, 'refresh'], [AuthMiddleware::class]);

// Mark as watched (AJAX)
$router->post('/api/movies/{movieId}/watched', [MovieController::class, 'markWatched'], [AuthMiddleware::class]);
$router->delete('/api/movies/{movieId}/watched', [MovieController::class, 'unmarkWatched'], [AuthMiddleware::class]);

// Movie Reviews (AJAX)
$router->get('/api/movies/{movieId}/reviews', [MovieController::class, 'reviews']);

// Admin Routes
$router->group(['prefix' => '/admin', 'middleware' => [AuthMiddleware::class, AdminMiddleware::class]], function (Router $router) {
    // Dashboard
    $router->get('', [AdminDashboardController::class, 'index'], [], 'admin.dashboard');
    $router->get('/statistics', [AdminDashboardController::class, 'statistics'], [], 'admin.statistics');
    $router->get('/statistics/data', [AdminDashboardController::class, 'statisticsData'], []);

    // Movie Management
    $router->get('/movies', [MovieManagementController::class, 'index'], [], 'admin.movies.index');
    $router->get('/movies/create', [MovieManagementController::class, 'create'], [], 'admin.movies.create');
    $router->post('/movies', [MovieManagementController::class, 'store'], [], 'admin.movies.store');
    $router->get('/movies/{id}/edit', [MovieManagementController::class, 'edit'], [], 'admin.movies.edit');
    $router->put('/movies/{id}', [MovieManagementController::class, 'update'], [], 'admin.movies.update');
    $router->delete('/movies/{id}', [MovieManagementController::class, 'destroy'], [], 'admin.movies.destroy');
    $router->post('/movies/{id}/toggle-featured', [MovieManagementController::class, 'toggleFeatured'], []);

    // User Management
    $router->get('/users', [UserManagementController::class, 'index'], [], 'admin.users.index');
    $router->get('/users/create', [UserManagementController::class, 'create'], [], 'admin.users.create');
    $router->post('/users', [UserManagementController::class, 'store'], [], 'admin.users.store');
    $router->get('/users/{id}', [UserManagementController::class, 'show'], [], 'admin.users.show');
    $router->post('/users/{id}/toggle-active', [UserManagementController::class, 'toggleActive'], []);
    $router->post('/users/{id}/make-admin', [UserManagementController::class, 'makeAdmin'], []);
    $router->delete('/users/{id}', [UserManagementController::class, 'destroy'], [], 'admin.users.destroy');
});

// ===========================================
// DISPATCH REQUEST
// ===========================================

try {
    $response = $router->dispatch($request);
    $response->send();
} catch (\Throwable $e) {
    // Log error
    error_log($e->getMessage() . "\n" . $e->getTraceAsString());

    // Check if this is an API request
    $isApiRequest = strpos($request->getPath(), '/api/') === 0;

    if ($isApiRequest) {
        // Return JSON error for API requests
        if (APP_DEBUG) {
            \App\Core\Response::json([
                'success' => false,
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ], 500)->send();
        } else {
            \App\Core\Response::apiError('Internal server error', 500)->send();
        }
    } else {
        // Show error page for regular requests
        if (APP_DEBUG) {
            echo "<h1>Error</h1>";
            echo "<p><strong>" . htmlspecialchars($e->getMessage()) . "</strong></p>";
            echo "<pre>" . htmlspecialchars($e->getTraceAsString()) . "</pre>";
        } else {
            \App\Core\Response::serverError()->send();
        }
    }
}
