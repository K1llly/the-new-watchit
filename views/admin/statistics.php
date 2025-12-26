<div class="container">
    <div class="d-flex gap-3 mb-4" style="justify-content: space-between; align-items: center;">
        <h1 class="section-title" style="margin: 0;">Detailed Statistics</h1>
        <a href="/admin" class="btn btn-secondary">Back to Dashboard</a>
    </div>

    <!-- Overall Stats Grid -->
    <div class="stats-grid mb-4" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 1rem;">
        <div class="card card-body text-center" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
            <h3 style="font-size: 2.25rem; margin-bottom: 0.25rem; color: white;">
                <?= number_format($overallStats['total_users']) ?>
            </h3>
            <p style="margin: 0; opacity: 0.9; font-size: 0.875rem;">Total Users</p>
            <?php if ($userStats['new_users_last_30_days'] > 0): ?>
                <small style="opacity: 0.8; font-size: 0.75rem;">+<?= $userStats['new_users_last_30_days'] ?> this month</small>
            <?php endif; ?>
        </div>
        <div class="card card-body text-center" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white;">
            <h3 style="font-size: 2.25rem; margin-bottom: 0.25rem; color: white;">
                <?= number_format($overallStats['total_movies']) ?>
            </h3>
            <p style="margin: 0; opacity: 0.9; font-size: 0.875rem;">Movies</p>
        </div>
        <div class="card card-body text-center" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); color: white;">
            <h3 style="font-size: 2.25rem; margin-bottom: 0.25rem; color: white;">
                <?= number_format($overallStats['total_ratings']) ?>
            </h3>
            <p style="margin: 0; opacity: 0.9; font-size: 0.875rem;">Ratings</p>
            <?php if ($activityStats['new_ratings_last_30_days'] > 0): ?>
                <small style="opacity: 0.8; font-size: 0.75rem;">+<?= $activityStats['new_ratings_last_30_days'] ?> this month</small>
            <?php endif; ?>
        </div>
        <div class="card card-body text-center" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); color: white;">
            <h3 style="font-size: 2.25rem; margin-bottom: 0.25rem; color: white;">
                <?= number_format($overallStats['total_reviews']) ?>
            </h3>
            <p style="margin: 0; opacity: 0.9; font-size: 0.875rem;">Reviews</p>
            <?php if ($activityStats['new_reviews_last_30_days'] > 0): ?>
                <small style="opacity: 0.8; font-size: 0.75rem;">+<?= $activityStats['new_reviews_last_30_days'] ?> this month</small>
            <?php endif; ?>
        </div>
        <div class="card card-body text-center" style="background: linear-gradient(135deg, #30cfd0 0%, #330867 100%); color: white;">
            <h3 style="font-size: 2.25rem; margin-bottom: 0.25rem; color: white;">
                <?= number_format($userStats['active_users_last_30_days']) ?>
            </h3>
            <p style="margin: 0; opacity: 0.9; font-size: 0.875rem;">Active Users (30d)</p>
        </div>
        <div class="card card-body text-center" style="background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%); color: #333;">
            <h3 style="font-size: 2.25rem; margin-bottom: 0.25rem;">
                <?= number_format($overallStats['total_watchlists']) ?>
            </h3>
            <p style="margin: 0; opacity: 0.8; font-size: 0.875rem;">Watchlists</p>
        </div>
    </div>

    <!-- Engagement Metrics -->
    <div class="card card-body mb-4">
        <h2 style="margin-bottom: 1.5rem;">Engagement Metrics</h2>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem;">
            <div>
                <h4 class="text-muted" style="font-size: 0.875rem; margin-bottom: 0.75rem;">
                    Average Ratings per User
                </h4>
                <p style="font-size: 2rem; font-weight: 700; margin-bottom: 0.5rem;">
                    <?= number_format((float)$engagementMetrics['avg_ratings_per_user'], 1) ?>
                </p>
                <div style="height: 8px; background: var(--bg-secondary); border-radius: 4px; overflow: hidden;">
                    <div style="width: <?= min(100, ($engagementMetrics['avg_ratings_per_user'] / 50) * 100) ?>%; height: 100%; background: linear-gradient(90deg, var(--primary-color), var(--success-color));"></div>
                </div>
            </div>
            <div>
                <h4 class="text-muted" style="font-size: 0.875rem; margin-bottom: 0.75rem;">
                    Review Participation Rate
                </h4>
                <p style="font-size: 2rem; font-weight: 700; margin-bottom: 0.5rem;">
                    <?= number_format((float)$engagementMetrics['review_participation_rate'], 1) ?>%
                </p>
                <div style="height: 8px; background: var(--bg-secondary); border-radius: 4px; overflow: hidden;">
                    <div style="width: <?= $engagementMetrics['review_participation_rate'] ?>%; height: 100%; background: linear-gradient(90deg, #f093fb, #f5576c);"></div>
                </div>
            </div>
            <div>
                <h4 class="text-muted" style="font-size: 0.875rem; margin-bottom: 0.75rem;">
                    Average Rating Value
                </h4>
                <p style="font-size: 2rem; font-weight: 700; margin-bottom: 0.5rem;">
                    <?php
                    $avgRating = $overallStats['total_ratings'] > 0
                        ? $overallStats['total_ratings'] / max(1, $overallStats['total_movies'])
                        : 0;
                    echo number_format($avgRating, 2);
                    ?> / 5.00
                </p>
                <div style="height: 8px; background: var(--bg-secondary); border-radius: 4px; overflow: hidden;">
                    <div style="width: <?= ($avgRating / 5) * 100 ?>%; height: 100%; background: var(--star-gold);"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(500px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">
        <!-- Rating Distribution Chart -->
        <div class="card card-body">
            <h2 style="margin-bottom: 1.5rem;">Rating Distribution</h2>
            <div style="max-width: 600px; margin: 0 auto;">
                <canvas id="ratingDistributionChart" style="max-height: 350px;"></canvas>
            </div>
        </div>

        <!-- Genre Popularity Chart -->
        <div class="card card-body">
            <h2 style="margin-bottom: 1.5rem;">Top 10 Genres by Ratings</h2>
            <div style="max-width: 600px; margin: 0 auto;">
                <canvas id="genrePopularityChart" style="max-height: 350px;"></canvas>
            </div>
        </div>
    </div>

    <!-- Two Column Layout -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(450px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">
        <!-- Top 20 Rated Movies -->
        <div class="card card-body">
            <h2 style="margin-bottom: 1rem;">Top 20 Rated Movies</h2>
            <div style="max-height: 600px; overflow-y: auto;">
                <table style="width: 100%; border-collapse: collapse;">
                    <thead style="position: sticky; top: 0; background: var(--bg-card); z-index: 1;">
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
                                <td style="padding: 0.75rem; font-weight: 600; color: var(--text-secondary);"><?= $index + 1 ?></td>
                                <td style="padding: 0.75rem;">
                                    <a href="/movies/<?= e($movie['slug']) ?>" style="text-decoration: none; font-size: 0.875rem;">
                                        <?= e($movie['title']) ?>
                                    </a>
                                </td>
                                <td style="padding: 0.75rem; text-align: center;">
                                    <span style="color: var(--star-gold); font-weight: 600;">
                                        ★ <?= number_format((float)$movie['average_rating'], 2) ?>
                                    </span>
                                </td>
                                <td style="padding: 0.75rem; text-align: center; color: var(--text-secondary); font-size: 0.875rem;">
                                    <?= number_format($movie['total_ratings']) ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Top 20 Active Users -->
        <div class="card card-body">
            <h2 style="margin-bottom: 1rem;">Top 20 Active Users</h2>
            <div style="max-height: 600px; overflow-y: auto;">
                <table style="width: 100%; border-collapse: collapse;">
                    <thead style="position: sticky; top: 0; background: var(--bg-card); z-index: 1;">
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
                                <td style="padding: 0.75rem; font-weight: 600; color: var(--text-secondary);"><?= $index + 1 ?></td>
                                <td style="padding: 0.75rem;">
                                    <a href="/users/<?= e($user['username']) ?>" style="text-decoration: none; font-size: 0.875rem;">
                                        <?= e($user['username']) ?>
                                    </a>
                                </td>
                                <td style="padding: 0.75rem; text-align: center; font-weight: 600;">
                                    <?= number_format($user['rating_count']) ?>
                                </td>
                                <td style="padding: 0.75rem; text-align: center; color: var(--text-secondary); font-size: 0.875rem;">
                                    <?= number_format($user['review_count']) ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Genre Statistics -->
    <div class="card card-body mb-4">
        <h2 style="margin-bottom: 1rem;">Genre Statistics</h2>
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="border-bottom: 2px solid var(--border-color);">
                        <th style="text-align: left; padding: 0.75rem; font-size: 0.875rem; color: var(--text-secondary);">Genre</th>
                        <th style="text-align: center; padding: 0.75rem; font-size: 0.875rem; color: var(--text-secondary);">Movies</th>
                        <th style="text-align: center; padding: 0.75rem; font-size: 0.875rem; color: var(--text-secondary);">Ratings</th>
                        <th style="text-align: center; padding: 0.75rem; font-size: 0.875rem; color: var(--text-secondary);">Avg Rating</th>
                        <th style="text-align: left; padding: 0.75rem; font-size: 0.875rem; color: var(--text-secondary);">Popularity</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($genreStats)): ?>
                        <tr>
                            <td colspan="5" style="padding: 2rem; text-align: center; color: var(--text-secondary);">
                                No genre data available
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($genreStats as $genre): ?>
                            <tr style="border-bottom: 1px solid var(--border-color);">
                                <td style="padding: 0.75rem; font-weight: 600;">
                                    <a href="/movies/genre/<?= strtolower(str_replace(' ', '-', $genre['name'])) ?>" style="text-decoration: none;">
                                        <?= e($genre['name']) ?>
                                    </a>
                                </td>
                                <td style="padding: 0.75rem; text-align: center;">
                                    <?= number_format($genre['movie_count']) ?>
                                </td>
                                <td style="padding: 0.75rem; text-align: center; font-weight: 600;">
                                    <?= number_format($genre['rating_count']) ?>
                                </td>
                                <td style="padding: 0.75rem; text-align: center;">
                                    <span style="color: var(--star-gold);">
                                        ★ <?= number_format((float)$genre['avg_rating'], 2) ?>
                                    </span>
                                </td>
                                <td style="padding: 0.75rem;">
                                    <div style="display: flex; align-items: center; gap: 0.5rem;">
                                        <div style="flex: 1; height: 8px; background: rgba(255, 255, 255, 0.1); border-radius: 4px; overflow: hidden;">
                                            <?php
                                            $maxRatings = max(array_column($genreStats, 'rating_count'));
                                            $percentage = $maxRatings > 0 ? ($genre['rating_count'] / $maxRatings) * 100 : 0;
                                            ?>
                                            <div style="width: <?= $percentage ?>%; height: 100%; background: linear-gradient(90deg, #667eea, #4CAF50);"></div>
                                        </div>
                                        <span style="font-size: 0.75rem; color: rgba(255, 255, 255, 0.6); min-width: 45px; text-align: right;">
                                            <?= number_format($percentage, 0) ?>%
                                        </span>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Get rating distribution data
    fetch('/admin/statistics/data?type=rating_distribution')
        .then(response => response.json())
        .then(result => {
            const data = result.data;

            // Create the chart
            const canvas = document.getElementById('ratingDistributionChart');
            if (!canvas) {
                console.error('Rating distribution chart canvas not found');
                return;
            }

            if (typeof Chart === 'undefined') {
                console.error('Chart.js not loaded');
                return;
            }

            const ctx = canvas.getContext('2d');
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: data.labels,
                    datasets: [{
                        label: 'Number of Ratings',
                        data: data.data,
                        backgroundColor: [
                            'rgba(244, 67, 54, 0.7)',   // Red for 1 star
                            'rgba(255, 152, 0, 0.7)',   // Orange for 2 stars
                            'rgba(255, 235, 59, 0.7)',  // Yellow for 3 stars
                            'rgba(156, 204, 101, 0.7)', // Light green for 4 stars
                            'rgba(76, 175, 80, 0.7)'    // Green for 5 stars
                        ],
                        borderColor: [
                            'rgba(244, 67, 54, 1)',
                            'rgba(255, 152, 0, 1)',
                            'rgba(255, 235, 59, 1)',
                            'rgba(156, 204, 101, 1)',
                            'rgba(76, 175, 80, 1)'
                        ],
                        borderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                    const percentage = ((context.parsed.y / total) * 100).toFixed(1);
                                    return context.parsed.y.toLocaleString() + ' ratings (' + percentage + '%)';
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function(value) {
                                    return value.toLocaleString();
                                }
                            },
                            grid: {
                                color: 'rgba(255, 255, 255, 0.1)'
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            }
                        }
                    }
                }
            });
        })
        .catch(error => {
            console.error('Error loading rating distribution:', error);
        });

    // Get genre popularity data
    fetch('/admin/statistics/data?type=genre_popularity')
        .then(response => response.json())
        .then(result => {
            const data = result.data;

            // Create the chart
            const canvas = document.getElementById('genrePopularityChart');
            if (!canvas) {
                console.error('Genre popularity chart canvas not found');
                return;
            }

            if (typeof Chart === 'undefined') {
                console.error('Chart.js not loaded');
                return;
            }

            const ctx = canvas.getContext('2d');
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: data.labels,
                    datasets: [{
                        label: 'Number of Ratings',
                        data: data.data,
                        backgroundColor: 'rgba(102, 126, 234, 0.2)',
                        borderColor: 'rgba(102, 126, 234, 1)',
                        borderWidth: 3,
                        fill: true,
                        tension: 0.4,
                        pointBackgroundColor: 'rgba(102, 126, 234, 1)',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2,
                        pointRadius: 5,
                        pointHoverRadius: 7
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return context.parsed.y.toLocaleString() + ' ratings';
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function(value) {
                                    return value.toLocaleString();
                                }
                            },
                            grid: {
                                color: 'rgba(255, 255, 255, 0.1)'
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            },
                            ticks: {
                                maxRotation: 45,
                                minRotation: 45
                            }
                        }
                    }
                }
            });
        })
        .catch(error => {
            console.error('Error loading genre popularity:', error);
        });
});
</script>
