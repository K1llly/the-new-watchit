<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Session Manager
 *
 * Handles session management including CSRF protection
 * and flash messages.
 */
class Session
{
    private static ?Session $instance = null;
    private bool $started = false;

    private function __construct()
    {
        $this->start();
    }

    /**
     * Get the singleton instance
     */
    public static function getInstance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Start the session with secure settings
     */
    public function start(): void
    {
        if ($this->started || session_status() === PHP_SESSION_ACTIVE) {
            $this->started = true;
            return;
        }

        $config = require dirname(__DIR__, 2) . '/config/session.php';

        session_name($config['name']);

        session_set_cookie_params([
            'lifetime' => $config['lifetime'],
            'path' => $config['path'],
            'domain' => $config['domain'],
            'secure' => $config['secure'],
            'httponly' => $config['httponly'],
            'samesite' => $config['samesite'],
        ]);

        session_start();
        $this->started = true;

        // Regenerate session ID periodically to prevent fixation
        if (!isset($_SESSION['_created'])) {
            $_SESSION['_created'] = time();
        } elseif (time() - $_SESSION['_created'] > 1800) {
            $this->regenerate();
            $_SESSION['_created'] = time();
        }
    }

    /**
     * Regenerate the session ID
     */
    public function regenerate(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_regenerate_id(true);
        }
    }

    /**
     * Get a session value
     */
    public function get(string $key, mixed $default = null): mixed
    {
        return $_SESSION[$key] ?? $default;
    }

    /**
     * Set a session value
     */
    public function set(string $key, mixed $value): void
    {
        $_SESSION[$key] = $value;
    }

    /**
     * Check if a session key exists
     */
    public function has(string $key): bool
    {
        return isset($_SESSION[$key]);
    }

    /**
     * Remove a session value
     */
    public function remove(string $key): void
    {
        unset($_SESSION[$key]);
    }

    /**
     * Clear all session data
     */
    public function clear(): void
    {
        $_SESSION = [];
    }

    /**
     * Destroy the session
     */
    public function destroy(): void
    {
        $this->clear();

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }

        session_destroy();
        $this->started = false;
    }

    /**
     * Get or generate CSRF token
     */
    public function getCsrfToken(): string
    {
        if (!isset($_SESSION['_csrf_token'])) {
            $_SESSION['_csrf_token'] = bin2hex(random_bytes(32));
            $_SESSION['_csrf_token_time'] = time();
        }

        return $_SESSION['_csrf_token'];
    }

    /**
     * Validate a CSRF token
     */
    public function validateCsrfToken(string $token): bool
    {
        if (!isset($_SESSION['_csrf_token'])) {
            return false;
        }

        // Token expires after 1 hour
        if (time() - ($_SESSION['_csrf_token_time'] ?? 0) > 3600) {
            unset($_SESSION['_csrf_token']);
            unset($_SESSION['_csrf_token_time']);
            return false;
        }

        return hash_equals($_SESSION['_csrf_token'], $token);
    }

    /**
     * Regenerate CSRF token
     */
    public function regenerateCsrfToken(): string
    {
        $_SESSION['_csrf_token'] = bin2hex(random_bytes(32));
        $_SESSION['_csrf_token_time'] = time();
        return $_SESSION['_csrf_token'];
    }

    /**
     * Set a flash message
     */
    public function flash(string $key, mixed $value): void
    {
        $_SESSION['_flash'][$key] = $value;
    }

    /**
     * Get a flash message (and remove it)
     */
    public function getFlash(string $key, mixed $default = null): mixed
    {
        $value = $_SESSION['_flash'][$key] ?? $default;
        unset($_SESSION['_flash'][$key]);
        return $value;
    }

    /**
     * Get all flash messages (and remove them)
     */
    public function getFlashMessages(): array
    {
        $flash = $_SESSION['_flash'] ?? [];
        unset($_SESSION['_flash']);
        return $flash;
    }

    /**
     * Check if flash message exists
     */
    public function hasFlash(string $key): bool
    {
        return isset($_SESSION['_flash'][$key]);
    }

    /**
     * Keep flash messages for another request
     */
    public function reflash(): void
    {
        // Flash messages are already in session, just don't clear them
    }

    /**
     * Get the current user data
     */
    public function user(): ?array
    {
        return $this->get('user');
    }

    /**
     * Check if user is logged in
     */
    public function isLoggedIn(): bool
    {
        return $this->has('user') && $this->get('user') !== null;
    }

    /**
     * Check if user is admin
     */
    public function isAdmin(): bool
    {
        $user = $this->user();
        return $user && (($user['is_admin'] ?? false) || ($user['role'] ?? '') === 'admin');
    }

    /**
     * Get the user ID
     */
    public function userId(): ?int
    {
        $user = $this->user();
        return $user ? (int)$user['id'] : null;
    }

    /**
     * Set intended URL for redirect after login
     */
    public function setIntendedUrl(string $url): void
    {
        $this->set('_intended_url', $url);
    }

    /**
     * Get and clear intended URL
     */
    public function getIntendedUrl(string $default = '/'): string
    {
        $url = $this->get('_intended_url', $default);
        $this->remove('_intended_url');
        return $url;
    }

    /**
     * Prevent cloning
     */
    private function __clone(): void
    {
    }

    /**
     * Prevent unserializing
     */
    public function __wakeup(): void
    {
        throw new \Exception("Cannot unserialize singleton");
    }
}
