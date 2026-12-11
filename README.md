# GROWMATE — Laravel Website

Responsive gardening e-commerce starter built with Laravel 12, Blade, Tailwind-inspired CSS and MySQL.

## Important scope note
This package is a functional Laravel starter/MVP foundation. Shop, product details, cart, account registration/login, checkout order creation, customer order history, admin product CRUD, admin order status updates, article publishing, and the Midtrans QRIS integration adapter are included. Important: this is not yet the complete production implementation requested. Some blueprint modules (full Plant Match recommendation engine, complete My Garden CRUD/calendar/journal, wishlist actions, review submission/moderation, comparison persistence, full supplier procurement, advanced analytics, image upload workflows, courier API, refund workflow, and full Starter Kit/Build Your Kit checkout integration) are represented by database structures or feature entry pages and require further implementation before a production launch. The payment gateway is disabled by default until merchant credentials are configured.

## Requirements
- PHP 8.2+
- Composer 2
- MySQL 8.0+ / MariaDB compatible
- PHP extensions required by Laravel (pdo_mysql, mbstring, openssl, tokenizer, xml, ctype, json, bcmath, fileinfo)

## Local installation
1. Extract the ZIP.
2. Run `composer install`.
3. Copy `.env.example` to `.env`.
4. Create a MySQL database named `growmate_db`.
5. Set DB credentials in `.env`.
6. Run `php artisan key:generate`.
7. Run `php artisan migrate --seed`.
8. Run `php artisan storage:link`.
9. Run `php artisan serve` and open the shown URL.

Demo accounts after seeding:
- Admin: `admin@growmate.test` / `ChangeMe123!`
- Customer: `customer@growmate.test` / `ChangeMe123!`
Change both passwords immediately and never use demo credentials in production.

## Import SQL with phpMyAdmin
1. Create database `growmate_db` with collation `utf8mb4_unicode_ci`.
2. Select the database in phpMyAdmin.
3. Import `database/growmate_db.sql`.
4. Configure `.env` with the same database credentials.
5. Do not run migrations again if you imported the SQL dump; choose either SQL import or `migrate --seed` for a fresh install.

## Hosting deployment
1. Use PHP 8.2+ hosting with Composer/SSH and MySQL.
2. Upload the project outside the public web root where possible.
3. Point the domain document root to the project's `public/` directory. Do not expose `.env`, `app/`, `vendor/`, or `storage/` publicly.
4. Run `composer install --no-dev --optimize-autoloader`.
5. Configure `.env`: APP_ENV=production, APP_DEBUG=false, APP_URL, DB credentials, and a strong APP_KEY.
6. Import SQL or run `php artisan migrate --force` (not both on the same empty database).
7. Run `php artisan storage:link`, `php artisan config:cache`, `php artisan route:cache`, `php artisan view:cache`.
8. Ensure `storage/` and `bootstrap/cache/` are writable by the web server.
9. Set HTTPS and configure backups, logs, queue worker and scheduler if used.

If hosting forces the public folder to `public_html`, use a secure deployment layout: keep the Laravel application outside `public_html`, copy only the contents of `public/` into `public_html`, and adjust `index.php` paths to the private application directory. Ask the hosting provider if they support a custom document root.

## Midtrans QRIS setup
1. Create a Midtrans merchant account and use Sandbox first.
2. Set `MIDTRANS_SERVER_KEY`, `MIDTRANS_CLIENT_KEY`, `MIDTRANS_IS_PRODUCTION=false`, `MIDTRANS_ENABLED=true` in `.env`.
3. Register webhook/notification URL: `https://your-domain.com/webhooks/midtrans`.
4. Test QR generation, paid, expire, duplicate webhook, amount mismatch and invalid signature in Sandbox.
5. Only switch to production after merchant verification and end-to-end testing. Never expose the Server Key in frontend code.

## Routes
Public: `/`, `/shop`, `/products/{slug}`, `/articles`, `/articles/{slug}`, `/features/{slug}`, `/cart`, `/whatsapp`.
Auth: `/login`, `/register`, `/orders`, `/checkout`.
Admin (admin/super_admin): `/admin`, `/admin/products`, `/admin/orders`, `/admin/articles`.
Webhook: `POST /webhooks/midtrans`.

## Notes
- Shipping fee in this MVP is a fixed configurable placeholder of Rp15,000; connect a courier API or admin rate table before production.
- Product imagery uses clean illustrative placeholders; upload licensed product photos before launch.
- The SQL dump contains schema and sample catalog/accounts; demo credentials must be changed.
- Run a security review and test on the actual hosting environment before taking real orders.
