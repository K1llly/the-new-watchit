-- ============================================================================
-- WatchIt Movie Recommendation System - Database Migration
-- CENG 361 Web Programming Project
-- ============================================================================
-- This migration creates all necessary tables and relationships for the
-- movie recommendation system including users, movies, ratings, watchlists,
-- and collaborative features.
-- ============================================================================

SET FOREIGN_KEY_CHECKS = 0;

-- Drop existing tables if they exist
DROP TABLE IF EXISTS `watchlist_edit_locks`;
DROP TABLE IF EXISTS `watchlist_activity_log`;
DROP TABLE IF EXISTS `watchlist_collaborators`;
DROP TABLE IF EXISTS `watchlist_items`;
DROP TABLE IF EXISTS `watchlists`;
DROP TABLE IF EXISTS `watched_movies`;
DROP TABLE IF EXISTS `user_similarity_cache`;
DROP TABLE IF EXISTS `user_favorites`;
DROP TABLE IF EXISTS `user_activity_log`;
DROP TABLE IF EXISTS `sessions`;
DROP TABLE IF EXISTS `ratings`;
DROP TABLE IF EXISTS `movie_recommendations_cache`;
DROP TABLE IF EXISTS `movie_genres`;
DROP TABLE IF EXISTS `genres`;
DROP TABLE IF EXISTS `movies`;
DROP TABLE IF EXISTS `follows`;
DROP TABLE IF EXISTS `daily_statistics`;
DROP TABLE IF EXISTS `users`;

SET FOREIGN_KEY_CHECKS = 1;

-- ============================================================================
-- USERS TABLE
-- ============================================================================
-- Stores user accounts with authentication and profile information
CREATE TABLE `users` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `username` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password_hash` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `display_name` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bio` text COLLATE utf8mb4_unicode_ci,
  `avatar_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT 'default-avatar.png',
  `role` enum('user','admin') COLLATE utf8mb4_unicode_ci DEFAULT 'user',
  `is_active` tinyint(1) DEFAULT '1',
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `last_login_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`),
  KEY `idx_email` (`email`),
  KEY `idx_username` (`username`),
  KEY `idx_role` (`role`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- MOVIES TABLE
-- ============================================================================
-- Stores movie information including metadata and statistics
CREATE TABLE `movies` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `original_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `release_year` year DEFAULT NULL,
  `duration_minutes` int unsigned DEFAULT NULL,
  `director` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cast_members` text COLLATE utf8mb4_unicode_ci,
  `poster_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `backdrop_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `trailer_url` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `imdb_id` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `average_rating` decimal(3,2) DEFAULT '0.00',
  `total_ratings` int unsigned DEFAULT '0',
  `popularity_score` decimal(10,2) DEFAULT '0.00',
  `is_featured` tinyint(1) DEFAULT '0',
  `is_active` tinyint(1) DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `idx_title` (`title`),
  KEY `idx_release_year` (`release_year`),
  KEY `idx_average_rating` (`average_rating` DESC),
  KEY `idx_popularity` (`popularity_score` DESC),
  KEY `idx_featured` (`is_featured`),
  FULLTEXT KEY `idx_search` (`title`,`description`,`director`,`cast_members`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- GENRES TABLE
-- ============================================================================
-- Stores movie genre categories
CREATE TABLE `genres` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `icon` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- MOVIE_GENRES TABLE
-- ============================================================================
-- Junction table linking movies to their genres
CREATE TABLE `movie_genres` (
  `movie_id` int unsigned NOT NULL,
  `genre_id` int unsigned NOT NULL,
  PRIMARY KEY (`movie_id`,`genre_id`),
  KEY `genre_id` (`genre_id`),
  CONSTRAINT `movie_genres_ibfk_1` FOREIGN KEY (`movie_id`) REFERENCES `movies` (`id`) ON DELETE CASCADE,
  CONSTRAINT `movie_genres_ibfk_2` FOREIGN KEY (`genre_id`) REFERENCES `genres` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- RATINGS TABLE
-- ============================================================================
-- Stores user ratings and reviews for movies
CREATE TABLE `ratings` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned NOT NULL,
  `movie_id` int unsigned NOT NULL,
  `rating` tinyint unsigned NOT NULL,
  `review` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_user_movie` (`user_id`,`movie_id`),
  KEY `idx_movie_ratings` (`movie_id`,`rating`),
  KEY `idx_user_ratings` (`user_id`,`rating`),
  CONSTRAINT `ratings_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `ratings_ibfk_2` FOREIGN KEY (`movie_id`) REFERENCES `movies` (`id`) ON DELETE CASCADE,
  CONSTRAINT `chk_rating_range` CHECK (((`rating` >= 1) and (`rating` <= 5)))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- WATCHLISTS TABLE
-- ============================================================================
-- Stores user-created watchlists
CREATE TABLE `watchlists` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `is_public` tinyint(1) DEFAULT '0',
  `is_collaborative` tinyint(1) DEFAULT '0',
  `share_token` varchar(64) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `movie_count` int unsigned DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_user_slug` (`user_id`,`slug`),
  UNIQUE KEY `share_token` (`share_token`),
  KEY `idx_public` (`is_public`),
  KEY `idx_collaborative` (`is_collaborative`),
  CONSTRAINT `watchlists_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- WATCHLIST_ITEMS TABLE
-- ============================================================================
-- Stores movies within watchlists
CREATE TABLE `watchlist_items` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `watchlist_id` int unsigned NOT NULL,
  `movie_id` int unsigned NOT NULL,
  `added_by_user_id` int unsigned NOT NULL,
  `position` int unsigned DEFAULT '0',
  `notes` text COLLATE utf8mb4_unicode_ci,
  `added_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_watchlist_movie` (`watchlist_id`,`movie_id`),
  KEY `movie_id` (`movie_id`),
  KEY `added_by_user_id` (`added_by_user_id`),
  KEY `idx_watchlist_position` (`watchlist_id`,`position`),
  CONSTRAINT `watchlist_items_ibfk_1` FOREIGN KEY (`watchlist_id`) REFERENCES `watchlists` (`id`) ON DELETE CASCADE,
  CONSTRAINT `watchlist_items_ibfk_2` FOREIGN KEY (`movie_id`) REFERENCES `movies` (`id`) ON DELETE CASCADE,
  CONSTRAINT `watchlist_items_ibfk_3` FOREIGN KEY (`added_by_user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- WATCHLIST_COLLABORATORS TABLE
