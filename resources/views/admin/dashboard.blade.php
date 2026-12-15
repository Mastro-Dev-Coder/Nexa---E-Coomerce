@extends('layouts.admin')

@section('title', 'Dashboard admin')
@section('heading', 'Dashboard')

@section('content')
    @php
        $cards = [
            ['label' => 'Prodotti', 'value' => $stats['products'], 'icon' => 'package', 'hint' => $stats['categories'].' categorie'],
            ['label' => 'Ordini', 'value' => $stats['orders'], 'icon' => 'truck', 'hint' => $stats['pending'].' da gestire'],
            ['label' => 'Fatturato', 'value' => \App\Support\Money::format($stats['revenue']), 'icon' => 'credit-card', 'hint' => 'Ordini non annullati'],
            ['label' => 'Scorte basse', 'value' => $stats['low_stock'], 'icon' => 'alert-triangle', 'hint' => 'Soglia '.$threshold.' pezzi'],
        ];
    @endphp

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ($cards as $card)
            <div class="card p-5">
                <div class="flex items-start justify-between">
                    <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">{{ $card['label'] }}</p>
                    <span class="grid h-9 w-9 place-items-center rounded-full bg-accent/20 text-ink"><x-icon :name="$card['icon']" class="h-4 w-4" /></span>
                </div>
                <p class="mt-3 text-2xl font-extrabold tracking-tight">{{ $card['value'] }}</p>
                <p class="mt-1 text-xs text-gray-500">{{ $card['hint'] }}</p>
            </div>
        @endforeach
    </div>

    <div class="mt-6 grid items-start gap-4 xl:grid-cols-[minmax(0,1fr)_360px]">
        <section class="card overflow-hidden">
            <div class="flex items-center justify-between border-b border-gray-100 px-5 py-4">
                <h2 class="text-sm font-bold">Ultimi ordini</h2>
                <a href="{{ route('admin.orders.index') }}" class="link text-xs font-semibold">Tutti gli ordini →</a>
            </div>

            @if ($recentOrders->isEmpty())
                <p class="px-5 py-8 text-center text-sm text-gray-500">Nessun ordine ricevuto.</p>
            @else
                <div class="divide-y divide-gray-100">
                    @foreach ($recentOrders as $order)
                        <a href="{{ route('admin.orders.show', $order) }}" class="flex items-center gap-3 px-5 py-3 transition hover:bg-gray-50">
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-semibold">{{ $order->number }}</p>
                                <p class="truncate text-xs text-gray-500">{{ $order->full_name }} · {{ $order->created_at->format('d/m/Y H:i') }}</p>
                            </div>
                            <span class="hidden text-xs text-gray-500 sm:block">{{ $order->items_count }} art.</span>
                            <span class="text-sm font-bold">{{ \App\Support\Money::format($order->total) }}</span>
                            @include('admin.orders.partials.status-badge', ['status' => $order->status])
                        </a>
                    @endforeach
                </div>
            @endif
        </section>

        <div class="space-y-4">
            <section class="card overflow-hidden">
                <div class="flex items-center justify-between border-b border-gray-100 px-5 py-4">
                    <h2 class="text-sm font-bold">Scorte da riordinare</h2>
                    <a href="{{ route('admin.restock.index') }}" class="link text-xs font-semibold">Vedi elenco →</a>
                </div>
                @if ($lowStock->isEmpty())
                    <p class="px-5 py-6 text-center text-sm text-gray-500">Tutte le scorte sono sopra la soglia di {{ $threshold }} pezzi.</p>
                @else
                    <div class="divide-y divide-gray-100">
                        @foreach ($lowStock as $product)
                            <a href="{{ route('admin.products.edit', $product) }}" class="flex items-center gap-3 px-5 py-3 transition hover:bg-gray-50">
                                <img src="{{ $product->imageUrl() }}" alt="" class="h-10 w-10 rounded-lg bg-gray-50 object-cover">
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-sm font-medium">{{ $product->name }}</p>
                                    <p class="text-xs text-gray-500">{{ $product->category->name }}</p>
                                </div>
                                <span class="rounded-full px-2 py-0.5 text-xs font-bold {{ $product->stock === 0 ? 'bg-red-50 text-sale' : 'bg-amber-50 text-amber-700' }}">
                                    {{ $product->stock }} pz.
                                </span>
                            </a>
                        @endforeach
                    </div>
                @endif
            </section>

            <section class="card overflow-hidden">
                <div class="border-b border-gray-100 px-5 py-4">
                    <h2 class="text-sm font-bold">Prodotti più recensiti</h2>
                </div>
                <div class="divide-y divide-gray-100">
                    @foreach ($topProducts as $product)
                        <a href="{{ route('admin.products.edit', $product) }}" class="flex items-center gap-3 px-5 py-3 transition hover:bg-gray-50">
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-medium">{{ $product->name }}</p>
                                <p class="text-xs text-gray-500">{{ $product->reviews_count }} recensioni</p>
                            </div>
                            <x-stars :rating="$product->rating" size="h-3 w-3" />
                        </a>
                    @endforeach
                </div>
            </section>
        </div>
    </div>
@endsection
