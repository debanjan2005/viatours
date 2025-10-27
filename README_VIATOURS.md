# 🌍 Viatours - Tour Booking Website

A complete professional tour booking platform built with **Laravel 11**, **Tailwind CSS**, and **MySQL**.

## 🎨 Color Scheme

- **Sherpa Blue** (#034752) - Primary brand color
- **Dark Salmon** (#D47863) - Accent & CTA buttons
- **Avocado Green** (#64A803) - Success states & highlights
- **Summer Blue** (#87DCF0) - Secondary accents
- **Sirocco Gray** (#6D7779) - Text & neutral elements

## ✨ Features

### 🔹 User Side (Frontend)

#### Authentication
- User registration and login
- Password reset functionality
- Profile management (name, email, phone, address)
- Password change

#### Tour Browsing
- **Landing Page** with hero section, featured tours, testimonials
- **Tour Listing** with advanced filters:
  - Search by destination/keyword
  - Filter by category, price range, duration, difficulty
  - Sort by popularity, rating, price
- **Tour Detail Page** with:
  - Image gallery
  - Complete itinerary
  - Inclusions/Exclusions
  - Customer reviews and ratings
  - Available dates calendar
  - Related tours

#### Booking System
- Select tour dates and number of travelers
- Add traveler details
- Apply discount coupons
- Real-time price calculation (with tax)
- Multiple payment gateway support (Razorpay/Stripe/PayPal)
- Booking confirmation with unique booking ID
- Download invoice as PDF

#### User Dashboard
- View all bookings (past, upcoming, cancelled)
- Booking details and status tracking
- Cancel bookings
- Download invoices
- Wishlist management
- Leave reviews for completed tours

#### Support
- Contact form for general queries
- Support ticket system
- FAQ page

### 🔹 Admin Side (Backend)

#### Dashboard
- Overview statistics (bookings, revenue, tours, users)
- Recent bookings list
- Top-selling tours
- Monthly revenue charts

#### Tour Management
- Create, edit, delete tours
- Upload multiple images
- Set pricing, duration, difficulty
- Manage tour categories
- Set tour dates and availability
- Toggle tour active/inactive status

#### Booking Management
- View all bookings with filters
- Update booking status (pending/confirmed/cancelled/completed)
- Process refunds
- View booking details and traveler information

#### User Management
- View all registered users
- View user booking history
- Block/unblock users
- Delete users (except admins)

#### Coupon Management
- Create discount coupons (flat/percentage)
- Set validity period and usage limits
- Apply to specific tours or categories
- Track coupon usage

#### Review Management
- Approve/reject customer reviews
- Delete inappropriate reviews
- Auto-update tour ratings

#### Support Management
- View all support tickets
- Assign tickets to staff
- Update ticket status
- Priority management

#### Reports & Analytics
- Daily/monthly booking reports
- Revenue and tax summaries
- Top-selling tours
- Customer activity analytics

#### Settings
- Site branding (logo, name, footer)
- Payment gateway configuration
- Tax settings (GST/VAT)
- Email notification settings
- Social media links

## 🛠️ Tech Stack

- **Backend**: Laravel 11
- **Frontend**: Blade Templates + Tailwind CSS
- **Database**: MySQL
- **JavaScript**: Alpine.js for interactivity
- **PDF Generation**: DomPDF

## 📦 Installation

### Prerequisites
- PHP 8.2 or higher
- Composer
- MySQL 5.7 or higher
- Node.js & NPM

### Setup Steps

1. **Install Dependencies**
```bash
composer install
npm install
```

2. **Environment Configuration**
```bash
cp .env.example .env
php artisan key:generate
```

3. **Configure Database**
Edit `.env` file:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=viatours
DB_USERNAME=root
DB_PASSWORD=
```

4. **Run Migrations**
```bash
php artisan migrate
```

5. **Create Storage Link**
```bash
php artisan storage:link
```

6. **Seed Database (Optional)**
```bash
php artisan db:seed
```

7. **Build Assets**
```bash
npm run dev
# or for production
npm run build
```

8. **Start Development Server**
```bash
php artisan serve
```

Visit: `http://localhost:8000`

## 👤 Default Admin Account

After seeding, you can create an admin user manually:

```bash
php artisan tinker
```

```php
$user = new App\Models\User();
$user->name = 'Admin';
$user->email = 'admin@viatours.com';
$user->password = bcrypt('password');
$user->role = 'admin';
$user->is_active = true;
$user->save();
```

Login: `admin@viatours.com` / `password`

## 📁 Project Structure

```
viatours/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/          # Admin controllers
│   │   │   ├── HomeController.php
│   │   │   ├── TourController.php
│   │   │   ├── BookingController.php
│   │   │   └── ...
│   │   └── Middleware/
│   │       ├── AdminMiddleware.php
│   │       └── CheckUserActive.php
│   └── Models/
│       ├── Tour.php
│       ├── Booking.php
│       ├── User.php
│       └── ...
├── database/
│   └── migrations/             # All database tables
├── resources/
│   ├── views/
│   │   ├── layouts/
│   │   │   ├── app.blade.php   # User layout
│   │   │   └── admin.blade.php # Admin layout
│   │   ├── home.blade.php
│   │   ├── tours/
│   │   ├── bookings/
│   │   └── admin/
│   └── css/
│       └── app.css
├── routes/
│   └── web.php                 # All routes
└── tailwind.config.js          # Tailwind configuration
```

## 🎯 Key Routes

### Public Routes
- `/` - Home page
- `/tours` - Tour listing
- `/tours/{slug}` - Tour details
- `/contact` - Contact form
- `/faq` - FAQ page

### User Routes (Authenticated)
- `/profile` - User profile
- `/my-bookings` - User bookings
- `/wishlist` - Saved tours
- `/bookings/create/{tour}` - Create booking

### Admin Routes (Admin Only)
- `/admin/dashboard` - Admin dashboard
- `/admin/tours` - Manage tours
- `/admin/bookings` - Manage bookings
- `/admin/users` - Manage users
- `/admin/coupons` - Manage coupons
- `/admin/reviews` - Manage reviews
- `/admin/support` - Support tickets
- `/admin/reports` - Analytics & reports
- `/admin/settings` - Site settings

## 🔐 User Roles

- **user** - Regular customer (default)
- **admin** - Super admin (full access)
- **manager** - Tour manager
- **support** - Support staff

## 💳 Payment Integration

Configure payment gateways in `.env`:

```env
# Razorpay
RAZORPAY_KEY=your_key
RAZORPAY_SECRET=your_secret

# Stripe
STRIPE_KEY=your_key
STRIPE_SECRET=your_secret

# PayPal
PAYPAL_CLIENT_ID=your_client_id
PAYPAL_SECRET=your_secret
```

## 📧 Email Configuration

Configure email in `.env`:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your_username
MAIL_PASSWORD=your_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@viatours.com
MAIL_FROM_NAME="Viatours"
```

## 🎨 Customization

### Colors
Edit `tailwind.config.js` to customize the color scheme.

### Logo & Branding
- Update logo in `resources/views/layouts/app.blade.php`
- Configure site settings via Admin Panel

### Email Templates
Email templates are located in `resources/views/emails/`

## 📱 Responsive Design

- **Mobile**: Bottom navigation, card layout
- **Tablet**: Optimized grid layouts
- **Desktop**: Full sidebar navigation, multi-column grids

## 🌗 Dark Mode

Dark mode is supported throughout the application using Tailwind's dark mode classes.

## 🔒 Security Features

- CSRF protection on all forms
- SQL injection prevention (Eloquent ORM)
- XSS protection
- Password hashing (bcrypt)
- Role-based access control
- User account activation/deactivation

## 📊 Database Schema

### Main Tables
- `users` - User accounts
- `tours` - Tour listings
- `tour_categories` - Tour categories
- `tour_dates` - Available tour dates
- `bookings` - Tour bookings
- `reviews` - Customer reviews
- `coupons` - Discount coupons
- `wishlists` - User wishlists
- `support_tickets` - Support tickets
- `faqs` - FAQ entries
- `site_settings` - Site configuration

## 🚀 Deployment

### Production Checklist
1. Set `APP_ENV=production` in `.env`
2. Set `APP_DEBUG=false`
3. Run `php artisan config:cache`
4. Run `php artisan route:cache`
5. Run `php artisan view:cache`
6. Run `npm run build`
7. Set proper file permissions
8. Configure SSL certificate
9. Set up cron jobs for scheduled tasks

### Cron Jobs
Add to crontab:
```bash
* * * * * cd /path-to-your-project && php artisan schedule:run >> /dev/null 2>&1
```

## 🐛 Troubleshooting

### Common Issues

**Issue**: Images not displaying
**Solution**: Run `php artisan storage:link`

**Issue**: 500 Error
**Solution**: Check `.env` configuration and run `php artisan config:clear`

**Issue**: Styles not loading
**Solution**: Run `npm run dev` or `npm run build`

## 📄 License

This project is open-source and available under the MIT License.

## 👨‍💻 Support

For support and queries:
- Email: support@viatours.com
- Documentation: [Link to docs]

## 🎉 Credits

Built with ❤️ using Laravel, Tailwind CSS, and Alpine.js

---

**Version**: 1.0.0
**Last Updated**: 2024
