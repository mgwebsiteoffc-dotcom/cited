@echo off
REM ============================================================
REM  Cited - local setup for Windows + Laragon
REM  Run this from the project root inside Laragon's terminal.
REM ============================================================
setlocal enabledelayedexpansion

echo.
echo ===============================================
echo   Cited - AI Visibility SaaS : local setup
echo ===============================================
echo.

REM ---- 1. Check PHP ----
where php >nul 2>nul
if errorlevel 1 (
    echo [X] PHP not found on PATH.
    echo     Open Laragon - Menu - Tools - Path - Add Laragon to Path, then reopen the terminal.
    pause & exit /b 1
)
for /f "tokens=2" %%v in ('php -r "echo 'PHP '.PHP_VERSION;"') do set PHPV=%%v
echo [OK] PHP !PHPV!

php -r "exit(version_compare(PHP_VERSION,'8.3.0','>=') ? 0 : 1);"
if errorlevel 1 (
    echo [X] Laravel 13 needs PHP 8.3 or newer.
    echo     In Laragon: Menu - PHP - Version - pick 8.3+
    pause & exit /b 1
)

REM ---- 2. Check Composer ----
where composer >nul 2>nul
if errorlevel 1 (
    echo [X] Composer not found. Install from https://getcomposer.org/download/
    pause & exit /b 1
)
echo [OK] Composer found

REM ---- 3. Check Node ----
where npm >nul 2>nul
if errorlevel 1 (
    echo [X] Node.js/npm not found. Install Node 20+ from https://nodejs.org
    pause & exit /b 1
)
echo [OK] Node found

REM ---- 4. Required PHP extensions ----
echo.
echo Checking PHP extensions...
for %%E in (pdo_mysql mbstring openssl tokenizer xml ctype json curl fileinfo) do (
    php -r "exit(extension_loaded('%%E')?0:1);"
    if errorlevel 1 (
        echo   [X] Missing: %%E  -- enable it in php.ini
        set MISSING=1
    ) else (
        echo   [OK] %%E
    )
)
if defined MISSING (
    echo.
    echo Enable the missing extensions in Laragon: Menu - PHP - php.ini
    pause & exit /b 1
)

REM ---- 5. Dependencies ----
echo.
echo Installing PHP dependencies (this takes a minute)...
call composer install --no-interaction
if errorlevel 1 ( echo [X] composer install failed & pause & exit /b 1 )

echo.
echo Installing Node dependencies...
call npm install
if errorlevel 1 ( echo [X] npm install failed & pause & exit /b 1 )

REM ---- 6. Environment ----
if not exist .env (
    copy .env.example .env >nul
    echo [OK] Created .env from .env.example
) else (
    echo [i] .env already exists, leaving it alone
)

php artisan key:generate --force
echo [OK] App key generated

REM ---- 7. Database ----
echo.
echo Creating database 'geosaas' if it does not exist...
mysql -u root -e "CREATE DATABASE IF NOT EXISTS geosaas CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;" 2>nul
if errorlevel 1 (
    echo [!] Could not reach MySQL automatically.
    echo     Make sure Laragon is STARTED, then create the database manually:
    echo        - Laragon - Menu - MySQL - phpMyAdmin  (or HeidiSQL^)
    echo        - Create a database named: geosaas  (collation utf8mb4_unicode_ci^)
    echo     Then re-run this script.
    pause & exit /b 1
)
echo [OK] Database ready

REM ---- 8. Migrate + seed ----
echo.
echo Running migrations and seeding demo data...
php artisan migrate:fresh --seed --force
if errorlevel 1 (
    echo [X] Migration failed. Check DB_USERNAME / DB_PASSWORD in .env
    echo     Laragon default is user "root" with an EMPTY password.
    pause & exit /b 1
)

REM ---- 9. Build assets + storage link ----
echo.
echo Building frontend assets...
call npm run build
php artisan storage:link 2>nul

echo.
echo ===============================================
echo   Setup complete
echo ===============================================
echo.
echo   Start the app:   php artisan serve
echo   Then open:       http://localhost:8000
echo.
echo   Super admin:     admin@cited.in  / password
echo   Agency tenant:   demo@agency.in  / password
echo.
echo   Notifications are SIMULATED (APP_ENV=local) - nothing is
echo   emailed or sent to WhatsApp. Review them under
echo   Admin - Notifications - Delivery log.
echo.
pause
