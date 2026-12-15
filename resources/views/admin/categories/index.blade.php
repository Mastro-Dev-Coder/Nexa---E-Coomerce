@extends('layouts.admin')

@section('title', 'Categorie')
@section('heading', 'Categorie')

@section('content')
    <div class="grid gap-4 xl:grid-cols-[minmax(0,1fr)_340px]">
        <div class="card overflow-hidden">
            <div class="border-b border-gray-100 px-5 py-4">
                <h2 class="text-sm font-bold">Categorie del catalogo</h2>
                <p class="text-xs text-gray-500">{{ $categories->count() }} categorie. Modifica i campi e salva la riga.</p>
            </div>

            @if ($categories->isEmpty())
                <p class="px-5 py-10 text-center text-sm text-gray-500">Nessuna categoria. Creane una dal modulo a destra.</p>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[760px] text-left text-sm">
                        <thead class="border-b border-gray-100 bg-gray-50 text-[11px] uppercase tracking-wide text-gray-500">
                            <tr>
                                <th class="px-4 py-3 font-semibold">Nome</th>
                                <th class="px-4 py-3 font-semibold">Slug</th>
                                <th class="px-4 py-3 font-semibold">Icona</th>
                                <th class="px-4 py-3 font-semibold">Ordine</th>
                                <th class="px-4 py-3 font-semibold">Prodotti</th>
                                <th class="px-4 py-3 text-right font-semibold">Azioni</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach ($categories as $category)
                                <tr class="align-middle">
                                    <td class="px-4 py-2.5">
                                        <input form="category-{{ $category->id }}" name="name" type="text" required maxlength="80"
                                               value="{{ $category->name }}" class="field py-1.5 text-sm" aria-label="Nome categoria">
                                    </td>
                                    <td class="px-4 py-2.5">
                                        <input form="category-{{ $category->id }}" name="slug" type="text" maxlength="90"
                                               value="{{ $category->slug }}" class="field py-1.5 text-xs text-gray-500" aria-label="Slug categoria">
                                    </td>
                                    <td class="px-4 py-2.5">
                                        <select form="category-{{ $category->id }}" name="icon" class="field py-1.5 pr-7 text-xs" aria-label="Icona categoria">
                                            @foreach ($icons as $icon)
                                                <option value="{{ $icon }}" @selected($category->icon === $icon)>{{ $icon }}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td class="px-4 py-2.5">
                                        <input form="category-{{ $category->id }}" name="sort_order" type="number" min="0" max="999"
                                               value="{{ $category->sort_order }}" class="field w-20 py-1.5 text-sm" aria-label="Ordine categoria">
                                    </td>
                                    <td class="px-4 py-2.5 text-gray-600">{{ $category->products_count }}</td>
                                    <td class="px-4 py-2.5">
                                        <div class="flex items-center justify-end gap-2">
                                            <form id="category-{{ $category->id }}" action="{{ route('admin.categories.update', $category) }}" method="POST">
                                                @csrf
                                                @method('PUT')
                                                <button type="submit" class="rounded-lg border border-gray-200 px-2.5 py-1 text-xs font-semibold hover:border-gray-400">Salva</button>
                                            </form>
                                            <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" onsubmit="return confirm('Eliminare la categoria «{{ addslashes($category->name) }}»?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="rounded-lg px-2 py-1 text-xs text-gray-500 hover:bg-red-50 hover:text-sale" aria-label="Elimina categoria">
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

        <form action="{{ route('admin.categories.store') }}" method="POST" class="card h-fit p-5">
            @csrf
            <h2 class="text-sm font-bold">Nuova categoria</h2>
            <div class="mt-4 space-y-3">
                <div>
                    <label for="new-name" class="field-label">Nome</label>
                    <input id="new-name" name="name" type="text" required maxlength="80" value="{{ old('name') }}" class="field" placeholder="Giardinaggio">
                    @error('name')<p class="mt-1 text-xs text-sale">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="new-icon" class="field-label">Icona</label>
                    <select id="new-icon" name="icon" class="field pr-8">
                        @foreach ($icons as $icon)
                            <option value="{{ $icon }}" @selected(old('icon') === $icon)>{{ $icon }}</option>
                        @endforeach
                    </select>
                    @error('icon')<p class="mt-1 text-xs text-sale">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="new-sort" class="field-label">Ordine di visualizzazione</label>
                    <input id="new-sort" name="sort_order" type="number" min="0" max="999" required value="{{ old('sort_order', $categories->max('sort_order') + 1) }}" class="field">
                    @error('sort_order')<p class="mt-1 text-xs text-sale">{{ $message }}</p>@enderror
                </div>
                <button type="submit" class="btn-buy w-full py-2.5">
                    <x-icon name="plus" class="h-4 w-4" /> Crea categoria
                </button>
            </div>
        </form>
    </div>
@endsection
