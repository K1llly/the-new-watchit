<div class="container">
    <!-- Movie Header -->
    <div class="movie-detail-info">
        <h1 style="font-size: 2.5rem; margin-bottom: 0.5rem;">
            <?= e($movie['title']) ?>
        </h1>

        <?php if (!empty($movie['original_title']) && $movie['original_title'] !== $movie['title']): ?>
            <p class="text-muted mb-2"><?= e($movie['original_title']) ?></p>
        <?php endif; ?>

        <!-- Meta Info -->
        <div class="d-flex gap-2 mb-3" style="flex-wrap: wrap; align-items: center;">
            <span class="badge badge-primary" style="font-size: 1rem; padding: 0.5rem 1rem;">
                <span style="color: var(--star-gold);">&#9733;</span> <?= number_format((float)($movie['average_rating'] ?? 0), 1) ?>
                <span style="color: rgba(255, 255, 255, 0.85); margin-left: 0.3rem;">(<?= number_format((int)($movie['total_ratings'] ?? 0)) ?> ratings)</span>
            </span>
            <span class="badge"><?= $movie['release_year'] ?? '' ?></span>
            <?php if (!empty($movie['duration_minutes'])): ?>
                <span class="badge"><?= formatRuntime((int)$movie['duration_minutes']) ?></span>
            <?php endif; ?>
        </div>

        <!-- Genres -->
        <div class="d-flex gap-1 mb-3" style="flex-wrap: wrap;">
            <?php foreach (explode(', ', $movie['genres'] ?? '') as $genre): ?>
                <?php if (trim($genre)): ?>
                    <span class="badge"><?= e(trim($genre)) ?></span>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>

        <!-- Description -->
        <p style="font-size: 1.1rem; line-height: 1.8; color: var(--text-secondary); margin-bottom: 1.5rem;">
            <?= e($movie['description'] ?? '') ?>
        </p>

        <!-- Action Buttons -->
        <div class="d-flex gap-2" style="flex-wrap: wrap;">
            <?php if ($currentUser): ?>
                <!-- Rating -->
                <div class="card" style="padding: 1rem; display: inline-block;">
                    <p class="text-muted mb-1" style="font-size: 0.875rem;">Your Rating:</p>
                    <div class="rating-stars interactive" data-movie-id="<?= $movie['id'] ?>" id="user-rating">
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                            <span class="star <?= ($userRating && $userRating['rating'] >= $i) ? 'full' : 'empty' ?>"
                                  data-value="<?= $i ?>"
                                  onclick="submitRating(<?= $movie['id'] ?>, <?= $i ?>)">
                                <?= ($userRating && $userRating['rating'] >= $i) ? '&#9733;' : '&#9734;' ?>
                            </span>
                        <?php endfor; ?>
                    </div>
                </div>

                <!-- Watchlist -->
                <button class="btn btn-secondary" onclick="addToWatchlist(<?= $movie['id'] ?>)">
                    + Add to Watchlist
                </button>

                <!-- Watched -->
                <button class="btn <?= $isWatched ? 'btn-primary' : 'btn-ghost' ?>"
                        id="watched-btn"
                        onclick="toggleWatched(<?= $movie['id'] ?>, <?= $isWatched ? 'false' : 'true' ?>)">
                    <?= $isWatched ? '&#10003; Watched' : 'Mark as Watched' ?>
                </button>
            <?php else: ?>
                <a href="/login" class="btn btn-primary">Sign in to Rate</a>
            <?php endif; ?>
        </div>
    </div>

    <!-- Review Section -->
    <section class="section" style="margin-top: 2rem;">
        <h2 class="section-title">Reviews & Ratings</h2>

        <!-- Rating Distribution -->
        <div class="card card-body mb-3">
            <h3 style="margin-bottom: 1rem;">Rating Distribution</h3>
            <?php if ($totalReviews > 0): ?>
                <div style="max-width: 700px; margin: 0 auto;">
                    <canvas id="movieRatingChart" style="max-height: 300px;"></canvas>
                </div>
                <script>
                document.addEventListener('DOMContentLoaded', function() {
                    const ctx = document.getElementById('movieRatingChart');
                    if (ctx) {
                        new Chart(ctx, {
                            type: 'bar',
                            data: {
                                labels: ['5 Stars', '4 Stars', '3 Stars', '2 Stars', '1 Star'],
                                datasets: [{
                                    label: 'Number of Ratings',
                                    data: [
                                        <?= (int)($reviewStats['five_star'] ?? 0) ?>,
                                        <?= (int)($reviewStats['four_star'] ?? 0) ?>,
                                        <?= (int)($reviewStats['three_star'] ?? 0) ?>,
                                        <?= (int)($reviewStats['two_star'] ?? 0) ?>,
                                        <?= (int)($reviewStats['one_star'] ?? 0) ?>
                                    ],
                                    backgroundColor: [
                                        'rgba(76, 175, 80, 0.7)',    // Green for 5 stars
                                        'rgba(156, 204, 101, 0.7)',  // Light green for 4 stars
                                        'rgba(255, 235, 59, 0.7)',   // Yellow for 3 stars
                                        'rgba(255, 152, 0, 0.7)',    // Orange for 2 stars
                                        'rgba(244, 67, 54, 0.7)'     // Red for 1 star
                                    ],
                                    borderColor: [
                                        'rgba(76, 175, 80, 1)',
                                        'rgba(156, 204, 101, 1)',
                                        'rgba(255, 235, 59, 1)',
                                        'rgba(255, 152, 0, 1)',
                                        'rgba(244, 67, 54, 1)'
                                    ],
                                    borderWidth: 2
                                }]
                            },
                            options: {
                                indexAxis: 'y',
                                responsive: true,
                                maintainAspectRatio: true,
                                plugins: {
                                    legend: {
                                        display: false
                                    },
                                    tooltip: {
                                        callbacks: {
                                            label: function(context) {
                                                const total = <?= $totalReviews ?>;
                                                const percentage = ((context.parsed.x / total) * 100).toFixed(1);
                                                return context.parsed.x.toLocaleString() + ' ratings (' + percentage + '%)';
                                            }
                                        }
                                    }
                                },
                                scales: {
                                    x: {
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
                                    y: {
                                        grid: {
                                            display: false
                                        }
                                    }
                                }
                            }
                        });
                    }
                });
                </script>
            <?php else: ?>
                <p class="text-muted text-center" style="padding: 2rem;">No ratings yet. Be the first to rate this movie!</p>
            <?php endif; ?>
        </div>

        <!-- Write Review Form -->
        <?php if ($currentUser): ?>
            <div class="card card-body mb-3" style="background: linear-gradient(to right, var(--bg-card), var(--bg-secondary)); border: 2px solid var(--primary-color);">
                <h3 style="margin-bottom: 0.5rem;">
                    <?= !empty($userRating['review']) ? 'Update Your Review & Rating' : 'Add Your Review & Rating' ?>
                </h3>
                <p class="text-muted" style="font-size: 0.875rem; margin-bottom: 1rem;">
                    <?php if (!$userRating || !$userRating['rating']): ?>
                        <strong>Step 1:</strong> Rate the movie using the stars above, then add your written review below.
                    <?php else: ?>
                        You rated this movie <?= $userRating['rating'] ?> stars. <?= !empty($userRating['review']) ? 'Update your review below.' : 'Add a written review below.' ?>
                    <?php endif; ?>
                </p>
                <form id="review-form" onsubmit="submitReview(event, <?= $movie['id'] ?>)">
                    <div class="form-group mb-3">
                        <label for="review-text" style="display: block; margin-bottom: 0.5rem; font-weight: 500;">
                            Your Review (Optional)
                        </label>
                        <textarea
                            id="review-text"
                            name="review"
                            rows="5"
                            style="width: 100%; padding: 0.75rem; border: 1px solid var(--border-color); border-radius: 4px; font-family: inherit; resize: vertical;"
                            placeholder="Share your thoughts... What did you love? What could be better?"
                            maxlength="1000"><?= e($userRating['review'] ?? '') ?></textarea>
                        <small class="text-muted">
                            <span id="char-count">0</span>/1000 characters
                        </small>
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <?= !empty($userRating['review']) ? 'Update Review' : 'Post Review' ?>
                    </button>
                    <?php if (!$userRating || !$userRating['rating']): ?>
                        <small class="text-muted" style="display: block; margin-top: 0.5rem;">
                            Note: Please rate the movie first by clicking the stars above
                        </small>
                    <?php endif; ?>
                </form>
            </div>
        <?php else: ?>
            <div class="card card-body mb-3 text-center">
                <p class="text-muted mb-2">Want to share your thoughts?</p>
                <a href="/login" class="btn btn-primary">Sign in to Write a Review</a>
            </div>
        <?php endif; ?>

        <!-- Reviews List -->
        <div>
            <h3 style="margin-bottom: 1rem;">
                User Reviews
                <span class="text-muted" style="font-weight: normal;">(<?= number_format($totalReviews) ?>)</span>
            </h3>

            <?php if (!empty($reviews)): ?>
                <div id="reviews-container" class="d-grid gap-3">
                    <?php foreach ($reviews as $review): ?>
                        <div class="card card-body">
                            <div class="d-flex gap-3">
                                <div class="avatar-placeholder" style="flex-shrink: 0;">
                                    <?= strtoupper(substr($review['username'], 0, 1)) ?>
                                </div>
                                <div style="flex: 1;">
                                    <div class="d-flex gap-2" style="align-items: center; margin-bottom: 0.5rem; flex-wrap: wrap;">
                                        <a href="/users/<?= e($review['username']) ?>" class="font-semibold">
                                            <?= e($review['display_name'] ?? $review['username']) ?>
                                        </a>
                                        <div class="rating-stars" style="font-size: 0.875rem;">
                                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                                <span class="star <?= $review['rating'] >= $i ? 'full' : 'empty' ?>">
                                                    <?= $review['rating'] >= $i ? '&#9733;' : '&#9734;' ?>
                                                </span>
                                            <?php endfor; ?>
                                        </div>
                                        <span class="text-muted" style="font-size: 0.875rem;">
                                            <?= timeAgo($review['created_at']) ?>
                                        </span>
                                    </div>
                                    <?php if (!empty($review['review'])): ?>
                                        <p style="line-height: 1.6; white-space: pre-wrap;"><?= nl2br(e($review['review'])) ?></p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <?php if ($totalReviews > 10): ?>
                    <div class="text-center" style="margin-top: 1.5rem;">
                        <button class="btn btn-secondary" id="load-more-btn" onclick="loadMoreReviews(<?= $movie['id'] ?>, 2)">
                            Load More Reviews
                        </button>
                    </div>
                <?php endif; ?>
            <?php elseif ($totalReviews == 0): ?>
                <div class="card card-body text-center">
                    <p class="text-muted">No reviews yet. Be the first to share your thoughts!</p>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Similar Movies -->
    <?php if (!empty($similarMovies)): ?>
    <section class="section">
        <h2 class="section-title">Similar Movies</h2>
        <div class="movie-row">
            <?php foreach ($similarMovies as $movie): ?>
                <?php include dirname(__DIR__) . '/partials/movie-card.php'; ?>
            <?php endforeach; ?>
        </div>
    </section>
    <?php endif; ?>
</div>

<script>
// Character counter for review textarea
document.addEventListener('DOMContentLoaded', function() {
    const reviewText = document.getElementById('review-text');
    if (reviewText) {
        const updateCharCount = () => {
            document.getElementById('char-count').textContent = reviewText.value.length;
        };
        reviewText.addEventListener('input', updateCharCount);
        updateCharCount(); // Initialize count
    }
});

function submitRating(movieId, rating) {
    fetch('/api/ratings', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({ movie_id: movieId, rating: rating })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const stars = document.querySelectorAll('#user-rating .star');
            stars.forEach((star, index) => {
                if (index < rating) {
                    star.classList.add('full');
                    star.classList.remove('empty');
                    star.innerHTML = '&#9733;';
                } else {
                    star.classList.remove('full');
                    star.classList.add('empty');
                    star.innerHTML = '&#9734;';
                }
            });
        } else {
            alert(data.message || 'Failed to submit rating');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Failed to submit rating');
    });
}

