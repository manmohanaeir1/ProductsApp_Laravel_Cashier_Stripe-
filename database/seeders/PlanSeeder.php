<?php

namespace Database\Seeders;

use App\Models\Plan;
use Illuminate\Database\Seeder;

class PlanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Plan::query()->updateOrCreate(
            ['slug' => 'starter'],
            [
                'name' => 'Starter',
                'description' => 'For personal projects and small teams.',
                'currency' => 'usd',
                'price_cents' => 900,
                'interval' => 'month',
                'interval_count' => 1,
                'features' => [
                    'Up to 3 team members',
                    'Basic support',
                    'Email notifications',
                ],
                'sort_order' => 10,
                'is_active' => true,
                'is_featured' => false,
                'stripe_product_id' => 'prod_TuoTDPTxyRe3Kv',
                'stripe_price_id' => 'price_1SwyqnLZXALm3XSqZPKwuSho',
            ]
        );

        Plan::query()->updateOrCreate(
            ['slug' => 'pro'],
            [
                'name' => 'Pro',
                'description' => 'For growing businesses that need more.',
                'currency' => 'usd',
                'price_cents' => 2900,
                'interval' => 'month',
                'interval_count' => 1,
                'features' => [
                    'Up to 10 team members',
                    'Priority support',
                    'Advanced analytics',
                ],
                'sort_order' => 20,
                'is_active' => true,
                'is_featured' => true,
                'stripe_product_id' => 'prod_TuoTDPTxyRe3Kv',
            ]
        );

        Plan::query()->updateOrCreate(
            ['slug' => 'business'],
            [
                'name' => 'Business',
                'description' => 'For larger teams and advanced needs.',
                'currency' => 'usd',
                'price_cents' => 9900,
                'interval' => 'month',
                'interval_count' => 1,
                'features' => [
                    'Unlimited team members',
                    'Dedicated support',
                    'SLA & custom onboarding',
                ],
                'sort_order' => 30,
                'is_active' => true,
                'is_featured' => false,
                'stripe_product_id' => 'prod_TuoTDPTxyRe3Kv',
            ]
        );
    }
}
