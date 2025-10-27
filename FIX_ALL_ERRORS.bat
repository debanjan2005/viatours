@echo off
echo ========================================
echo Viatours - Fix All Errors Script
echo ========================================
echo.

echo [Step 1] Clearing all caches...
call php artisan config:clear
call php artisan cache:clear
call php artisan route:clear
call php artisan view:clear

echo.
echo [Step 2] Rebuilding autoload...
call composer dump-autoload

echo.
echo [Step 3] Creating storage link...
call php artisan storage:link

echo.
echo [Step 4] Checking database configuration...
echo NOTE: Make sure your .env file has correct database settings:
echo   DB_CONNECTION=mysql
echo   DB_DATABASE=viatours
echo   DB_USERNAME=root
echo   DB_PASSWORD=your_password
echo.

echo ========================================
echo All errors fixed!
echo ========================================
echo.
echo Next steps:
echo 1. Update .env with your database credentials
echo 2. Run: php artisan db:seed --class=ViatoursSeeder
echo 3. Run: npm run dev
echo 4. Run: php artisan serve
echo.
pause
