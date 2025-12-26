<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="WatchIt - Discover your next favorite movie with personalized recommendations">
    <title><?= isset($title) ? e($title) . ' | WatchIt' : 'WatchIt - Movie Recommendation System' ?></title>

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="<?= APP_URL ?>/assets/images/default-avatar.png">

    <!-- Stylesheets -->
    <link rel="stylesheet" href="<?= APP_URL ?>/css/main.css">
    <?php if (isset($styles)): ?>
        <?php foreach ($styles as $style): ?>
            <link rel="stylesheet" href="<?= $style ?>">
        <?php endforeach; ?>
    <?php endif; ?>

    <!-- CSRF Token for AJAX -->
    <meta name="csrf-token" content="<?= e($csrfToken ?? '') ?>">
</head>
<body>
    <!-- Header -->
    <?php include dirname(__DIR__) . '/partials/header.php'; ?>

    <!-- Flash Messages -->
    <?php if (!empty($flashMessages)): ?>
        <div class="container">
            <?php if (isset($flashMessages['success'])): ?>
                <div class="alert alert-success">
                    <?= e($flashMessages['success']) ?>
                </div>
            <?php endif; ?>
            <?php if (isset($flashMessages['error'])): ?>
                <div class="alert alert-error">
                    <?= e($flashMessages['error']) ?>
                </div>
            <?php endif; ?>
            <?php if (isset($flashMessages['warning'])): ?>
                <div class="alert alert-warning">
                    <?= e($flashMessages['warning']) ?>
                </div>
            <?php endif; ?>
            <?php if (isset($flashMessages['info'])): ?>
                <div class="alert alert-info">
                    <?= e($flashMessages['info']) ?>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <!-- Main Content -->
    <main class="main-content">
        <?= $content ?? '' ?>
    </main>

    <!-- Watchlist Modal -->
    <?php if (isset($currentUser)): ?>
        <?php include dirname(__DIR__) . '/partials/watchlist-modal.php'; ?>
    <?php endif; ?>

    <!-- Footer -->
    <?php include dirname(__DIR__) . '/partials/footer.php'; ?>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script src="<?= APP_URL ?>/js/app.js"></script>
    <?php if (isset($scripts)): ?>
        <?php foreach ($scripts as $script): ?>
            <script src="<?= $script ?>"></script>
        <?php endforeach; ?>
    <?php endif; ?>
</body>
</html>
