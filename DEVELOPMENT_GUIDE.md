# 🚀 Aunt Joy's Restaurant - Complete Deployment Guide

## 📋 Pre-Deployment Checklist

### ✅ Requirements
- [ ] PHP 7.4 or higher
- [ ] MySQL 5.7 or higher
- [ ] Apache/Nginx web server
- [ ] 100MB disk space minimum
- [ ] SSL certificate (for production)

---

## 🏗️ Step-by-Step Installation

### Step 1: Create Project Structure

```bash
# Navigate to your web server directory
cd /var/www/html  # For Linux
# OR
cd C:/xampp/htdocs  # For Windows XAMPP

# Create project directory
mkdir aunt_joy
cd aunt_joy

# Create all directories
mkdir -p config
mkdir -p controllers/{auth,customer,admin,sales,manager}
mkdir -p views/{templates,auth,customer,admin,sales,manager}
mkdir -p assets/{css,js,images/meals}
mkdir -p database
```

### Step 2: Set Up Database

**Option A: Using phpMyAdmin**
1. Open phpMyAdmin (http://localhost/phpmyadmin)
2. Click "New" to create a database
3. Name it: `aunt_joys_restaurant`
4. Click "Import" tab
5. Choose `database/schema.sql`
6. Click "Go"

**Option B: Using MySQL Command Line**
```bash
mysql -u root -p
CREATE DATABASE aunt_joys_restaurant CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE aunt_joys_restaurant;
SOURCE /path/to/aunt_joy/database/schema.sql;
EXIT;
```

### Step 3: Configure Database Connection

Edit `config/db.php`:

```php
// Update these lines
define('DB_HOST', 'localhost');
define('DB_NAME', 'aunt_joys_restaurant');
define('DB_USER', 'root');  // Change if different
define('DB_PASS', '');      // Add your password if you have one

// Update site URL
define('SITE_URL', 'http://localhost/aunt_joy');
```

### Step 4: Set File Permissions

**For Linux/Mac:**
```bash
# Set directory permissions
chmod 755 aunt_joy
chmod 755 assets/images/meals
chmod 755 -R views
chmod 755 -R controllers

# Set file permissions
chmod 644 config/db.php
chmod 644 -R assets/css
chmod 644 -R assets/js
```

**For Windows:**
- Right-click on `assets/images/meals` folder
- Properties → Security → Edit
- Allow "Modify" permissions for IUSR and IIS_IUSRS

### Step 5: Copy All Files

Copy all created files to their respective directories:

```
✅ config/db.php
✅ index.php

✅ views/templates/header.php
✅ views/templates/footer.php
✅ views/auth/login.php
✅ views/auth/register.php
✅ views/customer/menu.php
✅ views/customer/cart.php
✅ views/admin/dashboard.php
✅ views/sales/dashboard.php
✅ views/manager/dashboard.php

✅ controllers/auth/login.php
✅ controllers/auth/register.php
✅ controllers/auth/logout.php
✅ controllers/customer/get_meals.php
✅ controllers/customer/place_order.php
✅ controllers/admin/save_meal.php
✅ controllers/admin/delete_meal.php
✅ controllers/admin/save_user.php
✅ controllers/admin/delete_user.php
✅ controllers/admin/get_users.php
✅ controllers/sales/get_orders.php
✅ controllers/sales/update_status.php
✅ controllers/manager/get_report.php
✅ controllers/manager/export_pdf.php
✅ controllers/manager/export_excel.php

✅ assets/css/style.css
✅ assets/css/auth.css
✅ assets/css/customer.css
✅ assets/css/dashboard.css
✅ assets/js/main.js
✅ assets/js/admin-dashboard.js

✅ database/schema.sql
```

### Step 6: Add Sample Meal Images

Place sample images in `assets/images/meals/`:

Required image files:
- burger.jpg
- pizza.jpg
- chicken.jpg
- chicken-burger.jpg
- pepperoni-pizza.jpg
- fried-rice.jpg
- wings.jpg
- veggie-burger.jpg
- biryani.jpg
- coke.jpg
- cake.jpg
- ice-cream.jpg

**Or use placeholder images:**
```bash
# Create placeholder images (Linux/Mac)
cd assets/images/meals
for file in burger pizza chicken chicken-burger pepperoni-pizza fried-rice wings veggie-burger biryani coke cake ice-cream; do
    convert -size 800x600 xc:gray -pointsize 60 -draw "text 300,300 '$file'" $file.jpg
done
```

### Step 7: Test the Installation

**Test 1: Database Connection**
Create `test.php` in root:
```php
<?php
require_once 'config/db.php';
$db = getDB();
echo "✅ Database connection successful!";
?>
```
Visit: `http://localhost/aunt_joy/test.php`

**Test 2: Landing Page**
Visit: `http://localhost/aunt_joy/`

**Test 3: Login**
Visit: `http://localhost/aunt_joy/views/auth/login.php`
- Email: `admin@auntjoys.com`
- Password: `admin123`

---

## 🔐 Default Login Credentials

| Role | Email | Password |
|------|-------|----------|
| Admin | admin@auntjoys.com | admin123 |
| Sales | sales@auntjoys.com | admin123 |
| Manager | manager@auntjoys.com | admin123 |
| Customer | john@example.com | admin123 |

**⚠️ IMPORTANT: Change these passwords immediately after first login!**

---

## 🧪 Testing Checklist

### User Features
- [ ] User can register new account
- [ ] User can login
- [ ] User can browse menu
- [ ] User can search meals
- [ ] User can filter by category
- [ ] User can add items to cart
- [ ] Cart persists in localStorage
- [ ] User can update cart quantities
- [ ] User can remove items from cart
- [ ] User can place order
- [ ] Order is saved to database

### Admin Features
- [ ] Admin can login
- [ ] Admin can view dashboard
- [ ] Admin can add new meal
- [ ] Admin can edit meal
- [ ] Admin can delete meal
- [ ] Admin can upload meal images
- [ ] Admin can add new user
- [ ] Admin can edit user
- [ ] Admin can delete user
- [ ] Admin can change meal availability

### Sales Features
- [ ] Sales can login
- [ ] Sales can view all orders
- [ ] Sales can filter orders by status
- [ ] Sales can search orders
- [ ] Sales can update order status
- [ ] Sales can view order details
- [ ] Stats update correctly

### Manager Features
- [ ] Manager can login
- [ ] Manager can view dashboard
- [ ] Manager can generate reports
- [ ] Manager can filter by month/year
- [ ] Reports show correct data
- [ ] Manager can export to PDF
- [ ] Manager can export to Excel

### General
- [ ] All pages are responsive
- [ ] Navigation works correctly
- [ ] Role-based access works
- [ ] Logout works
- [ ] Images load correctly
- [ ] No JavaScript errors in console
- [ ] No PHP errors in logs

---

## 🐛 Troubleshooting

### Issue: "Connection failed" error
**Solution:**
1. Check MySQL is running: `sudo service mysql status`
2. Verify credentials in `config/db.php`
3. Check database exists: `SHOW DATABASES;` in MySQL

### Issue: Images not displaying
**Solution:**
1. Check file permissions on `assets/images/meals/`
2. Verify image files exist
3. Check image paths in database

### Issue: "File not found" errors
**Solution:**
1. Verify `SITE_URL` in `config/db.php` matches your setup
2. Check all `require_once` paths
3. Ensure `.htaccess` is present (if using Apache)

### Issue: Cart not working
**Solution:**
1. Check browser console for errors
2. Verify localStorage is enabled in browser
3. Clear browser cache and try again

### Issue: Orders not saving
**Solution:**
1. Check if user is logged in
2. Verify database connection
3. Check browser console for errors
4. Check PHP error logs

### Issue: Dashboard not loading data
**Solution:**
1. Check if controllers are accessible
2. Verify CORS settings
3. Check browser network tab for failed requests
4. Verify user has correct role

---

## 📊 Database Maintenance

### Backup Database
```bash
mysqldump -u root -p aunt_joys_restaurant > backup_$(date +%Y%m%d).sql
```

### Restore Database
```bash
mysql -u root -p aunt_joys_restaurant < backup_20251128.sql
```

### Clear Old Orders (Optional)
```sql
DELETE FROM orders WHERE order_date < DATE_SUB(NOW(), INTERVAL 6 MONTH);
```

---

## 🔒 Security Best Practices

### Before Going Live:

1. **Change Default Passwords**
```sql
UPDATE users SET password_hash = '$2y$10$NEW_HASH_HERE' WHERE email = 'admin@auntjoys.com';
```

2. **Enable HTTPS**
- Get SSL certificate (Let's Encrypt is free)
- Update `SITE_URL` to use `https://`

3. **Disable Error Display**
In `config/db.php`:
```php
error_reporting(0);
ini_set('display_errors', 0);
```

4. **Set Strong Session Settings**
```php
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_secure', 1); // Only if using HTTPS
```

5. **Limit File Upload Size**
In `php.ini`:
```ini
upload_max_filesize = 5M
post_max_size = 5M
```

---

## 🚀 Going Live (Production)

### 1. Update Configuration
```php
// config/db.php
define('SITE_URL', 'https://yourdomain.com');
define('DB_HOST', 'your_production_host');
define('DB_USER', 'your_production_user');
define('DB_PASS', 'your_strong_password');
```

### 2. Set Up .htaccess
Create `.htaccess` in root:
```apache
RewriteEngine On
RewriteCond %{HTTPS} off
RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]

# Prevent directory listing
Options -Indexes

# Protect config files
<Files "config/db.php">
    Order allow,deny
    Deny from all
</Files>
```

### 3. Optimize Performance
```php
// Enable OPcache in php.ini
opcache.enable=1
opcache.memory_consumption=128
```

### 4. Set Up Backups
```bash
# Add to crontab (daily backups)
0 2 * * * /usr/bin/mysqldump -u user -ppassword aunt_joys_restaurant > /backups/db_$(date +\%Y\%m\%d).sql
```

---

## 📞 Support

For issues or questions:
- Check the troubleshooting section above
- Review PHP error logs: `/var/log/apache2/error.log`
- Check browser console for JavaScript errors
- Verify database queries in MySQL logs

---

## ✅ Post-Deployment

After successful deployment:
1. ✅ Test all user flows
2. ✅ Change default passwords
3. ✅ Set up database backups
4. ✅ Monitor error logs
5. ✅ Test on mobile devices
6. ✅ Add real menu items and images
7. ✅ Train staff on system usage
8. ✅ Set up email notifications (future enhancement)

---

## 🎉 You're Live!

Your Aunt Joy's Restaurant system is now ready to accept orders!

**Admin Panel:** https://yourdomain.com/views/admin/dashboard.php
**Customer Menu:** https://yourdomain.com/views/customer/menu.php

---

**Developed with ❤️ for Aunt Joy's Restaurant - Mzuzu, Malawi**