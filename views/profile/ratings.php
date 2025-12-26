<div class="container">
    <div class="d-flex gap-3 mb-4" style="justify-content: space-between; align-items: center;">
        <h1 class="section-title" style="margin: 0;">My Ratings</h1>
        <?php if (!empty($ratings)): ?>
            <span class="text-muted"><?= count($ratings) ?> movie<?= count($ratings) !== 1 ? 's' : '' ?> rated</span>
        <?php endif; ?>
    </div>

    <?php if (empty($ratings)): ?>
        <div class="card card-body text-center" style="padding: 3rem;">
            <p class="text-muted mb-3">You haven't rated any movies yet.</p>
            <p>Start rating movies to track what you've watched and help us recommend similar films!</p>
            <a href="/" class="btn btn-primary mt-3">Browse Movies</a>
        </div>
    <?php else: ?>
        <div class="movie-grid">
            <?php foreach ($ratings as $movie): ?>
                <div class="movie-card">
                    <a href="/movies/<?= e($movie['slug']) ?>" class="movie-poster-link">
                        <?php if (!empty($movie['poster_path'])): ?>
                            <img
                                src="https://image.tmdb.org/t/p/w500<?= e($movie['poster_path']) ?>"
                                alt="<?= e($movie['title']) ?>"
                                class="movie-poster"
                                loading="lazy"
                            >
                        <?php else: ?>
                            <div class="movie-poster-placeholder">
                                <span>🎬</span>
                            </div>
                        <?php endif; ?>

                        <!-- User's Rating Badge -->
                        <div style="position: absolute; top: 0.5rem; right: 0.5rem; background: rgba(0, 0, 0, 0.9); padding: 0.375rem 0.625rem; border-radius: var(--radius-sm); font-weight: 700; color: var(--star-gold);">
                            ★ <?= $movie['rating'] ?>
                        </div>
                    </a>

                    <div class="movie-info">
                        <h3 class="movie-title">
                            <a href="/movies/<?= e($movie['slug']) ?>"><?= e($movie['title']) ?></a>
                        </h3>

                        <div class="movie-meta">
                            <?php if ($movie['release_year']): ?>
                                <span><?= $movie['release_year'] ?></span>
                            <?php endif; ?>
                            <?php if (!empty($movie['genres'])): ?>
                                <span><?= e($movie['genres']) ?></span>
                            <?php endif; ?>
                        </div>

                        <!-- User's Review -->
                        <?php if (!empty($movie['review'])): ?>
                            <div style="margin-top: 0.75rem; padding: 0.75rem; background: var(--bg-secondary); border-radius: var(--radius-sm); border-left: 3px solid var(--primary-color);">
                                <p style="font-size: 0.875rem; line-height: 1.5; margin: 0; color: var(--text-secondary);">
                                    "<?= e($movie['review']) ?>"
                                </p>
                            </div>
                        <?php endif; ?>

                        <!-- Rated Date -->
                        <div style="margin-top: 0.75rem; font-size: 0.75rem; color: var(--text-secondary);">
                            Rated <?= timeAgo($movie['rated_at']) ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
