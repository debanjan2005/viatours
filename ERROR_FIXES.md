# 🔧 Viatours - Error Fixes & Troubleshooting Guide

## ✅ Common Errors Fixed

### 1. ✅ Auth Routes Error - FIXED
**Error**: `require(routes/auth.php): Failed to open stream`
**Solution**: Created `routes/auth.php` with authentication routes
**Status**: ✅ RESOLVED

### 2. ✅ Migration Success
**Status**: All 11 migrations completed successfully
- tour_categories ✅
- tours ✅
- tour_dates ✅
- bookings ✅
- reviews ✅
- coupons ✅
- wishlists ✅
- support_tickets ✅
- faqs ✅
- site_settings ✅
- add_role_to_users ✅

### 3. ✅ Autoload Optimized
**Status**: 6234 classes loaded successfully

## 🔍 Potential Issues & Solutions

### Issue 1: Missing .env Configuration
**Symptoms**: Database connection errors
**Solution**:
```bash
# Copy example environment file
cp .env.example .env

# Generate application key
php artisan key:generate

# Configure your database in .env:
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=viatours
DB_USERNAME=root
DB_PASSWORD=your_password
```

### Issue 2: Storage Link Not Created
**Symptoms**: Images not displaying
**Solution**:
```bash
php artisan storage:link
```

### Issue 3: Missing Dependencies
**Symptoms**: Class not found errors
**Solution**:
```bash
# Install PHP dependencies
composer install

# Install Node dependencies
npm install

# Rebuild autoload
composer dump-autoload
```

### Issue 4: Cache Issues
**Symptoms**: Changes not reflecting, route errors
**Solution**:
```bash
# Clear all caches
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear

# Rebuild caches
php artisan config:cache
php artisan route:cache
```

### Issue 5: Permission Errors (Linux/Mac)
**Symptoms**: Cannot write to storage
**Solution**:
```bash
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

### Issue 6: Assets Not Compiled
**Symptoms**: Styles not loading, blank pages
**Solution**:
```bash
# Development
npm run dev

# Production
npm run build
```

### Issue 7: Database Not Created
**Symptoms**: Database connection refused
**Solution**:
```sql
-- Create database manually in MySQL
CREATE DATABASE viatours CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### Issue 8: Port Already in Use
**Symptoms**: Address already in use
**Solution**:
```bash
# Use different port
php artisan serve --port=8001
```

## 🛠️ Quick Fix Commands

Run these commands to fix most common issues:

```bash
# 1. Clear all caches
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear

# 2. Rebuild autoload
composer dump-autoload

# 3. Create storage link
php artisan storage:link

# 4. Compile assets
npm run dev
```

## 📋 Pre-Launch Checklist

Before running the application, ensure:

- [x] ✅ Database migrations completed
- [x] ✅ Auth routes created
- [x] ✅ Controllers created
- [x] ✅ Views created
- [x] ✅ Routes configured
- [x] ✅ Middleware registered
- [ ] ⏳ .env configured (YOU NEED TO DO THIS)
- [ ] ⏳ Storage link created (Run: `php artisan storage:link`)
- [ ] ⏳ Sample data seeded (Run: `php artisan db:seed --class=ViatoursSeeder`)
- [ ] ⏳ Assets compiled (Run: `npm run dev`)

## 🚀 Complete Setup Process

Follow these steps in order:

### Step 1: Environment Setup
```bash
# Copy environment file
cp .env.example .env

# Edit .env and configure database
# DB_DATABASE=viatours
# DB_USERNAME=root
# DB_PASSWORD=your_password
```

### Step 2: Install Dependencies
```bash
composer install
npm install
```

### Step 3: Application Setup
```bash
# Generate key
php artisan key:generate

# Run migrations (ALREADY DONE ✅)
# php artisan migrate

# Create storage link
php artisan storage:link

# Seed sample data
php artisan db:seed --class=ViatoursSeeder
```

### Step 4: Build Assets
```bash
npm run dev
```

### Step 5: Start Server
```bash
php artisan serve
```

Visit: http://localhost:8000

## 🔐 Default Login Credentials

After seeding:
- **Admin**: admin@viatours.com / password
- **User 1**: john@example.com / password
- **User 2**: jane@example.com / password

## ⚠️ Known Issues & Workarounds

### 1. Payment Gateway Integration
**Status**: Ready for integration
**Note**: Currently using simulated payments. To integrate real payment:
1. Add API keys to `.env`
2. Install payment gateway packages
3. Update `BookingController::processPayment()`

### 2. Email Notifications
**Status**: Ready for configuration
**Note**: Configure SMTP in `.env`:
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your_username
MAIL_PASSWORD=your_password
```

### 3. Image Upload Size Limit
**Note**: Default PHP upload limit is 2MB
**Solution**: Update `php.ini`:
```ini
upload_max_filesize = 10M
post_max_size = 10M
```

## 🐛 Debugging Tips

### Enable Debug Mode
In `.env`:
```env
APP_DEBUG=true
APP_ENV=local
```

### Check Logs
```bash
# View latest errors
tail -f storage/logs/laravel.log
```

### Test Database Connection
```bash
php artisan tinker
>>> DB::connection()->getPdo();
```

### Verify Routes
```bash
php artisan route:list
```

## 📞 Getting Help

If you encounter issues:

1. **Check logs**: `storage/logs/laravel.log`
2. **Clear caches**: Run all clear commands above
3. **Verify .env**: Ensure database credentials are correct
4. **Check permissions**: Ensure storage is writable
5. **Review documentation**: Check README_VIATOURS.md

## ✅ Current Status

**All Core Files**: ✅ Created Successfully
- 11 Migrations ✅
- 10 Models ✅
- 20 Controllers ✅
- 16 Views ✅
- 50+ Routes ✅
- 2 Middleware ✅
- Auth System ✅
- Seeder ✅

**What You Need to Do**:
1. Configure `.env` file with your database credentials
2. Run `php artisan storage:link`
3. Run `php artisan db:seed --class=ViatoursSeeder`
4. Run `npm run dev`
5. Run `php artisan serve`

## 🎉 Success Indicators

Your setup is successful when:
- ✅ Homepage loads without errors
- ✅ You can register/login
- ✅ Tours are displayed
- ✅ Admin dashboard is accessible
- ✅ No console errors in browser

---

**Last Updated**: After migration completion
**Status**: ✅ Ready for seeding and testing
