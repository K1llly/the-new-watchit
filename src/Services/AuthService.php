<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\Session;
use App\Repositories\UserRepository;

/**
 * Authentication Service
 *
 * Handles user registration, login, logout, and password management.
 */
class AuthService
{
    private UserRepository $userRepo;
    private Session $session;

    public function __construct()
    {
        $this->userRepo = new UserRepository();
        $this->session = Session::getInstance();
    }

    /**
     * Register a new user
     */
    public function register(array $data): array
    {
        // Validate registration data
        $errors = $this->validateRegistration($data);
        if (!empty($errors)) {
            return ['success' => false, 'errors' => $errors];
        }

        // Check if email already exists
        if ($this->userRepo->emailExists($data['email'])) {
            return ['success' => false, 'errors' => ['email' => 'This email is already registered.']];
        }

        // Check if username already exists
        if ($this->userRepo->usernameExists($data['username'])) {
            return ['success' => false, 'errors' => ['username' => 'This username is already taken.']];
        }

        // Create user with hashed password
        $userId = $this->userRepo->create([
            'username' => $data['username'],
            'email' => $data['email'],
            'password_hash' => password_hash($data['password'], PASSWORD_BCRYPT, ['cost' => 12]),
        ]);

        // Get the created user
        $user = $this->userRepo->find($userId);

        // Log the user in
        $this->createSession($user);

        return ['success' => true, 'user' => $user];
    }

    /**
     * Log in a user
     */
    public function login(string $identifier, string $password, bool $remember = false): array
    {
        // Find user by email or username
        $user = $this->userRepo->findByEmailWithPassword($identifier);
        if (!$user) {
            $user = $this->userRepo->findByUsernameWithPassword($identifier);
        }

        if (!$user) {
            return ['success' => false, 'error' => 'Invalid email/username or password.'];
        }

        // Verify password
        if (!password_verify($password, $user['password_hash'])) {
            return ['success' => false, 'error' => 'Invalid email/username or password.'];
        }

        // Check if account is active
        if (!$user['is_active']) {
            return ['success' => false, 'error' => 'Your account has been deactivated.'];
        }

        // Check if password needs rehashing
        if (password_needs_rehash($user['password_hash'], PASSWORD_BCRYPT, ['cost' => 12])) {
            $this->userRepo->update($user['id'], [
                'password_hash' => password_hash($password, PASSWORD_BCRYPT, ['cost' => 12])
            ]);
        }

        // Create session
        $this->createSession($user);

        // Handle remember me
        if ($remember) {
            $this->setRememberToken($user['id']);
        }

        return ['success' => true, 'user' => $user];
    }

    /**
     * Log out the current user
     */
    public function logout(): void
    {
        $user = $this->session->user();

        if ($user) {
            // Clear remember token
            $this->userRepo->update($user['id'], ['remember_token' => null]);
        }

        // Destroy session
        $this->session->destroy();

        // Clear remember cookie
        if (isset($_COOKIE['remember_token'])) {
            setcookie('remember_token', '', time() - 3600, '/', '', false, true);
        }
    }

    /**
     * Attempt to authenticate with remember token
     */
    public function attemptRememberLogin(): bool
    {
        if (!isset($_COOKIE['remember_token'])) {
            return false;
        }

        $user = $this->userRepo->findByRememberToken($_COOKIE['remember_token']);

        if (!$user || !$user['is_active']) {
            // Clear invalid cookie
            setcookie('remember_token', '', time() - 3600, '/', '', false, true);
            return false;
        }

        // Create session
        $this->createSession($user);

        // Rotate remember token
        $this->setRememberToken($user['id']);

        return true;
    }

    /**
     * Change user password
     */
    public function changePassword(int $userId, string $currentPassword, string $newPassword): array
    {
        $user = $this->userRepo->findWithPassword($userId);

        if (!$user) {
            return ['success' => false, 'error' => 'User not found.'];
        }

        // Verify current password
        if (!password_verify($currentPassword, $user['password_hash'])) {
            return ['success' => false, 'error' => 'Current password is incorrect.'];
        }

        // Validate new password
        $errors = $this->validatePassword($newPassword);
        if (!empty($errors)) {
            return ['success' => false, 'errors' => ['password' => $errors[0]]];
        }

        // Update password
        $this->userRepo->update($userId, [
            'password_hash' => password_hash($newPassword, PASSWORD_BCRYPT, ['cost' => 12])
        ]);

        return ['success' => true];
    }

