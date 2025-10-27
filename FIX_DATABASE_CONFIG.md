# 🔧 Fix Database Configuration Error

## ❌ Error You're Seeing

```
SQLSTATE[HY000]: General error: 1 no such function: MONTH
Connection: sqlite
```

## 🎯 The Problem

Your `.env` file is configured to use **SQLite** but the application needs **MySQL**.

---

## ✅ Solution: Update .env File

### Step 1: Open .env File
Open `c:\xampp\htdocs\Tour_and_travel\viatours\.env`

### Step 2: Find Database Section
Look for these lines (around line 23-28):
```env
DB_CONNECTION=sqlite
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=laravel
# DB_USERNAME=root
# DB_PASSWORD=
```

### Step 3: Change to MySQL
Replace with:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=viatours
DB_USERNAME=root
DB_PASSWORD=
```

**Note**: If your MySQL has a password, add it after `DB_PASSWORD=`

### Step 4: Save the File

### Step 5: Clear Config Cache
Run this command:
```bash
php artisan config:clear
```

### Step 6: Restart Server
Stop the server (Ctrl+C) and start again:
```bash
php artisan serve
```

---

## 🔄 If Database Doesn't Exist

If you get "Unknown database 'viatours'" error:

### Option 1: Create via MySQL Command Line
```bash
mysql -u root -p
CREATE DATABASE viatours CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
EXIT;
```

### Option 2: Create via phpMyAdmin
1. Open http://localhost/phpmyadmin
2. Click "New" in the left sidebar
3. Database name: `viatours`
4. Collation: `utf8mb4_unicode_ci`
5. Click "Create"

### Then Run Migrations Again
```bash
php artisan migrate:fresh --seed --seeder=ViatoursSeeder
```

---

## ✅ Correct .env Configuration

Your `.env` should have:

```env
APP_NAME=Viatours
APP_ENV=local
APP_KEY=base64:your-key-here
APP_DEBUG=true
APP_URL=http://localhost:8000

# MySQL Database (NOT sqlite)
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=viatours
DB_USERNAME=root
DB_PASSWORD=

SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=database
```

---

## 🎯 Quick Fix Commands

Run these in order:

```bash
# 1. Clear config
php artisan config:clear

# 2. Test database connection
php artisan tinker
>>> DB::connection()->getPdo();
>>> exit

# 3. If connection works, refresh database
php artisan migrate:fresh --seed --seeder=ViatoursSeeder

# 4. Restart server
php artisan serve
```

---

## ✅ Verification

After fixing, you should see:
- ✅ No "sqlite" in error messages
- ✅ Dashboard loads with statistics
- ✅ Tours display correctly
- ✅ No database errors

---

## 🐛 Common Issues

### "Access denied for user 'root'"
**Solution**: Add your MySQL password
```env
DB_PASSWORD=your_mysql_password
```

### "Unknown database 'viatours'"
**Solution**: Create the database first (see above)

### "SQLSTATE[HY000] [2002] No connection"
**Solution**: Start MySQL/XAMPP
- Open XAMPP Control Panel
- Click "Start" for MySQL

---

## 📝 Remember

**Always use MySQL, not SQLite** for this project because:
- The code uses MySQL-specific functions (MONTH, YEAR, etc.)
- Better performance for production
- More features available

---

**After updating .env, restart your Laravel server!**
