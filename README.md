# Selloum Atbp. — Plant Shop

An online plant shop built with plain **HTML, CSS, JavaScript (jQuery + AJAX), PHP and MySQL**. No frameworks.

## How to run it (XAMPP)

1. Copy this whole folder into `C:\xampp\htdocs\` and rename it to `selloum-plant`.
2. Open the XAMPP Control Panel and start **Apache** and **MySQL**.
3. Go to <http://localhost/phpmyadmin>, click **Import**, choose `database/selloum_db.sql` and click **Go**.
4. Open the store: <http://localhost/selloum-plant/>
5. Open the admin panel: <http://localhost/selloum-plant/admin/>
   - Username: `admin`
   - Password: `admin123` (change it after you log in)

If your MySQL has a password, change it in `includes/config.php`.

## Folder structure

```
selloum-plant/
├── index.php              Home page
├── products.php           Shop page (filter, sort, pages)
├── product.php            One product (product.php?id=1)
├── cart.php               Shopping cart
├── checkout.php           Checkout form
├── order-success.php      "Thank you" page after ordering
├── account.php            Log in / register / my orders
├── logout.php
├── about.php              About us + FAQ
├── contact.php            Contact form
│
├── includes/              Shared PHP code (not opened directly)
│   ├── config.php         Settings: database, shipping fee, store info
│   ├── db.php             Database connection ($conn)
│   ├── functions.php      Helper functions (cart, products, security)
│   ├── header.php         Top of every page (menu)
│   ├── footer.php         Bottom of every page
│   ├── product-card.php   One product box
│   └── product-grid.php   Product list + page numbers
│
├── ajax/                  PHP files called by jQuery ($.post / $.get)
│   ├── get-products.php   add-to-cart.php   update-cart.php
│   ├── remove-from-cart.php   place-order.php
│   └── login.php   register.php   send-message.php
│
├── admin/                 Admin panel
│   ├── index.php          Dashboard
│   ├── products.php       Product list
│   ├── product-form.php   Add / edit product (with photo upload)
│   ├── orders.php         Order list
│   ├── order-view.php     Order details + change status
│   ├── customers.php      Registered customers
│   ├── messages.php       Contact form messages
│   ├── login.php / logout.php
│   ├── includes/          auth-check.php, admin-header.php, admin-footer.php
│   └── ajax/              delete-product.php, update-order-status.php, message-action.php
│
├── assets/
│   ├── css/               style.css (store), admin.css (admin)
│   ├── js/                main.js + one file per page, admin.js
│   ├── images/            brand/, banners/, products/, testimonials/
│   └── videos/            faq-video.mp4
│
├── uploads/products/      Photos uploaded from the admin panel
├── database/selloum_db.sql
├── docs/users-manual.docx
└── _old-version/          The original files (safe to delete once you are happy)
```

## How the pieces talk to each other

- Every page starts with `require_once 'includes/functions.php';` which connects to the database and starts the session.
- Pages set `$pageTitle` and `$activePage`, then include `header.php` and `footer.php`.
- A page that needs JavaScript sets `$pageScripts = ['assets/js/cart.js'];` before including the footer.
- jQuery sends forms to a file in `ajax/`. That file checks the input and answers with JSON:
  `{ "success": true, "message": "..." }`.
- The cart lives in the PHP session (`$_SESSION['cart']`), so customers do not need an account to shop.

## Security notes

- Passwords are saved with `password_hash()` and checked with `password_verify()`.
- All database queries use prepared statements (no SQL injection).
- All text shown on pages goes through `e()` (no XSS).
- Every form / AJAX request sends a CSRF token.
- The checkout does **not** collect card numbers. Customers choose Cash on Delivery or GCash.
