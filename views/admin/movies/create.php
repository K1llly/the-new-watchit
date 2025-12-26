<div class="container" style="max-width: 600px;">
    <h1 class="section-title mb-4">Add Movie</h1>

    <form action="/admin/movies" method="POST" class="card card-body">
        <?= csrfField() ?>

        <div class="form-group">
            <label for="title" class="form-label">Title</label>
            <input type="text" id="title" name="title" class="form-input" required>
        </div>

        <div class="form-group">
            <label for="description" class="form-label">Description</label>
            <textarea id="description" name="description" class="form-textarea" rows="4"></textarea>
        </div>

        <div class="form-group">
            <label for="release_year" class="form-label">Release Year</label>
            <input type="number" id="release_year" name="release_year" class="form-input">
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">Add Movie</button>
            <a href="/admin/movies" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
