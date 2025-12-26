<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($title) ? e($title) . ' | WatchIt' : 'WatchIt' ?></title>

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="/assets/images/favicon.png">

    <!-- Stylesheets -->
    <link rel="stylesheet" href="/css/main.css">
    <style>
        .auth-page {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.9)),
                        url('/assets/images/auth-bg.jpg') center/cover no-repeat;
        }

        .auth-header {
            padding: var(--spacing-lg);
        }

        .auth-logo {
            font-size: var(--font-size-3xl);
            font-weight: 700;
            color: var(--accent-red);
            text-decoration: none;
        }

        .auth-container {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: var(--spacing-lg);
        }

        .auth-card {
            background: rgba(0, 0, 0, 0.75);
            border-radius: var(--radius-md);
            padding: var(--spacing-2xl);
            width: 100%;
            max-width: 450px;
        }

        .auth-title {
            font-size: var(--font-size-3xl);
            font-weight: 700;
            margin-bottom: var(--spacing-lg);
        }

        .auth-subtitle {
            color: var(--text-secondary);
            margin-bottom: var(--spacing-xl);
        }

        .auth-form .form-group {
            margin-bottom: var(--spacing-lg);
        }

        .auth-form .form-input {
            padding: var(--spacing-lg);
            background: #333;
            border: none;
            font-size: var(--font-size-base);
        }

        .auth-form .form-input:focus {
            background: #454545;
        }

        .auth-form .btn {
            padding: var(--spacing-lg);
            font-size: var(--font-size-lg);
            margin-top: var(--spacing-md);
        }

        .auth-footer {
            text-align: center;
            margin-top: var(--spacing-xl);
            color: var(--text-secondary);
        }

        .auth-footer a {
            color: var(--text-primary);
        }

        .auth-footer a:hover {
            text-decoration: underline;
        }

        .password-requirements {
            font-size: var(--font-size-sm);
            color: var(--text-muted);
            margin-top: var(--spacing-sm);
        }

        .password-requirements li {
            margin-bottom: var(--spacing-xs);
        }
    </style>

    <meta name="csrf-token" content="<?= e($csrfToken ?? '') ?>">
</head>
<body class="auth-page">
    <!-- Header -->
    <header class="auth-header">
        <div class="container">
            <a href="/" class="auth-logo">WatchIt</a>
        </div>
    </header>

    <!-- Flash Messages -->
    <?php if (!empty($flashMessages)): ?>
        <div class="container">
            <?php if (isset($flashMessages['success'])): ?>
                <div class="alert alert-success"><?= e($flashMessages['success']) ?></div>
            <?php endif; ?>
            <?php if (isset($flashMessages['error'])): ?>
                <div class="alert alert-error"><?= e($flashMessages['error']) ?></div>
            <?php endif; ?>
            <?php if (isset($flashMessages['info'])): ?>
                <div class="alert alert-info"><?= e($flashMessages['info']) ?></div>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <!-- Main Content -->
    <main class="auth-container">
        <?= $content ?? '' ?>
    </main>

    <script src="/js/app.js"></script>
</body>
</html>
