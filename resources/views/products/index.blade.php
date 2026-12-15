@extends('layouts.app')

@section('title', ($activeCategory->name ?? 'Tutti i prodotti').' — Nexa')

@section('content')
    <div class="container-page py-6">
        <nav class="flex flex-wrap items-center gap-1.5 text-xs text-gray-500" aria-label="Percorso">
            <a href="{{ route('home') }}" class="link">Home</a>
            <x-icon name="chevron-right" class="h-3 w-3" />
            <a href="{{ route('products.index') }}" class="link">Prodotti</a>
            @if ($activeCategory)
                <x-icon name="chevron-right" class="h-3 w-3" />
                <span class="font-medium text-gray-700">{{ $activeCategory->name }}</span>
            @endif
        </nav>

        <div class="mt-4 flex flex-wrap items-end justify-between gap-4">
            <div>
                <h1 class="text-2xl font-extrabold tracking-tight sm:text-3xl">
                    @if (filled($filters['q'] ?? null))
                        Risultati per «{{ $filters['q'] }}»
                    @elseif ($activeCategory)
                        {{ $activeCategory->name }}
                    @else
                        Tutti i prodotti
                    @endif
                </h1>
                <p class="mt-1 text-sm text-gray-500">
                    {{ $products->total() }} {{ $products->total() === 1 ? 'prodotto trovato' : 'prodotti trovati' }}
                    @if (filled($filters['q'] ?? null) || $activeCategory)
                        · <a href="{{ route('products.index') }}" class="link">Rimuovi filtri</a>
                    @endif
                </p>
            </div>

            <details class="relative">
                <summary class="flex cursor-pointer list-none items-center gap-2 rounded-xl border border-gray-300 bg-white px-4 py-2 text-sm font-medium shadow-sm [&::-webkit-details-marker]:hidden">
                    <x-icon name="sort" class="h-4 w-4 text-gray-500" />
                    Ordina: {{ [
                        'featured' => 'Consigliati',
                        'price_asc' => 'Prezzo crescente',
                        'price_desc' => 'Prezzo decrescente',
                        'rating' => 'Più apprezzati',
                        'newest' => 'Novità',
                        'discount' => 'Sconto maggiore',
                    ][$filters['sort'] ?? 'featured'] }}
                    <x-icon name="chevron-down" class="h-3.5 w-3.5" />
                </summary>
                <div class="absolute right-0 top-full z-40 mt-2 w-56 rounded-xl border border-gray-200 bg-white p-1.5 text-sm shadow-xl">
                    @foreach ([
                        'featured' => 'Consigliati',
                        'price_asc' => 'Prezzo crescente',
                        'price_desc' => 'Prezzo decrescente',
                        'rating' => 'Più apprezzati',
                        'newest' => 'Novità',
                        'discount' => 'Sconto maggiore',
                    ] as $value => $label)
                        <a href="{{ route('products.index', array_merge(request()->query(), ['sort' => $value])) }}"
                           class="flex items-center justify-between rounded-lg px-3 py-2 hover:bg-gray-100 {{ ($filters['sort'] ?? 'featured') === $value ? 'font-semibold' : '' }}">
                            {{ $label }}
                            @if (($filters['sort'] ?? 'featured') === $value)
                                <x-icon name="check" class="h-4 w-4" />
                            @endif
                        </a>
                    @endforeach
                </div>
            </details>
        </div>

        <div class="mt-6 grid gap-6 lg:grid-cols-[260px_1fr]">
            <aside class="lg:sticky lg:top-36 lg:self-start">
                <form action="{{ route('products.index') }}" method="GET" class="card divide-y divide-gray-100">
                    @if (filled($filters['q'] ?? null))
                        <input type="hidden" name="q" value="{{ $filters['q'] }}">
                    @endif
                    @if (filled($filters['sort'] ?? null))
                        <input type="hidden" name="sort" value="{{ $filters['sort'] }}">
                    @endif

                    <div class="p-5">
                        <h2 class="text-sm font-bold uppercase tracking-wide text-gray-500">Categorie</h2>
                        <div class="mt-3 space-y-1.5 text-sm">
                            <label class="flex cursor-pointer items-center gap-2.5 rounded-lg px-2 py-1.5 hover:bg-gray-50">
                                <input type="radio" name="category" value="" @checked(blank($filters['category'] ?? null))
                                       class="h-4 w-4 border-gray-300 text-ink focus:ring-ink" data-auto-submit>
                                Tutte le categorie
                            </label>
                            @foreach ($categories as $category)
                                <label class="flex cursor-pointer items-center gap-2.5 rounded-lg px-2 py-1.5 hover:bg-gray-50">
                                    <input type="radio" name="category" value="{{ $category->slug }}" @checked(($filters['category'] ?? null) === $category->slug)
                                           class="h-4 w-4 border-gray-300 text-ink focus:ring-ink" data-auto-submit>
                                    <span class="flex-1">{{ $category->name }}</span>
                                    <span class="text-xs text-gray-400">{{ $category->products_count }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <div class="p-5">
                        <h2 class="text-sm font-bold uppercase tracking-wide text-gray-500">Prezzo</h2>
                        <div class="mt-3 flex items-center gap-2">
                            <input type="number" name="min" min="0" step="1" placeholder="Min" value="{{ $filters['min'] ?? '' }}"
                                   class="field py-2 text-sm" aria-label="Prezzo minimo">
                            <span class="text-gray-400">–</span>
                            <input type="number" name="max" min="0" step="1" placeholder="Max" value="{{ $filters['max'] ?? '' }}"
                                   class="field py-2 text-sm" aria-label="Prezzo massimo">
                        </div>
                    </div>

                    <div class="p-5">
                        <h2 class="text-sm font-bold uppercase tracking-wide text-gray-500">Valutazione</h2>
                        <div class="mt-3 space-y-1.5 text-sm">
                            @foreach ([4 => '4 stelle e più', 3 => '3 stelle e più'] as $value => $label)
                                <label class="flex cursor-pointer items-center gap-2.5 rounded-lg px-2 py-1.5 hover:bg-gray-50">
                                    <input type="radio" name="rating" value="{{ $value }}" @checked((int) ($filters['rating'] ?? 0) === $value)
                                           class="h-4 w-4 border-gray-300 text-ink focus:ring-ink" data-auto-submit>
                                    <span class="flex-1">{{ $label }}</span>
                                    <x-stars :rating="$value" size="h-3 w-3" />
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <div class="p-5">
                        <h2 class="text-sm font-bold uppercase tracking-wide text-gray-500">Disponibilità</h2>
                        <label class="mt-3 flex cursor-pointer items-center gap-2.5 rounded-lg px-2 py-1.5 text-sm hover:bg-gray-50">
                            <input type="checkbox" name="in_stock" value="1" @checked(! empty($filters['in_stock']))
                                   class="h-4 w-4 rounded border-gray-300 text-ink focus:ring-ink" data-auto-submit>
                            Solo prodotti disponibili
                        </label>
                    </div>

                    <div class="flex gap-2 p-4">
                        <button type="submit" class="btn-dark flex-1 py-2 text-xs">Applica filtri</button>
                        <a href="{{ route('products.index') }}" class="btn-outline py-2 text-xs">Azzera</a>
                    </div>
                </form>
            </aside>

            <div>
                @if ($products->isEmpty())
                    <div class="card flex flex-col items-center gap-3 p-12 text-center">
                        <span class="grid h-14 w-14 place-items-center rounded-full bg-gray-100 text-gray-400"><x-icon name="search" class="h-6 w-6" /></span>
                        <h2 class="text-lg font-bold">Nessun prodotto trovato</h2>
                        <p class="max-w-sm text-sm text-gray-500">Prova con parole diverse o rimuovi alcuni filtri per vedere più risultati.</p>
                        <a href="{{ route('products.index') }}" class="btn-dark mt-2 py-2 text-sm">Vedi tutti i prodotti</a>
                    </div>
                @else
                    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
                        @foreach ($products as $product)
                            <x-product-card :product="$product" />
                        @endforeach
                    </div>

                    {{ $products->links('partials.pagination') }}
                @endif
            </div>
        </div>
    </div>
@endsection
