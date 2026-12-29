# eShoper

A customized multi-vendor e-commerce platform built on **Laravel 8** (derived from **6valley**) with full web storefronts, admin and seller dashboards, delivery-man workflows, POS, REST APIs (v1–v4), and Bangladesh-focused payment and courier integrations.

> **Timezone & Locale Defaults:** Configured for `Asia/Dhaka` (`en` locale) with support for multi-language translations via `api_lang` middleware and dynamic translation helpers.

---

## Key Features

### Multi-Role Platform
- **Customer Storefront (`resources/themes/default/`, `theme_aster/`):** Product browsing, search, category/brand filtering, product comparison, wishlist, flash deals, deal of the day, featured deals, coupons, shopping cart (including guest checkout), loyalty points, customer wallet, shop following, product reviews, support tickets, blog, and static pages (About Us, Terms, Privacy Policy).
- **Admin Panel (`routes/admin.php`):** Full catalog and attribute management, seller approval and payouts, in-house shop management, order & refund management, POS, customer wallet/loyalty/reputation tracking, pending checkout monitoring, banners, deals, blog & RBAC, email templates, SMS & notification setup, multi-currency & language management, theme switching, addon/module management, file manager, sitemap generation, and database/environment settings.
- **Seller Portal (`routes/seller.php`):** Product & stock management, category shipping costs, order processing & refunds, POS, coupons, reviews, delivery-man management & cash collection, wallet withdrawals, live chatting, and sales/transaction reports.
- **Delivery-Man Workflows:** Order assignment, delivery verification, delivery history, cash-in-hand collection, notifications, and withdrawal requests.

### Custom & Regional Extensions
- **PayTic Payment Gateway (`PayTicPaymentController`):** Custom integration with `pay.tic.bd` supporting test/live modes, customer info forwarding, Buy Now online payment requests, and automatic user saving.
- **Bangladesh Local Gateways:** Native support for **bKash**, **Nagad**, **SSLCommerz**, plus 12+ international gateways (Stripe, PayPal, Razorpay, Paystack, Flutterwave, Paymob, Paytabs, Paytm, MercadoPago, LiqPay, SenangPay, Iyzipay, Xendit).
- **Offline Payment Methods:** Admin-configurable manual/offline payment verification.
- **Courier Integrations:**
  - **Steadfast Courier (`SteadFastController`):** Parcel API integration against `portal.packzy.com/api/v1`.
  - **Shiprocket (`ShipRocketController`):** Automated shipping via `seshac/laravel-shiprocket-api`.
- **Bangladesh Address Support:** `Districtname` and `Thananame` models alongside `AddressNameController`.
- **Fraud & Order Controls:** `CustomerReputationController` (check customer reputation status by phone), `OrderIpRestriction`, `PendingCheckoutController` (abandoned/pending checkout list, details, export, delete), and `OrderDeliveryVerification`.
- **Reporting & Exports (`app/Exports/`):** Excel/CSV exports for orders, order reports, products, stock, wishlisted products, customers, reviews, transactions, pending checkouts, sellers, delivery men, withdraw requests, refunds, brands, coupons, employees, and subscribers.
- **Blog & CMS:** Dedicated blog categories, posts, search (`BlogSearchController`), and RBAC permissions (`BlogRbacSeeder`).

---

## Tech Stack

