@extends('layouts.admin')

@section('title', 'Prodotti da riordinare')
@section('heading', 'Prodotti da riordinare')

@section('content')
    <div class="flex flex-wrap items-end justify-between gap-3">
        <div>
            <p class="text-sm text-gray-500">Prodotti con scorte pari o sotto la soglia di avviso.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('admin.settings.index') }}" class="btn-outline py-2.5 text-sm">
                <x-icon name="settings" class="h-4 w-4" /> Modifica soglia
            </a>
            <a href="{{ route('admin.products.index', ['stock' => 'low']) }}" class="btn-outline py-2.5 text-sm">Apri nei prodotti</a>
        </div>
    </div>

    @php
        $cards = [
            ['label' => 'Da riordinare', 'value' => $products->count(), 'hint' => 'Soglia ' . $threshold . ' pezzi'],
            ['label' => 'Esauriti', 'value' => $outOfStock, 'hint' => 'Scorte a zero'],
            ['label' => 'Pezzi consigliati', 'value' => $suggestedPieces, 'hint' => 'Fino a ' . $target . ' pezzi'],
        ];
    @endphp

    <div class="mt-4 grid gap-4 sm:grid-cols-3">
        @foreach ($cards as $card)
            <div class="card p-5">
                <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">{{ $card['label'] }}</p>
                <p class="mt-2 text-2xl font-extrabold tracking-tight">{{ $card['value'] }}</p>
                <p class="mt-1 text-xs text-gray-500">{{ $card['hint'] }}</p>
            </div>
        @endforeach
    </div>

    <div class="card mt-4 overflow-hidden">
        @if ($products->isEmpty())
            <div class="p-10 text-center">
                <p class="text-sm font-semibold">Nessun prodotto da riordinare.</p>
                <p class="mt-1 text-sm text-gray-500">Tutte le scorte sono sopra la soglia di {{ $threshold }} pezzi.</p>
            </div>
        @else
            <form action="{{ route('admin.restock.store') }}" method="POST">
                @csrf
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[820px] text-left text-sm">
                        <thead class="border-b border-gray-100 bg-gray-50 text-[11px] uppercase tracking-wide text-gray-500">
                            <tr>
                                <th class="px-4 py-3 font-semibold">Prodotto</th>
                                <th class="px-4 py-3 font-semibold">Categoria</th>
                                <th class="px-4 py-3 font-semibold">Scorte</th>
                                <th class="px-4 py-3 font-semibold">Soglia</th>
                                <th class="px-4 py-3 font-semibold">Da aggiungere</th>
                                <th class="px-4 py-3 text-right font-semibold">Azioni</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach ($products as $product)
                                <tr class="transition hover:bg-gray-50/70">
                                    <td class="px-4 py-3">
                                        <div class="flex items-center gap-3">
                                            <img src="{{ $product->imageUrl() }}" alt="" class="h-11 w-11 rounded-lg bg-gray-50 object-cover">
                                            <div class="min-w-0">
                                                <p class="truncate font-semibold">{{ $product->name }}</p>
                                                <p class="text-xs text-gray-500">{{ $product->brand }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 text-gray-600">{{ $product->category->name }}</td>
                                    <td class="px-4 py-3">
                                        <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $product->stock === 0 ? 'bg-red-50 text-sale' : 'bg-amber-50 text-amber-700' }}">
                                            {{ $product->stock }} pz.
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-gray-600">
                                        {{ $product->effectiveThreshold() }}
                                        @if ($product->low_stock_threshold !== null)
                                            <span class="text-xs text-gray-400">(proprio)</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3">
                                        <label class="sr-only" for="qty-{{ $product->id }}">Pezzi da aggiungere per {{ $product->name }}</label>
                                        <input id="qty-{{ $product->id }}" type="number" min="0" max="100000" name="quantities[{{ $product->id }}]"
                                               value="{{ $product->reorderQuantity() }}" class="field w-24 py-1.5 text-sm">
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="flex items-center justify-end">
                                            <a href="{{ route('admin.products.edit', $product) }}" class="rounded-lg border border-gray-200 px-2.5 py-1 text-xs font-semibold hover:border-gray-400">Modifica</a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="flex flex-wrap items-center justify-between gap-3 border-t border-gray-100 px-4 py-4">
                    <p class="text-xs text-gray-500">I pezzi scritti vengono aggiunti alle scorte attuali. Lascia 0 per non riordinare un prodotto.</p>
                    <button type="submit" class="btn-buy py-2.5 text-sm">Registra riordino</button>
                </div>
            </form>
        @endif
    </div>

    <p class="mt-3 text-xs text-gray-500">
        Le scorte calano a ogni ordine confermato e tornano in magazzino se annulli un ordine.
        @if ($customThresholds > 0)
            {{ $customThresholds }} {{ $customThresholds === 1 ? 'prodotto ha' : 'prodotti hanno' }} una soglia propria.
        @endif
    </p>
@endsection
