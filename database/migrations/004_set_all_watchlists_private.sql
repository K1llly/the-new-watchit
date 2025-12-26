-- Migration: Set all watchlists to private
-- Date: 2025-12-25
-- Description: Make all watchlists private as part of simplified watchlist system

UPDATE watchlists SET is_public = 0;
