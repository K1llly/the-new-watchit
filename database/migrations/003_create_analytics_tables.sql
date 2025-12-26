-- Migration: Create analytics tables
-- Description: User activity logging and daily statistics for admin dashboard
-- Date: 2025-12-25

-- User activity tracking for analytics
CREATE TABLE user_activity_log (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    activity_type ENUM('login', 'rating', 'review', 'watchlist_create', 'watchlist_add', 'follow', 'favorite_add') NOT NULL,
    metadata JSON COMMENT 'Additional context (movie_id, etc.)',
    ip_address VARCHAR(45) COMMENT 'User IP address',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,

    INDEX idx_activity_type (activity_type, created_at DESC),
    INDEX idx_user_activity (user_id, created_at DESC),
    INDEX idx_created_at (created_at DESC)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Daily aggregated statistics (for performance)
CREATE TABLE daily_statistics (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    stat_date DATE NOT NULL UNIQUE,
    total_users INT UNSIGNED DEFAULT 0,
    new_users INT UNSIGNED DEFAULT 0,
    active_users INT UNSIGNED DEFAULT 0,
    total_ratings INT UNSIGNED DEFAULT 0,
    new_ratings INT UNSIGNED DEFAULT 0,
    total_reviews INT UNSIGNED DEFAULT 0,
    new_reviews INT UNSIGNED DEFAULT 0,
    total_watchlists INT UNSIGNED DEFAULT 0,
    avg_session_duration_seconds INT UNSIGNED DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    INDEX idx_stat_date (stat_date DESC)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
