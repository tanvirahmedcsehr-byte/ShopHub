# ShopHub

Premium single-store multi-category ecommerce platform built with Laravel, Blade, Tailwind CSS, and Alpine.js.

## Features

- Storefront: homepage, shop (filters/sort/grid-list), category pages, product details, cart, checkout, order confirmation, reviews
- Payments (v1 mock): Cash on Delivery, Bank Transfer, bKash, Nagad
- Customer account: dashboard, profile, orders, tracking timeline, payment info, settings
- Admin (`/admin`): stats, products, categories, orders, payment verification, reviews, customers
- SQLite locally; MySQL-compatible schema for production

## Requirements

- PHP 8.2+
- Composer
- Node.js 18+

## Local setup

```bash
composer install
copy .env.example .env   # Windows
php artisan key:generate
# ensure database/database.sqlite exists
php artisan migrate --seed
php artisan storage:link
npm install && npm run build
php artisan serve
```

Open http://127.0.0.1:8000

## Demo credentials (development only)

| Role | Email | Password |
|------|-------|----------|
| Admin | `admin@shophub.test` | `password` |
| Customer | `customer@shophub.test` | `password` |

**Change these before any production deployment.**

Admin panel: http://127.0.0.1:8000/admin

## Tests

```bash
php artisan test
```

## Production notes

1. Set `APP_ENV=production`, `APP_DEBUG=false`, strong `APP_KEY`.
2. Switch DB to MySQL:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=shophub
DB_USERNAME=root
DB_PASSWORD=secret
```

3. Run `php artisan migrate --force` and `php artisan config:cache`.
4. Serve `public/` via Nginx/Apache; run `npm run build`.
5. Replace mock payment handlers in `app/Services/Payments/Handlers` with real gateway APIs when ready.
6. Shipping fee: `SHOPHUB_SHIPPING_FEE` in `.env` (default `50`).

## Architecture

- Thin controllers + Form Requests
- `CartService`, `CheckoutService`, `OrderService`
- Extensible `PaymentHandlerInterface` + `PaymentManager`
- `OrderPolicy` for ownership checks
- Config: `config/shophub.php`

## Known v1 limitations

- Wishlist UI is present but not persisted yet
- Product gallery uses the primary image (no multi-upload table yet)
- Payment gateways are intentionally mocked
