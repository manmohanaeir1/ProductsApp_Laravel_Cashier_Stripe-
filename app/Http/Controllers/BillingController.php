<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Redirector;

class BillingController extends Controller
{
    public function portal(Request $request): RedirectResponse|Redirector
    {
        return $request->user()->redirectToBillingPortal(route('pricing'));
    }
}

