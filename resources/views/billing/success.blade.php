@extends('layouts.app')

@section('title', 'Payment successful')

@section('content')
    <div class="rounded-3xl border border-zinc-200 bg-white p-8">
        <div class="inline-flex items-center gap-2 rounded-full bg-emerald-50 px-3 py-1 text-xs font-medium text-emerald-800">
            <span class="inline-block h-2 w-2 rounded-full bg-emerald-500"></span>
            Success
        </div>

        <h1 class="mt-4 text-2xl font-semibold tracking-tight">Payment successful</h1>
        <p class="mt-2 text-zinc-600">Your subscription is now active.</p>

        @if (request('session_id'))
            <div class="mt-6 rounded-2xl border border-zinc-200 bg-zinc-50 p-4 text-sm text-zinc-700">
                <div class="font-medium text-zinc-900">Checkout session</div>
                <div class="mt-1 font-mono text-xs">{{ request('session_id') }}</div>
            </div>
        @endif

        <div class="mt-6 flex flex-wrap gap-3">
            <a href="{{ route('pricing') }}" class="rounded-xl bg-zinc-900 px-4 py-2 text-sm font-medium text-white hover:bg-zinc-800">
                Back to pricing
            </a>

            @auth
                <a href="{{ route('billing.portal') }}" class="rounded-xl bg-zinc-100 px-4 py-2 text-sm font-medium text-zinc-900 hover:bg-zinc-200">
                    Manage billing
                </a>
            @endauth
        </div>
    </div>
@endsection

