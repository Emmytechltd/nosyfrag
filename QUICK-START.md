# 🎉 Nosyfrag E-Commerce - Quick Start Guide

Welcome to your modern, elegant e-commerce platform!

---

## 📁 What You Have

A complete, production-ready e-commerce website with:

✅ **8 Complete Pages**
- Home (with hero banner, featured products, testimonials)
- Shop (with filters and pagination)
- Product Details (with image gallery)
- Shopping Cart
- Checkout
- Payment Processing
- About Page
- Contact Page

✅ **Complete Features**
- Product management system
- Shopping cart functionality
- Checkout process
- Payment gateway integration (Paystack, Stripe, Bank Transfer)
- Newsletter signup
- Contact form
- Customer testimonials
- Mobile-responsive design

✅ **Professional Design**
- Modern, minimalist aesthetic
- Luxury color palette (cream, beige, gold, charcoal)
- Fully responsive (mobile, tablet, desktop)
- SEO-optimized

✅ **Database-Driven**
- MySQL database with 6 tables
- Sample products and categories
- Order management system
- Newsletter subscribers tracking

---

## 🚀 Getting Started (3 Simple Steps)

### Step 1: Set Up Database (5 minutes)

**Via cPanel (Easiest):**
1. Go to cPanel → MySQL Databases
2. Create database: `nosyfrag_db`
3. Create user: `nosyfrag_user`
4. Set any strong password
5. Add user to database with ALL privileges

**Or use phpMyAdmin:**
1. Go to phpMyAdmin
2. Click "New"
3. Database name: `nosyfrag_db`
4. Collation: `utf8mb4_unicode_ci`
5. Click "Create"

**Or use MySQL command line:**
```sql
CREATE DATABASE nosyfrag_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'nosyfrag_user'@'localhost' IDENTIFIED BY 'password123';
GRANT ALL PRIVILEGES ON nosyfrag_db.* TO 'nosyfrag_user'@'localhost';
FLUSH PRIVILEGES;
```

### Step 2: Configure Settings (2 minutes)

Edit `includes/config.php`:

```php
// Your database credentials
define('DB_HOST', 'localhost');
define('DB_USER', 'nosyfrag_user');
define('DB_PASS', 'your_password_here');
define('DB_NAME', 'nosyfrag_db');

// Your business info
define('BUSINESS_EMAIL', 'your-email@nosyfrag.com');
define('BUSINESS_PHONE', '+234 701 234 5678');
define('SITE_URL', 'https://yourdomain.com/nosyfrag');
```

### Step 3: Load Sample Data (1 minute)

1. Go to phpMyAdmin
2. Select database: `nosyfrag_db`
3. Click "Import"
4. Upload `import.sql` file
5. Click "Import"

**Done!** 🎉 Visit your website: `https://yourdomain.com/nosyfrag`

---

## 📊 File Structure

```
nosyfrag/
├── index.php                    # Home page
├── pages/
│   ├── shop.php                 # Product listing
│   ├── product-details.php      # Product page
│   ├── cart.php                 # Shopping cart
│   ├── checkout.php             # Checkout form
│   ├── payment.php              # Payment processing
│   ├── about.php                # About page
│   └── contact.php              # Contact form
├── includes/
│   ├── config.php               # ⭐ EDIT THIS: Your settings
│   ├── database.php             # Database tables setup
│   ├── functions.php            # Core functions
│   ├── header.php               # Site header
│   ├── footer.php               # Site footer
│   └── newsletter.php           # Newsletter handler
├── assets/
│   ├── css/
│   │   ├── style.css            # Main styles
│   │   └── responsive.css       # Mobile styles
│   ├── js/
│   │   ├── main.js              # Main JavaScript
│   │   ├── cart.js              # Cart functionality
│   │   └── cart-api.php         # Cart AJAX API
│   └── images/                  # Add product images here
├── import.sql                   # Sample data
├── README.md                    # Full documentation
├── INSTALLATION.md              # Installation guide
└── API-DOCUMENTATION.md         # API reference
```

---

## 🎨 Customization Checklist

### Essential Changes
- [ ] Update business name, email, phone in `config.php`
- [ ] Update site URL in `config.php`
- [ ] Add your logo image to `assets/images/`
- [ ] Update colors in `assets/css/style.css` (lines 1-11)
- [ ] Add product images to `assets/images/`
- [ ] Update footer address

### Optional Customization
- [ ] Change color scheme (primary, secondary colors)
- [ ] Customize hero banner background image
- [ ] Add company story to About page
- [ ] Update social media links
- [ ] Customize email templates

### Payment Gateway Setup
- [ ] Add Paystack keys to `config.php`
- [ ] Or add Stripe keys
- [ ] Test with test keys first

---

## 📸 Adding Products

### Via Database (Direct)
```sql
INSERT INTO products (name, category_id, description, price, image, is_featured, stock)
VALUES ('Product Name', 1, 'Description here', 50000, 'image.jpg', 1, 10);
```

### Fields Explanation:
- `name`: Product name
- `category_id`: 1=Furniture, 2=Tables, 3=Candles, 4=Perfumes
- `description`: Product details
- `price`: Price in Naira
- `image`: Path to image file (upload to `assets/images/`)
- `is_featured`: 1=show on homepage, 0=hidden
- `stock`: Quantity available

### Example:
```sql
INSERT INTO products (name, category_id, description, price, image, is_featured, stock)
VALUES ('Premium Sofa', 1, 'Beautiful leather sofa', 450000, 'assets/images/sofa.jpg', 1, 5);
```

---

## 💳 Payment Setup

### Option 1: Paystack (Recommended for Nigeria)

1. Go to https://paystack.com/signup
2. Create and verify your account
3. Go to Settings → API Keys
4. Copy your Public and Secret keys
5. Add to `includes/config.php`:

