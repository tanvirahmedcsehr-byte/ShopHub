# ShopHub Ecommerce — Design Spec

**Date:** 2026-12-06  
**Status:** Approved for planning  
**Stack:** Laravel + Blade + Tailwind CSS  
**Goal:** Working demo now; production-ready path later (MySQL, real payment APIs)

---

## 1. Purpose

ShopHub is a single-store ecommerce website covering grocery, fashion, clothing, organic food, electronics, and gadgets. Customers can browse by category, search/filter, view product details, add to cart, checkout with multiple payment methods (including COD), leave reviews, and manage their orders after login. Admins manage catalog, orders, payments verification, reviews, and users from a dashboard.

---

## 2. Architecture

Single Laravel monolith application.

| Layer | Responsibility |
|--------|----------------|
| Storefront | Public Blade UI: home, shop, product, cart, checkout, account |
| Admin | `/admin` Blade UI: dashboard, CRUD, order/payment management |
| Auth | Laravel Breeze; roles: `customer`, `admin` |
| Persistence | Eloquent + migrations; SQLite locally; MySQL-compatible schema |
| Domain logic | Thin controllers; Actions/Services for cart, checkout, orders, payments |
| Payments | Pluggable handlers: COD, Bank Transfer, bKash mock, Nagad mock |

**High-level flow:** Browse → Cart → Checkout → Order created → Admin updates status / verifies payment.

---

## 3. Data Model

### Categories (seeded)

- Grocery  
- Fashion  
- Clothing  
- Organic Food  
- Electronics  
- Gadgets  

### Tables

**users**  
- name, email, password, role (`customer` | `admin`)

**categories**  
- name, slug, image (nullable), timestamps

**products**  
- category_id, name, slug, description, price, stock, image (nullable), is_active, timestamps

**carts**  
- user_id (nullable for guest), session_id (nullable), timestamps  
- Guest cart uses session; merges into user cart on login

**cart_items**  
- cart_id, product_id, quantity

**orders**  
- user_id  
- status: `pending` | `confirmed` | `shipped` | `delivered` | `cancelled`  
- payment_method: `cod` | `bank_transfer` | `bkash` | `nagad`  
- payment_status: `pending` | `paid` | `failed`  
- subtotal, shipping_fee (flat fee from config, default `50` BDT; free if subtotal ≥ threshold optional later — v1 uses flat only), total  
- shipping fields: name, phone, address, city, postal_code  
- timestamps

**order_items**  
- order_id, product_id (nullable if product deleted), name snapshot, price snapshot, quantity

**reviews**  
- product_id, user_id, rating (1–5), comment, is_approved (default true for MVP; admin can hide), timestamps  
- One review per user per product (unique constraint)

**payment_submissions**  
- order_id, method (`bank_transfer` | `bkash` | `nagad`), reference (trx id / note), status (`pending` | `verified` | `rejected`), timestamps

### Status rules

- Order: `pending` → `confirmed` → `shipped` → `delivered`; or `cancelled` from `pending`/`confirmed`  
- COD: payment_status stays `pending` until delivered (or admin marks paid)  
- Bank / bKash / Nagad: payment_status `pending` until admin verifies submission → `paid`

---

## 4. Storefront Features

### Home
- Hero, category grid, featured products

### Shop / Category listing
- Search by product name  
- Filters: category, price range, in-stock only  
- Sort: newest, price low→high, price high→low  
- Paginated product cards linking to detail

### Product detail
- Name, price, stock, description, image  
- Add to cart (quantity, stock-aware)  
- Reviews list + authenticated review form

### Cart
- View items, update quantity, remove item, subtotal  
- Persist for guests via session; merge on login

### Checkout (authenticated)
- Shipping address form  
- Payment method selection: COD, Bank Transfer, bKash, Nagad  
- For bank/bKash/Nagad: collect reference/trx note  
- Place order: validate stock, create order + items, decrement stock, clear cart, create payment_submission when needed

### Account
- Profile view/edit (name)  
- Order history and order detail

### Auth
- Register, login, logout (Breeze)

---

## 5. Admin Dashboard (`/admin`)

Protected by `auth` + `admin` role middleware.

| Module | Capabilities |
|--------|----------------|
| Dashboard | Order counts, revenue summary (paid/delivered totals), recent orders |
| Products | Full CRUD, stock, is_active, category assignment, image upload |
| Categories | Full CRUD |
| Orders | List/filter by status & payment, detail view, update order status, verify/reject payment submissions |
| Reviews | List, approve/hide/delete |
| Users | Customer list (read-only for MVP) |

**Seed admin:** `admin@shophub.test` / `password`

---

## 6. Payments

| Method | Customer action | Admin action |
|--------|-----------------|--------------|
| COD | Select at checkout | Confirm/ship; mark paid on deliver (or manually) |
| Bank Transfer | Submit reference/note | Verify → payment paid |
| bKash (mock) | Submit trx ID | Verify → payment paid |
| Nagad (mock) | Submit trx ID | Verify → payment paid |

No real payment gateway in v1. Handlers are isolated so real APIs can replace mocks later.

---

## 7. Security & Validation

- CSRF on all forms; Breeze auth  
- Admin routes role-gated  
- Form Requests for checkout, cart, product admin, reviews  
- Stock check at add-to-cart and place-order (transaction + lock where practical)  
- Guarded mass assignment; hashed passwords  
- No secrets committed; `.env` for app config  

---

## 8. Edge Cases

- Empty cart cannot checkout  
- Out-of-stock products cannot be added or ordered; concurrent oversell minimized via DB transaction  
- Guests browse and use cart; checkout requires login  
- Inactive products hidden from storefront  
- Admin can cancel `pending`/`confirmed` orders and restock  

---

## 9. Out of Scope (v1)

- Multi-vendor marketplace  
- Real bKash/Nagad/Stripe gateways  
- Multi-language UI  
- Wishlist, coupons, live chat  
- Mobile native apps  

---

## 10. Non-Functional

- English UI  
- Responsive Tailwind layouts  
- Seed data: 6 categories, multiple products per category, sample reviews, demo customer + admin  
- Local: `php artisan serve` + SQLite  
- Production path: MySQL, env-based config, storage for images  

---

## 11. Success Criteria

1. Customer can register/login, browse by category, search/filter, open product detail, review, cart, and checkout with COD or mock digital/bank payment.  
2. Admin can manage catalog and move orders through statuses, including verifying mock payments.  
3. App runs locally with seeded demo data and is structured for MySQL + real gateways later.
