<?php

declare(strict_types=1);

namespace App\Middleware;

use App\Core\Request;
use App\Core\Response;
use App\Core\Session;

/**
 * CSRF Protection Middleware
 *
 * Validates CSRF tokens on state-changing requests.
 */
class CsrfMiddleware
{
    /**
     * HTTP methods that require CSRF validation
     */
    private const PROTECTED_METHODS = ['POST', 'PUT', 'PATCH', 'DELETE'];

    public function handle(Request $request): ?Response
    {
        // Only validate on protected methods
        if (!in_array($request->getMethod(), self::PROTECTED_METHODS)) {
            return null;
        }

        $session = Session::getInstance();

        // Get token from request (POST data or header)
        $token = $request->post('_token')
            ?? $request->header('X-CSRF-TOKEN')
            ?? '';

        if (!$session->validateCsrfToken($token)) {
            if ($request->wantsJson() || $request->isAjax()) {
                return Response::apiError('Invalid security token. Please refresh the page.', 403);
            }

            $session->flash('error', 'Your session has expired. Please try again.');
            return Response::redirect($request->referer() ?? '/');
        }

        return null;
    }
}