function submitReview(event, movieId) {
    event.preventDefault();

    const reviewText = document.getElementById('review-text').value.trim();
    const stars = document.querySelectorAll('#user-rating .star.full');
    const rating = stars.length;

    if (!rating || rating === 0) {
        alert('Please rate the movie first by clicking on the stars above');
        return;
    }

    fetch('/api/ratings', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({
            movie_id: movieId,
            rating: rating,
            review: reviewText
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Review submitted successfully!');
            location.reload();
        } else {
            alert(data.message || 'Failed to submit review');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Failed to submit review');
    });
}

let currentPage = 1;

function loadMoreReviews(movieId, page) {
    const btn = document.getElementById('load-more-btn');
    btn.disabled = true;
    btn.textContent = 'Loading...';

    fetch(`/api/movies/${movieId}/reviews?page=${page}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const container = document.getElementById('reviews-container');

                data.data.reviews.forEach(review => {
                    container.insertAdjacentHTML('beforeend', createReviewHTML(review));
                });

                currentPage = page;

                // Hide button if no more reviews
                if (page >= data.data.pagination.total_pages) {
                    btn.style.display = 'none';
                } else {
                    btn.disabled = false;
                    btn.textContent = 'Load More Reviews';
                    btn.onclick = () => loadMoreReviews(movieId, page + 1);
                }
            } else {
                btn.disabled = false;
                btn.textContent = 'Load More Reviews';
                alert('Failed to load more reviews');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            btn.disabled = false;
            btn.textContent = 'Load More Reviews';
            alert('Failed to load more reviews');
        });
}

function createReviewHTML(review) {
    const displayName = review.display_name || review.username;
    const avatarLetter = review.username.charAt(0).toUpperCase();
    const timeAgo = formatTimeAgo(review.created_at);

    let starsHTML = '';
    for (let i = 1; i <= 5; i++) {
        const starClass = review.rating >= i ? 'full' : 'empty';
        const starChar = review.rating >= i ? '&#9733;' : '&#9734;';
        starsHTML += `<span class="star ${starClass}">${starChar}</span>`;
    }

    const reviewText = review.review ? `<p style="line-height: 1.6; white-space: pre-wrap;">${escapeHtml(review.review).replace(/\n/g, '<br>')}</p>` : '';

    return `
        <div class="card card-body">
            <div class="d-flex gap-3">
                <div class="avatar-placeholder" style="flex-shrink: 0;">
                    ${avatarLetter}
                </div>
                <div style="flex: 1;">
                    <div class="d-flex gap-2" style="align-items: center; margin-bottom: 0.5rem; flex-wrap: wrap;">
                        <a href="/users/${escapeHtml(review.username)}" class="font-semibold">
                            ${escapeHtml(displayName)}
                        </a>
                        <div class="rating-stars" style="font-size: 0.875rem;">
                            ${starsHTML}
                        </div>
                        <span class="text-muted" style="font-size: 0.875rem;">
                            ${timeAgo}
                        </span>
                    </div>
                    ${reviewText}
                </div>
            </div>
        </div>
    `;
}

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

function formatTimeAgo(dateString) {
    const date = new Date(dateString);
    const now = new Date();
    const seconds = Math.floor((now - date) / 1000);

    const intervals = {
        year: 31536000,
        month: 2592000,
        week: 604800,
        day: 86400,
        hour: 3600,
        minute: 60
    };

    for (const [unit, secondsInUnit] of Object.entries(intervals)) {
        const interval = Math.floor(seconds / secondsInUnit);
        if (interval >= 1) {
            return interval === 1 ? `1 ${unit} ago` : `${interval} ${unit}s ago`;
        }
    }

    return 'just now';
}

function toggleWatched(movieId, setWatched) {
    const method = setWatched ? 'POST' : 'DELETE';
    fetch(`/api/movies/${movieId}/watched`, {
        method: method,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const btn = document.getElementById('watched-btn');
            if (data.data.watched) {
                btn.classList.add('btn-primary');
                btn.classList.remove('btn-ghost');
                btn.innerHTML = '&#10003; Watched';
                btn.onclick = () => toggleWatched(movieId, false);
            } else {
                btn.classList.remove('btn-primary');
                btn.classList.add('btn-ghost');
                btn.innerHTML = 'Mark as Watched';
                btn.onclick = () => toggleWatched(movieId, true);
            }
        }
    });
}
</script>
