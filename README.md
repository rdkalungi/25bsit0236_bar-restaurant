# Restaurant Website - Setup Guide

## 📋 Project Overview
A dynamic Bar & Restaurant website built with PHP and MySQL, featuring:
- Home page with features showcase
- Dynamic menu management system
- Online reservation system
- Contact form
- Admin dashboard for management
- Responsive design

## 🛠️ Setup Instructions

### 1. **Database Setup**
1. Open phpMyAdmin in your browser: `http://localhost/phpmyadmin`
2. Import the `database.sql` file:
   - Create new database or use the SQL file to create tables
   - The SQL file includes sample menu items

### 2. **Configure Database Connection**
Edit `includes/db.php` if needed:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'restaurant_db');
```

### 3. **Access the Website**
- **Frontend**: `http://localhost/RONALD/restaurant-site/index.php`
- **Admin Panel**: `http://localhost/RONALD/restaurant-site/admin/dashboard.php`
- **Admin Password**: `admin123` (change this in production!)

## 🎯 Features

### Public Pages
- **Home** (`index.php`) - Welcome page with features
- **Menu** (`menu.php`) - Dynamic menu from database
- **Reservations** (`reservation.php`) - Booking system
- **Contact** (`contact.php`) - Contact form with info

### Admin Panel
- **Dashboard** (`admin/dashboard.php`) - Statistics and quick links
- **Add Menu Item** (`admin/add_menu.php`) - Add new dishes
- **Manage Menu** (`admin/menu_management.php`) - Edit/delete items
- **View Reservations** (`admin/reservations.php`) - Manage bookings
- **View Messages** (`admin/messages.php`) - Contact form submissions

## 📁 File Structure
```
restaurant-site/
├── index.php                  # Home page
├── menu.php                   # Menu display
├── reservation.php            # Reservation form
├── contact.php                # Contact page
├── includes/
│   ├── db.php                 # Database connection
│   ├── header.php             # Navigation header
│   └── footer.php             # Footer
├── admin/
│   ├── dashboard.php          # Admin dashboard
│   ├── add_menu.php           # Add menu items
│   ├── menu_management.php    # Manage menu
│   ├── reservations.php       # Manage reservations
│   ├── messages.php           # View messages
│   └── edit_menu.php          # Edit menu items
├── assets/
│   ├── css/style.css          # Styling
│   ├── js/script.js           # JavaScript
│   └── images/                # Image assets
└── database.sql               # Database schema
```

## 🔒 Security Notes (For Production)
1. Change admin password in `admin/dashboard.php`
2. Move database credentials to environment variables
3. Use proper authentication system (not hardcoded password)
4. Implement input validation and SQL injection prevention
5. Use HTTPS for all connections
6. Sanitize all user inputs
7. Add CSRF protection tokens

## 🎨 Customization

### Change Restaurant Name
1. Edit `.navbar .logo` in `assets/css/style.css`
2. Edit page titles and headings

### Add Hours/Address
Edit `contact.php` in the contact info section

### Customize Colors
Modify color variables in `assets/css/style.css`:
- Primary Color: `#e74c3c` (red)
- Secondary Color: `#3498db` (blue)
- Dark: `#2c3e50`

## 📱 Responsive Design
The site is mobile-friendly with breakpoints at:
- 768px for tablets
- 480px for mobile phones

## ✨ Features Implemented
- ✅ Dynamic menu from database
- ✅ Online reservations
- ✅ Contact form
- ✅ Admin dashboard
- ✅ Menu management
- ✅ Responsive design
- ✅ Form validation
- ✅ Database integration

## 🚀 Future Enhancements
- Payment integration
- Email notifications
- User accounts
- Photo gallery
- Reviews/ratings system
- Email receipt for reservations
