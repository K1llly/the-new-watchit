<footer class="footer">
    <div class="container">
        <div class="footer-container">
            <div class="footer-section">
                <h4>Navigation</h4>
                <a href="/">Home</a>
                <a href="/movies">Browse Movies</a>
                <a href="/movies/genre/action">Action Movies</a>
                <a href="/movies/genre/comedy">Comedy Movies</a>
                <a href="/movies/genre/drama">Drama Movies</a>
            </div>

            <div class="footer-section">
                <h4>Genres</h4>
                <a href="/movies/genre/sci-fi">Sci-Fi</a>
                <a href="/movies/genre/horror">Horror</a>
                <a href="/movies/genre/romance">Romance</a>
                <a href="/movies/genre/animation">Animation</a>
                <a href="/movies/genre/thriller">Thriller</a>
            </div>

            <div class="footer-section">
                <h4>Account</h4>
                <?php if ($currentUser ?? false): ?>
                    <a href="/profile">My Profile</a>
                    <a href="/watchlists">My Watchlists</a>
                    <a href="/recommendations">Recommendations</a>
                    <a href="/profile/edit">Settings</a>
                <?php else: ?>
                    <a href="/login">Sign In</a>
                    <a href="/register">Create Account</a>
                <?php endif; ?>
            </div>

            <div class="footer-section">
                <h4>About</h4>
                <p class="text-muted" style="font-size: 0.875rem; line-height: 1.6;">
                    WatchIt is a movie recommendation system that helps you discover films based on your preferences.
                    Rate movies, create watchlists, and get personalized recommendations.
                </p>
            </div>
        </div>

        <div class="footer-bottom">
            <p>&copy; <?= date('Y') ?> WatchIt - CENG 361 Web Programming Project</p>
            <p class="mt-1">Built with PHP, MySQL, and collaborative filtering algorithms.</p>
        </div>
    </div>
</footer>
