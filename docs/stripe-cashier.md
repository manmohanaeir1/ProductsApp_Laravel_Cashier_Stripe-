# Laravel Cashier (Stripe) Integration Guide

This project uses a `plans` table (`App\Models\Plan`) that is ready to store Stripe IDs:

- `stripe_product_id` (Stripe Product)
- `stripe_price_id` (Stripe Price)

This guide sets up **Laravel Cashier (Stripe)** and wires it to the existing Pricing page.

## What we implemented in this repo

- **Pricing page**: `GET /pricing` renders DB-backed plans.
- **Checkout** (subscription): `POST /checkout/{plan:slug}` creates a Stripe Checkout Session via Cashier.
- **Webhook endpoint**: `POST /stripe/webhook` (provided by Cashier).
- **Billing portal**: `GET /billing` redirects to Stripe Billing Portal (requires auth).
- **Dev login** (local only): `GET /dev/login` logs in the first user for quick testing.

Code locations:
- Checkout: `app/Http/Controllers/CheckoutController.php`
- Billing portal: `app/Http/Controllers/BillingController.php`
- Routes: `routes/web.php`
- Plans: `app/Models/Plan.php`, `database/seeders/PlanSeeder.php`

## 1) Install Cashier

```bash
composer require laravel/cashier
```

## 2) Publish + run Cashier migrations

```bash
php artisan vendor:publish --tag="cashier-migrations"
php artisan migrate
```

Cashier adds tables used for subscriptions (for example `subscriptions`, `subscription_items`, etc).

## 3) Add Stripe keys to `.env`

Add these (use your own real keys from the Stripe dashboard):

```env
STRIPE_KEY=pk_test_...
STRIPE_SECRET=sk_test_...
STRIPE_WEBHOOK_SECRET=whsec_...
```

Notes:
- `STRIPE_KEY` is safe to expose to the browser.
- `STRIPE_SECRET` and `STRIPE_WEBHOOK_SECRET` must stay server-side.
- `STRIPE_WEBHOOK_SECRET` is **not** your webhook URL. It’s the signing secret Stripe shows after you create a webhook endpoint.
- Put `STRIPE_WEBHOOK_SECRET` in your project’s `.env` file (same place as `STRIPE_KEY` / `STRIPE_SECRET`). Cashier uses it to verify Stripe webhook signatures for `POST /stripe/webhook`.

### Docker note (important)

This repo runs the app in Docker. Make sure the container loads your `.env` values:
- `docker-compose.yml` includes `env_file: .env` for `laravel.test`.
- After changing `.env`, recreate the container and clear config cache:

```bash
docker compose up -d --force-recreate laravel.test
docker compose exec laravel.test php artisan optimize:clear
```

## 4) Make the User billable

In `app/Models/User.php`, add Cashier’s `Billable` trait:

```php
use Laravel\Cashier\Billable;

class User extends Authenticatable
{
    use Billable;
}
```

Cashier also needs user billing columns (`stripe_id`, payment method columns, etc). In this repo we add them via:
- `database/migrations/2026_02_04_010000_add_cashier_columns_to_users_table.php`

## 5) Create Stripe Products + Prices for your plans

### Stripe Dashboard clicks (where to find Product / Price IDs)

1) Stripe Dashboard → **Product catalog** → **Products**
2) **Add product** (or open existing)
3) Inside the product, go to **Prices / Pricing** → **Add price**
4) Choose:
   - Type: **Recurring**
   - Interval: **Monthly** (or yearly if you want)
   - Amount: (e.g. 9 / 29 / 99)
5) Save

Copy IDs:
- **Product ID** looks like `prod_...`
- **Price ID** looks like `price_...` (often `price_1...`)

### How to store them in this app

Save the IDs into your `plans` table:
- `stripe_product_id` = `prod_...` (optional for display / admin use)
- `stripe_price_id` = `price_...` (**required** for checkout)

Tip: you can update them manually in DB or create an admin-only command later.

#### Quick update (Docker + Tinker)

```bash
docker compose exec laravel.test php artisan tinker
```

```php
App\Models\Plan::where('slug', 'starter')->update(['stripe_price_id' => 'price_...']);
App\Models\Plan::where('slug', 'pro')->update(['stripe_price_id' => 'price_...']);
App\Models\Plan::where('slug', 'business')->update(['stripe_price_id' => 'price_...']);
```

## 6) Choose your billing model

Cashier supports multiple approaches. For your case (a Pricing page with monthly plans), the most common is:

- **Subscriptions**: user subscribes to a recurring plan (monthly)

We’ll use a single subscription name:
- subscription name: `default`

## 7) Checkout flow (Subscription)

High-level flow:
1. User clicks “Get started” for a plan
2. Backend creates a Stripe Checkout Session for the plan’s `stripe_price_id`
3. Stripe redirects back to your app on success/cancel
4. Webhook confirms subscription events

### Routes used in this repo

- `POST /checkout/{plan:slug}` → create checkout and redirect to Stripe
- `GET /billing/success` → success page
- `GET /billing/cancel` → cancel page

### Core Cashier calls (what the code does)