```php
define('PAYSTACK_PUBLIC_KEY', 'pk_live_xxxxxxxxxxxx');
define('PAYSTACK_SECRET_KEY', 'sk_live_xxxxxxxxxxxx');
```

### Option 2: Stripe

1. Go to https://stripe.com
2. Create account
3. Get API keys from dashboard
4. Add to `includes/config.php`:

```php
define('STRIPE_PUBLIC_KEY', 'pk_live_xxxxxxxxxxxx');
define('STRIPE_SECRET_KEY', 'sk_live_xxxxxxxxxxxx');
```

### Option 3: Bank Transfer (Manual)

No configuration needed. Bank details are sent to customers automatically.

---

## 📱 Testing the Website

### Test Checklist:
- [ ] Home page loads correctly
- [ ] Shop page displays products
- [ ] Click on product to view details
- [ ] Add items to cart
- [ ] Update quantity in cart
- [ ] Remove items from cart
- [ ] Proceed to checkout
- [ ] Fill checkout form
- [ ] Complete payment
- [ ] Receive order confirmation

### Test Product IDs:
Use the product IDs from your database. Example:
```
Product ID: 1, 2, 3, 4, etc.
```

### Test Payment (Paystack):
- **Public Key**: From your Paystack dashboard
- **Test Mode**: Use test keys for testing
- **Test Card**: Use Paystack test cards (4111111111111111)

---

## 🐛 Common Issues & Fixes

### Issue: "Connection Error"
**Solution:** Check `config.php` database credentials

### Issue: Database not created
**Solution:** Use phpMyAdmin or MySQL command line

### Issue: Images not showing
**Solution:** Upload images to `assets/images/` folder

### Issue: Payment not working
**Solution:** Verify API keys are correct and SSL is enabled

### Issue: Emails not sending
**Solution:** Contact hosting provider about mail settings

---

## 📚 Documentation Files

| File | Purpose |
|------|---------|
| **README.md** | Complete documentation |
| **INSTALLATION.md** | Step-by-step installation |
| **API-DOCUMENTATION.md** | API endpoints reference |
| **WORDPRESS-INTEGRATION.md** | How to use with WordPress |

---

## 🔐 Security Tips

1. **Change passwords** - Update database passwords
2. **Use HTTPS** - Get an SSL certificate (free from Let's Encrypt)
3. **Hide config** - Keep `config.php` outside web root if possible
4. **Backup regularly** - Daily database backups
5. **Update files** - Keep WordPress/plugins updated if using WordPress

---

## 📞 Support

### Quick Help
- Check README.md for detailed docs
- Review INSTALLATION.md for setup issues
- Check API-DOCUMENTATION.md for API questions

### Contact Information
- Email: info@nosyfrag.com
- Phone: +234 (701) 234-5678
- WhatsApp: +234 (701) 234-5678
- Address: Lagos, Nigeria

---

## 🎯 Next Steps

1. ✅ Set up database (Step 1)
2. ✅ Configure settings (Step 2)
3. ✅ Load sample data (Step 3)
4. 📝 Upload your product images
5. 💳 Set up payment gateway
6. 🌐 Configure domain and SSL
7. 📧 Set up email sending
8. 🚀 Go live!

---

## 💡 Pro Tips

### Boost Sales:
- Add high-quality product images
- Write compelling product descriptions
- Feature best-selling products
- Add customer testimonials
- Keep prices updated

### Improve SEO:
- Add product descriptions with keywords
- Use descriptive image names
- Include customer reviews
- Create blog-quality About page
- Get backlinks from Nigerian business directories

### Increase Performance:
- Optimize product images (compress them)
- Enable browser caching
- Use a CDN for images
- Minimize CSS and JavaScript
- Monitor database queries

---

## ✨ Features Overview

### For Customers:
- Browse beautiful product catalog
- Filter by category and price
- Add items to cart
- Secure checkout
- Multiple payment options
- Order confirmation

### For Business:
- Easy product management
- Track orders and inventory
- View customer information
- Payment verification
- Newsletter subscribers
- Contact form submissions

---

## 🎓 Learning Resources

- **PHP**: https://www.php.net/manual/
- **MySQL**: https://dev.mysql.com/doc/
- **JavaScript**: https://developer.mozilla.org/
- **Paystack**: https://paystack.com/docs/
- **Stripe**: https://stripe.com/docs/

---

## 📊 Example Database Commands

### View all products
```sql
SELECT * FROM products;
```

### View all orders
```sql
SELECT * FROM orders ORDER BY created_at DESC;
```

### View newsletter subscribers
```sql
SELECT * FROM subscribers;
```

### Update product stock
```sql
UPDATE products SET stock = 10 WHERE id = 1;
```

### View completed orders
```sql
SELECT * FROM orders WHERE payment_status = 'completed';
```

---

## 🚀 Launch Checklist

- [ ] Database set up
- [ ] Configuration updated
- [ ] Sample data imported
- [ ] Domain configured
- [ ] SSL certificate installed
- [ ] Payment gateway configured
- [ ] Product images added
- [ ] Test purchase completed
- [ ] Email sending working
- [ ] Backup system set up
- [ ] Analytics configured
- [ ] Mobile testing done
- [ ] SEO setup complete

---

## 🎉 You're Ready!

Your Nosyfrag e-commerce website is now ready to:
- ✨ Showcase your beautiful products
- 🛒 Sell to customers online
- 💰 Process payments securely
- 📈 Grow your business

**Start selling today!**

---

**Version:** 1.0.0  
**Built with ❤️ for Nosyfrag**  
**Last Updated:** November 2025

For detailed help, see: **README.md** | **INSTALLATION.md** | **API-DOCUMENTATION.md**
