<!DOCTYPE html>
<html lang="it" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Area admin') — Nexa</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-page">
    @php
        $lowStockCount = \App\Models\Product::lowStock()->count();
        $lowStockThreshold = \App\Support\Settings::lowStockThreshold();

        $nav = [
            ['route' => 'admin.dashboard', 'pattern' => 'admin.dashboard', 'label' => 'Dashboard', 'icon' => 'home', 'count' => 0],
            ['route' => 'admin.products.index', 'pattern' => 'admin.products.*', 'label' => 'Prodotti', 'icon' => 'package', 'count' => 0],
            ['route' => 'admin.categories.index', 'pattern' => 'admin.categories.*', 'label' => 'Categorie', 'icon' => 'sparkles', 'count' => 0],
            ['route' => 'admin.orders.index', 'pattern' => 'admin.orders.*', 'label' => 'Ordini', 'icon' => 'truck', 'count' => 0],
            ['route' => 'admin.restock.index', 'pattern' => 'admin.restock.*', 'label' => 'Riordino', 'icon' => 'alert-triangle', 'count' => $lowStockCount],
            ['route' => 'admin.settings.index', 'pattern' => 'admin.settings.*', 'label' => 'Impostazioni', 'icon' => 'settings', 'count' => 0],
        ];
    @endphp

    <div class="lg:flex">
        <aside class="bg-navy text-gray-300 lg:min-h-screen lg:w-64 lg:shrink-0">
            <div class="flex items-center justify-between px-5 py-4">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 text-white">
                    <span class="grid h-9 w-9 place-items-center rounded-xl bg-accent text-lg font-black text-ink">N</span>
                    <span class="text-base font-extrabold tracking-tight">nexa.<span class="ml-1 text-[10px] font-semibold uppercase tracking-widest text-accent">admin</span></span>
                </a>
            </div>

            <nav class="flex gap-1 overflow-x-auto border-t border-white/10 px-3 py-2 lg:mt-2 lg:flex-col lg:border-t-0 lg:px-3 lg:py-0 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden" aria-label="Menu admin">
                @foreach ($nav as $item)
                    @php($active = request()->routeIs($item['pattern']))
                    <a href="{{ route($item['route']) }}"
                       class="flex shrink-0 items-center gap-2.5 rounded-xl px-3 py-2.5 text-sm transition {{ $active ? 'bg-white/10 font-semibold text-white' : 'hover:bg-white/5 hover:text-white' }}">
                        <x-icon :name="$item['icon']" class="h-4 w-4" />
                        {{ $item['label'] }}
                        @if ($item['count'] > 0)
                            <span class="ml-auto rounded-full bg-accent px-2 py-0.5 text-[11px] font-bold text-ink">{{ $item['count'] }}</span>
                        @endif
                    </a>
                @endforeach
            </nav>

            <div class="hidden border-t border-white/10 px-4 py-4 text-sm lg:mt-6 lg:block">
                <a href="{{ route('home') }}" class="flex items-center gap-2 rounded-lg px-3 py-2 text-xs text-gray-300 transition hover:bg-white/5 hover:text-white">
                    <x-icon name="arrow-right" class="h-4 w-4" /> Vai al negozio
                </a>
                <form action="{{ route('logout') }}" method="POST" class="mt-1">
                    @csrf
                    <button type="submit" class="flex w-full items-center gap-2 rounded-lg px-3 py-2 text-left text-xs text-gray-300 transition hover:bg-white/5 hover:text-white">
                        <x-icon name="x" class="h-4 w-4" /> Esci
                    </button>
                </form>
            </div>
        </aside>

        <div class="min-w-0 flex-1">
            <header class="sticky top-0 z-40 border-b border-gray-200 bg-white/95 backdrop-blur">
                <div class="flex flex-wrap items-center justify-between gap-3 px-4 py-3.5 sm:px-6 lg:px-8">
                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-wide text-gray-400">Area admin</p>
                        <h1 class="text-lg font-bold tracking-tight sm:text-xl">@yield('heading', 'Dashboard')</h1>
                    </div>
                    <div class="flex items-center gap-2">
                        <a href="{{ route('admin.restock.index') }}" class="relative rounded-lg border border-gray-200 p-2 text-gray-600 transition hover:border-gray-400 hover:text-ink" title="Prodotti da riordinare" aria-label="Prodotti da riordinare">
                            <x-icon name="alert-triangle" class="h-4 w-4" />
                            @if ($lowStockCount > 0)
                                <span class="absolute -right-1.5 -top-1.5 grid h-5 min-w-5 place-items-center rounded-full bg-accent px-1 text-[10px] font-bold text-ink">{{ $lowStockCount }}</span>
                            @endif
                        </a>
                        <a href="{{ route('home') }}" class="btn-outline py-2 text-xs">Vai al negozio</a>
                        <span class="hidden items-center gap-2 rounded-full bg-gray-100 px-3 py-1.5 text-xs font-medium text-gray-700 sm:flex">
                            <x-icon name="user" class="h-4 w-4" /> {{ auth()->user()->name }}
                        </span>
                        <form action="{{ route('logout') }}" method="POST" class="lg:hidden">
                            @csrf
                            <button type="submit" class="btn-dark py-2 text-xs">Esci</button>
                        </form>
                    </div>
                </div>
            </header>

            <main class="px-4 py-6 sm:px-6 lg:px-8">
                @if ($lowStockCount > 0 && ! request()->routeIs('admin.restock.*'))
                    <div class="mb-5 flex flex-wrap items-center gap-x-4 gap-y-2 rounded-2xl border border-amber-300 bg-amber-50 px-4 py-3">
                        <span class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-amber-100 text-amber-700">
                            <x-icon name="alert-triangle" class="h-5 w-5" />
                        </span>
                        <p class="min-w-0 flex-1 text-sm text-amber-900">
                            <span class="font-bold">{{ $lowStockCount }} {{ $lowStockCount === 1 ? 'prodotto è' : 'prodotti sono' }} sotto la soglia di scorte</span>
                            ({{ $lowStockThreshold }} pezzi o meno). Controlla cosa riordinare.
                        </p>
                        <a href="{{ route('admin.restock.index') }}" class="btn-dark py-2 text-xs">Vedi elenco da riordinare</a>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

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
</body>
</html>
