<div class="container">
    <div class="section-header">
        <div>
            <h1 class="section-title"><?= e($watchlist['name']) ?></h1>
            <div class="d-flex gap-2 mt-2" style="font-size: 0.875rem;">
                <span class="badge"><?= count($movies) ?> movies</span>
            </div>
        </div>
        <div class="d-flex gap-2">
            <a href="/watchlists" class="btn btn-ghost">Back</a>
        </div>
    </div>

    <?php if (empty($movies)): ?>
    <div class="card card-body text-center" style="padding: 3rem;">
        <h3>Your watchlist is empty</h3>
        <p class="text-muted mb-3">Start adding movies you want to watch!</p>
        <a href="/" class="btn btn-primary">Browse Movies</a>
    </div>
    <?php else: ?>
    <div class="d-grid gap-2">
        <?php foreach ($movies as $movie): ?>
        <div class="card card-body">
            <div class="d-flex gap-3" style="justify-content: space-between; align-items: center;">
                <div style="flex: 1;">
                    <h3 style="margin-bottom: 0.25rem;">
                        <a href="/movies/<?= e($movie['slug']) ?>"><?= e($movie['title']) ?></a>
                        <?php if (isset($movie['release_year']) && $movie['release_year']): ?>
                        <span class="text-muted" style="font-weight: normal; font-size: 0.9em;">(<?= $movie['release_year'] ?>)</span>
                        <?php endif; ?>
                    </h3>
                    <div class="d-flex gap-2" style="font-size: 0.875rem; align-items: center;">
                        <?php if (isset($movie['average_rating']) && $movie['average_rating'] > 0): ?>
                        <span>
                            <span class="star full">★</span>
                            <?= number_format($movie['average_rating'], 1) ?>
                        </span>
                        <?php endif; ?>
                        <?php if (isset($movie['added_at'])): ?>
                        <span class="text-muted">• Added <?= timeAgo($movie['added_at']) ?></span>
                        <?php endif; ?>
                    </div>
                </div>
                <?php if ($isOwner ?? false): ?>
                <div>
                    <button class="btn btn-sm btn-ghost" style="color: var(--error);"
                            onclick="removeFromWatchlist(<?= $watchlist['id'] ?>, <?= $movie['id'] ?>)">
                        Remove
                    </button>
                </div>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>

<?php if ($isOwner ?? false): ?>
<script>
async function removeFromWatchlist(watchlistId, movieId) {
    if (!confirm('Remove this movie from your watchlist?')) {
        return;
    }

    try {
        const response = await fetch(`/api/watchlists/${watchlistId}/movies/${movieId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content
            }
        });

        const data = await response.json();

        if (data.success) {
            showNotification('Movie removed from watchlist', 'success');
            location.reload();
        } else {
            showNotification(data.message || 'Failed to remove movie', 'error');
        }
    } catch (error) {
        console.error('Error removing from watchlist:', error);
        showNotification('An error occurred. Please try again.', 'error');
    }
}
</script>
<?php endif; ?>
