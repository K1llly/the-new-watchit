<div class="auth-card">
    <h1 class="auth-title">Sign In</h1>
    <p class="auth-subtitle">Welcome back! Enter your credentials to continue.</p>

    <?php if (!empty($flashMessages['errors'])): ?>
        <div class="alert alert-error">
            <ul style="margin: 0; padding-left: 1rem;">
                <?php foreach ($flashMessages['errors'] as $error): ?>
                    <li><?= e($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="/login" method="POST" class="auth-form">
        <input type="hidden" name="_token" value="<?= e($csrfToken) ?>">

        <div class="form-group">
            <input
                type="text"
                name="email"
                class="form-input"
                placeholder="Email or username"
                value="<?= e($old['email'] ?? '') ?>"
                required
                autofocus
            >
        </div>

        <div class="form-group">
            <input
                type="password"
                name="password"
                class="form-input"
                placeholder="Password"
                required
            >
        </div>

        <div class="form-group">
            <label class="form-checkbox">
                <input type="checkbox" name="remember" value="1">
                <span>Remember me</span>
            </label>
        </div>

        <button type="submit" class="btn btn-primary btn-block">
            Sign In
        </button>
    </form>

    <div class="auth-footer">
        <p>
            <a href="/forgot-password">Forgot password?</a>
        </p>
        <p class="mt-2">
            New to WatchIt? <a href="/register">Sign up now</a>
        </p>
    </div>
</div>
