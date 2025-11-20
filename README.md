# Nosyfrag E-Commerce Website

A modern, elegant, and fully responsive e-commerce platform for luxury furniture, tables, scented candles, and perfumes.

## 🎯 Features

- **Modern Design**: Minimalist, luxurious aesthetic with cream/beige background and gold accents
- **Fully Responsive**: Mobile-first design that works perfectly on all devices
- **Product Management**: Easy-to-manage product catalog with categories
- **Shopping Cart**: Add/remove items, update quantities
- **Checkout Process**: Streamlined checkout with customer information collection
- **Payment Integration**: Paystack and Stripe support
- **Newsletter Signup**: Email subscription functionality
- **Customer Testimonials**: Display customer reviews and ratings
- **SEO Optimized**: Clean HTML structure and meta tags
- **Fast & Lightweight**: Optimized for performance

## 📁 Project Structure

```
nosyfrag/
├── index.php                 # Home page
├── pages/
│   ├── shop.php             # Product listing with filters
│   ├── product-details.php  # Individual product page
│   ├── cart.php             # Shopping cart
│   ├── checkout.php         # Checkout process
│   ├── payment.php          # Payment processing
│   ├── about.php            # About page
│   └── contact.php          # Contact form
├── includes/
│   ├── config.php           # Configuration and constants
│   ├── database.php         # Database setup and connection
│   ├── functions.php        # Helper functions
│   ├── header.php           # Header component
│   ├── footer.php           # Footer component
│   └── newsletter.php       # Newsletter handler
├── assets/
│   ├── css/
│   │   ├── style.css        # Main styles
│   │   └── responsive.css   # Mobile responsive styles
│   ├── js/
│   │   ├── main.js          # Main JavaScript
│   │   ├── cart.js          # Cart functionality
│   │   └── cart-api.php     # Cart AJAX API
│   └── images/              # Product and category images
└── README.md
```

## ⚙️ Installation & Setup

### Prerequisites
- PHP 7.4 or higher
- MySQL 5.7 or higher
- A web server (Apache, Nginx, etc.)

### Step 1: Database Setup

1. Create a new MySQL database:
```sql
CREATE DATABASE nosyfrag_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

2. Update the database credentials in `includes/config.php`:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'your_username');
define('DB_PASS', 'your_password');
define('DB_NAME', 'nosyfrag_db');
```

### Step 2: Configuration

Edit `includes/config.php` and update:

**Business Information:**
```php
define('BUSINESS_EMAIL', 'info@nosyfrag.com');
define('BUSINESS_PHONE', '+234 (701) 234-5678');
define('BUSINESS_WHATSAPP', '+234 (701) 234-5678');
define('BUSINESS_ADDRESS', 'Lagos, Nigeria');
```

**Payment Gateway Keys:**
```php
// Paystack
define('PAYSTACK_PUBLIC_KEY', 'your_paystack_public_key');
define('PAYSTACK_SECRET_KEY', 'your_paystack_secret_key');

// Stripe
define('STRIPE_PUBLIC_KEY', 'your_stripe_public_key');
define('STRIPE_SECRET_KEY', 'your_stripe_secret_key');
```

**Site Settings:**
```php
define('SITE_URL', 'http://your-domain.com/nosyfrag');
define('SITE_NAME', 'Nosyfrag');
```

### Step 3: Create Required Directories

```bash
mkdir -p assets/uploads
mkdir -p assets/images
mkdir -p logs
chmod 755 assets/uploads
chmod 755 logs
```

### Step 4: Add Sample Products

Insert sample data into the database:

```sql
-- Add categories
INSERT INTO categories (name, slug, description) VALUES
('Furniture', 'furniture', 'Premium furniture collection'),
('Tables', 'tables', 'Elegant dining and accent tables'),
('Scented Candles', 'candles', 'Luxurious scented candles'),
('Perfumes', 'perfumes', 'Premium fragrance collection');

-- Add sample products
INSERT INTO products (name, category_id, description, price, image, is_featured, stock) VALUES
('Luxury Sofa', 1, 'Premium leather sofa with modern design', 450000, 'assets/images/sofa.jpg', 1, 5),
('Dining Table', 2, 'Elegant wooden dining table', 250000, 'assets/images/table.jpg', 1, 8),
('Rose Garden Candle', 3, 'Hand-poured scented candle', 15000, 'assets/images/candle.jpg', 1, 20),
('Oud Perfume', 4, 'Premium oud fragrance', 45000, 'assets/images/perfume.jpg', 1, 15);
```

## 🚀 Running the Website

### Local Development

1. **Using PHP Built-in Server:**
```bash
cd c:\Users\USER\Desktop\wp\nosyfrag
php -S localhost:8000
```
Then visit: `http://localhost:8000`

2. **Using XAMPP/WAMP:**
   - Copy the `nosyfrag` folder to your `htdocs` directory
   - Start Apache and MySQL
   - Visit: `http://localhost/wp/nosyfrag`

### Production Deployment

1. Upload all files to your web server
2. Create the database
3. Update configuration with production settings
4. Set proper file permissions:
   ```bash
   chmod 644 includes/config.php
   chmod 755 assets/uploads
   chmod 755 logs
   ```
5. Enable HTTPS/SSL certificate
6. Set up automated backups

## 🛒 How to Use

