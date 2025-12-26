<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Core\Response;

/**
 * Social Controller
 *
 * Handles social features like following and comparing.
 */
class SocialController extends Controller
{
    public function follow(Request $request, string $userId): Response
    {
        $this->requireAuth();
        return $this->jsonSuccess([], 'Now following user');
    }

    public function unfollow(Request $request, string $userId): Response
    {
        $this->requireAuth();
        return $this->jsonSuccess([], 'Unfollowed user');
    }

    public function followers(Request $request, string $username): Response
    {
        return $this->render('social/followers', ['title' => 'Followers']);
    }

    public function following(Request $request, string $username): Response
    {
        return $this->render('social/following', ['title' => 'Following']);
    }

    public function compare(Request $request, string $username): Response
    {
        $this->requireAuth();
        return $this->render('social/compare', ['title' => 'Compare Ratings']);
    }
}
