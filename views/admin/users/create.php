<div class="container-admin">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Create New User</h1>
        <a href="/admin/users" class="btn btn-secondary">Back to Users</a>
    </div>

    <?php if (isset($errors) && !empty($errors)): ?>
        <div class="alert alert-danger">
            <ul style="margin: 0; padding-left: 20px;">
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="/admin/users">
                <input type="hidden" name="_csrf" value="<?= $_SESSION['csrf_token'] ?? '' ?>">

                <div class="form-group mb-3">
                    <label for="username">Username *</label>
                    <input
                        type="text"
                        id="username"
                        name="username"
                        class="form-control"
                        required
                        minlength="3"
                        maxlength="50"
                        pattern="[a-zA-Z0-9_]+"
                        value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"
                    >
                    <small class="form-text text-muted">3-50 characters, letters, numbers, and underscores only</small>
                </div>

                <div class="form-group mb-3">
                    <label for="email">Email *</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        class="form-control"
                        required
                        value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                    >
                </div>

                <div class="form-group mb-3">
                    <label for="password">Password *</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-control"
                        required
                        minlength="8"
                    >
                    <small class="form-text text-muted">Minimum 8 characters</small>
                </div>

                <div class="form-group mb-3">
                    <label for="role">Role *</label>
                    <select id="role" name="role" class="form-control" required>
                        <option value="user" <?= ($_POST['role'] ?? '') === 'user' ? 'selected' : '' ?>>User</option>
                        <option value="admin" <?= ($_POST['role'] ?? '') === 'admin' ? 'selected' : '' ?>>Admin</option>
                    </select>
                    <small class="form-text text-muted">Admin users have full access to the admin panel</small>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Create User</button>
                    <a href="/admin/users" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
