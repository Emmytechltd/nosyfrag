# Nosyfrag API Documentation

## REST API Reference for Nosyfrag E-Commerce Platform

---

## 📋 Base Endpoints

```
Base URL: https://yourdomain.com/nosyfrag
API Version: 1.0
```

---

## 🛒 Cart Endpoints

### Get Cart
Retrieve current cart contents and total.

```http
GET /assets/js/cart-api.php?action=get
```

**Response:**
```json
{
  "success": true,
  "items": [
    {
      "id": 1,
      "product_id": 5,
      "name": "Luxury Sofa",
      "price": 450000,
      "quantity": 1,
      "image": "assets/images/sofa.jpg"
    }
  ],
  "total": 450000,
  "count": 1
}
```

---

### Get Cart Count
Get the number of items in cart.

```http
GET /assets/js/cart-api.php?action=count
```

**Response:**
```json
{
  "success": true,
  "count": 3
}
```

---

### Add to Cart
Add a product to the shopping cart.

```http
POST /assets/js/cart-api.php
Content-Type: application/json

{
  "action": "add",
  "product_id": 5,
  "quantity": 1
}
```

**Response (Success):**
```json
{
  "success": true,
  "message": "Product added to cart"
}
```

**Response (Error):**
```json
{
  "success": false,
  "message": "Invalid product"
}
```

---

### Update Cart Quantity
Update the quantity of an item in cart.

```http
POST /assets/js/cart-api.php
Content-Type: application/json

{
  "action": "update",
  "product_id": 5,
  "quantity": 3
}
```

**Response:**
```json
{
  "success": true,
  "message": "Cart updated"
}
```

---

### Remove from Cart
Remove an item from the cart.

```http
POST /assets/js/cart-api.php
Content-Type: application/json

{
  "action": "remove",
  "product_id": 5
}
```

**Response:**
```json
{
  "success": true,
  "message": "Product removed from cart"
}
```

---

### Clear Cart
Remove all items from cart.

```http
POST /assets/js/cart-api.php
Content-Type: application/json

{
  "action": "clear"
}
```

**Response:**
```json
{
  "success": true,
  "message": "Cart cleared"
}
```

---

### Apply Promo Code
Apply a promotional code to reduce cart total.

```http
POST /assets/js/cart-api.php
Content-Type: application/json

{
  "action": "promo",
  "code": "SAVE10"
}
```

**Response (Valid Code):**
```json
{
  "success": true,
  "message": "Promo code applied",
  "discount": 0.10
}
```

**Response (Invalid Code):**
```json
{
  "success": false,
  "message": "Invalid promo code"
}
```

---

## 📦 Product Endpoints

### Get All Products

```http
GET /includes/functions.php?action=get_all_products
```

**Parameters:**
- `category` (string, optional): Filter by category slug
- `min_price` (float, optional): Minimum price filter
- `max_price` (float, optional): Maximum price filter
- `sort` (string, optional): Sort option (latest, price_low, price_high, popular)
- `page` (integer, optional): Page number for pagination

**Response:**
```json
{
  "success": true,
  "products": [
    {
      "id": 5,
      "name": "Luxury Sofa",
      "category": "Furniture",
      "category_id": 1,
      "description": "Premium leather sofa...",
      "price": 450000,
      "image": "assets/images/sofa.jpg",
      "is_featured": 1,
      "stock": 5,
      "created_at": "2025-01-10 10:30:00"
    }
  ],
  "total_products": 45,
  "current_page": 1
}
```

---

### Get Featured Products

```http
GET /includes/functions.php?action=get_featured&limit=8
```

**Response:**
```json
{
  "success": true,
  "products": [...]
}
```

---

### Get Product by ID

```http
GET /includes/functions.php?action=get_product&id=5
```

**Response:**
```json
{
  "success": true,
  "product": {
    "id": 5,
    "name": "Luxury Sofa",
    "category": "Furniture",
    "price": 450000,
    "description": "Premium leather sofa with modern design...",
    "image": "assets/images/sofa.jpg",
    "stock": 5
  }
}
```

---

### Get Related Products

```http
GET /includes/functions.php?action=get_related&product_id=5&limit=4
```

**Response:**
```json
{
  "success": true,
  "products": [...]
}
```

---

## 🏷️ Category Endpoints

### Get All Categories

```http
GET /includes/functions.php?action=get_categories
```

**Response:**
```json
{
  "success": true,
  "categories": [
    {
      "id": 1,
      "name": "Furniture",
      "slug": "furniture",
      "description": "Premium furniture collection..."
    },
    {
      "id": 2,
      "name": "Tables",
      "slug": "tables",
      "description": "Elegant dining and accent tables..."
    }
  ]
}
```

---

## 📋 Order Endpoints

### Create Order

```http
POST /pages/checkout.php
Content-Type: application/json

{
  "action": "create_order",
  "name": "Chioma Okonkwo",
  "email": "chioma@example.com",
  "phone": "+234 701 234 5678",
  "address": "123 Lekki Road, Lagos",
  "payment_method": "paystack"
}
```

**Response:**
```json
{
  "success": true,
  "order_id": 42,
  "order_number": "ORD-ABC12345-20250110",
  "total": 540000,
  "message": "Order created successfully"
}
```

