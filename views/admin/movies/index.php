<div class="container">
    <div class="d-flex gap-3 mb-4" style="justify-content: space-between; align-items: center;">
        <h1 class="section-title" style="margin: 0;">Manage Movies</h1>
        <div class="d-flex gap-2">
            <a href="/admin" class="btn btn-secondary">Back to Dashboard</a>
            <a href="/admin/movies/create" class="btn btn-primary">+ Add Movie</a>
        </div>
    </div>

    <div class="card card-body mb-4" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
        <h3 style="font-size: 2rem; margin-bottom: 0.25rem; color: white;"><?= number_format(count($movies)) ?></h3>
        <p style="margin: 0; opacity: 0.9;">Total Movies</p>
    </div>

    <div class="card">
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="border-bottom: 2px solid var(--border-color);">
                        <th style="padding: 1rem; text-align: left; font-size: 0.875rem; color: var(--text-secondary);">Title</th>
                        <th style="padding: 1rem; text-align: center; font-size: 0.875rem; color: var(--text-secondary);">Year</th>
                        <th style="padding: 1rem; text-align: center; font-size: 0.875rem; color: var(--text-secondary);">Rating</th>
                        <th style="padding: 1rem; text-align: left; font-size: 0.875rem; color: var(--text-secondary);">Added</th>
                        <th style="padding: 1rem; text-align: center; font-size: 0.875rem; color: var(--text-secondary);">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($movies)): ?>
                        <tr>
                            <td colspan="5" style="padding: 2rem; text-align: center;" class="text-muted">
                                No movies found. Add your first movie!
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($movies as $movie): ?>
                            <tr style="border-bottom: 1px solid var(--border-color);">
                                <td style="padding: 1rem;">
                                    <a href="/movies/<?= e($movie['slug']) ?>" style="font-weight: 600; text-decoration: none;">
                                        <?= e($movie['title']) ?>
                                    </a>
                                </td>
                                <td style="padding: 1rem; text-align: center; color: var(--text-secondary);">
                                    <?= $movie['release_year'] ?? 'N/A' ?>
                                </td>
                                <td style="padding: 1rem; text-align: center;">
                                    <span style="color: var(--star-gold); font-weight: 600;">
                                        ★ <?= number_format((float)$movie['average_rating'], 1) ?>
                                    </span>
                                </td>
                                <td style="padding: 1rem; font-size: 0.875rem; color: var(--text-secondary);">
                                    <?= timeAgo($movie['created_at']) ?>
                                </td>
                                <td style="padding: 1rem; text-align: center;">
                                    <div style="display: flex; gap: 0.5rem; justify-content: center;">
                                        <a href="/admin/movies/<?= $movie['id'] ?>/edit" class="btn btn-sm" style="padding: 0.375rem 0.75rem; font-size: 0.75rem;">
                                            Edit
                                        </a>
                                        <button onclick="deleteMovie(<?= $movie['id'] ?>, '<?= e($movie['title']) ?>')" class="btn btn-sm" style="padding: 0.375rem 0.75rem; font-size: 0.75rem; background: var(--danger); color: white;">
                                            Delete
                                        </button>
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
async function deleteMovie(movieId, movieTitle) {
    if (!confirm(`Are you sure you want to delete "${movieTitle}"?\n\nThis will permanently remove the movie and all its ratings, reviews, and watchlist entries.`)) {
        return;
    }

    try {
        const response = await fetch(`/admin/movies/${movieId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-Token': document.querySelector('meta[name="csrf-token"]')?.content || ''
            }
        });

        if (response.ok) {
            window.location.reload();
        } else {
            const data = await response.json();
            alert('Error: ' + (data.message || 'Failed to delete movie'));
        }
    } catch (error) {
        console.error('Delete error:', error);
        alert('Error: Failed to delete movie');
    }
}
</script>
