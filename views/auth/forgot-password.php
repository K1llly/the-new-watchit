<div class="container" style="max-width: 400px; padding-top: 3rem;">
    <h1 class="text-center mb-4">Reset Password</h1>

    <form action="/forgot-password" method="POST" class="card card-body">
        <?= csrfField() ?>

        <div class="form-group">
            <label for="email" class="form-label">Email Address</label>
            <input type="email" id="email" name="email" class="form-input" required
                   placeholder="Enter your email">
        </div>

        <button type="submit" class="btn btn-primary btn-block">Send Reset Link</button>

        <p class="text-center text-muted mt-3">
            <a href="/login">Back to Login</a>
        </p>
    </form>
</div>