### For Customers

1. **Browse Products**: Visit the Shop page to see all products
2. **View Details**: Click on a product to see detailed information
3. **Add to Cart**: Select quantity and add products to cart
4. **Checkout**: Fill in delivery information
5. **Payment**: Choose payment method (Paystack, Stripe, or Bank Transfer)
6. **Order Confirmation**: Receive confirmation email with order details

### For Administrators

#### Adding Products

Access directly via database or create an admin panel. Sample query:

```sql
INSERT INTO products (name, category_id, description, price, image, is_featured, stock)
VALUES ('Product Name', 1, 'Description', 50000, 'image-path.jpg', 1, 10);
```

#### Managing Orders

View and update orders through the `orders` table:

```sql
SELECT * FROM orders ORDER BY created_at DESC;
UPDATE orders SET order_status = 'shipped' WHERE id = 1;
```

#### Newsletter Subscribers

Export newsletter subscribers:

```sql
SELECT email, subscribed_at FROM subscribers ORDER BY subscribed_at DESC;
```

## 💳 Payment Integration

### Paystack Setup

1. Create a Paystack account at https://paystack.com
2. Get your API keys from the dashboard
3. Update in `includes/config.php`
4. Test mode: Use test keys first
5. Live mode: Switch to live keys when ready

### Stripe Setup

1. Create a Stripe account at https://stripe.com
2. Get your API keys
3. Update in `includes/config.php`
4. Test with Stripe test cards

### Bank Transfer

Manual processing - Order details sent via email

## 📧 Email Configuration

Set up a mail service for transactional emails:

```php
// Update mail function in contact.php and checkout.php
mail($to, $subject, $message, $headers);
```

For production, consider using:
- AWS SES
- SendGrid
- Mailgun
- SMTP service

## 🎨 Customization

### Colors

Edit CSS variables in `assets/css/style.css`:

```css
:root {
    --primary-color: #d4af37;      /* Gold */
    --secondary-color: #8b7355;    /* Brown */
    --accent-dark: #3d3d3d;        /* Dark gray */
    --accent-light: #f5f1ed;       /* Cream */
}
```

### Fonts

Update font-family in `assets/css/style.css`:

```css
body {
    font-family: 'Your Font Here', sans-serif;
}
```

### Logo & Branding

1. Replace logo image in header
2. Update site name in `includes/config.php`
3. Update favicon in `index.php` and other pages

## 📱 Responsive Design

The website is fully responsive with breakpoints at:
- Desktop: 1024px and above
- Tablet: 600px - 1024px
- Mobile: Below 600px

## 🔒 Security Features

- Input sanitization
- SQL injection prevention (prepared statements)
- CSRF protection ready
- XSS prevention with htmlspecialchars()
- SSL/HTTPS recommended
- Password encryption ready

**Important**: For production, add:
- CSRF tokens
- Rate limiting
- DDoS protection
- Web Application Firewall (WAF)
- Regular security audits

## 🐛 Troubleshooting

### Database Connection Error
- Check MySQL is running
- Verify credentials in `includes/config.php`
- Check database exists

### Products Not Showing
- Verify products exist in database
- Check image paths are correct
- Clear browser cache

### Payment Issues
- Verify API keys in configuration
- Test with Paystack test keys first
- Check SSL certificate

### Email Not Sending
- Configure mail service
- Check sender email address
- Verify SMTP settings if needed

## 📊 Performance Tips

1. **Image Optimization**: Compress product images
2. **Caching**: Enable browser and server caching
3. **CDN**: Use CDN for static assets
4. **Database**: Add indexes on frequently queried columns
5. **Minification**: Minify CSS and JavaScript files

## 📚 API Endpoints

### Cart API (`assets/js/cart-api.php`)

**Add to Cart:**
```javascript
POST /assets/js/cart-api.php
{
    "action": "add",
    "product_id": 1,
    "quantity": 1
}
```

**Get Cart:**
```javascript
GET /assets/js/cart-api.php?action=get
```

**Get Cart Count:**
```javascript
GET /assets/js/cart-api.php?action=count
```

**Remove Item:**
```javascript
POST /assets/js/cart-api.php
{
    "action": "remove",
    "product_id": 1
}
```

## 🎓 Learning Resources

- **PHP**: https://www.php.net/manual/
- **MySQL**: https://dev.mysql.com/doc/
- **JavaScript**: https://developer.mozilla.org/en-US/docs/Web/JavaScript/
- **Paystack API**: https://paystack.com/docs/
- **Stripe API**: https://stripe.com/docs/api

## 📄 License

This project is created for Nosyfrag E-Commerce and is proprietary.

## 🤝 Support

For issues or questions:
- Email: info@nosyfrag.com
- Phone: +234 (701) 234-5678
- WhatsApp: +234 (701) 234-5678

## 🎯 Future Enhancements

- [ ] Admin dashboard
- [ ] User accounts and order history
- [ ] Product reviews and ratings
- [ ] Wishlist functionality
- [ ] Advanced analytics
- [ ] Mobile app
- [ ] Email marketing automation
- [ ] Loyalty program
- [ ] Multi-language support
- [ ] Advanced inventory management

---

**Version:** 1.0.0  
**Last Updated:** November 2025  
**Built with ❤️ for Nosyfrag**
