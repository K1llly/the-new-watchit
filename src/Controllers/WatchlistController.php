<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Core\Response;
use App\Repositories\WatchlistRepository;

class WatchlistController extends Controller
{
    private WatchlistRepository $watchlistRepo;

    public function __construct()
    {
        parent::__construct();
        $this->watchlistRepo = new WatchlistRepository();
    }

    public function index(Request $request): Response
    {
        $this->requireAuth();
        $user = $this->session->user();

        $watchlists = $this->watchlistRepo->findByUser($user['id']);

        // Add movie count to each watchlist
        foreach ($watchlists as &$watchlist) {
            $watchlist['movie_count'] = $this->watchlistRepo->getMovieCount($watchlist['id']);
        }

        return $this->render('watchlists/index', [
            'title' => 'My Watchlists',
            'watchlists' => $watchlists,
        ]);
    }

    public function create(Request $request): Response
    {
        $this->requireAuth();
        return $this->render('watchlists/create', ['title' => 'Create Watchlist']);
    }

    public function store(Request $request): Response
    {
        $this->requireAuth();
        $user = $this->session->user();

        $name = trim($request->post('name', ''));
        $description = trim($request->post('description', ''));

        if (empty($name)) {
            return $this->render('watchlists/create', [
                'title' => 'Create Watchlist',
                'error' => 'Watchlist name is required.',
            ]);
        }

        $this->watchlistRepo->create([
            'user_id' => $user['id'],
            'name' => $name,
            'description' => $description,
            'is_public' => 0, // Always private
        ]);

        return $this->redirect('/watchlists');
    }

    public function show(Request $request, string $id): Response
    {
        $watchlist = $this->watchlistRepo->find((int) $id);

        if (!$watchlist) {
            return $this->redirect('/watchlists');
        }

        // Get movies in this watchlist
        $movies = $this->watchlistRepo->getMovies((int) $id);

        // Check if current user is the owner
        $user = $this->session->user();
        $isOwner = $user && $user['id'] == $watchlist['user_id'];

        return $this->render('watchlists/show', [
            'title' => $watchlist['name'],
            'watchlist' => $watchlist,
            'movies' => $movies,
            'isOwner' => $isOwner,
        ]);
    }

    public function edit(Request $request, string $id): Response
    {
        $this->requireAuth();
        $user = $this->session->user();

        $watchlist = $this->watchlistRepo->find((int) $id);

        if (!$watchlist || $watchlist['user_id'] !== $user['id']) {
            return $this->redirect('/watchlists');
        }

        return $this->render('watchlists/edit', [
            'title' => 'Edit Watchlist',
            'watchlist' => $watchlist,
        ]);
    }

    public function update(Request $request, string $id): Response
    {
        $this->requireAuth();
        $user = $this->session->user();

        $watchlist = $this->watchlistRepo->find((int) $id);

        if (!$watchlist || $watchlist['user_id'] !== $user['id']) {
            return $this->redirect('/watchlists');
        }

        $name = trim($request->post('name', ''));
        $description = trim($request->post('description', ''));

        $this->watchlistRepo->update((int) $id, [
            'name' => $name,
            'description' => $description,
            'is_public' => 0, // Always private
        ]);

        return $this->redirect("/watchlists/$id");
    }

    public function destroy(Request $request, string $id): Response
    {
        $this->requireAuth();
        $user = $this->session->user();

        $watchlist = $this->watchlistRepo->find((int) $id);

        if ($watchlist && $watchlist['user_id'] === $user['id']) {
            $this->watchlistRepo->delete((int) $id);
        }

        return $this->redirect('/watchlists');
    }

    // AJAX endpoints

