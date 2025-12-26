-- =============================================
-- MOVIE RECOMMENDATION SYSTEM - DATABASE SCHEMA
-- CENG 361 Web Programming Project
-- =============================================

CREATE DATABASE IF NOT EXISTS movie_recommender
CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE movie_recommender;

-- =============================================
-- USERS TABLE
-- =============================================
CREATE TABLE users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(255) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    display_name VARCHAR(100),
    bio TEXT,
    avatar_path VARCHAR(255) DEFAULT 'default-avatar.png',
    role ENUM('user', 'admin') DEFAULT 'user',
    is_active BOOLEAN DEFAULT TRUE,
    email_verified_at TIMESTAMP NULL,
    remember_token VARCHAR(100) NULL,
    last_login_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    INDEX idx_email (email),
    INDEX idx_username (username),
    INDEX idx_role (role)
) ENGINE=InnoDB;

-- =============================================
-- GENRES TABLE
-- =============================================
CREATE TABLE genres (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL UNIQUE,
    slug VARCHAR(50) NOT NULL UNIQUE,
    description TEXT,
    icon VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =============================================
-- MOVIES TABLE
-- =============================================
CREATE TABLE movies (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL UNIQUE,
    original_title VARCHAR(255),
    description TEXT,
    release_year YEAR,
    duration_minutes INT UNSIGNED,
    director VARCHAR(255),
    cast_members TEXT,
    poster_path VARCHAR(255),
    backdrop_path VARCHAR(255),
    trailer_url VARCHAR(500),
    imdb_id VARCHAR(20),
    average_rating DECIMAL(3,2) DEFAULT 0.00,
    total_ratings INT UNSIGNED DEFAULT 0,
    popularity_score DECIMAL(10,2) DEFAULT 0.00,
    is_featured BOOLEAN DEFAULT FALSE,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    INDEX idx_title (title),
    INDEX idx_release_year (release_year),
    INDEX idx_average_rating (average_rating DESC),
    INDEX idx_popularity (popularity_score DESC),
    INDEX idx_featured (is_featured),
    FULLTEXT idx_search (title, description, director, cast_members)
) ENGINE=InnoDB;

-- =============================================
-- MOVIE_GENRES (Many-to-Many)
-- =============================================
CREATE TABLE movie_genres (
    movie_id INT UNSIGNED NOT NULL,
    genre_id INT UNSIGNED NOT NULL,
    PRIMARY KEY (movie_id, genre_id),

    FOREIGN KEY (movie_id) REFERENCES movies(id) ON DELETE CASCADE,
    FOREIGN KEY (genre_id) REFERENCES genres(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- =============================================
-- RATINGS TABLE
-- =============================================
CREATE TABLE ratings (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    movie_id INT UNSIGNED NOT NULL,
    rating TINYINT UNSIGNED NOT NULL,
    review TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    UNIQUE KEY unique_user_movie (user_id, movie_id),

    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (movie_id) REFERENCES movies(id) ON DELETE CASCADE,

    INDEX idx_movie_ratings (movie_id, rating),
    INDEX idx_user_ratings (user_id, rating),

    CONSTRAINT chk_rating_range CHECK (rating >= 1 AND rating <= 5)
) ENGINE=InnoDB;

-- =============================================
-- WATCHED_MOVIES TABLE
-- =============================================
CREATE TABLE watched_movies (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    movie_id INT UNSIGNED NOT NULL,
    watched_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    watch_count INT UNSIGNED DEFAULT 1,

    UNIQUE KEY unique_user_watched (user_id, movie_id),

    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (movie_id) REFERENCES movies(id) ON DELETE CASCADE,

    INDEX idx_user_watched (user_id, watched_at DESC)
) ENGINE=InnoDB;

-- =============================================
-- WATCHLISTS TABLE
-- =============================================
CREATE TABLE watchlists (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(150) NOT NULL,
    description TEXT,
    is_public BOOLEAN DEFAULT FALSE,
    is_collaborative BOOLEAN DEFAULT FALSE,
    share_token VARCHAR(64) UNIQUE,
    movie_count INT UNSIGNED DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    UNIQUE KEY unique_user_slug (user_id, slug),

    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,

    INDEX idx_public (is_public),
    INDEX idx_collaborative (is_collaborative)
) ENGINE=InnoDB;

-- =============================================
-- WATCHLIST_ITEMS TABLE
-- =============================================
CREATE TABLE watchlist_items (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    watchlist_id INT UNSIGNED NOT NULL,
    movie_id INT UNSIGNED NOT NULL,
    added_by_user_id INT UNSIGNED NOT NULL,
    position INT UNSIGNED DEFAULT 0,
    notes TEXT,
    added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    UNIQUE KEY unique_watchlist_movie (watchlist_id, movie_id),

    FOREIGN KEY (watchlist_id) REFERENCES watchlists(id) ON DELETE CASCADE,
    FOREIGN KEY (movie_id) REFERENCES movies(id) ON DELETE CASCADE,
    FOREIGN KEY (added_by_user_id) REFERENCES users(id) ON DELETE CASCADE,

    INDEX idx_watchlist_position (watchlist_id, position)
) ENGINE=InnoDB;

-- =============================================
-- WATCHLIST_COLLABORATORS TABLE (Resource Dependency)
-- =============================================
CREATE TABLE watchlist_collaborators (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    watchlist_id INT UNSIGNED NOT NULL,
    user_id INT UNSIGNED NOT NULL,
    permission ENUM('view', 'edit', 'admin') DEFAULT 'view',
    invited_by_user_id INT UNSIGNED NOT NULL,
    accepted_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    UNIQUE KEY unique_watchlist_collaborator (watchlist_id, user_id),

    FOREIGN KEY (watchlist_id) REFERENCES watchlists(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (invited_by_user_id) REFERENCES users(id) ON DELETE CASCADE,

    INDEX idx_user_collaborations (user_id, accepted_at)
) ENGINE=InnoDB;

-- =============================================
-- WATCHLIST_EDIT_LOCKS TABLE (Conflict Prevention)
-- This implements the RESOURCE DEPENDENCY requirement
-- =============================================
CREATE TABLE watchlist_edit_locks (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    watchlist_id INT UNSIGNED NOT NULL,
    user_id INT UNSIGNED NOT NULL,
    locked_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    expires_at TIMESTAMP NOT NULL,
    lock_token VARCHAR(64) NOT NULL UNIQUE,

    UNIQUE KEY unique_watchlist_lock (watchlist_id),

    FOREIGN KEY (watchlist_id) REFERENCES watchlists(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,

    INDEX idx_expires (expires_at)
) ENGINE=InnoDB;

-- =============================================
-- WATCHLIST_ACTIVITY_LOG TABLE (Audit Trail)
-- =============================================
CREATE TABLE watchlist_activity_log (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    watchlist_id INT UNSIGNED NOT NULL,
    user_id INT UNSIGNED NOT NULL,
    action ENUM('add_movie', 'remove_movie', 'reorder', 'update_notes', 'invite', 'leave') NOT NULL,
    target_movie_id INT UNSIGNED NULL,
    details JSON,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (watchlist_id) REFERENCES watchlists(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,

    INDEX idx_watchlist_activity (watchlist_id, created_at DESC)
) ENGINE=InnoDB;

-- =============================================
-- FOLLOWS TABLE (Social)
-- =============================================
CREATE TABLE follows (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    follower_id INT UNSIGNED NOT NULL,
    following_id INT UNSIGNED NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    UNIQUE KEY unique_follow (follower_id, following_id),

    FOREIGN KEY (follower_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (following_id) REFERENCES users(id) ON DELETE CASCADE,

    INDEX idx_follower (follower_id),
    INDEX idx_following (following_id)
) ENGINE=InnoDB;

-- =============================================
-- USER_SIMILARITY_CACHE TABLE (Recommendation Engine)
-- =============================================
CREATE TABLE user_similarity_cache (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id_a INT UNSIGNED NOT NULL,
    user_id_b INT UNSIGNED NOT NULL,
    similarity_score DECIMAL(5,4) NOT NULL,
    common_movies_count INT UNSIGNED NOT NULL,
    calculated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    UNIQUE KEY unique_user_pair (user_id_a, user_id_b),

    FOREIGN KEY (user_id_a) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id_b) REFERENCES users(id) ON DELETE CASCADE,

    INDEX idx_similarity (user_id_a, similarity_score DESC)
) ENGINE=InnoDB;

-- =============================================
-- MOVIE_RECOMMENDATIONS_CACHE TABLE
-- =============================================
CREATE TABLE movie_recommendations_cache (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    movie_id INT UNSIGNED NOT NULL,
    predicted_rating DECIMAL(3,2) NOT NULL,
    confidence_score DECIMAL(5,4) NOT NULL,
    recommendation_type ENUM('collaborative', 'content', 'hybrid') DEFAULT 'collaborative',
    generated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    UNIQUE KEY unique_user_recommendation (user_id, movie_id),

    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (movie_id) REFERENCES movies(id) ON DELETE CASCADE,

    INDEX idx_user_recommendations (user_id, predicted_rating DESC)
) ENGINE=InnoDB;

-- =============================================
-- SESSIONS TABLE (for persistent sessions)
-- =============================================
CREATE TABLE sessions (
    id VARCHAR(128) PRIMARY KEY,
    user_id INT UNSIGNED NULL,
    ip_address VARCHAR(45),
    user_agent TEXT,
    payload TEXT NOT NULL,
    last_activity INT UNSIGNED NOT NULL,

    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,

    INDEX idx_last_activity (last_activity)
) ENGINE=InnoDB;

-- =============================================
-- TRIGGERS
-- =============================================

DELIMITER //

-- Update movie average rating when a new rating is added
CREATE TRIGGER after_rating_insert
AFTER INSERT ON ratings
FOR EACH ROW
BEGIN
    UPDATE movies
    SET
        average_rating = (SELECT AVG(rating) FROM ratings WHERE movie_id = NEW.movie_id),
        total_ratings = (SELECT COUNT(*) FROM ratings WHERE movie_id = NEW.movie_id),
        popularity_score = (SELECT COUNT(*) FROM ratings WHERE movie_id = NEW.movie_id) *
                          (SELECT AVG(rating) FROM ratings WHERE movie_id = NEW.movie_id)
    WHERE id = NEW.movie_id;
END//

CREATE TRIGGER after_rating_update
AFTER UPDATE ON ratings
FOR EACH ROW
BEGIN
    UPDATE movies
    SET
        average_rating = (SELECT AVG(rating) FROM ratings WHERE movie_id = NEW.movie_id),
        total_ratings = (SELECT COUNT(*) FROM ratings WHERE movie_id = NEW.movie_id),
        popularity_score = (SELECT COUNT(*) FROM ratings WHERE movie_id = NEW.movie_id) *
                          (SELECT AVG(rating) FROM ratings WHERE movie_id = NEW.movie_id)
    WHERE id = NEW.movie_id;
END//

CREATE TRIGGER after_rating_delete
AFTER DELETE ON ratings
FOR EACH ROW
BEGIN
    UPDATE movies
    SET
        average_rating = COALESCE((SELECT AVG(rating) FROM ratings WHERE movie_id = OLD.movie_id), 0),
        total_ratings = (SELECT COUNT(*) FROM ratings WHERE movie_id = OLD.movie_id),
        popularity_score = COALESCE(
            (SELECT COUNT(*) FROM ratings WHERE movie_id = OLD.movie_id) *
            (SELECT AVG(rating) FROM ratings WHERE movie_id = OLD.movie_id), 0
        )
    WHERE id = OLD.movie_id;
END//

-- Update watchlist movie count
CREATE TRIGGER after_watchlist_item_insert
AFTER INSERT ON watchlist_items
FOR EACH ROW
BEGIN
    UPDATE watchlists
    SET movie_count = (SELECT COUNT(*) FROM watchlist_items WHERE watchlist_id = NEW.watchlist_id),
        updated_at = NOW()
    WHERE id = NEW.watchlist_id;
END//

CREATE TRIGGER after_watchlist_item_delete
AFTER DELETE ON watchlist_items
FOR EACH ROW
BEGIN
    UPDATE watchlists
    SET movie_count = (SELECT COUNT(*) FROM watchlist_items WHERE watchlist_id = OLD.watchlist_id),
        updated_at = NOW()
    WHERE id = OLD.watchlist_id;
END//

DELIMITER ;

-- =============================================
-- DEFAULT ADMIN USER (password: Admin123!)
-- =============================================
INSERT INTO users (username, email, password_hash, display_name, role) VALUES
('admin', 'admin@watchit.com', '$2y$12$LQv3c1yqBWVHxkd0LHAkCOYz6TtxMQJqhN8/X4.S/FqYHqJMF.Jxe', 'Administrator', 'admin');
