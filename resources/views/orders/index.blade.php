@extends('layouts.app')

@section('title', 'I miei ordini — Nexa')

@section('content')
    <div class="container-page py-8">
        <div class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <h1 class="text-2xl font-extrabold tracking-tight sm:text-3xl">I miei ordini</h1>
                <p class="mt-1 text-sm text-gray-500">Storico degli acquisti di {{ auth()->user()->name }}.</p>
            </div>
            <a href="{{ route('products.index') }}" class="btn-dark py-2.5 text-sm">Continua lo shopping</a>
        </div>

        @if ($orders->isEmpty())
            <div class="card mt-6 flex flex-col items-center gap-3 p-12 text-center">
                <span class="grid h-14 w-14 place-items-center rounded-full bg-gray-100 text-gray-400"><x-icon name="package" class="h-6 w-6" /></span>
                <h2 class="text-lg font-bold">Non hai ancora ordini</h2>
                <p class="max-w-sm text-sm text-gray-500">Quando farai un acquisto, lo troverai qui con tutti i dettagli.</p>
                <a href="{{ route('products.index') }}" class="btn-buy mt-2 px-6 py-2.5 text-sm">Scopri i prodotti</a>
            </div>
        @else
            <div class="mt-6 space-y-3">
                @foreach ($orders as $order)
                    <article class="card p-5">
                        <div class="flex flex-wrap items-center justify-between gap-4">
                            <div class="flex flex-wrap items-center gap-x-8 gap-y-2 text-sm">
                                <div>
                                    <p class="text-[11px] uppercase tracking-wide text-gray-400">Ordine</p>
                                    <p class="font-semibold">{{ $order->number }}</p>
                                </div>
                                <div>
                                    <p class="text-[11px] uppercase tracking-wide text-gray-400">Data</p>
                                    <p class="font-medium">{{ $order->created_at->format('d/m/Y') }}</p>
                                </div>
                                <div>
                                    <p class="text-[11px] uppercase tracking-wide text-gray-400">Totale</p>
                                    <p class="font-semibold">{{ \App\Support\Money::format($order->total) }}</p>
                                </div>
                                <div>
                                    <p class="text-[11px] uppercase tracking-wide text-gray-400">Articoli</p>
                                    <p class="font-medium">{{ $order->items_count }}</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">{{ $order->status }}</span>
                                <a href="{{ route('orders.show', $order) }}" class="btn-outline py-2 text-xs">Dettagli</a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            {{ $orders->links('partials.pagination') }}
        @endif
    </div>
@endsection
