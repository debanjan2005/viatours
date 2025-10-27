@echo off
echo ========================================
echo Viatours Setup Script
echo ========================================
echo.

echo [1/7] Installing Composer dependencies...
call composer install
if %errorlevel% neq 0 goto :error

echo.
echo [2/7] Installing NPM dependencies...
call npm install
if %errorlevel% neq 0 goto :error

echo.
echo [3/7] Copying environment file...
if not exist .env (
    copy .env.example .env
    echo .env file created
) else (
    echo .env file already exists
)

echo.
echo [4/7] Generating application key...
call php artisan key:generate

echo.
echo [5/7] Running database migrations...
call php artisan migrate
if %errorlevel% neq 0 goto :error

echo.
echo [6/7] Seeding sample data...
call php artisan db:seed --class=ViatoursSeeder

echo.
echo [7/7] Creating storage link...
call php artisan storage:link

echo.
echo ========================================
echo Setup Complete!
echo ========================================
echo.
echo Next steps:
echo 1. Configure your database in .env file
echo 2. Run: npm run dev (for development)
echo 3. Run: php artisan serve
echo 4. Visit: http://localhost:8000
echo.
echo Default Admin Login:
echo Email: admin@viatours.com
echo Password: password
echo.
pause
goto :end

:error
echo.
echo ========================================
echo ERROR: Setup failed!
echo ========================================
echo Please check the error messages above.
pause
exit /b 1

:end
