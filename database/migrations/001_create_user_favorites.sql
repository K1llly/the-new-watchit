-- Migration: Create user_favorites table
-- Description: Allows users to select their top 5 favorite movies/series
-- Date: 2025-12-25

CREATE TABLE user_favorites (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    movie_id INT UNSIGNED NOT NULL,
    position TINYINT UNSIGNED NOT NULL,
    added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    UNIQUE KEY unique_user_position (user_id, position),
    UNIQUE KEY unique_user_movie (user_id, movie_id),

    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (movie_id) REFERENCES movies(id) ON DELETE CASCADE,

    INDEX idx_user_favorites (user_id, position),

    CONSTRAINT chk_position_range CHECK (position >= 1 AND position <= 5)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
