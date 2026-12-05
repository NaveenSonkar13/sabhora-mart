# SABHORA MART — Laravel E-Commerce Application

A modern e-commerce web application built with **Laravel 12**, featuring a customer shopping experience, order management dashboard, and Razorpay payment gateway integration.

## Project Overview

SABHORA MART is a portfolio project developed to demonstrate full-stack Laravel development and payment gateway integration. It includes a customer-facing storefront, shopping workflow, order processing, and an admin panel.

## Features

### Customer Storefront
- Responsive e-commerce homepage
- Product listing and product detail pages
- Shopping cart and wishlist
- Checkout with customer and delivery details
- Cash on Delivery (COD) and online payment options
- Order confirmation page

### Razorpay Payment Integration
- Razorpay Test Mode integration
- Server-side order creation
- Payment signature verification using HMAC SHA-256
- Server-side payment status verification through Razorpay API
- Payment success and failure handling
- Order payment status management
- Validation of payment amount, currency, and associated order

### Admin Panel
- Admin login and access protection
- Dashboard with order and sales overview
- Order listing and customer search
- Order status filtering
- Individual order details
- Order status management
- Unpaid online orders excluded from operational order management

## Technology Stack

| Technology | Usage |
|---|---|
| PHP 8.2+ | Backend language |
| Laravel 12 | Application framework |
| MySQL / SQLite | Database options (SQLite configured by default) |
| Blade | Server-rendered views |
| JavaScript | Frontend interactions |
| Tailwind CSS 4 | Styling |
| Vite | Frontend asset build |
| Razorpay SDK | Payment gateway integration |

## Application Screenshots

Screenshots will be added to this section.

## Installation & Setup

### Requirements
- PHP 8.2 or higher
- Composer
- Node.js and npm
- SQLite or MySQL

### 1. Clone the repository

```bash
git clone https://github.com/NaveenSonkar13/sabhora-mart.git
cd sabhora-mart
```

### 2. Install PHP dependencies

```bash
composer install
```

### 3. Configure environment

```bash
cp .env.example .env
php artisan key:generate
```

On Windows Command Prompt, you can use:

```cmd
copy .env.example .env
```

### 4. Configure the database

The project is configured to use SQLite by default.

Create the SQLite database file if it does not exist:

```bash
touch database/database.sqlite
```

On Windows PowerShell:

```powershell
New-Item database/database.sqlite -ItemType File
```

Run migrations:

```bash
php artisan migrate
```

### 5. Configure Razorpay

Add your Razorpay **Test Mode** credentials to the `.env` file:

```env
RAZORPAY_KEY_ID=your_test_key_id
RAZORPAY_KEY_SECRET=your_test_key_secret
```

Never commit your actual API credentials or `.env` file to GitHub.

### 6. Install frontend dependencies

```bash
npm install
npm run build
```

### 7. Start the application

```bash
php artisan serve
```

Open the local URL shown in your terminal, usually:

```text
http://127.0.0.1:8000
```

## Payment Flow

1. Customer adds products to the cart and proceeds to checkout.
2. Customer selects online payment.
3. Laravel validates the checkout details and calculates the order total using the server-side product catalogue.
4. The application creates an order and a corresponding Razorpay order.
5. Razorpay Checkout handles the payment.
6. Laravel verifies the payment signature on the server.
7. The application fetches payment details from Razorpay and checks the order, amount, currency, and captured status.
8. The order is marked as paid only after successful verification.

## Project Structure

```text
sabhora-mart/
├── app/
│   ├── Http/Controllers/
│   │   ├── Admin/
│   │   └── CheckoutController.php
│   └── Models/
├── config/
│   └── products.php
├── database/
│   └── migrations/
├── public/
│   └── images/
├── resources/
│   └── views/
│       ├── admin/
│       └── products/
├── routes/
│   └── web.php
└── .env.example
```

## Security Notes

- Razorpay credentials must be stored in environment variables.
- Payment signatures are verified server-side.
- Payment details are checked against the saved order.
- Online orders are marked paid only after Razorpay confirms a captured payment.
- Admin routes are protected by admin middleware.

## Project Status

**Portfolio MVP — Razorpay Test Mode**

This project focuses on demonstrating Laravel application development, checkout workflows, order management, and secure payment gateway integration.

## Developer

**Naveen Sonkar**

Full-Stack Laravel Developer | PHP | JavaScript | MySQL | Razorpay

GitHub: [NaveenSonkar13](https://github.com/NaveenSonkar13)

---

*Built as a practical portfolio project to demonstrate full-stack Laravel development and payment gateway integration.*
