# SABHORA MART 🛍️

### Laravel 12 E-Commerce Application with Razorpay Payment Integration

SABHORA MART is a full-stack e-commerce application built using Laravel 12. It demonstrates a complete shopping workflow, Razorpay Test Mode payment integration, server-side payment verification, and an admin order management dashboard.

## ✨ Features

### 🛍️ Customer Storefront
- Responsive homepage and product sections
- Product details
- Shopping cart
- Wishlist
- Checkout and delivery details
- Cash on Delivery and online payment options
- Order confirmation page

### 💳 Razorpay Payment Integration
- Razorpay Test Mode integration
- Server-side Razorpay order creation
- Payment signature verification
- Server-side payment status verification
- Payment success and failure handling
- Order payment status management

### 🔐 Admin Panel
- Dedicated admin login
- Admin dashboard
- Order management
- Order search and filtering
- Individual order details
- Order status management
- Payment status visibility
- Custom AdminSeeder for administrator account creation

## 🛠️ Technology Stack

| Technology | Usage |
|---|---|
| PHP 8.2+ | Backend Language |
| Laravel 12 | PHP Framework |
| Blade | Frontend Templating |
| JavaScript | Frontend Interactivity |
| CSS | Styling |
| SQLite | Database |
| Vite | Asset Build Tool |
| Razorpay | Payment Gateway |
| Composer | PHP Dependency Management |
| npm | JavaScript Dependency Management |

---

# 📸 Project Screenshots

## 1. Customer Storefront

### Homepage

![Home Page - Top](screenshots/01-Home-Top.png)

![Home Page - Featured Products](screenshots/02-Home-Middle-Featured-Products.png)

![Home Page - Footer](screenshots/03-Home-Bottom-Footer.png)

### Product Details

![Product Details](screenshots/04-Product-Details.png)

### Wishlist

![Wishlist](screenshots/05-Wishlist.png)

### Shopping Cart

![Shopping Cart](screenshots/06-Shopping-Cart.png)

---

## 2. Checkout & Payment

### Checkout

![Checkout - Top](screenshots/07-Checkout-Top.png)

![Checkout - Bottom](screenshots/08-Checkout-Bottom.png)

### Razorpay Test Mode

![Razorpay Payment Options](screenshots/09-Razorpay-Test-Mode-Payment-Options.png)

![Razorpay Payment Success](screenshots/10-Razorpay-Test-Mode-Payment-Success.png)

### Order Confirmation

![Order Success - Top](screenshots/11-Order-Success-Top.png)

![Order Success - Bottom](screenshots/12-Order-Success-Bottom.png)

---

## 3. Admin Panel

### Admin Login

**Admin Login URL:** `/admin/login`

![Admin Login](screenshots/18-Admin-Login.png.png)

### Admin Dashboard

![Admin Dashboard - Top](screenshots/13-Admin-Dashboard-Top.png)

![Admin Dashboard - Bottom](screenshots/14-Admin-Dashboard-Bottom.png)

### Order Management

![Admin Orders](screenshots/15-Admin-Orders.png)

### Order Details

![Admin Order Details - Top](screenshots/16-Admin-Order-Details-Top.png)

![Admin Order Details - Bottom](screenshots/17-Admin-Order-Details-Bottom.png)

---

## ⚙️ Installation & Setup

### Requirements

- PHP 8.2 or higher
- Composer
- Node.js and npm
- SQLite

### 1. Clone the Repository

```bash
git clone https://github.com/NaveenSonkar13/sabhora-mart.git
cd sabhora-mart
```

### 2. Install Dependencies

```bash
composer install
npm install
```

### 3. Configure Environment

Copy the example environment file:

```bash
cp .env.example .env
```

On Windows Command Prompt:

```cmd
copy .env.example .env
```

Generate the application key:

```bash
php artisan key:generate
```

### 4. Configure Database

Create the SQLite database file if it does not exist.

On Windows PowerShell:

```powershell
New-Item database/database.sqlite -ItemType File
```

Run database migrations:

```bash
php artisan migrate
```

### 5. Configure Razorpay Test Mode

Add your Razorpay Test Mode credentials to `.env`:

```env
RAZORPAY_KEY_ID=your_test_key_id
RAZORPAY_KEY_SECRET=your_test_key_secret
```

Never commit your actual `.env` file or payment gateway secrets.

### 6. Configure Admin Account

Add your administrator details to your local `.env` file:

```env
ADMIN_NAME="SABHORA MART Admin"
ADMIN_EMAIL=your-admin-email@example.com
ADMIN_PASSWORD=your-strong-password
```

Create the administrator account:

```bash
php artisan db:seed --class=AdminSeeder
```

### 7. Build Frontend Assets

```bash
npm run build
```

### 8. Run the Application

```bash
php artisan serve
```

Open the application:

```text
http://127.0.0.1:8000
```

---

## 🔐 Admin Login & Access

The application includes a dedicated administrator login page and a custom `AdminSeeder` for creating administrator accounts.

**Admin Login URL:**

```text
http://127.0.0.1:8000/admin/login
```

Sign in using the administrator email and password configured in your local `.env` file.

**Note:** Admin credentials are not included in this repository. Never commit your actual `.env` file or administrator credentials to GitHub.

---

## 🔐 Payment Security

The payment workflow includes:

- Server-side Razorpay order creation
- Server-side payment signature verification
- Payment verification against the associated order
- Payment status validation before marking an order as paid

Razorpay Test Mode is used for demonstration. No real payments are processed.

---

## 📌 Project Status

**Portfolio MVP — Razorpay Test Mode**

This project demonstrates practical Laravel development, e-commerce workflows, order management, and payment gateway integration.

---

## ⚖️ Copyright & Usage Terms

**© 2026 Naveen Sonkar. All Rights Reserved.**

The source code, design, UI components, and project implementation of SABHORA MART are protected by copyright.

- You may view this repository for learning, reference, and evaluation purposes.
- Copying, modifying, redistributing, or reusing any part of the source code in personal or commercial projects requires prior written permission from the author.
- You may not republish this project or claim its source code as your own.
- Unauthorized commercial use or redistribution is not permitted.

For permission or licensing inquiries, please contact the repository owner through GitHub.

**Note:** Public visibility of this repository does not grant permission to reuse its source code.

---

## 👨‍💻 Developer

**Naveen Sonkar**

Full-Stack Laravel Developer | PHP | JavaScript | MySQL | Razorpay

GitHub: [NaveenSonkar13](https://github.com/NaveenSonkar13)

**Repository:** [SABHORA MART](https://github.com/NaveenSonkar13/sabhora-mart)

---

*Developed as a practical portfolio project to demonstrate full-stack Laravel development and Razorpay payment gateway integration.*
