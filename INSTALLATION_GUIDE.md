# 🚀 Viatours Installation Guide

## Quick Start (5 Minutes)

### Step 1: Install Dependencies
```bash
composer install
npm install
```

### Step 2: Environment Setup
```bash
# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate
```

### Step 3: Configure Database
Edit `.env` file and set your database credentials:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=viatours
DB_USERNAME=root
DB_PASSWORD=your_password
```

### Step 4: Run Migrations & Seed Data
```bash
# Create database tables
php artisan migrate

# Seed sample data (tours, users, categories)
php artisan db:seed --class=ViatoursSeeder
```

### Step 5: Create Storage Link
```bash
php artisan storage:link
```

### Step 6: Build Frontend Assets
```bash
# For development
npm run dev

# For production
npm run build
```

### Step 7: Start Server
```bash
php artisan serve
```

Visit: **http://localhost:8000**

## 🔐 Default Login Credentials

### Admin Account
- **Email**: admin@viatours.com
- **Password**: password

### Test User Accounts
- **Email**: john@example.com | **Password**: password
- **Email**: jane@example.com | **Password**: password

## 📋 What's Included in Sample Data

✅ **6 Tour Categories**: Adventure, Beach, Cultural, Wildlife, Honeymoon, Family
✅ **6 Sample Tours**: With images, descriptions, itineraries
✅ **Tour Dates**: 6 available dates per tour
✅ **2 Active Coupons**: WELCOME10 (10% off), SUMMER50 ($50 off)
✅ **5 FAQ Entries**: Common questions answered
✅ **Site Settings**: Pre-configured

## 🎨 Customization

### Change Colors
Edit `tailwind.config.js`:
```javascript
colors: {
  'sherpa-blue': { DEFAULT: '#034752', ... },
  'dark-salmon': { DEFAULT: '#D47863', ... },
  // ... customize as needed
}
```

### Update Logo
Edit `resources/views/layouts/app.blade.php` (line ~20)

### Configure Payment Gateway
Add to `.env`:
```env
RAZORPAY_KEY=your_key
RAZORPAY_SECRET=your_secret
```

## 🔧 Optional Configuration

### Email Setup (for notifications)
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your_username
MAIL_PASSWORD=your_password
```

### Queue Configuration (for background jobs)
```env
QUEUE_CONNECTION=database
```
Then run: `php artisan queue:work`

## 📱 Testing the Application

### User Flow
1. Browse tours at `/tours`
2. View tour details
3. Register/Login
4. Book a tour
5. View bookings at `/my-bookings`

### Admin Flow
1. Login as admin
2. Go to `/admin/dashboard`
3. Manage tours, bookings, users
4. View reports

## 🐛 Troubleshooting

### Issue: "Class not found" errors
**Solution**:
```bash
composer dump-autoload
php artisan config:clear
php artisan cache:clear
```

### Issue: Images not showing
**Solution**:
```bash
php artisan storage:link
```

### Issue: Styles not loading
**Solution**:
```bash
npm run dev
# or
npm run build
```

### Issue: Database connection error
**Solution**: Check `.env` database credentials and ensure MySQL is running

### Issue: Permission denied
**Solution** (Linux/Mac):
```bash
chmod -R 775 storage bootstrap/cache
```

## 📊 Database Structure

The seeder creates these tables:
- `users` - 3 users (1 admin, 2 customers)
- `tour_categories` - 6 categories
- `tours` - 6 sample tours
- `tour_dates` - 36 available dates
- `coupons` - 2 active coupons
- `faqs` - 5 FAQ entries
- `site_settings` - 6 configuration settings

## 🚀 Production Deployment

### Before Deploying
```bash
# Set production environment
APP_ENV=production
APP_DEBUG=false

# Optimize application
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Build production assets
npm run build
```

### File Permissions
```bash
chmod -R 755 /path/to/viatours
chmod -R 775 storage bootstrap/cache
```

### Web Server Configuration

#### Apache (.htaccess already included)
Point document root to `/public`

#### Nginx
```nginx
server {
    listen 80;
    server_name yourdomain.com;
    root /path/to/viatours/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    index index.php;

    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

## 📞 Support

Need help? Check:
- README_VIATOURS.md for detailed documentation
- Laravel documentation: https://laravel.com/docs
- Tailwind CSS: https://tailwindcss.com/docs

## ✅ Post-Installation Checklist

- [ ] Database migrated successfully
- [ ] Sample data seeded
- [ ] Storage link created
- [ ] Assets compiled
- [ ] Can access homepage
- [ ] Can login as admin
- [ ] Can browse tours
- [ ] Can create booking (test mode)

---

**Congratulations!** 🎉 Your Viatours application is ready to use!
