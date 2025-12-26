<!-- Overview Stats Cards -->
<div class="stats-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">
    <!-- Total Users -->
    <div class="card card-body text-center" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
        <div style="font-size: 2.5rem; margin-bottom: 0.5rem;">👥</div>
        <h3 style="font-size: 2rem; font-weight: 700; margin-bottom: 0.25rem; color: white;">
            <?= number_format($overallStats['total_users']) ?>
        </h3>
        <p style="opacity: 0.9; margin-bottom: 0.5rem;">Total Users</p>
        <?php if ($userStats['new_users_last_30_days'] > 0): ?>
            <small style="opacity: 0.8;">+<?= $userStats['new_users_last_30_days'] ?> this month</small>
        <?php endif; ?>
    </div>

    <!-- Total Movies -->
    <div class="card card-body text-center" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white;">
        <div style="font-size: 2.5rem; margin-bottom: 0.5rem;">🎬</div>
        <h3 style="font-size: 2rem; font-weight: 700; margin-bottom: 0.25rem; color: white;">
            <?= number_format($overallStats['total_movies']) ?>
        </h3>
        <p style="opacity: 0.9; margin-bottom: 0;">Movies</p>
    </div>

    <!-- Total Ratings -->
    <div class="card card-body text-center" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); color: white;">
        <div style="font-size: 2.5rem; margin-bottom: 0.5rem;">⭐</div>
        <h3 style="font-size: 2rem; font-weight: 700; margin-bottom: 0.25rem; color: white;">
            <?= number_format($overallStats['total_ratings']) ?>
        </h3>
        <p style="opacity: 0.9; margin-bottom: 0.5rem;">Total Ratings</p>
        <?php if ($activityStats['new_ratings_last_30_days'] > 0): ?>
            <small style="opacity: 0.8;">+<?= $activityStats['new_ratings_last_30_days'] ?> this month</small>
        <?php endif; ?>
    </div>

    <!-- Total Reviews -->
    <div class="card card-body text-center" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); color: white;">
        <div style="font-size: 2.5rem; margin-bottom: 0.5rem;">💬</div>
        <h3 style="font-size: 2rem; font-weight: 700; margin-bottom: 0.25rem; color: white;">
            <?= number_format($overallStats['total_reviews']) ?>
        </h3>
        <p style="opacity: 0.9; margin-bottom: 0.5rem;">Total Reviews</p>
        <?php if ($activityStats['new_reviews_last_30_days'] > 0): ?>
            <small style="opacity: 0.8;">+<?= $activityStats['new_reviews_last_30_days'] ?> this month</small>
        <?php endif; ?>
    </div>

    <!-- Active Users -->
    <div class="card card-body text-center" style="background: linear-gradient(135deg, #30cfd0 0%, #330867 100%); color: white;">
        <div style="font-size: 2.5rem; margin-bottom: 0.5rem;">📈</div>
        <h3 style="font-size: 2rem; font-weight: 700; margin-bottom: 0.25rem; color: white;">
            <?= number_format($userStats['active_users_last_30_days']) ?>
        </h3>
        <p style="opacity: 0.9; margin-bottom: 0;">Active Users (30d)</p>
    </div>

    <!-- Watchlists -->
    <div class="card card-body text-center" style="background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%); color: #333;">
        <div style="font-size: 2.5rem; margin-bottom: 0.5rem;">📋</div>
        <h3 style="font-size: 2rem; font-weight: 700; margin-bottom: 0.25rem;">
            <?= number_format($overallStats['total_watchlists']) ?>
        </h3>
        <p style="opacity: 0.8; margin-bottom: 0;">Watchlists</p>
    </div>
</div>

<!-- Engagement Metrics -->
<div class="card card-body mb-4">
    <h2 style="margin-bottom: 1rem;">Engagement Metrics</h2>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem;">
        <div>
            <h4 class="text-muted" style="font-size: 0.875rem; margin-bottom: 0.5rem;">
                Average Ratings per User
            </h4>
            <p style="font-size: 1.75rem; font-weight: 700;">
                <?= number_format((float)$engagementMetrics['avg_ratings_per_user'], 1) ?>
            </p>
            <div class="progress-bar" style="height: 8px; background: var(--bg-secondary); border-radius: 4px; overflow: hidden;">
                <div style="width: <?= min(100, ($engagementMetrics['avg_ratings_per_user'] / 50) * 100) ?>%; height: 100%; background: var(--primary-color);"></div>
            </div>
        </div>
        <div>
            <h4 class="text-muted" style="font-size: 0.875rem; margin-bottom: 0.5rem;">
                Review Participation Rate
            </h4>
            <p style="font-size: 1.75rem; font-weight: 700;">
                <?= number_format((float)$engagementMetrics['review_participation_rate'], 1) ?>%
            </p>
            <div class="progress-bar" style="height: 8px; background: var(--bg-secondary); border-radius: 4px; overflow: hidden;">
                <div style="width: <?= $engagementMetrics['review_participation_rate'] ?>%; height: 100%; background: var(--success-color);"></div>
            </div>
        </div>
    </div>
</div>

