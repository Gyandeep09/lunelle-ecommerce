# 🛍️ Lunelle — E-Commerce Platform

> A full-stack PHP + MySQL e-commerce web application. Built as a foundation for a commercial fashion & lifestyle store, with plans to migrate to a modern React-based stack.

![PHP](https://img.shields.io/badge/PHP-7.4+-777BB4?style=flat&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-005C84?style=flat&logo=mysql&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?style=flat&logo=javascript&logoColor=black)
![CSS3](https://img.shields.io/badge/CSS3-1572B6?style=flat&logo=css3&logoColor=white)
![Status](https://img.shields.io/badge/Status-In%20Development-orange?style=flat)

---

## About

Lunelle is an e-commerce platform for fashion and lifestyle products. The current version is a PHP-based MVP covering the full shopping flow — browsing, cart, checkout, order tracking, wishlist, and an admin panel for product and order management.

The platform is being actively developed with plans to integrate a React frontend, payment gateway, and additional commercial features to bring it up to the level of platforms like Amazon and Flipkart.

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

## Current Tech Stack

| Layer | Technology |
|---|---|
| Frontend | HTML5, CSS3, JavaScript (Vanilla), Font Awesome |
| Backend | PHP (MySQLi) |
| Database | MySQL |
| Local Server | WAMP / MAMP / XAMPP |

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

## 🗺️ Planned Upgrades & Future Tech Stack

This section outlines the full roadmap to scale Lunelle into a production-grade commercial platform.

---

### 🔵 Phase 1 — Frontend Upgrade

| Tool | Purpose |
|---|---|
| [React.js](https://react.dev/) | Rebuild UI as reusable components — same approach used by Amazon |
| [Next.js](https://nextjs.org/) | React framework with Server-Side Rendering (SSR) for fast loads and SEO |
| [Tailwind CSS](https://tailwindcss.com/) | Utility-first CSS to replace the custom stylesheet |
| [Framer Motion](https://www.framer.com/motion/) | Smooth animations — product cards, cart slide-in, page transitions |

---

### 🟢 Phase 2 — Backend & API

| Tool | Purpose |
|---|---|
| [Node.js + Express](https://expressjs.com/) | REST API backend to decouple frontend from PHP |
| [Laravel](https://laravel.com/) | Alternative — PHP framework with built-in API, auth, and queue support |
| [GraphQL](https://graphql.org/) | Flexible API queries for product filtering and search |
| [JWT Authentication](https://jwt.io/) | Token-based login system to replace PHP sessions |

---

### 🟡 Phase 3 — Payments & Logistics

| Tool | Purpose |
|---|---|
| [Razorpay](https://razorpay.com/) | Indian payment gateway — UPI, cards, net banking, wallets |
| [Stripe](https://stripe.com/) | International cards, subscriptions, and PaymentIntent API |
| [Shiprocket API](https://www.shiprocket.in/) | Shipping rate calculation, courier assignment, and live tracking |

---

### 🔴 Phase 4 — Performance & Scale

| Tool | Purpose |
|---|---|
| [Redis](https://redis.io/) | In-memory cache for products, cart, and sessions — instant load times |
| [Elasticsearch](https://www.elastic.co/) | Full-text product search with filters, autocomplete, and ranking (like Amazon search) |
| [Cloudinary](https://cloudinary.com/) | Cloud image storage with auto-resize and optimization |
| [AWS S3](https://aws.amazon.com/s3/) | Scalable object storage for product media |
| [Cloudflare CDN](https://www.cloudflare.com/) | Global content delivery — serve assets faster to users anywhere |
| [PostgreSQL](https://www.postgresql.org/) | Upgrade from MySQL for complex queries and large catalogs |

---

### 🟣 Phase 5 — Smart & Real-Time Features

| Tool | Purpose |
|---|---|
| [Firebase](https://firebase.google.com/) | Real-time cart sync, push notifications, and instant updates |
| [SendGrid](https://sendgrid.com/) | Transactional emails — order confirmations, shipping updates |
| [Google Analytics 4](https://analytics.google.com/) | Track user behavior, product views, conversion funnel |
| [Hotjar](https://www.hotjar.com/) | Heatmaps and session recordings — see how users interact |
| [OpenAI API](https://platform.openai.com/) | AI-powered product recommendations ("Customers also bought") |
| [Algolia](https://www.algolia.com/) | Instant search-as-you-type with typo tolerance and merchandising |

---

### 📅 Development Timeline

```
Now       →  Fix debug mode & SQL injection in order flow (security)
Month 1   →  React.js frontend + Tailwind CSS
Month 2   →  REST API backend (Node.js or Laravel)
Month 3   →  Razorpay payment gateway integration
Month 4   →  Elasticsearch for product search
Month 5   →  Cloudinary for image hosting
Month 6+  →  Redis caching, Firebase real-time, AI recommendations
```

---

## License

Open-source under the [MIT License](LICENSE).