-- ============================================================================
-- Manages collaborative access to watchlists
CREATE TABLE `watchlist_collaborators` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `watchlist_id` int unsigned NOT NULL,
  `user_id` int unsigned NOT NULL,
  `permission` enum('view','edit','admin') COLLATE utf8mb4_unicode_ci DEFAULT 'view',
  `invited_by_user_id` int unsigned NOT NULL,
  `accepted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_watchlist_collaborator` (`watchlist_id`,`user_id`),
  KEY `invited_by_user_id` (`invited_by_user_id`),
  KEY `idx_user_collaborations` (`user_id`,`accepted_at`),
  CONSTRAINT `watchlist_collaborators_ibfk_1` FOREIGN KEY (`watchlist_id`) REFERENCES `watchlists` (`id`) ON DELETE CASCADE,
  CONSTRAINT `watchlist_collaborators_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `watchlist_collaborators_ibfk_3` FOREIGN KEY (`invited_by_user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- WATCHLIST_EDIT_LOCKS TABLE
-- ============================================================================
-- Manages concurrent editing locks for collaborative watchlists
CREATE TABLE `watchlist_edit_locks` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `watchlist_id` int unsigned NOT NULL,
  `user_id` int unsigned NOT NULL,
  `locked_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `expires_at` timestamp NOT NULL,
  `lock_token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `lock_token` (`lock_token`),
  UNIQUE KEY `unique_watchlist_lock` (`watchlist_id`),
  KEY `user_id` (`user_id`),
  KEY `idx_expires` (`expires_at`),
  CONSTRAINT `watchlist_edit_locks_ibfk_1` FOREIGN KEY (`watchlist_id`) REFERENCES `watchlists` (`id`) ON DELETE CASCADE,
  CONSTRAINT `watchlist_edit_locks_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- WATCHLIST_ACTIVITY_LOG TABLE
-- ============================================================================
-- Tracks all activities within collaborative watchlists
CREATE TABLE `watchlist_activity_log` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `watchlist_id` int unsigned NOT NULL,
  `user_id` int unsigned NOT NULL,
  `action` enum('add_movie','remove_movie','reorder','update_notes','invite','leave') COLLATE utf8mb4_unicode_ci NOT NULL,
  `target_movie_id` int unsigned DEFAULT NULL,
  `details` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `idx_watchlist_activity` (`watchlist_id`,`created_at` DESC),
  CONSTRAINT `watchlist_activity_log_ibfk_1` FOREIGN KEY (`watchlist_id`) REFERENCES `watchlists` (`id`) ON DELETE CASCADE,
  CONSTRAINT `watchlist_activity_log_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- WATCHED_MOVIES TABLE
