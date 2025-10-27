# 🔧 Login Troubleshooting Guide

## ✅ Verified: Your Credentials Are Correct!

**Email**: `admin@gmail.com`
**Password**: `123456789`

The admin user exists and the password is correct in the database.

---

## 🔍 If Login Still Fails

### Issue: "The provided credentials do not match our records"

This error can happen even when credentials are correct. Here are the fixes:

### Fix 1: Clear All Caches (Try This First)

```bash
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear
```

Then restart the server:
```bash
# Stop server (Ctrl+C)
php artisan serve
```

### Fix 2: Check Sessions Table

The sessions table might be missing or incorrect. Run this SQL in phpMyAdmin:

1. Open http://localhost/phpmyadmin
2. Select `viatours` database
3. Click "SQL" tab
4. Paste and run:

```sql
DROP TABLE IF EXISTS sessions;

CREATE TABLE sessions (
    id VARCHAR(255) NOT NULL PRIMARY KEY,
    user_id BIGINT UNSIGNED NULL,
    ip_address VARCHAR(45) NULL,
    user_agent TEXT NULL,
    payload LONGTEXT NOT NULL,
    last_activity INT NOT NULL,
    INDEX sessions_user_id_index (user_id),
    INDEX sessions_last_activity_index (last_activity)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### Fix 3: Verify .env Configuration

Make sure your `.env` has:

```env
SESSION_DRIVER=database
SESSION_LIFETIME=120
```

### Fix 4: Reset Password Manually

If nothing works, run this:

```bash
php test_login.php
```

This will verify and reset the password if needed.

---

## 🎯 Step-by-Step Login Process

1. **Make sure both terminals are running**:
   - Terminal 1: `npm run dev` (Vite)
   - Terminal 2: `php artisan serve` (Laravel)

2. **Visit**: http://localhost:8000/login

3. **Enter credentials**:
   - Email: `admin@gmail.com`
   - Password: `123456789`

4. **Click "Sign In"**

5. **You should be redirected to**: http://localhost:8000/admin/dashboard

---

## ✅ Verification Scripts Created

I've created helper scripts for you:

### check_admin.php
Checks if admin user exists:
```bash
php check_admin.php
```

### test_login.php
Tests and fixes login credentials:
```bash
php test_login.php
```

---

## 🐛 Common Issues

### Issue: "CSRF token mismatch"
**Solution**: Clear browser cache and cookies, or use incognito mode

### Issue: "Session store not set"
**Solution**: Make sure sessions table exists (see Fix 2 above)

### Issue: "Too many login attempts"
**Solution**: Wait 1 minute or clear cache:
```bash
php artisan cache:clear
```

### Issue: Redirects to login after successful login
**Solution**: 
1. Check if sessions table exists
2. Clear browser cookies
3. Make sure `is_active` is true for the user

---

## 🔐 Alternative: Create New Admin User

If all else fails, create a fresh admin user:

```bash
php artisan tinker
```

Then paste:
```php
\App\Models\User::create([
    'name' => 'New Admin',
    'email' => 'newadmin@gmail.com',
    'password' => bcrypt('newpassword123'),
    'role' => 'admin',
    'is_active' => true,
    'phone' => '+1234567890',
]);
```

Press `Ctrl+C` to exit tinker.

Then login with:
- Email: `newadmin@gmail.com`
- Password: `newpassword123`

---

## ✅ Current Status

Based on my tests:
- ✅ Admin user exists
- ✅ Email is correct: admin@gmail.com
- ✅ Password is correct: 123456789
- ✅ Password hash matches
- ✅ User is active
- ✅ Role is admin

**The credentials are 100% correct!**

If login fails, it's likely a session or cache issue. Follow Fix 1 and Fix 2 above.

---

## 📞 Quick Fix Command

Run all fixes at once:

```bash
php artisan config:clear && php artisan cache:clear && php artisan route:clear && php artisan view:clear && php test_login.php
```

Then restart the server and try logging in again.

---

**Your credentials are verified and working!** 🎉
