<?php if ($heroMovie): ?>
<!-- Hero Section -->
<section class="hero">
    <div class="hero-backdrop-gradient"></div>
    <div class="container">
        <div class="hero-content">
            <h1 class="hero-title"><?= e($heroMovie['title']) ?></h1>
            <div class="hero-meta">
                <span class="hero-rating">
                    <span style="color: var(--star-gold);">&#9733;</span>
                    <?= number_format((float)($heroMovie['average_rating'] ?? 0), 1) ?>
                </span>
                <span><?= $heroMovie['release_year'] ?? '' ?></span>
                <?php if (!empty($heroMovie['duration_minutes'])): ?>
                    <span><?= formatRuntime((int)$heroMovie['duration_minutes']) ?></span>
                <?php endif; ?>
                <span><?= e($heroMovie['genres'] ?? '') ?></span>
            </div>
            <p class="hero-description">
                <?= e(truncate($heroMovie['description'] ?? '', 200)) ?>
            </p>
            <div class="hero-actions">
                <a href="/movies/<?= e($heroMovie['slug']) ?>" class="btn btn-primary btn-lg">
                    View Details
                </a>
                <?php if ($currentUser): ?>
                    <button class="btn btn-secondary btn-lg" onclick="addToWatchlist(<?= $heroMovie['id'] ?>)">
                        + Add to Watchlist
                    </button>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<div class="container">
    <!-- Trending This Week -->
    <?php if (!empty($trendingMovies)): ?>
    <section class="section">
        <div class="section-header">
            <h2 class="section-title">Trending This Week</h2>
            <a href="/movies?sort=trending" class="section-link">
                See all &rarr;
            </a>
        </div>
        <div class="movie-row">
            <?php foreach ($trendingMovies as $movie): ?>
                <?php include dirname(__DIR__) . '/partials/movie-card.php'; ?>
            <?php endforeach; ?>
        </div>
    </section>
    <?php endif; ?>

    <!-- Top Rated -->
    <?php if (!empty($topRatedMovies)): ?>
    <section class="section">
        <div class="section-header">
            <h2 class="section-title">Top Rated</h2>
            <a href="/movies?sort=rating" class="section-link">
                See all &rarr;
            </a>
        </div>
        <div class="movie-row">
            <?php foreach ($topRatedMovies as $movie): ?>
                <?php include dirname(__DIR__) . '/partials/movie-card.php'; ?>
            <?php endforeach; ?>
        </div>
    </section>
    <?php endif; ?>

    <!-- Genre Sections -->
    <?php foreach ($genreMovies as $slug => $data): ?>
        <?php if (!empty($data['movies'])): ?>
        <section class="section">
            <div class="section-header">
                <h2 class="section-title"><?= e($data['genre']['name']) ?> Movies</h2>
                <a href="/movies/genre/<?= e($slug) ?>" class="section-link">
                    See all &rarr;
                </a>
            </div>
            <div class="movie-row">
                <?php foreach ($data['movies'] as $movie): ?>
                    <?php include dirname(__DIR__) . '/partials/movie-card.php'; ?>
                <?php endforeach; ?>
            </div>
        </section>
        <?php endif; ?>
    <?php endforeach; ?>

    <!-- Browse by Genre -->
    <section class="section">
        <div class="section-header">
            <h2 class="section-title">Browse by Genre</h2>
        </div>
        <div class="d-flex gap-2" style="flex-wrap: wrap;">
            <?php foreach ($genres as $genre): ?>
                <a href="/movies/genre/<?= e($genre['slug']) ?>" class="btn btn-secondary">
                    <?= e($genre['name']) ?>
                    <span class="badge"><?= $genre['movie_count'] ?></span>
                </a>
            <?php endforeach; ?>
        </div>
    </section>
</div>
