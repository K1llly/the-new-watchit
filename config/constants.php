<?php

/**
 * Application Constants
 */

// Application
define('APP_NAME', 'WatchIt');
define('APP_VERSION', '1.0.0');
define('APP_DEBUG', true);

// Paths
define('ROOT_PATH', dirname(__DIR__));
define('PUBLIC_PATH', ROOT_PATH . '/public');
define('VIEWS_PATH', ROOT_PATH . '/views');
define('UPLOADS_PATH', PUBLIC_PATH . '/assets/uploads');

// Pagination
define('MOVIES_PER_PAGE', 20);
define('USERS_PER_PAGE', 20);
define('REVIEWS_PER_PAGE', 10);
define('ACTIVITIES_PER_PAGE', 15);

// Ratings
define('MIN_RATING', 1);
define('MAX_RATING', 5);

// Recommendations
define('MIN_RATINGS_FOR_RECOMMENDATIONS', 5);
define('RECOMMENDATION_CACHE_HOURS', 24);
define('MAX_SIMILAR_USERS', 20);
define('MIN_COMMON_MOVIES', 3);
define('SIMILARITY_THRESHOLD', 0.3);

// Watchlists
define('MAX_WATCHLISTS_PER_USER', 50);
define('MAX_MOVIES_PER_WATCHLIST', 500);
define('EDIT_LOCK_DURATION_SECONDS', 300); // 5 minutes

// File Uploads
define('MAX_AVATAR_SIZE', 5 * 1024 * 1024); // 5MB
define('MAX_POSTER_SIZE', 10 * 1024 * 1024); // 10MB
define('ALLOWED_IMAGE_TYPES', ['image/jpeg', 'image/png', 'image/gif', 'image/webp']);

// Security
define('PASSWORD_MIN_LENGTH', 8);
define('CSRF_TOKEN_EXPIRY', 3600); // 1 hour
define('RATE_LIMIT_ATTEMPTS', 5);
define('RATE_LIMIT_WINDOW', 300); // 5 minutes

// URLs (adjust for your environment)
define('APP_URL', 'http://localhost:8000');
