@extends('layouts.app')

@section('title', 'Carrello — Nexa')

@section('content')
    <div class="container-page py-8">
        <div class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <h1 class="text-2xl font-extrabold tracking-tight sm:text-3xl">Il tuo carrello</h1>
                <p class="mt-1 text-sm text-gray-500">
                    {{ $lines->sum('quantity') }} {{ $lines->sum('quantity') === 1 ? 'articolo' : 'articoli' }} nel carrello
                </p>
            </div>
            @if ($lines->isNotEmpty())
                <form action="{{ route('cart.clear') }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-xs font-medium text-gray-500 transition hover:text-sale">Svuota il carrello</button>
                </form>
            @endif
        </div>

        @if ($remaining > 0 && $lines->isNotEmpty())
            <div class="mt-5 rounded-xl border border-accent/40 bg-accent/10 p-4">
                <p class="text-sm text-gray-700">
                    Aggiungi <span class="font-bold">{{ \App\Support\Money::format($remaining) }}</span> al carrello per avere la
                    <span class="font-semibold">spedizione gratuita</span>.
                </p>
                <div class="mt-2 h-1.5 overflow-hidden rounded-full bg-white">
                    <div class="h-full rounded-full bg-ink" style="width: {{ min(100, ($lines->sum('line_total') / \App\Support\Cart::FREE_SHIPPING_THRESHOLD) * 100) }}%"></div>
                </div>
            </div>
        @endif

        @if ($lines->isEmpty())
            <div class="card mt-6 flex flex-col items-center gap-4 p-12 text-center">
                <span class="grid h-16 w-16 place-items-center rounded-full bg-gray-100 text-gray-400"><x-icon name="cart" class="h-7 w-7" /></span>
                <h2 class="text-lg font-bold">Il tuo carrello è vuoto</h2>
                <p class="max-w-sm text-sm text-gray-500">Scopri le offerte del giorno e aggiungi i prodotti che ti piacciono.</p>
                <a href="{{ route('products.index') }}" class="btn-buy mt-1 px-6 py-2.5 text-sm">Inizia lo shopping</a>
            </div>
        @else
            <div class="mt-6 grid items-start gap-6 lg:grid-cols-[minmax(0,1fr)_360px]">
                <div class="card divide-y divide-gray-100">
                    @foreach ($lines as $line)
                        @php($product = $line['product'])
                        <div class="flex gap-4 p-4 sm:p-5">
                            <a href="{{ route('products.show', $product) }}" class="h-24 w-24 shrink-0 overflow-hidden rounded-xl bg-gray-50 sm:h-28 sm:w-28">
                                <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}" class="h-full w-full object-cover">
                            </a>

                            <div class="flex min-w-0 flex-1 flex-col gap-2">
                                <div class="flex items-start justify-between gap-3">
                                    <div class="min-w-0">
                                        <p class="text-[11px] font-semibold uppercase tracking-wider text-gray-400">{{ $product->brand }}</p>
                                        <h2 class="mt-0.5 text-sm font-semibold leading-snug sm:text-base">
                                            <a href="{{ route('products.show', $product) }}" class="hover:underline">{{ $product->name }}</a>
                                        </h2>
                                        <p class="mt-0.5 text-xs text-gray-500">{{ $product->category->name }}</p>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-sm font-bold sm:text-base">{{ \App\Support\Money::format($line['line_total']) }}</p>
                                        <p class="text-[11px] text-gray-500">{{ \App\Support\Money::format($product->price) }} / pz.</p>
                                    </div>
                                </div>

                                <p class="text-xs font-medium {{ $product->stock > 0 ? 'text-emerald-700' : 'text-sale' }}">
                                    {{ $product->stock > 0 ? 'Disponibile · consegna in 24/48h' : 'Non disponibile' }}
                                </p>

                                <div class="mt-auto flex flex-wrap items-center gap-3">
                                    <form action="{{ route('cart.update', $product->id) }}" method="POST" class="flex items-center gap-2">
                                        @csrf
                                        @method('PATCH')
                                        <label for="qty-{{ $product->id }}" class="text-xs text-gray-500">Q.tà</label>
                                        <select id="qty-{{ $product->id }}" name="quantity" data-auto-submit
                                                class="rounded-lg border border-gray-300 bg-white py-1.5 pl-2 pr-7 text-sm shadow-sm focus:border-ink focus:outline-none">
                                            @for ($i = 1; $i <= min(10, max(1, $product->stock)); $i++)
                                                <option value="{{ $i }}" @selected($i === $line['quantity'])>{{ $i }}</option>
                                            @endfor
                                        </select>
                                        <button type="submit" class="text-xs font-medium text-link hover:underline">Aggiorna</button>
                                    </form>

                                    <form action="{{ route('cart.remove', $product->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="flex items-center gap-1 text-xs font-medium text-gray-500 transition hover:text-sale">
                                            <x-icon name="trash" class="h-3.5 w-3.5" /> Rimuovi
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <aside class="lg:sticky lg:top-36 lg:self-start">
                    <div class="card p-5">
                        <h2 class="text-sm font-bold uppercase tracking-wide text-gray-500">Riepilogo ordine</h2>
                        <dl class="mt-4 space-y-2.5 text-sm">
                            <div class="flex justify-between"><dt class="text-gray-600">Subtotale</dt><dd class="font-medium">{{ \App\Support\Money::format(app(\App\Support\Cart::class)->subtotal()) }}</dd></div>
                            <div class="flex justify-between">
                                <dt class="text-gray-600">Spedizione</dt>
                                <dd class="font-medium">{{ app(\App\Support\Cart::class)->shipping() > 0 ? \App\Support\Money::format(app(\App\Support\Cart::class)->shipping()) : 'Gratuita' }}</dd>
                            </div>
                            <div class="flex justify-between border-t border-gray-100 pt-3 text-base">
                                <dt class="font-semibold">Totale</dt>
                                <dd class="font-extrabold">{{ \App\Support\Money::format(app(\App\Support\Cart::class)->total()) }}</dd>
                            </div>
                        </dl>
                        <a href="{{ route('checkout.index') }}" class="btn-buy mt-4 w-full py-3">
                            Procedi all'ordine <x-icon name="arrow-right" class="h-4 w-4" />
                        </a>
                        <a href="{{ route('products.index') }}" class="btn-outline mt-2 w-full py-2.5 text-sm">Continua lo shopping</a>

                        <div class="mt-4 space-y-2 border-t border-gray-100 pt-4 text-[11px] text-gray-500">
                            <p class="flex items-center gap-2"><x-icon name="shield" class="h-3.5 w-3.5" /> Acquisto protetto e dati crittografati</p>
                            <p class="flex items-center gap-2"><x-icon name="refresh" class="h-3.5 w-3.5" /> Reso gratuito entro 30 giorni</p>
                            <p class="flex items-center gap-2"><x-icon name="truck" class="h-3.5 w-3.5" /> Spedizione gratuita sopra 49 €</p>
                        </div>
                    </div>
                </aside>
            </div>
        @endif

        @if ($suggestions->isNotEmpty())
            <section class="mt-12">
                <h2 class="section-title">Potrebbero servirti anche</h2>
                <div class="mt-5 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($suggestions as $product)
                        <x-product-card :product="$product" />
                    @endforeach
                </div>
            </section>
        @endif
    </div>
@endsection
