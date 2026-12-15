<!DOCTYPE html>
<html lang="it" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Nexa — Tutto ciò che ti serve, consegnato in fretta')</title>
    <meta name="description" content="@yield('description', 'Nexa è il negozio online con migliaia di prodotti, spedizione gratuita sopra 49 € e resi facili entro 30 giorni.')">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col antialiased">
    <a href="#main" class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-[100] focus:rounded-lg focus:bg-white focus:px-4 focus:py-2 focus:text-sm focus:font-semibold focus:shadow-lg">
        Vai al contenuto
    </a>

    <div class="bg-navy text-[11px] text-gray-300 sm:text-xs">
        <div class="container-page flex items-center justify-between gap-4 py-2">
            <p class="flex items-center gap-2">
                <x-icon name="truck" class="h-4 w-4 text-accent" />
                <span class="hidden sm:inline">Spedizione gratuita sopra 49 € — consegna in 24/48h</span>
                <span class="sm:hidden">Spedizione gratis sopra 49 €</span>
            </p>
            <div class="hidden items-center gap-5 md:flex">
                @auth
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-1 rounded-md bg-accent px-2 py-1 font-bold text-ink">
                            <x-icon name="shield" class="h-3.5 w-3.5" /> Area admin
                        </a>
                    @endif
                @endauth
                <a href="{{ route('orders.index') }}" class="hover:text-white">I miei ordini</a>
                <span class="flex items-center gap-1"><x-icon name="map-pin" class="h-3.5 w-3.5" /> Italia / EUR</span>
                <a href="#" class="hover:text-white">Assistenza</a>
            </div>
        </div>
    </div>

    <header class="sticky top-0 z-50 bg-ink/95 text-white shadow-lg shadow-black/10 backdrop-blur">
        <div class="container-page flex items-center gap-3 py-3 sm:gap-5">
            <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-2" aria-label="Nexa, pagina iniziale">
                <span class="grid h-9 w-9 place-items-center rounded-xl bg-accent text-lg font-black text-ink">N</span>
                <span class="hidden text-xl font-extrabold tracking-tight sm:block">nexa<span class="text-accent">.</span></span>
            </a>

            <form action="{{ route('products.index') }}" method="GET" class="relative flex flex-1 items-center" role="search">
                <label for="header-search" class="sr-only">Cerca un prodotto</label>
                <div class="flex w-full items-center overflow-hidden rounded-full bg-white focus-within:ring-2 focus-within:ring-accent">
                    <select name="category" class="hidden h-11 w-[168px] cursor-pointer border-0 bg-gray-100 py-0 pl-4 pr-7 text-xs font-medium text-gray-600 outline-none lg:block">
                        <option value="">Tutte le categorie</option>
                        @foreach ($navCategories as $category)
                            <option value="{{ $category->slug }}" @selected(request('category') === $category->slug)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                    <input id="header-search" type="search" name="q" value="{{ request('q') }}" placeholder="Cerca prodotti, marche e molto altro" class="h-11 w-full border-0 bg-white px-4 text-sm text-ink placeholder:text-gray-400 focus:outline-none">
                </div>
                <button type="submit" class="absolute right-0 grid h-11 w-12 place-items-center rounded-r-full bg-accent text-ink transition hover:bg-accent-dark" aria-label="Cerca">
                    <x-icon name="search" class="h-5 w-5" />
                </button>
            </form>

            <div class="flex shrink-0 items-center gap-1 sm:gap-3">
                @auth
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-1.5 rounded-lg bg-accent px-2.5 py-2 text-xs font-bold text-ink transition hover:bg-accent-dark" title="Area admin">
                            <x-icon name="shield" class="h-4 w-4" />
                            <span class="hidden md:block">Admin</span>
                        </a>
                    @endif
                @endauth

                <div class="relative hidden sm:block">
                    <details class="group">
                        <summary class="flex cursor-pointer list-none items-center gap-2 rounded-lg px-2 py-2 text-left text-xs leading-tight transition hover:outline hover:outline-1 hover:outline-white/40 [&::-webkit-details-marker]:hidden">
                            <x-icon name="user" class="h-5 w-5" />
                            <span>
                                <span class="block text-[11px] text-gray-300">{{ auth()->check() ? 'Ciao,' : 'Accedi o' }}</span>
                                <span class="block font-semibold">{{ auth()->check() ? Str::limit(auth()->user()->name, 14) : 'registrati' }}</span>
                            </span>
                            <x-icon name="chevron-down" class="h-3.5 w-3.5" />
                        </summary>
                        <div class="absolute right-0 top-full z-50 mt-2 w-56 rounded-2xl border border-gray-200 bg-white p-2 text-sm text-ink shadow-2xl">
                            @auth
                                <a href="{{ route('orders.index') }}" class="block rounded-lg px-3 py-2 hover:bg-gray-100">I miei ordini</a>
                                @if (auth()->user()->isAdmin())
                                    <a href="{{ route('admin.dashboard') }}" class="block rounded-lg bg-gray-100 px-3 py-2 font-semibold hover:bg-gray-200">Area admin</a>
                                @endif
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="block w-full rounded-lg px-3 py-2 text-left hover:bg-gray-100">Esci</button>
                                </form>
                            @else
                                <a href="{{ route('login') }}" class="block rounded-lg px-3 py-2 font-semibold hover:bg-gray-100">Accedi</a>
                                <a href="{{ route('register') }}" class="block rounded-lg px-3 py-2 hover:bg-gray-100">Crea un account</a>
                                <a href="{{ route('orders.index') }}" class="block rounded-lg px-3 py-2 hover:bg-gray-100">I miei ordini</a>
                            @endauth
                        </div>
                    </details>
                </div>

                <a href="{{ route('cart.index') }}" class="relative flex items-center gap-2 rounded-lg px-2 py-2 transition hover:outline hover:outline-1 hover:outline-white/40">
                    <span class="relative">
                        <x-icon name="cart" class="h-7 w-7" />
                        <span class="absolute -right-2 -top-1.5 grid h-5 min-w-5 place-items-center rounded-full bg-accent px-1 text-[11px] font-bold text-ink">{{ $cartCount }}</span>
                    </span>
                    <span class="hidden text-sm font-semibold lg:block">Carrello</span>
                </a>
            </div>
        </div>

        <nav class="bg-navy-soft" aria-label="Categorie">
            <div class="container-page flex items-center gap-1 overflow-x-auto py-1.5 text-sm [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
                <details class="group relative shrink-0">
                    <summary class="flex cursor-pointer list-none items-center gap-1.5 rounded-md px-3 py-1.5 font-semibold text-white transition hover:bg-white/10 [&::-webkit-details-marker]:hidden">
                        <x-icon name="menu" class="h-4 w-4" /> Tutte le categorie
                    </summary>
                    <div class="absolute left-0 top-full z-50 mt-1 w-64 rounded-2xl border border-gray-200 bg-white p-2 text-ink shadow-2xl">
                        @foreach ($navCategories as $category)
                            <a href="{{ route('products.index', ['category' => $category->slug]) }}" class="flex items-center gap-3 rounded-lg px-3 py-2 hover:bg-gray-100">
                                <x-icon :name="$category->icon" class="h-4 w-4 text-gray-400" />
                                {{ $category->name }}
                            </a>
                        @endforeach
                    </div>
                </details>
                <a href="{{ route('products.index', ['sort' => 'discount']) }}" class="shrink-0 rounded-md px-3 py-1.5 font-semibold text-accent transition hover:bg-white/10">Offerte del giorno</a>
                @foreach ($navCategories as $category)
                    <a href="{{ route('products.index', ['category' => $category->slug]) }}" class="shrink-0 rounded-md px-3 py-1.5 text-gray-200 transition hover:bg-white/10 hover:text-white">{{ $category->name }}</a>
                @endforeach
            </div>
        </nav>
    </header>

    <main id="main" class="flex-1 pb-16">
        @yield('content')
    </main>

    <footer class="bg-navy-soft text-gray-300">
        <div class="container-page grid gap-8 py-12 sm:grid-cols-2 lg:grid-cols-4">
            <div>
                <p class="flex items-center gap-2 text-lg font-extrabold text-white">
                    <span class="grid h-8 w-8 place-items-center rounded-lg bg-accent text-base font-black text-ink">N</span>
                    nexa.
                </p>
                <p class="mt-3 max-w-xs text-sm leading-relaxed">Il negozio online con prodotti scelti, prezzi chiari e consegne veloci in tutta Italia.</p>
                <div class="mt-4 flex items-center gap-3 text-xs">
                    <span class="flex items-center gap-1.5"><x-icon name="shield" class="h-4 w-4 text-accent" /> Pagamenti sicuri</span>
                </div>
            </div>
            <div>
                <h3 class="text-sm font-semibold text-white">Assistenza</h3>
                <ul class="mt-3 space-y-2 text-sm">
                    <li><a href="#" class="hover:text-white">Centro assistenza</a></li>
                    <li><a href="#" class="hover:text-white">Resi e rimborsi</a></li>
                    <li><a href="#" class="hover:text-white">Spedizioni e consegne</a></li>
                    <li><a href="#" class="hover:text-white">Traccia il tuo ordine</a></li>
                </ul>
            </div>
            <div>
                <h3 class="text-sm font-semibold text-white">Nexa</h3>
                <ul class="mt-3 space-y-2 text-sm">
                    <li><a href="#" class="hover:text-white">Chi siamo</a></li>
                    <li><a href="#" class="hover:text-white">Lavora con noi</a></li>
                    <li><a href="#" class="hover:text-white">Programma affiliazione</a></li>
                    <li><a href="#" class="hover:text-white">Sostenibilità</a></li>
                </ul>
            </div>
            <div>
                <h3 class="text-sm font-semibold text-white">Metodi di pagamento</h3>
                <div class="mt-3 flex flex-wrap gap-2">
                    <span class="rounded-md bg-white/10 px-2.5 py-1.5 text-xs">Visa</span>
                    <span class="rounded-md bg-white/10 px-2.5 py-1.5 text-xs">Mastercard</span>
                    <span class="rounded-md bg-white/10 px-2.5 py-1.5 text-xs">PayPal</span>
                    <span class="rounded-md bg-white/10 px-2.5 py-1.5 text-xs">Contrassegno</span>
                </div>
                <p class="mt-4 text-xs leading-relaxed text-gray-400">Spedizione gratuita per ordini superiori a 49 €. Reso gratuito entro 30 giorni.</p>
            </div>
        </div>
        <div class="border-t border-white/10">
            <div class="container-page flex flex-col items-center justify-between gap-3 py-5 text-xs sm:flex-row">
                <p>© {{ date('Y') }} Nexa. Tutti i diritti riservati.</p>
                <div class="flex gap-5">
                    <a href="#" class="hover:text-white">Privacy</a>
                    <a href="#" class="hover:text-white">Cookie</a>
                    <a href="#" class="hover:text-white">Termini</a>
                </div>
            </div>
        </div>
    </footer>

    <div class="pointer-events-none fixed inset-x-0 bottom-4 z-[90] flex flex-col items-center gap-2 px-4 sm:items-end sm:pr-6">
        @if (session('success'))
            <div data-toast class="pointer-events-auto flex w-full max-w-md items-start gap-3 rounded-xl border border-emerald-200 bg-white p-4 shadow-xl">
                <span class="mt-0.5 grid h-6 w-6 shrink-0 place-items-center rounded-full bg-emerald-100 text-emerald-700"><x-icon name="check" class="h-4 w-4" /></span>
                <p class="text-sm text-gray-700">{{ session('success') }}</p>
                <button type="button" data-dismiss-toast class="ml-auto text-gray-400 hover:text-gray-600" aria-label="Chiudi"><x-icon name="x" class="h-4 w-4" /></button>
            </div>
        @endif
        @if (session('error'))
            <div data-toast class="pointer-events-auto flex w-full max-w-md items-start gap-3 rounded-xl border border-red-200 bg-white p-4 shadow-xl">
                <span class="mt-0.5 grid h-6 w-6 shrink-0 place-items-center rounded-full bg-red-100 text-red-700"><x-icon name="x" class="h-4 w-4" /></span>
                <p class="text-sm text-gray-700">{{ session('error') }}</p>
                <button type="button" data-dismiss-toast class="ml-auto text-gray-400 hover:text-gray-600" aria-label="Chiudi"><x-icon name="x" class="h-4 w-4" /></button>
            </div>
        @endif
    </div>

    @stack('scripts')
</body>
</html>
