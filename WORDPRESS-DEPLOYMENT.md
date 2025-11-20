# 🚀 Deploy Nosyfrag WordPress Theme to Your Domain

## 📋 Complete Step-by-Step Deployment Guide

You already have a domain name! Follow these steps to get your Nosyfrag WordPress store live.

---

## ✅ Prerequisites Check

Before you start, you need:
- ✅ Domain name (you have this!)
- ✅ Web hosting with cPanel
- ✅ PHP 7.4+ and MySQL 5.7+
- ✅ SSH access (FTP access minimum)

---

## 🔧 Step 1: Access Your Hosting Control Panel

### Log in to cPanel
1. Go to: `yourdomain.com:2083` or `yourdomain.com/cpanel`
2. Enter your cPanel username and password
3. Click **Login**

You should see the cPanel dashboard.

---

## 📦 Step 2: Install WordPress

### Option A: Using Softaculous (Easiest)
1. Go to **Softaculous Apps Installer**
2. Search for **WordPress**
3. Click **Install**
4. Choose:
   - **Protocol:** https:// (recommended)
   - **Domain:** yourdomain.com
   - **Directory:** Leave empty (or /wordpress if subdirectory)
   - **Database:** Let it auto-create
   - **Admin Email:** your@email.com
   - **Admin Username:** Create strong username
   - **Admin Password:** Create strong password
5. Click **Install**

Wait 5-10 minutes for installation to complete.

### Option B: Manual WordPress Installation
1. Download WordPress from wordpress.org
2. Extract the files
3. Upload via FTP to public_html/
4. Create database in cPanel → MySQL Databases
5. Run WordPress installation wizard at your-domain.com/wp-admin/install.php

---

## 🎨 Step 3: Install the Nosyfrag Theme

### Via FTP (FileZilla)

1. **Download FileZilla** (free): https://filezilla-project.org/
2. **Connect to your hosting:**
   - Host: `your-domain.com`
   - Username: Your cPanel username
   - Password: Your cPanel password
   - Port: 21

3. **Navigate to:** `/public_html/wp-content/themes/`

4. **Upload the wordpress-theme folder:**
   - In your local folder: `nosyfrag/wordpress-theme/`
   - Upload to: `wp-content/themes/nosyfrag/`

5. **Upload Assets:**
   - Copy `assets/css/` and `assets/js/` to `wp-content/themes/nosyfrag/assets/`

### Result
You should have:
```
/wp-content/themes/nosyfrag/
├── style.css
├── functions.php
├── header.php
├── footer.php
├── index.php
├── archive-product.php
├── single-product.php
└── assets/
    ├── css/
    │   ├── style.css
    │   └── responsive.css
    └── js/
        ├── main.js
        └── cart.js
```

---

## 🎯 Step 4: Activate the Theme

1. **Log in to WordPress Admin:** `your-domain.com/wp-admin`
2. Go to **Appearance → Themes**
3. Find **Nosyfrag** theme
4. Click **Activate**

✅ Your theme is now active!

---

## 🛒 Step 5: Install WooCommerce

1. Go to **Plugins → Add New**
2. Search for **WooCommerce**
3. Click **Install Now**
4. Click **Activate**
5. Follow the setup wizard:
   - Store Location: Select your country
   - Currency: Choose ₦ (Naira) or your currency
   - Products: Customize settings
   - Features: Choose additional features

---

## 💳 Step 6: Configure Payment Gateway

### For Paystack (Recommended for Nigeria)

1. Get Paystack account: https://paystack.com
2. Get your API keys from Paystack Dashboard
3. In WordPress:
   - Go to **WooCommerce → Settings → Payments**
   - Search for **Paystack**
   - Enable it
   - Add your **Public Key** and **Secret Key**
   - Save changes

### For Stripe (Global)

1. Get Stripe account: https://stripe.com
2. Get your API keys
3. In WordPress:
   - Go to **WooCommerce → Settings → Payments**
   - Search for **Stripe**
   - Enable it
   - Add your **Public Key** and **Secret Key**
   - Save changes

---

## 📝 Step 7: Add Your Products

### Method 1: Manual Addition (Recommended)
1. Go to **WooCommerce → Products → Add New**
2. Fill in:
   - Product name
   - Description
   - Price
   - Images (upload from assets/images folder)
   - Category (Furniture, Tables, Candles, Perfumes)
   - Stock
3. Click **Publish**