-- ============================================================================
-- Tracks movies marked as watched by users
CREATE TABLE `watched_movies` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned NOT NULL,
  `movie_id` int unsigned NOT NULL,
  `watched_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `watch_count` int unsigned DEFAULT '1',
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_user_watched` (`user_id`,`movie_id`),
  KEY `movie_id` (`movie_id`),
  KEY `idx_user_watched` (`user_id`,`watched_at` DESC),
  CONSTRAINT `watched_movies_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `watched_movies_ibfk_2` FOREIGN KEY (`movie_id`) REFERENCES `movies` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- USER_FAVORITES TABLE
-- ============================================================================
-- Stores user's top 5 favorite movies
CREATE TABLE `user_favorites` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned NOT NULL,
  `movie_id` int unsigned NOT NULL,
  `position` tinyint unsigned NOT NULL,
  `added_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_user_position` (`user_id`,`position`),
  UNIQUE KEY `unique_user_movie` (`user_id`,`movie_id`),
  KEY `movie_id` (`movie_id`),
  KEY `idx_user_favorites` (`user_id`,`position`),
  CONSTRAINT `user_favorites_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `user_favorites_ibfk_2` FOREIGN KEY (`movie_id`) REFERENCES `movies` (`id`) ON DELETE CASCADE,
  CONSTRAINT `chk_position_range` CHECK (((`position` >= 1) and (`position` <= 5)))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- FOLLOWS TABLE
