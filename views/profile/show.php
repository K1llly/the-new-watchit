<div class="container">
    <!-- Profile Header -->
    <div class="card card-body mb-4">
        <div class="d-flex gap-3" style="align-items: center; justify-content: space-between; flex-wrap: wrap;">
            <div class="d-flex gap-3" style="align-items: center;">
                <div class="avatar-placeholder" style="width: 80px; height: 80px; font-size: 2rem;">
                    <?= strtoupper(substr($profileUser['username'], 0, 1)) ?>
                </div>
                <div>
                    <h1 style="margin-bottom: 0.25rem;">
                        <?= e($profileUser['display_name'] ?? $profileUser['username']) ?>
                    </h1>
                    <p class="text-muted" style="margin-bottom: 0.5rem;">@<?= e($profileUser['username']) ?></p>
                    <?php if (!empty($profileUser['bio'])): ?>
                        <p style="margin-top: 0.5rem;"><?= e($profileUser['bio']) ?></p>
                    <?php endif; ?>
                </div>
            </div>

            <?php if ($currentUser): ?>
                <?php if ($isOwnProfile): ?>
                    <a href="/profile/edit" class="btn btn-secondary">Edit Profile</a>
                <?php else: ?>
                    <button
                        id="follow-btn"
                        class="btn <?= $isFollowing ? 'btn-secondary' : 'btn-primary' ?>"
                        onclick="toggleFollow(<?= $profileUser['id'] ?>, <?= $isFollowing ? 'true' : 'false' ?>)">
                        <?= $isFollowing ? 'Following' : 'Follow' ?>
                    </button>
                <?php endif; ?>
            <?php endif; ?>
        </div>

        <!-- Stats -->
        <div class="d-flex gap-3" style="margin-top: 1.5rem; flex-wrap: wrap;">
            <div>
                <strong><?= count($recentRatings) ?></strong>
                <span class="text-muted">Ratings</span>
            </div>
            <div>
                <strong><?= $watchlistMovieCount ?></strong>
                <span class="text-muted">In Watchlist</span>
            </div>
        </div>
    </div>

    <!-- Recent Ratings Section -->
    <?php if (!empty($recentRatings)): ?>
    <section class="section mb-4">
        <h2 class="section-title">Recent Ratings</h2>
        <div class="d-grid gap-2">
            <?php foreach ($recentRatings as $rating): ?>
                <div class="card card-body">
                    <div class="d-flex gap-3" style="align-items: center;">
                        <?php if (!empty($rating['poster_path'])): ?>
                            <a href="/movies/<?= e($rating['slug']) ?>">
                                <img
                                    src="<?= e($rating['poster_path']) ?>"
                                    alt="<?= e($rating['title']) ?>"
                                    style="width: 60px; height: 90px; object-fit: cover; border-radius: 4px;"
                                />
                            </a>
                        <?php endif; ?>

                        <div style="flex: 1;">
                            <a href="/movies/<?= e($rating['slug']) ?>" style="text-decoration: none;">
                                <h4 style="margin-bottom: 0.25rem;"><?= e($rating['title']) ?></h4>
                            </a>

                            <div class="d-flex gap-2" style="align-items: center; margin-top: 0.5rem;">
                                <div class="rating-stars">
                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                        <span class="star <?= $rating['rating'] >= $i ? 'full' : 'empty' ?>">
                                            <?= $rating['rating'] >= $i ? '&#9733;' : '&#9734;' ?>
                                        </span>
                                    <?php endfor; ?>
                                </div>
                                <span class="text-muted" style="font-size: 0.875rem;">
                                    <?= timeAgo($rating['created_at']) ?>
                                </span>
                            </div>

                            <?php if (!empty($rating['review'])): ?>
                                <p class="text-secondary" style="margin-top: 0.5rem; line-height: 1.6;">
                                    <?= e($rating['review']) ?>
                                </p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <?php if ($isOwnProfile): ?>
            <div class="text-center" style="margin-top: 1.5rem;">
                <a href="/profile/ratings" class="btn btn-secondary">View All Ratings</a>
            </div>
        <?php endif; ?>
    </section>
    <?php endif; ?>

    <!-- Quick Links (Only for own profile) -->
    <?php if ($isOwnProfile): ?>
    <section class="section">
        <h2 class="section-title">Quick Links</h2>
        <div class="d-grid gap-2" style="grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));">
            <a href="/watchlists" class="card card-body text-center">
                <h3>Watchlists</h3>
                <p class="text-muted">Manage your movie lists</p>
            </a>
            <a href="/recommendations" class="card card-body text-center">
                <h3>Recommendations</h3>
                <p class="text-muted">Get personalized suggestions</p>
            </a>
            <a href="/profile/edit" class="card card-body text-center">
                <h3>Settings</h3>
                <p class="text-muted">Update your profile</p>
            </a>
        </div>
    </section>
    <?php endif; ?>
</div>

<script>
function toggleFollow(userId, currentlyFollowing) {
    const method = currentlyFollowing ? 'DELETE' : 'POST';
    fetch(`/api/users/${userId}/follow`, {
        method: method,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const btn = document.getElementById('follow-btn');
            if (data.data.following) {
                btn.classList.remove('btn-primary');
                btn.classList.add('btn-secondary');
                btn.textContent = 'Following';
                btn.onclick = () => toggleFollow(userId, true);
            } else {
                btn.classList.add('btn-primary');
                btn.classList.remove('btn-secondary');
                btn.textContent = 'Follow';
                btn.onclick = () => toggleFollow(userId, false);
            }
        } else {
            alert(data.message || 'Failed to update follow status');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Failed to update follow status');
    });
}
</script>
