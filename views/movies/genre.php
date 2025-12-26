<div class="container">
    <div class="section-header">
        <h1 class="section-title"><?= e($genre['name']) ?> Movies</h1>
        <p class="text-muted"><?= number_format($totalMovies) ?> movies</p>
    </div>

    <?php if ($genre['description']): ?>
        <p class="text-secondary mb-3"><?= e($genre['description']) ?></p>
    <?php endif; ?>

    <!-- Genre Filter -->
    <div class="d-flex gap-1 mb-4" style="flex-wrap: wrap;">
        <a href="/movies" class="btn btn-ghost btn-sm">All</a>
        <?php foreach ($genres as $g): ?>
            <a href="/movies/genre/<?= e($g['slug']) ?>"
               class="btn <?= $g['id'] == $genre['id'] ? 'btn-primary' : 'btn-ghost' ?> btn-sm">
                <?= e($g['name']) ?>
            </a>
        <?php endforeach; ?>
    </div>

    <!-- Movies Grid -->
    <?php if (empty($movies)): ?>
        <div class="text-center" style="padding: 4rem 0;">
            <p class="text-muted">No movies found in this genre.</p>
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
                    <a href="?page=<?= $currentPage - 1 ?>" class="pagination-item">
                        &laquo; Previous
                    </a>
                <?php endif; ?>

                <?php
                $start = max(1, $currentPage - 2);
                $end = min($totalPages, $currentPage + 2);
                ?>

                <?php for ($i = $start; $i <= $end; $i++): ?>
                    <a href="?page=<?= $i ?>"
                       class="pagination-item <?= $i === $currentPage ? 'active' : '' ?>">
                        <?= $i ?>
                    </a>
                <?php endfor; ?>

                <?php if ($currentPage < $totalPages): ?>
                    <a href="?page=<?= $currentPage + 1 ?>" class="pagination-item">
                        Next &raquo;
                    </a>
                <?php endif; ?>
            </nav>
        <?php endif; ?>
    <?php endif; ?>
</div>