```php
return $request->user()
    ->newSubscription('default', $plan->stripe_price_id)
    ->checkout([
        'success_url' => route('billing.success').'?session_id={CHECKOUT_SESSION_ID}',
        'cancel_url' => route('billing.cancel'),
    ]);
```

Billing portal (manage subscription / payment method in Stripe):

```php
return $request->user()->redirectToBillingPortal(route('pricing'));
```

## 8) Webhooks

Cashier provides a webhook handler route (already present in `php artisan route:list`):

- `POST /stripe/webhook`

You must configure this endpoint in Stripe Dashboard and set:

```env
STRIPE_WEBHOOK_SECRET=whsec_...
```

Where to get it:
- Stripe Dashboard → **Developers** → **Webhooks** → click your endpoint → **Signing secret** → **Reveal** → copy the `whsec_...` value.

### Local webhooks with ngrok (Step-by-step)

Assuming your app is running on port **8009**:

#### 0) Create an ngrok account + add your auth token

ngrok requires an account + auth token for most use cases.

1) Create an account: ngrok dashboard → **Your Authtoken**
2) Copy your token
3) Install the token locally on your machine:

```bash
ngrok config add-authtoken YOUR_NGROK_AUTHTOKEN

docker run --rm -it -e NGROK_AUTHTOKEN="YOUR_AUTHTOKEN" -p 4040:4040 ngrok/ngrok http host.docker.internal:8009

```

After this, `ngrok http 8009` will work without the “not authorized” errors.

1) Start ngrok:

```bash
ngrok http 8009
```

2) Copy the public HTTPS URL, for example:

`https://d891-27-34-77-43.ngrok-free.app`

3) Stripe Dashboard → **Developers** → **Webhooks** → **Add endpoint**
4) Endpoint URL:

`https://YOUR_NGROK_DOMAIN/stripe/webhook`

5) Select events (typical for subscriptions):
- `customer.subscription.created`
- `customer.subscription.updated`
- `customer.subscription.deleted`
- `invoice.paid`
- `invoice.payment_failed`

6) Save and copy the **Signing secret** (`whsec_...`) into `.env`:

```env
STRIPE_WEBHOOK_SECRET=whsec_...
```

7) Restart container env + clear cache:

```bash
docker compose up -d --force-recreate laravel.test
docker compose exec laravel.test php artisan optimize:clear
```

ngrok dashboard (optional): `http://127.0.0.1:4040`

#### Can I run ngrok inside Docker?

Recommended: run ngrok on your host (Windows) and forward to the app port (`8009`). This is simplest and avoids extra container setup.

If you really want ngrok in Docker, you can add a separate service and pass the token in `.env`:

```env
NGROK_AUTHTOKEN=...
```

Then run:

```bash
docker compose up -d ngrok
```

### Webhook route note

You do **not** need to add a route manually in this repo: Cashier already registers `POST /stripe/webhook`.

## 9) What to store in your database

Cashier stores subscription details in Cashier tables. Your `plans` table should store:
- Display info (`name`, `description`, `features`, `price_cents`, etc)
- Stripe IDs (`stripe_product_id`, `stripe_price_id`)

Do **not** store card data in your DB.

## 10) Recommended next implementation steps

1. Add authentication (so `request->user()` exists)
2. Add a “Subscribe” controller + routes
3. Update Pricing buttons to submit to checkout route
4. Add a basic Billing page showing current subscription status
5. Add webhook secret and test subscription lifecycle

## Terms / functions (quick reference)

**Stripe Product (`prod_...`)**
- A catalog item in Stripe (e.g. “Pro Plan”).
- Not used for charging by itself.

**Stripe Price (`price_...`)**
- The billable price configuration (amount + recurring interval).
- This is what Cashier uses when creating subscriptions / checkout sessions.

**Stripe Checkout**
- Hosted payment page by Stripe.
- Cashier creates a Checkout Session and redirects the browser.

**Stripe Billing Portal**
- Hosted “manage subscription” page by Stripe.
- Cashier redirects the customer there.

**Cashier**
- Laravel package that wraps Stripe billing (customers, subscriptions, invoices).

**`Billable` trait**
- Adds methods like `newSubscription()`, `checkout()`, `redirectToBillingPortal()`.

**`newSubscription('default', $priceId)`**
- Creates a subscription builder (subscription name `default` is just a label used by your app).

**`checkout([...])`**
- Creates a Stripe Checkout Session for the subscription and returns a Cashier Checkout response.

**`/stripe/webhook`**
- Endpoint Stripe calls for subscription lifecycle events.
- Verified using `STRIPE_WEBHOOK_SECRET` (the `whsec_...` signing secret).

## Troubleshooting (common errors)

**“This API call cannot be made with a publishable API key”**
- You put a `pk_...` value in `STRIPE_SECRET`.
- Fix: `STRIPE_SECRET=sk_...`, `STRIPE_KEY=pk_...`, clear config cache, recreate container.

**“No such price: 'price_...'”**
- Your DB still has the placeholder.
- Fix: set a real `price_...` from Stripe Product → Prices.

**`getenv('STRIPE_SECRET')` prints `MISSING`**
- Container didn’t load env vars.
- Fix: ensure `env_file: .env` is set and recreate `laravel.test`.
