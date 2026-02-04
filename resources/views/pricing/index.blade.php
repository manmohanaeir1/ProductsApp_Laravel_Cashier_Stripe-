@php
    /** @var \Illuminate\Support\Collection<int, \App\Models\Plan> $plans */
@endphp

@extends('layouts.app')

@section('title', 'Pricing')

@section('content')
    <div class="relative overflow-hidden rounded-3xl border border-zinc-200 bg-gradient-to-b from-zinc-50 to-white p-8">
        <div class="absolute -right-24 -top-24 h-64 w-64 rounded-full bg-zinc-900/5 blur-2xl"></div>
        <div class="absolute -bottom-24 -left-24 h-64 w-64 rounded-full bg-zinc-900/5 blur-2xl"></div>

        <div class="relative">
            <div class="inline-flex items-center gap-2 rounded-full border border-zinc-200 bg-white px-3 py-1 text-xs text-zinc-700">
                <span class="inline-block h-2 w-2 rounded-full bg-emerald-500"></span>
                Simple, transparent pricing
            </div>

            <h1 class="mt-4 text-3xl font-semibold tracking-tight sm:text-4xl">Pricing</h1>
            <p class="mt-2 max-w-2xl text-zinc-600">
                Choose a plan that fits your needs. You can upgrade or downgrade anytime.
            </p>
        </div>
    </div>

    @if ($errors->any())
        <div class="mt-6 rounded-2xl border border-red-200 bg-red-50 p-4 text-sm text-red-800">
            <div class="font-medium">Something went wrong</div>
            <ul class="mt-2 list-disc space-y-1 pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @guest
        <div class="mt-6 rounded-2xl border border-zinc-200 bg-white p-4 text-sm text-zinc-700">
            <div class="font-medium text-zinc-900">Login required</div>
            <div class="mt-1">
                Checkout requires a logged-in user.
                @if (app()->environment('local'))
                    Use <a class="underline" href="{{ route('dev.login') }}">dev login</a> for local testing.
                @endif
            </div>
        </div>
    @endguest

    <div class="mt-10 grid gap-6 md:grid-cols-3">
        @forelse ($plans as $plan)
            <div class="relative rounded-2xl border {{ $plan->is_featured ? 'border-zinc-900 shadow-lg shadow-zinc-900/10' : 'border-zinc-200 shadow-sm' }} bg-white p-6">
                @if ($plan->is_featured)
                    <div class="absolute -top-3 left-6 rounded-full bg-zinc-900 px-3 py-1 text-xs font-medium text-white">
                        Most popular
                    </div>
                @endif

                <div class="flex items-start justify-between gap-4">
                    <div>
                        <h2 class="text-lg font-semibold tracking-tight">{{ $plan->name }}</h2>
                        @if ($plan->description)
                            <p class="mt-1 text-sm text-zinc-600">{{ $plan->description }}</p>
                        @endif
                    </div>
                </div>

                <div class="mt-6 flex items-end gap-2">
                    <div class="text-4xl font-semibold tracking-tight">${{ number_format($plan->price_cents / 100, 0) }}</div>
                    <div class="pb-1 text-sm text-zinc-600">
                        /{{ $plan->interval_count > 1 ? $plan->interval_count.' '.$plan->interval.'s' : $plan->interval }}
                    </div>
                </div>

                @if ($plan->stripe_price_id)
                    <form method="POST" action="{{ route('checkout.subscribe', $plan) }}" class="mt-6">
                        @csrf
                        <button
                            type="submit"
                            class="inline-flex w-full items-center justify-center rounded-xl {{ $plan->is_featured ? 'bg-zinc-900 text-white hover:bg-zinc-800' : 'bg-zinc-100 text-zinc-900 hover:bg-zinc-200' }} px-4 py-2.5 text-sm font-medium"
                        >
                            Get started
                        </button>
                    </form>
                @else
                    <button
                        type="button"
                        disabled
                        class="mt-6 inline-flex w-full cursor-not-allowed items-center justify-center rounded-xl bg-zinc-100 px-4 py-2.5 text-sm font-medium text-zinc-500"
                    >
                        Coming soon
                    </button>
                @endif

                @if (is_array($plan->features) && count($plan->features))
                    <ul class="mt-6 space-y-2 text-sm text-zinc-700">
                        @foreach ($plan->features as $feature)
                            <li class="flex items-start gap-2">
                                <svg class="mt-0.5 h-4 w-4 flex-none text-emerald-600" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                    <path fill-rule="evenodd" d="M16.704 5.29a1 1 0 010 1.42l-7.4 7.4a1 1 0 01-1.42 0l-3.2-3.2a1 1 0 011.42-1.42l2.49 2.49 6.69-6.69a1 1 0 011.42 0z" clip-rule="evenodd" />
                                </svg>
                                <span>{{ $feature }}</span>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        @empty
            <div class="rounded-2xl border border-zinc-200 bg-white p-6 text-zinc-700 md:col-span-3">
                No plans found. Run the seeder to create sample plans.
            </div>
        @endforelse
    </div>

    <div class="mt-10 rounded-2xl border border-zinc-200 bg-zinc-50 p-6 text-sm text-zinc-700">
        <div class="font-medium text-zinc-900">Seeder</div>
        <div class="mt-1">Create sample plans:</div>
        <pre class="mt-3 overflow-x-auto rounded-xl bg-white p-4 text-xs text-zinc-800 border border-zinc-200">php artisan migrate --seed</pre>
    </div>
@endsection
