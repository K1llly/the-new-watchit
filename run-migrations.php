<?php
/**
 * WatchIt Migration Runner
 * Runs all database migrations using PHP
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/config/constants.php';

echo "==========================================\n";
echo "   WatchIt Migration Runner\n";
echo "==========================================\n\n";

// Load database configuration
$dbConfig = require __DIR__ . '/config/database.php';

try {
    // Create PDO connection
    $dsn = "mysql:host={$dbConfig['host']};port={$dbConfig['port']};dbname={$dbConfig['database']};charset={$dbConfig['charset']}";
    $pdo = new PDO($dsn, $dbConfig['username'], $dbConfig['password']);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "✓ Connected to database: {$dbConfig['database']}\n\n";

    // Define migrations in order
    $migrations = [
        '001_create_user_favorites.sql' => 'Create user_favorites table',
        '002_enhance_similarity_cache.sql' => 'Enhance user_similarity_cache table',
        '003_create_analytics_tables.sql' => 'Create analytics tables',
        '004_set_all_watchlists_private.sql' => 'Set all watchlists to private',
    ];

    $successCount = 0;
    $failCount = 0;

    foreach ($migrations as $filename => $description) {
        $filepath = __DIR__ . '/database/migrations/' . $filename;

        echo "Running: $filename\n";
        echo "Description: $description\n";

        if (!file_exists($filepath)) {
            echo "✗ ERROR: Migration file not found!\n\n";
            $failCount++;
            continue;
        }

        // Read migration file
        $sql = file_get_contents($filepath);

        if (empty($sql)) {
            echo "✗ ERROR: Migration file is empty!\n\n";
            $failCount++;
            continue;
        }

        try {
            // Split by semicolon to handle multiple statements
            $statements = array_filter(
                array_map('trim', explode(';', $sql)),
                function($stmt) { return !empty($stmt); }
            );

            $pdo->beginTransaction();

            foreach ($statements as $statement) {
                // Skip comments and empty lines
                if (empty($statement) || strpos(trim($statement), '--') === 0) {
                    continue;
                }

                $pdo->exec($statement);
            }

            $pdo->commit();

            echo "✓ SUCCESS: Migration completed\n\n";
            $successCount++;

        } catch (PDOException $e) {
            $pdo->rollBack();

            // Check if error is "table already exists" - treat as success
            if (strpos($e->getMessage(), 'already exists') !== false ||
                strpos($e->getMessage(), 'Duplicate column') !== false) {
                echo "✓ SKIPPED: Already applied (table/column exists)\n\n";
                $successCount++;
            } else {
                echo "✗ ERROR: " . $e->getMessage() . "\n\n";
                $failCount++;
            }
        }
    }

    echo "==========================================\n";
    echo "   MIGRATION SUMMARY\n";
    echo "==========================================\n";
    echo "Total migrations: " . count($migrations) . "\n";
    echo "Successful: $successCount\n";
    echo "Failed: $failCount\n\n";

    if ($failCount === 0) {
        echo "✓ ALL MIGRATIONS COMPLETED SUCCESSFULLY!\n\n";

        // Verify the tables exist
        echo "Verifying tables...\n";
        $tables = ['user_favorites', 'user_activity_log', 'daily_statistics'];
        foreach ($tables as $table) {
            $stmt = $pdo->query("SHOW TABLES LIKE '$table'");
            if ($stmt->rowCount() > 0) {
                echo "✓ $table exists\n";
            } else {
                echo "✗ $table NOT found\n";
            }
        }

        echo "\n✓ WatchIt database is ready!\n";
        echo "\nYou can now:\n";
        echo "1. Start the server: php -S localhost:8000 -t public\n";
        echo "2. Or use: start-server.bat\n";
        echo "3. Visit: http://localhost:8000\n";
        echo "4. Login with: admin / Admin123!\n";

    } else {
        echo "⚠ Some migrations failed. Please check the errors above.\n";
    }

} catch (PDOException $e) {
    echo "✗ DATABASE CONNECTION ERROR:\n";
    echo $e->getMessage() . "\n\n";
    echo "Please check:\n";
    echo "1. MySQL/MariaDB is running\n";
    echo "2. Database 'moviedb' exists\n";
    echo "3. config/database.php has correct credentials\n";
    exit(1);
}

echo "\n";
