@echo off
echo ========================================
echo   Starting WatchIt Development Server
echo ========================================
echo.
echo Server will start at: http://localhost:8000
echo Press Ctrl+C to stop the server
echo.
php -S localhost:8000 -t public
