<div class="container">
    <div class="section-header">
        <h1 class="section-title">Recommendations For You</h1>
    </div>

    <?php if (isset($ratingStats)): ?>
    <div class="card card-body mb-3" style="background: linear-gradient(135deg, var(--primary-color) 0%, #6366f1 100%); color: white;">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 1.5rem; text-align: center;">
            <div>
                <div style="font-size: 2rem; font-weight: bold;"><?= number_format($ratingStats['rated']) ?></div>
                <div style="opacity: 0.9;">Movies Rated</div>
            </div>
            <div>
                <div style="font-size: 2rem; font-weight: bold;"><?= number_format($ratingStats['unrated']) ?></div>
                <div style="opacity: 0.9;">Unrated Movies</div>
            </div>
            <div>
                <div style="font-size: 2rem; font-weight: bold;"><?= number_format(($ratingStats['rated'] / max($ratingStats['total'], 1)) * 100, 1) ?>%</div>
                <div style="opacity: 0.9;">Completion</div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <div class="alert alert-info">
        <p><strong>How it works:</strong> Rate at least 5 movies to get personalized recommendations based on users with similar taste. Only unrated movies are shown below.</p>
    </div>

    <?php if (empty($recommendations ?? [])): ?>
    <div class="card card-body text-center" style="padding: 3rem;">
        <h3 class="mb-2">🎉 You've rated everything!</h3>
        <p class="text-muted mb-3">Great job! You've rated all recommended movies. Check back later for new additions.</p>
        <a href="/movies" class="btn btn-primary">Browse All Movies</a>
    </div>
    <?php else: ?>
    <div style="margin-bottom: 1rem;">
        <h2 style="font-size: 1.25rem; color: var(--text-secondary);">
            <?= count($recommendations) ?> Unrated Recommendations
        </h2>
    </div>
    <div class="movies-grid">
        <?php foreach ($recommendations as $movie): ?>
            <?php include dirname(__DIR__) . '/partials/movie-card.php'; ?>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>
