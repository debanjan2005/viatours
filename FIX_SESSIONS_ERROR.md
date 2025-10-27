# 🔧 Fix Sessions Table Error

## ❌ Error
```
Table 'viatours.sessions' doesn't exist
```

## ✅ Quick Fix

### Option 1: Using MySQL Command Line (Fastest)

```bash
mysql -u root -p viatours < fix_sessions.sql
```

### Option 2: Using phpMyAdmin

1. Open http://localhost/phpmyadmin
2. Select `viatours` database
3. Click "SQL" tab
4. Copy and paste this SQL:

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

5. Click "Go"

### Option 3: Using Artisan Command

Run these commands:

```bash
# Clear everything
php artisan config:clear
php artisan cache:clear

# Run the migration
php artisan migrate:fresh --seed --seeder=ViatoursSeeder
```

**Warning**: This will delete all data and recreate everything!

---

## ✅ After Fixing

1. Restart the Laravel server:
```bash
php artisan serve
```

2. Visit: http://localhost:8000/login

3. Login with:
   - Email: `admin@gmail.com`
   - Password: `123456789`

---

## 🎯 Why This Happened

Laravel uses database sessions by default (configured in `.env` as `SESSION_DRIVER=database`), which requires a `sessions` table. This table wasn't created during the initial migration.

---

## ✅ Verification

After fixing, you should be able to:
- ✅ Login without errors
- ✅ Access admin dashboard
- ✅ Navigate all pages
- ✅ Sessions work properly

---

**The fix_sessions.sql file has been created for you!**
