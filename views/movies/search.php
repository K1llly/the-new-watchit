<div class="container">
    <div class="section-header">
        <h1 class="section-title">Search Results</h1>
        <p class="text-muted">
            <?= number_format($totalMovies) ?> results for "<?= e($query) ?>"
        </p>
    </div>

    <!-- Search Box -->
    <form action="/movies/search" method="GET" class="mb-4">
        <div class="d-flex gap-2">
            <input
                type="text"
                name="q"
                class="form-input"
                placeholder="Search movies, directors, actors..."
                value="<?= e($query) ?>"
                style="max-width: 400px;"
            >
            <button type="submit" class="btn btn-primary">Search</button>
        </div>
    </form>

    <!-- Movies Grid -->
    <?php if (empty($movies)): ?>
        <div class="text-center" style="padding: 4rem 0;">
            <p class="text-muted mb-2">No movies found matching "<?= e($query) ?>"</p>
            <p class="text-muted">Try different keywords or browse by genre below.</p>
            <div class="d-flex gap-1 mt-3" style="flex-wrap: wrap; justify-content: center;">
                <?php foreach (array_slice($genres, 0, 8) as $genre): ?>
                    <a href="/movies/genre/<?= e($genre['slug']) ?>" class="btn btn-secondary btn-sm">
                        <?= e($genre['name']) ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    <?php else: ?>
        <div class="movies-grid">
            <?php foreach ($movies as $movie): ?>
                <?php include dirname(__DIR__) . '/partials/movie-card.php'; ?>
            <?php endforeach; ?>
        </div>

        <!-- Pagination -->
        <?php if ($totalPages > 1): ?>
            <nav class="pagination">
                <?php if ($currentPage > 1): ?>
                    <a href="?q=<?= urlencode($query) ?>&page=<?= $currentPage - 1 ?>" class="pagination-item">
                        &laquo; Previous
                    </a>
                <?php endif; ?>

                <?php
                $start = max(1, $currentPage - 2);
                $end = min($totalPages, $currentPage + 2);
                ?>

                <?php for ($i = $start; $i <= $end; $i++): ?>
                    <a href="?q=<?= urlencode($query) ?>&page=<?= $i ?>"
                       class="pagination-item <?= $i === $currentPage ? 'active' : '' ?>">
                        <?= $i ?>
                    </a>
                <?php endfor; ?>

                <?php if ($currentPage < $totalPages): ?>
                    <a href="?q=<?= urlencode($query) ?>&page=<?= $currentPage + 1 ?>" class="pagination-item">
                        Next &raquo;
                    </a>
                <?php endif; ?>
            </nav>
        <?php endif; ?>
    <?php endif; ?>
</div>
