# Nosyfrag Installation Guide

## Quick Start Guide for Setting Up Nosyfrag E-Commerce

### 📋 Requirements
- PHP 7.4 or higher
- MySQL 5.7 or higher (MySQL 8.0 recommended)
- Web server (Apache with mod_rewrite, Nginx, or similar)
- FTP/SFTP access or direct server access
- 10MB disk space minimum

---

## 🔧 Step-by-Step Installation

### Step 1: Download and Upload Files

1. **Download** all project files from the repository
2. **Extract** the files to your local machine
3. **Upload** to your web server:
   - Via FTP: Upload `nosyfrag` folder to `public_html` or `www` directory
   - Via SFTP: Same process
   - Via cPanel/Plesk file manager: Upload ZIP and extract

**Directory Structure after upload:**
```
public_html/
└── nosyfrag/
    ├── index.php
    ├── includes/
    ├── pages/
    ├── assets/
    └── README.md
```

---

### Step 2: Create MySQL Database

#### Method 1: Using cPanel
1. Log in to cPanel
2. Go to "MySQL Databases"
3. Create new database: `nosyfrag_db`
4. Create new user: `nosyfrag_user`
5. Set password (save for later)
6. Add user to database with ALL privileges

#### Method 2: Using phpMyAdmin
1. Go to phpMyAdmin
2. Click "New" on the left sidebar
3. Database name: `nosyfrag_db`
4. Collation: `utf8mb4_unicode_ci`
5. Click "Create"

#### Method 3: Using MySQL Command Line
```sql
CREATE DATABASE nosyfrag_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'nosyfrag_user'@'localhost' IDENTIFIED BY 'strong_password_here';
GRANT ALL PRIVILEGES ON nosyfrag_db.* TO 'nosyfrag_user'@'localhost';
FLUSH PRIVILEGES;
```

---

### Step 3: Configure the Application

1. **Edit `includes/config.php`** with your database credentials:

```php
// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'nosyfrag_user');
define('DB_PASS', 'your_database_password');
define('DB_NAME', 'nosyfrag_db');
```

2. **Update Site Configuration:**
```php
define('SITE_URL', 'https://yourdomain.com/nosyfrag');
define('SITE_NAME', 'Nosyfrag');
```

3. **Update Business Information:**
```php
define('BUSINESS_EMAIL', 'your-email@nosyfrag.com');
define('BUSINESS_PHONE', '+234 (your phone)');
define('BUSINESS_WHATSAPP', '+234 (your whatsapp)');
define('BUSINESS_ADDRESS', 'Your Address, Lagos, Nigeria');
```

---

### Step 4: Set Up Payment Gateway

#### Option 1: Paystack Integration

1. Go to https://paystack.com/signup
2. Create and verify your account
3. Go to Settings → API Keys
4. Copy your **Public Key** and **Secret Key**
5. Update in `includes/config.php`:

```php
define('PAYSTACK_PUBLIC_KEY', 'pk_live_xxxxxxxxxxxx');
define('PAYSTACK_SECRET_KEY', 'sk_live_xxxxxxxxxxxx');
```

#### Option 2: Stripe Integration

1. Go to https://dashboard.stripe.com/register
2. Create and verify your account
3. Go to API Keys section
4. Copy your **Publishable Key** and **Secret Key**
5. Update in `includes/config.php`:

```php
define('STRIPE_PUBLIC_KEY', 'pk_live_xxxxxxxxxxxx');
define('STRIPE_SECRET_KEY', 'sk_live_xxxxxxxxxxxx');
```

---

### Step 5: Create Directory Permissions

Set proper permissions for upload directories:

```bash
chmod 755 assets/uploads
chmod 755 logs
chmod 644 includes/config.php
```

**Via FTP Client:**
1. Right-click on `assets/uploads` folder
2. Select "Properties" or "Permissions"
3. Set to 755 (read/write/execute for owner, read/execute for others)
4. Check "Apply recursively"

---

### Step 6: Import Sample Data

1. **Access phpMyAdmin**
2. Select database: `nosyfrag_db`
3. Click "Import" tab
4. Upload `import.sql` file
5. Click "Import"

This adds:
- Product categories (Furniture, Tables, Candles, Perfumes)
- 15+ sample products
- Database indexes for performance

---

### Step 7: Create Required Directories

Create these directories in your `nosyfrag` folder:

```
nosyfrag/
├── assets/
│   ├── uploads/     ← Create this
│   └── images/      ← Create this
└── logs/            ← Create this
```

---

### Step 8: Test the Installation

1. **Visit the homepage:**
   ```
   https://yourdomain.com/nosyfrag
   ```

2. **Check all pages load correctly:**
   - Home page
   - Shop page
   - Product details
   - About page
   - Contact page

3. **Test functionality:**
   - Add items to cart
   - Test checkout process
   - Submit contact form

---

## 🔐 Security Configuration

