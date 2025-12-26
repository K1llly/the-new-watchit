<div class="container" style="max-width: 600px;">
    <h1 class="section-title mb-4">Edit Profile</h1>

    <form action="/profile" method="POST" class="card card-body">
        <?= csrfField() ?>

        <div class="form-group">
            <label for="email" class="form-label">Email</label>
            <input type="email" id="email" name="email" class="form-input"
                   value="<?= e($currentUser['email'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label for="bio" class="form-label">Bio</label>
            <textarea id="bio" name="bio" class="form-textarea" rows="3"
                      placeholder="Tell us about yourself..."><?= e($currentUser['bio'] ?? '') ?></textarea>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">Save Changes</button>
            <a href="/profile" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
