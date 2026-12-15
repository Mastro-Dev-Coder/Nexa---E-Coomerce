@extends('layouts.app')

@section('title', $product->name.' — Nexa')
@section('description', $product->short_description)

@section('content')
    <div class="container-page py-6">
        <nav class="flex flex-wrap items-center gap-1.5 text-xs text-gray-500" aria-label="Percorso">
            <a href="{{ route('home') }}" class="link">Home</a>
            <x-icon name="chevron-right" class="h-3 w-3" />
            <a href="{{ route('products.index') }}" class="link">Prodotti</a>
            <x-icon name="chevron-right" class="h-3 w-3" />
            <a href="{{ route('products.index', ['category' => $product->category->slug]) }}" class="link">{{ $product->category->name }}</a>
            <x-icon name="chevron-right" class="h-3 w-3" />
            <span class="font-medium text-gray-700">{{ Str::limit($product->name, 40) }}</span>
        </nav>

        <div class="mt-5 grid gap-6 lg:grid-cols-[minmax(0,1fr)_400px]">
            <div class="space-y-6">
                <div class="card overflow-hidden p-4 sm:p-6">
                    <div class="relative overflow-hidden rounded-2xl bg-gray-50">
                        @if ($product->hasDiscount())
                            <span class="absolute left-4 top-4 z-10 rounded-full bg-sale px-3 py-1 text-xs font-bold text-white">-{{ $product->discountPercent() }}%</span>
                        @endif
                        <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}" class="aspect-square w-full object-cover">
                    </div>
                    <div class="mt-4 grid grid-cols-3 gap-3">
                        @foreach ($product->features as $feature)
                            <div class="flex items-start gap-2 rounded-xl bg-gray-50 p-3 text-xs text-gray-600">
                                <x-icon name="check" class="mt-0.5 h-3.5 w-3.5 shrink-0 text-emerald-600" />
                                <span>{{ Str::limit($feature, 42) }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="card p-5 sm:p-6">
                    <div class="grid gap-6 sm:grid-cols-[1fr_220px]">
                        <div>
                            <h2 class="text-lg font-bold">Descrizione</h2>
                            <p class="mt-2 text-sm leading-relaxed text-gray-600">{{ $product->description }}</p>

                            <h3 class="mt-6 text-sm font-bold uppercase tracking-wide text-gray-500">Caratteristiche principali</h3>
                            <ul class="mt-3 space-y-2 text-sm text-gray-700">
                                @foreach ($product->features as $feature)
                                    <li class="flex items-start gap-2">
                                        <x-icon name="check" class="mt-0.5 h-4 w-4 shrink-0 text-emerald-600" />
                                        {{ $feature }}
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                        <dl class="space-y-3 rounded-xl bg-gray-50 p-4 text-sm">
                            <div class="flex justify-between gap-3"><dt class="text-gray-500">Marca</dt><dd class="font-medium">{{ $product->brand }}</dd></div>
                            <div class="flex justify-between gap-3"><dt class="text-gray-500">Categoria</dt><dd class="font-medium">{{ $product->category->name }}</dd></div>
                            <div class="flex justify-between gap-3"><dt class="text-gray-500">Codice</dt><dd class="font-medium">NX-{{ str_pad((string) $product->id, 5, '0', STR_PAD_LEFT) }}</dd></div>
                            <div class="flex justify-between gap-3"><dt class="text-gray-500">Disponibilità</dt><dd class="font-medium {{ $product->inStock() ? 'text-emerald-700' : 'text-sale' }}">{{ $product->inStock() ? $product->stock.' pz.' : 'Esaurito' }}</dd></div>
                            <div class="flex justify-between gap-3"><dt class="text-gray-500">Spedizione</dt><dd class="font-medium">{{ $product->inStock() ? '24/48h' : '—' }}</dd></div>
                        </dl>
                    </div>
                </div>
            </div>

            <div class="lg:sticky lg:top-36 lg:self-start">
                <div class="card p-5 sm:p-6">
                    <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">{{ $product->brand }}</p>
                    <h1 class="mt-1 text-xl font-extrabold leading-snug tracking-tight sm:text-2xl">{{ $product->name }}</h1>

                    <div class="mt-2 flex flex-wrap items-center gap-2 text-sm">
                        <x-stars :rating="$product->rating" />
                        <span class="font-semibold">{{ number_format((float) $product->rating, 1, ',', '.') }}</span>
                        <a href="#recensioni" class="link">({{ $product->reviews_count }} recensioni)</a>
                    </div>

                    <div class="mt-4 border-y border-gray-100 py-4">
                        <div class="flex flex-wrap items-baseline gap-2">
                            @if ($product->hasDiscount())
                                <span class="rounded bg-sale px-2 py-0.5 text-xs font-bold text-white">-{{ $product->discountPercent() }}%</span>
                            @endif
                            <span class="text-3xl font-extrabold tracking-tight">{{ \App\Support\Money::format($product->price) }}</span>
                            @if ($product->hasDiscount())
                                <span class="text-sm text-gray-400">Prezzo consigliato <span class="line-through">{{ \App\Support\Money::format($product->compare_price) }}</span></span>
                            @endif
                        </div>
                        @if ($product->hasDiscount())
                            <p class="mt-1 text-xs font-medium text-emerald-700">Risparmi {{ \App\Support\Money::format((float) $product->compare_price - (float) $product->price) }} · IVA inclusa</p>
                        @else
                            <p class="mt-1 text-xs text-gray-500">Prezzi IVA inclusa</p>
                        @endif
                    </div>

                    <p class="mt-4 text-sm leading-relaxed text-gray-600">{{ $product->short_description }}</p>

                    <div class="mt-4 space-y-3 rounded-xl bg-gray-50 p-4 text-sm">
                        <p class="flex items-start gap-2">
                            <x-icon name="truck" class="mt-0.5 h-4 w-4 shrink-0 text-ink" />
                            <span><span class="font-semibold">Consegna stimata {{ now()->addDays(2)->format('d/m') }}</span><br>
                                <span class="text-xs text-gray-500">Spedizione gratuita sopra 49 €</span></span>
                        </p>
                        <p class="flex items-start gap-2">
                            <x-icon name="map-pin" class="mt-0.5 h-4 w-4 shrink-0 text-ink" />
                            <span class="text-xs text-gray-600">Consegna in tutta Italia · Ritiro in negozio disponibile</span>
                        </p>
                        <p class="flex items-start gap-2">
                            <x-icon name="refresh" class="mt-0.5 h-4 w-4 shrink-0 text-ink" />
                            <span class="text-xs text-gray-600">Reso gratuito entro 30 giorni</span>
                        </p>
                    </div>

                    <p class="mt-4 text-sm font-semibold {{ $product->inStock() ? 'text-emerald-700' : 'text-sale' }}">
                        {{ $product->inStock() ? 'Disponibile in magazzino' : 'Non disponibile' }}
                        @if ($product->inStock() && $product->stock <= 10)
                            <span class="font-normal text-sale">· solo {{ $product->stock }} pezzi</span>
                        @endif
                    </p>

                    <form action="{{ route('cart.add') }}" method="POST" class="mt-4 space-y-3">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <div class="flex items-center gap-3">
                            <label for="quantity" class="text-sm font-medium text-gray-600">Quantità</label>
                            <select id="quantity" name="quantity" class="field w-24 py-2" @disabled(! $product->inStock())>
                                @for ($i = 1; $i <= min(10, max(1, $product->stock)); $i++)
                                    <option value="{{ $i }}">{{ $i }}</option>
                                @endfor
                            </select>
                        </div>
                        <button type="submit" class="btn-buy w-full py-3" @disabled(! $product->inStock())>
                            <x-icon name="cart" class="h-4 w-4" /> Aggiungi al carrello
                        </button>
                        <button type="submit" name="buy_now" value="1" class="btn-outline w-full py-3" @disabled(! $product->inStock())>
                            Acquista ora
                        </button>
                    </form>

                    <div class="mt-4 grid grid-cols-2 gap-2 text-[11px] text-gray-500">
                        <p class="flex items-center gap-1.5"><x-icon name="shield" class="h-3.5 w-3.5" /> Transazione sicura</p>
                        <p class="flex items-center gap-1.5"><x-icon name="package" class="h-3.5 w-3.5" /> Imballaggio curato</p>
                        <p class="flex items-center gap-1.5"><x-icon name="headset" class="h-3.5 w-3.5" /> Assistenza 7/7</p>
                        <p class="flex items-center gap-1.5"><x-icon name="credit-card" class="h-3.5 w-3.5" /> Pagamenti protetti</p>
                    </div>
                </div>
            </div>
        </div>

        <section id="recensioni" class="mt-12 scroll-mt-36">
            <h2 class="text-xl font-extrabold tracking-tight sm:text-2xl">Recensioni dei clienti</h2>

            <div class="mt-5 grid gap-6 lg:grid-cols-[320px_1fr]">
                <div class="card h-fit p-6">
                    <div class="flex items-center gap-3">
                        <span class="text-4xl font-extrabold">{{ number_format((float) $product->rating, 1, ',', '.') }}</span>
                        <div>
                            <x-stars :rating="$product->rating" />
                            <p class="mt-1 text-xs text-gray-500">{{ $product->reviews_count }} recensioni</p>
                        </div>
                    </div>

                    <div class="mt-5 space-y-2">
                        @foreach ([5, 4, 3, 2, 1] as $stars)
                            @php
                                $count = (int) ($distribution[$stars] ?? 0);
                                $percent = $product->reviews_count > 0 ? ($count / $product->reviews_count) * 100 : 0;
                            @endphp
                            <div class="flex items-center gap-2 text-xs">
                                <span class="w-6 text-gray-500">{{ $stars }}★</span>
                                <div class="h-2 flex-1 overflow-hidden rounded-full bg-gray-100">
                                    <div class="h-full rounded-full bg-amber-400" style="width: {{ $percent }}%"></div>
                                </div>
                                <span class="w-6 text-right text-gray-400">{{ $count }}</span>
                            </div>
                        @endforeach
                    </div>

                    @auth
                        <form action="{{ route('reviews.store', $product) }}" method="POST" class="mt-6 space-y-3 border-t border-gray-100 pt-5">
                            @csrf
                            <h3 class="text-sm font-bold">Scrivi una recensione</h3>
                            <div class="flex items-center gap-1.5">
                                @foreach ([1, 2, 3, 4, 5] as $value)
                                    <label class="cursor-pointer">
                                        <input type="radio" name="rating" value="{{ $value }}" class="peer sr-only" @checked(old('rating') == $value) required>
                                        <x-icon name="star" class="h-6 w-6 text-gray-300 transition peer-checked:text-amber-400 hover:text-amber-300" />
                                    </label>
                                @endforeach
                            </div>
                            <div>
                                <label for="review-title" class="field-label text-xs">Titolo (facoltativo)</label>
                                <input id="review-title" type="text" name="title" value="{{ old('title') }}" class="field py-2 text-sm" maxlength="120">
                            </div>
                            <div>
                                <label for="review-body" class="field-label text-xs">La tua esperienza</label>
                                <textarea id="review-body" name="body" rows="3" class="field text-sm" required maxlength="2000">{{ old('body') }}</textarea>
                            </div>
                            @error('rating')
                                <p class="text-xs text-sale">{{ $message }}</p>
                            @enderror
                            @error('body')
                                <p class="text-xs text-sale">{{ $message }}</p>
                            @enderror
                            <button type="submit" class="btn-dark w-full py-2 text-xs">Pubblica recensione</button>
                        </form>
                    @else
                        <div class="mt-6 rounded-xl bg-gray-50 p-4 text-center">
                            <p class="text-xs text-gray-600">Hai acquistato questo prodotto? Racconta la tua esperienza.</p>
                            <a href="{{ route('login') }}" class="btn-dark mt-3 w-full py-2 text-xs">Accedi per recensire</a>
                        </div>
                    @endauth
                </div>

                <div class="space-y-3">
                    @forelse ($product->reviews as $review)
                        <article class="card p-5">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <div class="flex items-center gap-2">
                                    <span class="grid h-8 w-8 place-items-center rounded-full bg-navy-soft text-xs font-bold text-white">{{ Str::substr($review->author, 0, 1) }}</span>
                                    <p class="text-sm font-semibold">{{ $review->author }}</p>
                                    <span class="text-[11px] text-emerald-700">Acquisto verificato</span>
                                </div>
                                <span class="text-xs text-gray-400">{{ $review->created_at->diffForHumans() }}</span>
                            </div>
                            <x-stars class="mt-2" :rating="$review->rating" size="h-3.5 w-3.5" />
                            @if ($review->title)
                                <h3 class="mt-2 text-sm font-bold">{{ $review->title }}</h3>
                            @endif
                            <p class="mt-1 text-sm leading-relaxed text-gray-600">{{ $review->body }}</p>
                        </article>
                    @empty
                        <div class="card p-8 text-center text-sm text-gray-500">Nessuna recensione. Sii il primo a scriverne una.</div>
                    @endforelse
                </div>
            </div>
        </section>

        @if ($related->isNotEmpty())
            <section class="mt-14">
                <h2 class="section-title">Potrebbe interessarti anche</h2>
                <div class="mt-5 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($related as $relatedProduct)
                        <x-product-card :product="$relatedProduct" />
                    @endforeach
                </div>
            </section>
        @endif
    </div>
@endsection
