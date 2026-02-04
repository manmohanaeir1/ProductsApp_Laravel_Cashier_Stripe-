# Laravel Cashier (Stripe) Integration Guide

This project uses a `plans` table (`App\Models\Plan`) that is ready to store Stripe IDs:

- `stripe_product_id` (Stripe Product)
- `stripe_price_id` (Stripe Price)

This guide sets up **Laravel Cashier (Stripe)** and wires it to the existing Pricing page.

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

## 4) Make the User billable

In `app/Models/User.php`, add Cashier’s `Billable` trait:

```php
use Laravel\Cashier\Billable;

class User extends Authenticatable
{
    use Billable;
}
```

## 5) Create Stripe Products + Prices for your plans

In Stripe Dashboard:
- Create a **Product** for each Plan (Starter, Pro, Business).
- Create a **recurring Price** (monthly) for each Product.

Save the IDs into your `plans` table:
- `stripe_product_id` = `prod_...`
- `stripe_price_id` = `price_...`

Tip: you can update them manually in DB or create an admin-only command later.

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

### Routes you’ll add (next step)

- `POST /checkout/{plan:slug}` → create checkout and redirect to Stripe
- `GET /billing/success` → success page
- `GET /billing/cancel` → cancel page

### Core Cashier call (what the controller will do)

```php
return $request->user()
    ->newSubscription('default', $plan->stripe_price_id)
    ->checkout([
        'success_url' => route('billing.success').'?session_id={CHECKOUT_SESSION_ID}',
        'cancel_url' => route('billing.cancel'),
    ]);
```

## 8) Webhooks

Cashier provides a webhook handler route:

- `POST /stripe/webhook`

You must configure this endpoint in Stripe Dashboard and set:

```env
STRIPE_WEBHOOK_SECRET=whsec_...
```

For local development, you can forward webhooks to your machine using Stripe CLI (optional).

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
