<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Request;
use App\Core\Response;
use App\Repositories\UserRepository;

/**
 * Admin User Management Controller
 */
class UserManagementController extends Controller
{
    private UserRepository $userRepo;

    public function __construct()
    {
        parent::__construct();
        $this->userRepo = new UserRepository();
    }

    public function index(Request $request): Response
    {
        $this->requireAdmin();

        $db = \App\Core\Database::getInstance();

        // Get all users with their stats
        $users = $db->query("
            SELECT
                u.id,
                u.username,
                u.email,
                u.role as is_admin,
                u.created_at,
                COUNT(DISTINCT r.id) as rating_count,
                COUNT(DISTINCT CASE WHEN r.review IS NOT NULL THEN r.id END) as review_count,
                MAX(r.created_at) as last_activity
            FROM users u
            LEFT JOIN ratings r ON u.id = r.user_id
            GROUP BY u.id
            ORDER BY u.created_at DESC
        ");

        return $this->render('admin/users/index', [
            'title' => 'Manage Users',
            'users' => $users
        ], 'admin');
    }

    public function show(Request $request, string $id): Response
    {
        $this->requireAdmin();
        return $this->render('admin/users/show', ['title' => 'User Details'], 'admin');
    }

    /**
     * Show create user form
     */
    public function create(Request $request): Response
    {
        $this->requireAdmin();
        return $this->render('admin/users/create', ['title' => 'Create User'], 'admin');
    }

    /**
     * Store new user
     */
    public function store(Request $request): Response
    {
        $this->requireAdmin();

        $data = $request->all();

        // Validate required fields
        $errors = [];

        if (empty($data['username']) || strlen($data['username']) < 3) {
            $errors[] = 'Username must be at least 3 characters';
        }

        if (empty($data['email']) || !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Valid email is required';
        }

        if (empty($data['password']) || strlen($data['password']) < 8) {
            $errors[] = 'Password must be at least 8 characters';
        }

        if (!in_array($data['role'] ?? '', ['user', 'admin'])) {
            $errors[] = 'Invalid role selected';
        }

        // Check if username exists
        if ($this->userRepo->findByUsername($data['username'])) {
            $errors[] = 'Username already exists';
        }

        // Check if email exists
        if ($this->userRepo->findByEmail($data['email'])) {
            $errors[] = 'Email already exists';
        }

        if (!empty($errors)) {
            return $this->back(['errors' => $errors]);
        }

        // Create user
        $db = \App\Core\Database::getInstance();
        $db->execute(
            "INSERT INTO users (username, email, password_hash, role, is_active, created_at)
             VALUES (:username, :email, :password_hash, :role, 1, NOW())",
            [
                'username' => $data['username'],
                'email' => $data['email'],
                'password_hash' => password_hash($data['password'], PASSWORD_DEFAULT),
                'role' => $data['role'],
            ]
        );

        return $this->redirect('/admin/users', ['success' => 'User created successfully']);
    }

    public function toggleActive(Request $request, string $id): Response
    {
        $this->requireAdmin();

        $db = \App\Core\Database::getInstance();

        // Get current status
        $user = $db->queryOne("SELECT id, username, is_active FROM users WHERE id = ?", [$id]);

        if (!$user) {
            return $this->jsonError('User not found', 404);
        }

        // Toggle status
        $newStatus = $user['is_active'] ? 0 : 1;
        $db->execute("UPDATE users SET is_active = ? WHERE id = ?", [$newStatus, $id]);

        return $this->jsonSuccess([
            'is_active' => $newStatus
        ], $newStatus ? 'User activated' : 'User deactivated');
    }

    public function makeAdmin(Request $request, string $id): Response
    {
        $this->requireAdmin();

        $db = \App\Core\Database::getInstance();

        // Get current role
        $user = $db->queryOne("SELECT id, username, role FROM users WHERE id = ?", [$id]);

        if (!$user) {
            return $this->jsonError('User not found', 404);
        }

        // Don't allow removing admin from current user
        $currentUser = $this->session->get('user');
        if ($user['id'] == $currentUser['id'] && $user['role'] === 'admin') {
            return $this->jsonError('Cannot remove admin status from yourself', 403);
        }

        // Toggle admin status
        $newRole = $user['role'] === 'admin' ? 'user' : 'admin';
        $db->execute("UPDATE users SET role = ? WHERE id = ?", [$newRole, $id]);

        return $this->jsonSuccess([
            'is_admin' => $newRole === 'admin'
        ], $newRole === 'admin' ? 'User promoted to admin' : 'Admin status removed');
    }

    /**
     * Delete a user
     */
    public function destroy(Request $request, string $id): Response
    {
        $this->requireAdmin();

        $db = \App\Core\Database::getInstance();

        // Get user details
        $user = $db->queryOne("SELECT id, username, role FROM users WHERE id = ?", [$id]);

        if (!$user) {
            return $this->jsonError('User not found', 404);
        }

        // Prevent deleting yourself
        $currentUser = $this->session->get('user');
        if ($user['id'] == $currentUser['id']) {
            return $this->jsonError('Cannot delete yourself', 403);
        }

        // Prevent deleting the only admin
        if ($user['role'] === 'admin') {
            $adminCount = (int) $db->queryValue("SELECT COUNT(*) FROM users WHERE role = 'admin'");
            if ($adminCount <= 1) {
                return $this->jsonError('Cannot delete the only admin user', 403);
            }
        }

        // Delete user (CASCADE will handle related data)
        $db->execute("DELETE FROM users WHERE id = ?", [$id]);

        return $this->jsonSuccess([], "User '{$user['username']}' deleted successfully");
    }
}
