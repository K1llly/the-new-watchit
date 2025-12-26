<?php
/**
 * Seed Users and Ratings
 * Creates 100 users and generates realistic ratings/reviews
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../../config/constants.php';

echo "==========================================\n";
echo "   WatchIt User & Rating Seeder\n";
echo "==========================================\n\n";

// Load database configuration
$dbConfig = require __DIR__ . '/../../config/database.php';

try {
    $dsn = "mysql:host={$dbConfig['host']};port={$dbConfig['port']};dbname={$dbConfig['database']};charset={$dbConfig['charset']}";
    $pdo = new PDO($dsn, $dbConfig['username'], $dbConfig['password']);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "✓ Connected to database: {$dbConfig['database']}\n\n";

    // Sample review templates
    $reviewTemplates = [
        "Amazing movie! Loved every minute of it.",
        "Great cinematography and excellent acting.",
        "One of the best films I've seen this year.",
        "Highly recommended! A must-watch.",
        "Brilliant storytelling and direction.",
        "The plot kept me engaged throughout.",
        "Fantastic performances by the entire cast.",
        "A masterpiece in its own right.",
        "Could have been better, but still enjoyable.",
        "Decent movie, worth watching once.",
        "Not bad, but nothing special either.",
        "Had high expectations but was disappointed.",
        "Overrated in my opinion.",
        "Waste of time, wouldn't recommend.",
        "Slow paced but beautifully shot.",
        "Emotional rollercoaster, loved it!",
        "Perfect blend of action and drama.",
        "The ending was unexpected and brilliant.",
        "Great movie for a weekend watch.",
        "Visually stunning with a weak plot.",
    ];

    // Generate password hash (same for all: password123)
    $passwordHash = password_hash('password123', PASSWORD_BCRYPT, ['cost' => 12]);

    // Step 1: Create 100 users
    echo "Step 1: Creating 100 users...\n";
    echo "-----------------------------\n";

    $userIds = [];
    $stmt = $pdo->prepare(
        "INSERT INTO users (username, email, password_hash, display_name, role, created_at) 
         VALUES (?, ?, ?, ?, 'user', NOW())"
    );

    for ($i = 1; $i <= 100; $i++) {
        $username = "user" . $i;
        $email = "user{$i}@watchit.com";
        $displayName = "Movie Fan {$i}";

        try {
            $stmt->execute([$username, $email, $passwordHash, $displayName]);
            $userIds[] = $pdo->lastInsertId();
            
            if ($i % 20 == 0) {
                echo "  Created $i users...\n";
            }
        } catch (PDOException $e) {
            if (strpos($e->getMessage(), 'Duplicate entry') !== false) {
                // User already exists, get their ID
                $existingUser = $pdo->query("SELECT id FROM users WHERE username = '$username'")->fetch();
                $userIds[] = $existingUser['id'];
            } else {
                throw $e;
            }
        }
    }

    echo "✓ Created/verified 100 users\n\n";

    // Step 2: Get all movies
    echo "Step 2: Getting all movies...\n";
    echo "-----------------------------\n";

    $movies = $pdo->query("SELECT id FROM movies")->fetchAll(PDO::FETCH_COLUMN);
    $totalMovies = count($movies);

    echo "✓ Found $totalMovies movies\n\n";

    // Step 3: Generate ratings
    echo "Step 3: Generating ratings...\n";
    echo "-----------------------------\n";

    $ratingStmt = $pdo->prepare(
        "INSERT INTO ratings (user_id, movie_id, rating, review, created_at) 
         VALUES (?, ?, ?, ?, ?)
         ON DUPLICATE KEY UPDATE rating = VALUES(rating), review = VALUES(review)"
    );

    $totalRatings = 0;
    $totalReviews = 0;

    foreach ($userIds as $userId) {
        // Each user rates between 10-50 random movies
        $numRatings = rand(10, 50);
        $randomMovies = array_rand(array_flip($movies), min($numRatings, $totalMovies));
        
        if (!is_array($randomMovies)) {
            $randomMovies = [$randomMovies];
        }

        foreach ($randomMovies as $movieId) {
            // Generate rating (1-5, with bias towards higher ratings)
            $rand = rand(1, 100);
            if ($rand <= 5) $rating = 1;
            elseif ($rand <= 15) $rating = 2;
            elseif ($rand <= 35) $rating = 3;
            elseif ($rand <= 70) $rating = 4;
            else $rating = 5;

            // 30% chance of adding a review
            $review = null;
            if (rand(1, 100) <= 30) {
                $review = $reviewTemplates[array_rand($reviewTemplates)];
                $totalReviews++;
            }

            // Random created date (within last 6 months)
            $daysAgo = rand(0, 180);
            $createdAt = date('Y-m-d H:i:s', strtotime("-$daysAgo days"));

            $ratingStmt->execute([$userId, $movieId, $rating, $review, $createdAt]);
            $totalRatings++;
        }

        if ($userId % 20 == 0) {
            echo "  Processed " . array_search($userId, $userIds) + 1 . " users...\n";
        }
    }

    echo "✓ Created $totalRatings ratings\n";
    echo "✓ Created $totalReviews reviews\n\n";

    // Step 4: Verify statistics
    echo "Step 4: Verifying database statistics...\n";
    echo "----------------------------------------\n";

    $stats = $pdo->query("
        SELECT 
            COUNT(DISTINCT user_id) as total_users,
            COUNT(*) as total_ratings,
            COUNT(CASE WHEN review IS NOT NULL THEN 1 END) as total_reviews,
            AVG(rating) as avg_rating
        FROM ratings
    ")->fetch(PDO::FETCH_ASSOC);

    echo "  Total users with ratings: {$stats['total_users']}\n";
    echo "  Total ratings: {$stats['total_ratings']}\n";
    echo "  Total reviews: {$stats['total_reviews']}\n";
    echo "  Average rating: " . number_format($stats['avg_rating'], 2) . "\n\n";

    // Step 5: Show sample of most rated movies
    echo "Step 5: Top 10 most rated movies...\n";
    echo "------------------------------------\n";

    $topMovies = $pdo->query("
        SELECT m.title, m.average_rating, m.total_ratings
        FROM movies m
        ORDER BY m.total_ratings DESC
        LIMIT 10
    ")->fetchAll(PDO::FETCH_ASSOC);

    foreach ($topMovies as $movie) {
        echo sprintf("  %-50s | Rating: %.1f | Ratings: %d\n", 
            substr($movie['title'], 0, 50),
            $movie['average_rating'],
            $movie['total_ratings']
        );
    }

    echo "\n";
    echo "==========================================\n";
    echo "   SEEDING COMPLETE!\n";
    echo "==========================================\n";
    echo "\nYour database now has:\n";
    echo "  • 100+ users (user1 to user100)\n";
    echo "  • {$stats['total_ratings']} ratings\n";
    echo "  • {$stats['total_reviews']} reviews\n";
    echo "  • All user passwords: password123\n\n";
    echo "The Pearson correlation algorithm now has\n";
    echo "enough data to generate recommendations!\n\n";

} catch (PDOException $e) {
    echo "✗ ERROR: " . $e->getMessage() . "\n";
    exit(1);
}
