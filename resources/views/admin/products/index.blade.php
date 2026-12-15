@extends('layouts.admin')

@section('title', 'Prodotti')
@section('heading', 'Prodotti')

@section('content')
    <div class="flex flex-wrap items-end justify-between gap-3">
        <div>
            <p class="text-sm text-gray-500">{{ $products->total() }} prodotti nel catalogo</p>
        </div>
        <a href="{{ route('admin.products.create') }}" class="btn-dark py-2.5 text-sm">
            <x-icon name="plus" class="h-4 w-4" /> Nuovo prodotto
        </a>
    </div>

    <form action="{{ route('admin.products.index') }}" method="GET" class="card mt-4 flex flex-wrap items-end gap-3 p-4">
        <div class="min-w-[200px] flex-1">
            <label for="q" class="field-label text-xs">Cerca</label>
            <input id="q" type="search" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Nome o marca" class="field py-2 text-sm">
        </div>
        <div>
            <label for="category" class="field-label text-xs">Categoria</label>
            <select id="category" name="category" data-auto-submit class="field py-2 pr-8 text-sm">
                <option value="">Tutte</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->slug }}" @selected(($filters['category'] ?? null) === $category->slug)>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="stock" class="field-label text-xs">Scorte</label>
            <select id="stock" name="stock" data-auto-submit class="field py-2 pr-8 text-sm">
                <option value="">Tutte</option>
                <option value="low" @selected(($filters['stock'] ?? null) === 'low')>Sotto soglia</option>
                <option value="out" @selected(($filters['stock'] ?? null) === 'out')>Esaurite</option>
            </select>
        </div>
        <button type="submit" class="btn-buy py-2 text-sm">Filtra</button>
        @if (array_filter($filters))
            <a href="{{ route('admin.products.index') }}" class="btn-outline py-2 text-sm">Azzera</a>
        @endif
    </form>

    <div class="card mt-4 overflow-hidden">
        @if ($products->isEmpty())
            <div class="p-10 text-center">
                <p class="text-sm text-gray-500">Nessun prodotto trovato con questi filtri.</p>
                <a href="{{ route('admin.products.create') }}" class="btn-dark mt-4 py-2 text-sm">Crea il primo prodotto</a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-[860px] text-left text-sm">
                    <thead class="border-b border-gray-100 bg-gray-50 text-[11px] uppercase tracking-wide text-gray-500">
                        <tr>
                            <th class="px-4 py-3 font-semibold">Prodotto</th>
                            <th class="px-4 py-3 font-semibold">Categoria</th>
                            <th class="px-4 py-3 font-semibold">Prezzo</th>
                            <th class="px-4 py-3 font-semibold">Sconto</th>
                            <th class="px-4 py-3 font-semibold">Scorte</th>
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
                                            <div class="mt-1 flex gap-1">
                                                @if ($product->is_featured)
                                                    <span class="rounded bg-ink px-1.5 py-0.5 text-[10px] font-semibold uppercase text-accent">In evidenza</span>
                                                @endif
                                                @if ($product->is_deal)
                                                    <span class="rounded bg-sale/10 px-1.5 py-0.5 text-[10px] font-semibold uppercase text-sale">Offerta</span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-gray-600">{{ $product->category->name }}</td>
                                <td class="px-4 py-3">
                                    <p class="font-semibold">{{ \App\Support\Money::format($product->price) }}</p>
                                    @if ($product->compare_price)
                                        <p class="text-xs text-gray-400 line-through">{{ \App\Support\Money::format($product->compare_price) }}</p>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    @if ($product->hasDiscount())
                                        <span class="rounded-full bg-sale/10 px-2 py-0.5 text-xs font-bold text-sale">-{{ $product->discountPercent() }}%</span>
                                    @else
                                        <span class="text-xs text-gray-400">—</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $product->stock === 0 ? 'bg-red-50 text-sale' : ($product->isLowStock() ? 'bg-amber-50 text-amber-700' : 'bg-emerald-50 text-emerald-700') }}">
                                        {{ $product->stock }} pz.
                                    </span>
                                    @if ($product->isLowStock())
                                        <p class="mt-1 text-[11px] font-semibold text-amber-700">Da riordinare · soglia {{ $product->effectiveThreshold() }}</p>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('products.show', $product) }}" target="_blank" class="rounded-lg px-2 py-1 text-xs font-medium text-gray-500 hover:bg-gray-100 hover:text-ink">Vedi</a>
                                        <a href="{{ route('admin.products.edit', $product) }}" class="rounded-lg border border-gray-200 px-2.5 py-1 text-xs font-semibold hover:border-gray-400">Modifica</a>
                                        <form action="{{ route('admin.products.destroy', $product) }}" method="POST" onsubmit="return confirm('Eliminare «{{ addslashes($product->name) }}»?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="rounded-lg px-2 py-1 text-xs font-medium text-gray-500 hover:bg-red-50 hover:text-sale" aria-label="Elimina {{ $product->name }}">
                                                <x-icon name="trash" class="h-4 w-4" />
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    {{ $products->links('partials.pagination') }}
@endsection
