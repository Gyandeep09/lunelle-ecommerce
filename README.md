# 🛍️ Lunelle — E-Commerce Platform

> A full-stack PHP + MySQL e-commerce web application. Built as a foundation for a commercial fashion & lifestyle store, with plans to migrate to React + modern stack.

![PHP](https://img.shields.io/badge/PHP-7.4+-777BB4?style=flat&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-005C84?style=flat&logo=mysql&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?style=flat&logo=javascript&logoColor=black)
![CSS3](https://img.shields.io/badge/CSS3-1572B6?style=flat&logo=css3&logoColor=white)
![Status](https://img.shields.io/badge/Status-In%20Development-orange?style=flat)

---

## About

Lunelle is an e-commerce platform for fashion and lifestyle products. The current version is a PHP-based MVP covering the full shopping flow — browsing, cart, checkout, order tracking, wishlist, and an admin panel for product and order management.

The platform is being actively developed with plans to integrate a React frontend, payment gateway, and additional commercial features.

---

## Current Features

**Customer Side**
- Product catalog with category and search filtering
- Product detail pages with size selection and image gallery
- Add to cart (AJAX), wishlist toggle, and move-to-cart
- Checkout with address capture and COD / online payment options
- Order placement and order success confirmation
- Order tracking by order number
- User registration, login, and account management

**Admin Panel**
- Product management — add, edit, delete with image upload
- Order management and status updates
- Coupon management
- Page / CMS management
- Dashboard with summary stats

---

## Tech Stack

| Layer | Current |
|---|---|
| Frontend | HTML5, CSS3, JavaScript (Vanilla), Font Awesome |
| Backend | PHP (MySQLi) |
| Database | MySQL |
| Hosting | Local (WAMP / MAMP) |

---

## Planned Upgrades

- [ ] React.js frontend (component-based UI)
- [ ] REST API backend (PHP or Node.js)
- [ ] Payment gateway integration (Razorpay / Stripe)
- [ ] Product image gallery with zoom
- [ ] Review & rating system
- [ ] Email notifications (order confirmation, shipping updates)
- [ ] Inventory management
- [ ] Responsive mobile app (React Native)

---

## Project Structure

```
Lunelle/
├── index.php              # Homepage — featured products, banners
├── shop.php               # Full product catalog with filters
├── sproduct.php           # Single product detail page
├── cart.php               # Shopping cart
├── checkout.php           # Checkout with address form
├── place_order.php        # Order processing
├── order_success.php      # Post-order confirmation
├── track_order.php        # Order tracking
├── wishlist.php           # Wishlist page
├── account.php            # User account & order history
├── login.php              # Login page
├── register.php           # Registration page
├── about.php              # About page
├── contact.php            # Contact page
├── blog.php               # Blog page
├── header.php             # Global header / nav component
├── footer.php             # Global footer component
├── db_connect.php         # Database connection (configure locally)
├── script.js              # Global JavaScript
├── style.css              # Global CSS
├── ajax_add_to_cart.php   # AJAX cart endpoint
├── api_wishlist.php       # AJAX wishlist endpoint
├── admin/                 # Admin panel
│   ├── dashboard.php
│   ├── view_products.php
│   ├── add_product.php
│   ├── edit_product.php
│   ├── manage_orders.php
│   ├── manage_coupons.php
│   └── settings.php
└── image/                 # Product and UI images
```

---

## License

Open-source under the [MIT License](LICENSE).
