<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Core\Response;
use App\Repositories\UserRepository;
use App\Repositories\MovieRepository;
use App\Repositories\WatchlistRepository;

/**
 * Profile Controller
 *
 * Handles user profile display and editing.
 */
class ProfileController extends Controller
{
    private UserRepository $userRepo;
    private MovieRepository $movieRepo;
    private WatchlistRepository $watchlistRepo;

    public function __construct()
    {
        parent::__construct();
        $this->userRepo = new UserRepository();
        $this->movieRepo = new MovieRepository();
        $this->watchlistRepo = new WatchlistRepository();
    }

    public function myProfile(Request $request): Response
    {
        $this->requireAuth();
        return $this->redirect('/users/' . $this->currentUser['username']);
    }

    public function show(Request $request, string $username): Response
    {
        $profileUser = $this->userRepo->findByUsername($username);

        if (!$profileUser) {
            return Response::notFound('User not found');
        }

        // Get recent ratings
        $recentRatings = $this->movieRepo->getUserRecentRatings($profileUser['id'], 10);

        // Get watchlist (one per user) and count movies in it
        $watchlists = $this->watchlistRepo->findByUser($profileUser['id']);
        $watchlistMovieCount = 0;
        if (!empty($watchlists)) {
            $watchlistMovieCount = $this->watchlistRepo->getMovieCount($watchlists[0]['id']);
        }

        // Check if current user is viewing own profile or following
        $isOwnProfile = $this->currentUser && $this->currentUser['id'] === $profileUser['id'];
        $isFollowing = false;

        if ($this->currentUser && !$isOwnProfile) {
            // Check if following (we'll need to add this to a repository later)
            $db = \App\Core\Database::getInstance();
            $isFollowing = (bool) $db->queryValue(
                "SELECT 1 FROM follows WHERE follower_id = :follower AND following_id = :following",
                ['follower' => $this->currentUser['id'], 'following' => $profileUser['id']]
            );
        }

        return $this->render('profile/show', [
            'title' => $profileUser['display_name'] ?? $profileUser['username'],
            'profileUser' => $profileUser,
            'recentRatings' => $recentRatings,
            'watchlistMovieCount' => $watchlistMovieCount,
            'isOwnProfile' => $isOwnProfile,
            'isFollowing' => $isFollowing,
        ]);
    }

    public function edit(Request $request): Response
    {
        $this->requireAuth();
        return $this->render('profile/edit', ['title' => 'Edit Profile']);
    }

    public function update(Request $request): Response
    {
        $this->requireAuth();
        return $this->redirect('/profile', ['success' => 'Profile updated']);
    }

    public function watched(Request $request): Response
    {
        $this->requireAuth();
        return $this->render('profile/watched', ['title' => 'Watch History']);
    }

    public function ratings(Request $request): Response
    {
        $this->requireAuth();

        // Get all user's ratings with movie details
        $ratings = $this->movieRepo->getUserRecentRatings($this->currentUser['id'], 1000);

        return $this->render('profile/ratings', [
            'title' => 'My Ratings',
            'ratings' => $ratings
        ]);
    }
}
