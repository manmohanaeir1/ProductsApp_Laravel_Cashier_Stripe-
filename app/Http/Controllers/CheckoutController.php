<?php

namespace App\Http\Controllers;

use App\Models\Plan;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Laravel\Cashier\Exceptions\IncompletePayment;

class CheckoutController extends Controller
{
    public function subscribe(Request $request, Plan $plan)
    {
        if (! $request->user()) {
            if (app()->environment('local')) {
                return redirect()->route('dev.login');
            }

            abort(403, 'Login required.');
        }

        if (! $plan->stripe_price_id) {
            return back()
                ->withErrors(['plan' => 'This plan is not connected to Stripe yet.'])
                ->setStatusCode(422);
        }

        try {
            return $request->user()
                ->newSubscription('default', $plan->stripe_price_id)
                ->checkout([
                    'success_url' => route('billing.success').'?session_id={CHECKOUT_SESSION_ID}',
                    'cancel_url' => route('billing.cancel'),
                ]);
        } catch (IncompletePayment $e) {
            return redirect()->route('cashier.payment', [$e->payment->id, 'redirect' => route('billing.success')]);
        }
    }
}