| Layer | Technology |
| :--- | :--- |
| **Backend Framework** | Laravel `^8.65` (PHP `8.0` / `^8.1`) |
| **Frontend Build** | Laravel Mix `^5.0.1`, Bootstrap `^4.0`, jQuery `^3.2`, Vue `^2.5.17`, Sass |
| **Templating** | Blade (`default` and `theme_aster` themes) |
| **Auth & API** | Laravel Passport `^10.2`, Laravel Sanctum `^2.11`, Laravel Socialite `^5.2` |
| **Database** | MySQL (`DB_CONNECTION=mysql`) |
| **Modularity** | `nwidart/laravel-modules` `^8.0` (e.g., `Gateways` module enabled) |
| **PDF & Documents** | `barryvdh/laravel-dompdf`, `mpdf/mpdf`, `milon/barcode` |
| **Spreadsheets** | `maatwebsite/excel`, `phpoffice/phpspreadsheet`, `rap2hpoutre/fast-excel` |
| **Media & Storage** | `intervention/image`, AWS S3 (`league/flysystem-aws-s3-v3`) |
| **Notifications & SMS** | Twilio SDK, Nexmo/Vonage (`nexmo/laravel`), `brian2694/laravel-toastr` |
| **SEO & Misc** | `spatie/laravel-sitemap`, `gregwar/captcha`, `ckeditor/ckeditor` `4.25.1` |

---

## Project Structure

```text
eshoper/
├── app/
│   ├── CPU/                         # Core domain helpers (cart, order, product, category, SMS, theme, translations)
│   ├── Exports/                     # Excel/CSV export classes (20 exports)
│   ├── Http/Controllers/
│   │   ├── Admin/                   # Admin dashboard, catalog, orders, Steadfast, Shiprocket, reputation, settings
│   │   ├── Seller/                  # Seller portal, POS, inventory, orders, payouts
│   │   ├── Web/                     # Storefront controllers (home, products, cart, blog, compare, profile)
│   │   ├── Payment_Methods/         # PayTic, bKash, Nagad, SSLCommerz, Stripe, PayPal, and 10+ other gateways
│   │   └── api/                     # Versioned REST API controllers (v1, v2, v3, v4)
│   ├── Model/ & Models/             # Eloquent models (Order, Product, CustomerReputation, PendingCheckout, Districtname, etc.)
│   ├── Services/                    # CouponService
│   └── Traits/                      # Shared traits (e.g., Processor for payment configs)
├── config/                          # Laravel & third-party configs (sslcommerz, shiprocket, paypal, razor, etc.)
├── database/
│   └── seeders/                     # AdminLogin, PaymentGateways, BusinessSettingsDefault, BlogRbac, OrderManager, Nagad, PayTic
├── installation/                    # Installer/updater route snippets and backups
├── resources/
│   └── themes/                      # Storefront themes: default, theme_aster
├── routes/
│   ├── web.php                      # Storefront & web routes
│   ├── admin.php                    # Admin panel routes
│   ├── seller.php                   # Seller portal routes
│   ├── customer.php                 # Customer account routes
│   ├── api/                         # REST API routes (v1, v2, v3/seller, v4)
│   ├── install.php & update.php     # Installer & updater routes
│   └── shared.php                   # Shared utility routes
├── modules_statuses.json            # Module flags (Gateways: true)
├── composer.json                    # PHP dependencies & autoloaded CPU helper files
├── package.json                     # Node/Mix build scripts
└── webpack.mix.js                   # Laravel Mix asset pipeline
```

---

## REST API Overview

All API routes apply the `api_lang` middleware for localized responses.

| Version | Prefix | Main Route Groups |
| :--- | :--- | :--- |
| **v1** | `/api/v1` | `auth`, `config`, `products`, `categories`, `brands`, `seller`, `cart`, `shipping-method`, `order`, `customer`, `address`, `wish-list`, `compare`, `support-ticket`, `flash-deals`, `deals`, `dealsoftheday`, `attributes`, `notifications` |
| **v2** | `/api/v2` | `seller` (`auth`, `registration`, `brands`, `products`, `orders`, `refund`, `shipping`, `shipping-method`, `messages`) and `delivery-man` (`auth`, `messages`) |
| **v3** | `/api/v3/seller` | `auth`, `registration`, `brands`, `products`, `orders`, `refund`, `coupon`, `shipping`, `shipping-method`, `messages`, `pos`, `delivery-man`, `withdraw`, `emergency-contact`, `notification` |
| **v4** | `/api/v4` | Updated customer/storefront endpoints mirroring `v1` (`auth`, `config`, `cart`, `products`, `categories`, `brands`, `seller`, `customer`, `address`, `order`, `support-ticket`, `compare`, `wish-list`, `flash-deals`, `deals`) |