-- ============================================================================
-- Manages social following relationships between users
CREATE TABLE `follows` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `follower_id` int unsigned NOT NULL,
  `following_id` int unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_follow` (`follower_id`,`following_id`),
  KEY `idx_follower` (`follower_id`),
  KEY `idx_following` (`following_id`),
  CONSTRAINT `follows_ibfk_1` FOREIGN KEY (`follower_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `follows_ibfk_2` FOREIGN KEY (`following_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- SESSIONS TABLE
-- ============================================================================
-- Stores user session data
CREATE TABLE `sessions` (
  `id` varchar(128) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` int unsigned DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `idx_last_activity` (`last_activity`),
  CONSTRAINT `sessions_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- USER_ACTIVITY_LOG TABLE
-- ============================================================================
-- Tracks user activities for analytics
CREATE TABLE `user_activity_log` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned NOT NULL,
  `activity_type` enum('login','rating','review','watchlist_create','watchlist_add','follow','favorite_add') COLLATE utf8mb4_unicode_ci NOT NULL,
  `metadata` json DEFAULT NULL COMMENT 'Additional context (movie_id, etc.)',
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'User IP address',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_activity_type` (`activity_type`,`created_at` DESC),
  KEY `idx_user_activity` (`user_id`,`created_at` DESC),
  KEY `idx_created_at` (`created_at` DESC),
  CONSTRAINT `user_activity_log_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- DAILY_STATISTICS TABLE
-- ============================================================================
-- Stores aggregated daily statistics
CREATE TABLE `daily_statistics` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `stat_date` date NOT NULL,
  `total_users` int unsigned DEFAULT '0',
  `new_users` int unsigned DEFAULT '0',
  `active_users` int unsigned DEFAULT '0',
  `total_ratings` int unsigned DEFAULT '0',
  `new_ratings` int unsigned DEFAULT '0',
  `total_reviews` int unsigned DEFAULT '0',
  `new_reviews` int unsigned DEFAULT '0',
  `total_watchlists` int unsigned DEFAULT '0',
  `avg_session_duration_seconds` int unsigned DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `stat_date` (`stat_date`),
  KEY `idx_stat_date` (`stat_date` DESC)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- USER_SIMILARITY_CACHE TABLE
-- ============================================================================
-- Caches calculated similarity scores between users for recommendations
CREATE TABLE `user_similarity_cache` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `user_id_a` int unsigned NOT NULL,
  `user_id_b` int unsigned NOT NULL,
  `similarity_score` decimal(5,4) NOT NULL,
  `common_movies_count` int unsigned NOT NULL,
  `calculated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_user_pair` (`user_id_a`,`user_id_b`),
  KEY `user_id_b` (`user_id_b`),
  KEY `idx_similarity` (`user_id_a`,`similarity_score` DESC),
  CONSTRAINT `user_similarity_cache_ibfk_1` FOREIGN KEY (`user_id_a`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `user_similarity_cache_ibfk_2` FOREIGN KEY (`user_id_b`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- MOVIE_RECOMMENDATIONS_CACHE TABLE
-- ============================================================================
-- Stores pre-calculated movie recommendations for users
CREATE TABLE `movie_recommendations_cache` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned NOT NULL,
  `movie_id` int unsigned NOT NULL,
  `predicted_rating` decimal(3,2) NOT NULL,
  `confidence_score` decimal(5,4) NOT NULL,
  `recommendation_type` enum('collaborative','content','hybrid') COLLATE utf8mb4_unicode_ci DEFAULT 'collaborative',
  `generated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_user_recommendation` (`user_id`,`movie_id`),
  KEY `movie_id` (`movie_id`),
  KEY `idx_user_recommendations` (`user_id`,`predicted_rating` DESC),
  CONSTRAINT `movie_recommendations_cache_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `movie_recommendations_cache_ibfk_2` FOREIGN KEY (`movie_id`) REFERENCES `movies` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- DATABASE TRIGGERS
-- ============================================================================
-- Automatic updates for denormalized data and statistics

DELIMITER //

-- Trigger: Update movie statistics after rating insert
CREATE TRIGGER `update_movie_stats_after_rating_insert`
AFTER INSERT ON `ratings`
FOR EACH ROW
BEGIN
    UPDATE movies
    SET
        total_ratings = (SELECT COUNT(*) FROM ratings WHERE movie_id = NEW.movie_id),
        average_rating = (SELECT AVG(rating) FROM ratings WHERE movie_id = NEW.movie_id)
    WHERE id = NEW.movie_id;
END//

-- Trigger: Update movie statistics after rating update
CREATE TRIGGER `update_movie_stats_after_rating_update`
AFTER UPDATE ON `ratings`
FOR EACH ROW
BEGIN
    UPDATE movies
    SET
        total_ratings = (SELECT COUNT(*) FROM ratings WHERE movie_id = NEW.movie_id),
        average_rating = (SELECT AVG(rating) FROM ratings WHERE movie_id = NEW.movie_id)
    WHERE id = NEW.movie_id;
END//

-- Trigger: Update movie statistics after rating delete
CREATE TRIGGER `update_movie_stats_after_rating_delete`
AFTER DELETE ON `ratings`
FOR EACH ROW
BEGIN
    UPDATE movies
    SET
        total_ratings = (SELECT COUNT(*) FROM ratings WHERE movie_id = OLD.movie_id),
        average_rating = COALESCE((SELECT AVG(rating) FROM ratings WHERE movie_id = OLD.movie_id), 0)
    WHERE id = OLD.movie_id;
END//

-- Trigger: Update watchlist movie count after item insert
CREATE TRIGGER `update_watchlist_count_after_insert`
AFTER INSERT ON `watchlist_items`
FOR EACH ROW
BEGIN
    UPDATE watchlists
    SET movie_count = (SELECT COUNT(*) FROM watchlist_items WHERE watchlist_id = NEW.watchlist_id)
    WHERE id = NEW.watchlist_id;
END//

-- Trigger: Update watchlist movie count after item delete
CREATE TRIGGER `update_watchlist_count_after_delete`
AFTER DELETE ON `watchlist_items`
FOR EACH ROW
BEGIN
    UPDATE watchlists
    SET movie_count = (SELECT COUNT(*) FROM watchlist_items WHERE watchlist_id = OLD.watchlist_id)
    WHERE id = OLD.watchlist_id;
END//

DELIMITER ;

-- ============================================================================
-- END OF MIGRATION
-- ============================================================================
