<div class="auth-card">
    <h1 class="auth-title">Create Account</h1>
    <p class="auth-subtitle">Join WatchIt and start discovering movies you'll love.</p>

    <?php
    $errors = $flashMessages['errors'] ?? [];
    $old = $flashMessages['old'] ?? [];
    ?>

    <form action="/register" method="POST" class="auth-form">
        <input type="hidden" name="_token" value="<?= e($csrfToken) ?>">

        <div class="form-group">
            <input
                type="text"
                name="username"
                class="form-input <?= isset($errors['username']) ? 'error' : '' ?>"
                placeholder="Username"
                value="<?= e($old['username'] ?? '') ?>"
                required
            >
            <?php if (isset($errors['username'])): ?>
                <p class="form-error"><?= e($errors['username']) ?></p>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <input
                type="email"
                name="email"
                class="form-input <?= isset($errors['email']) ? 'error' : '' ?>"
                placeholder="Email address"
                value="<?= e($old['email'] ?? '') ?>"
                required
            >
            <?php if (isset($errors['email'])): ?>
                <p class="form-error"><?= e($errors['email']) ?></p>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <input
                type="text"
                name="display_name"
                class="form-input"
                placeholder="Display name (optional)"
                value="<?= e($old['display_name'] ?? '') ?>"
            >
        </div>

        <div class="form-group">
            <input
                type="password"
                name="password"
                class="form-input <?= isset($errors['password']) ? 'error' : '' ?>"
                placeholder="Password"
                required
            >
            <?php if (isset($errors['password'])): ?>
                <p class="form-error"><?= e($errors['password']) ?></p>
            <?php else: ?>
                <ul class="password-requirements">
                    <li>At least 8 characters</li>
                    <li>One uppercase letter</li>
                    <li>One lowercase letter</li>
                    <li>One number</li>
                </ul>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <input
                type="password"
                name="password_confirmation"
                class="form-input <?= isset($errors['password_confirmation']) ? 'error' : '' ?>"
                placeholder="Confirm password"
                required
            >
            <?php if (isset($errors['password_confirmation'])): ?>
                <p class="form-error"><?= e($errors['password_confirmation']) ?></p>
            <?php endif; ?>
        </div>

        <button type="submit" class="btn btn-primary btn-block">
            Create Account
        </button>
    </form>

    <div class="auth-footer">
        <p>
            Already have an account? <a href="/login">Sign in</a>
        </p>
    </div>
</div>
