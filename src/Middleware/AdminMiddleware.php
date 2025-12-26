<?php

declare(strict_types=1);

namespace App\Middleware;

use App\Core\Request;
use App\Core\Response;
use App\Core\Session;

/**
 * Admin Middleware
 *
 * Ensures the user has admin privileges.
 */
class AdminMiddleware
{
    public function handle(Request $request): ?Response
    {
        $session = Session::getInstance();

        if (!$session->isAdmin()) {
            if ($request->wantsJson() || $request->isAjax()) {
                return Response::apiError('Admin access required.', 403);
            }

            return Response::forbidden('You do not have permission to access this page.');
        }

        return null;
    }
}
