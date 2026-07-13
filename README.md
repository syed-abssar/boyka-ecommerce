# Boyka — Premium Leather Goods Ecommerce Platform

> A full-featured ecommerce web application for selling premium leather jackets, bags, and gloves.

![PHP](https://img.shields.io/badge/PHP-8.x-777BB4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8.0-4479A1?logo=mysql&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-4-7952B3?logo=bootstrap&logoColor=white)
![jQuery](https://img.shields.io/badge/jQuery-3.5-0769AD?logo=jquery&logoColor=white)
![License](https://img.shields.io/badge/License-MIT-green)

---

## Overview

Boyka is a production-ready ecommerce platform built for **Biscuit Home Cooperation**, a leather goods retailer. It provides a complete online shopping experience including product catalog browsing, shopping cart management, secure checkout, user accounts, and an admin dashboard for inventory management.

### Features

- **Product Catalog** — Browse products by category (Men's Jackets, Women's Jackets, Bags, Gloves)
- **Product Details** — Image galleries, size/color/fabric selection, pricing with discount display
- **Shopping Cart** — localStorage-based cart with server-side sync, persistent across sessions
- **Checkout** — Billing details, order summary, payment method selection, account creation
- **User Authentication** — Login/register with bcrypt password hashing
- **Order History** — View past orders with detailed item breakdown
- **Admin Dashboard** — Full CRUD for products with image upload, preview, and management
- **Custom Orders** — Bespoke jacket order form with measurement conversion (inches/cm)
- **Product Filtering** — Filter by size and color, sort by name/price
- **Responsive Design** — Mobile-first layout using Bootstrap 4

### Screenshots

> Screenshots should be added to `assets/images/screenshots/` before publishing.

| Page | Preview |
|------|---------|
| Homepage | ![Homepage](assets/images/screenshots/homepage.png) |
| Product Listing | ![Products](assets/images/screenshots/products.png) |
| Product Details | ![Details](assets/images/screenshots/details.png) |
| Checkout | ![Checkout](assets/images/screenshots/checkout.png) |
| Admin Dashboard | ![Admin](assets/images/screenshots/admin.png) |

---

## Architecture

```
boyka/
├── admin/              # Admin panel (CRUD, orders, auth)
│   ├── config/         # Database configuration
│   ├── models/         # Product model functions
│   └── uploads/        # Product image uploads
├── assets/
│   ├── css/            # Bootstrap, plugins, custom styles
│   ├── fonts/          # Icon fonts
│   ├── images/         # Product images, banners, logo
│   └── js/             # jQuery, Bootstrap, plugins, main scripts
├── config.php          # Database connection (reads env vars)
├── header.php          # Shared header with navigation
├── footer.php          # Shared footer
├── index.php           # Homepage
├── menjacket.php       # Men's jackets listing
├── womenjacket.php     # Women's jackets listing
├── bags.php            # Bags listing
├── gloves.php          # Gloves listing
├── product-details.php # Single product view
├── checkout.php        # Checkout page
├── process_checkout.php# Checkout backend
├── login-register.php  # Login/register forms
├── process_login.php   # Login backend
├── my-account.php      # User account page
├── order_history.php   # Order history
├── customize.php       # Custom jacket form
├── script.js           # Cart management (localStorage + AJAX)
├── sync-cart.php       # Cart sync API
└── .env.example        # Environment configuration template
```

---

## Tech Stack

| Component | Technology |
|-----------|-----------|
| Frontend | HTML5, CSS3, Bootstrap 4, jQuery 3.5, Font Awesome |
| Backend | PHP 8.x (procedural) |
| Database | MySQL 8.0 |
| Cart | localStorage + AJAX/PHP backend sync |
| Auth | PHP sessions + bcrypt (password_hash / password_verify) |
| Admin UI | Tailwind CSS (CDN), custom CSS |

---

## Installation

### Prerequisites

- PHP 8.0 or higher
- MySQL 8.0 or higher
- Apache/Nginx web server
- Composer (optional, for future PHP dependencies)

### Setup

1. **Clone the repository**

   ```bash
   git clone https://github.com/syed-abssar/boyka.git
   cd boyka
   ```

2. **Configure environment**

   ```bash
   cp .env.example .env
   ```

   Edit `.env` with your database credentials:

   ```ini
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_NAME=boyka
   DB_USER=your_db_user
   DB_PASS=your_db_password
   ```

3. **Create the database**

   ```sql
   CREATE DATABASE boyka CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

4. **Import schema**

   ```bash
   mysql -u root -p boyka < database/schema.sql
   ```

5. **Serve the application**

   Point your web server document root to the project directory, or use PHP's built-in server:

   ```bash
   php -S localhost:8000
   ```

6. **Open in browser**

   Navigate to `http://localhost:8000`

---

## Configuration

### Environment Variables

| Variable | Default | Description |
|----------|---------|-------------|
| `DB_HOST` | `127.0.0.1` | MySQL host |
| `DB_PORT` | `3306` | MySQL port |
| `DB_NAME` | `boyka` | Database name |
| `DB_USER` | `root` | Database username |
| `DB_PASS` | `` | Database password |
| `APP_ENV` | `development` | Application environment |
| `APP_DEBUG` | `true` | Enable debug mode |
| `APP_URL` | `http://localhost/boyka` | Application base URL |

---

## Database Schema

The database uses the following tables:

- `product_details` — Product catalog (title, images, prices, colors, sizes, fabric, category)
- `user_details` — Customer accounts (name, email, address, phone, country, password hash)
- `orders` — Order records (user, total, status, timestamps)
- `order_items` — Line items per order (product, quantity, price)
- `temp_cart` — Temporary cart storage (session-based, synced from localStorage)
- `admin` — Admin panel credentials

A full schema file is available at `database/schema.sql`.

---

## API Reference

### Cart Sync

```
POST /sync-cart.php
Content-Type: application/json

{
  "session_id": "session_12345",
  "cart": [
    {
      "id": 1,
      "name": "Men Leather Jacket",
      "price": 199.99,
      "quantity": 1,
      "image": "assets/images/product/jacket.jpg"
    }
  ]
}
```

### Login

```
POST /process_login.php
Content-Type: application/json

{
  "email": "user@example.com",
  "password": "secret"
}
```

### Checkout

```
POST /process_checkout.php
Content-Type: application/json

{
  "session_id": "session_12345",
  "name": "John Doe",
  "email": "john@example.com",
  "address": "123 Main St",
  "phone": "+1234567890",
  "country": "Pakistan",
  "create_account": true,
  "password": "user_password"
}
```

### Get User Data

```
POST /get_user_data.php
Content-Type: application/json

{
  "session_id": "session_12345"
}
```

### Get Order Details

```
POST /get_order_details.php
Content-Type: application/json

{
  "order_id": 1
}
```

---

## Roadmap

- [ ] Payment gateway integration (Stripe/PayPal)
- [ ] Product search functionality
- [ ] Email notifications for orders
- [ ] Coupon/discount system
- [ ] Product reviews and ratings (DB-backed)
- [ ] Wishlist functionality
- [ ] Multi-language support
- [ ] Docker setup for development
- [ ] Unit and integration tests
- [ ] REST API for headless commerce

---

## Contributing

Please read [CONTRIBUTING.md](CONTRIBUTING.md) for details on the code of conduct and the process for submitting pull requests.

## License

This project is licensed under the MIT License — see the [LICENSE](LICENSE) file for details.

## Acknowledgments

- Bootstrap 4 for the responsive UI framework
- Font Awesome for icons
- HTTrack (original template inspiration — fully rewritten for production)
- All contributors and testers

## Contact

**Syed Abssar Qadir** — [GitHub](https://github.com/syed-abssar)

Project Link: [https://github.com/syed-abssar/boyka](https://github.com/syed-abssar/boyka)

---

**Version:** 1.0.0
