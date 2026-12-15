@php($product = $product ?? null)

<div class="grid gap-4 xl:grid-cols-[minmax(0,1fr)_340px]">
    <div class="space-y-4">
        <section class="card p-5">
            <h2 class="text-sm font-bold uppercase tracking-wide text-gray-500">Informazioni</h2>
            <div class="mt-4 grid gap-4 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <label for="name" class="field-label">Nome prodotto</label>
                    <input id="name" name="name" type="text" required maxlength="150" class="field"
                           value="{{ old('name', $product?->name) }}" placeholder="Cuffie over-ear Aurora NC-700">
                    @error('name')<p class="mt-1 text-xs text-sale">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="slug" class="field-label">Slug URL <span class="font-normal text-gray-400">(facoltativo)</span></label>
                    <input id="slug" name="slug" type="text" maxlength="170" class="field"
                           value="{{ old('slug', $product?->slug) }}" placeholder="cuffie-aurora-nc-700">
                    @error('slug')<p class="mt-1 text-xs text-sale">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="brand" class="field-label">Marca</label>
                    <input id="brand" name="brand" type="text" required maxlength="80" class="field"
                           value="{{ old('brand', $product?->brand) }}" placeholder="Auratech">
                    @error('brand')<p class="mt-1 text-xs text-sale">{{ $message }}</p>@enderror
                </div>
                <div class="sm:col-span-2">
                    <label for="short_description" class="field-label">Descrizione breve</label>
                    <input id="short_description" name="short_description" type="text" required maxlength="180" class="field"
                           value="{{ old('short_description', $product?->short_description) }}" placeholder="Cancellazione attiva del rumore e 40 ore di autonomia.">
                    @error('short_description')<p class="mt-1 text-xs text-sale">{{ $message }}</p>@enderror
                </div>
                <div class="sm:col-span-2">
                    <label for="description" class="field-label">Descrizione completa</label>
                    <textarea id="description" name="description" rows="5" required maxlength="5000" class="field" placeholder="Testo esteso del prodotto...">{{ old('description', $product?->description) }}</textarea>
                    @error('description')<p class="mt-1 text-xs text-sale">{{ $message }}</p>@enderror
                </div>
                <div class="sm:col-span-2">
                    <label for="features" class="field-label">Caratteristiche <span class="font-normal text-gray-400">(una per riga)</span></label>
                    <textarea id="features" name="features" rows="4" maxlength="2000" class="field" placeholder="40 ore di autonomia&#10;Bluetooth 5.4&#10;Custodia inclusa">{{ old('features', $product ? implode("\n", $product->features ?? []) : '') }}</textarea>
                    @error('features')<p class="mt-1 text-xs text-sale">{{ $message }}</p>@enderror
                </div>
            </div>
        </section>

        <section class="card p-5">
            <h2 class="text-sm font-bold uppercase tracking-wide text-gray-500">Prezzo, sconto e scorte</h2>
            <div class="mt-4 grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="price" class="field-label">Prezzo di vendita (€)</label>
                    <input id="price" name="price" type="number" step="0.01" min="0" required class="field"
                           value="{{ old('price', $product?->price) }}" placeholder="149.90">
                    @error('price')<p class="mt-1 text-xs text-sale">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="compare_price" class="field-label">Prezzo pieno (€) <span class="font-normal text-gray-400">— per lo sconto</span></label>
                    <input id="compare_price" name="compare_price" type="number" step="0.01" min="0" class="field"
                           value="{{ old('compare_price', $product?->compare_price) }}" placeholder="199.90">
                    @error('compare_price')<p class="mt-1 text-xs text-sale">{{ $message }}</p>@enderror
                    <p class="mt-1 text-xs text-gray-500">Lascia vuoto se non c'è sconto. Lo sconto % viene calcolato in automatico.</p>
                </div>
                <div>
                    <label for="stock" class="field-label">Scorte disponibili</label>
                    <input id="stock" name="stock" type="number" min="0" max="100000" required class="field"
                           value="{{ old('stock', $product?->stock ?? 0) }}">
                    @error('stock')<p class="mt-1 text-xs text-sale">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="low_stock_threshold" class="field-label">Soglia avviso scorte <span class="font-normal text-gray-400">(facoltativa)</span></label>
                    <input id="low_stock_threshold" name="low_stock_threshold" type="number" min="0" max="10000" class="field"
                           value="{{ old('low_stock_threshold', $product?->low_stock_threshold) }}" placeholder="{{ \App\Support\Settings::lowStockThreshold() }}">
                    @error('low_stock_threshold')<p class="mt-1 text-xs text-sale">{{ $message }}</p>@enderror
                    <p class="mt-1 text-xs text-gray-500">Vuoto = soglia generale di {{ \App\Support\Settings::lowStockThreshold() }} pezzi.</p>
                </div>
                <div>
                    <label for="category_id" class="field-label">Categoria</label>
                    <select id="category_id" name="category_id" required class="field pr-8">
                        <option value="">Scegli una categoria</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected((int) old('category_id', $product?->category_id) === $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                    @error('category_id')<p class="mt-1 text-xs text-sale">{{ $message }}</p>@enderror
                </div>
                <div class="sm:col-span-2 flex flex-wrap gap-5 rounded-xl bg-gray-50 p-4">
                    <label class="flex items-center gap-2 text-sm">
                        <input type="checkbox" name="is_featured" value="1" class="h-4 w-4 rounded border-gray-300 text-ink focus:ring-ink"
                               @checked(old('is_featured', $product?->is_featured))>
                        Mostra in evidenza
                    </label>
                    <label class="flex items-center gap-2 text-sm">
                        <input type="checkbox" name="is_deal" value="1" class="h-4 w-4 rounded border-gray-300 text-ink focus:ring-ink"
                               @checked(old('is_deal', $product?->is_deal))>
                        Inserisci tra le offerte del giorno
                    </label>
                </div>
            </div>
        </section>
    </div>

    <div class="space-y-4">
        <section class="card p-5">
            <h2 class="text-sm font-bold uppercase tracking-wide text-gray-500">Immagine</h2>
            <div class="mt-4 aspect-square overflow-hidden rounded-xl bg-gray-50">
                @if ($product?->image)
                    <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}" class="h-full w-full object-cover">
                @else
                    <div class="grid h-full place-items-center text-gray-400">
                        <x-icon name="package" class="h-8 w-8" />
                    </div>
                @endif
            </div>
            <label for="image" class="field-label mt-4">Carica immagine {{ $product ? '(facoltativo)' : '' }}</label>
            <input id="image" name="image" type="file" accept="image/*" class="w-full rounded-xl border border-dashed border-gray-300 p-2 text-xs text-gray-600 file:mr-3 file:rounded-lg file:border-0 file:bg-ink file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-white">
            <p class="mt-1 text-xs text-gray-500">JPG, PNG o WebP, massimo 4 MB.</p>
            @error('image')<p class="mt-1 text-xs text-sale">{{ $message }}</p>@enderror
        </section>

        <section class="card p-5">
            <div class="flex flex-col gap-2">
                <button type="submit" class="btn-buy w-full py-2.5">{{ $submitLabel ?? 'Salva prodotto' }}</button>
                <a href="{{ route('admin.products.index') }}" class="btn-outline w-full py-2.5 text-sm">Annulla</a>
            </div>
            @if ($product)
                <p class="mt-3 text-center text-[11px] text-gray-500">Ultimo aggiornamento: {{ $product->updated_at->format('d/m/Y H:i') }}</p>
            @endif
        </section>
    </div>
</div>
