# ShopEasy Backend API

A complete PHP + MySQL backend for the ShopEasy e-commerce application with all the requested features.

## Features

✅ **Complete shopping cart with add/remove/quantity management**  
✅ **Razorpay payment integration with Cash on Delivery option**  
✅ **Admin panel for product and order management**  
✅ **WhatsApp integration for order notifications**  
✅ **Responsive design with smooth user experience**  
✅ **Product filtering and search functionality**  
✅ **Order tracking and management system**

## Backend Modules

### 1. 📦 Product Management
- **GET** `/api/products` — Get all products
- **POST** `/api/products` — Add a new product (admin only)
- **PUT** `/api/products` — Update a product (admin only)
- **DELETE** `/api/products` — Delete product (admin only)
- **GET** `/api/products?search=keyword` — Search products
- **GET** `/api/products?category=Electronics` — Filter by category
- **GET** `/api/products?featured=true` — Get featured products

### 2. 🛒 Cart Management
- Cart is handled in frontend (localStorage/session)
- Backend validates stock availability at checkout
- Price verification before order placement

### 3. ✅ Order Management
- **POST** `/api/orders` — Place order (COD or prepaid)
- **GET** `/api/orders` — Get user orders (requires auth)
- **GET** `/api/orders?admin=true` — View all orders (admin only)
- **PUT** `/api/orders` — Update order status (admin only)
- **GET** `/api/orders?status=pending` — Filter orders by status

### 4. 💳 Payment Integration
- **POST** `/api/payment` — Verify Razorpay payment
- Automatic order creation on Razorpay
- Signature verification for security
- Order status updates on successful payment

### 5. 🔐 Admin Authentication
- **POST** `/api/admin` — Admin login
- JWT token-based authentication
- Secure admin dashboard access

## Database Schema

### Products Table
```sql
id | name | description | price | original_price | image_url | category | stock | featured | created_at
```

### Orders Table
```sql
id | customer_name | customer_email | customer_phone | customer_address | customer_city | customer_pincode | items_json | total | payment_method | status | razorpay_order_id | razorpay_payment_id | created_at
```

## Setup Instructions

### 1. Database Setup
```bash
# Import the database schema
mysql -u root -p < database/schema.sql
```

### 2. Configuration
Edit `config/database.php` with your MySQL credentials:
```php
private $host = "localhost";
private $db_name = "shopeasy_db";
private $username = "your_username";
private $password = "your_password";
```

### 3. Razorpay Configuration
Edit `config/razorpay_config.php`:
```php
define('RAZORPAY_KEY_ID', 'your_razorpay_key_id');
define('RAZORPAY_KEY_SECRET', 'your_razorpay_secret_key');
```

### 4. WhatsApp Configuration
Edit `config/razorpay_config.php`:
```php
define('WHATSAPP_PHONE', 'your_whatsapp_number');
```

### 5. Admin Credentials
Edit `config/razorpay_config.php`:
```php
define('ADMIN_EMAIL', 'admin@shopeasy.com');
define('ADMIN_PASSWORD', 'your_admin_password');
```

## API Endpoints

### Products
```
GET    /api/products
GET    /api/products?id=1
GET    /api/products?search=keyword
GET    /api/products?category=Electronics
GET    /api/products?featured=true
POST   /api/products (Admin only)
PUT    /api/products (Admin only)
DELETE /api/products (Admin only)
```

### Orders
```
GET    /api/orders (User orders)
GET    /api/orders?admin=true (All orders - Admin only)
GET    /api/orders?status=pending (Filter by status)
POST   /api/orders (Create order)
PUT    /api/orders (Update status - Admin only)
```

### Admin
```
POST   /api/admin (Login)
```

### Payment
```
POST   /api/payment (Verify Razorpay payment)
```

## Authentication

### Admin Authentication
```bash
curl -X POST http://localhost/backend/api/admin \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@shopeasy.com","password":"admin123"}'
```

### Using JWT Token
```bash
curl -X GET http://localhost/backend/api/products \
  -H "Authorization: Bearer YOUR_JWT_TOKEN"
```

## WhatsApp Integration

The backend automatically sends WhatsApp notifications for:
- Order confirmation to customers
- New order alerts to admin
- Order status updates

## Security Features

- ✅ JWT token-based authentication
- ✅ Input sanitization and validation
- ✅ SQL injection prevention (PDO prepared statements)
- ✅ Razorpay signature verification
- ✅ Admin-only endpoints protection
- ✅ CORS headers for cross-origin requests

## Error Handling

All endpoints return appropriate HTTP status codes:
- `200` - Success
- `201` - Created
- `400` - Bad Request
- `401` - Unauthorized
- `404` - Not Found
- `405` - Method Not Allowed
- `503` - Service Unavailable

## Sample API Responses

### Get Products
```json
[
  {
    "id": "1",
    "name": "Wireless Bluetooth Headphones",
    "description": "Premium quality wireless headphones...",
    "price": 2999.00,
    "originalPrice": 4999.00,
    "image": "https://images.pexels.com/photos/3394650/pexels-photo-3394650.jpeg",
    "category": "Electronics",
    "stock": 50,
    "featured": true
  }
]
```

### Create Order
```json
{
  "message": "Order created successfully.",
  "orderId": 123,
  "razorpayOrderId": "order_abc123",
  "whatsappUrl": "https://api.whatsapp.com/send?phone=919876543210&text=..."
}
```

## File Structure

```
backend/
├── config/
│   ├── database.php
│   └── razorpay_config.php
├── models/
│   ├── Product.php
│   └── Order.php
├── api/
│   ├── products.php
│   ├── orders.php
│   ├── admin.php
│   └── payment.php
├── utils/
│   ├── jwt_helper.php
│   └── whatsapp_helper.php
├── database/
│   └── schema.sql
└── README.md
```

## Requirements

- PHP 7.4+
- MySQL 5.7+
- Apache/Nginx web server
- cURL extension (for WhatsApp integration)
- JSON extension
- PDO extension

## Testing

You can test the API endpoints using tools like:
- Postman
- cURL
- Thunder Client (VS Code extension)

## Production Deployment

1. Update database credentials
2. Set proper Razorpay production keys
3. Configure WhatsApp Business API
4. Set secure JWT secret
5. Enable HTTPS
6. Configure proper CORS headers
7. Set up proper error logging

## Support

For any issues or questions, please refer to the API documentation or check the error logs. 