### Set Up HTTPS/SSL
1. Get an SSL certificate (free from Let's Encrypt)
2. Update `SITE_URL` in config.php to use `https://`
3. Set up automatic HTTPS redirect

### Create .htaccess for Apache
Create `.htaccess` file in the `nosyfrag` folder:

```apache
# Force HTTPS
RewriteEngine On
RewriteCond %{HTTPS} off
RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]

# Remove index.php
RewriteRule ^index\.html$ - [L]
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule . index.html [L]
```

### Secure Configuration
```php
// In includes/config.php - disable error display on production
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

// File upload restrictions
$allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];
$max_file_size = 5242880; // 5MB
```

---

## 📧 Email Configuration

### For Contact Form
Update the mail configuration in `pages/contact.php`:

**Using SMTP (Recommended):**
```php
// Install PHPMailer
composer require phpmailer/phpmailer

// Example usage
require 'vendor/autoload.php';
use PHPMailer\PHPMailer\PHPMailer;

$mail = new PHPMailer();
$mail->isSMTP();
$mail->Host = 'smtp.gmail.com';
$mail->SMTPAuth = true;
$mail->Username = 'your-email@gmail.com';
$mail->Password = 'your-app-password';
$mail->SMTPSecure = 'tls';
$mail->Port = 587;
```

**Using SendGrid:**
```php
$api_url = 'https://api.sendgrid.com/v3/mail/send';
$api_key = 'your_sendgrid_api_key';

$headers = array(
    'Authorization: Bearer ' . $api_key,
    'Content-Type: application/json'
);
```

---

## 📊 Database Backup

### Automated Backups (cPanel)
1. Go to cPanel
2. Click "Backup"
3. Schedule automatic backups
4. Choose backup frequency and retention

### Manual Backup
```bash
# Using mysqldump
mysqldump -u nosyfrag_user -p nosyfrag_db > nosyfrag_backup.sql

# Via phpMyAdmin
# Select database → Export
```

---

## 🚀 Performance Optimization

### 1. Enable Caching
Create `.htaccess` caching rules:
```apache
<IfModule mod_expires.c>
    ExpiresActive On
    ExpiresByType image/jpg "access plus 1 year"
    ExpiresByType image/gif "access plus 1 year"
    ExpiresByType image/png "access plus 1 year"
    ExpiresByType text/css "access plus 1 month"
    ExpiresByType text/javascript "access plus 1 month"
</IfModule>
```

### 2. Optimize Database
Add indexes (already in import.sql):
```sql
CREATE INDEX idx_category_slug ON categories(slug);
CREATE INDEX idx_product_featured ON products(is_featured);
```

### 3. Compress Images
- Use tools like TinyPNG or ImageOptim
- Upload to `assets/images/`
- Keep max 500KB per image

### 4. Minify CSS and JavaScript
- Use tools like UglifyCSS and UglifyJS
- Or use online minifiers

---

## 🐛 Troubleshooting

### Issue: "Connection Error" on Home Page

**Solution:**
1. Check database credentials in `includes/config.php`
2. Verify MySQL is running
3. Confirm database was created
4. Check user has proper permissions

### Issue: "404 Not Found" on Pages

**Solution:**
1. Check .htaccess is in place (Apache)
2. Verify mod_rewrite is enabled
3. Check file paths in links are correct

### Issue: "Payment Gateway Not Working"

**Solution:**
1. Verify API keys are correct
2. Check SSL certificate is valid
3. Ensure payment keys are for the correct mode (test/live)
4. Check firewall isn't blocking API calls

### Issue: "Images Not Loading"

**Solution:**
1. Check images exist in `assets/images/`
2. Verify file permissions (644)
3. Check image paths in database
4. Clear browser cache

### Issue: "Email Not Sending"

**Solution:**
1. Verify mail function is enabled on server
2. Check business email is set in config
3. Review mail logs in `logs/` folder
4. Consider using SMTP service (SendGrid, Mailgun)

---

## 📞 Support

### For Technical Issues:
1. Check README.md for documentation
2. Review error logs in `logs/` folder
3. Check database error logs
4. Review browser console (F12) for JavaScript errors

### Getting Help:
- Email: info@nosyfrag.com
- Phone: +234 (701) 234-5678
- WhatsApp: +234 (701) 234-5678

---

## ✅ Installation Checklist

- [ ] Files uploaded to server
- [ ] Database created
- [ ] Database user created with proper permissions
- [ ] `config.php` updated with database credentials
- [ ] `config.php` updated with business information
- [ ] Payment gateway keys added (Paystack/Stripe)
- [ ] SSL/HTTPS configured
- [ ] Directory permissions set (755)
- [ ] Sample data imported
- [ ] Home page loads without errors
- [ ] All pages accessible and working
- [ ] Add to cart functionality works
- [ ] Payment gateway tested
- [ ] Contact form tested
- [ ] Email sending verified

---

**Congratulations!** Your Nosyfrag e-commerce website is now ready for business! 🎉
