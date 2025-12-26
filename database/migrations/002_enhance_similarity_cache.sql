-- Migration: Enhance user_similarity_cache table
-- Description: Add columns for detailed similarity tracking (ratings vs favorites)
-- Date: 2025-12-25

-- Add new columns (ignore errors if they already exist)
ALTER TABLE user_similarity_cache
ADD COLUMN rating_similarity DECIMAL(5,4) DEFAULT 0 COMMENT 'Pearson correlation on ratings',
ADD COLUMN favorites_similarity DECIMAL(5,4) DEFAULT 0 COMMENT 'Jaccard similarity on top 5 lists',
ADD COLUMN common_favorites_count TINYINT UNSIGNED DEFAULT 0 COMMENT 'Number of shared favorites',
ADD COLUMN last_recalculated TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Last calculation time';
