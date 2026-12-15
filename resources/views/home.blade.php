@extends('layouts.app')

@section('title', 'Nexa — Offerte, tecnologia e molto altro')

@section('content')
    <section class="bg-gradient-to-b from-navy to-navy-soft">
        <div class="container-page grid items-center gap-10 py-12 lg:grid-cols-2 lg:py-16">
            <div class="max-w-xl text-white">
                <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1 text-xs font-semibold text-accent">
                    <x-icon name="sparkles" class="h-4 w-4" /> Nuova stagione, nuovi prezzi
                </span>
                <h1 class="mt-4 text-3xl font-extrabold leading-tight tracking-tight sm:text-4xl lg:text-5xl">
                    Tutto ciò che ti serve,<br class="hidden sm:block"> consegnato in fretta.
                </h1>
                <p class="mt-4 text-base leading-relaxed text-gray-300 sm:text-lg">
                    Migliaia di prodotti selezionati, prezzi chiari e resi gratuiti entro 30 giorni.
                    Spedizione gratuita su tutti gli ordini sopra 49 €.
                </p>
                <div class="mt-7 flex flex-wrap items-center gap-3">
                    <a href="{{ route('products.index') }}" class="btn-buy px-6 py-3 text-sm">
                        Inizia a fare shopping
                        <x-icon name="arrow-right" class="h-4 w-4" />
                    </a>
                    <a href="{{ route('products.index', ['sort' => 'discount']) }}" class="btn px-6 py-3 text-sm text-white ring-1 ring-inset ring-white/30 hover:bg-white/10">
                        Scopri le offerte
                    </a>
                </div>
                <div class="mt-8 flex flex-wrap items-center gap-x-6 gap-y-3 text-sm text-gray-300">
                    <span class="flex items-center gap-2"><x-icon name="truck" class="h-4 w-4 text-accent" /> Consegna in 24/48h</span>
                    <span class="flex items-center gap-2"><x-icon name="refresh" class="h-4 w-4 text-accent" /> Reso facile</span>
                    <span class="flex items-center gap-2"><x-icon name="shield" class="h-4 w-4 text-accent" /> Pagamenti protetti</span>
                </div>
            </div>

            @if ($heroProduct)
                <div class="relative">
                    <div class="absolute -inset-6 rounded-[2.5rem] bg-accent/10 blur-2xl"></div>
                    <div class="relative overflow-hidden rounded-3xl bg-white p-5 shadow-2xl shadow-black/30 sm:p-6">
                        <div class="flex items-center justify-between">
                            <span class="rounded-full bg-sale px-3 py-1 text-xs font-bold text-white">Offerta del giorno</span>
                            <span class="text-xs font-medium text-gray-500">Fino a -{{ $heroProduct->discountPercent() }}%</span>
                        </div>
                        <div class="mt-4 flex items-center gap-5">
                            <div class="h-32 w-32 shrink-0 overflow-hidden rounded-2xl bg-gray-50 sm:h-40 sm:w-40">
                                <img src="{{ $heroProduct->imageUrl() }}" alt="{{ $heroProduct->name }}" class="h-full w-full object-cover">
                            </div>
                            <div class="min-w-0">
                                <p class="text-[11px] font-semibold uppercase tracking-wider text-gray-400">{{ $heroProduct->brand }}</p>
                                <h2 class="mt-1 line-clamp-2 text-lg font-bold leading-snug text-ink">{{ $heroProduct->name }}</h2>
                                <x-stars class="mt-2" :rating="$heroProduct->rating" :count="$heroProduct->reviews_count" />
                                <div class="mt-3 flex items-baseline gap-2">
                                    <span class="text-2xl font-extrabold text-ink">{{ \App\Support\Money::format($heroProduct->price) }}</span>
                                    <span class="text-sm text-gray-400 line-through">{{ \App\Support\Money::format($heroProduct->compare_price) }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="mt-5 flex items-center gap-3">
                            <a href="{{ route('products.show', $heroProduct) }}" class="btn-buy flex-1 py-2.5 text-sm">Vedi l'offerta</a>
                            <form action="{{ route('cart.add') }}" method="POST" class="flex-1">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $heroProduct->id }}">
                                <button type="submit" class="btn-outline w-full py-2.5 text-sm">Aggiungi</button>
                            </form>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </section>

    <section class="container-page -mt-6 relative z-10">
        <div class="grid gap-3 rounded-2xl border border-gray-200 bg-white p-4 shadow-sm sm:grid-cols-2 lg:grid-cols-4">
            @foreach ([
                ['truck', 'Spedizione gratuita', 'Per ordini sopra 49 €'],
                ['refresh', 'Resi entro 30 giorni', 'Semplici e gratuiti'],
                ['shield', 'Acquisti protetti', 'Dati e pagamenti sicuri'],
                ['headset', 'Assistenza 7 su 7', 'Sempre pronta a rispondere'],
            ] as [$icon, $title, $text])
                <div class="flex items-center gap-3 rounded-xl px-2 py-2">
                    <span class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-accent/15 text-ink">
                        <x-icon :name="$icon" class="h-5 w-5" />
                    </span>
                    <div>
                        <p class="text-sm font-semibold">{{ $title }}</p>
                        <p class="text-xs text-gray-500">{{ $text }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <section class="container-page mt-12">
        <div class="flex items-end justify-between gap-4">
            <div>
                <h2 class="section-title">Categorie in evidenza</h2>
                <p class="mt-1 text-sm text-gray-500">Trova in fretta quello che stai cercando.</p>
            </div>
            <a href="{{ route('products.index') }}" class="link hidden text-sm font-semibold sm:block">Tutti i prodotti →</a>
        </div>
        <div class="mt-5 grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-6">
            @foreach ($categories as $category)
                <a href="{{ route('products.index', ['category' => $category->slug]) }}"
                   class="group flex flex-col items-center gap-3 rounded-2xl border border-gray-200 bg-white p-5 text-center transition hover:-translate-y-0.5 hover:border-transparent hover:shadow-lg">
                    <span class="grid h-12 w-12 place-items-center rounded-full bg-gray-100 text-ink transition group-hover:bg-accent">
                        <x-icon :name="$category->icon" class="h-6 w-6" />
                    </span>
                    <span class="text-sm font-semibold">{{ $category->name }}</span>
                    <span class="text-[11px] text-gray-500">{{ $category->products_count }} prodotti</span>
                </a>
            @endforeach
        </div>
    </section>

    <section class="container-page mt-12">
        <div class="flex items-end justify-between gap-4">
            <div>
                <h2 class="section-title flex items-center gap-2">
                    Offerte del giorno
                    <span class="rounded-full bg-sale/10 px-2 py-0.5 text-xs font-semibold text-sale">-{{ $deals->max(fn ($p) => $p->discountPercent()) ?: 0 }}% max</span>
                </h2>
                <p class="mt-1 text-sm text-gray-500">Prezzi validi fino a mezzanotte.</p>
            </div>
            <a href="{{ route('products.index', ['sort' => 'discount']) }}" class="link hidden text-sm font-semibold sm:block">Tutte le offerte →</a>
        </div>
        <div class="mt-5 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($deals as $product)
                <x-product-card :product="$product" />
            @endforeach
        </div>
    </section>

    <section class="container-page mt-14">
        <div class="rounded-3xl bg-navy p-6 text-white sm:p-10">
            <div class="flex flex-col items-start justify-between gap-6 sm:flex-row sm:items-center">
                <div class="max-w-xl">
                    <h2 class="text-2xl font-extrabold tracking-tight sm:text-3xl">Scelti per te, ogni settimana.</h2>
                    <p class="mt-2 text-sm leading-relaxed text-gray-300">
                        Prodotti valutati 4 stelle e più dai nostri clienti, con spedizione gratuita e reso senza pensieri.
                    </p>
                </div>
                <a href="{{ route('products.index', ['rating' => 4]) }}" class="btn-buy px-6 py-3 text-sm">Vedi i più venduti</a>
            </div>
            <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($featured->take(4) as $product)
                    <x-product-card :product="$product" />
                @endforeach
            </div>
        </div>
    </section>

    <section class="container-page mt-12">
        <div class="flex items-end justify-between gap-4">
            <div>
                <h2 class="section-title">Scelti per te</h2>
                <p class="mt-1 text-sm text-gray-500">Una selezione dei prodotti più apprezzati.</p>
            </div>
            <a href="{{ route('products.index', ['sort' => 'rating']) }}" class="link hidden text-sm font-semibold sm:block">Vedi altro →</a>
        </div>
        <div class="mt-5 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($featured->take(8) as $product)
                <x-product-card :product="$product" />
            @endforeach
        </div>
    </section>

    <section class="container-page mt-12 grid gap-4 lg:grid-cols-3">
        <div class="rounded-2xl border border-gray-200 bg-white p-6 lg:col-span-2">
            <h3 class="text-lg font-bold">Novità della settimana</h3>
            <p class="mt-1 text-sm text-gray-500">Appena arrivati nel nostro catalogo.</p>
            <div class="mt-4 divide-y divide-gray-100">
                @foreach ($newArrivals as $product)
                    <a href="{{ route('products.show', $product) }}" class="flex items-center gap-4 py-3 transition hover:bg-gray-50">
                        <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}" class="h-16 w-16 rounded-xl bg-gray-50 object-cover">
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-semibold">{{ $product->name }}</p>
                            <p class="text-xs text-gray-500">{{ $product->category->name }} · {{ $product->brand }}</p>
                        </div>
                        <span class="text-sm font-bold">{{ \App\Support\Money::format($product->price) }}</span>
                    </a>
                @endforeach
            </div>
        </div>
        <div class="flex flex-col justify-between gap-4 rounded-2xl bg-accent/15 p-6 ring-1 ring-inset ring-accent/40">
            <div>
                <h3 class="text-lg font-bold">Resi senza pensieri</h3>
                <p class="mt-2 text-sm leading-relaxed text-gray-700">
                    Hai cambiato idea? Hai 30 giorni per restituire il prodotto, senza costi aggiuntivi.
                    Ritiriamo noi il pacco direttamente a casa tua.
                </p>
            </div>
            <div class="space-y-2 text-sm text-gray-700">
                <p class="flex items-center gap-2"><x-icon name="check" class="h-4 w-4" /> Etichetta di reso prepagata</p>
                <p class="flex items-center gap-2"><x-icon name="check" class="h-4 w-4" /> Rimborso in 5 giorni lavorativi</p>
                <p class="flex items-center gap-2"><x-icon name="check" class="h-4 w-4" /> Assistenza in italiano</p>
            </div>
            <a href="{{ route('products.index') }}" class="btn-dark w-full py-2.5 text-sm">Continua lo shopping</a>
        </div>
    </section>
@endsection