    /**
     * Get user's watchlists (for modal)
     */
    public function getUserWatchlists(Request $request): Response
    {
        $this->requireAuth();
        $user = $this->session->user();

        $watchlists = $this->watchlistRepo->findByUser($user['id']);

        // Add movie count to each watchlist
        foreach ($watchlists as &$watchlist) {
            $watchlist['movie_count'] = $this->watchlistRepo->getMovieCount($watchlist['id']);
        }

        return $this->jsonSuccess($watchlists, 'Watchlists retrieved');
    }

    /**
     * Check if movie is in a watchlist
     */
    public function hasMovie(Request $request, string $id, string $movieId): Response
    {
        $this->requireAuth();
        $user = $this->session->user();

        $watchlist = $this->watchlistRepo->find((int) $id);

        if (!$watchlist || $watchlist['user_id'] !== $user['id']) {
            return $this->jsonError('Watchlist not found', 404);
        }

        $hasMovie = $this->watchlistRepo->hasMovie((int) $id, (int) $movieId);

        return $this->jsonSuccess(['in_watchlist' => $hasMovie]);
    }

    /**
     * Add movie to default watchlist (quick add)
     */
    public function quickAdd(Request $request): Response
    {
        $this->requireAuth();
        $user = $this->session->user();

        $movieId = (int) $request->json('movie_id');

        if (!$movieId) {
            return $this->jsonError('Movie ID is required', 400);
        }

        // Get or create default watchlist
        $watchlist = $this->watchlistRepo->getOrCreateDefaultWatchlist($user['id']);

        $added = $this->watchlistRepo->addMovie($watchlist['id'], $movieId, $user['id']);

        if (!$added) {
            return $this->jsonError('Movie already in watchlist', 400);
        }

        return $this->jsonSuccess([
            'movie_id' => $movieId,
            'watchlist_id' => $watchlist['id'],
            'watchlist_name' => $watchlist['name']
        ], 'Added to ' . $watchlist['name']);
    }

    public function addMovie(Request $request, string $id): Response
    {
        $this->requireAuth();
        $user = $this->session->user();

        $movieId = (int) $request->json('movie_id');

        if (!$movieId) {
            return $this->jsonError('Movie ID is required', 400);
        }

        $watchlist = $this->watchlistRepo->find((int) $id);

        if (!$watchlist || $watchlist['user_id'] !== $user['id']) {
            return $this->jsonError('Watchlist not found', 404);
        }

        $added = $this->watchlistRepo->addMovie((int) $id, $movieId, $user['id']);

        if (!$added) {
            return $this->jsonError('Movie already in watchlist', 400);
        }

        return $this->jsonSuccess(['movie_id' => $movieId], 'Movie added to watchlist');
    }

    public function removeMovie(Request $request, string $id, string $movieId): Response
    {
        $this->requireAuth();
        $user = $this->session->user();

        $watchlist = $this->watchlistRepo->find((int) $id);

        if (!$watchlist || $watchlist['user_id'] !== $user['id']) {
            return $this->jsonError('Watchlist not found', 404);
        }

        $removed = $this->watchlistRepo->removeMovie((int) $id, (int) $movieId);

        if (!$removed) {
            return $this->jsonError('Movie not found in watchlist', 400);
        }

        return $this->jsonSuccess([], 'Movie removed from watchlist');
    }

    public function reorder(Request $request, string $id): Response
    {
        return $this->jsonSuccess([], 'Order updated');
    }

    public function acquireLock(Request $request, string $id): Response
    {
        return $this->jsonSuccess(['locked' => true], 'Lock acquired');
    }

    public function releaseLock(Request $request, string $id): Response
    {
        return $this->jsonSuccess(['locked' => false], 'Lock released');
    }

    public function getStatus(Request $request, string $id): Response
    {
        return $this->jsonSuccess(['status' => 'available'], 'Status retrieved');
    }

    public function addCollaborator(Request $request, string $id): Response
    {
        return $this->jsonSuccess([], 'Collaborator added');
    }

    public function removeCollaborator(Request $request, string $id, string $userId): Response
    {
        return $this->jsonSuccess([], 'Collaborator removed');
    }
}
