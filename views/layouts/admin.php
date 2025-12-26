<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($title) ? e($title) . ' | WatchIt Admin' : 'WatchIt Admin' ?></title>
    <link rel="stylesheet" href="/css/main.css">
    <style>
        .admin-layout {
            display: flex;
            min-height: 100vh;
        }
        .admin-sidebar {
            width: 250px;
            background: var(--bg-secondary);
            padding: var(--spacing-lg);
            border-right: 1px solid var(--border-color);
        }
        .admin-sidebar-logo {
            font-size: var(--font-size-xl);
            font-weight: 700;
            color: var(--accent-red);
            margin-bottom: var(--spacing-xl);
            display: block;
        }
        .admin-nav a {
            display: block;
            padding: var(--spacing-sm) var(--spacing-md);
            color: var(--text-secondary);
            border-radius: var(--radius-sm);
            margin-bottom: var(--spacing-xs);
        }
        .admin-nav a:hover,
        .admin-nav a.active {
            background: var(--bg-hover);
            color: var(--text-primary);
        }
        .admin-main {
            flex: 1;
            padding: var(--spacing-xl);
        }
        .admin-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: var(--spacing-xl);
        }
    </style>
    <meta name="csrf-token" content="<?= e($csrfToken ?? '') ?>">
</head>
<body>
    <div class="admin-layout">
        <aside class="admin-sidebar">
            <a href="/admin" class="admin-sidebar-logo">WatchIt Admin</a>
            <nav class="admin-nav">
                <a href="/admin" class="<?= activeClass('/admin') ?>">Dashboard</a>
                <a href="/admin/movies" class="<?= activeClass('/admin/movies') ?>">Movies</a>
                <a href="/admin/users" class="<?= activeClass('/admin/users') ?>">Users</a>
                <a href="/admin/statistics" class="<?= activeClass('/admin/statistics') ?>">Statistics</a>
                <hr style="border-color: var(--border-color); margin: 1rem 0;">
                <a href="/">Back to Site</a>
            </nav>
        </aside>
        <main class="admin-main">
            <div class="admin-header">
                <h1><?= e($title ?? 'Admin') ?></h1>
                <span class="text-muted">Welcome, <?= e($currentUser['username'] ?? 'Admin') ?></span>
            </div>

            <?php if (!empty($flashMessages)): ?>
                <?php foreach ($flashMessages as $type => $message): ?>
                    <div class="alert alert-<?= $type ?>"><?= e($message) ?></div>
                <?php endforeach; ?>
            <?php endif; ?>

            <?= $content ?? '' ?>
        </main>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script src="/js/app.js"></script>
</body>
</html>
