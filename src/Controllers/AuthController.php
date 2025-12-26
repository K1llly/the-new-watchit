<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Core\Response;
use App\Services\AuthService;

/**
 * Authentication Controller
 *
 * Handles user registration, login, and logout.
 */
class AuthController extends Controller
{
    private AuthService $authService;

    public function __construct()
    {
        parent::__construct();
        $this->authService = new AuthService();
    }

    /**
     * Show login form
     */
    public function loginForm(Request $request): Response
    {
        $this->requireGuest();

        return $this->render('auth/login', [
            'title' => 'Sign In',
        ], 'auth');
    }

    /**
     * Process login
     */
    public function login(Request $request): Response
    {
        $this->requireGuest();
        $this->requireCsrf($request);

        $identifier = $request->post('email', '');
        $password = $request->post('password', '');
        $remember = (bool) $request->post('remember');

        if (empty($identifier) || empty($password)) {
            return $this->redirect('/login', [
                'error' => 'Please enter your email/username and password.',
            ]);
        }

        $result = $this->authService->login($identifier, $password, $remember);

        if (!$result['success']) {
            return $this->redirect('/login', [
                'error' => $result['error'],
            ]);
        }

        // Redirect to intended URL or home
        $intendedUrl = $this->session->getIntendedUrl('/');
        return $this->redirect($intendedUrl, [
            'success' => 'Welcome back!',
        ]);
    }

    /**
     * Show registration form
     */
    public function registerForm(Request $request): Response
    {
        $this->requireGuest();

        return $this->render('auth/register', [
            'title' => 'Create Account',
        ], 'auth');
    }

    /**
     * Process registration
     */
    public function register(Request $request): Response
    {
        $this->requireGuest();
        $this->requireCsrf($request);

        $data = [
            'username' => trim($request->post('username', '')),
            'email' => trim($request->post('email', '')),
            'password' => $request->post('password', ''),
            'password_confirmation' => $request->post('password_confirmation', ''),
            'display_name' => trim($request->post('display_name', '')),
        ];

        $result = $this->authService->register($data);

        if (!$result['success']) {
            $this->session->flash('errors', $result['errors']);
            $this->session->flash('old', $data);
            return $this->redirect('/register');
        }

        return $this->redirect('/', [
            'success' => 'Welcome to WatchIt! Your account has been created.',
        ]);
    }

    /**
     * Process logout
     */
    public function logout(Request $request): Response
    {
        $this->requireAuth();
        $this->requireCsrf($request);

        $this->authService->logout();

        return $this->redirect('/login', [
            'success' => 'You have been signed out.',
        ]);
    }

    /**
     * Show forgot password form
     */
    public function forgotPasswordForm(Request $request): Response
    {
        $this->requireGuest();

        return $this->render('auth/forgot-password', [
            'title' => 'Reset Password',
        ], 'auth');
    }

    /**
     * Process forgot password request
     */
    public function forgotPassword(Request $request): Response
    {
        $this->requireGuest();
        $this->requireCsrf($request);

        // For now, just show a message (email functionality would be added in production)
        return $this->redirect('/login', [
            'info' => 'If an account exists with that email, you will receive password reset instructions.',
        ]);
    }
}
