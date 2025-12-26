<div class="container">
    <div class="section-header">
        <h1 class="section-title">Browse Movies</h1>
        <p class="text-muted"><?= number_format($totalMovies) ?> movies available</p>
    </div>

    <!-- Sort Options -->
    <div class="d-flex gap-2 mb-3">
        <a href="/movies?sort=popular" class="btn <?= $currentSort === 'popular' ? 'btn-primary' : 'btn-secondary' ?>">
            Popular
        </a>
        <a href="/movies?sort=rating" class="btn <?= $currentSort === 'rating' ? 'btn-primary' : 'btn-secondary' ?>">
            Top Rated
        </a>
        <a href="/movies?sort=trending" class="btn <?= $currentSort === 'trending' ? 'btn-primary' : 'btn-secondary' ?>">
            Trending
        </a>
        <a href="/movies?sort=year" class="btn <?= $currentSort === 'year' ? 'btn-primary' : 'btn-secondary' ?>">
            Newest
        </a>
        <a href="/movies?sort=title" class="btn <?= $currentSort === 'title' ? 'btn-primary' : 'btn-secondary' ?>">
            A-Z
        </a>
    </div>

    <!-- Genre Filter -->
    <div class="d-flex gap-1 mb-4" style="flex-wrap: wrap;">
        <?php foreach (array_slice($genres, 0, 10) as $genre): ?>
            <a href="/movies/genre/<?= e($genre['slug']) ?>" class="btn btn-ghost btn-sm">
                <?= e($genre['name']) ?>
            </a>
        <?php endforeach; ?>
    </div>

    <!-- Movies Grid -->
    <?php if (empty($movies)): ?>
        <div class="text-center" style="padding: 4rem 0;">
            <p class="text-muted">No movies found.</p>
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
                    <a href="?sort=<?= e($currentSort) ?>&page=<?= $currentPage - 1 ?>" class="pagination-item">
                        &laquo; Previous
                    </a>
                <?php endif; ?>

                <?php
                $start = max(1, $currentPage - 2);
                $end = min($totalPages, $currentPage + 2);
                ?>

                <?php for ($i = $start; $i <= $end; $i++): ?>
                    <a href="?sort=<?= e($currentSort) ?>&page=<?= $i ?>"
                       class="pagination-item <?= $i === $currentPage ? 'active' : '' ?>">
                        <?= $i ?>
                    </a>
                <?php endfor; ?>

                <?php if ($currentPage < $totalPages): ?>
                    <a href="?sort=<?= e($currentSort) ?>&page=<?= $currentPage + 1 ?>" class="pagination-item">
                        Next &raquo;
                    </a>
                <?php endif; ?>
            </nav>
        <?php endif; ?>
    <?php endif; ?>
</div>
