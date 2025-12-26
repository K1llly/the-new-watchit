<header class="header">
    <div class="container header-container">
        <!-- Logo -->
        <a href="/" class="header-logo">WatchIt</a>

        <!-- Navigation -->
        <nav class="header-nav">
            <a href="/" class="nav-link <?= activeClass('/') ?>">Home</a>
            <a href="/movies" class="nav-link <?= activeClass('/movies') ?>">Movies</a>
            <?php if ($currentUser): ?>
                <a href="/watchlists" class="nav-link <?= activeClass('/watchlists') ?>">My Watchlist</a>
                <a href="/recommendations" class="nav-link <?= activeClass('/recommendations') ?>">For You</a>
                <?php if (isset($currentUser['role']) && $currentUser['role'] === 'admin'): ?>
                    <a href="/admin" class="nav-link <?= activeClass('/admin') ?>">Admin</a>
                <?php endif; ?>
            <?php endif; ?>
        </nav>

        <!-- Search -->
        <div class="header-search">
            <span class="header-search-icon">&#128269;</span>
            <form action="/movies/search" method="GET">
                <input
                    type="text"
                    name="q"
                    placeholder="Search movies..."
                    autocomplete="off"
                    value="<?= e($_GET['q'] ?? '') ?>"
                >
            </form>
        </div>

        <!-- User Menu -->
        <div class="header-user">
            <?php if ($currentUser): ?>
                <div class="header-dropdown">
                    <a href="/profile">
                        <?php if (!empty($currentUser['avatar_path']) && $currentUser['avatar_path'] !== 'default-avatar.png'): ?>
                            <img
                                src="<?= avatarUrl($currentUser['avatar_path']) ?>"
                                alt="<?= e($currentUser['display_name'] ?? $currentUser['username']) ?>"
                                class="header-avatar"
                            >
                        <?php else: ?>
                            <div class="header-avatar" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; display: flex; align-items: center; justify-content: center; font-weight: 600; font-size: 0.875rem;">
                                <?= strtoupper(substr($currentUser['username'], 0, 1)) ?>
                            </div>
                        <?php endif; ?>
                    </a>
                    <div class="header-dropdown-menu">
                        <div style="padding: var(--spacing-sm) var(--spacing-md); color: var(--text-muted); font-size: var(--font-size-sm); cursor: default;">
                            Signed in as <strong style="color: var(--text-primary);"><?= e($currentUser['username']) ?></strong>
                        </div>
                        <div class="header-dropdown-divider"></div>
                        <a href="/profile" class="header-dropdown-item">My Profile</a>
                        <a href="/profile/ratings" class="header-dropdown-item">My Ratings</a>
                        <a href="/watchlists" class="header-dropdown-item">My Watchlist</a>
                        <?php if (isset($currentUser['role']) && $currentUser['role'] === 'admin'): ?>
                            <div class="header-dropdown-divider"></div>
                            <a href="/admin" class="header-dropdown-item">Admin Panel</a>
                        <?php endif; ?>
                        <div class="header-dropdown-divider"></div>
                        <a href="/profile/edit" class="header-dropdown-item">Settings</a>
                        <form action="/logout" method="POST" style="margin: 0;">
                            <?php
                                $session = \App\Core\Session::getInstance();
                                $token = $session->getCsrfToken();
                            ?>
                            <input type="hidden" name="_token" value="<?= e($token) ?>">
                            <button type="submit" class="header-dropdown-item" style="width: 100%; text-align: left; background: none; border: none; cursor: pointer;">
                                Sign Out
                            </button>
                        </form>
                    </div>
                </div>
            <?php else: ?>
                <a href="/login" class="btn btn-ghost">Sign In</a>
                <a href="/register" class="btn btn-primary">Sign Up</a>
            <?php endif; ?>
        </div>
    </div>
</header>
