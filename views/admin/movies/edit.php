<div class="container" style="max-width: 800px;">
    <div class="d-flex gap-3 mb-4" style="justify-content: space-between; align-items: center;">
        <h1 class="section-title" style="margin: 0;">Edit Movie</h1>
        <a href="/admin/movies" class="btn btn-secondary">Back to Movies</a>
    </div>

    <form action="/admin/movies/<?= $movie['id'] ?>" method="POST" class="card card-body">
        <?= csrfField() ?>
        <input type="hidden" name="_method" value="PUT">

        <div class="form-group">
            <label for="title" class="form-label">Title *</label>
            <input type="text" id="title" name="title" class="form-input" value="<?= e($movie['title']) ?>" required>
        </div>

        <div class="form-group">
            <label for="description" class="form-label">Description</label>
            <textarea id="description" name="description" class="form-textarea" rows="5"><?= e($movie['description'] ?? '') ?></textarea>
        </div>

        <div class="row" style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
            <div class="form-group">
                <label for="release_year" class="form-label">Release Year</label>
                <input type="number" id="release_year" name="release_year" class="form-input" value="<?= e($movie['release_year'] ?? '') ?>" min="1900" max="2100">
            </div>

            <div class="form-group">
                <label for="duration_minutes" class="form-label">Duration (minutes)</label>
                <input type="number" id="duration_minutes" name="duration_minutes" class="form-input" value="<?= e($movie['duration_minutes'] ?? '') ?>" min="1">
            </div>
        </div>

        <div class="form-group">
            <label for="director" class="form-label">Director</label>
            <input type="text" id="director" name="director" class="form-input" value="<?= e($movie['director'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label class="form-label">Genres</label>
            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); gap: 0.5rem;">
                <?php
                $movieGenreIds = array_column($movieGenres, 'id');
                foreach ($allGenres as $genre):
                ?>
                    <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                        <input
                            type="checkbox"
                            name="genres[]"
                            value="<?= $genre['id'] ?>"
                            <?= in_array($genre['id'], $movieGenreIds) ? 'checked' : '' ?>
                            style="cursor: pointer;"
                        >
                        <span><?= e($genre['name']) ?></span>
                    </label>
                <?php endforeach; ?>
            </div>
        </div>

        <?php if (!empty($movie['poster_path'])): ?>
        <div class="form-group">
            <label class="form-label">Current Poster</label>
            <div>
                <img src="<?= e($movie['poster_path']) ?>" alt="<?= e($movie['title']) ?>" style="max-width: 200px; border-radius: 8px;">
            </div>
        </div>
        <?php endif; ?>

        <div class="d-flex gap-2" style="margin-top: 1rem;">
            <button type="submit" class="btn btn-primary">Save Changes</button>
            <a href="/admin/movies" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
