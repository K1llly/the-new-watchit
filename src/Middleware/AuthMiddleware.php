<?php

declare(strict_types=1);

namespace App\Middleware;

use App\Core\Request;
use App\Core\Response;
use App\Core\Session;

/**
 * Authentication Middleware
 *
 * Ensures the user is logged in before accessing protected routes.
 */
class AuthMiddleware
{
    public function handle(Request $request): ?Response
    {
        $session = Session::getInstance();

        if (!$session->isLoggedIn()) {
            // Store intended URL for redirect after login
            $session->setIntendedUrl($request->getUri());
            $session->flash('error', 'Please log in to access this page.');

            // Return JSON error for AJAX requests
            if ($request->wantsJson() || $request->isAjax()) {
                return Response::apiError('Authentication required.', 401);
            }

            return Response::redirect('/login');
        }

        return null; // Continue to next middleware/controller
    }
}