---

## Requirements

- **PHP:** `8.0` or `8.1`
- **PHP Extensions:** `curl`, `intl`, `json`, `mysqli`, `openssl`, `zip`, `gd` (plus standard Laravel extensions: `mbstring`, `pdo_mysql`, `xml`, `bcmath`, `fileinfo`)
- **Composer:** 2.x
- **Database:** MySQL 5.7+ / MariaDB 10.3+
- **Node.js & npm:** Required only if recompiling frontend assets (`webpack.mix.js`)

---

## Installation & Local Setup

1. **Clone the repository**
   ```bash
   git clone https://github.com/hasanuzzamanpriyam/eshoper.git
   cd eshoper
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Configure environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Update the database and application variables in `.env`:
   ```env
   APP_NAME=eShoper
   APP_ENV=local
   APP_DEBUG=true
   APP_MODE=live
   APP_URL=http://localhost:8000

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=your_database_name
   DB_USERNAME=your_database_user
   DB_PASSWORD=your_database_password
   ```

4. **Run migrations and seeders**
   ```bash
   php artisan migrate --seed
   ```
   The default `DatabaseSeeder` runs:
   - `AdminLoginSeeder`
   - `PaymentGatewaysTableSeeder`
   - `BusinessSettingsDefaultSeeder`
   - `BlogRbacSeeder`
   - `OrderManagerSeeder`

   Optional gateway seeders you can run individually if needed:
   ```bash
   php artisan db:seed --class=PayTicPaymentSeeder
   php artisan db:seed --class=NagadPaymentSeeder
   ```

5. **Create the storage symlink**
   ```bash
   php artisan storage:link
   ```

6. **Build frontend assets (optional)**
   ```bash
   npm install
   npm run dev   # or: npm run prod
   ```

7. **Start the local server**
   ```bash
   php artisan serve
   ```
   *(On Windows, `start_server.bat` is also included in the root directory.)*

---

## Payment Gateway Configuration

Payment gateways are managed via the Admin Panel and stored in the `payment_config` table (processed by `app/Traits/Processor.php` and `modules_statuses.json` → `Gateways: true`).

For **PayTic**, configure the following JSON fields in `live_values` / `test_values`:
- `api_key` — Your PayTic API key
- `base_url` — Defaults to `https://pay.tic.bd/api`
- `callback_url` — Defaults to `url('/')`

---

## Maintenance & Security Notes

Before deploying to production:
- **Rotate & Externalize Credentials:** `app/Http/Controllers/Admin/SteadFastController.php` currently contains hardcoded Steadfast API credentials (`apiKey` and `secretKey`). Move them into `.env` / `config/services.php` and rotate the keys.
- **Change Seeded Passwords:** Update the default admin credentials created by `AdminLoginSeeder` immediately after setup.
- **Disable Debug Mode:** Set `APP_DEBUG=false` and `APP_ENV=production` in `.env`.
- **Clean Up Root Directory:** Remove temporary/debug files before production deployment (e.g., `check3.log`, `error.log`, `route_check.log`, `route_final.log`, `debug_output.txt`, `temp_home.html`, `temp_home_2.html`, `rendered_view.html`, `test*.php`, `test.txt`, `test.xlsx`, `check_gd.php`, `gd_debug.php`, `fix_script.php`, `tmp_script.blade.php`).
- **6valley Activation Keys:** `.env.example` includes `PURCHASE_CODE`, `BUYER_USERNAME`, and `SOFTWARE_ID` from the upstream 6valley base. Configure or clean these according to your deployment licensing.

---

## License

No explicit repository license file is present on GitHub (upstream Laravel `composer.json` lists `MIT`). Please add a `LICENSE` file if you plan to distribute or open-source this project.
