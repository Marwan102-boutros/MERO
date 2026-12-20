# MERO | MIROTECH

A Laravel 8 portfolio store with a Blade storefront, live search, category filters, variant galleries, product reviews, shopping cart, order management, PDF receipts, blog and spreadsheet imports.

## Explore the store

1. Sign in as the customer. Search for **City Shirt**, select a size and place a cash order.
2. Open a private browser window for the admin account. Mark the order as delivered and download the PDF receipt.
3. Return to the customer window to review the product.

## Local preview

Use PHP 8.1 CLI, Composer 2 and the SQLite, GD, mbstring, XML, cURL and ZIP extensions. On Linux or WSL, start from a fresh clone in your home directory. If you already extracted the archive, run only the last command inside the project directory.

    git clone https://github.com/Marwan102-boutros/MERO.git
    cd MERO

    bash preview.sh

Visit http://127.0.0.1:8018. Save both generated passwords shown on first launch. Accounts use customer@example.test and admin@example.test. Restart using the same script. Compiled storefront assets are included.

The launcher uses database/database.sqlite. DemoCatalogSeeder inserts 12 products only into an empty local or testing catalogue, using the template images in public/images. Six products offer size options. No original customer data, uploaded photos or database dump is required. Mail goes to the local log. Google sign-in requires OAuth settings and is hidden when not configured. Existing password accounts cannot be automatically linked by email.

## Verification

    php8.1 vendor/bin/phpunit

Tests use in-memory SQLite. Exercise search, product variants, stock limits, cart edits, cash checkout and cancellation. Deliver a second order as admin and check the receipt and buyer review. Product quantity is total stock and each variant has its own limit. Discounts are percentages. Order prices are unit prices.

## Stripe sandbox

Set STRIPE_SECRET locally to a test secret and restart. Never commit it. The server verifies payment against the reserved lines, owner, currency and amount. Return to the cart to check or cancel open sessions. To reconcile abandoned test sessions run

    php8.1 artisan payments:sync

Alternatively keep php8.1 artisan schedule:work running in another terminal. No Stripe webhook is configured. Without reconciliation an abandoned checkout can hold stock. Paid orders require separate refund handling.

## Scope

Local portfolio preview only. The original Laravel and PHP versions are retained for compatibility. Do not deploy this legacy stack as a live payment service. Before public redistribution verify rights to the bundled template, photographs and fonts. Keep local credentials, database files and uploads outside Git.

## Test environments

The default suite uses SQLite. MySQL 8.0.46 was also tested with PHP 8.1 using an isolated database and a separate process per test. Several fixtures depend on IDs starting at 1. MySQL does not reset those counters on a transaction rollback. Never point the test suite at a database containing data you want to keep.

## Template credits

- Storefront based on Famms by [Free HTML Templates](https://html.design/).
- Admin dashboard based on [Corona Admin by BootstrapDash](https://www.bootstrapdash.com/product/corona-free/).

Third-party assets retain their respective licenses.