<!-- Two Column Layout for Top Content -->
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">
    <!-- Top Rated Movies -->
    <div class="card card-body">
        <h2 style="margin-bottom: 1rem;">Top Rated Movies</h2>
        <?php if (!empty($topMovies)): ?>
            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="border-bottom: 2px solid var(--border-color);">
                            <th style="text-align: left; padding: 0.75rem; font-size: 0.875rem; color: var(--text-secondary);">#</th>
                            <th style="text-align: left; padding: 0.75rem; font-size: 0.875rem; color: var(--text-secondary);">Movie</th>
                            <th style="text-align: center; padding: 0.75rem; font-size: 0.875rem; color: var(--text-secondary);">Rating</th>
                            <th style="text-align: center; padding: 0.75rem; font-size: 0.875rem; color: var(--text-secondary);">Count</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($topMovies as $index => $movie): ?>
                            <tr style="border-bottom: 1px solid var(--border-color);">
                                <td style="padding: 0.75rem; font-weight: 600;"><?= $index + 1 ?></td>
                                <td style="padding: 0.75rem;">
                                    <a href="/movies/<?= e($movie['slug']) ?>" style="text-decoration: none;">
                                        <?= e($movie['title']) ?>
                                    </a>
                                </td>
                                <td style="padding: 0.75rem; text-align: center;">
                                    <span style="color: var(--star-gold); font-weight: 600;">
                                        ★ <?= number_format((float)$movie['average_rating'], 1) ?>
                                    </span>
                                </td>
                                <td style="padding: 0.75rem; text-align: center; color: var(--text-secondary);">
                                    <?= number_format($movie['total_ratings']) ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p class="text-muted">No ratings yet.</p>
        <?php endif; ?>
    </div>

    <!-- Most Active Users -->
    <div class="card card-body">
        <h2 style="margin-bottom: 1rem;">Most Active Users</h2>
        <?php if (!empty($activeUsers)): ?>
            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="border-bottom: 2px solid var(--border-color);">
                            <th style="text-align: left; padding: 0.75rem; font-size: 0.875rem; color: var(--text-secondary);">#</th>
                            <th style="text-align: left; padding: 0.75rem; font-size: 0.875rem; color: var(--text-secondary);">User</th>
                            <th style="text-align: center; padding: 0.75rem; font-size: 0.875rem; color: var(--text-secondary);">Ratings</th>
                            <th style="text-align: center; padding: 0.75rem; font-size: 0.875rem; color: var(--text-secondary);">Reviews</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($activeUsers as $index => $user): ?>
                            <tr style="border-bottom: 1px solid var(--border-color);">
                                <td style="padding: 0.75rem; font-weight: 600;"><?= $index + 1 ?></td>
                                <td style="padding: 0.75rem;">
                                    <a href="/users/<?= e($user['username']) ?>" style="text-decoration: none;">
                                        <?= e($user['username']) ?>
                                    </a>
                                </td>
                                <td style="padding: 0.75rem; text-align: center; font-weight: 600;">
                                    <?= number_format($user['rating_count']) ?>
                                </td>
                                <td style="padding: 0.75rem; text-align: center; color: var(--text-secondary);">
                                    <?= number_format($user['review_count']) ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p class="text-muted">No active users yet.</p>
        <?php endif; ?>
    </div>
</div>

<!-- Recent Activity Feed -->
<div class="card card-body mb-4">
    <h2 style="margin-bottom: 1rem;">Recent Activity</h2>
    <?php if (!empty($recentActivity)): ?>
        <div style="max-height: 500px; overflow-y: auto;">
            <?php foreach ($recentActivity as $activity): ?>
                <div style="padding: 0.75rem; border-bottom: 1px solid var(--border-color); display: flex; gap: 1rem; align-items: start;">
                    <div class="avatar-placeholder" style="flex-shrink: 0; width: 32px; height: 32px; font-size: 0.875rem;">
                        <?= strtoupper(substr($activity['username'], 0, 1)) ?>
                    </div>
                    <div style="flex: 1;">
                        <p style="margin-bottom: 0.25rem;">
                            <a href="/users/<?= e($activity['username']) ?>" style="font-weight: 600; text-decoration: none;">
                                <?= e($activity['username']) ?>
                            </a>
                            <span class="text-muted">
                                <?php
                                $type = $activity['type'] ?? 'unknown';
                                if ($type === 'rating') {
                                    echo $activity['has_review'] ? 'reviewed' : 'rated';
                                    echo ' ' . e($activity['movie_title']);
                                    if ($type === 'rating' && isset($activity['rating'])) {
                                        echo ' (' . $activity['rating'] . '★)';
                                    }
                                } else {
                                    echo $type;
                                }
                                ?>
                            </span>
                        </p>
                        <p class="text-muted" style="font-size: 0.75rem; margin: 0;">
                            <?= timeAgo($activity['created_at']) ?>
                        </p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p class="text-muted">No recent activity to display.</p>
    <?php endif; ?>
</div>

<!-- Quick Actions -->
<section class="section">
    <h2 class="section-title">Quick Actions</h2>
    <div class="d-flex gap-2" style="flex-wrap: wrap;">
        <a href="/admin/users" class="btn btn-primary">Manage Users</a>
        <a href="/admin/movies" class="btn btn-primary">Manage Movies</a>
        <a href="/admin/statistics" class="btn btn-secondary">View Detailed Statistics</a>
    </div>
</section>