### Method 2: Bulk Import
1. Prepare CSV file with products
2. Go to **WooCommerce → Products → Import**
3. Upload CSV file
4. Map columns and import

---

## 🎨 Step 8: Customize Theme Settings

In WordPress Admin:

1. **Go to Appearance → Customize**

2. **Add Logo:**
   - Site Identity → Logo → Upload logo
   - Site Title → Your Site Name
   - Tagline → Your Site Tagline

3. **Theme Options (in Customizer):**
   - Add contact email
   - Add phone number
   - Add social media links
   - Customize colors if desired

---

## 🌐 Step 9: Add Navigation Menu

1. Go to **Appearance → Menus**
2. Create new menu: "Main Menu"
3. Add items:
   - Home (link to homepage)
   - Shop (link to shop)
   - About (create About page)
   - Contact (create Contact page)
4. Set as **Primary Menu**
5. Save

---

## 📧 Step 10: Configure Email & Forms

### Contact Form
1. Install **Contact Form 7** plugin
2. Go to **Contact → Add New**
3. Create contact form
4. Add shortcode to Contact page

### Transactional Emails
1. Go to **WooCommerce → Settings → Emails**
2. Configure:
   - Order Confirmations
   - Shipping Notifications
   - Payment Notifications
3. Test sending emails

---

## 🔒 Step 11: Security & SSL

### Enable SSL (HTTPS)
1. In cPanel → **AutoSSL**
2. Click **Install** if not already installed
3. Your site should now be: `https://yourdomain.com`

### WordPress Security
1. Install **Wordfence Security** plugin
2. Configure firewall
3. Enable 2-factor authentication
4. Regular backups (in cPanel → Backups)

---

## ✅ Step 12: Launch Checklist

Before going live, verify:

- [ ] WordPress installed and activated
- [ ] Nosyfrag theme activated
- [ ] WooCommerce installed and configured
- [ ] Payment gateway connected (Paystack/Stripe)
- [ ] Products added (minimum 10 products recommended)
- [ ] Shop page set up correctly
- [ ] Contact page created
- [ ] About page created
- [ ] Navigation menu created
- [ ] Logo uploaded
- [ ] Colors customized
- [ ] SSL certificate active (HTTPS)
- [ ] Email notifications tested
- [ ] Mobile responsive tested
- [ ] All forms tested (contact, checkout)
- [ ] Payment test transaction completed

---

## 🧪 Step 13: Testing Your Store

### Test the Shopping Flow
1. Visit `https://yourdomain.com`
2. Browse products
3. Add item to cart
4. Proceed to checkout
5. Fill in customer info
6. Choose payment method
7. Complete test payment
   - Use Paystack test card: 4012 9217 5429 5731
   - Any future date for expiry
   - Any 3-digit CVV

### Test on Mobile
- Open on phone browser
- Check responsive design
- Test touch interactions
- Verify buttons and forms

---

## 📞 Troubleshooting

### Theme Not Appearing
- Clear WordPress cache
- Check theme files uploaded correctly
- Verify file permissions (755 for directories, 644 for files)

### WooCommerce Not Working
- Re-save WooCommerce settings
- Flush rewrite rules: Settings → Permalinks → Save
- Check database tables created

### Payment Gateway Not Working
- Verify API keys entered correctly
- Check keys are in correct fields
- Test mode enabled for testing
- Check firewall not blocking requests

### SSL Certificate Issues
- Use cPanel AutoSSL
- Or manually install Let's Encrypt
- Update WordPress home URL to https://

---

## 🚀 You're Live!

Your Nosyfrag e-commerce store is now online!

### Next Steps
1. **Add More Products** - Keep adding products regularly
2. **Promote** - Share on social media
3. **Analyze** - Install Google Analytics
4. **Optimize** - Monitor performance
5. **Grow** - Expand product catalog

---

## 📈 Performance Optimization

After launch, optimize:

1. **Caching**
   - Install WP Super Cache
   - Configure to cache pages

2. **Images**
   - Use Smush plugin to compress images
   - Use WebP format

3. **Database**
   - Install WP-Optimize for cleanup
   - Regular maintenance

4. **CDN**
   - Use Cloudflare (free)
   - Serves images faster globally

---

## 📚 Documentation

For additional help:
- **WordPress Docs:** https://wordpress.org/support/
- **WooCommerce Docs:** https://docs.woocommerce.com/
- **Theme Support:** Check theme README files

---

## ✨ Success!

Your Nosyfrag store is ready to accept orders and grow your business! 

**Happy selling! 🎉**
