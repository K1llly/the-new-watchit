<div class="container">
    <div class="section-header">
        <h1 class="section-title">My Watchlist</h1>
    </div>

    <?php if (!empty($error ?? '')): ?>
    <div class="alert alert-error"><?= e($error) ?></div>
    <?php endif; ?>

    <?php if (empty($watchlists) || (isset($watchlists[0]) && $watchlists[0]['movie_count'] == 0)): ?>
    <div class="card card-body text-center" style="padding: 3rem;">
        <p class="text-muted mb-3">Your watchlist is empty.</p>
        <p>Browse movies and click "Add to Watchlist" to start building your collection!</p>
        <a href="/" class="btn btn-primary mt-3">Browse Movies</a>
    </div>
    <?php elseif (isset($watchlists[0])): ?>
    <?php $watchlist = $watchlists[0]; // Single watchlist per user ?>
    <div class="card card-body">
        <div class="d-flex gap-3" style="justify-content: space-between; align-items: center;">
            <div style="flex: 1;">
                <h3 style="margin-bottom: 0.25rem;">
                    <a href="/watchlists/<?= $watchlist['id'] ?>"><?= e($watchlist['name']) ?></a>
                </h3>
                <div class="d-flex gap-2" style="font-size: 0.875rem;">
                    <span class="badge"><?= $watchlist['movie_count'] ?> movies</span>
                    <span class="text-muted">Created <?= timeAgo($watchlist['created_at']) ?></span>
                </div>
            </div>
            <div>
                <a href="/watchlists/<?= $watchlist['id'] ?>" class="btn btn-primary">View Movies</a>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>