---

### Get Order

```http
GET /includes/functions.php?action=get_order&id=42
```

**Response:**
```json
{
  "success": true,
  "order": {
    "id": 42,
    "order_number": "ORD-ABC12345-20250110",
    "customer_name": "Chioma Okonkwo",
    "customer_email": "chioma@example.com",
    "total_amount": 540000,
    "payment_status": "completed",
    "order_status": "processing",
    "created_at": "2025-01-10 14:30:00"
  }
}
```

---

## 📧 Newsletter Endpoints

### Subscribe to Newsletter

```http
POST /includes/newsletter.php
Content-Type: application/x-www-form-urlencoded

action=subscribe&email=subscriber@example.com
```

**Response (Success):**
```json
{
  "success": true,
  "message": "Successfully subscribed to newsletter!"
}
```

**Response (Error):**
```json
{
  "success": false,
  "message": "Invalid email address"
}
```

---

## 💳 Payment Endpoints

### Paystack Payment

**Initialize Payment:**
```http
POST /pages/payment.php
Content-Type: application/json

{
  "action": "init_payment",
  "order_id": 42,
  "payment_method": "paystack"
}
```

**Response:**
```json
{
  "success": true,
  "authorization_url": "https://checkout.paystack.com/...",
  "access_code": "access_code_here",
  "reference": "order_reference_here"
}
```

---

**Verify Payment:**
```http
GET /pages/payment.php?action=verify&reference=order_reference
```

**Response (Verified):**
```json
{
  "success": true,
  "status": "success",
  "message": "Payment verified successfully"
}
```

---

## 🔐 Authentication

Currently, the API uses session-based authentication. For production, consider implementing:

```php
// JWT Token Authentication
header('Authorization: Bearer YOUR_JWT_TOKEN');

// API Key Authentication
header('X-API-Key: your_api_key');
```

---

## 📊 Error Handling

### Standard Error Responses

```json
{
  "success": false,
  "error": "error_code",
  "message": "Human readable error message"
}
```

### Common Error Codes

- `invalid_product`: Product does not exist or is invalid
- `invalid_quantity`: Quantity is invalid (< 1)
- `invalid_email`: Email format is invalid
- `database_error`: Database operation failed
- `unauthorized`: Authentication required or failed
- `payment_failed`: Payment processing failed

---

## 🔄 Rate Limiting

Recommended rate limits:

```
Cart operations: 100 requests per minute
Product queries: 1000 requests per minute
Payment operations: 10 requests per minute
```

---

## 📱 JavaScript API Usage

### Example: Add to Cart

```javascript
const response = await fetch('assets/js/cart-api.php', {
  method: 'POST',
  headers: {
    'Content-Type': 'application/json'
  },
  body: JSON.stringify({
    action: 'add',
    product_id: 5,
    quantity: 1
  })
});

const data = await response.json();
if (data.success) {
  alert('Added to cart!');
}
```

### Example: Get Cart Count

```javascript
const response = await fetch('assets/js/cart-api.php?action=count');
const data = await response.json();
console.log('Cart items:', data.count);
```

### Example: Apply Promo Code

```javascript
const response = await fetch('assets/js/cart-api.php', {
  method: 'POST',
  headers: {
    'Content-Type': 'application/json'
  },
  body: JSON.stringify({
    action: 'promo',
    code: 'SAVE10'
  })
});

const data = await response.json();
if (data.success) {
  console.log('Discount:', data.discount * 100 + '%');
}
```

---

## 🔍 Query Parameters

Common query parameters across all endpoints:

| Parameter | Type | Description |
|-----------|------|-------------|
| `action` | string | API action to perform |
| `id` | integer | Resource ID |
| `limit` | integer | Number of results (default: 20) |
| `offset` | integer | Pagination offset |
| `sort` | string | Sort field and direction |

---

## 📝 Sample cURL Requests

### Add to Cart
```bash
curl -X POST https://yourdomain.com/nosyfrag/assets/js/cart-api.php \
  -H "Content-Type: application/json" \
  -d '{
    "action": "add",
    "product_id": 5,
    "quantity": 1
  }'
```

### Get Cart
```bash
curl https://yourdomain.com/nosyfrag/assets/js/cart-api.php?action=get
```

### Subscribe Newsletter
```bash
curl -X POST https://yourdomain.com/nosyfrag/includes/newsletter.php \
  -d "action=subscribe&email=user@example.com"
```

---

## 🔄 CORS Configuration

For cross-origin requests, add to `.htaccess`:

```apache
<IfModule mod_headers.c>
    Header set Access-Control-Allow-Origin "*"
    Header set Access-Control-Allow-Methods "GET, POST, PUT, DELETE, OPTIONS"
    Header set Access-Control-Allow-Headers "Content-Type, Authorization"
</IfModule>
```

---

## 📚 Additional Resources

- Full Documentation: README.md
- Installation Guide: INSTALLATION.md
- WordPress Integration: WORDPRESS-INTEGRATION.md

---

## 💬 API Support

For API issues or questions:
- Email: api@nosyfrag.com
- Documentation: https://nosyfrag.com/docs
- Status Page: https://status.nosyfrag.com

---

**Version:** 1.0.0  
**Last Updated:** November 2025
