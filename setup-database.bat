@echo off
echo ==========================================
echo    WatchIt Database Setup
echo ==========================================
echo.
echo This will set up your WatchIt database.
echo.
echo Prerequisites:
echo - MySQL/MariaDB must be running
echo - You need MySQL root password (if set)
echo.
pause

echo.
echo Step 1: Creating/updating database schema...
echo.

REM Try to find MySQL
set MYSQL_PATH=
if exist "C:\xampp\mysql\bin\mysql.exe" set MYSQL_PATH=C:\xampp\mysql\bin\mysql.exe
if exist "C:\Program Files\MySQL\MySQL Server 8.0\bin\mysql.exe" set MYSQL_PATH="C:\Program Files\MySQL\MySQL Server 8.0\bin\mysql.exe"
if exist "C:\Program Files\MySQL\MySQL Server 5.7\bin\mysql.exe" set MYSQL_PATH="C:\Program Files\MySQL\MySQL Server 5.7\bin\mysql.exe"

if "%MYSQL_PATH%"=="" (
    echo WARNING: MySQL not found in standard locations.
    echo.
    echo Please run these commands manually:
    echo.
    echo   mysql -u root -p ^< database\schema.sql
    echo   php run-migrations.php
    echo.
    pause
    exit /b 1
)

echo Found MySQL at: %MYSQL_PATH%
echo.
echo Running schema...
%MYSQL_PATH% -u root -p < database\schema.sql

if %errorlevel% neq 0 (
    echo.
    echo ERROR: Schema setup failed!
    echo Please check your MySQL connection and try again.
    pause
    exit /b 1
)

echo.
echo ✓ Schema loaded successfully!
echo.
echo Step 2: Running migrations...
echo.

php run-migrations.php

echo.
echo ==========================================
echo    Setup Complete!
echo ==========================================
echo.
echo Your WatchIt database is now ready!
echo.
echo Next steps:
echo 1. Start the server: start-server.bat
echo 2. Visit: http://localhost:8000
echo 3. Login with: admin / Admin123!
echo.
pause
