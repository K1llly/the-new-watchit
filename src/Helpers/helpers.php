<?php

/**
 * Global Helper Functions
 */

/**
 * Escape HTML output
 */
function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

/**
 * Get poster URL for a movie
 */
function posterUrl(?string $posterPath, string $size = 'medium'): string
{
    if (empty($posterPath)) {
        return '/assets/images/no-poster.svg';
    }

    // If it's a full URL, return as-is
    if (str_starts_with($posterPath, 'http')) {
        return $posterPath;
    }

    // Local poster
    return '/assets/uploads/posters/' . $posterPath;
}

/**
 * Get backdrop URL for a movie
 */
function backdropUrl(?string $backdropPath): string
{
    if (empty($backdropPath)) {
        return '/assets/images/no-backdrop.svg';
    }

    if (str_starts_with($backdropPath, 'http')) {
        return $backdropPath;
    }

    return '/assets/uploads/backdrops/' . $backdropPath;
}

/**
 * Get avatar URL for a user
 */
function avatarUrl(?string $avatarPath): string
{
    if (empty($avatarPath)) {
        return '/assets/images/default-avatar.png';
    }

    return '/assets/uploads/avatars/' . $avatarPath;
}

/**
 * Format date
 */
function formatDate(?string $date, string $format = 'M j, Y'): string
{
    if (empty($date)) {
        return 'N/A';
    }

    return date($format, strtotime($date));
}

/**
 * Format runtime in hours and minutes
 */
function formatRuntime(?int $minutes): string
{
    if (empty($minutes)) {
        return 'N/A';
    }

    $hours = floor($minutes / 60);
    $mins = $minutes % 60;

    if ($hours > 0) {
        return "{$hours}h {$mins}m";
    }

    return "{$mins}m";
}

/**
 * Format rating as stars
 */
function formatRating(float $rating, int $max = 5): string
{
    $fullStars = floor($rating);
    $halfStar = ($rating - $fullStars) >= 0.5 ? 1 : 0;
    $emptyStars = $max - $fullStars - $halfStar;

    return str_repeat('★', (int)$fullStars) .
           ($halfStar ? '½' : '') .
           str_repeat('☆', (int)$emptyStars);
}

/**
 * Get active class for navigation
 */
function activeClass(string $path): string
{
    $currentPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

    if ($path === '/') {
        return $currentPath === '/' ? 'active' : '';
    }

    return str_starts_with($currentPath, $path) ? 'active' : '';
}

/**
 * Generate URL
 */
function url(string $path = ''): string
{
    return '/' . ltrim($path, '/');
}

/**
 * Get CSRF token field
 */
function csrfField(): string
{
    $session = \App\Core\Session::getInstance();
    $token = $session->getCsrfToken();
    return '<input type="hidden" name="csrf_token" value="' . e($token) . '">';
}

/**
 * Truncate text
 */
function truncate(string $text, int $length = 100, string $suffix = '...'): string
{
    if (strlen($text) <= $length) {
        return $text;
    }

    return substr($text, 0, $length) . $suffix;
}

/**
 * Format number (e.g., 1000 -> 1K)
 */
function formatNumber(int $num): string
{
    if ($num >= 1000000) {
        return round($num / 1000000, 1) . 'M';
    }

    if ($num >= 1000) {
        return round($num / 1000, 1) . 'K';
    }

    return (string) $num;
}

/**
 * Time ago format
 */
function timeAgo(string $datetime): string
{
    $time = strtotime($datetime);
    $diff = time() - $time;

    if ($diff < 60) {
        return 'Just now';
    } elseif ($diff < 3600) {
        $mins = floor($diff / 60);
        return $mins . ' min' . ($mins > 1 ? 's' : '') . ' ago';
    } elseif ($diff < 86400) {
        $hours = floor($diff / 3600);
        return $hours . ' hour' . ($hours > 1 ? 's' : '') . ' ago';
    } elseif ($diff < 604800) {
        $days = floor($diff / 86400);
        return $days . ' day' . ($days > 1 ? 's' : '') . ' ago';
    } else {
        return formatDate($datetime);
    }
}
