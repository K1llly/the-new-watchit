<?php

declare(strict_types=1);

namespace App\Core;

/**
 * View Renderer
 *
 * Handles template rendering with layout support.
 */
class View
{
    private string $viewsPath;
    private array $sharedData = [];

    public function __construct()
    {
        $this->viewsPath = dirname(__DIR__, 2) . '/views';
    }

    /**
     * Share data with all views
     */
    public function share(string $key, mixed $value): void
    {
        $this->sharedData[$key] = $value;
    }

    /**
     * Render a view template
     */
    public function render(string $template, array $data = []): string
    {
        $filePath = $this->viewsPath . '/' . str_replace('.', '/', $template) . '.php';

        if (!file_exists($filePath)) {
            throw new \RuntimeException("View not found: $template ($filePath)");
        }

        // Merge shared data with passed data
        $data = array_merge($this->sharedData, $data);

        // Extract data to local variables
        extract($data);

        // Start output buffering
        ob_start();

        // Include the view file
        include $filePath;

        // Return the buffered content
        return ob_get_clean();
    }

    /**
     * Render a view with a layout
     */
    public function renderLayout(string $layout, array $data = []): string
    {
        $layoutPath = $this->viewsPath . '/layouts/' . $layout . '.php';

        if (!file_exists($layoutPath)) {
            throw new \RuntimeException("Layout not found: $layout");
        }

        // Merge shared data
        $data = array_merge($this->sharedData, $data);

        // Extract data
        extract($data);

        ob_start();
        include $layoutPath;
        return ob_get_clean();
    }

    /**
     * Render a partial template
     */
    public function partial(string $partial, array $data = []): string
    {
        return $this->render('partials/' . $partial, $data);
    }

    /**
     * Include a partial directly (for use in templates)
     */
    public function include(string $partial, array $data = []): void
    {
        echo $this->partial($partial, $data);
    }

    /**
     * Escape HTML output
     */
    public static function escape(mixed $value): string
    {
        if ($value === null) {
            return '';
        }
        return htmlspecialchars((string)$value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }

    /**
     * Format a date
     */
    public static function formatDate(?string $date, string $format = 'M j, Y'): string
    {
        if (!$date) {
            return '';
        }
        return date($format, strtotime($date));
    }

    /**
     * Format a number
     */
    public static function formatNumber(float|int $number, int $decimals = 0): string
    {
        return number_format($number, $decimals);
    }

    /**
     * Truncate text
     */
    public static function truncate(string $text, int $length, string $suffix = '...'): string
    {
        if (mb_strlen($text) <= $length) {
            return $text;
        }
        return mb_substr($text, 0, $length) . $suffix;
    }

    /**
     * Generate a URL-safe slug
     */
    public static function slug(string $text): string
    {
        $text = strtolower($text);
        $text = preg_replace('/[^a-z0-9]+/', '-', $text);
        return trim($text, '-');
    }

    /**
     * Check if value is set and not empty
     */
    public static function filled(mixed $value): bool
    {
        return isset($value) && $value !== '' && $value !== [];
    }
}

/**
 * Global helper functions for views
 */

/**
 * Escape HTML
 */
function e(mixed $value): string
{
    return View::escape($value);
}

/**
 * Get asset URL
 */
function asset(string $path): string
{
    return '/' . ltrim($path, '/');
}

/**
 * Get current URL
 */
function url(string $path = ''): string
{
    return '/' . ltrim($path, '/');
}

/**
 * Check if current path matches
 */
function isActive(string $path): bool
{
    $currentPath = $_SERVER['REQUEST_URI'] ?? '/';
    $currentPath = parse_url($currentPath, PHP_URL_PATH);

    if ($path === '/') {
        return $currentPath === '/';
    }

    return str_starts_with($currentPath, $path);
}

/**
 * Get active class if path matches
 */
function activeClass(string $path, string $class = 'active'): string
{
    return isActive($path) ? $class : '';
}

/**
 * Format rating stars
 */
function ratingStars(float $rating, bool $interactive = false): string
{
    $fullStars = (int)floor($rating);
    $halfStar = ($rating - $fullStars) >= 0.5;
    $emptyStars = 5 - $fullStars - ($halfStar ? 1 : 0);

    $html = '<div class="rating-stars' . ($interactive ? ' interactive' : '') . '" data-rating="' . $rating . '">';

    for ($i = 1; $i <= 5; $i++) {
        if ($i <= $fullStars) {
            $html .= '<span class="star full" data-value="' . $i . '">&#9733;</span>';
        } elseif ($halfStar && $i === $fullStars + 1) {
            $html .= '<span class="star half" data-value="' . $i . '">&#9733;</span>';
        } else {
            $html .= '<span class="star empty" data-value="' . $i . '">&#9734;</span>';
        }
    }

    $html .= '</div>';
    return $html;
}

/**
 * Format duration in minutes to hours and minutes
 */
function formatDuration(int $minutes): string
{
    $hours = floor($minutes / 60);
    $mins = $minutes % 60;

    if ($hours > 0) {
        return $hours . 'h ' . $mins . 'm';
    }
    return $mins . 'm';
}

/**
 * Get poster URL or placeholder
 */
function posterUrl(?string $path, string $size = 'medium'): string
{
    if (!$path) {
        return '/assets/images/placeholder-poster.jpg';
    }

    // If it's a full URL, return as-is
    if (str_starts_with($path, 'http')) {
        return $path;
    }

    return '/assets/uploads/posters/' . $path;
}

/**
 * Get avatar URL or default
 */
function avatarUrl(?string $path): string
{
    if (!$path || $path === 'default-avatar.png') {
        return '/assets/images/default-avatar.png';
    }

    return '/assets/uploads/avatars/' . $path;
}
