@echo off
echo ========================================
echo   WatchIt Setup Script
echo ========================================
echo.

REM Check for PHP
where php >nul 2>&1
if %errorlevel% neq 0 (
    echo [ERROR] PHP not found in PATH!
    echo Please install PHP and add it to your system PATH.
    echo Download from: https://windows.php.net/download/
    echo Or install XAMPP: https://www.apachefriends.org/
    pause
    exit /b 1
)

echo [OK] PHP found
php -v
echo.

REM Check for Composer
where composer >nul 2>&1
if %errorlevel% neq 0 (
    echo [ERROR] Composer not found in PATH!
    echo Please install Composer: https://getcomposer.org/download/
    pause
    exit /b 1
)

echo [OK] Composer found
echo.

REM Run composer dump-autoload
echo Running composer dump-autoload...
composer dump-autoload
if %errorlevel% neq 0 (
    echo [ERROR] Composer dump-autoload failed!
    pause
    exit /b 1
)

echo.
echo ========================================
echo   Setup Complete!
echo ========================================
echo.
echo Next steps:
echo 1. Import database schema in MySQL:
echo    mysql -u root -p moviedb ^< database/schema.sql
echo    mysql -u root -p moviedb ^< database/seeds/genres.sql
echo    mysql -u root -p moviedb ^< database/seeds/movies.sql
echo.
echo 2. Update config/database.php with your MySQL credentials
echo.
echo 3. Start the server:
echo    php -S localhost:8000 -t public
echo.
echo 4. Open browser: http://localhost:8000
echo.
pause