    /**
     * Update user profile
     */
    public function updateProfile(int $userId, array $data): array
    {
        $user = $this->userRepo->find($userId);

        if (!$user) {
            return ['success' => false, 'error' => 'User not found.'];
        }

        $updateData = [];
        $errors = [];

        // Validate and prepare bio
        if (isset($data['bio'])) {
            $bio = trim($data['bio']);
            if (strlen($bio) > 500) {
                $errors['bio'] = 'Bio must not exceed 500 characters.';
            } else {
                $updateData['bio'] = $bio;
            }
        }

        // Validate email change
        if (isset($data['email']) && $data['email'] !== $user['email']) {
            if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
                $errors['email'] = 'Please enter a valid email address.';
            } elseif ($this->userRepo->emailExists($data['email'], $userId)) {
                $errors['email'] = 'This email is already in use.';
            } else {
                $updateData['email'] = $data['email'];
            }
        }

        if (!empty($errors)) {
            return ['success' => false, 'errors' => $errors];
        }

        if (!empty($updateData)) {
            $this->userRepo->update($userId, $updateData);

            // Update session data
            $updatedUser = $this->userRepo->find($userId);
            $this->createSession($updatedUser);
        }

        return ['success' => true];
    }

    /**
     * Create user session
     */
    private function createSession(array $user): void
    {
        // Note: session_regenerate_id() should be called for security,
        // but PHP's built-in server doesn't properly send the new cookie
        // on redirect responses. This works correctly with Apache/nginx.
        // For development, we skip regeneration to avoid session loss.
        if (php_sapi_name() !== 'cli-server') {
            $this->session->regenerate();
        }
        $this->session->set('user', [
            'id' => $user['id'],
            'username' => $user['username'],
            'email' => $user['email'],
            'avatar' => $user['avatar_path'] ?? null,
            'role' => $user['role'] ?? 'user',
            'is_admin' => ($user['role'] ?? 'user') === 'admin',
        ]);
    }

    /**
     * Set remember me token
     */
    private function setRememberToken(int $userId): void
    {
        $token = bin2hex(random_bytes(32));
        $hashedToken = hash('sha256', $token);

        $this->userRepo->update($userId, ['remember_token' => $hashedToken]);

        // Set cookie for 30 days
        setcookie(
            'remember_token',
            $token,
            time() + (86400 * 30),
            '/',
            '',
            false, // Set to true in production with HTTPS
            true   // HTTP only
        );
    }

    /**
     * Validate registration data
     */
    private function validateRegistration(array $data): array
    {
        $errors = [];

        // Username validation
        if (empty($data['username'])) {
            $errors['username'] = 'Username is required.';
        } elseif (strlen($data['username']) < 3 || strlen($data['username']) > 50) {
            $errors['username'] = 'Username must be between 3 and 50 characters.';
        } elseif (!preg_match('/^[a-zA-Z0-9_]+$/', $data['username'])) {
            $errors['username'] = 'Username can only contain letters, numbers, and underscores.';
        }

        // Email validation
        if (empty($data['email'])) {
            $errors['email'] = 'Email is required.';
        } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Please enter a valid email address.';
        }

        // Password validation
        $passwordErrors = $this->validatePassword($data['password'] ?? '');
        if (!empty($passwordErrors)) {
            $errors['password'] = $passwordErrors[0];
        }

        // Password confirmation
        if (($data['password'] ?? '') !== ($data['password_confirmation'] ?? '')) {
            $errors['password_confirmation'] = 'Passwords do not match.';
        }

        return $errors;
    }

    /**
     * Validate password strength
     */
    private function validatePassword(string $password): array
    {
        $errors = [];

        if (strlen($password) < 8) {
            $errors[] = 'Password must be at least 8 characters.';
        }
        if (!preg_match('/[A-Z]/', $password)) {
            $errors[] = 'Password must contain at least one uppercase letter.';
        }
        if (!preg_match('/[a-z]/', $password)) {
            $errors[] = 'Password must contain at least one lowercase letter.';
        }
        if (!preg_match('/[0-9]/', $password)) {
            $errors[] = 'Password must contain at least one number.';
        }

        return $errors;
    }
}
