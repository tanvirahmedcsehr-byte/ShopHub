# ShopHub Ecommerce Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:executing-plans (inline) to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Build a complete single-store Laravel + Blade + Tailwind ecommerce app (ShopHub) with catalog, cart, checkout, reviews, auth, and admin order management.

**Architecture:** Laravel monolith; Breeze auth with `customer`/`admin` roles; Eloquent models; service/action classes for cart/checkout; payment strategy handlers (COD, bank transfer, bKash/Nagad mock); Blade storefront + `/admin` dashboard; SQLite locally.

**Tech Stack:** Laravel 11+, Breeze (Blade), Tailwind CSS, SQLite, Pest (smoke tests)

## Global Constraints

- English UI only
- Single store (not multi-vendor)
- Payments: COD + Bank Transfer + bKash mock + Nagad mock
- Flat shipping fee: 50 BDT from config
- Seed admin: `admin@shophub.test` / `password`
- Categories: Grocery, Fashion, Clothing, Organic Food, Electronics, Gadgets
- No real payment gateways in v1

---

## File Structure

```
app/Models/{User,Category,Product,Cart,CartItem,Order,OrderItem,Review,PaymentSubmission}.php
app/Http/Controllers/Store/{Home,Shop,Product,Cart,Checkout,Review,Account}Controller.php
app/Http/Controllers/Admin/{Dashboard,Product,Category,Order,Review,User}Controller.php
app/Http/Middleware/EnsureUserIsAdmin.php
app/Http/Requests/...
app/Services/{CartService,CheckoutService,OrderService}.php
app/Services/Payments/{PaymentHandlerInterface,CodHandler,BankTransferHandler,BkashHandler,NagadHandler,PaymentManager}.php
database/migrations/...
database/seeders/{DatabaseSeeder,CategorySeeder,ProductSeeder,AdminUserSeeder}.php
resources/views/store/...
resources/views/admin/...
routes/web.php
```

---

### Task 1: Laravel + Breeze scaffold

- [ ] Create Laravel app in project root (or temp then move files up if directory not empty)
- [ ] Install Breeze (Blade + Tailwind), build assets
- [ ] Configure SQLite `.env`
- [ ] Verify `php artisan serve` boots

### Task 2: Schema, models, seeders

- [ ] Add `role` to users; create all migrations from design spec
- [ ] Models + relationships
- [ ] Seed admin, categories, products, sample customer/reviews
- [ ] Migrate fresh --seed

### Task 3: Auth roles + admin middleware

- [ ] `EnsureUserIsAdmin` middleware
- [ ] Register alias `admin`
- [ ] Protect `/admin/*` routes

### Task 4: Storefront catalog

- [ ] Home, shop listing (search/filter/sort), product detail
- [ ] Blade layouts + Tailwind UI

### Task 5: Cart + checkout + payments

- [ ] CartService (session + user merge on login)
- [ ] CheckoutService + payment handlers
- [ ] Cart/checkout Blade pages

### Task 6: Reviews + account orders

- [ ] Review submit/list on product page
- [ ] Account order history/detail

### Task 7: Admin dashboard

- [ ] Dashboard stats, products/categories CRUD, orders status + payment verify, reviews moderation, users list

### Task 8: Polish + verify

- [ ] README with run instructions
- [ ] Smoke-test key flows locally
- [ ] Confirm seed credentials work

---

## Spec coverage checklist

| Spec item | Task |
|-----------|------|
| Categories + products | 2, 4 |
| Search/filter | 4 |
| Product detail | 4 |
| Cart | 5 |
| Checkout + COD/bank/bKash/Nagad | 5 |
| Reviews | 6 |
| User login | 1, 3 |
| Admin orders/catalog | 7 |
| SQLite → MySQL ready | 1–2 |
