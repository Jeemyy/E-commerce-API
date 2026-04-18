# Lovable Ecommerce – Laravel 11 REST API

Production-ready e-commerce backend built with Laravel 11, Sanctum authentication, role-based access control, and a clean Service + Repository architecture.

## Features

- 🔐 **Auth**: Sanctum tokens, register/login/logout, email verification, password reset
- 👥 **RBAC**: `admin`, `vendor`, `customer` (separate `roles` + `role_user` tables)
- 👤 **Users**: profile, multiple addresses, admin user management
- 📦 **Products**: CRUD, categories (self-referencing), images, variants, stock
- 🛒 **Cart**, ❤️ **Wishlist**
- 💳 **Orders**: status flow, history, admin management, JSON invoice
- 💰 **Payments**: Stripe + mock gateway, transactions
- 🚚 **Shipping methods** with cost calculation
- 🏷️ **Coupons**: percent / fixed, expiration, per-user usage limit
- 🔍 **Search & filters**: name, category, price range, sort
- 📊 **Admin dashboard**: users / products / orders / revenue stats
- 🛡️ Form Request validation, throttling, eager loading, pagination
- 🧱 Service layer + Repository pattern
- 🌱 Seeders with demo data

## Quick Start

```bash
composer install
cp .env.example .env
php artisan key:generate
# configure DB in .env
php artisan migrate --seed
php artisan serve
```

### Default seeded accounts

| Role     | Email                | Password    |
|----------|----------------------|-------------|
| Admin    | admin@example.com    | password123 |
| Vendor   | vendor@example.com   | password123 |
| Customer | customer@example.com | password123 |

## Standard JSON response

```json
{ "success": true, "message": "string", "data": {} }
```

## Main API routes

```
POST   /api/auth/register
POST   /api/auth/login
POST   /api/auth/logout
POST   /api/auth/forgot-password
POST   /api/auth/reset-password
GET    /api/auth/email/verify/{id}/{hash}

GET    /api/profile
PUT    /api/profile
GET    /api/addresses           POST /api/addresses
PUT    /api/addresses/{id}      DELETE /api/addresses/{id}

GET    /api/categories
GET    /api/products?search=&category=&min_price=&max_price=&sort=
GET    /api/products/{id}

GET    /api/cart                POST /api/cart
PUT    /api/cart/{itemId}       DELETE /api/cart/{itemId}
DELETE /api/cart

GET    /api/wishlist            POST /api/wishlist
DELETE /api/wishlist/{productId}

POST   /api/orders              GET /api/orders
GET    /api/orders/{id}         GET /api/orders/{id}/invoice
POST   /api/orders/{id}/cancel

POST   /api/payments/checkout
POST   /api/payments/webhook

GET    /api/shipping-methods
POST   /api/coupons/apply

# Admin
GET    /api/admin/dashboard
CRUD   /api/admin/users|products|categories|orders|coupons|shipping-methods
```

## Architecture

```
app/
├── Http/
│   ├── Controllers/Api/        # Thin controllers
│   ├── Requests/               # Form Request validation
│   └── Resources/              # API Resources
├── Models/                     # Eloquent + relationships
├── Services/                   # Business logic
├── Repositories/               # Data access
└── Enums/                      # OrderStatus, PaymentStatus, ...
```

See `routes/api.php` for the full route map.
