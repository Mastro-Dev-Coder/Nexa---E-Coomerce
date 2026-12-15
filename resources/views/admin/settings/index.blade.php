@extends('layouts.admin')

@section('title', 'Impostazioni')
@section('heading', 'Impostazioni')

@section('content')
    <div class="grid items-start gap-4 xl:grid-cols-[minmax(0,1fr)_360px]">
        <form action="{{ route('admin.settings.update') }}" method="POST" class="card p-5">
            @csrf
            @method('PUT')
            <h2 class="text-sm font-bold uppercase tracking-wide text-gray-500">Avviso scorte</h2>

            <div class="mt-4 grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="low_stock_threshold" class="field-label">Soglia di avviso (pezzi)</label>
                    <input id="low_stock_threshold" name="low_stock_threshold" type="number" min="0" max="10000" required
                           class="field" value="{{ old('low_stock_threshold', $threshold) }}">
                    @error('low_stock_threshold')<p class="mt-1 text-xs text-sale">{{ $message }}</p>@enderror
                    <p class="mt-1 text-xs text-gray-500">Un prodotto entra nell'elenco da riordinare quando le scorte scendono a questo numero o meno.</p>
                </div>
                <div>
                    <label for="restock_target" class="field-label">Scorte obiettivo (pezzi)</label>
                    <input id="restock_target" name="restock_target" type="number" min="1" max="100000" required
                           class="field" value="{{ old('restock_target', $target) }}">
                    @error('restock_target')<p class="mt-1 text-xs text-sale">{{ $message }}</p>@enderror
                    <p class="mt-1 text-xs text-gray-500">La quantità consigliata per ogni prodotto porta le scorte a questo valore.</p>
                </div>
            </div>

            <div class="mt-5 flex flex-wrap items-center gap-3">
                <button type="submit" class="btn-buy py-2.5 text-sm">Salva impostazioni</button>
                <a href="{{ route('admin.restock.index') }}" class="btn-outline py-2.5 text-sm">Vai all'elenco da riordinare</a>
            </div>
        </form>

        <div class="space-y-4">
            <section class="card p-5">
                <h2 class="text-sm font-bold">Come funziona</h2>
                <ul class="mt-3 space-y-2 text-sm text-gray-600">
                    <li>Ogni ordine confermato scala le scorte dei prodotti.</li>
                    <li>Se annulli un ordine, i pezzi tornano in magazzino.</li>
                    <li>L'avviso compare in tutta l'area admin quando un prodotto va sotto la soglia.</li>
                    <li>Nella scheda di un prodotto puoi impostare una soglia diversa da quella generale.</li>
                </ul>
            </section>

            <section class="card p-5">
                <h2 class="text-sm font-bold uppercase tracking-wide text-gray-500">Situazione attuale</h2>
                <p class="mt-3 text-2xl font-extrabold">{{ $lowStockCount }}</p>
                <p class="text-xs text-gray-500">prodotti da riordinare con la soglia di {{ $threshold }} pezzi</p>
                <p class="mt-3 text-xs text-gray-500">{{ $customThresholds }} {{ $customThresholds === 1 ? 'prodotto usa' : 'prodotti usano' }} una soglia propria.</p>
            </section>
        </div>
    </div>
@endsection
