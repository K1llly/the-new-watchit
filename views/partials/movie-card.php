<article class="movie-card movie-card-compact" style="position: relative;">
    <?php if (($currentUser ?? false) && isset($movie['user_rating'])): ?>
    <div style="position: absolute; top: 8px; right: 8px; background: #10b981; color: white; padding: 4px 8px; border-radius: 4px; font-size: 0.75rem; font-weight: 600; z-index: 10; box-shadow: 0 2px 4px rgba(0,0,0,0.2);">
        ✓ Rated <?= $movie['user_rating'] ?>★
    </div>
    <?php endif; ?>
    <a href="/movies/<?= e($movie['slug']) ?>">
        <div class="movie-card-body">
            <h3 class="movie-card-title" title="<?= e($movie['title']) ?>">
                <?= e($movie['title']) ?>
            </h3>
            <div class="movie-card-meta">
                <span class="movie-card-rating">
                    <span>&#9733;</span>
                    <?= number_format((float)($movie['average_rating'] ?? 0), 1) ?>
                </span>
                <span class="movie-card-year"><?= $movie['release_year'] ?? '' ?></span>
            </div>
            <?php if ($currentUser ?? false): ?>
            <div class="movie-card-actions">
                <button
                    class="btn btn-sm btn-primary"
                    onclick="event.preventDefault(); rateMovie(<?= $movie['id'] ?>)"
                    title="Rate this movie"
                >
                    &#9733; Rate
                </button>
                <button
                    class="btn btn-sm btn-secondary"
                    onclick="event.preventDefault(); addToWatchlist(<?= $movie['id'] ?>)"
                    title="Add to watchlist"
                >
                    + List
                </button>
            </div>
            <?php endif; ?>
        </div>
    </a>
</article>
