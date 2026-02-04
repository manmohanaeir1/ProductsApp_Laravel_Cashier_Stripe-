<?php

use App\Http\Controllers\BillingController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\PricingController;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/pricing', [PricingController::class, 'index'])->name('pricing');

Route::post('/checkout/{plan:slug}', [CheckoutController::class, 'subscribe'])
    ->middleware('web')
    ->name('checkout.subscribe');

Route::get('/billing/success', fn () => view('billing.success'))->name('billing.success');
Route::get('/billing/cancel', fn () => view('billing.cancel'))->name('billing.cancel');
Route::get('/billing', [BillingController::class, 'portal'])->middleware('auth')->name('billing.portal');

Route::get('/dev/login', function () {
    abort_unless(app()->environment('local'), 404);

    $user = User::query()->first();

    if (! $user) {
        abort(500, 'No users exist. Run the database seeder first.');
    }

    Auth::login($user);

    return redirect()->route('pricing');
})->name('dev.login');
