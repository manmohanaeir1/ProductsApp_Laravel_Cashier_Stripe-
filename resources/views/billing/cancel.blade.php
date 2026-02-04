@extends('layouts.app')

@section('title', 'Checkout canceled')

@section('content')
    <div class="rounded-3xl border border-zinc-200 bg-white p-8">
        <div class="inline-flex items-center gap-2 rounded-full bg-amber-50 px-3 py-1 text-xs font-medium text-amber-800">
            <span class="inline-block h-2 w-2 rounded-full bg-amber-500"></span>
            Canceled
        </div>

        <h1 class="mt-4 text-2xl font-semibold tracking-tight">Checkout canceled</h1>
        <p class="mt-2 text-zinc-600">No worries — you can pick a plan and try again anytime.</p>

        <div class="mt-6">
            <a href="{{ route('pricing') }}" class="rounded-xl bg-zinc-900 px-4 py-2 text-sm font-medium text-white hover:bg-zinc-800">
                Back to pricing
            </a>
        </div>
    </div>
@endsection

